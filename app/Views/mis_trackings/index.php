<?= $this->extend('Layouts/mainbody') ?>
<?= $this->section('content') ?>

<style>
.mt-hero {
    background: linear-gradient(135deg, #1d2744 0%, #3a5298 100%);
    border-radius: 12px; padding: 18px 22px; margin-bottom: 18px;
    display: flex; align-items: center; gap: 16px; color: #fff;
}
.mt-hero-icon {
    background: rgba(255,255,255,.15); border-radius: 50%;
    width: 46px; height: 46px; display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem; flex-shrink: 0;
}
.mt-hero h4 { margin: 0; font-size: 1.15rem; font-weight: 700; }
.mt-hero p  { margin: 0; font-size: .8rem; color: #aac8ff; }

.mt-filter {
    background: #fff; border: 1px solid #e9ecef; border-radius: 8px;
    padding: 14px 18px; margin-bottom: 18px;
}
.mt-filter label {
    font-weight: 600; font-size: 11px; color: #6c757d; text-transform: uppercase;
    letter-spacing: .4px; margin-bottom: 4px; display: block;
}

.mt-table { font-size: 13.5px; }
.mt-table thead th {
    background: #1d2744; color: #fff; font-size: 11px; text-transform: uppercase;
    letter-spacing: .4px; padding: 10px 12px; border: none; white-space: nowrap;
}
.mt-table tbody td { padding: 10px 12px; vertical-align: middle; border-color: #f0f0f0; }
.mt-table tbody tr:hover td { background: #f8faff; }
.mt-id { font-weight: 700; color: #1d2744; font-size: 14px; }

.mt-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
.mt-badge-asignado   { background: #dbeafe; color: #1e3a5f; }
.mt-badge-finalizado { background: #d1fae5; color: #065f24; }

.mt-res { display: inline-flex; flex-wrap: wrap; gap: 4px; }
.mt-res span { font-size: 11px; font-weight: 600; padding: 1px 7px; border-radius: 10px; white-space: nowrap; }
.mt-res .r-tot { background: #eef2ff; color: #3a5298; }
.mt-res .r-ok  { background: #d1fae5; color: #065f24; }
.mt-res .r-nr  { background: #ffedd5; color: #9a3412; }
.mt-res .r-cas { background: #cffafe; color: #155e75; }

.mt-card {
    display: block; background: #fff; border: 1px solid #e5e7eb; border-radius: 10px;
    padding: 12px 14px; margin-bottom: 10px; box-shadow: 0 1px 4px rgba(0,0,0,.06);
    color: inherit; text-decoration: none;
}
.mt-card:hover { text-decoration: none; color: inherit; border-color: #3a5298; }
.mt-card-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px; }
.mt-card-sub { font-size: 12px; color: #6b7280; margin-bottom: 8px; }

.pagination .page-item.active .page-link { background: #1d2744; border-color: #1d2744; }
.pagination .page-link { color: #1d2744; }
</style>

<?php
function mtBadge($status) {
    return $status === 'finalizado'
        ? '<span class="mt-badge mt-badge-finalizado">Finalizado</span>'
        : '<span class="mt-badge mt-badge-asignado">Asignado</span>';
}
function mtResumen($t) {
    $h = '<span class="mt-res"><span class="r-tot">' . $t->total_paquetes . ' paq.</span>';
    if ($t->entregados)   $h .= '<span class="r-ok">' . $t->entregados . ' entregados</span>';
    if ($t->no_retirados) $h .= '<span class="r-nr">' . $t->no_retirados . ' no retirados</span>';
    if ($t->casillero)    $h .= '<span class="r-cas">' . $t->casillero . ' casillero</span>';
    return $h . '</span>';
}
?>

<div class="mt-hero">
    <div class="mt-hero-icon"><i class="fa-solid fa-motorcycle"></i></div>
    <div class="flex-grow-1">
        <h4>Mis trackings</h4>
        <p>Seguimientos asignados a <?= esc(session('user_name')) ?></p>
    </div>
</div>

<div class="mt-filter">
    <form method="GET" action="<?= base_url('mis-trackings') ?>">
        <div class="row">
            <div class="col-12 col-md-3 mb-2">
                <label>Estado</label>
                <select name="status" class="form-control form-control-sm">
                    <option value="">Todos</option>
                    <option value="asignado" <?= $filterStatus === 'asignado' ? 'selected' : '' ?>>Asignado</option>
                    <option value="finalizado" <?= $filterStatus === 'finalizado' ? 'selected' : '' ?>>Finalizado</option>
                </select>
            </div>
            <div class="col-6 col-md-3 mb-2">
                <label>Desde</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="<?= esc($filterDateFrom) ?>">
            </div>
            <div class="col-6 col-md-3 mb-2">
                <label>Hasta</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="<?= esc($filterDateTo) ?>">
            </div>
            <div class="col-12 col-md-3 mb-2 d-flex align-items-end" style="gap:6px;">
                <select name="per_page" class="form-control form-control-sm" style="width:auto;" title="Resultados por página">
                    <?php foreach ($perPageOptions as $n): ?>
                        <option value="<?= $n ?>" <?= $perPage === $n ? 'selected' : '' ?>><?= $n ?></option>
                    <?php endforeach; ?>
                </select>
                <a href="<?= base_url('mis-trackings') ?>" class="btn btn-sm btn-outline-secondary" title="Limpiar">
                    <i class="fa-solid fa-eraser"></i>
                </a>
                <button type="submit" class="btn btn-sm btn-primary flex-grow-1">
                    <i class="fa-solid fa-magnifying-glass mr-1"></i> Filtrar
                </button>
            </div>
        </div>
    </form>
</div>

<?php if (empty($trackings)): ?>
    <div class="text-center text-muted py-5">
        <i class="fa-solid fa-inbox fa-2x mb-2 d-block"></i>
        No tienes trackings con estos filtros.
    </div>
<?php else: ?>

    <!-- Tabla (desktop) -->
    <div class="d-none d-md-block table-responsive">
        <table class="table table-bordered mt-table">
            <thead>
                <tr>
                    <th style="width:80px;">ID</th>
                    <th style="width:110px;">Fecha</th>
                    <th>Ruta</th>
                    <th>Resultado</th>
                    <th style="width:110px;">Estado</th>
                    <th style="width:70px;" class="text-center">Ver</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($trackings as $t): ?>
                    <tr>
                        <td><span class="mt-id">#<?= $t->id ?></span></td>
                        <td><?= date('d/m/Y', strtotime($t->date)) ?></td>
                        <td><?= esc($t->route_name ?? '—') ?></td>
                        <td><?= mtResumen($t) ?></td>
                        <td><?= mtBadge($t->status) ?></td>
                        <td class="text-center">
                            <a href="<?= base_url('mis-trackings/' . $t->id) ?>" class="btn btn-sm btn-outline-info" title="Ver detalle">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Cards (mobile): toda la tarjeta lleva al detalle -->
    <div class="d-md-none">
        <?php foreach ($trackings as $t): ?>
            <a href="<?= base_url('mis-trackings/' . $t->id) ?>" class="mt-card">
                <div class="mt-card-top">
                    <span class="mt-id">#<?= $t->id ?></span>
                    <?= mtBadge($t->status) ?>
                </div>
                <div class="mt-card-sub">
                    <i class="fa-solid fa-calendar-day mr-1"></i><?= date('d/m/Y', strtotime($t->date)) ?>
                    &middot; <i class="fa-solid fa-route mr-1"></i><?= esc($t->route_name ?? 'Sin ruta') ?>
                </div>
                <?= mtResumen($t) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="d-flex justify-content-center mt-3">
        <?= $pager->links('default', 'bitacora_pagination') ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
