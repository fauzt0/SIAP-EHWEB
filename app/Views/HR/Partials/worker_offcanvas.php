<!-- ============================================================ -->
<!-- Offcanvas: Perfil del Trabajador                             -->
<!-- Partial incluido desde main_workers.php                      -->
<!-- ============================================================ -->
<div class="offcanvas offcanvas-end" style="width: min(580px, 95vw);" tabindex="-1" id="offcanvasWorker"
    aria-labelledby="offcanvasWorkerLabel">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title" id="offcanvasWorkerLabel">
            <i class="fas fa-id-badge me-2 text-primary"></i>Perfil del Trabajador
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>
    <div class="offcanvas-body p-0" id="offcanvasWorkerBody">

        <!-- Spinner de carga -->
        <div id="oc-worker-loading" class="text-center py-5 px-3">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
            <p class="text-muted mt-2">Cargando perfil del trabajador…</p>
        </div>

        <!-- Contenido dinámico -->
        <div id="oc-worker-content" style="display:none;">

            <!-- ── Encabezado: Avatar + Nombre + Cargo ── -->
            <div class="px-4 py-3 border-bottom" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                <div class="d-flex align-items-center gap-3">
                    <img id="oc-w-avatar" src="" width="72" height="72"
                        class="rounded-circle border border-2 border-white shadow-sm flex-shrink-0"
                        style="object-fit: cover;" alt="Avatar">
                    <div class="flex-grow-1 min-width-0">
                        <h5 id="oc-w-fullname" class="mb-1 text-truncate"></h5>
                        <div class="d-flex flex-wrap gap-1 align-items-center">
                            <span id="oc-w-job-badge" class="badge bg-primary small"></span>
                            <span id="oc-w-dept-badge" class="badge bg-secondary small"></span>
                            <span id="oc-w-status-badge" class="badge ms-1 small"></span>
                        </div>
                        <div class="text-muted small mt-1">
                            <i class="fas fa-hashtag fa-fw"></i>
                            <span id="oc-w-employee-number">—</span>
                            <span class="mx-1">·</span>
                            <i class="fas fa-building fa-fw"></i>
                            <span id="oc-w-location-badge">—</span>
                        </div>
                    </div>
                </div>

                <!-- Botones de acción principales -->
                <div class="d-flex gap-2 mt-3 flex-wrap" id="oc-w-actions">
                    <!-- Rellenado dinámicamente por JS -->
                </div>
            </div>

            <!-- ── Cards de Indicadores ── -->
            <div class="px-4 py-3 border-bottom bg-light">
                <div class="row g-2 text-center">
                    <div class="col-3">
                        <div class="card card-body py-2 px-0 h-100 border-0 shadow-sm">
                            <div class="fs-5 fw-bold text-success" id="oc-w-vacation-days">—</div>
                            <div class="small text-muted" style="font-size: 0.65rem;">Vacaciones</div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="card card-body py-2 px-0 h-100 border-0 shadow-sm">
                            <div class="fs-5 fw-bold text-danger" id="oc-w-incidences-count">—</div>
                            <div class="small text-muted" style="font-size: 0.65rem;">Incidencias</div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="card card-body py-2 px-0 h-100 border-0 shadow-sm">
                            <div class="fs-5 fw-bold text-warning" id="oc-w-seniority">—</div>
                            <div class="small text-muted" style="font-size: 0.65rem;">Antigüedad</div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="card card-body py-2 px-0 h-100 border-0 shadow-sm">
                            <div class="fs-5 fw-bold text-info" id="oc-w-contracts-count">—</div>
                            <div class="small text-muted" style="font-size: 0.65rem;">Contratos</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── Tabs del Perfil ── -->
            <ul class="nav nav-tabs px-3 pt-3" id="workerOffcanvasTabs" role="tablist" style="border-bottom: 0;">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="oc-tab-personal-tab" data-bs-toggle="tab"
                        data-bs-target="#oc-tab-personal" type="button" role="tab">
                        <i class="fas fa-user fa-fw me-1"></i>Personal
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="oc-tab-laboral-tab" data-bs-toggle="tab"
                        data-bs-target="#oc-tab-laboral" type="button" role="tab">
                        <i class="fas fa-briefcase fa-fw me-1"></i>Laboral
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="oc-tab-contratos-tab" data-bs-toggle="tab"
                        data-bs-target="#oc-tab-contratos" type="button" role="tab">
                        <i class="fas fa-file-contract fa-fw me-1"></i>Contratos
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="oc-tab-documentos-tab" data-bs-toggle="tab"
                        data-bs-target="#oc-tab-documentos" type="button" role="tab">
                        <i class="fas fa-folder-open fa-fw me-1"></i>Documentos
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-success" id="oc-tab-vacaciones-tab" data-bs-toggle="tab"
                        data-bs-target="#oc-tab-vacaciones" type="button" role="tab">
                        <i class="fas fa-umbrella-beach fa-fw me-1"></i>Vacaciones
                    </button>
                </li>
            </ul>

            <div class="tab-content px-4 py-3" id="workerOffcanvasTabContent">

                <!-- ── Tab: Datos Personales ── -->
                <div class="tab-pane fade show active" id="oc-tab-personal" role="tabpanel">
                    <table class="table table-sm table-borderless">
                        <tbody>
                            <tr>
                                <td class="text-muted ps-0" style="width:38%"><i
                                        class="fas fa-id-card fa-fw me-1"></i>CURP</td>
                                <td id="oc-w-curp" class="font-monospace small fw-semibold"></td>
                            </tr>
                            <tr>
                                <td class="text-muted ps-0"><i class="fas fa-receipt fa-fw me-1"></i>RFC</td>
                                <td id="oc-w-rfc" class="font-monospace small fw-semibold"></td>
                            </tr>
                            <tr>
                                <td class="text-muted ps-0"><i class="fas fa-hospital fa-fw me-1"></i>NSS</td>
                                <td id="oc-w-nss"></td>
                            </tr>
                            <tr>
                                <td class="text-muted ps-0"><i class="fas fa-birthday-cake fa-fw me-1"></i>Fecha Nac.
                                </td>
                                <td id="oc-w-birth-date"></td>
                            </tr>
                            <tr>
                                <td class="text-muted ps-0"><i class="fas fa-venus-mars fa-fw me-1"></i>Género</td>
                                <td id="oc-w-gender"></td>
                            </tr>
                            <tr>
                                <td class="text-muted ps-0"><i class="fas fa-heart fa-fw me-1"></i>E. Civil</td>
                                <td id="oc-w-marital"></td>
                            </tr>
                            <tr>
                                <td class="text-muted ps-0"><i class="fas fa-phone fa-fw me-1"></i>Teléfono</td>
                                <td id="oc-w-phone"></td>
                            </tr>
                            <tr>
                                <td class="text-muted ps-0"><i class="fas fa-envelope fa-fw me-1"></i>Email Personal
                                </td>
                                <td id="oc-w-personal-email" class="small"></td>
                            </tr>
                            <tr>
                                <td class="text-muted ps-0"><i class="fas fa-first-aid fa-fw me-1"></i>Emergencias</td>
                                <td id="oc-w-emergency" class="small"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- ── Tab: Datos Laborales ── -->
                <div class="tab-pane fade" id="oc-tab-laboral" role="tabpanel">
                    <table class="table table-sm table-borderless">
                        <tbody>
                            <tr>
                                <td class="text-muted ps-0" style="width:38%"><i
                                        class="fas fa-calendar-plus fa-fw me-1"></i>Fecha Ingreso</td>
                                <td id="oc-w-hiring-date" class="fw-semibold"></td>
                            </tr>
                            <tr>
                                <td class="text-muted ps-0"><i class="fas fa-user-tag fa-fw me-1"></i>Tipo</td>
                                <td id="oc-w-worker-type"></td>
                            </tr>
                            <tr>
                                <td class="text-muted ps-0"><i class="fas fa-user-tie fa-fw me-1"></i>Jefe Directo</td>
                                <td id="oc-w-manager"></td>
                            </tr>
                            <tr>
                                <td class="text-muted ps-0"><i class="fas fa-envelope-open fa-fw me-1"></i>Email Corp.
                                </td>
                                <td id="oc-w-corporate-email" class="small"></td>
                            </tr>
                            <tr>
                                <td class="text-muted ps-0"><i class="fas fa-dollar-sign fa-fw me-1"></i>Salario Mensual
                                </td>
                                <td id="oc-w-salary" class="fw-semibold text-success"></td>
                            </tr>
                            <tr>
                                <td class="text-muted ps-0"><i class="fas fa-calendar-day fa-fw me-1"></i>Salario Diario
                                </td>
                                <td id="oc-w-daily-salary"></td>
                            </tr>
                            <tr>
                                <td class="text-muted ps-0"><i class="fas fa-info-circle fa-fw me-1"></i>Estatus</td>
                                <td id="oc-w-status-text"></td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Horario laboral -->
                    <div class="border-top pt-3 mt-3">
                        <p class="text-muted small fw-semibold text-uppercase mb-2">
                            <i class="fas fa-clock me-1 text-primary"></i>Horario Laboral
                        </p>
                        <div id="oc-w-schedule-container" class="card border-0 bg-subtle-primary p-2">
                            <div class="d-flex align-items-center justify-content-between">
                                <div id="oc-w-schedule-name" class="fw-bold small">Sin horario asignado</div>
                                <div id="oc-w-schedule-time" class="small text-primary fw-semibold"></div>
                            </div>
                            <div id="oc-w-schedule-days" class="text-muted" style="font-size: 0.7rem;"></div>
                        </div>
                    </div>

                    <!-- Incidencias -->
                    <div class="border-top pt-3 mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p class="text-muted small fw-semibold text-uppercase mb-0">
                                <i class="fas fa-exclamation-triangle me-1 text-danger"></i>Incidencias Recientes
                            </p>
                            <button class="btn btn-xs btn-outline-danger py-0 px-1" onclick="openNewIncidenceModal()" style="font-size: 0.65rem;">
                                <i class="fas fa-plus me-1"></i>Reportar
                            </button>
                        </div>
                        <div id="oc-w-incidences-list" class="small">
                            <div class="text-muted small fst-italic">Cargando incidencias...</div>
                        </div>
                    </div>

                    <!-- Vacaciones Summary -->
                    <div class="border-top pt-3 mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p class="text-muted small fw-semibold text-uppercase mb-0">
                                <i class="fas fa-umbrella-beach me-1 text-success"></i>Resumen de Vacaciones
                            </p>
                            <button class="btn btn-xs btn-outline-success py-0 px-1" onclick="openVacationRequestModal()" style="font-size: 0.65rem;">
                                <i class="fas fa-paper-plane me-1"></i>Solicitar
                            </button>
                        </div>
                        <div class="card border-0 bg-subtle-success p-2">
                            <div class="row g-2 text-center">
                                <div class="col-6 border-end">
                                    <div class="small text-muted">Ganadas</div>
                                    <div class="fw-bold text-success" id="oc-w-vac-earned">0</div>
                                </div>
                                <div class="col-6">
                                    <div class="small text-muted">Disfrutadas</div>
                                    <div class="fw-bold text-danger" id="oc-w-vac-taken">0</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── Tab: Contratos ── -->
                <div class="tab-pane fade" id="oc-tab-contratos" role="tabpanel">

                    <!-- Botones de gestión de contratos -->
                    <div class="d-flex gap-2 mb-3 flex-wrap">
                        <?php if (auth()->user()->can('hr.create')): ?>
                            <a href="#" class="btn btn-sm btn-outline-primary" id="oc-btn-new-contract-link">
                                <i class="fas fa-file-medical me-1"></i>Nuevo Contrato
                            </a>
                        <?php endif; ?>
                        <button class="btn btn-sm btn-outline-secondary" id="oc-btn-finiquito" disabled>
                            <i class="fas fa-calculator me-1"></i>Calcular Finiquito
                        </button>
                    </div>

                    <!-- Buscador / Filtro por Fechas -->
                    <div class="row gx-2 mb-3 align-items-end" id="oc-contracts-filter" style="display: none;">
                        <div class="col-5">
                            <input type="date" id="oc-contract-start" class="form-control form-control-sm">
                        </div>
                        <div class="col-5">
                            <input type="date" id="oc-contract-end" class="form-control form-control-sm">
                        </div>
                        <div class="col-2 d-grid">
                            <button class="btn btn-sm btn-outline-primary" id="oc-btn-filter-contracts">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>

                    <div id="oc-contracts-footer" class="mt-3 text-center mb-4" style="display: none;">
                        <a href="#" id="oc-btn-full-history" class="btn btn-sm btn-light border w-100 py-2">
                            <i class="fas fa-history me-1"></i>Ver Historial Completo
                        </a>
                    </div>

                    <!-- Árbol cronológico de contratos -->
                    <div id="oc-contracts-timeline" class="position-relative ps-3"
                        style="border-left: 2px solid #e9ecef; margin-left: 10px;">
                        <div class="text-center py-4 text-muted" id="oc-contracts-empty" style="margin-left: -10px;">
                            <i class="fas fa-file-contract fa-2x mb-2 d-block"></i>
                            <span class="small">Cargando historial de contratos...</span>
                        </div>
                    </div>

                </div><!-- /oc-tab-contratos -->

                <!-- ── Tab: Documentos ── -->
                <div class="tab-pane fade" id="oc-tab-documentos" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0 small fw-bold text-uppercase">
                            <i class="fas fa-folder-open me-1 text-primary"></i>Expediente Digital
                        </h6>
                    </div>
                    <div id="oc-missing-docs" class="d-none"></div>
                    <div id="oc-documents-list" class="list-group list-group-flush border rounded overflow-hidden">
                        <!-- Se puebla vía JS -->
                    </div>

                    <div class="alert alert-info mt-3 py-2 px-3 small border-0 shadow-none" style="font-size: 0.75rem;">
                        <i class="fas fa-info-circle me-1"></i> Aquí puedes consultar la documentación cargada del
                        trabajador. Para editar un documento, dirígete a la pestaña de edición de trabajador.
                    </div>
                </div>
                <!-- ── Tab: Vacaciones (Fase 3) ── -->
                <div class="tab-pane fade" id="oc-tab-vacaciones" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0 small fw-bold text-uppercase">
                            <i class="fas fa-umbrella-beach me-1 text-success"></i>Control de Vacaciones
                        </h6>
                        <button type="button" class="btn btn-sm btn-primary" onclick="openAddVacationModal(document.getElementById('offcanvasWorker').dataset.profileId)">
                            <i class="fas fa-plus me-1"></i>Registrar
                        </button>
                    </div>

                    <!-- Panel Resumen -->
                    <div class="row g-2 mb-3 text-center" id="oc-vacations-summary">
                        <div class="col-3">
                            <div class="bg-light border rounded py-2">
                                <div class="fs-5 fw-bold text-dark" id="oc-vac-entitled">-</div>
                                <div class="small text-muted" style="font-size: 0.6rem;">Generados</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="bg-light border rounded py-2">
                                <div class="fs-5 fw-bold text-danger" id="oc-vac-taken">-</div>
                                <div class="small text-muted" style="font-size: 0.6rem;">Gozados</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="bg-light border rounded py-2">
                                <div class="fs-5 fw-bold text-secondary" id="oc-vac-expired">-</div>
                                <div class="small text-muted" style="font-size: 0.6rem;">Caducados</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="bg-light border rounded py-2">
                                <div class="fs-5 fw-bold text-success" id="oc-vac-available">-</div>
                                <div class="small text-muted" style="font-size: 0.6rem;">Disponibles</div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info py-2 px-3 border-0 small d-flex align-items-center mb-0 shadow-sm">
                        <i class="fas fa-info-circle me-3 fa-lg text-primary"></i>
                        <span>
                            El cálculo se basa en la fecha de contratación original 
                            (<strong id="oc-w-hiring-date-vac" class="text-nowrap">—</strong>) 
                            según la LFT (Reforma 2023). 
                            <br>
                            <span class="text-muted" style="font-size: 0.7rem;">
                                <i class="fas fa-clock me-1"></i> Los días generados caducan legalmente tras 18 meses (6 meses para asignación + 1 año para reclamar).
                            </span>
                        </span>
                    </div>

                    <!-- Historial -->
                    <h6 class="small fw-bold mb-2">Historial de Periodos</h6>
                    <div id="oc-vacations-list" class="list-group list-group-flush border rounded overflow-hidden">
                        <!-- Se puebla vía JS -->
                    </div>
                </div>

            </div><!-- /tab-content -->

        </div><!-- /oc-worker-content -->

    </div><!-- /offcanvas-body -->
</div>

<script>
    /**
     * loadWorkerOffcanvas(profileId)
     * Carga datos del trabajador vía AJAX y puebla el offcanvas.
     */
    function loadWorkerOffcanvas(profileId) {
        // Mostrar offcanvas y el spinner
        const offcanvasEl = document.getElementById('offcanvasWorker');
        const oc = bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);
        oc.show();

        document.getElementById('oc-worker-loading').style.display = 'block';
        document.getElementById('oc-worker-content').style.display = 'none';

        // Resetear a la primera pestaña
        const firstTab = document.getElementById('oc-tab-personal-tab');
        if (firstTab) bootstrap.Tab.getOrCreateInstance(firstTab).show();

        // Guardar el profileId en el offcanvas para uso de los botones internos
        offcanvasEl.dataset.profileId = profileId;

        fetch('<?= route_to('hr.worker.show_ajax', 0) ?>'.replace('/0', '/' + profileId), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(r => r.json())
            .then(resp => {
                if (!resp.success) {
                    document.getElementById('oc-worker-loading').innerHTML =
                        '<div class="alert alert-danger m-3">No se pudo cargar el perfil del trabajador.</div>';
                    return;
                }

                const w = resp.response;
                const st = w.status || 'active';

                // ── Cabecera ────────────────────────────────────────────────────────
                document.getElementById('oc-w-avatar').src = w.avatar || '<?= base_url('bootstrap/img/avatars/avatar.jpg') ?>';
                document.getElementById('oc-w-fullname').textContent = (w.first_name || '') + ' ' + (w.last_name || '');
                document.getElementById('oc-w-employee-number').textContent = w.employee_number || '—';
                document.getElementById('oc-w-location-badge').textContent = w.location_name || '—';

                // Badges puesto / depto / estatus
                document.getElementById('oc-w-job-badge').textContent = w.job_name || '';
                document.getElementById('oc-w-dept-badge').textContent = w.department_name || '';
                const statusColors = { active: 'success', on_leave: 'warning', terminated: 'danger', suspended: 'secondary' };
                const statusLabels = { active: 'Activo', on_leave: 'En Permiso', terminated: 'Baja', suspended: 'Suspendido' };
                document.getElementById('oc-w-status-badge').className = 'badge ms-1 small badge-subtle-' + (statusColors[st] || 'secondary');
                document.getElementById('oc-w-status-badge').textContent = statusLabels[st] || st;

                // ── Cards de indicadores ─────────────────────────────────────────────
                // Antigüedad en años desde fecha de ingreso
                let seniority = '—';
                if (w.hiring_date) {
                    const years = Math.floor((new Date() - new Date(w.hiring_date)) / (365.25 * 24 * 3600 * 1000));
                    seniority = years < 1 ? '< 1 año' : years + (years === 1 ? ' año' : ' años');
                }
                document.getElementById('oc-w-seniority').textContent = seniority;
                document.getElementById('oc-w-vacation-days').textContent = w.vacation_balance || '0';
                document.getElementById('oc-w-incidences-count').textContent = w.incidences_count || '0';
                document.getElementById('oc-w-contracts-count').textContent = w.contracts_count || '0';

                // ── Vacaciones Resumen ──
                document.getElementById('oc-w-vac-earned').textContent = w.vacation_earned || '0';
                document.getElementById('oc-w-vac-taken').textContent = w.vacation_taken || '0';

                // ── Tab Personal ─────────────────────────────────────────────────────
                const genderMap = { M: 'Masculino', F: 'Femenino', O: 'Otro' };
                const maritalMap = { soltero: 'Soltero/a', casado: 'Casado/a', divorciado: 'Divorciado/a', viudo: 'Viudo/a', union_libre: 'Unión Libre' };

                document.getElementById('oc-w-curp').textContent = w.curp || '—';
                document.getElementById('oc-w-rfc').textContent = w.rfc || '—';
                document.getElementById('oc-w-nss').textContent = w.nss || '—';
                document.getElementById('oc-w-birth-date').textContent = w.birth_date || '—';
                document.getElementById('oc-w-gender').textContent = genderMap[w.gender] || w.gender || '—';
                document.getElementById('oc-w-marital').textContent = maritalMap[w.marital_status] || w.marital_status || '—';
                document.getElementById('oc-w-phone').textContent = w.phone_personal || '—';
                document.getElementById('oc-w-personal-email').textContent = w.personal_email || '—';
                document.getElementById('oc-w-emergency').textContent =
                    (w.emergency_contact_name || '—') +
                    (w.emergency_contact_phone ? ' · ' + w.emergency_contact_phone : '');

                // ── Tab Laboral ───────────────────────────────────────────────────────
                const workerTypeMap = { planta: 'De Planta', temporal: 'Temporal', proyecto: 'Por Proyecto', honorarios: 'Honorarios' };
                const fmt = v => v ? '$' + parseFloat(v).toLocaleString('es-MX', { minimumFractionDigits: 2 }) : '—';

                document.getElementById('oc-w-hiring-date').textContent = w.hiring_date || '—';
                if (document.getElementById('oc-w-hiring-date-vac')) {
                    document.getElementById('oc-w-hiring-date-vac').textContent = w.hiring_date || '—';
                }
                document.getElementById('oc-w-worker-type').textContent = workerTypeMap[w.worker_type] || w.worker_type || '—';
                document.getElementById('oc-w-manager').textContent = w.manager_name || '—';
                document.getElementById('oc-w-corporate-email').textContent = w.corporate_email || '—';
                document.getElementById('oc-w-salary').textContent = fmt(w.current_salary);
                document.getElementById('oc-w-daily-salary').textContent = fmt(w.daily_salary);
                document.getElementById('oc-w-status-text').innerHTML =
                    '<span class="badge badge-subtle-' + (statusColors[st] || 'secondary') + '">' +
                    (statusLabels[st] || st) + '</span>';

                // ── Horario Laboral ──
                if (w.schedule) {
                    document.getElementById('oc-w-schedule-name').textContent = w.schedule.name;
                    document.getElementById('oc-w-schedule-time').textContent = w.schedule.start_time.substring(0,5) + ' - ' + w.schedule.end_time.substring(0,5);
                    const daysMap = { '1': 'Lun', '2': 'Mar', '3': 'Mié', '4': 'Jue', '5': 'Vie', '6': 'Sáb', '0': 'Dom' };
                    const days = w.schedule.work_days.split(',').map(d => daysMap[d] || d).join(', ');
                    document.getElementById('oc-w-schedule-days').textContent = days;
                } else {
                    document.getElementById('oc-w-schedule-name').textContent = 'Sin horario asignado';
                    document.getElementById('oc-w-schedule-time').textContent = '';
                    document.getElementById('oc-w-schedule-days').textContent = '';
                }

                // ── Incidencias ──
                renderIncidences(w.incidences || []);

                // ── Tab Contratos (Historial) ────────────────────────────────────────
                document.getElementById('oc-w-contracts-count').textContent = w.contracts_count || '0';

                const timelineEl = document.getElementById('oc-contracts-timeline');
                if (w.contracts && w.contracts.length > 0) {
                    let timelineHtml = '<div class="timeline timeline-sm mt-2">';
                    w.contracts.forEach(c => {
                        const date = new Date(c.created_at).toLocaleDateString('es-MX', { day: '2-digit', month: 'short', year: 'numeric' });
                        timelineHtml += `
                    <div class="timeline-item">
                        <div class="timeline-point bg-primary"></div>
                        <div class="timeline-content">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-0 fw-bold">${c.contract_type_name || 'Contrato'}</h6>
                                    <small class="text-muted">${date} · ${c.reason || 'S/M'}</small>
                                </div>
                                <a href="<?= base_url('nat/hr/contracts/download') ?>/${c.id}" target="_blank" class="btn btn-sm btn-link text-primary p-0">
                                    <i class="fas fa-file-pdf me-1"></i>PDF
                                </a>
                            </div>
                            <div class="small text-muted mt-1" style="font-size: 0.75rem;">
                                Plantilla: ${c.template_name || 'N/A'}
                            </div>
                        </div>
                    </div>`;
                    });
                    timelineHtml += '</div>';
                    timelineEl.innerHTML = timelineHtml;
                } else {
                    timelineEl.innerHTML = `
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-file-contract fa-2x mb-2 d-block"></i>
                    <span class="small">No hay contratos registrados aún.</span>
                </div>`;
                }

                // ── Botones de acción contextuales ───────────────────────────────────
                const actionsEl = document.getElementById('oc-w-actions');
                let actionsHtml = '';

                if (st === 'terminated') {
                    <?php if (auth()->user()->can('hr.edit')): ?>
                        actionsHtml += `
                <button class="btn btn-sm btn-success" onclick="restoreWorker(${w.profile_id})">
                    <i class="fas fa-fw fa-undo me-1"></i>Restaurar
                </button>`;
                    <?php endif; ?>
                } else {
                    <?php if (auth()->user()->can('hr.edit')): ?>
                        actionsHtml += `
                <a href="<?= route_to('hr.worker.edit', 0) ?>".replace('/0', '/' + w.profile_id)
                   class="btn btn-sm btn-outline-warning" id="oc-w-edit-link">
                    <i class="fas fa-fw fa-edit me-1"></i>Editar
                </a>`;
                    <?php endif; ?>
                    <?php if (auth()->user()->can('hr.delete')): ?>
                        actionsHtml += `
                <button class="btn btn-sm btn-outline-danger" onclick="openSettlementCalculator(${w.profile_id})">
                    <i class="fas fa-fw fa-user-times me-1"></i>Dar de Baja
                </button>`;
                    <?php endif; ?>
                }
                actionsEl.innerHTML = actionsHtml;

                // Fijar href del enlace de edición y nuevo contrato (se insertan vía innerHTML, href se evalúa después)
                const editLink = actionsEl.querySelector('#oc-w-edit-link');
                if (editLink) {
                    editLink.href = '<?= route_to('hr.worker.edit', 0) ?>'.replace('/0', '/' + w.profile_id);
                }
                const newContractLink = document.getElementById('oc-btn-new-contract-link');
                if (newContractLink) {
                    newContractLink.href = '<?= route_to('hr.contracts.generate', 0) ?>'.replace('/0', '/' + w.profile_id);
                }
                const fullHistoryLink = document.getElementById('oc-btn-full-history');
                if (fullHistoryLink) {
                    fullHistoryLink.href = '<?= route_to('hr.contracts.history', 0) ?>'.replace('/0', '/' + w.profile_id);
                }

                // Mostrar contenido
                document.getElementById('oc-worker-loading').style.display = 'none';
                document.getElementById('oc-worker-content').style.display = 'block';

                if (typeof lucide !== 'undefined') lucide.createIcons();

                // Cargar historial de contratos
                loadContractsHistory(profileId);

                // Cargar expediente digital
                renderDocuments(resp.response.documents || []);
                renderMissingDocuments(resp.response.missing_documents || []);
            })
            .catch(error => {
                console.error('Error en worker show_ajax:', error);
                document.getElementById('oc-worker-loading').innerHTML =
                    '<div class="alert alert-danger m-3">Error de conexión con el servidor.</div>';
            });
    }

    /**
     * renderDocuments(docs)
     * Renderiza la lista de documentos del expediente digital en el offcanvas.
     */
    function renderMissingDocuments(missing) {
        const box = document.getElementById('oc-missing-docs');
        const tabBtn = document.getElementById('oc-tab-documentos-tab');
        if (!box) return;

        const count = Array.isArray(missing) ? missing.length : 0;
        if (tabBtn) {
            const label = count > 0
                ? '<i class="fas fa-folder-open fa-fw me-1"></i>Documentos <span class="badge bg-danger">' + count + '</span>'
                : '<i class="fas fa-folder-open fa-fw me-1"></i>Documentos';
            tabBtn.innerHTML = label;
        }

        if (count === 0) {
            box.className = 'd-none';
            box.innerHTML = '';
            return;
        }

        const names = missing.map(function (d) { return d.name; }).join(', ');
        box.className = 'alert alert-danger py-2 px-3 small mb-3';
        box.innerHTML = '<strong>Faltan ' + count + ' documento(s):</strong> ' + names;
    }

    function renderDocuments(docs) {
        const container = document.getElementById('oc-documents-list');
        if (!container) return;

        if (!docs || docs.length === 0) {
            container.innerHTML = `
                <div class="p-3 text-center text-muted small bg-light">
                    <i class="fas fa-info-circle me-1"></i> No hay documentos cargados.
                </div>`;
            return;
        }

        let html = '';
        docs.forEach(doc => {
            const dateObj = new Date(doc.created_at);
            const dateStr = dateObj.toLocaleDateString('es-MX', { day: '2-digit', month: 'short', year: 'numeric' });
            // Generar URL usando base_url() y el ID
            const downloadUrl = <?= json_encode(rtrim(route_to('hr.documents.download', 999999), '999999')) ?> + doc.id;

            html += `
                <div class="list-group-item px-3 py-2 border-0 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <div style="min-width: 0;">
                            <div class="fw-bold small text-truncate" title="${doc.type_name || 'Documento'}">${doc.type_name || 'Documento'}</div>
                            <div class="text-muted" style="font-size: 0.7rem;">
                                <i class="far fa-calendar-alt me-1"></i>${dateStr}
                                ${doc.notes ? `<br><i class="far fa-comment-dots me-1"></i>${doc.notes}` : ''}
                            </div>
                        </div>
                        <div class="btn-group ms-2">
                            <a href="${downloadUrl}?action=view" target="_blank" class="btn btn-xs btn-outline-primary" title="Ver">
                                <i class="fas fa-eye fa-xs"></i>
                            </a>
                            <a href="${downloadUrl}?action=download" class="btn btn-xs btn-outline-secondary" title="Descargar">
                                <i class="fas fa-download fa-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>`;
        });
        container.innerHTML = html;
    }

    /**
     * loadContractsHistory(profileId)
     */
    function loadContractsHistory(profileId) {
        const start = document.getElementById('oc-contract-start').value;
        const end = document.getElementById('oc-contract-end').value;
        const timeline = document.getElementById('oc-contracts-timeline');
        const filterBox = document.getElementById('oc-contracts-filter');

        // Solo mostrar filtro si hay petición inicial o ya estaba visible
        filterBox.style.display = 'flex';
        timeline.innerHTML = '<div class="text-center py-4 text-muted" style="margin-left: -10px;"><div class="spinner-border spinner-border-sm text-primary mb-2"></div><br><span class="small">Cargando contratos...</span></div>';

        let url = '<?= base_url('nat/hr/contracts/get_contracts/') ?>' + profileId;
        if (start || end) {
            url += `?start_date=${start}&end_date=${end}`;
        }

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.json())
            .then(resp => {
                if (!resp.success || !resp.data || resp.data.length === 0) {
                    timeline.innerHTML = `
                <div class="text-center py-4 text-muted" style="margin-left: -10px;">
                    <i class="fas fa-file-contract fa-2x mb-2 d-block text-secondary"></i>
                    <span class="small">No hay contratos registrados aún.</span>
                </div>`;
                    document.getElementById('oc-contracts-footer').style.display = 'none';
                    return;
                }

                let html = '';
                // Mostramos solo los últimos 5 para el resumen
                const last5 = resp.data.slice(0, 5);

                last5.forEach(contract => {
                    const dateObj = new Date(contract.created_at);
                    const dateStr = dateObj.toLocaleDateString('es-MX', { day: '2-digit', month: 'short', year: 'numeric' });
                    const timeStr = dateObj.toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' });

                    let typeLabel = "Vigente";
                    let typeClass = "success";
                    let realReason = contract.reason;

                    if (contract.contract_type_name) {
                        typeLabel = contract.contract_type_name;
                        typeClass = "primary";
                        if (contract.reason.includes(' - ')) {
                            const parts = contract.reason.split(' - ');
                            realReason = parts[1];
                        }
                    } else if (contract.template_name) {
                        typeLabel = contract.template_name;
                        typeClass = "primary";
                    } else if (contract.reason.includes(' - ')) {
                        const parts = contract.reason.split(' - ');
                        typeLabel = parts[0];
                        realReason = parts.slice(1).join(' - ');
                        typeClass = "primary";
                    } else if (contract.reason.toLowerCase().includes('actualización')) {
                        typeLabel = "Actualización";
                        typeClass = "secondary";
                    }

                    html += `
            <div class="position-relative mb-4" style="margin-left: 20px;">
                <span class="position-absolute" style="left: -37px; top: 2px; width: 14px; height: 14px; border-radius: 50%; border: 2px solid #3b7ddd; background: #fff;"></span>
                <div class="d-flex justify-content-between mb-2">
                    <div>
                        <span class="badge bg-${typeClass}">${typeLabel}</span>
                        <small class="text-muted ms-2"><i class="fas fa-clock me-1"></i>${timeStr}</small>
                    </div>
                    <span class="small text-muted">${dateStr}</span>
                </div>
                <div class="text-dark small mb-2">${realReason || 'Contrato Vigente'}</div>
                <div class="mt-1 d-flex gap-2">
                    <a href="<?= base_url('nat/hr/contracts/download/') ?>${contract.id}?action=view" target="_blank" class="btn btn-xs btn-outline-primary py-1 px-2" style="font-size: 0.7rem;">
                        <i class="fas fa-eye me-1"></i>Ver
                    </a>
                    <a href="<?= base_url('nat/hr/contracts/download/') ?>${contract.id}" class="btn btn-xs btn-outline-secondary py-1 px-2" style="font-size: 0.7rem;" target="_blank">
                        <i class="fas fa-file-pdf me-1"></i>PDF
                    </a>
                </div>
            </div>`;
                });

                timeline.innerHTML = html;
                document.getElementById('oc-contracts-footer').style.display = 'block';
            })
            .catch(err => {
                timeline.innerHTML = '<div class="alert alert-danger m-3" style="margin-left:-10px;">Error al cargar historial.</div>';
            });
    }

    /**
     * deleteWorkerFromOffcanvas(profileId)
     */
    function deleteWorkerFromOffcanvas(profileId) {
        if (!confirm('¿Está seguro de dar de baja a este trabajador? Esta acción puede ser revertida.')) return;
        const csrfInput = document.getElementById('csrf_token');

        fetch('<?= base_url('nat/hr/worker/delete/') ?>' + profileId, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' },
            body: '<?= csrf_token() ?>=' + (csrfInput ? csrfInput.value : '')
        })
            .then(r => {
                const c = r.headers.get('<?= csrf_header() ?>');
                if (c && csrfInput) csrfInput.value = c;
                return r.json();
            })
            .then(data => {
                if (data.success) {
                    bootstrap.Offcanvas.getInstance(document.getElementById('offcanvasWorker'))?.hide();
                    if (typeof notifyShow === 'function') notifyShow(data.message, 'success');
                    if (window.workersDataTable) window.workersDataTable.ajax.reload(null, false);
                } else {
                    if (typeof notifyShow === 'function') notifyShow(data.message || 'Error al eliminar', 'danger');
                }
            })
            .catch(err => {
                console.error(err);
                if (typeof notifyShow === 'function') notifyShow('Error de conexión', 'danger');
            });
    }

    /**
     * restoreWorker(profileId)
     */
    function restoreWorker(profileId) {
        if (!confirm('¿Restaurar a este trabajador?')) return;
        const csrfInput = document.getElementById('csrf_token');

        fetch('<?= base_url('nat/hr/worker/restore/') ?>' + profileId, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' },
            body: '<?= csrf_token() ?>=' + (csrfInput ? csrfInput.value : '')
        })
            .then(r => {
                const c = r.headers.get('<?= csrf_header() ?>');
                if (c && csrfInput) csrfInput.value = c;
                return r.json();
            })
            .then(data => {
                if (data.success) {
                    bootstrap.Offcanvas.getInstance(document.getElementById('offcanvasWorker'))?.hide();
                    if (typeof notifyShow === 'function') notifyShow(data.message, 'success');
                    if (window.workersDataTable) window.workersDataTable.draw();
                } else {
                    if (typeof notifyShow === 'function') notifyShow(data.message || 'Error al restaurar', 'danger');
                }
            })
            .catch(err => {
                console.error(err);
                if (typeof notifyShow === 'function') notifyShow('Error de conexión', 'danger');
            });
    }

    /**
     * renderIncidences(incidences)
     */
    function renderIncidences(incidences) {
        const container = document.getElementById('oc-w-incidences-list');
        if (!container) return;

        if (!incidences || incidences.length === 0) {
            container.innerHTML = '<div class="text-muted small fst-italic">Sin incidencias registradas.</div>';
            return;
        }

        let html = '<div class="list-group list-group-flush border rounded overflow-hidden mt-1">';
        incidences.forEach(inc => {
            const dateStr = new Date(inc.date).toLocaleDateString('es-MX', { day: '2-digit', month: 'short' });
            
            const typeIcons = { falta: 'fa-user-times', retardo: 'fa-clock', permiso: 'fa-hand-paper', incapacidad: 'fa-medkit' };
            const statusIcons = { 
                pendiente: 'fa-hourglass-half text-warning', 
                justificada: 'fa-check-circle text-success', 
                descontada: 'fa-minus-circle text-danger', 
                rechazada: 'fa-times-circle text-secondary' 
            };
            const typeLabels = { falta: 'Falta', retardo: 'Retardo', permiso: 'Permiso', incapacidad: 'Incapacidad' };

            html += `
                <div class="list-group-item px-2 py-1 border-0 border-bottom d-flex align-items-center justify-content-between" style="font-size: 0.75rem;">
                    <div>
                        <i class="fas ${typeIcons[inc.incidence_type] || 'fa-exclamation'} me-1 text-muted"></i>
                        <span class="fw-semibold">${typeLabels[inc.incidence_type] || inc.incidence_type}</span>
                        <span class="text-muted mx-1">·</span>
                        <span>${dateStr}</span>
                    </div>
                    <i class="fas ${statusIcons[inc.status] || 'fa-question-circle'}" title="${inc.status}"></i>
                </div>`;
        });
        html += '</div>';
        container.innerHTML = html;
    }

    /**
     * Placeholder para reporte de incidencias
     */
    function openNewIncidenceModal() {
        const profileId = document.getElementById('offcanvasWorker')?.dataset.profileId;
        const sel = document.getElementById('oc-inc-profile-id');
        if (sel && profileId) sel.value = profileId;
        const modalEl = document.getElementById('modalOcIncidence');
        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
        else window.location.href = '<?= route_to('hr.incidences.index') ?>';
    }

    /**
     * Placeholder para solicitud de vacaciones
     */
    function openVacationRequestModal() {
        const profileId = document.getElementById('offcanvasWorker').dataset.profileId;
        if (profileId) openAddVacationModal(profileId);
    }

    // Event Listeners para Contratos y Vacaciones
    document.addEventListener('DOMContentLoaded', function () {
        const btnFilter = document.getElementById('oc-btn-filter-contracts');
        if (btnFilter) {
            btnFilter.addEventListener('click', function () {
                const profileId = document.getElementById('offcanvasWorker').dataset.profileId;
                if (profileId) loadContractsHistory(profileId);
            });
        }

        // Cargar datos al cambiar de pestaña
        const vacTab = document.getElementById('oc-tab-vacaciones-tab');
        if (vacTab) {
            vacTab.addEventListener('shown.bs.tab', function (e) {
                const profileId = document.getElementById('offcanvasWorker').dataset.profileId;
                if (profileId) loadVacationsTab(profileId);
            });
        }
    });

    // Función para previsualizar el contrato
    function previewContract(contractId) {
        if (typeof notifyShow === 'function') notifyShow('Abriendo previsualización...', 'primary');
        window.open('<?= base_url('nat/hr/contracts/download/') ?>' + contractId + '?action=view', '_blank');
    }

    /**
     * loadVacationsTab(profileId)
     */
    function loadVacationsTab(profileId) {
        const container = document.getElementById('oc-vacations-list');
        container.innerHTML = '<div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary mb-2"></div><br><span class="small">Cargando vacaciones...</span></div>';

        fetch('<?= route_to('hr.worker.vacations.get', 0) ?>'.replace('/0', '/' + profileId), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) {
                container.innerHTML = `<div class="p-3 text-danger text-center small">${data.message || 'Error al cargar vacaciones.'}</div>`;
                return;
            }

            const info = data.response;

            // Actualizar panel resumen
            document.getElementById('oc-vac-entitled').textContent = info.total_entitled;
            document.getElementById('oc-vac-taken').textContent = info.total_taken;
            document.getElementById('oc-vac-expired').textContent = info.expired;
            document.getElementById('oc-vac-available').textContent = info.available;
            
            // Actualizar indicador superior del offcanvas
            const topIndicator = document.getElementById('oc-w-vacation-days');
            if(topIndicator) topIndicator.textContent = info.available;

            const dateHiringObj = new Date(info.hiring_date);
            if (document.getElementById('oc-w-hiring-date-vac')) {
                document.getElementById('oc-w-hiring-date-vac').textContent = dateHiringObj.toLocaleDateString('es-MX', { day: '2-digit', month: 'short', year: 'numeric' });
            }

            // Historial
            if (!info.history || info.history.length === 0) {
                container.innerHTML = `<div class="p-3 text-center text-muted small bg-light"><i class="fas fa-info-circle me-1"></i> No hay registros de vacaciones.</div>`;
                return;
            }

            let html = '';
            info.history.forEach(v => {
                const startObj = new Date(v.start_date);
                const endObj = new Date(v.end_date);
                const startStr = startObj.toLocaleDateString('es-MX', { day: '2-digit', month: 'short', year: 'numeric' });
                const endStr = endObj.toLocaleDateString('es-MX', { day: '2-digit', month: 'short', year: 'numeric' });
                
                const statusBadge = v.status === 'aprobado' ? 'bg-success' : (v.status === 'rechazado' ? 'bg-danger' : 'bg-warning text-dark');

                html += `
                    <div class="list-group-item px-3 py-2 border-0 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold small">
                                    <i class="far fa-calendar-check me-1 text-primary"></i> ${startStr} al ${endStr}
                                </div>
                                <div class="text-muted" style="font-size: 0.7rem;">
                                    ${v.total_days} días hábiles tomados
                                    ${v.notes ? `<br><i class="far fa-comment-dots me-1"></i>${v.notes}` : ''}
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge ${statusBadge} small">${v.status.toUpperCase()}</span>
                            </div>
                        </div>
                    </div>`;
            });
            container.innerHTML = html;
        })
        .catch(err => {
            console.error(err);
            container.innerHTML = '<div class="p-3 text-danger text-center small">Error de conexión.</div>';
        });
    }

    /**
     * openAddVacationModal(profileId)
     */
    function openAddVacationModal(profileId) {
        document.getElementById('vac_profile_id').value = profileId;
        document.getElementById('formAddVacation').reset();
        const modal = new bootstrap.Modal(document.getElementById('modalAddVacation'));
        modal.show();
    }

    // Submit formulario Vacaciones dentro de DOMContentLoaded
    document.addEventListener('DOMContentLoaded', function () {
        const formVac = document.getElementById('formAddVacation');
        if (formVac) {
            formVac.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.getElementById('btnSubmitVacation');
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Guardando...';

                const formData = new FormData(this);
                const csrfInput = document.getElementById('csrf_token');
                if (csrfInput) formData.append('<?= csrf_token() ?>', csrfInput.value);

                fetch('<?= route_to('hr.worker.vacations.add') ?>', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                })
                .then(r => {
                    const c = r.headers.get('<?= csrf_header() ?>');
                    if (c && csrfInput) csrfInput.value = c;
                    return r.json();
                })
                .then(data => {
                    btn.disabled = false;
                    btn.innerHTML = 'Guardar Registro';
                    if (data.success) {
                        bootstrap.Modal.getInstance(document.getElementById('modalAddVacation')).hide();
                        if (typeof notifyShow === 'function') notifyShow(data.message, 'success');
                        const profileId = document.getElementById('vac_profile_id').value;
                        loadVacationsTab(profileId);
                    } else {
                        if (typeof notifyShow === 'function') notifyShow(data.message || 'Error al guardar', 'danger');
                    }
                })
                .catch(err => {
                    console.error(err);
                    btn.disabled = false;
                    btn.innerHTML = 'Guardar Registro';
                    if (typeof notifyShow === 'function') notifyShow('Error de conexión', 'danger');
                });
            });
        }
    });

</script>

<!-- Modal: Registrar Vacaciones -->
<div class="modal fade" id="modalAddVacation" tabindex="-1" aria-labelledby="modalAddVacationLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAddVacationLabel"><i class="fas fa-umbrella-beach text-success me-2"></i>Registrar Vacaciones</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formAddVacation">
                <div class="modal-body">
                    <input type="hidden" id="vac_profile_id" name="profile_id">
                    
                    <div class="alert alert-warning small py-2 border-0 shadow-none">
                        <i class="fas fa-exclamation-triangle me-1"></i> El sistema calculará automáticamente los días hábiles (Lunes a Viernes) en el rango seleccionado.
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Fecha de Inicio</label>
                            <input type="date" class="form-control" name="start_date" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Fecha de Fin</label>
                            <input type="date" class="form-control" name="end_date" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Notas o Comentarios (Opcional)</label>
                            <textarea class="form-control" name="notes" rows="2" placeholder="Ej. Vacaciones de verano..."></textarea>
                        </div>
                        <?php if (auth()->user()?->can('hr.edit')): ?>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="vac_assign_approved" name="assign_approved">
                                <label class="form-check-label small" for="vac_assign_approved">
                                    Asignar y aprobar ahora (no queda pendiente)
                                </label>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success" id="btnSubmitVacation">Guardar Registro</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalOcIncidence" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formOcIncidence">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-exclamation-triangle text-danger me-2"></i>Registrar incidencia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="profile_id" id="oc-inc-profile-id">
                    <div class="mb-2">
                        <label class="form-label small">Tipo</label>
                        <select name="incidence_type" class="form-select" required>
                            <option value="falta">Falta</option>
                            <option value="retardo">Retardo</option>
                            <option value="permiso">Permiso</option>
                            <option value="incapacidad">Incapacidad</option>
                            <option value="vacaciones">Vacaciones</option>
                        </select>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small">Inicio</label>
                            <input type="date" name="date" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Fin</label>
                            <input type="date" name="end_date" class="form-control">
                        </div>
                    </div>
                    <div class="mt-2">
                        <label class="form-label small">Notas</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mt-2">
                        <label class="form-label small">Adjuntos (PDF o imagen)</label>
                        <input type="file" name="attachments[]" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png,.webp,.gif" multiple>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger" id="btnOcIncSave">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.getElementById('formOcIncidence')?.addEventListener('submit', function (e) {
    e.preventDefault();
    const csrfInput = document.getElementById('csrf_token');
    const btn = document.getElementById('btnOcIncSave');
    btn.disabled = true;
    const fd = new FormData(this);
    if (csrfInput) fd.append('<?= csrf_token() ?>', csrfInput.value);
    fetch('<?= route_to('hr.worker.incidence.add') ?>', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: fd
    }).then(r => {
        const h = r.headers.get('<?= csrf_header() ?>');
        if (h && csrfInput) csrfInput.value = h;
        return r.json();
    }).then(data => {
        btn.disabled = false;
        if (typeof notifyShow === 'function') notifyShow(data.message, data.success ? 'success' : 'danger');
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('modalOcIncidence'))?.hide();
            e.target.reset();
        }
    }).catch(() => { btn.disabled = false; });
});
</script>

<!-- Modal: Calculadora de Finiquito / Liquidación -->
<div class="modal fade" id="modalSettlement" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title text-white"><i class="fas fa-calculator me-2"></i>Calculadora de Finiquito / Liquidación</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="settlement_profile_id">
                
                <div class="row g-4">
                    <!-- Configuración -->
                    <div class="col-md-5 border-end">
                        <h6 class="fw-bold text-uppercase small text-muted mb-3">Parámetros de Baja</h6>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Tipo de Proceso</label>
                            <select class="form-select form-select-sm" id="settlement_type" onchange="calculateSettlement()">
                                <option value="finiquito">Finiquito (Renuncia Voluntaria)</option>
                                <option value="liquidacion">Liquidación (Despido Injustificado)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Fecha Efectiva de Baja</label>
                            <input type="date" class="form-control form-control-sm" id="settlement_date" value="<?= date('Y-m-d') ?>" onchange="calculateSettlement()">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Días laborados no pagados</label>
                            <input type="number" class="form-control form-control-sm" id="settlement_extra_days" value="0" min="0" onchange="calculateSettlement()">
                            <div class="form-text small">Días de la quincena/semana actual pendientes de pago.</div>
                        </div>

                        <div class="alert alert-info py-2 px-3 border-0 small mt-4">
                            <i class="fas fa-info-circle me-1"></i> Los cálculos se basan en la LFT y las configuraciones del sistema (Salario Mínimo 2024: $248.93).
                        </div>
                    </div>

                    <!-- Resultados -->
                    <div class="col-md-7">
                        <div id="settlement_results_loading" style="display:none;" class="text-center py-5">
                            <div class="spinner-border text-primary" role="status"></div>
                            <p class="mt-2 text-muted small">Calculando montos...</p>
                        </div>

                        <div id="settlement_results_content">
                            <h6 class="fw-bold text-uppercase small text-muted mb-3">Desglose Estimado</h6>
                            
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <div class="p-2 border rounded bg-light">
                                        <div class="small text-muted" style="font-size: 0.65rem;">Salario Diario (SD)</div>
                                        <div class="fw-bold text-dark" id="settlement_sd_val">$ 0.00</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 border rounded bg-light">
                                        <div class="small text-muted" style="font-size: 0.65rem;">S. D. Integrado (SDI)</div>
                                        <div class="fw-bold text-primary" id="settlement_sdi_val">$ 0.00</div>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-sm table-hover align-middle border-bottom">
                                    <tbody id="settlement_table_body">
                                        <!-- Dinámico -->
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-dark">
                                            <th class="ps-3 py-2">TOTAL ESTIMADO</th>
                                            <th class="pe-3 py-2 text-end" id="settlement_total_amount">$ 0.00</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="mt-3 text-muted" style="font-size: 0.75rem;">
                                <i class="fas fa-history me-1"></i> Antigüedad: <span id="settlement_seniority_text">—</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-danger px-4" id="btnConfirmBaja" onclick="processOfficialBaja()">
                    <i class="fas fa-user-times me-1"></i> Confirmar y Aplicar Baja
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    /**
     * openSettlementCalculator
     */
    function openSettlementCalculator(profileId) {
        document.getElementById('settlement_profile_id').value = profileId;
        const modal = new bootstrap.Modal(document.getElementById('modalSettlement'));
        modal.show();
        calculateSettlement();
    }

    /**
     * calculateSettlement
     */
    function calculateSettlement() {
        const profileId = document.getElementById('settlement_profile_id').value;
        const type = document.getElementById('settlement_type').value;
        const date = document.getElementById('settlement_date').value;
        const extraDays = document.getElementById('settlement_extra_days').value;

        const loading = document.getElementById('settlement_results_loading');
        const content = document.getElementById('settlement_results_content');
        
        loading.style.display = 'block';
        content.style.opacity = '0.4';

        fetch(`<?= route_to('hr.worker.settlement.calculate', 0) ?>`.replace('/0', '/' + profileId) + `?type=${type}&date=${date}&extra_days=${extraDays}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(resp => {
            loading.style.display = 'none';
            content.style.opacity = '1';

            if (!resp.success) {
                alert(resp.message);
                return;
            }

            const data = resp.response;
            const fmt = v => '$' + parseFloat(v).toLocaleString('es-MX', { minimumFractionDigits: 2 });
            
            // Mostrar Salarios base detectados
            document.getElementById('settlement_sd_val').textContent = fmt(data.salaries.sd);
            document.getElementById('settlement_sdi_val').textContent = fmt(data.salaries.sdi);

            let html = '';
            
            // Conceptos de Finiquito
            Object.values(data.concepts).forEach(c => {
                html += `<tr>
                    <td class="ps-2 py-2">
                        <div class="fw-bold small text-dark">${c.label}</div>
                        ${c.days ? `<small class="text-muted">${c.days} días prop.</small>` : ''}
                    </td>
                    <td class="pe-2 text-end fw-semibold text-primary">${fmt(c.amount)}</td>
                </tr>`;
            });

            // Indemnizaciones (si aplica)
            if (data.indemnities) {
                html += `<tr class="table-light"><td colspan="2" class="small fw-bold text-uppercase py-1 ps-2">Indemnizaciones LFT</td></tr>`;
                Object.values(data.indemnities).forEach(i => {
                    html += `<tr>
                        <td class="ps-2 py-2">
                            <div class="fw-bold small text-dark">${i.label}</div>
                        </td>
                        <td class="pe-2 text-end fw-semibold text-danger">${fmt(i.amount)}</td>
                    </tr>`;
                });
            }

            document.getElementById('settlement_table_body').innerHTML = html;
            document.getElementById('settlement_total_amount').textContent = fmt(data.total);
            document.getElementById('settlement_seniority_text').textContent = `${data.seniority.years} años, ${data.seniority.months} meses y ${data.seniority.days} días`;
        })
        .catch(err => {
            console.error(err);
            loading.style.display = 'none';
            content.style.opacity = '1';
        });
    }

    /**
     * processOfficialBaja
     */
    function processOfficialBaja() {
        const profileId = document.getElementById('settlement_profile_id').value;
        const type = document.getElementById('settlement_type').value;
        const date = document.getElementById('settlement_date').value;
        const total = document.getElementById('settlement_total_amount').textContent;
        
        // Generar resumen para las notas
        let summary = `Resumen Económico:\n`;
        const rows = document.querySelectorAll('#settlement_table_body tr');
        rows.forEach(r => {
            const label = r.querySelector('.fw-bold')?.textContent;
            const amount = r.querySelector('.text-end')?.textContent;
            if(label && amount) summary += `- ${label}: ${amount}\n`;
        });
        summary += `TOTAL: ${total}\nTipo: ${type.toUpperCase()}`;

        if (!confirm('¿CONFIRMAR BAJA? Esta acción marcará al trabajador como inactivo y registrará los montos del finiquito en sus notas.')) return;

        const btn = document.getElementById('btnConfirmBaja');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Procesando...';

        const csrfInput = document.getElementById('csrf_token');
        const formData = new FormData();
        formData.append('termination_date', date);
        formData.append('type', type);
        formData.append('summary', summary);
        if (csrfInput) formData.append('<?= csrf_token() ?>', csrfInput.value);

        fetch(`<?= route_to('hr.worker.settlement.process_baja', 0) ?>`.replace('/0', '/' + profileId), {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        })
        .then(r => {
            const c = r.headers.get('<?= csrf_header() ?>');
            if (c && csrfInput) csrfInput.value = c;
            return r.json();
        })
        .then(data => {
            if (data.success) {
                if (typeof notifyShow === 'function') notifyShow(data.message, 'success');
                const modal = bootstrap.Modal.getInstance(document.getElementById('modalSettlement'));
                modal.hide();
                openWorkerOffcanvas(profileId); // Recargar perfil
                if (window.workersDataTable) window.workersDataTable.ajax.reload(null, false);
            } else {
                alert(data.message || 'Error al procesar baja');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-user-times me-1"></i> Confirmar y Aplicar Baja';
            }
        })
        .catch(err => {
            console.error(err);
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-user-times me-1"></i> Confirmar y Aplicar Baja';
        });
    }
</script>