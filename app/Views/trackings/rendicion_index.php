<?= $this->extend('Layouts/mainbody') ?>
<?= $this->section('content') ?>
<style>
    .muteado {
        background-color: #e9ecef !important;
        color: #6c757d !important;
        text-decoration: line-through;
    }

    .bg-danger-light {
        background-color: #ffe5e5 !important;
    }

    .bg-warning-light {
        background-color: #fff3cd !important;
    }

    .bg-info-light {
        background-color: #d1e7dd !important;
        color: #0f5132;
    }

    .badge-pill {
        display: inline-block;
        padding: 0.25em 0.6em;
        font-size: 0.75rem;
        font-weight: 600;
        border-radius: 999px;
        margin-left: 0.5rem;
    }

    .bg-success-light {
        background-color: #d4edda !important;
    }

    .bg-info-light {
        background-color: #cce5ff !important;
    }

    /* Este es para el selector de casillero externo */
    .casillero-container {
        max-height: 0;
        overflow: hidden;
        transition: all .3s ease;
        margin-top: 5px;
    }

    .casillero-container.active {
        max-height: 60px;
    }

    .bg-pago-directo {
        background-color: #eaf7ea !important;
    }

    .select-muteado {
        background-color: #e9ecef !important;
        pointer-events: none;
        opacity: .7;
    }

    .stat-box {
        background: #ffffff;
        border-radius: 8px;
        padding: 12px 8px;
        border: 1px solid #e5e5e5;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
        transition: all .2s ease;
    }

    .stat-box:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, .12);
    }

    .stat-number {
        font-size: 1.6rem;
        font-weight: 700;
        color: #343a40;
    }

    .stat-label {
        font-size: 0.8rem;
        color: #6c757d;
    }

    /* colores por tipo */
    .stat-exito {
        color: #198754;
    }

    .stat-warning {
        color: #ffc107;
    }

    .stat-danger {
        color: #dc3545;
    }

    .stat-info {
        color: #0dcaf0;
    }

    .stat-primary {
        color: #0d6efd;
    }

    /* ── Cobro dividido en varias cuentas ── */
    .cuenta-cell { min-width: 170px; }
    .split-btn { font-size: 12px; text-decoration: none !important; }
    .split-resumen:empty { display: none; }
    .split-resumen { display: flex; flex-wrap: wrap; gap: 4px; align-items: center; }
    .split-chip {
        display: inline-block; background: #eef2ff; border: 1px solid #c7d4f5; color: #1d2744;
        border-radius: 12px; padding: 1px 8px; font-size: 11px; font-weight: 600; white-space: nowrap;
    }
    .split-acciones { width: 100%; font-size: 11px; }
    .split-acciones a { cursor: pointer; margin-right: 8px; }
    .split-linea { display: flex; gap: 6px; align-items: center; margin-bottom: 8px; }
    .split-linea select { flex: 1 1 auto; min-width: 0; }
    .split-linea input { width: 120px; flex: 0 0 120px; text-align: right; }
    .split-titulo   { font-size: 11px; text-transform: uppercase; letter-spacing: .5px; color: #6c757d; font-weight: 600; }
    #splitCliente   { font-weight: 700; margin: 2px 0 0; line-height: 1.2; }
    .split-vendedor { font-size: 13px; color: #6c757d; }
    .split-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 14px; }
    .split-stat {
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        padding: 8px 4px; border-radius: 8px; background: #f8f9fa; border: 1px solid #eef0f3;
    }
    .split-stat b    { font-size: 1.05rem; font-weight: 800; color: #1d2744; line-height: 1.2; }
    .split-stat span { font-size: 10px; text-transform: uppercase; letter-spacing: .4px; color: #8a94a6; margin-top: 2px; }
    #splitRestanteBox.ok  b { color: #1e9e57; }
    #splitRestanteBox.bad b { color: #d97706; }
    .split-estado { margin-top: 10px; font-size: 12px; color: #8a94a6; min-height: 18px; }
</style>
<div class="row">
    <div class="col-md-12">

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h4>Rendición del motorista: <?= esc($motoristaNombre) ?></h4>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i><?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>
                <form method="post"
                    action="<?= base_url('tracking-rendicion/save') ?>"
                    onsubmit="return confirmarRendicion(event);">

                    <input type="hidden" name="tracking_id" value="<?= $tracking->id ?>">
                    <input type="hidden" name="total_efectivo" id="input-total-efectivo">
                    <input type="hidden" name="total_otras_cuentas" id="input-total-otras">
                    <input type="hidden" name="total_directo" id="input-total-directo">


                    <h5>Seleccionar estado de los paquetes</h5>

                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>

                                <th style="width:5%" class="text-center">
                                    Fallido
                                </th>

                                <th style="width:5%" class="text-center">
                                    Solo<br>Recolecta
                                </th>

                                <th style="width:7%" class="text-center">
                                    Casillero<br>externo
                                </th>
                                <th style="width:7%" class="text-center">
                                    Cliente pagó al vendedor
                                </th>
                                <th style="width:6%">
                                    ID<br>Paquete
                                </th>

                                <th style="width:22%">
                                    Vendedor → Cliente
                                </th>

                                <th style="width:22%">
                                    Destino / Tipo
                                </th>

                                <th style="width:8%" class="text-right">
                                    Monto
                                </th>

                                <th style="width:10%" class="text-right">
                                    Aporte<br>Rendición
                                </th>

                                <th style="width:8%">
                                    Cuenta
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($detalles as $p): ?>
                                <?php
                                $destino = '';
                                $destinoPartes = [];

                                switch ((int) $p->tipo_servicio) {
                                    case 1:
                                        $destino = 'Punto fijo → ' . ($p->puntofijo_nombre ?? 'Sin info');
                                        $destinoPartes[] = $destino;
                                        break;
                                    case 2:
                                        $destino = 'Personalizado → ' . ($p->destino_personalizado ?? 'Sin info');
                                        $destinoPartes[] = $destino;
                                        break;
                                    case 3:
                                        $destino = 'Recolección → ' . ($p->lugar_recolecta_paquete ?? 'Sin info');
                                        $destinoPartes[] = 'Recolección'; // Marcador de parte
                                        if (!empty($p->destino_personalizado)) {
                                            $destino .= ' → Entregar en: ' . $p->destino_personalizado;
                                            $destinoPartes[] = 'Entrega Personalizada'; // Marcador de parte
                                        }
                                        if (!empty($p->puntofijo_nombre)) {
                                            $destino .= ' → Punto fijo: ' . $p->puntofijo_nombre;
                                            $destinoPartes[] = 'Entrega Punto Fijo'; // Marcador de parte
                                        }
                                        break;
                                    default:
                                        $destino = 'No definido';
                                }

                                // Recalculamos el conteo de destinos aquí
                                $destinoCount = count($destinoPartes);

                                // Clase inicial y tooltip
                                $rowClass = '';
                                $tooltip = '';
                                if ($p->status == 'regresado') {
                                    if ($p->tipo_servicio == 3) {
                                        $rowClass = ($destinoCount > 1) ? 'bg-warning' : 'bg-danger-light';
                                        $tooltip = ($destinoCount > 1) ? 'No retirado' : 'Recolección fallida';
                                    } else {
                                        $rowClass = 'bg-warning';
                                        $tooltip = 'No retirado';
                                    }
                                }

                                // Badge tipo entrega
                                $tipoBadge = '';
                                $badgeColor = '';
                                if ($p->tipo_servicio == 3) {
                                    if ($destinoCount === 1) {
                                        $tipoBadge = 'Recolección Única';
                                        $badgeColor = 'bg-danger-light';
                                    } else {
                                        $tipoBadge = 'Recol. + Entrega';
                                        $badgeColor = 'bg-info-light'; // Cambio a éxito total
                                    }
                                } elseif ($p->tipo_servicio == 1) {
                                    $tipoBadge = 'Punto Fijo';
                                    $badgeColor = 'bg-info-light';
                                } elseif ($p->tipo_servicio == 2) {
                                    $tipoBadge = 'Personalizado';
                                    $badgeColor = 'bg-info-light';
                                }
                                ?>
                                <tr class="paquete-row <?= $rowClass ?>" title="<?= $tooltip ?>"
                                    data-detail="<?= $p->id ?>"
                                    data-pkg="<?= $p->package_id ?>"
                                    data-cliente="<?= esc($p->cliente ?? '') ?>"
                                    data-vendedor="<?= esc($p->vendedor ?? '') ?>"
                                    data-tipo="<?= $p->tipo_servicio ?>"
                                    data-destinos="<?= $destinoCount ?>"
                                    data-monto="<?= $p->monto ?>"
                                    data-toggle="<?= $p->toggle_pago_parcial ?>"
                                    data-flete-total="<?= $p->flete_total ?>"
                                    data-flete-pagado="<?= $p->flete_pagado ?>"
                                    data-flete-rendido="<?= (int) $p->flete_rendido ?>">

                                    <td class="text-center aporte-monto">
                                        <input type="checkbox" class="regresado-checkbox" name="regresados[]"
                                            value="<?= $p->id ?>" data-monto="<?= $p->monto ?? 0 ?>"
                                            <?= ($p->status == 'regresado' ? 'checked' : '') ?>>
                                    </td>

                                    <td class="text-center">
                                        <?php
                                        $isRecolectaMultiple = (
                                            $p->tipo_servicio == 3
                                            && $destinoCount >= 2
                                            && $p->package_status !== 'asignado_para_entrega'   // ✔ Aquí ya usas el status REAL del paquete
                                        );

                                        if ($isRecolectaMultiple):
                                        ?>
                                            <input type="checkbox" class="recolectado-solo-checkbox" name="recolectados_solo[]"
                                                value="<?= $p->id ?>" data-id="<?= $p->id ?>"
                                                title="Marcar si el paquete fue recolectado pero la entrega final está pendiente."
                                                <?= ($p->status == 'recolectado' ? 'checked' : '') ?>>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center casillero-cell">
                                        <div class="casillero-wrapper">
                                            <input type="checkbox"
                                                class="casillero-checkbox"
                                                data-id="<?= $p->package_id ?>">

                                            <div class="casillero-container">
                                                <select name="external_location[<?= $p->package_id ?>]"
                                                    class="form-control select2-location casillero-select">
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <input type="checkbox"
                                            class="pagado-vendedor-checkbox"
                                            name="pagado_vendedor[]"
                                            value="<?= $p->package_id ?>"
                                            data-id="<?= $p->package_id ?>">
                                    </td>
                                    <td><?= $p->package_id ?></td>
                                    <td><?= esc($p->vendedor . ' → ' . $p->cliente) ?></td>
                                    <td>
                                        <?= esc($destino) ?>
                                        <?php if (!empty($tipoBadge)): ?>
                                            <span class="badge-pill <?= $badgeColor ?>"><?= $tipoBadge ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center paquete-monto-celda">
                                        <?php
                                        // Condición inicial para el paquete (asumiendo que 'recolectado' aplica a "Solo Recolectado")
                                        $isRecolectadoSolo = ($p->status == 'recolectado' && $isRecolectaMultiple);
                                        $muteClass = $isRecolectadoSolo ? 'muteado' : '';
                                        ?>
                                        <strong class="paquete-monto-total <?= $muteClass ?>">
                                            $<?= number_format($p->monto ?? 0, 2) ?>
                                        </strong>
                                    </td>
                                    <td class="aporte-rendicion">
                                        <?php if ($p->tipo_servicio == 3): ?>

                                            <?php if ($p->flete_rendido): ?>
                                                <span class="muteado">
                                                    <?= '$' . number_format(
                                                        $p->toggle_pago_parcial == 1 ? $p->flete_pagado : $p->flete_total,
                                                        2
                                                    ) ?>
                                                </span>
                                                <br>
                                                <small class="text-muted">Flete ya fue recolectado</small>
                                            <?php else: ?>
                                                <?= '$' . number_format(
                                                    $p->toggle_pago_parcial == 1 ? $p->flete_pagado : $p->flete_total,
                                                    2
                                                ) ?>
                                            <?php endif; ?>

                                        <?php endif; ?>
                                    </td>
                                    <td class="cuenta-cell">
                                        <div class="cuenta-unica">
                                            <select name="cuenta_asignada[<?= $p->id ?>]"
                                                class="form-control select2-account">
                                            </select>
                                        </div>
                                        <div class="split-resumen"></div>
                                        <div class="split-inputs"></div>
                                        <button type="button" class="btn btn-link btn-sm p-0 mt-1 split-btn"
                                            title="Repartir el cobro de este paquete entre varias cuentas">
                                            Dividir cobro
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="card bg-light p-3 mb-3 shadow-sm">
                        <h5 class="mb-0">Total a entregar: <strong id="total-entregar">$0.00</strong></h5>
                        <small class="text-muted">Solo se suman los paquetes exitosos (no marcados como no
                            entregados/regresados)</small>
                    </div>
                    <div class="card bg-light p-3 mb-3 shadow-sm">
                        <h5 class="mb-0">Total otras cuentas: <strong id="total-otras">$0.00</strong></h5>
                        <small class="text-muted">Solo paquetes exitosos que NO estén en cuenta efectivo</small>
                    </div>
                    <div class="card bg-light p-3 mb-3 shadow-sm">
                        <h5 class="mb-0">Pagado directo al vendedor: <strong id="total-directo">$0.00</strong></h5>
                        <small class="text-muted">Paquetes cancelados al delivery porque el cliente pagó directo</small>
                    </div>
                    <div class="card bg-light p-3 mb-3 shadow-sm">
                        <h5 class="mb-2">Estadísticas de la ruta</h5>

                        <div class="row text-center">

                            <div class="col-md-2">
                                <div class="stat-box">
                                    <div id="total-paquetes" class="stat-number stat-primary">0</div>
                                    <div class="stat-label">Total paquetes</div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="stat-box">
                                    <div id="total-exitosos" class="stat-number stat-exito">0</div>
                                    <div class="stat-label">Exitosos</div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="stat-box">
                                    <div id="total-no-retirados" class="stat-number stat-warning">0</div>
                                    <div class="stat-label">No retirados</div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="stat-box">
                                    <div id="total-casilleros" class="stat-number stat-info">0</div>
                                    <div class="stat-label">Casilleros externos</div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="stat-box">
                                    <div id="total-pagado-vendedor" class="stat-number stat-danger">0</div>
                                    <div class="stat-label">Pagado vendedor</div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <button type="submit" id="btnRendir" class="btn btn-success">
                        Guardar rendición
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal: dividir el cobro de un paquete en varias cuentas -->
<div class="modal fade" id="modalSplit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="split-titulo">Dividir cobro</div>
                    <h5 class="modal-title" id="splitCliente"></h5>
                    <div class="split-vendedor" id="splitVendedor"></div>
                </div>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="split-stats">
                    <div class="split-stat"><b id="splitTotal">$0.00</b><span>Total</span></div>
                    <div class="split-stat"><b id="splitAsignado">$0.00</b><span>Asignado</span></div>
                    <div class="split-stat" id="splitRestanteBox"><b id="splitRestante">$0.00</b><span>Restante</span></div>
                </div>
                <div id="splitLineas"></div>
                <button type="button" id="splitAdd" class="btn btn-sm btn-outline-primary">
                    <i class="fa-solid fa-plus"></i> Agregar cuenta
                </button>
                <div id="splitEstado" class="split-estado"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
                <button type="button" id="splitGuardar" class="btn btn-primary">Aplicar división</button>
            </div>
        </div>
    </div>
</div>
<script>
    function confirmarRendicion(e) {

        e.preventDefault();

        const totalEfectivo = document.getElementById('total-entregar').innerText;
        const totalOtras = document.getElementById('total-otras').innerText;

        // 📦 Contar paquetes dejados en casillero externo
        let totalCasilleros = 0;

        document.querySelectorAll('.casillero-checkbox').forEach(cb => {
            if (cb.checked) {
                totalCasilleros++;
            }
        });

        // Solo mostrar si hay al menos uno
        const lineaCasillero = totalCasilleros > 0 ?
            `<p><strong>Paquetes en casilleros externos:</strong> ${totalCasilleros}</p>` :
            '';

        Swal.fire({
            title: 'Confirmar rendición',
            html: `
                <div style="text-align:left; font-size:15px;">
                    <p><strong>Total en efectivo:</strong> ${totalEfectivo}</p>
                    <p><strong>Total otras cuentas:</strong> ${totalOtras}</p>
                    ${lineaCasillero}
                    <hr>
                    <p>¿Deseas continuar con la rendición?</p>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#dc3545',
            confirmButtonText: 'Sí, confirmar',
            cancelButtonText: 'Cancelar',
            reverseButtons: true
        }).then((result) => {

            if (result.isConfirmed) {

                const btn = document.getElementById('btnRendir');
                btn.disabled = true;

                Swal.fire({
                    title: 'Procesando rendición',
                    text: 'Por favor espera…',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                const limpioEfectivo = totalEfectivo.replace('$', '');
                const limpioOtras = totalOtras.replace('$', '');
                const totalDirecto = document.getElementById('total-directo').innerText;

                document.getElementById('input-total-directo').value = totalDirecto.replace('$', '');
                document.getElementById('input-total-efectivo').value = limpioEfectivo;
                document.getElementById('input-total-otras').value = limpioOtras;

                e.target.submit();
            }
        });

        return false;
    }
</script>

<script>
    $(document).ready(function() {
        $('.select2-location').select2({
            theme: 'bootstrap4',
            width: '100%',
            placeholder: 'Seleccionar casillero',
            minimumInputLength: 0,
            ajax: {
                url: "<?= base_url('external-locations-list') ?>",
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term
                    };
                },
                processResults: function(data) {
                    return {
                        results: data.map(item => ({
                            id: item.id,
                            text: item.nombre +
                                (item.descripcion ? ' - ' + item.descripcion : '')
                        }))
                    };
                }
            }
        });

        // Inicializar Select2 para selección de cuentas
        $('.select2-account').select2({
            theme: 'bootstrap4',
            width: '100%',
            placeholder: 'Buscar cuenta...',
            allowClear: true,
            minimumInputLength: 1,
            language: {
                inputTooShort: function() {
                    return 'Ingrese 1 o más caracteres';
                }
            },
            ajax: {
                url: "<?= base_url('accounts-list') ?>",
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term
                    };
                },
                processResults: function(data) {
                    return {
                        results: data.map(item => ({
                            id: item.id,
                            text: item.name
                        }))
                    };
                }
            }
        });

        // 🟢 Obtener desde el servidor la cuenta con ID 1
        $.ajax({
            url: "<?= base_url('accounts-list') ?>",
            data: {
                q: "efectivo"
            }, // cualquier valor, el backend lo ignora si devuelves siempre la lista
            dataType: "json",
            success: function(data) {

                // buscar cuenta ID = 1
                const cuenta = data.find(item => item.id == 1);

                if (!cuenta) return; // si no existe, no ponemos nada

                // Colocar como selección inicial en todos los select2
                $('.select2-account').each(function() {
                    let option = new Option(cuenta.name, cuenta.id, true, true);
                    $(this).append(option).trigger('change');
                });
            }
        });

    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        /* ───────── Cobro dividido en varias cuentas ───────── */
        const splits = new Map(); // detail_id => [{cuenta, nombre, monto}]
        const centavos = v => Math.round((Number(v) || 0) * 100);
        const fmt = v => '$' + (Number(v) || 0).toFixed(2);

        // Misma regla que montoACobrar() en TrackingRendicionController.
        function montoACobrarFila(row) {
            if (row.querySelector('.regresado-checkbox')?.checked) return 0;
            if (row.querySelector('.casillero-checkbox')?.checked) return 0;
            if (row.querySelector('.pagado-vendedor-checkbox')?.checked) return 0;

            const monto = Number(row.dataset.monto) || 0;
            const flete = parseInt(row.dataset.toggle) === 0 ?
                (Number(row.dataset.fleteTotal) || 0) :
                (Number(row.dataset.fletePagado) || 0);
            const fleteRendido = parseInt(row.dataset.fleteRendido) === 1;

            if (parseInt(row.dataset.tipo) === 3) {
                const soloRecolecta = parseInt(row.dataset.destinos) === 1 ||
                    row.querySelector('.recolectado-solo-checkbox')?.checked;
                if (soloRecolecta) return fleteRendido ? 0 : centavos(flete) / 100;
                return centavos(monto + (fleteRendido ? 0 : flete)) / 100;
            }
            return centavos(monto) / 100;
        }

        function renderSplit(row) {
            const det = row.dataset.detail;
            const sp = splits.get(det);
            const unica = row.querySelector('.cuenta-unica');
            const resumen = row.querySelector('.split-resumen');
            const inputs = row.querySelector('.split-inputs');
            resumen.innerHTML = '';
            inputs.innerHTML = '';
            unica.style.display = sp ? 'none' : '';
            if (!sp) return;

            sp.forEach((l, i) => {
                const chip = document.createElement('span');
                chip.className = 'split-chip';
                chip.textContent = l.nombre + ' ' + fmt(l.monto);
                resumen.appendChild(chip);

                ['cuenta', 'monto'].forEach(campo => {
                    const inp = document.createElement('input');
                    inp.type = 'hidden';
                    inp.name = 'split[' + det + '][' + i + '][' + campo + ']';
                    inp.value = campo === 'cuenta' ? l.cuenta : l.monto.toFixed(2);
                    inputs.appendChild(inp);
                });
            });

            const acciones = document.createElement('div');
            acciones.className = 'split-acciones';
            acciones.innerHTML = '<a class="split-editar text-primary"><i class="fa-solid fa-pen"></i> Editar</a>' +
                '<a class="split-quitar text-danger"><i class="fa-solid fa-xmark"></i> Quitar</a>';
            resumen.appendChild(acciones);
        }

        function setMuteMonto(strongMonto, estado) {
            if (!strongMonto) return;

            if (estado) {
                strongMonto.classList.add('muteado');
            } else {
                strongMonto.classList.remove('muteado');
            }
        }

        function aplicarRegresado(row, refs) {

            const {
                cbRegresado,
                cbRecolectadoSolo,
                cbCasillero,
                cbPagadoVendedor,
                strongMonto
            } = refs;

            if (!cbRegresado) return false;

            if (cbRegresado.checked) {

                row.classList.add('bg-danger-light');

                if (strongMonto) {
                    strongMonto.classList.add('muteado');
                }

                // Desactivar opciones incompatibles
                if (cbRecolectadoSolo) {
                    cbRecolectadoSolo.checked = false;
                    cbRecolectadoSolo.disabled = true;
                }

                if (cbCasillero) {
                    cbCasillero.checked = false;
                    cbCasillero.disabled = true;
                }

                if (cbPagadoVendedor) {
                    cbPagadoVendedor.checked = false;
                    cbPagadoVendedor.disabled = true;
                }

                restaurarCuenta(refs.selectCuenta);

                return true;
            }

            // Si se desmarca FALLIDO → restaurar
            if (cbRecolectadoSolo) cbRecolectadoSolo.disabled = false;
            if (cbCasillero) cbCasillero.disabled = false;
            if (cbPagadoVendedor) cbPagadoVendedor.disabled = false;

            return false;
        }

        // Guarda la cuenta antes de vaciarla para devolverla al desmarcar; si no, el paquete
        // queda sin cuenta y deja de sumar al total.
        function mutearCuenta(selectCuenta) {
            if (!selectCuenta) return;
            if (selectCuenta.value) selectCuenta.dataset.prevCuenta = selectCuenta.value;
            selectCuenta.disabled = true;
            selectCuenta.classList.add('select-muteado');
            if (selectCuenta.value) {
                selectCuenta.value = '';
                $(selectCuenta).trigger('change.select2');
            }
        }

        function restaurarCuenta(selectCuenta) {
            if (!selectCuenta) return;
            selectCuenta.disabled = false;
            selectCuenta.classList.remove('select-muteado');
            if (!selectCuenta.value && selectCuenta.dataset.prevCuenta) {
                selectCuenta.value = selectCuenta.dataset.prevCuenta;
                $(selectCuenta).trigger('change.select2');
            }
        }

        function aplicarPagadoVendedor(row, refs, totales) {

            const {
                cbPagadoVendedor,
                strongMonto,
                montoPaquete
            } = refs;

            if (!cbPagadoVendedor.checked) return false;

            row.classList.add('bg-pago-directo');

            strongMonto.classList.add('muteado');

            totales.directo += montoPaquete;

            return true;
        }

        function aplicarCasillero(row, refs) {

            const {
                cbCasillero,
                selectCasillero,
                cbRegresado,
                cbRecolectadoSolo
            } = refs;

            if (!cbCasillero.checked) {

                if (selectCasillero) {
                    selectCasillero.closest('.casillero-container').classList.remove('active');
                }

                return false;
            }

            row.classList.add('bg-info-light');

            if (selectCasillero) {
                selectCasillero.closest('.casillero-container').classList.add('active');
            }

            if (cbRegresado) {
                cbRegresado.checked = false;
                cbRegresado.disabled = true;
            }

            if (cbRecolectadoSolo) {
                cbRecolectadoSolo.checked = false;
                cbRecolectadoSolo.disabled = true;
            }

            return true;
        }

        function calcularTotales(row, refs, totales) {

            const {
                strongMonto,
                selectCuenta,
                tipo,
                destinos,
                montoPaquete,
                montoVendedor,
                fleteRendido
            } = refs;

            let subtotal = 0;

            strongMonto.classList.remove('muteado');

            // Cobro dividido: cada parte cuenta según su cuenta (1 = efectivo).
            const split = splits.get(row.dataset.detail);
            if (split) {
                split.forEach(l => {
                    if (l.cuenta === 1) totales.efectivo += l.monto;
                    else totales.otras += l.monto;
                });
                row.classList.add('bg-success-light');
                return;
            }

            if (tipo === 3) {

                subtotal += montoPaquete;

                if (!fleteRendido) {
                    subtotal += montoVendedor;
                }

            } else {

                subtotal += montoPaquete;

            }

            const cuentaSeleccionada = parseInt(selectCuenta?.value) || 0;

            if (cuentaSeleccionada === 1) {
                totales.efectivo += subtotal;
            } else if (cuentaSeleccionada > 1) {
                totales.otras += subtotal;
            }

            row.classList.add('bg-success-light');
        }

        function actualizarEstadoYTotal() {

            let totales = {
                efectivo: 0,
                otras: 0,
                directo: 0,
                noRetirados: 0,
                casilleros: 0,
                pagadoVendedor: 0,
                exitosos: 0,
                totalPaquetes: 0
            };

            let divisionesQuitadas = 0;

            document.querySelectorAll('.paquete-row').forEach(row => {
                totales.totalPaquetes++;

                // Si el monto a cobrar cambió (fallido, casillero, pagó al vendedor...), la división ya no cuadra.
                const cobro = montoACobrarFila(row);
                const sp = splits.get(row.dataset.detail);
                if (sp && centavos(sp.reduce((a, l) => a + l.monto, 0)) !== centavos(cobro)) {
                    splits.delete(row.dataset.detail);
                    renderSplit(row);
                    divisionesQuitadas++;
                }
                row.querySelector('.split-btn').style.display =
                    (cobro > 0 && !splits.has(row.dataset.detail)) ? '' : 'none';

                row.classList.remove(
                    'bg-warning',
                    'bg-danger-light',
                    'bg-success-light',
                    'bg-info-light',
                    'bg-pago-directo'
                );

                const refs = {
                    cbRegresado: row.querySelector('.regresado-checkbox'),
                    cbRecolectadoSolo: row.querySelector('.recolectado-solo-checkbox'),
                    strongMonto: row.querySelector('.paquete-monto-total'),
                    selectCuenta: row.querySelector('.select2-account'),
                    cbCasillero: row.querySelector('.casillero-checkbox'),
                    selectCasillero: row.querySelector('.casillero-select'),
                    cbPagadoVendedor: row.querySelector('.pagado-vendedor-checkbox'),

                    tipo: parseInt(row.dataset.tipo),
                    destinos: parseInt(row.dataset.destinos),
                    montoPaquete: Number(row.dataset.monto) || 0,

                    togglePago: parseInt(row.dataset.toggle),
                    fleteTotal: Number(row.dataset.fleteTotal) || 0,
                    fletePagado: Number(row.dataset.fletePagado) || 0,
                    fleteRendido: parseInt(row.dataset.fleteRendido) === 1
                };

                refs.montoVendedor =
                    refs.togglePago === 0 ? refs.fleteTotal : refs.fletePagado;

                // PRIORIDAD 1: FALLIDO
                if (aplicarRegresado(row, refs)) {

                    totales.noRetirados++;

                    return;
                }

                // PRIORIDAD 2: PAGADO AL VENDEDOR
                const esPagado = aplicarPagadoVendedor(row, refs, totales);


                // PRIORIDAD 3: CASILLERO
                const esCasillero = aplicarCasillero(row, refs);
                const esFallido = refs.cbRegresado?.checked;

                // La cuenta solo se bloquea mientras haya casillero o pago al vendedor.
                if (esPagado || esCasillero) mutearCuenta(refs.selectCuenta);
                else restaurarCuenta(refs.selectCuenta);

                if (!esFallido && !esCasillero) {
                    totales.exitosos++;
                }
                if (esCasillero) {
                    totales.casilleros++;
                }

                // PRIORIDAD 4: NORMAL
                if (!esPagado && !esCasillero) {
                    calcularTotales(row, refs, totales);
                }

                if (esPagado) {
                    totales.pagadoVendedor++;
                }
            });

            document.getElementById('total-entregar').innerText = '$' + totales.efectivo.toFixed(2);
            document.getElementById('total-otras').innerText = '$' + totales.otras.toFixed(2);
            document.getElementById('total-directo').innerText = '$' + totales.directo.toFixed(2);
            document.getElementById('total-no-retirados').innerText = totales.noRetirados;
            document.getElementById('total-casilleros').innerText = totales.casilleros;
            document.getElementById('total-pagado-vendedor').innerText = totales.pagadoVendedor;
            document.getElementById('total-exitosos').innerText = totales.exitosos;
            document.getElementById('total-paquetes').innerText = totales.totalPaquetes;

            if (divisionesQuitadas > 0) {
                Swal.fire({
                    toast: true, position: 'top-end', icon: 'info', timer: 3500, showConfirmButton: false,
                    title: 'Se quitó la división de cobro: el monto del paquete cambió.'
                });
            }
        }

        /* ───────── Modal para dividir el cobro ───────── */
        let cuentasCache = null;
        let filaSplit = null;
        let totalSplit = 0;
        const lineasEl = document.getElementById('splitLineas');
        const estadoEl = document.getElementById('splitEstado');
        const btnGuardarSplit = document.getElementById('splitGuardar');

        async function cargarCuentas() {
            if (cuentasCache) return cuentasCache;
            const r = await fetch('<?= base_url('accounts-list') ?>');
            cuentasCache = (await r.json()).map(c => ({ id: Number(c.id), name: c.name }));
            return cuentasCache;
        }

        function agregarLinea(cuenta, monto) {
            const div = document.createElement('div');
            div.className = 'split-linea';

            const sel = document.createElement('select');
            sel.className = 'form-control form-control-sm split-cuenta';
            sel.add(new Option('Seleccione cuenta…', ''));
            cuentasCache.forEach(c => sel.add(new Option(c.name, c.id)));
            sel.value = cuenta ? String(cuenta) : '';

            const inp = document.createElement('input');
            inp.type = 'number'; inp.step = '0.01'; inp.min = '0.01';
            inp.className = 'form-control form-control-sm split-monto';
            inp.placeholder = '0.00';
            if (monto) inp.value = Number(monto).toFixed(2);

            const del = document.createElement('button');
            del.type = 'button';
            del.className = 'btn btn-sm btn-outline-danger split-del';
            del.innerHTML = '<i class="fa-solid fa-trash"></i>';
            del.title = 'Quitar cuenta';

            div.append(sel, inp, del);
            lineasEl.appendChild(div);
        }

        // Devuelve las líneas si la división es válida; si no, null. Actualiza el aviso del modal.
        function validarSplit() {
            const lineas = [...lineasEl.querySelectorAll('.split-linea')].map(d => {
                const sel = d.querySelector('.split-cuenta');
                return {
                    cuenta: Number(sel.value) || 0,
                    nombre: sel.value ? sel.options[sel.selectedIndex].text : '',
                    monto: centavos(d.querySelector('.split-monto').value) / 100
                };
            });
            const asignado = lineas.reduce((a, l) => a + l.monto, 0);
            const restante = (centavos(totalSplit) - centavos(asignado)) / 100;
            const cuentas = lineas.map(l => l.cuenta).filter(Boolean);

            let error = '';
            if (lineas.length < 2) error = 'Agregue al menos dos cuentas para dividir el cobro.';
            else if (lineas.some(l => !l.cuenta)) error = 'Seleccione la cuenta en todas las líneas.';
            else if (new Set(cuentas).size !== cuentas.length) error = 'Hay una cuenta repetida.';
            else if (lineas.some(l => l.monto <= 0)) error = 'Todas las cuentas deben tener un monto mayor a 0.';
            else if (restante !== 0) error = restante > 0 ? 'Falta asignar ' + fmt(restante) + '.' : 'Se pasó por ' + fmt(-restante) + '.';

            document.getElementById('splitAsignado').textContent = fmt(asignado);
            document.getElementById('splitRestante').textContent = fmt(restante);
            document.getElementById('splitRestanteBox').className = 'split-stat ' + (restante === 0 ? 'ok' : 'bad');
            estadoEl.textContent = error;
            btnGuardarSplit.disabled = !!error;
            return error ? null : lineas;
        }

        async function abrirSplit(row) {
            totalSplit = montoACobrarFila(row);
            if (totalSplit <= 0) return;
            filaSplit = row;
            await cargarCuentas();

            document.getElementById('splitCliente').textContent = row.dataset.cliente || ('Paquete #' + row.dataset.pkg);
            document.getElementById('splitVendedor').textContent = row.dataset.vendedor ? 'Vendedor: ' + row.dataset.vendedor : '';
            document.getElementById('splitTotal').textContent = fmt(totalSplit);
            lineasEl.innerHTML = '';

            const actual = splits.get(row.dataset.detail);
            if (actual) {
                actual.forEach(l => agregarLinea(l.cuenta, l.monto));
            } else {
                // Arranca con la cuenta que ya tenía la fila por el total, y una segunda vacía.
                const cuentaFila = Number(row.querySelector('.select2-account')?.value) || 1;
                agregarLinea(cuentaFila, totalSplit);
                agregarLinea('', '');
            }
            validarSplit();
            $('#modalSplit').modal('show');
        }

        document.getElementById('splitAdd').addEventListener('click', () => {
            const asignado = [...lineasEl.querySelectorAll('.split-monto')].reduce((a, i) => a + (centavos(i.value) / 100), 0);
            const restante = (centavos(totalSplit) - centavos(asignado)) / 100;
            agregarLinea('', restante > 0 ? restante : '');
            validarSplit();
        });
        lineasEl.addEventListener('input', validarSplit);
        lineasEl.addEventListener('change', validarSplit);
        lineasEl.addEventListener('click', e => {
            const del = e.target.closest('.split-del');
            if (!del) return;
            del.closest('.split-linea').remove();
            validarSplit();
        });

        btnGuardarSplit.addEventListener('click', () => {
            const lineas = validarSplit();
            if (!lineas || !filaSplit) return;
            splits.set(filaSplit.dataset.detail, lineas);
            renderSplit(filaSplit);
            $('#modalSplit').modal('hide');
            actualizarEstadoYTotal();
        });

        // Botón "Dividir" y acciones "Editar" / "Quitar" de cada fila.
        document.addEventListener('click', e => {
            const row = e.target.closest('.paquete-row');
            if (!row) return;
            if (e.target.closest('.split-btn') || e.target.closest('.split-editar')) {
                abrirSplit(row);
            } else if (e.target.closest('.split-quitar')) {
                splits.delete(row.dataset.detail);
                renderSplit(row);
                actualizarEstadoYTotal();
            }
        });

        actualizarEstadoYTotal();


        /*
         *Listeners para recalcular totales y actualizar estados visuales
         */

        //Recalcular cuando cambie la cuenta (Select2)
        $(document).on('change', '.select2-account', function() {
            actualizarEstadoYTotal();
        });

        document.querySelectorAll('.regresado-checkbox').forEach(cb => {
            cb.addEventListener('change', actualizarEstadoYTotal);
        });

        document.querySelectorAll('.recolectado-solo-checkbox').forEach(cb => {
            cb.addEventListener('change', actualizarEstadoYTotal);
        });

        document.querySelectorAll('.casillero-checkbox').forEach(cb => {
            cb.addEventListener('change', actualizarEstadoYTotal);
        });

        document.querySelectorAll('.pagado-vendedor-checkbox').forEach(cb => {
            cb.addEventListener('change', actualizarEstadoYTotal);
        });
    });
</script>

<?= $this->endSection() ?>