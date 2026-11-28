<?= $this->extend('Layouts/mainbody') ?>
<?= $this->section('content') ?>
<?php
$tipos = [1 => 'Punto fijo', 2 => 'Personalizado', 3 => 'Recolecta', 4 => 'Casillero'];

$total = count($detalles);
$entregados = $noRetirados = $casillero = $pendientes = 0;
foreach ($detalles as $d) {
    if ($d->status === 'entregado') $entregados++;
    elseif (in_array($d->status, ['no_retirado', 'recolecta_fallida'], true)) $noRetirados++;
    elseif ($d->status === 'en_casillero_externo') $casillero++;
    else $pendientes++;
}
$finalizado = ($tracking->status ?? '') === 'finalizado';
$monto = fn ($v) => $v === null ? '—' : '$' . number_format((float) $v, 2);
?>

<style>
.mts-hero {
    background: linear-gradient(135deg, #0e1525 0%, #1d2744 60%, #263460 100%);
    color: #fff; border-radius: 12px; padding: 18px 20px; margin-bottom: 16px;
}
.mts-hero-id  { font-size: 1.5rem; font-weight: 900; line-height: 1; }
.mts-hero-sub { font-size: .82rem; color: rgba(255,255,255,.7); margin-top: 6px; }
.mts-totales  { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
.mts-totales div { background: rgba(255,255,255,.1); border-radius: 8px; padding: 6px 12px; }
.mts-totales small { display: block; font-size: .68rem; color: rgba(255,255,255,.6); }
.mts-totales b { font-size: .95rem; }

.mts-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-bottom: 16px; }
.mts-stat { background: #fff; border-radius: 10px; padding: 10px 6px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,.07); }
.mts-stat b { display: block; font-size: 1.4rem; font-weight: 900; line-height: 1.1; }
.mts-stat span { font-size: .62rem; color: #888; text-transform: uppercase; letter-spacing: .3px; }

.mts-pkg {
    background: #fff; border-radius: 10px; padding: 12px 14px; margin-bottom: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,.07); border-left: 4px solid #cbd5e1;
}
.mts-pkg.st-entregado            { border-left-color: #28a745; }
.mts-pkg.st-no_retirado,
.mts-pkg.st-recolecta_fallida    { border-left-color: #fd7e14; }
.mts-pkg.st-en_casillero_externo { border-left-color: #17a2b8; }
.mts-pkg-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px; }
.mts-pkg-id  { font-weight: 900; color: #1d2744; }
.mts-row { display: flex; justify-content: space-between; gap: 10px; font-size: .82rem; margin-bottom: 3px; }
.mts-row span:first-child { color: #999; flex-shrink: 0; }
.mts-row span:last-child  { font-weight: 600; color: #333; text-align: right; }
.mts-note {
    margin-top: 8px; padding: 7px 10px; border-radius: 8px;
    background: #f8fafc; font-size: .8rem; color: #475569;
}
@media (max-width: 575px) {
    .mts-stat b { font-size: 1.15rem; }
}
</style>

<div class="mts-hero">
    <div class="d-flex justify-content-between align-items-start" style="gap:8px;">
        <div>
            <div class="mts-hero-id">Tracking #<?= esc($tracking->id) ?></div>
            <div class="mts-hero-sub">
                <i class="fa-solid fa-calendar-day mr-1"></i><?= date('d/m/Y', strtotime($tracking->date)) ?>
                &middot; <i class="fa-solid fa-route mr-1"></i><?= esc($tracking->route_name ?? 'Sin ruta') ?>
            </div>
        </div>
        <?= trackingHeaderBadge($tracking->status ?? 'asignado') ?>
    </div>

    <?php if ($finalizado): ?>
        <div class="mts-totales">
            <div><small>Efectivo rendido</small><b><?= $monto($tracking->efectivo ?? null) ?></b></div>
            <div><small>Otras cuentas</small><b><?= $monto($tracking->otras_cuentas ?? null) ?></b></div>
        </div>
    <?php endif; ?>
</div>

<div class="mts-stats">
    <div class="mts-stat"><b style="color:#3a5298;"><?= $total ?></b><span>Total</span></div>
    <div class="mts-stat"><b style="color:#28a745;"><?= $entregados ?></b><span>Entregados</span></div>
    <div class="mts-stat"><b style="color:#fd7e14;"><?= $noRetirados ?></b><span>No retirados</span></div>
    <div class="mts-stat"><b style="color:#17a2b8;"><?= $casillero ?></b><span>Casillero</span></div>
</div>

<?php if (!$finalizado && $pendientes > 0): ?>
    <div class="alert alert-info py-2 small">
        <i class="fa-solid fa-circle-info mr-1"></i>
        Este seguimiento aún no se ha cerrado: <?= $pendientes ?> paquete(s) siguen asignados.
    </div>
<?php endif; ?>

<h6 class="font-weight-bold mb-2" style="color:#1d2744;">
    <i class="fa-solid fa-boxes-stacked mr-1"></i> Paquetes (<?= $total ?>)
</h6>

<?php foreach ($detalles as $d):
    if ($d->tipo_servicio == 1)      $destino = $d->puntofijo_nombre ?: '—';
    elseif ($d->tipo_servicio == 2)  $destino = $d->destino_personalizado ?: '—';
    elseif ($d->tipo_servicio == 3)  $destino = 'Recolecta: ' . ($d->lugar_recolecta_paquete ?: '?') . ' → ' . ($d->destino_personalizado ?: '?');
    else                             $destino = $d->puntofijo_nombre ?: 'Casillero';
?>
    <div class="mts-pkg st-<?= esc($d->status) ?>">
        <div class="mts-pkg-top">
            <span class="mts-pkg-id">#<?= esc($d->package_id) ?></span>
            <?= trackingBadge($d->status) ?>
        </div>
        <div class="mts-row"><span>Cliente</span><span><?= esc($d->cliente ?? '—') ?></span></div>
        <div class="mts-row"><span>Tipo</span><span><?= esc($tipos[$d->tipo_servicio] ?? '—') ?></span></div>
        <div class="mts-row"><span>Destino</span><span><?= esc($destino) ?></span></div>
        <div class="mts-row">
            <span>Monto</span>
            <span><?= (empty($d->monto) || $d->monto == 0) ? '<span class="text-danger">Cancelado</span>' : '$' . number_format($d->monto, 2) ?></span>
        </div>
        <?php if (!empty($d->note)): ?>
            <div class="mts-note"><i class="fa-solid fa-comment-dots mr-1"></i><?= esc($d->note) ?></div>
        <?php endif; ?>
    </div>
<?php endforeach; ?>

<div class="mt-3 mb-4">
    <a href="<?= base_url('mis-trackings') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left mr-1"></i> Volver a mis trackings
    </a>
</div>

<?= $this->endSection() ?>
