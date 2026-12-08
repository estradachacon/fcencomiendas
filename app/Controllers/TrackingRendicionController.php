<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\TrackingHeaderModel;
use App\Models\TrackingDetailsModel;
use Mpdf\Mpdf; // Clase mPDF importada (La ruta es correcta si Composer funciona)

class TrackingRendicionController extends BaseController
{
    protected $headerModel;
    protected $detailModel;

    public function __construct()
    {
        $this->headerModel = new TrackingHeaderModel();
        $this->detailModel = new TrackingDetailsModel();
    }

    public function index($trackingId)
    {
        $header = $this->headerModel->getHeaderWithRelations($trackingId);
        $userModel = new \App\Models\UserModel();

        $motoristas = $userModel
            ->where('role_id', 4)
            ->orderBy('user_name', 'ASC')
            ->findAll();

        if (!$header) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Tracking ID $trackingId no encontrado");
        }

        if ((int)$header->rendicion_procesada === 1) {
            return redirect()
                ->to(base_url('tracking/' . $trackingId))
                ->with('warning', 'Este tracking ya fue rendido y no puede procesarse nuevamente.');
        }

        // $paquetes incluirá ahora el vendedor
        $paquetes = $this->detailModel->getDetailsWithPackages($trackingId);

        // Buscar el nombre del motorista correspondiente
        $motoristaNombre = '';
        foreach ($motoristas as $m) {
            if ($m['id'] == $header->user_id) {
                $motoristaNombre = $m['user_name'];
                break;
            }
        }

        // Asignar el nombre del motorista al objeto tracking para la vista
        $header->motorista_name = $motoristaNombre;

        return view('trackings/rendicion_index', [
            'tracking' => $header,
            'detalles' => $paquetes, // Cambiado 'paquetes' a 'detalles' para coincidir con la vista original del usuario
            'motoristaNombre' => $motoristaNombre, // enviar nombre
        ]);
    }

    /** Estatus final de un paquete en la rendición (misma regla para validar y para guardar). */
    private function estatusRendicion($p, array $regresados, array $recolectadosSolo): string
    {
        $destinoCount = 1;
        if ($p->tipo_servicio == 3) {
            if (!empty($p->destino_personalizado)) $destinoCount++;
            if (!empty($p->puntofijo_nombre)) $destinoCount++;
        }

        if (in_array($p->id, $regresados)) {
            if ($p->tipo_servicio == 3) {
                return ($destinoCount == 1) ? 'recolecta_fallida' : 'no_retirado';
            }
            return 'no_retirado';
        }

        if ($p->tipo_servicio == 3) {
            if ($destinoCount == 1) return 'recolectado';
            return in_array($p->id, $recolectadosSolo) ? 'recolectado' : 'entregado';
        }

        return 'entregado';
    }

    /** Dinero que entra por el paquete según su estatus: lo mismo que suma la lógica financiera de save(). */
    private function montoACobrar($p, string $newStatus): float
    {
        $montoPaquete   = floatval($p->monto);
        $montoVendedor  = ($p->toggle_pago_parcial == 0) ? floatval($p->flete_total) : floatval($p->flete_pagado);
        $fleteYaRendido = !empty($p->flete_rendido);

        if ($p->tipo_servicio == 3) {
            $total = 0;
            if ($newStatus === 'recolectado' && !$fleteYaRendido) $total += $montoVendedor;
            if ($newStatus === 'entregado') {
                $total += $montoPaquete;
                if (!$fleteYaRendido) $total += $montoVendedor;
            }
            return round($total, 2);
        }

        return round($montoPaquete, 2);
    }

    public function save()
    {
        helper(['form', 'bitacora', 'transaction']);
        $db = \Config\Database::connect();

        // 🔧 Helper interno para sumar saldo
        $sumarSaldo = function ($accountId, $monto) use ($db) {
            if ($monto <= 0) return;

            $db->table('accounts')
                ->where('id', $accountId)
                ->set('balance', 'balance + ' . $monto, false)
                ->update();
        };

        // 1) DATOS DEL POST
        $trackingId       = $this->request->getPost('tracking_id');
        $regresados       = $this->request->getPost('regresados') ?? [];
        $recolectadosSolo = $this->request->getPost('recolectados_solo') ?? [];
        $cuentasAsignadas = $this->request->getPost('cuenta_asignada') ?? [];
        $total_efectivo = $this->request->getPost('total_efectivo') ?? 0;
        $total_otras_cuentas = $this->request->getPost('total_otras_cuentas') ?? 0;
        $externalLocations = $this->request->getPost('external_location') ?? [];
        $pagadoVendedor = $this->request->getPost('pagado_vendedor') ?? [];
        if (!is_array($pagadoVendedor)) {
            $pagadoVendedor = [$pagadoVendedor];
        }

        $pagadoVendedor = array_map('intval', $pagadoVendedor);

        // 2) DATA BASE
        $paquetes     = $this->detailModel->getDetailsWithPackages($trackingId);
        $packageModel = new \App\Models\PackageModel();

        $header = $this->headerModel->find($trackingId);
        $motoristaNombre = '';
        if ($header) {
            $userModel = new \App\Models\UserModel();
            $motorista = $userModel->find($header->user_id);
            $motoristaNombre = $motorista ? $motorista['user_name'] : '';
        }

        $session = session();
        $userId  = $session->get('user_id');
        $today   = date('Y-m-d');

        // 2.1) COBROS DIVIDIDOS EN VARIAS CUENTAS: se validan todos antes de tocar nada.
        $splitsPost = $this->request->getPost('split') ?? [];
        $splits     = [];
        $errores    = [];
        if (is_array($splitsPost) && $splitsPost) {
            $cuentasValidas = array_map('intval', array_column(
                $db->table('accounts')->select('id')->get()->getResultArray(), 'id'
            ));

            foreach ($paquetes as $p) {
                if (empty($splitsPost[$p->id]) || !is_array($splitsPost[$p->id])) continue;

                $sinCobro = in_array($p->package_id, $pagadoVendedor)
                    || (isset($externalLocations[$p->package_id]) && !empty($externalLocations[$p->package_id]))
                    || in_array($p->id, $regresados);
                if ($sinCobro) continue;

                $esperado = $this->montoACobrar($p, $this->estatusRendicion($p, $regresados, $recolectadosSolo));
                if ($esperado <= 0) continue;

                $lineas = [];
                $suma   = 0;
                foreach ($splitsPost[$p->id] as $l) {
                    $cuenta = (int) ($l['cuenta'] ?? 0);
                    $monto  = round((float) ($l['monto'] ?? 0), 2);
                    if (!in_array($cuenta, $cuentasValidas, true) || $monto <= 0) {
                        $errores[] = "Paquete {$p->package_id}: hay una cuenta sin seleccionar o sin monto.";
                        continue 2;
                    }
                    $lineas[] = ['cuenta' => $cuenta, 'monto' => $monto];
                    $suma += $monto;
                }

                if (abs(round($suma, 2) - $esperado) > 0.009) {
                    $errores[] = "Paquete {$p->package_id}: las cuentas suman $" . number_format($suma, 2)
                        . " y el cobro es $" . number_format($esperado, 2) . ".";
                    continue;
                }
                $splits[$p->id] = $lineas;
            }
        }

        // Sin la tabla, la rendición fallaría a medias (con saldos ya sumados): se corta antes de tocar nada.
        if ($splits && !$db->tableExists('package_collection_splits')) {
            $errores[] = 'Falta crear la tabla de cobros divididos (correr php spark migrate).';
        }

        if ($errores) {
            return redirect()->back()->with('error', 'No se guardó la rendición. ' . implode(' ', $errores));
        }

        $splitModel = new \App\Models\PackageCollectionSplitModel();
        $paquetesModificados = [];

        // 3) LOOP PRINCIPAL
        foreach ($paquetes as $p) {

            $esCasillero = isset($externalLocations[$p->package_id]) && !empty($externalLocations[$p->package_id]);
            $esPagado = in_array($p->package_id, $pagadoVendedor);

            // CASILLERO EXTERNO
            if ($esCasillero) {

                $locationId = (int)$externalLocations[$p->package_id];

                // Actualizar paquete
                $packageModel->update($p->package_id, [
                    'estatus' => 'en_casillero_externo',
                    'external_location_id' => $locationId
                ]);

                // Actualizar tracking_details
                $this->detailModel->update($p->id, [
                    'status' => 'en_casillero_externo'
                ]);

                $paquetesModificados[] = "ID {$p->package_id} → en_casillero_externo";

                if (!$esPagado) {
                    continue;
                }
            }

            // CLIENTE PAGÓ DIRECTO AL VENDEDOR
            if ($esPagado) {

                $montoOriginal = number_format((float)$p->monto, 2);
                $motivo = "Cliente pagó directo al vendedor posterior al envío. Monto cancelado: $$montoOriginal";

                $updatePago = [
                    'monto' => 0,
                    'cliente_pago_directo' => 1,
                    'fecha_cliente_pago' => date('Y-m-d H:i:s'),
                    'motivo_no_cobro' => $motivo
                ];

                // SOLO cambiar estatus si NO está en casillero
                if (!$esCasillero) {
                    $updatePago['estatus'] = 'entregado';
                }

                $packageModel->update($p->package_id, $updatePago);

                $this->detailModel->update($p->id, [
                    'status' => $esCasillero ? 'en_casillero_externo' : 'entregado',
                    'note' => $motivo,
                    'cliente_pago_directo' => 1,
                    'fecha_cliente_pago' => date('Y-m-d H:i:s'),
                    'motivo_no_cobro' => $motivo
                ]);

                registrar_bitacora(
                    'Pago directo al vendedor',
                    'Paquete',
                    "El cliente pagó directamente al vendedor el paquete {$p->package_id} | Tracking {$trackingId}",
                    $userId
                );

                $paquetesModificados[] = "ID {$p->package_id} → pagado directo al vendedor";

                continue;
            }

            // DETERMINAR ESTATUS
            $newStatus = $this->estatusRendicion($p, $regresados, $recolectadosSolo);

            // C) UPDATE DEL PAQUETE
            $updateData = ['estatus' => $newStatus];

            if (in_array($newStatus, ['entregado', 'recolectado'])) {
                $updateData['fecha_pack_entregado'] = $today;
            }

            //Bandera financiera SOLO se setea, no se decide dinero aquí
            if ($p->tipo_servicio == 3 && in_array($newStatus, ['recolectado', 'entregado'])) {
                $updateData['flete_rendido'] = 1;
            }

            $packageModel->update($p->package_id, $updateData);

            // ACTUALIZAR TRACKING DETAILS
            $this->detailModel->update($p->id, [
                'status' => $newStatus,
                'delivered_at' => in_array($newStatus, ['entregado', 'recolectado'])
                    ? date('Y-m-d H:i:s')
                    : null
            ]);

            $paquetesModificados[] = "ID {$p->package_id} → {$newStatus}";

            // D) NO COBRAR SI REGRESADO
            if (in_array($p->id, $regresados)) {
                continue;
            }

            // D.1) COBRO DIVIDIDO: cada cuenta recibe su parte; los demás paquetes siguen el flujo de siempre.
            if (isset($splits[$p->id])) {
                $lineas = $splits[$p->id];
                $n = count($lineas);
                usort($lineas, fn ($a, $b) => $b['monto'] <=> $a['monto']);

                // pago_cuenta conserva la cuenta principal (la de mayor monto) para lo que ya la muestra.
                $packageModel->update($p->package_id, ['pago_cuenta' => $lineas[0]['cuenta']]);

                foreach ($lineas as $i => $l) {
                    $sumarSaldo($l['cuenta'], $l['monto']);
                    registrarEntrada(
                        $l['cuenta'],
                        $l['monto'],
                        'Cobro dividido del paquete (' . ($i + 1) . "/$n)",
                        "Paquete {$p->package_id} | Tracking {$trackingId}",
                        $trackingId
                    );
                    $splitModel->insert([
                        'package_id'         => $p->package_id,
                        'tracking_header_id' => $trackingId,
                        'tracking_detail_id' => $p->id,
                        'account_id'         => $l['cuenta'],
                        'monto'              => $l['monto'],
                        'user_id'            => session('id'),
                        'created_at'         => date('Y-m-d H:i:s'),
                    ]);
                }

                $paquetesModificados[] = "ID {$p->package_id} → cobro dividido en $n cuentas";
                continue;
            }

            // E) CUENTA DE INGRESO
            $cuentaDeIngreso = isset($cuentasAsignadas[$p->id])
                ? (int)$cuentasAsignadas[$p->id]
                : 1;

            $packageModel->update($p->package_id, [
                'pago_cuenta' => $cuentaDeIngreso
            ]);

            // F) MONTOS
            $montoPaquete = floatval($p->monto);
            $montoVendedor = ($p->toggle_pago_parcial == 0)
                ? floatval($p->flete_total)
                : floatval($p->flete_pagado);

            $togglePago      = (int)$p->toggle_pago_parcial;
            $fleteYaRendido  = !empty($p->flete_rendido);

            // G) LÓGICA FINANCIERA REAL
            if ($p->tipo_servicio == 3) {

                // SOLO RECOLECTA (primer evento)
                if ($newStatus === 'recolectado' && !$fleteYaRendido) {

                    $sumarSaldo($cuentaDeIngreso, $montoVendedor);

                    registrarEntrada(
                        $cuentaDeIngreso,
                        $montoVendedor,
                        ($togglePago === 0
                            ? "Flete completo (solo recolección)"
                            : "Flete parcial (solo recolección)"),
                        "Paquete {$p->package_id} | Tracking {$trackingId}",
                        $trackingId
                    );
                }

                // ENTREGA FINAL
                if ($newStatus === 'entregado') {

                    // Siempre paquete
                    $sumarSaldo($cuentaDeIngreso, $montoPaquete);

                    registrarEntrada(
                        $cuentaDeIngreso,
                        $montoPaquete,
                        "Pago de paquete recibido (entrega final)",
                        "Paquete {$p->package_id} | Tracking {$trackingId}",
                        $trackingId
                    );

                    // Flete SOLO si no fue rendido antes
                    if (!$fleteYaRendido) {

                        $sumarSaldo($cuentaDeIngreso, $montoVendedor);

                        registrarEntrada(
                            $cuentaDeIngreso,
                            $montoVendedor,
                            ($togglePago === 0 ? "Flete completo" : "Flete parcial"),
                            "Paquete {$p->package_id} | Tracking {$trackingId}",
                            $trackingId
                        );
                    }
                }
            } else {

                // SERVICIO NORMAL
                $sumarSaldo($cuentaDeIngreso, $montoPaquete);

                registrarEntrada(
                    $cuentaDeIngreso,
                    $montoPaquete,
                    "Recolecta de remuneración (entrega directa)",
                    "Paquete {$p->package_id} | Tracking {$trackingId}",
                    $trackingId
                );
            }
        }

        // 4) FINALIZAR TRACKING
        $this->headerModel->update($trackingId, [
            'status' => 'finalizado',
            'efectivo' => $total_efectivo,
            'otras_cuentas' => $total_otras_cuentas,
            'rendicion_procesada' => 1
        ]);

        registrar_bitacora(
            'Rendición de Tracking Finalizada',
            'Tracking',
            "Se procesó la rendición del Tracking ID $trackingId (Motorista: $motoristaNombre). Estados: "
                . implode(', ', $paquetesModificados),
            $userId
        );

        return redirect()
            ->to(base_url('tracking/' . $trackingId))
            ->with('success', 'Rendición guardada correctamente');
    }

    public function pdf($trackingId)
    {
        // 1. Cargar datos
        $header = $this->headerModel->getHeaderWithRelations($trackingId);
        $paquetes = $this->detailModel->getDetailsWithPackages($trackingId);

        if (!$header) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Tracking ID $trackingId no encontrado");
        }

        $tiposServicio = [
            1 => 'Punto fijo',
            2 => 'Personalizado',
            3 => 'Recolecta de paquete',
            4 => 'Casillero'
        ];

        // 2. Renderizar la vista a una cadena HTML
        // NOTA: Se está usando 'detalles' en la vista original del usuario, se mantiene por compatibilidad.
        // Asegúrate de que 'trackings/pdf_tracking' exista y no 'trackings/rendicion_index' como en tu index()
        $html = view('trackings/pdf_tracking', [
            'tracking' => $header,
            'detalles' => $paquetes,
            'tiposServicio' => $tiposServicio
        ]);

        // ** Importante para evitar conflictos de salida (como el que tenías con Dompdf) **
        // Limpiamos el buffer de salida por si acaso alguna librería o espacio invisible ha impreso algo.
        if (ob_get_length()) {
            ob_clean();
        }

        // 3. Inicializar mPDF con la configuración más segura
        // La ruta temporal DEBE existir y DEBE ser escribible por el servidor web.
        $mpdf = new Mpdf([
            'mode'          => 'utf-8',
            'format'        => 'A4',
            'tempDir'       => WRITEPATH . 'temp',
            'margin_left'   => 10,
            'margin_right'  => 10,
            'margin_top'    => 10,
            'margin_bottom' => 10,
        ]);

        // 4. Escribir el HTML
        $mpdf->WriteHTML($html);

        // 5. Generar y enviar el PDF
        $filename = "tracking_{$trackingId}.pdf";

        // El método Output con 'S' devuelve el PDF como una cadena (string)
        $pdfOutput = $mpdf->Output($filename, 'S');

        // Retornamos el archivo usando el objeto Response de CodeIgniter
        return $this->response
            ->setStatusCode(200)
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"') // 'inline' para abrir en navegador
            ->setBody($pdfOutput);
    }
}
