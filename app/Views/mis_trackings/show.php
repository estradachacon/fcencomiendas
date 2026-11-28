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
/* Número centrado en el espacio disponible y título fijo al pie: igual en las 4 tarjetas. */
.mts-stat {
    display: flex; flex-direction: column; align-items: center;
    min-height: 74px; padding: 8px 4px 7px; width: 100%;
    background: #fff; border: 0; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.07);
    font: inherit; color: inherit; cursor: pointer;
    transition: transform .12s, box-shadow .12s, background .12s;
}
.mts-stat:hover  { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,.1); }
.mts-stat:focus  { outline: none; }
.mts-stat.active { background: #eef2ff; box-shadow: 0 0 0 2px #3a5298 inset, 0 2px 8px rgba(0,0,0,.07); }
.mts-stat b {
    flex: 1; display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem; font-weight: 900; line-height: 1;
}
.mts-stat span {
    font-size: .6rem; color: #888; text-transform: uppercase; letter-spacing: .3px;
    line-height: 1.15; text-align: center;
}
.mts-filter-empty { display: none; }

.mts-pkg {
    background: #fff; border-radius: 10px; padding: 12px 14px; margin-bottom: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,.07); border-left: 4px solid #cbd5e1;
}
.mts-pkg.st-entregado            { border-left-color: #28a745; }
.mts-pkg.st-no_retirado,
.mts-pkg.st-recolecta_fallida    { border-left-color: #fd7e14; }
.mts-pkg.st-en_casillero_externo { border-left-color: #17a2b8; }
.mts-pkg-top { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 6px; }
.mts-pkg-id  { font-weight: 900; color: #1d2744; }
.mts-row { display: flex; justify-content: space-between; gap: 10px; font-size: .82rem; margin-bottom: 3px; }
.mts-row span:first-child { color: #999; flex-shrink: 0; }
.mts-row span:last-child  { font-weight: 600; color: #333; text-align: right; }
.mts-note {
    margin-top: 8px; padding: 7px 10px; border-radius: 8px;
    background: #f8fafc; font-size: .8rem; color: #475569;
}
@media (max-width: 575px) {
    .mts-stat b { font-size: 1.25rem; }
}

/* Foto: miniatura + visor */
.mts-pkg-body { display: flex; gap: 12px; align-items: flex-start; }
.mts-pkg-data { flex: 1; min-width: 0; }
.mts-thumb {
    position: relative; flex-shrink: 0; width: 80px; height: 80px; padding: 0;
    border: 1px solid #e5e7eb; border-radius: 10px; overflow: hidden;
    background: #f3f4f6; cursor: zoom-in; box-shadow: 0 1px 4px rgba(0,0,0,.08);
}
.mts-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
.mts-thumb i {
    position: absolute; right: 4px; bottom: 4px; font-size: .7rem; color: #fff;
    background: rgba(0,0,0,.6); border-radius: 5px; padding: 3px 4px;
}
@media (max-width: 575px) {
    .mts-thumb   { width: 104px; height: 104px; }
    .mts-thumb i { font-size: .8rem; padding: 4px 5px; }
}
#mts-visor {
    position: fixed; inset: 0; z-index: 2000; display: none;
    align-items: center; justify-content: center; flex-direction: column;
    background: rgba(10,14,25,.88); padding: 20px; cursor: zoom-out;
}
#mts-visor.show { display: flex; animation: mtsFade .15s ease; }
#mts-visor img {
    max-width: 100%; max-height: calc(100vh - 90px); border-radius: 10px;
    box-shadow: 0 10px 40px rgba(0,0,0,.5); cursor: default;
}
#mts-visor-cap { color: rgba(255,255,255,.75); font-size: .82rem; margin-top: 12px; text-align: center; }
#mts-visor-close {
    position: absolute; top: 14px; right: 14px; width: 38px; height: 38px;
    border: none; border-radius: 50%; background: rgba(255,255,255,.15); color: #fff; font-size: 1.1rem;
}
@keyframes mtsFade { from { opacity: 0; } to { opacity: 1; } }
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
    <button type="button" class="mts-stat active" data-filter="all" data-label="Paquetes"><b style="color:#3a5298;"><?= $total ?></b><span>Total</span></button>
    <button type="button" class="mts-stat" data-filter="entregado" data-label="Entregados"><b style="color:#28a745;"><?= $entregados ?></b><span>Entregados</span></button>
    <button type="button" class="mts-stat" data-filter="noretirado" data-label="No retirados"><b style="color:#fd7e14;"><?= $noRetirados ?></b><span>No retirados</span></button>
    <button type="button" class="mts-stat" data-filter="casillero" data-label="Casillero"><b style="color:#17a2b8;"><?= $casillero ?></b><span>Casillero</span></button>
</div>

<?php if (!$finalizado && $pendientes > 0): ?>
    <div class="alert alert-info py-2 small">
        <i class="fa-solid fa-circle-info mr-1"></i>
        Este seguimiento aún no se ha cerrado: <?= $pendientes ?> paquete(s) siguen asignados.
    </div>
<?php endif; ?>

<h6 class="font-weight-bold mb-2" style="color:#1d2744;">
    <i class="fa-solid fa-boxes-stacked mr-1"></i> <span id="mts-filter-title">Paquetes (<?= $total ?>)</span>
</h6>

<?php foreach ($detalles as $d):
    if ($d->tipo_servicio == 1)      $destino = $d->puntofijo_nombre ?: '—';
    elseif ($d->tipo_servicio == 2)  $destino = $d->destino_personalizado ?: '—';
    elseif ($d->tipo_servicio == 3)  $destino = 'Recolecta: ' . ($d->lugar_recolecta_paquete ?: '?') . ' → ' . ($d->destino_personalizado ?: '?');
    else                             $destino = $d->puntofijo_nombre ?: 'Casillero';
    $fotoUrl = (!empty($d->foto) && $d->foto !== 'null') ? base_url('upload/paquetes/' . rawurlencode($d->foto)) : null;
?>
    <?php
    // Misma regla que los contadores de arriba, para que cada filtro muestre lo que cuenta.
    $cat = match (true) {
        $d->status === 'entregado'                                          => 'entregado',
        in_array($d->status, ['no_retirado', 'recolecta_fallida'], true)    => 'noretirado',
        $d->status === 'en_casillero_externo'                               => 'casillero',
        default                                                             => 'otro',
    };
    ?>
    <div class="mts-pkg st-<?= esc($d->status) ?>" data-cat="<?= $cat ?>">
        <div class="mts-pkg-body">
            <div class="mts-pkg-data">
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
            </div>
            <?php if ($fotoUrl): ?>
                <button type="button" class="mts-thumb" data-foto="<?= esc($fotoUrl) ?>"
                        data-caption="Paquete #<?= esc($d->package_id) ?> — <?= esc($d->cliente ?? '') ?>"
                        title="Ver foto">
                    <img src="<?= esc($fotoUrl) ?>" alt="Foto del paquete #<?= esc($d->package_id) ?>" loading="lazy"
                         onerror="this.closest('.mts-thumb').remove()">
                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                </button>
            <?php endif; ?>
        </div>
        <?php if (!empty($d->note)): ?>
            <div class="mts-note"><i class="fa-solid fa-comment-dots mr-1"></i><?= esc($d->note) ?></div>
        <?php endif; ?>
    </div>
<?php endforeach; ?>

<p class="mts-filter-empty text-center text-muted py-3">No hay paquetes en este filtro.</p>

<div class="mt-3 mb-4">
    <a href="<?= base_url('mis-trackings') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left mr-1"></i> Volver a mis trackings
    </a>
</div>

<div id="mts-visor" role="dialog" aria-modal="true" aria-label="Foto del paquete">
    <button type="button" id="mts-visor-close" aria-label="Cerrar">&times;</button>
    <img id="mts-visor-img" src="" alt="">
    <div id="mts-visor-cap"></div>
</div>

<script>
(function () {
    const botones = document.querySelectorAll('.mts-stat[data-filter]');
    const pkgs    = document.querySelectorAll('.mts-pkg[data-cat]');
    const titulo  = document.getElementById('mts-filter-title');
    const vacio   = document.querySelector('.mts-filter-empty');

    function aplicar(filtro, label) {
        botones.forEach(b => b.classList.toggle('active', b.dataset.filter === filtro));
        let visibles = 0;
        pkgs.forEach(p => {
            const ok = filtro === 'all' || p.dataset.cat === filtro;
            p.style.display = ok ? '' : 'none';
            if (ok) visibles++;
        });
        titulo.textContent = label + ' (' + visibles + ')';
        vacio.style.display = visibles === 0 ? 'block' : '';
    }

    // Tocar el filtro activo (o Total) vuelve a mostrar todos.
    botones.forEach(b => b.addEventListener('click', () => {
        if (b.classList.contains('active') && b.dataset.filter !== 'all') aplicar('all', 'Paquetes');
        else aplicar(b.dataset.filter, b.dataset.label);
    }));
})();

(function () {
    const visor = document.getElementById('mts-visor');
    const img   = document.getElementById('mts-visor-img');
    const cap   = document.getElementById('mts-visor-cap');

    function abrir(url, texto) {
        img.src = url;
        img.alt = texto;
        cap.textContent = texto;
        visor.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function cerrar() {
        visor.classList.remove('show');
        img.src = '';
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.mts-thumb').forEach(b =>
        b.addEventListener('click', () => abrir(b.dataset.foto, b.dataset.caption))
    );
    // Se cierra tocando fuera de la foto, con la X o con Escape.
    visor.addEventListener('click', e => { if (e.target !== img) cerrar(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && visor.classList.contains('show')) cerrar(); });
})();
</script>

<?= $this->endSection() ?>
