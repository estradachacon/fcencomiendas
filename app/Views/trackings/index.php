<?= $this->extend('Layouts/mainbody') ?>
<?= $this->section('content') ?>

<style>
/* ── Hero ── */
.tk-hero {
    background: linear-gradient(135deg, #0e1525 0%, #1d2744 100%);
    border-radius: 10px;
    padding: 20px 24px;
    margin-bottom: 20px;
    color: #fff;
    display: flex;
    align-items: center;
    gap: 16px;
}
.tk-hero-icon {
    width: 48px; height: 48px;
    background: rgba(255,255,255,.12);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem; flex-shrink: 0;
}
.tk-hero h4 { margin: 0; font-size: 1.15rem; font-weight: 700; }
.tk-hero p  { margin: 0; font-size: .8rem; color: #aac8ff; }

/* ── Filtros ── */
.filter-panel {
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 16px 20px;
    margin-bottom: 18px;
}
.filter-panel label {
    font-weight: 600; font-size: 11px;
    color: #6c757d; text-transform: uppercase;
    letter-spacing: .4px; margin-bottom: 4px; display: block;
}
.filter-panel .select2-container--bootstrap4 .select2-selection--single {
    height: 31px; border-color: #ced4da; border-radius: .2rem;
}
.filter-panel .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
    line-height: 29px; font-size: 13px; padding-left: 8px; color: #495057;
}
.filter-panel .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow {
    display: none;
}
.filter-panel .select2-container--bootstrap4 .select2-selection--single .select2-selection__placeholder {
    line-height: 29px; font-size: 13px; color: #868e96;
}
/* Select2 4.1: la lista (ul) y el buscador son hermanos; todo en una fila fija de 31px. */
.filter-panel .select2-container--bootstrap4 .select2-selection--multiple {
    display: flex !important; flex-wrap: nowrap; align-items: center;
    height: 31px !important; min-height: 31px !important;
    padding: 0 6px; overflow: hidden;
    border-color: #ced4da; border-radius: .2rem;
}
.filter-panel .select2-container--bootstrap4 .select2-selection--multiple .select2-selection__rendered {
    display: flex !important; flex-wrap: nowrap; align-items: center; gap: 3px;
    flex: 0 1 auto; min-width: 0; overflow: hidden;
    padding: 0; margin: 0; list-style: none;
}
.filter-panel .select2-container--bootstrap4 .select2-selection--multiple .select2-selection__choice {
    background: #e0ecff; border: 1px solid #b6cdf5; color: #1d2744;
    border-radius: 12px; font-size: 11px; font-weight: 600;
    height: 21px; line-height: 19px; padding: 0 8px 0 4px; margin: 0 !important;
    display: inline-flex; align-items: center; flex: 0 1 auto; min-width: 0;
    overflow: hidden; white-space: nowrap; text-overflow: ellipsis;
    position: static;
}
.filter-panel .select2-container--bootstrap4 .select2-selection--multiple .select2-selection__choice__remove {
    position: static; color: #3a5298; margin: 0 4px 0 0; padding: 0;
    border: none; background: transparent; font-size: 13px; line-height: 1;
}
.filter-panel .select2-container--bootstrap4 .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: #dc3545; background: transparent;
}
.filter-panel .select2-container--bootstrap4 .select2-selection--multiple .select2-search--inline {
    display: flex; align-items: center; flex: 1 1 30px; min-width: 30px;
    height: 21px; margin: 0 0 0 3px; float: none;
}
.filter-panel .select2-container--bootstrap4 .select2-selection--multiple .select2-search__field {
    height: 21px !important; line-height: 21px; width: 100% !important;
    margin: 0 !important; padding: 0; border: 0;
    resize: none; overflow: hidden; white-space: nowrap;
    font-size: 13px; color: #495057; font-family: inherit;
}
.filter-panel .select2-container--bootstrap4 .select2-selection__placeholder {
    font-size: 13px; color: #868e96;
}
.filter-panel .select2-container--bootstrap4.select2-container--focus .select2-selection {
    border-color: #3a5298; box-shadow: 0 0 0 .15rem rgba(58,82,152,.2);
}
.filter-panel .select2-container--bootstrap4 .select2-dropdown .select2-results__option {
    font-size: 13px; padding: 5px 10px;
}

/* ── Tabla desktop ── */
.trk-table { font-size: 13.5px; }
.trk-table thead th {
    background: #1d2744; color: #000000;
    font-size: 11px; text-transform: uppercase;
    letter-spacing: .4px; padding: 10px 12px;
    border: none; white-space: nowrap;
}
.trk-table tbody td { padding: 10px 12px; vertical-align: middle; border-color: #f0f0f0; }
.trk-table tbody tr:hover td { background: #f8faff; }

.trk-id    { font-weight: 700; color: #1d2744; font-size: 14px; }
.trk-date-sep td {
    background: #f1f5f9 !important;
    color: #3a5298; font-weight: 700;
    font-size: 11px; letter-spacing: .3px;
    padding: 6px 12px !important;
    border-top: 2px solid #dbe4f0 !important;
}

/* ── Badges de estado ── */
.tk-badge {
    display: inline-block; padding: 3px 10px;
    border-radius: 20px; font-size: 11px; font-weight: 700;
}
.tk-badge-asignado   { background: #dbeafe; color: #1e3a5f; }
.tk-badge-finalizado { background: #d1fae5; color: #065f24; }

/* ── Botones de acción directo ── */
.trk-actions .btn { padding: 3px 8px; font-size: 12px; }

/* ── Cards mobile ── */
.trk-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 14px 16px;
    margin-bottom: 10px;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
}
.trk-card-top {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 8px;
}
.trk-card-id { font-weight: 700; font-size: 15px; color: #1d2744; }
.trk-card-row {
    display: flex; justify-content: space-between;
    font-size: 12.5px; padding: 3px 0;
    border-bottom: 1px solid #f3f4f6;
}
.trk-card-row:last-child { border-bottom: none; }
.trk-card-lbl { color: #9ca3af; font-size: 11px; min-width: 70px; }
.trk-card-val { color: #1d2744; font-weight: 500; text-align: right; }
.trk-card-actions { margin-top: 10px; display: flex; gap: 6px; }
.trk-card-actions .btn { flex: 1; font-size: 12px; padding: 5px; }

/* ── Selección para viñetas NR ── */
.nr-toolbar { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 12px; }
.nr-toolbar .nr-hint { font-size: 12px; color: #6c757d; }
.nr-col, .nr-mob, #btnNrProcesar, .nr-hint { display: none; }
.nr-mode .nr-col { display: table-cell; }
.nr-mode .nr-mob { display: inline-flex; }
.nr-mode .nr-hint { display: inline; }
.nr-col { width: 36px; text-align: center; }
.nr-chk { width: 17px; height: 17px; cursor: pointer; vertical-align: middle; }
.nr-mob { align-items: center; gap: 6px; margin-right: 8px; }
.nr-count { font-size: 11px; color: #b45309; font-weight: 600; }
#btnNrModo.nr-btn-activo, #btnNrModo.nr-btn-activo:hover, #btnNrModo.nr-btn-activo:focus { color: #6c757d; }
.nr-day-lbl { display: none; margin-right: 8px; vertical-align: middle; }
.nr-mode .nr-day-lbl { display: inline-block; }
.nr-day-mob {
    display: none; align-items: center; gap: 8px; width: 100%;
    margin: 4px 0 8px; padding: 6px 12px; border-radius: 8px;
    background: #f1f5f9; color: #3a5298; font-weight: 700; font-size: 12px; cursor: pointer;
}
.nr-mode .nr-day-mob { display: flex; }
.nr-mode tr.nr-selected td { background: #fff8e6 !important; }
.nr-mode .trk-card.nr-selected { border-color: #f0b429; background: #fffbf0; }

/* ── Animación de carga ── */
#trkLoader {
    position: fixed; inset: 0; z-index: 2000;
    background: rgba(248,250,255,.75); backdrop-filter: blur(2px);
    display: none; align-items: center; justify-content: center; flex-direction: column; gap: 12px;
}
#trkLoader.show { display: flex; }
#trkLoader .trk-spin {
    width: 46px; height: 46px; border-radius: 50%;
    border: 4px solid #dbe4f0; border-top-color: #1d2744;
    animation: trkSpin .8s linear infinite;
}
#trkLoader .trk-load-txt { font-size: 13px; font-weight: 600; color: #1d2744; }
@keyframes trkSpin { to { transform: rotate(360deg); } }

/* ── Paginación ── */
.pagination .page-item.active .page-link { background: #1d2744; border-color: #1d2744; }
.pagination .page-link { color: #1d2744; }
</style>

<?php
function tkBadge($status) {
    if ($status === 'finalizado') return '<span class="tk-badge tk-badge-finalizado">Finalizado</span>';
    return '<span class="tk-badge tk-badge-asignado">Asignado</span>';
}
?>

<div id="trkLoader" role="status" aria-live="polite">
    <div class="trk-spin"></div>
    <div class="trk-load-txt">Cargando trackings…</div>
</div>

<!-- ── Hero ── -->
<div class="tk-hero">
    <div class="tk-hero-icon"><i class="fa-solid fa-route"></i></div>
    <div class="flex-grow-1">
        <h4>Trackings</h4>
        <p>Seguimiento de entregas por motorista</p>
    </div>
    <?php if (tienePermiso('crear_tracking')): ?>
        <a href="<?= base_url('tracking/new') ?>" class="btn btn-warning btn-sm font-weight-bold">
            <i class="fa-solid fa-plus mr-1"></i> Nuevo
        </a>
    <?php endif; ?>
</div>

<!-- ── Filtros ── -->
<div class="filter-panel">
    <form method="GET" action="<?= base_url('tracking') ?>">
        <div class="row">
            <div class="col-6 col-md-3 mb-3">
                <label><i class="fa-solid fa-user-tie mr-1"></i> Motorista</label>
                <select name="motorista_id" id="filter_motorista" class="form-control form-control-sm">
                    <option value="">Todos</option>
                    <?php foreach ($motoristas as $m): ?>
                        <option value="<?= $m['id'] ?>" <?= ($filter_motorista_id == $m['id']) ? 'selected' : '' ?>>
                            <?= esc($m['user_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-3 mb-3">
                <label><i class="fa-solid fa-route mr-1"></i> Ruta</label>
                <select name="ruta_id" id="filter_ruta" class="form-control form-control-sm">
                    <option value="">Todas</option>
                    <?php foreach ($rutas as $r): ?>
                        <option value="<?= $r->id ?>" <?= ($filter_ruta_id == $r->id) ? 'selected' : '' ?>>
                            <?= esc($r->route_name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-2 mb-3">
                <label><i class="fa-solid fa-layer-group mr-1"></i> Estado</label>
                <select class="form-control form-control-sm js-status-select" name="status[]" multiple>
                    <?php foreach ($statusList as $st): ?>
                        <option value="<?= $st ?>" <?= (!empty($filter_status) && in_array($st, $filter_status)) ? 'selected' : '' ?>>
                            <?= ucfirst($st) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-2 mb-3">
                <label><i class="fa-solid fa-hashtag mr-1"></i> ID</label>
                <input type="text" name="search_id" class="form-control form-control-sm" placeholder="Ej: 123" value="<?= esc($filter_search_id) ?>">
            </div>

            <div class="col-6 col-md-1 mb-3">
                <label><i class="fa-solid fa-calendar-day mr-1"></i> Desde</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="<?= esc($filter_date_from) ?>">
            </div>

            <div class="col-6 col-md-1 mb-3">
                <label><i class="fa-solid fa-calendar-day mr-1"></i> Hasta</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="<?= esc($filter_date_to) ?>">
            </div>
        </div>

        <div class="d-flex justify-content-end align-items-center flex-wrap" style="gap:8px;">
            <div class="d-flex align-items-center mr-auto" style="gap:6px;">
                <span class="small text-muted">Mostrar</span>
                <select name="per_page" class="form-control form-control-sm" style="width:auto;" onchange="document.getElementById('trkLoader').classList.add('show'); this.form.submit()">
                    <?php foreach ($perPageOptions as $n): ?>
                        <option value="<?= $n ?>" <?= $perPage === $n ? 'selected' : '' ?>><?= $n ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="small text-muted">por página</span>
            </div>
            <a href="<?= base_url('tracking') ?>" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-eraser mr-1"></i> Limpiar
            </a>
            <button type="submit" class="btn btn-sm btn-primary px-4">
                <i class="fa-solid fa-magnifying-glass mr-1"></i> Filtrar
            </button>
        </div>
    </form>
</div>

<!-- ── Viñetas de no retirados (varios trackings) ── -->
<div id="nrWrap">
<div class="nr-toolbar">
    <button type="button" id="btnNrModo" class="btn btn-sm btn-warning font-weight-bold">
        <i class="fa-solid fa-tags mr-1"></i> <span>Imprimir viñetas de NR</span>
    </button>
    <button type="button" id="btnNrProcesar" class="btn btn-sm btn-warning font-weight-bold">
        <i class="fa-solid fa-print mr-1"></i> Procesar viñetas (<span id="nrSelCount">0</span>)
    </button>
</div>

<!-- ── Tabla (desktop) ── -->
<div class="d-none d-md-block table-responsive">
    <table class="table table-bordered trk-table">
        <thead>
            <tr class="text-dark">
                <th class="nr-col"><input type="checkbox" class="nr-chk" id="nrAll" title="Seleccionar todos"></th>
                <th style="width:70px;">ID</th>
                <th>Motorista</th>
                <th>Ruta</th>
                <th style="width:110px;">Fecha</th>
                <th style="width:110px;">Estado</th>
                <th style="width:160px;" class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($trackings)): ?>
                <?php
                $currentDate = null;
                foreach ($trackings as $t):
                    $fmtDate = date('d/m/Y', strtotime($t->date));
                    if ($currentDate !== $fmtDate):
                        $currentDate = $fmtDate;
                ?>
                    <tr class="trk-date-sep">
                        <td colspan="7">
                            <label class="nr-day-lbl mb-0">
                                <input type="checkbox" class="nr-chk nr-day" data-day="<?= $fmtDate ?>" title="Seleccionar los trackings de este día">
                            </label>
                            <i class="fa-solid fa-calendar-check mr-2"></i><?= $currentDate ?>
                        </td>
                    </tr>
                <?php endif; ?>
                <tr data-nr-row="<?= $t->id ?>">
                    <td class="nr-col">
                        <input type="checkbox" class="nr-chk nr-item" value="<?= $t->id ?>" data-day="<?= $fmtDate ?>" data-nr="<?= (int) $t->total_nr ?>">
                    </td>
                    <td>
                        <span class="trk-id">#<?= $t->id ?></span>
                        <div class="nr-count nr-hint"><?= (int) $t->total_nr ?> NR</div>
                    </td>
                    <td><?= esc($t->motorista_name) ?> <span class="text-muted small">(total <?= (int) $t->total_paquetes ?> paq.)</span></td>
                    <td><?= esc($t->route_name ?? '—') ?></td>
                    <td><?= $fmtDate ?></td>
                    <td><?= tkBadge($t->status ?? 'asignado') ?></td>
                    <td class="text-center">
                        <div class="trk-actions d-flex justify-content-center" style="gap:4px;">
                            <a href="<?= base_url('tracking/'.$t->id) ?>" class="btn btn-sm btn-outline-info" title="Ver detalle">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="<?= base_url('tracking-pdf/'.$t->id) ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="PDF">
                                <i class="fa-solid fa-file-pdf"></i>
                            </a>
                            <a href="<?= base_url('tracking-labels/'.$t->id) ?>" target="_blank" class="btn btn-sm btn-outline-warning" title="Viñetas">
                                <i class="fa-solid fa-tags"></i>
                            </a>
                            <?php if ($t->status !== 'finalizado'): ?>
                                <a href="<?= base_url('tracking-rendicion/'.$t->id) ?>" class="btn btn-sm btn-outline-success" title="Rendición">
                                    <i class="fa-solid fa-truck"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="fa-solid fa-inbox fa-2x mb-2 d-block"></i>
                        No se encontraron resultados
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- ── Cards (mobile) ── -->
<div class="d-md-none">
    <?php if (!empty($trackings)): ?>
        <?php $currentDateMob = null; foreach ($trackings as $t): ?>
            <?php $fmtDate = date('d/m/Y', strtotime($t->date)); ?>
            <?php if ($currentDateMob !== $fmtDate): $currentDateMob = $fmtDate; ?>
                <label class="nr-day-mob">
                    <input type="checkbox" class="nr-chk nr-day" data-day="<?= $fmtDate ?>">
                    <i class="fa-solid fa-calendar-check"></i> <?= $fmtDate ?>
                </label>
            <?php endif; ?>
            <div class="trk-card" data-nr-row="<?= $t->id ?>">
                <div class="trk-card-top">
                    <span>
                        <label class="nr-mob mb-0">
                            <input type="checkbox" class="nr-chk nr-item" value="<?= $t->id ?>" data-day="<?= $fmtDate ?>" data-nr="<?= (int) $t->total_nr ?>">
                            <span class="nr-count"><?= (int) $t->total_nr ?> NR</span>
                        </label>
                        <span class="trk-card-id">#<?= $t->id ?></span>
                    </span>
                    <?= tkBadge($t->status ?? 'asignado') ?>
                </div>
                <div class="trk-card-row">
                    <span class="trk-card-lbl">Motorista</span>
                    <span class="trk-card-val"><?= esc($t->motorista_name) ?> <span class="text-muted small">(total <?= (int) $t->total_paquetes ?> paq.)</span></span>
                </div>
                <div class="trk-card-row">
                    <span class="trk-card-lbl">Ruta</span>
                    <span class="trk-card-val"><?= esc($t->route_name ?? '—') ?></span>
                </div>
                <div class="trk-card-row">
                    <span class="trk-card-lbl">Fecha</span>
                    <span class="trk-card-val"><?= $fmtDate ?></span>
                </div>
                <div class="trk-card-actions">
                    <a href="<?= base_url('tracking/'.$t->id) ?>" class="btn btn-sm btn-outline-info">
                        <i class="fa-solid fa-eye mr-1"></i> Ver
                    </a>
                    <a href="<?= base_url('tracking-pdf/'.$t->id) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="fa-solid fa-file-pdf"></i>
                    </a>
                    <a href="<?= base_url('tracking-labels/'.$t->id) ?>" target="_blank" class="btn btn-sm btn-outline-warning">
                        <i class="fa-solid fa-tags"></i>
                    </a>
                    <?php if ($t->status !== 'finalizado'): ?>
                        <a href="<?= base_url('tracking-rendicion/'.$t->id) ?>" class="btn btn-sm btn-outline-success">
                            <i class="fa-solid fa-truck mr-1"></i> Rendir
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-center text-muted py-5">
            <i class="fa-solid fa-inbox fa-2x mb-2 d-block"></i>
            No se encontraron resultados
        </div>
    <?php endif; ?>
</div>

</div><!-- /#nrWrap -->

<!-- ── Paginación ── -->
<div class="d-flex justify-content-center mt-3">
    <?= $pager->links('default', 'bitacora_pagination') ?>
</div>

<script>
$(document).ready(function () {
    $('#filter_motorista, #filter_ruta').select2({
        theme: 'bootstrap4', width: '100%',
        allowClear: true, placeholder: 'Seleccionar...'
    });
    $('.js-status-select').select2({
        theme: 'bootstrap4',
        allowClear: true
    });
});

(function () {
    const wrap     = document.getElementById('nrWrap');
    const btnModo  = document.getElementById('btnNrModo');
    const btnProc  = document.getElementById('btnNrProcesar');
    const countEl  = document.getElementById('nrSelCount');
    const chkAll   = document.getElementById('nrAll');
    const items    = () => document.querySelectorAll('.nr-item');

    // Cada tracking tiene casilla en la tabla y en la tarjeta móvil: se cuentan por ID.
    function seleccion() {
        const sel = new Map();
        items().forEach(c => { if (c.checked) sel.set(c.value, Number(c.dataset.nr) || 0); });
        return sel;
    }

    function refrescar() {
        const sel = seleccion();
        countEl.textContent = sel.size;
        btnProc.style.display = sel.size > 0 ? 'inline-block' : '';
        document.querySelectorAll('[data-nr-row]').forEach(el => {
            el.classList.toggle('nr-selected', sel.has(el.dataset.nrRow));
        });
        const total = new Set([...items()].map(c => c.value)).size;
        if (chkAll) {
            chkAll.checked = total > 0 && sel.size === total;
            chkAll.indeterminate = sel.size > 0 && sel.size < total;
        }

        // Casilla del día: marcada si están todos, a medias si solo algunos.
        document.querySelectorAll('.nr-day').forEach(d => {
            const delDia = new Set([...document.querySelectorAll('.nr-item[data-day="' + d.dataset.day + '"]')].map(c => c.value));
            const marcados = [...delDia].filter(id => sel.has(id)).length;
            d.checked = delDia.size > 0 && marcados === delDia.size;
            d.indeterminate = marcados > 0 && marcados < delDia.size;
        });
    }

    btnModo.addEventListener('click', () => {
        const activo = wrap.classList.toggle('nr-mode');
        btnModo.querySelector('span').textContent = activo ? 'Cancelar selección' : 'Imprimir viñetas de NR';
        btnModo.classList.toggle('nr-btn-activo', activo);
        if (!activo) items().forEach(c => c.checked = false);
        refrescar();
    });

    document.addEventListener('change', e => {
        if (e.target === chkAll) {
            items().forEach(c => c.checked = chkAll.checked);
        } else if (e.target.classList.contains('nr-day')) {
            document.querySelectorAll('.nr-item[data-day="' + e.target.dataset.day + '"]').forEach(c => c.checked = e.target.checked);
        } else if (e.target.classList.contains('nr-item')) {
            document.querySelectorAll('.nr-item[value="' + e.target.value + '"]').forEach(c => c.checked = e.target.checked);
        } else {
            return;
        }
        refrescar();
    });

    btnProc.addEventListener('click', () => {
        const sel = seleccion();
        const ids = [...sel.keys()];
        const nr  = [...sel.values()].reduce((a, b) => a + b, 0);

        if (nr === 0) {
            Swal.fire({
                icon: 'info',
                title: 'Sin paquetes no retirados',
                text: 'Los trackings seleccionados no tienen paquetes no retirados para imprimir.'
            });
            return;
        }

        const url = '<?= base_url('tracking-labels-nr') ?>?ids=' + ids.join(',');
        // Enlace real como confirmar: abrir pestañas desde un callback de Swal lo bloquean algunos móviles.
        Swal.fire({
            icon: 'info',
            title: 'Viñetas de no retirados',
            html: 'Se van a generar <b>' + nr + '</b> viñeta(s) de paquetes <b>no retirados</b> de <b>' +
                  ids.length + '</b> tracking(s), en un solo PDF.' +
                  '<div class="mt-3">' +
                  '<a href="' + url + '" target="_blank" class="swal2-confirm swal2-styled" id="btn-nr-multi-ok">' +
                  '<i class="fa-solid fa-print"></i> Generar viñetas</a>' +
                  '<button type="button" class="swal2-cancel swal2-styled" onclick="Swal.close()">Cancelar</button>' +
                  '</div>',
            showConfirmButton: false,
            didOpen: () => document.getElementById('btn-nr-multi-ok').addEventListener('click', () => Swal.close())
        });
    });
})();
</script>

<script>
(function () {
    const loader = document.getElementById('trkLoader');
    const mostrar = () => loader.classList.add('show');

    document.querySelector('.filter-panel form').addEventListener('submit', mostrar);
    document.querySelectorAll('.filter-panel a[href], .pagination a.page-link[href]').forEach(a => {
        a.addEventListener('click', e => {
            if (e.ctrlKey || e.metaKey || e.shiftKey || a.target === '_blank') return;
            mostrar();
        });
    });

    // Al volver con "Atrás" el navegador restaura la página tal cual: quitar el loader.
    window.addEventListener('pageshow', () => loader.classList.remove('show'));
})();
</script>

<?= $this->endSection() ?>
