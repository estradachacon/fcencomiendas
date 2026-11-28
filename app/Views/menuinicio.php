<?= $this->extend('Layouts/mainbody') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
            <h1 class="header-title">Bienvenido, <?= esc(session('user_name')) ?> 👋</h1>
        </div>
        <div class="card-body">
            <?php if (!empty($misTrackings)): ?>
                <style>
                    .dash-mt {
                        display: flex; align-items: center; flex-wrap: wrap; gap: 16px;
                        background: linear-gradient(135deg, #1d2744 0%, #3a5298 100%);
                        border-radius: 12px; padding: 16px 20px; color: #fff; margin-bottom: 16px;
                    }
                    .dash-mt-icon {
                        background: rgba(255,255,255,.15); border-radius: 50%; width: 46px; height: 46px;
                        display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;
                    }
                    .dash-mt h5 { margin: 0; font-weight: 700; color: #fff; }
                    .dash-mt-sub { font-size: .8rem; color: #aac8ff; }
                    .dash-mt-nums { display: flex; gap: 18px; margin-left: auto; }
                    .dash-mt-nums div { text-align: center; }
                    .dash-mt-nums b { display: block; font-size: 1.4rem; font-weight: 900; line-height: 1.1; }
                    .dash-mt-nums span { font-size: .66rem; text-transform: uppercase; letter-spacing: .4px; color: #aac8ff; }
                    @media (max-width: 575px) { .dash-mt-nums { margin-left: 0; width: 100%; justify-content: space-around; } }
                </style>
                <div class="dash-mt">
                    <div class="dash-mt-icon"><i class="fa-solid fa-motorcycle"></i></div>
                    <div>
                        <h5>Mis trackings</h5>
                        <div class="dash-mt-sub">
                            Último seguimiento: <?= date('d/m/Y', strtotime($misTrackings['ultima_fecha'])) ?>
                        </div>
                    </div>
                    <div class="dash-mt-nums">
                        <div><b><?= $misTrackings['activos'] ?></b><span>Activos</span></div>
                        <div><b><?= $misTrackings['finalizados_30d'] ?></b><span>Cerrados 30 días</span></div>
                    </div>
                    <a href="<?= base_url('mis-trackings') ?>" class="btn btn-warning btn-sm font-weight-bold">
                        Ver mis trackings <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>
            <?php endif; ?>
            <div class="row">
                <div class="col-lg-3 mb-2"></div>
                <h5>Selecciona una opción del menú lateral para comenzar.</h5>
            </div>
        </div>
    </div>
</div>
    <?= $this->endSection() ?>