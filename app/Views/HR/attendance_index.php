<?php $this->extend($layout); ?>

<?php $this->section('title'); ?>
<?= esc($headTitle ?? 'Asistencia') ?>
<?php $this->endSection(); ?>

<?php
$response  = $response ?? [];
$users     = $response['users'] ?? [];
$todayOpen = $response['today_open'] ?? null;
?>

<?php $this->section('main'); ?>
<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" id="csrf_token">

<main class="content">
    <div class="container-fluid p-0">
        <div class="row mb-2 mb-xl-3">
            <div class="col-auto d-none d-sm-block">
                <h1 class="h3 mb-3"><i class="fas fa-fw fa-user-clock me-2 text-primary"></i>Asistencia</h1>
            </div>
            <div class="col-auto ms-auto text-end mt-n1">
                <nav aria-label="breadcrumb"><?= $breadcrumb ?? '' ?></nav>
            </div>
        </div>

        <?php if ($todayOpen): ?>
        <div class="alert alert-info d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                Jornada abierta desde las
                <strong><?= date('H:i', strtotime($todayOpen['check_in_at'])) ?></strong>
                (check-in de hoy).
            </div>
            <a class="btn btn-outline-dark btn-sm" href="<?= route_to('hr.attendance.checkout_logout') ?>">
                <i class="fas fa-sign-out-alt me-1"></i>Cerrar sesión con check-out
            </a>
        </div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-clipboard-list me-2"></i>Check-in / Check-out</h5>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Usuario</label>
                        <select id="filter-user" class="form-select">
                            <option value="">Todos</option>
                            <?php foreach ($users as $u): ?>
                            <option value="<?= (int) $u['id'] ?>"><?= esc($u['label']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Desde</label>
                        <input type="date" id="filter-from" class="form-control" value="<?= date('Y-m-01') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Hasta</label>
                        <input type="date" id="filter-to" class="form-control" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="button" class="btn btn-primary" id="btn-filter-att">
                            <i class="fas fa-filter me-1"></i>Filtrar
                        </button>
                    </div>
                </div>
                <table id="attendance-table" class="table table-striped table-hover w-100">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Usuario</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Turno</th>
                            <th>Origen</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-calendar-week me-2"></i>Horarios por trabajador</h5>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Vigencia desde</label>
                        <input type="date" id="sch-from" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Vigencia hasta</label>
                        <input type="date" id="sch-to" class="form-control">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="button" class="btn btn-outline-primary" id="btn-filter-sch">
                            <i class="fas fa-filter me-1"></i>Filtrar horarios
                        </button>
                    </div>
                </div>
                <table id="schedules-table" class="table table-striped table-hover w-100">
                    <thead>
                        <tr>
                            <th>Trabajador</th>
                            <th>Turno</th>
                            <th>Vigente desde</th>
                            <th>Entrada</th>
                            <th>Salida</th>
                            <th>Días</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</main>
<?php $this->endSection(); ?>

<?php $this->section('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if ($.fn.dataTable.isDataTable('#attendance-table')) return;

    function csrf() { return document.getElementById('csrf_token').value; }
    function refreshCsrf(xhr) {
        var t = xhr.getResponseHeader('<?= csrf_header() ?>');
        if (t) document.getElementById('csrf_token').value = t;
    }

    var attTable = $('#attendance-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '<?= route_to('hr.attendance.list_ajax') ?>',
            type: 'POST',
            data: function (d) {
                d['<?= csrf_token() ?>'] = csrf();
                d.filter_user_id = document.getElementById('filter-user').value;
                d.filter_date_from = document.getElementById('filter-from').value;
                d.filter_date_to = document.getElementById('filter-to').value;
            }
        },
        order: [[0, 'desc']],
        language: { url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json' }
    });
    $('#attendance-table').on('xhr.dt', function (e, settings, json, xhr) { refreshCsrf(xhr); });
    document.getElementById('btn-filter-att').addEventListener('click', function () { attTable.ajax.reload(); });

    var schTable = $('#schedules-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '<?= route_to('hr.attendance.schedules_ajax') ?>',
            type: 'POST',
            data: function (d) {
                d['<?= csrf_token() ?>'] = csrf();
                d.filter_date_from = document.getElementById('sch-from').value;
                d.filter_date_to = document.getElementById('sch-to').value;
            }
        },
        language: { url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json' }
    });
    $('#schedules-table').on('xhr.dt', function (e, settings, json, xhr) { refreshCsrf(xhr); });
    document.getElementById('btn-filter-sch').addEventListener('click', function () { schTable.ajax.reload(); });
});
</script>
<?php $this->endSection(); ?>
