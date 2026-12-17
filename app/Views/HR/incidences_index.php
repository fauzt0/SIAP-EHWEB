<?php $this->extend($layout); ?>

<?php $this->section('title'); ?>
<?= esc($headTitle ?? 'Incidencias') ?>
<?php $this->endSection(); ?>

<?php
$response = $response ?? [];
$workers  = $response['workers'] ?? [];
?>

<?php $this->section('main'); ?>
<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" id="csrf_token">

<main class="content">
    <div class="container-fluid p-0">
        <div class="row mb-2 mb-xl-3">
            <div class="col-auto d-none d-sm-block">
                <h1 class="h3 mb-3"><i class="fas fa-fw fa-exclamation-triangle me-2 text-danger"></i>Incidencias</h1>
            </div>
            <div class="col-auto ms-auto text-end mt-n1">
                <nav aria-label="breadcrumb"><?= $breadcrumb ?? '' ?></nav>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <h5 class="card-title mb-0">Faltas, retardos, permisos, incapacidades y vacaciones</h5>
                <?php if (auth()->user()->can('hr.edit')): ?>
                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalIncidence">
                    <i class="fas fa-plus me-1"></i>Registrar
                </button>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Tipo</label>
                        <select id="filter-type" class="form-select">
                            <option value="">Todos</option>
                            <option value="falta">Falta</option>
                            <option value="retardo">Retardo</option>
                            <option value="permiso">Permiso</option>
                            <option value="incapacidad">Incapacidad</option>
                            <option value="vacaciones">Vacaciones</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Estatus</label>
                        <select id="filter-status" class="form-select">
                            <option value="">Todos</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="aprobado">Aprobado</option>
                            <option value="rechazado">Rechazado</option>
                            <option value="aplicado">Aplicado</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="button" class="btn btn-primary" id="btn-filter-inc">
                            <i class="fas fa-filter me-1"></i>Filtrar
                        </button>
                    </div>
                </div>
                <table id="incidences-table" class="table table-striped table-hover w-100">
                    <thead>
                        <tr>
                            <th>Periodo</th>
                            <th>Trabajador</th>
                            <th>Tipo</th>
                            <th>Estatus</th>
                            <th>Notas</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</main>

<div class="modal fade" id="modalIncidence" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formIncidence">
                <div class="modal-header">
                    <h5 class="modal-title">Registrar incidencia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Trabajador</label>
                        <select name="profile_id" class="form-select" required>
                            <option value="">Seleccione…</option>
                            <?php foreach ($workers as $w): ?>
                            <option value="<?= (int) $w->id ?>"><?= esc($w->full_name) ?><?= !empty($w->employee_number) ? ' (' . esc($w->employee_number) . ')' : '' ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipo</label>
                        <select name="incidence_type" id="inc-type" class="form-select" required>
                            <option value="falta">Falta</option>
                            <option value="retardo">Retardo</option>
                            <option value="permiso">Permiso</option>
                            <option value="incapacidad">Incapacidad</option>
                            <option value="vacaciones">Vacaciones</option>
                        </select>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label">Inicio</label>
                            <input type="date" name="date" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Fin</label>
                            <input type="date" name="end_date" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label">Notas</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Adjuntos (PDF o imagen)</label>
                        <input type="file" name="attachments[]" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.webp,.gif" multiple>
                    </div>
                    <div class="form-check" id="wrap-apply-now">
                        <input class="form-check-input" type="checkbox" value="1" name="apply_now" id="inc-apply-now">
                        <label class="form-check-label" for="inc-apply-now">Marcar falta/retardo como aplicado a nómina</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger" id="btn-save-inc">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $this->endSection(); ?>

<?php $this->section('pageFooterScripts'); ?>
<script>
(function () {
  const csrfInput = document.getElementById('csrf_token');
  const table = $('#incidences-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: '<?= route_to('hr.incidences.listAjax') ?>',
      type: 'POST',
      data: function (d) {
        d['<?= csrf_token() ?>'] = csrfInput ? csrfInput.value : '';
        d.filter_type = document.getElementById('filter-type').value;
        d.filter_status = document.getElementById('filter-status').value;
      }
    },
    order: [[0, 'desc']],
    columns: [{}, {}, {}, {}, {}, { orderable: false }]
  });

  $('#incidences-table').on('xhr.dt', function (e, settings, json, xhr) {
    if (xhr && xhr.getResponseHeader('<?= csrf_header() ?>') && csrfInput) {
      csrfInput.value = xhr.getResponseHeader('<?= csrf_header() ?>');
    }
  });

  document.getElementById('btn-filter-inc')?.addEventListener('click', function () {
    table.ajax.reload();
  });

  document.getElementById('formIncidence')?.addEventListener('submit', function (e) {
    e.preventDefault();
    const btn = document.getElementById('btn-save-inc');
    btn.disabled = true;
    const fd = new FormData(this);
    if (csrfInput) fd.append('<?= csrf_token() ?>', csrfInput.value);
    fetch('<?= route_to('hr.worker.incidence.add') ?>', {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: fd
    }).then(function (r) {
      const h = r.headers.get('<?= csrf_header() ?>');
      if (h && csrfInput) csrfInput.value = h;
      return r.json();
    }).then(function (data) {
      btn.disabled = false;
      if (data.csrf && csrfInput) csrfInput.value = data.csrf;
      if (typeof notifyShow === 'function') notifyShow(data.message, data.success ? 'success' : 'danger');
      if (data.success) {
        bootstrap.Modal.getInstance(document.getElementById('modalIncidence'))?.hide();
        e.target.reset();
        table.ajax.reload(null, false);
      }
    }).catch(function () {
      btn.disabled = false;
      if (typeof notifyShow === 'function') notifyShow('Error de conexión', 'danger');
    });
  });

  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-inc-status');
    if (!btn) return;
    const fd = new FormData();
    fd.append('id', btn.dataset.id);
    fd.append('status', btn.dataset.status);
    if (csrfInput) fd.append('<?= csrf_token() ?>', csrfInput.value);
    fetch('<?= route_to('hr.worker.incidence.update') ?>', {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: fd
    }).then(function (r) {
      const h = r.headers.get('<?= csrf_header() ?>');
      if (h && csrfInput) csrfInput.value = h;
      return r.json();
    }).then(function (data) {
      if (data.csrf && csrfInput) csrfInput.value = data.csrf;
      if (typeof notifyShow === 'function') notifyShow(data.message, data.success ? 'success' : 'danger');
      if (data.success) table.ajax.reload(null, false);
    });
  });
})();
</script>
<?php $this->endSection(); ?>
