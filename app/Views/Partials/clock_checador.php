<div class="modal fade" id="modalClockChecador" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-clock me-2 text-primary"></i>Reloj checador</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="text-center mb-3">
          <div class="display-6 fw-light" id="clock-now">—:—:—</div>
          <div class="text-muted small" id="clock-mode">Cargando…</div>
        </div>
        <dl class="row small mb-0">
          <dt class="col-5">Última entrada</dt>
          <dd class="col-7" id="clock-in">—</dd>
          <dt class="col-5">Última salida</dt>
          <dd class="col-7" id="clock-out">—</dd>
          <dt class="col-5">IP</dt>
          <dd class="col-7 font-monospace" id="clock-ip">—</dd>
          <dt class="col-5">Equipo</dt>
          <dd class="col-7" id="clock-device">Navegador (la MAC no está disponible en web)</dd>
          <dt class="col-5">Ubicación</dt>
          <dd class="col-7" id="clock-geo">Solicitando…</dd>
        </dl>
        <div class="mt-3" id="clock-other-wrap" style="display:none;">
          <label class="form-label small">Marcar por trabajador (RH)</label>
          <select id="clock-user" class="form-select form-select-sm">
            <option value="">Yo</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" id="clock-btn-in"><i class="fas fa-sign-in-alt me-1"></i>Entrada</button>
        <button type="button" class="btn btn-outline-danger" id="clock-btn-out"><i class="fas fa-sign-out-alt me-1"></i>Salida</button>
      </div>
    </div>
  </div>
</div>
<script>
(function () {
  const csrfInput = document.getElementById('csrf_token');
  let geo = { lat: null, lng: null };

  function tick() {
    const el = document.getElementById('clock-now');
    if (el) el.textContent = new Date().toLocaleTimeString('es-MX');
  }
  setInterval(tick, 1000);
  tick();

  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function (pos) {
      geo.lat = pos.coords.latitude;
      geo.lng = pos.coords.longitude;
      const g = document.getElementById('clock-geo');
      if (g) g.textContent = geo.lat.toFixed(5) + ', ' + geo.lng.toFixed(5);
    }, function () {
      const g = document.getElementById('clock-geo');
      if (g) g.textContent = 'No autorizada';
    }, { timeout: 8000 });
  } else {
    const g = document.getElementById('clock-geo');
    if (g) g.textContent = 'No disponible';
  }

  function loadStatus() {
    fetch('<?= route_to('hr.clock.status') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(r => r.json())
      .then(function (data) {
        const info = data.response || {};
        const row = info.today || null;
        document.getElementById('clock-mode').textContent = (info.mode === 'login')
          ? 'Modo: automático (primer login)'
          : 'Modo: manual (este reloj)';
        document.getElementById('clock-ip').textContent = info.ip || '—';
        document.getElementById('clock-in').textContent = row && row.check_in_at ? row.check_in_at : 'Sin entrada hoy';
        document.getElementById('clock-out').textContent = row && row.check_out_at ? row.check_out_at : '—';
        if (row && row.device_label) {
          document.getElementById('clock-device').textContent = row.device_label;
        }
        const wrap = document.getElementById('clock-other-wrap');
        const sel = document.getElementById('clock-user');
        if (info.can_punch_for_others && wrap && sel) {
          wrap.style.display = 'block';
          const keep = sel.value;
          sel.innerHTML = '<option value="">Yo</option>';
          (info.users || []).forEach(function (u) {
            sel.innerHTML += '<option value="' + u.id + '">' + u.label + '</option>';
          });
          sel.value = keep;
        }
      });
  }

  document.getElementById('modalClockChecador')?.addEventListener('show.bs.modal', loadStatus);

  function punch(action) {
    const fd = new FormData();
    fd.append('action', action);
    const other = document.getElementById('clock-user');
    if (other && other.value) fd.append('user_id', other.value);
    if (geo.lat != null) fd.append('lat', geo.lat);
    if (geo.lng != null) fd.append('lng', geo.lng);
    fd.append('timezone', Intl.DateTimeFormat().resolvedOptions().timeZone || '');
    if (csrfInput) fd.append('<?= csrf_token() ?>', csrfInput.value);
    fetch('<?= route_to('hr.clock.punch') ?>', {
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
      if (data.success) loadStatus();
    });
  }

  document.getElementById('clock-btn-in')?.addEventListener('click', function () { punch('in'); });
  document.getElementById('clock-btn-out')?.addEventListener('click', function () { punch('out'); });
})();
</script>
