<?php

namespace App\Controllers;

use App\Models\TrackingDetailsModel;
use App\Models\TrackingHeaderModel;

/**
 * Trackings del usuario logueado (vista para motoristas). Solo lectura y
 * siempre filtrado por tracking_header.user_id = usuario de la sesión.
 */
class MisTrackingsController extends BaseController
{
    public function index()
    {
        $chk = requerirPermiso('ver_mis_trackings');
        if ($chk !== true) return $chk;

        $userId = (int) session('id');

        $perPageOptions = [10, 25, 50];
        $perPage = (int) $this->request->getGet('per_page');
        if (!in_array($perPage, $perPageOptions, true)) $perPage = 10;

        $filterStatus   = $this->request->getGet('status');
        $filterDateFrom = $this->request->getGet('date_from');
        $filterDateTo   = $this->request->getGet('date_to');

        $model = new TrackingHeaderModel();
        $builder = $model
            ->select('tracking_header.*, routes.route_name AS route_name')
            ->join('routes', 'routes.id = tracking_header.route_id', 'left')
            ->where('tracking_header.user_id', $userId)
            ->orderBy('tracking_header.date', 'DESC')
            ->orderBy('tracking_header.id', 'DESC');

        if (in_array($filterStatus, ['asignado', 'finalizado'], true)) {
            $builder->where('tracking_header.status', $filterStatus);
        }
        if (!empty($filterDateFrom)) $builder->where('tracking_header.date >=', $filterDateFrom);
        if (!empty($filterDateTo))   $builder->where('tracking_header.date <=', $filterDateTo);

        $trackings = $builder->paginate($perPage);
        $this->agregarConteos($trackings);

        return view('mis_trackings/index', [
            'trackings'      => $trackings,
            'pager'          => $model->pager,
            'perPage'        => $perPage,
            'perPageOptions' => $perPageOptions,
            'filterStatus'   => $filterStatus,
            'filterDateFrom' => $filterDateFrom,
            'filterDateTo'   => $filterDateTo,
        ]);
    }

    public function show(int $id)
    {
        $chk = requerirPermiso('ver_mis_trackings');
        if ($chk !== true) return $chk;

        $tracking = (new TrackingHeaderModel())->getHeaderWithRelations($id);

        // Un tracking ajeno se trata como inexistente: no se revela que existe.
        if (!$tracking || (int) $tracking->user_id !== (int) session('id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Tracking no encontrado');
        }

        return view('mis_trackings/show', [
            'tracking' => $tracking,
            'detalles' => (new TrackingDetailsModel())->getDetailsWithPackages($id),
        ]);
    }

    /** Resumen para la tarjeta del dashboard; null si el usuario nunca tuvo trackings. */
    public static function resumenDashboard(int $userId): ?array
    {
        $row = db_connect()->table('tracking_header')
            ->select("COUNT(*) AS total,
                      SUM(status <> 'finalizado') AS activos,
                      SUM(status = 'finalizado' AND date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)) AS finalizados_30d,
                      MAX(date) AS ultima_fecha", false)
            ->where('user_id', $userId)
            ->get()->getRowArray();

        if (!$row || (int) $row['total'] === 0) return null;

        return [
            'total'           => (int) $row['total'],
            'activos'         => (int) $row['activos'],
            'finalizados_30d' => (int) $row['finalizados_30d'],
            'ultima_fecha'    => $row['ultima_fecha'],
        ];
    }

    /** Conteos por estado de los paquetes, en una sola consulta para toda la página. */
    private function agregarConteos(array $trackings): void
    {
        $ids = array_map(fn ($t) => (int) $t->id, $trackings);
        $conteos = [];

        if ($ids) {
            $rows = db_connect()->table('tracking_details')
                ->select("tracking_header_id,
                          COUNT(*) AS total,
                          SUM(status = 'entregado') AS entregados,
                          SUM(status IN ('no_retirado', 'recolecta_fallida')) AS no_retirados,
                          SUM(status = 'en_casillero_externo') AS casillero", false)
                ->whereIn('tracking_header_id', $ids)
                ->groupBy('tracking_header_id')
                ->get()->getResult();
            foreach ($rows as $r) $conteos[(int) $r->tracking_header_id] = $r;
        }

        foreach ($trackings as $t) {
            $c = $conteos[(int) $t->id] ?? null;
            $t->total_paquetes = (int) ($c->total ?? 0);
            $t->entregados     = (int) ($c->entregados ?? 0);
            $t->no_retirados   = (int) ($c->no_retirados ?? 0);
            $t->casillero      = (int) ($c->casillero ?? 0);
        }
    }
}
