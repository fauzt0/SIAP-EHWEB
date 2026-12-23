<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index'); //acceso principal

$routes->get('p/quote/(:segment)', 'PublicPages\QuoteApproveController::show/$1', ['as' => 'public.quote.show']);
$routes->post('p/quote/(:segment)/approve', 'PublicPages\QuoteApproveController::approve/$1', ['as' => 'public.quote.approve']);
$routes->post('crm/leads/ingest', 'CRM\LeadImportController::webhook', ['as' => 'crm.leads.webhook']);  

//verificamos la variable de entorno, en caso de ser produccion, no mostramos la ruta de ejemplo
if (ENVIRONMENT !== 'production') {
  $routes->get('example_user', 'Users\ExampleController::index'); //ejemplo (eliminar en produccion)    
}




//rutas de autenticacion shield (autenticacion de usuarios administradores)   
$routes->group('nat', function ($routes) { //equivalente a /admin o /erp 
  service('auth')->routes($routes);  //rutas de autenticacion de shield 

  // subgrupo protegido por inicio de sesion obligatorio
  $routes->group('', ['filter' => 'session'], function ($routes) {

    //rutas para los dashboard
    $routes->get('/', 'Dashboard\Home::index', ['as' => 'dashboard.index']); //acceso principal            

    //rutas de administracion de usuarios
    $routes->group('user', function ($routes) {//agrupamos todas las rutas de administracion de usuarios en un solo grupo
      $routes->get('/', 'Users\UserController::index', ['as' => 'users.list', 'filter' => 'permission:admin.manage-users']); //acceso principal            
      $routes->get('list', 'Users\UserController::index', ['as' => 'users.list.page', 'filter' => 'permission:admin.manage-users']); //acceso principal      
      $routes->post('list_ajax', 'Users\UserController::list_ajax', ['as' => 'users.list_ajax', 'filter' => 'permission:admin.manage-users']); //acceso principal 

      $routes->post('create', 'Users\UserController::create', ['as' => 'user.create', 'filter' => 'permission:users.create']); //crear nuevo usuario (peticion de form o ajax)
      $routes->get('show/(:num)', 'Users\UserController::show/$1', ['as' => 'user.show', 'filter' => 'permission:users.view']);//ruta para mostrar los detalles del usuario (nos permitira ver el perfil y editarlo)                 
      $routes->get('show_ajax/(:num)', 'Users\UserController::show_ajax/$1', ['as' => 'user.show_ajax', 'filter' => 'permission:users.view']); // datos del usuario en JSON para el offcanvas
      $routes->post('update/(:num)', 'Users\UserController::update/$1', ['as' => 'user.update', 'filter' => 'permission:users.edit']);
      $routes->post('delete/(:num)', 'Users\UserController::delete/$1', ['as' => 'user.delete', 'filter' => 'permission:users.delete']); // soft delete
      $routes->post('restore/(:num)', 'Users\UserController::restore/$1', ['as' => 'user.restore', 'filter' => 'permission:users.edit']); // restaurar usuario

      // User Activity
      $routes->get('activity/([0-9]+)', 'Users\UserController::activity/$1', ['as' => 'user.activity', 'filter' => 'permission:users.view']);
      $routes->post('activity_ajax/([0-9]+)', 'Users\UserController::activity_ajax/$1', ['as' => 'user.activity_ajax', 'filter' => 'permission:users.view']);

      // User Permissions
      $routes->get('permissions/([0-9]+)', 'Users\UserController::permissions/$1', ['as' => 'user.permissions', 'filter' => 'permission:admin.manage-users']);
      $routes->post('permissions_save/([0-9]+)', 'Users\UserController::permissions_save/$1', ['as' => 'user.permissions_save', 'filter' => 'permission:admin.manage-users']);

      $routes->get('addPermission/(:num)/', 'Users\UserController::addPermission/$1', ['as' => 'user.permission', 'filter' => 'permission:admin.manage-users']);

      // Perfil del usuario en sesión
      $routes->get('profile', 'Users\UserController::profile', ['as' => 'user.profile']);
      $routes->post('profile_save', 'Users\UserController::profile_save', ['as' => 'user.profile_save']);

      // Catálogo de Roles y Permisos
      $routes->get('roles', 'Users\RoleController::index', ['as' => 'users.roles', 'filter' => 'permission:admin.manage-users']);

    });//fin del grupo user

    // -----------------------------------------------------------------------
    // Bitácora global de administrador (Task 009)
    // -----------------------------------------------------------------------
    $routes->group('admin', function ($routes) {
      $routes->get('audit-log', 'Users\UserController::auditLog', ['as' => 'admin.audit_log', 'filter' => 'permission:admin.audit-log']);
      $routes->post('audit-log/ajax', 'Users\UserController::auditLog_ajax', ['as' => 'admin.audit_log_ajax', 'filter' => 'permission:admin.audit-log']);

      $routes->group('plugins', ['namespace' => 'App\Controllers\Admin'], static function ($routes) {
        $routes->get('/', 'PluginMarketController::index', ['as' => 'admin.plugins.index', 'filter' => 'permission:admin.manage-plugins']);
        $routes->post('install', 'PluginMarketController::install', ['as' => 'admin.plugins.install', 'filter' => 'permission:admin.manage-plugins']);
        $routes->post('uninstall', 'PluginMarketController::uninstall', ['as' => 'admin.plugins.uninstall', 'filter' => 'permission:admin.manage-plugins']);
        $routes->post('activate', 'PluginMarketController::activate', ['as' => 'admin.plugins.activate', 'filter' => 'permission:admin.manage-plugins']);
        $routes->post('deactivate', 'PluginMarketController::deactivate', ['as' => 'admin.plugins.deactivate', 'filter' => 'permission:admin.manage-plugins']);
        $routes->post('restore', 'PluginMarketController::restore', ['as' => 'admin.plugins.restore', 'filter' => 'permission:admin.manage-plugins']);
        $routes->post('purge', 'PluginMarketController::purge', ['as' => 'admin.plugins.purge', 'filter' => 'permission:admin.manage-plugins']);
        $routes->post('update', 'PluginMarketController::update', ['as' => 'admin.plugins.update', 'filter' => 'permission:admin.manage-plugins']);
        $routes->get('settings/(:segment)', 'PluginMarketController::settings/$1', ['as' => 'admin.plugins.settings', 'filter' => 'permission:admin.manage-plugins']);
        $routes->post('settings/(:segment)/save', 'PluginMarketController::settings_save/$1', ['as' => 'admin.plugins.settings.save', 'filter' => 'permission:admin.manage-plugins']);
      });
    });

    // -----------------------------------------------------------------------
    // Rutas del módulo de Recursos Humanos
    // -----------------------------------------------------------------------
    $routes->group('hr', ['filter' => 'permission:hr.access'], function ($routes) {

      // Vista principal: Listado de trabajadores
      $routes->get('/', 'HR\WorkerController::index', ['as' => 'hr.index']);
      $routes->get('workers', 'HR\WorkerController::index', ['as' => 'hr.workers']);
      $routes->post('workers_ajax', 'HR\WorkerController::workers_ajax', ['as' => 'hr.workers_ajax']);

      // Perfil de trabajador (Offcanvas + vista completa)
      $routes->get('worker/show_ajax/(:num)', 'HR\WorkerController::show_ajax/$1', ['as' => 'hr.worker.show_ajax', 'filter' => 'permission:hr.view']);
      
      // Gestión de Incidencias
      $routes->get('incidences', 'HR\WorkerIncidenceController::index', ['as' => 'hr.incidences.index', 'filter' => 'permission:hr.view']);
      $routes->post('incidences/list-ajax', 'HR\WorkerIncidenceController::listAjax', ['as' => 'hr.incidences.listAjax', 'filter' => 'permission:hr.view']);
      $routes->post('worker/incidence/add', 'HR\WorkerIncidenceController::addIncidenceAjax', ['as' => 'hr.worker.incidence.add', 'filter' => 'permission:hr.edit']);
      $routes->post('worker/incidence/update_status', 'HR\WorkerIncidenceController::updateIncidenceStatusAjax', ['as' => 'hr.worker.incidence.update', 'filter' => 'permission:hr.edit']);
      $routes->get('incidences/file/(:num)', 'HR\WorkerIncidenceController::downloadIncidenceFile/$1', ['as' => 'hr.incidences.file', 'filter' => 'permission:hr.view']);
      
      // Gestión de Vacaciones (Fase 3)
      $routes->get('worker/vacations/global', 'HR\WorkerVacationController::getGlobalVacations', ['as' => 'hr.worker.vacations.global', 'filter' => 'permission:hr.view']);
      $routes->get('worker/vacations/get/(:num)', 'HR\WorkerVacationController::getVacations/$1', ['as' => 'hr.worker.vacations.get', 'filter' => 'permission:hr.view']);
      $routes->post('worker/vacations/add', 'HR\WorkerVacationController::addVacationAjax', ['as' => 'hr.worker.vacations.add', 'filter' => 'permission:hr.edit']);
      $routes->post('worker/vacations/update_status/(:num)', 'HR\WorkerVacationController::updateStatusAjax/$1', ['as' => 'hr.worker.vacations.update_status', 'filter' => 'permission:hr.edit']);
      $routes->post('worker/vacations/delete/(:num)', 'HR\WorkerVacationController::deleteAjax/$1', ['as' => 'hr.worker.vacations.delete', 'filter' => 'permission:hr.edit']);

      // Finiquitos y Bajas (Fase 4)
      $routes->get('worker/settlement/calculate/(:num)', 'HR\WorkerSettlementController::calculateAjax/$1', ['as' => 'hr.worker.settlement.calculate', 'filter' => 'permission:hr.view']);
      $routes->post('worker/settlement/process_baja/(:num)', 'HR\WorkerSettlementController::processBajaAjax/$1', ['as' => 'hr.worker.settlement.process_baja', 'filter' => 'permission:hr.edit']);

      $routes->get('documents/download/(:num)', 'HR\WorkerDocumentController::downloadDocument/$1', ['as' => 'hr.documents.download', 'filter' => 'permission:hr.view']);
      $routes->post('documents/delete/(:num)', 'HR\WorkerDocumentController::deleteDocument/$1', ['as' => 'hr.documents.delete', 'filter' => 'permission:hr.edit']);
      $routes->post('documents/restore/(:num)', 'HR\WorkerDocumentController::restoreDocument/$1', ['as' => 'hr.documents.restore', 'filter' => 'permission:hr.edit']);
      $routes->post('documents/update/(:num)', 'HR\WorkerDocumentController::updateDocument/$1', ['as' => 'hr.documents.update', 'filter' => 'permission:hr.edit']);

      // Alta de trabajador
      $routes->get('worker/new', 'HR\WorkerController::new_worker', ['as' => 'hr.worker.new', 'filter' => 'permission:hr.create']);
      $routes->post('worker/create', 'HR\WorkerController::create', ['as' => 'hr.worker.create', 'filter' => 'permission:hr.create']);

      // Edición de trabajador
      $routes->get('worker/edit/(:num)', 'HR\WorkerController::edit/$1', ['as' => 'hr.worker.edit', 'filter' => 'permission:hr.edit']);
      $routes->post('worker/update/(:num)', 'HR\WorkerController::update/$1', ['as' => 'hr.worker.update', 'filter' => 'permission:hr.edit']);
      $routes->post('worker/add_document_ajax/(:num)', 'HR\WorkerDocumentController::addDocumentAjax/$1', ['as' => 'hr.worker.add_document_ajax', 'filter' => 'permission:hr.edit']);

      // Eliminación y restauración (Soft Delete)
      $routes->post('worker/delete/(:num)', 'HR\WorkerController::delete/$1', ['as' => 'hr.worker.delete', 'filter' => 'permission:hr.delete']);
      $routes->post('worker/restore/(:num)', 'HR\WorkerController::restore/$1', ['as' => 'hr.worker.restore', 'filter' => 'permission:hr.edit']);

      // Catálogos (Departamentos y Puestos)
      $routes->group('catalogs', function ($routes) {
          $routes->get('/', 'HR\CatalogController::index', ['as' => 'hr.catalogs.index']);
          
          // Departamentos
          $routes->post('departments/save', 'HR\CatalogController::saveDepartment', ['as' => 'hr.catalogs.department.save', 'filter' => 'permission:hr.edit']);
          $routes->post('departments/delete/(:num)', 'HR\CatalogController::deleteDepartment/$1', ['as' => 'hr.catalogs.department.delete', 'filter' => 'permission:hr.edit']);
          
          // Puestos
          $routes->post('jobs/save', 'HR\CatalogController::saveJob', ['as' => 'hr.catalogs.job.save', 'filter' => 'permission:hr.edit']);
          $routes->post('jobs/delete/(:num)', 'HR\CatalogController::deleteJob/$1', ['as' => 'hr.catalogs.job.delete', 'filter' => 'permission:hr.edit']);

          // Turnos / Horarios
          $routes->post('shifts/save', 'HR\CatalogController::saveShift', ['as' => 'hr.catalogs.shift.save', 'filter' => 'permission:hr.edit']);
          $routes->post('shifts/delete/(:num)', 'HR\CatalogController::deleteShift/$1', ['as' => 'hr.catalogs.shift.delete', 'filter' => 'permission:hr.edit']);
      });

      // ── Contratos y Plantillas ──────────────────────────────────────────
      $routes->group('contracts', function($routes) {
          // Plantillas
          $routes->get('templates', 'HR\ContractTemplateController::index', ['as' => 'hr.contracts.templates.index']);
          $routes->post('templates/list-ajax', 'HR\ContractTemplateController::listAjax', ['as' => 'hr.contracts.templates.listAjax']);
          $routes->get('templates/new', 'HR\ContractTemplateController::form', ['as' => 'hr.contracts.templates.new']);
          $routes->get('templates/edit/(:num)', 'HR\ContractTemplateController::form/$1', ['as' => 'hr.contracts.templates.edit']);
          $routes->get('templates/get-base-model', 'HR\ContractTemplateController::getBaseModel', ['as' => 'hr.contracts.templates.getBaseModel']);
          $routes->post('templates/save', 'HR\ContractTemplateController::save', ['as' => 'hr.contracts.templates.save', 'filter' => 'permission:hr.edit']);
          $routes->post('templates/delete/(:num)', 'HR\ContractTemplateController::delete/$1', ['as' => 'hr.contracts.templates.delete', 'filter' => 'permission:hr.edit']);

          // Descarga y Gestión de Contratos del Trabajador
          $routes->get('download/(:num)', 'HR\WorkerContractController::downloadContract/$1', ['as' => 'hr.contracts.download', 'filter' => 'permission:hr.view']);
          $routes->get('history/(:num)', 'HR\WorkerContractController::contractHistory/$1', ['as' => 'hr.contracts.history', 'filter' => 'permission:hr.view']);
          $routes->get('get_contracts/(:num)', 'HR\WorkerContractController::getContracts/$1', ['as' => 'hr.contracts.get', 'filter' => 'permission:hr.view']);
          
          // Generación Manual Avanzada
          $routes->get('generate/(:num)', 'HR\WorkerContractController::generateContractView/$1', ['as' => 'hr.contracts.generate', 'filter' => 'permission:hr.edit']);
          $routes->get('generate/(:num)/(:num)', 'HR\WorkerContractController::generateContractView/$1/$2', ['as' => 'hr.contracts.generate_edit', 'filter' => 'permission:hr.edit']);
          $routes->post('render-template', 'HR\WorkerContractController::getRenderedTemplateAjax', ['as' => 'hr.contracts.render_template', 'filter' => 'permission:hr.edit']);
          $routes->post('preview-raw', 'HR\WorkerContractController::previewPdfRaw', ['as' => 'hr.contracts.preview_raw', 'filter' => 'permission:hr.edit']);
          $routes->post('save-manual/(:num)', 'HR\WorkerContractController::saveManualContract/$1', ['as' => 'hr.contracts.save_manual', 'filter' => 'permission:hr.edit']);
      });

      // ── Nóminas (Payroll) ──────────────────────────────────────────────
      $routes->group('payroll', ['filter' => 'permission:hr.access'], function ($routes) {
          $routes->get('/', 'HR\PayrollController::index', ['as' => 'hr.payroll.index']);
          $routes->post('list_ajax', 'HR\PayrollController::list_ajax', ['as' => 'hr.payroll.list_ajax']);
          $routes->get('create', 'HR\PayrollController::create', ['as' => 'hr.payroll.create', 'filter' => 'permission:hr.manage-payroll']);
          $routes->post('store', 'HR\PayrollController::store', ['as' => 'hr.payroll.store', 'filter' => 'permission:hr.manage-payroll']);
          $routes->get('show/(:num)', 'HR\PayrollController::show/$1', ['as' => 'hr.payroll.show']);
          $routes->post('approve/(:num)', 'HR\PayrollController::approve/$1', ['as' => 'hr.payroll.approve', 'filter' => 'permission:hr.manage-payroll']);
          $routes->post('cancel/(:num)', 'HR\PayrollController::cancel/$1', ['as' => 'hr.payroll.cancel', 'filter' => 'permission:hr.manage-payroll']);
          $routes->post('entry/update/(:num)', 'HR\PayrollController::updateEntry/$1', ['as' => 'hr.payroll.entry.update', 'filter' => 'permission:hr.manage-payroll']);
          $routes->post('entry/mark-paid/(:num)', 'HR\PayrollController::markPaid/$1', ['as' => 'hr.payroll.entry.paid', 'filter' => 'permission:hr.manage-payroll']);
          $routes->post('period/mark-paid/(:num)', 'HR\PayrollController::markPeriodPaid/$1', ['as' => 'hr.payroll.period.paid', 'filter' => 'permission:hr.manage-payroll']);
          $routes->get('receipt/(:num)', 'HR\PayrollController::receipt/$1', ['as' => 'hr.payroll.receipt']);
          $routes->get('schedule', 'HR\PayrollController::schedule', ['as' => 'hr.payroll.schedule']);
          $routes->post('schedule_ajax', 'HR\PayrollController::schedule_ajax', ['as' => 'hr.payroll.schedule_ajax']);
          $routes->post('schedule/store', 'HR\PayrollController::storeSchedule', ['as' => 'hr.payroll.schedule.store', 'filter' => 'permission:hr.manage-payroll']);
          $routes->post('schedule/update/(:num)', 'HR\PayrollController::updateSchedule/$1', ['as' => 'hr.payroll.schedule.update', 'filter' => 'permission:hr.manage-payroll']);
          $routes->post('schedule/delete/(:num)', 'HR\PayrollController::deleteSchedule/$1', ['as' => 'hr.payroll.schedule.delete', 'filter' => 'permission:hr.manage-payroll']);
      });

      $routes->get('attendance', 'HR\AttendanceController::index', ['as' => 'hr.attendance.index']);
      $routes->post('attendance/list_ajax', 'HR\AttendanceController::list_ajax', ['as' => 'hr.attendance.list_ajax']);
      $routes->post('attendance/schedules_ajax', 'HR\AttendanceController::schedules_ajax', ['as' => 'hr.attendance.schedules_ajax']);

    }); // fin del grupo hr

    $routes->group('crm', ['filter' => 'permission:crm.access'], function ($routes) {
        $routes->get('/', 'CRM\ClientController::index', ['as' => 'crm.clients']);
        $routes->get('clients', 'CRM\ClientController::index', ['as' => 'crm.clients.index']);
        $routes->post('clients/list_ajax', 'CRM\ClientController::list_ajax', ['as' => 'crm.clients.ajax']);
        $routes->get('clients/show_ajax/(:num)', 'CRM\ClientController::show_ajax/$1', ['as' => 'crm.clients.show_ajax']);
        $routes->post('clients/store', 'CRM\ClientController::store', ['as' => 'crm.clients.store', 'filter' => 'permission:crm.manage']);
        $routes->post('clients/update/(:num)', 'CRM\ClientController::update/$1', ['as' => 'crm.clients.update', 'filter' => 'permission:crm.manage']);
        $routes->post('clients/delete/(:num)', 'CRM\ClientController::delete/$1', ['as' => 'crm.clients.delete', 'filter' => 'permission:crm.delete']);
        $routes->get('clients/rfc_check', 'CRM\ClientController::rfc_check', ['as' => 'crm.clients.rfc_check']);
        $routes->post('clients/import_csv', 'CRM\LeadImportController::import_csv', ['as' => 'crm.leads.import', 'filter' => 'permission:crm.manage']);
        $routes->get('pipeline_ajax', 'CRM\ClientController::pipeline_ajax', ['as' => 'crm.pipeline.ajax']);
        $routes->post('pipeline/move/(:num)', 'CRM\ClientController::pipeline_move/$1', ['as' => 'crm.pipeline.move', 'filter' => 'permission:crm.manage']);
        $routes->get('clients/(:num)/followups', 'CRM\FollowupController::history_ajax/$1', ['as' => 'crm.followups.history']);
        $routes->post('clients/(:num)/followups', 'CRM\FollowupController::store/$1', ['as' => 'crm.followups.store', 'filter' => 'permission:crm.manage']);

        $routes->get('opportunities', 'CRM\OpportunityController::index', ['as' => 'crm.opportunities']);
        $routes->post('opportunities/list_ajax', 'CRM\OpportunityController::list_ajax', ['as' => 'crm.opportunities.ajax']);
        $routes->get('opportunities/board_ajax', 'CRM\OpportunityController::board_ajax', ['as' => 'crm.opportunities.board']);
        $routes->post('opportunities/store', 'CRM\OpportunityController::store', ['as' => 'crm.opportunities.store', 'filter' => 'permission:crm.manage']);
        $routes->post('opportunities/move/(:num)', 'CRM\OpportunityController::move/$1', ['as' => 'crm.opportunities.move', 'filter' => 'permission:crm.manage']);
    });

    $routes->group('projects', ['filter' => 'permission:projects.access'], function ($routes) {
        $routes->get('/', 'Projects\ProjectController::index', ['as' => 'projects.index']);
        $routes->post('list_ajax', 'Projects\ProjectController::list_ajax', ['as' => 'projects.ajax']);
        $routes->get('show_ajax/(:num)', 'Projects\ProjectController::show_ajax/$1', ['as' => 'projects.show_ajax']);
        $routes->post('store', 'Projects\ProjectController::store', ['as' => 'projects.store', 'filter' => 'permission:projects.manage']);
        $routes->post('status/(:num)', 'Projects\ProjectController::update_status/$1', ['as' => 'projects.status', 'filter' => 'permission:projects.manage']);
        $routes->post('(:num)/milestones', 'Projects\ProjectController::add_milestone/$1', ['as' => 'projects.milestones', 'filter' => 'permission:projects.manage']);
    });

    $routes->group('sales', ['filter' => 'permission:sales.access'], function ($routes) {
        $routes->get('orders', 'Sales\OrderController::index', ['as' => 'sales.orders']);
        $routes->post('orders/list_ajax', 'Sales\OrderController::list_ajax', ['as' => 'sales.orders.ajax']);
        $routes->get('orders/show_ajax/(:num)', 'Sales\OrderController::show_ajax/$1', ['as' => 'sales.orders.show_ajax']);
        $routes->post('orders/store', 'Sales\OrderController::store', ['as' => 'sales.orders.store', 'filter' => 'permission:sales.create']);
        $routes->post('orders/(:num)/documents', 'Sales\OrderController::upload_document/$1', ['as' => 'sales.orders.documents.upload', 'filter' => 'permission:sales.create']);
        $routes->get('orders/documents/(:num)', 'Sales\OrderController::download_document/$1', ['as' => 'sales.orders.documents.download']);
        $routes->post('orders/(:num)/customer-po', 'Sales\OrderController::generate_customer_po/$1', ['as' => 'sales.orders.customer_po', 'filter' => 'permission:sales.create']);
        $routes->get('customer-po/(:num)', 'Sales\OrderController::customer_po/$1', ['as' => 'sales.customer_po.print']);
        $routes->post('orders/items/(:num)/fulfill', 'Sales\OrderController::fulfill_item/$1', ['as' => 'sales.orders.fulfill', 'filter' => 'permission:sales.activate']);
        $routes->get('quotes', 'Sales\QuoteController::index', ['as' => 'sales.quotes']);
        $routes->post('quotes/list_ajax', 'Sales\QuoteController::list_ajax', ['as' => 'sales.quotes.ajax']);
        $routes->get('quotes/show_ajax/(:num)', 'Sales\QuoteController::show_ajax/$1', ['as' => 'sales.quotes.show_ajax']);
        $routes->post('quotes/store', 'Sales\QuoteController::store', ['as' => 'sales.quotes.store', 'filter' => 'permission:sales.create']);
        $routes->post('quotes/update/(:num)', 'Sales\QuoteController::update/$1', ['as' => 'sales.quotes.update', 'filter' => 'permission:sales.create']);
        $routes->post('quotes/convert/(:num)', 'Sales\QuoteController::convert/$1', ['as' => 'sales.quotes.convert', 'filter' => 'permission:sales.create']);
        $routes->get('pos', 'Sales\PosController::index', ['as' => 'sales.pos', 'filter' => 'permission:sales.pos']);
        $routes->get('pos/products_ajax', 'Sales\PosController::products_ajax', ['as' => 'sales.pos.products', 'filter' => 'permission:sales.pos']);
        $routes->post('pos/checkout', 'Sales\PosController::checkout', ['as' => 'sales.pos.checkout', 'filter' => 'permission:sales.create']);
        $routes->get('documents/quote/(:num)', 'Sales\DocumentController::quote/$1', ['as' => 'sales.documents.quote', 'filter' => 'permission:sales.documents']);
        $routes->get('documents/order/(:num)', 'Sales\DocumentController::order/$1', ['as' => 'sales.documents.order', 'filter' => 'permission:sales.documents']);
        $routes->get('documents/receipt/(:num)', 'Sales\DocumentController::receipt/$1', ['as' => 'sales.documents.receipt', 'filter' => 'permission:sales.documents']);
        $routes->get('documents/quote/(:num)/html', 'Sales\DocumentController::previewQuote/$1', ['as' => 'sales.documents.quote.html', 'filter' => 'permission:sales.documents']);
        $routes->get('documents/order/(:num)/html', 'Sales\DocumentController::previewOrder/$1', ['as' => 'sales.documents.order.html', 'filter' => 'permission:sales.documents']);
        $routes->get('documents/receipt/(:num)/html', 'Sales\DocumentController::previewReceipt/$1', ['as' => 'sales.documents.receipt.html', 'filter' => 'permission:sales.documents']);
        $routes->get('services', 'Sales\OrderController::services', ['as' => 'sales.services']);
        $routes->post('services/list_ajax', 'Sales\OrderController::services_ajax', ['as' => 'sales.services.ajax']);
        $routes->get('billing', 'Sales\BillingController::index', ['as' => 'sales.billing', 'filter' => 'permission:sales.billing']);
        $routes->post('billing/list_ajax', 'Sales\BillingController::list_ajax', ['as' => 'sales.billing.ajax', 'filter' => 'permission:sales.billing']);
        $routes->get('billing/show_ajax/(:num)', 'Sales\BillingController::show_ajax/$1', ['as' => 'sales.billing.show', 'filter' => 'permission:sales.billing']);
        $routes->post('billing/issue', 'Sales\BillingController::issue', ['as' => 'sales.billing.issue', 'filter' => 'permission:sales.billing']);
        $routes->post('billing/pay', 'Sales\BillingController::pay', ['as' => 'sales.billing.pay', 'filter' => 'permission:sales.collections']);
        $routes->post('billing/proof', 'Sales\BillingController::upload_proof', ['as' => 'sales.billing.proof', 'filter' => 'permission:sales.collections']);
        $routes->get('billing/proof/(:num)', 'Sales\BillingController::download_proof/$1', ['as' => 'sales.billing.proof.download', 'filter' => 'permission:sales.collections']);
        $routes->post('billing/activate-item/(:num)', 'Sales\BillingController::activate_item/$1', ['as' => 'sales.billing.activate_item', 'filter' => 'permission:sales.activate']);
        $routes->post('billing/activate-service/(:num)', 'Sales\BillingController::activate_service/$1', ['as' => 'sales.billing.activate_service', 'filter' => 'permission:sales.activate']);
        $routes->post('billing/generate-renewals', 'Sales\BillingController::generate_renewals', ['as' => 'sales.billing.generate', 'filter' => 'permission:sales.billing']);
        $routes->get('billing/forecast_ajax', 'Sales\BillingController::forecast_ajax', ['as' => 'sales.billing.forecast', 'filter' => 'permission:sales.billing']);
    });

    // ── Módulo de Organización (Perfil de Compañía y Sucursales) ──
    $routes->group('organization', ['filter' => 'permission:admin.manage-organization'], function ($routes) {
        $routes->get('profile', 'Organization\OrganizationController::profile', ['as' => 'organization.profile']);
        $routes->post('profile/update', 'Organization\OrganizationController::updateProfile', ['as' => 'organization.profile.update']);
        
        $routes->get('branches', 'Organization\OrganizationController::branches', ['as' => 'organization.branches']);
        $routes->post('branches/list_ajax', 'Organization\OrganizationController::list_ajax', ['as' => 'organization.branches_ajax']);
        $routes->get('branch/get_ajax/(:num)', 'Organization\OrganizationController::get_ajax/$1', ['as' => 'organization.branch.get_ajax']);
        $routes->get('branch/new', 'Organization\OrganizationController::createBranch', ['as' => 'organization.branch.new']);
        $routes->get('branch/edit/(:num)', 'Organization\OrganizationController::editBranch/$1', ['as' => 'organization.branch.edit']);
        $routes->post('branch/save', 'Organization\OrganizationController::saveBranch', ['as' => 'organization.branch.save']);
        $routes->post('branch/toggle_status/(:num)', 'Organization\OrganizationController::toggleBranchStatus/$1', ['as' => 'organization.branch.toggle_status']);
        $routes->post('branch/delete/(:num)', 'Organization\OrganizationController::deleteBranch/$1', ['as' => 'organization.branch.delete']);
        $routes->get('sales-templates', 'Organization\SalesDocumentTemplateController::index', ['as' => 'organization.sales_templates', 'filter' => 'permission:admin.sales-templates']);
        $routes->post('sales-templates/update/(:num)', 'Organization\SalesDocumentTemplateController::update/$1', ['as' => 'organization.sales_templates.update', 'filter' => 'permission:admin.sales-templates']);
    });

        // ── Módulo de Gestión de Proveedores ───────────────────────────
        $routes->group('suppliers', ['filter' => 'permission:catalog.access'], function ($routes) {

            // ── Proveedores (SupplierController) ───────────────────────
            $routes->get('/', 'Financial\SupplierController::index', ['as' => 'suppliers.index']);
            $routes->post('list_ajax', 'Financial\SupplierController::list_ajax', ['as' => 'suppliers.list_ajax']);
            $routes->get('select_ajax', 'Financial\SupplierController::select_ajax', ['as' => 'suppliers.select_ajax']);
            $routes->get('show/(:num)', 'Financial\SupplierController::show/$1', ['as' => 'suppliers.show']);
            $routes->get('get_ajax/(:num)', 'Financial\SupplierController::get_ajax/$1', ['as' => 'suppliers.get_ajax']);

            $routes->post('store', 'Financial\SupplierController::store', ['as' => 'suppliers.store', 'filter' => 'permission:catalog.manage-suppliers']);
            $routes->post('update/(:num)', 'Financial\SupplierController::update/$1', ['as' => 'suppliers.update', 'filter' => 'permission:catalog.manage-suppliers']);
            $routes->post('delete/(:num)', 'Financial\SupplierController::delete/$1', ['as' => 'suppliers.delete', 'filter' => 'permission:catalog.manage-suppliers']);
            $routes->post('restore/(:num)', 'Financial\SupplierController::restore/$1', ['as' => 'suppliers.restore', 'filter' => 'permission:catalog.manage-suppliers']);
            $routes->post('toggle_status/(:num)', 'Financial\SupplierController::toggle_status/$1', ['as' => 'suppliers.toggle_status', 'filter' => 'permission:catalog.manage-suppliers']);

            // Categorías de proveedores (CRUD propio, soft-delete)
            $routes->group('categories', ['filter' => 'permission:catalog.access'], function ($routes) {
                $routes->get('/', 'Financial\SupplierCategoryController::index', ['as' => 'suppliers.categories.index']);
                $routes->post('list_ajax', 'Financial\SupplierCategoryController::list_ajax', ['as' => 'suppliers.categories.list_ajax']);
                $routes->post('store', 'Financial\SupplierCategoryController::store', ['as' => 'suppliers.categories.store', 'filter' => 'permission:catalog.manage-suppliers']);
                $routes->post('update/(:num)', 'Financial\SupplierCategoryController::update/$1', ['as' => 'suppliers.categories.update', 'filter' => 'permission:catalog.manage-suppliers']);
                $routes->post('delete/(:num)', 'Financial\SupplierCategoryController::delete/$1', ['as' => 'suppliers.categories.delete', 'filter' => 'permission:catalog.manage-suppliers']);
                $routes->post('restore/(:num)', 'Financial\SupplierCategoryController::restore/$1', ['as' => 'suppliers.categories.restore', 'filter' => 'permission:catalog.manage-suppliers']);
            });

            // Asociación de productos del catálogo al proveedor
            $routes->get('(:num)/products', 'Financial\SupplierController::get_linked_products/$1', ['as' => 'suppliers.products.list']);
            $routes->post('(:num)/products/link', 'Financial\SupplierController::link_product/$1', ['as' => 'suppliers.products.link', 'filter' => 'permission:catalog.manage-suppliers']);
            $routes->post('(:num)/products/unlink/(:num)', 'Financial\SupplierController::unlink_product/$1/$2', ['as' => 'suppliers.products.unlink', 'filter' => 'permission:catalog.manage-suppliers']);

            // ── Contactos (SupplierContactController) ──────────────────
            $routes->get('(:num)/contacts', 'Financial\SupplierContactController::list_ajax/$1', ['as' => 'suppliers.contacts.list']);
            $routes->get('contacts/get_ajax/(:num)', 'Financial\SupplierContactController::get_ajax/$1', ['as' => 'suppliers.contacts.get_ajax']);
            $routes->post('(:num)/contacts/store', 'Financial\SupplierContactController::store/$1', ['as' => 'suppliers.contacts.store', 'filter' => 'permission:catalog.manage-suppliers']);
            $routes->post('contacts/update/(:num)', 'Financial\SupplierContactController::update/$1', ['as' => 'suppliers.contacts.update', 'filter' => 'permission:catalog.manage-suppliers']);
            $routes->post('contacts/delete/(:num)', 'Financial\SupplierContactController::delete/$1', ['as' => 'suppliers.contacts.delete', 'filter' => 'permission:catalog.manage-suppliers']);
            $routes->post('contacts/set_primary/(:num)', 'Financial\SupplierContactController::set_primary/$1', ['as' => 'suppliers.contacts.set_primary', 'filter' => 'permission:catalog.manage-suppliers']);

            // ── Reportes (solo lectura) ───────────────────────────────
            $routes->get('reports', 'Financial\SupplierReportController::index', ['as' => 'suppliers.reports.index']);
            $routes->get('reports/export', 'Financial\SupplierReportController::export', ['as' => 'suppliers.reports.export']);

            // ── Órdenes de Compra (PurchaseOrderController) ────────────
            $routes->get('purchase-orders', 'Financial\PurchaseOrderController::index', ['as' => 'suppliers.po.index']);
            $routes->post('purchase-orders/list_ajax', 'Financial\PurchaseOrderController::list_ajax', ['as' => 'suppliers.po.list_ajax']);
            $routes->get('purchase-orders/show/(:num)', 'Financial\PurchaseOrderController::show/$1', ['as' => 'suppliers.po.show']);
            $routes->get('purchase-orders/get_ajax/(:num)', 'Financial\PurchaseOrderController::get_ajax/$1', ['as' => 'suppliers.po.get_ajax']);
            $routes->get('purchase-orders/generate_po_number', 'Financial\PurchaseOrderController::generate_po_number', ['as' => 'suppliers.po.generate_number']);
            $routes->get('(:num)/purchase-orders', 'Financial\PurchaseOrderController::by_supplier/$1', ['as' => 'suppliers.po.by_supplier']);

            $routes->post('purchase-orders/store', 'Financial\PurchaseOrderController::store', ['as' => 'suppliers.po.store', 'filter' => 'permission:catalog.manage-suppliers']);
            $routes->post('purchase-orders/update/(:num)', 'Financial\PurchaseOrderController::update/$1', ['as' => 'suppliers.po.update', 'filter' => 'permission:catalog.manage-suppliers']);
            $routes->post('purchase-orders/update_status/(:num)', 'Financial\PurchaseOrderController::update_status/$1', ['as' => 'suppliers.po.update_status', 'filter' => 'permission:catalog.manage-suppliers']);
            $routes->post('purchase-orders/delete/(:num)', 'Financial\PurchaseOrderController::delete/$1', ['as' => 'suppliers.po.delete', 'filter' => 'permission:catalog.manage-suppliers']);
            $routes->post('purchase-orders/restore/(:num)', 'Financial\PurchaseOrderController::restore/$1', ['as' => 'suppliers.po.restore', 'filter' => 'permission:catalog.manage-suppliers']);

            // ── PDF Export — Purchase Order Download (§9) ─────────────────
            $routes->get('purchase-orders/download/(:num)', 'Financial\PurchaseOrderController::download/$1', ['as' => 'suppliers.po.download']);

            // ── Documentos de OC ─────────────────────────────────────────
            $routes->get('purchase-orders/(:num)/documents', 'Financial\PurchaseOrderDocumentController::list_documents/$1', ['as' => 'suppliers.po.documents.list']);
            $routes->post('purchase-orders/(:num)/documents', 'Financial\PurchaseOrderDocumentController::upload_document/$1', ['as' => 'suppliers.po.documents.upload', 'filter' => 'permission:catalog.po-documents']);
            $routes->get('purchase-orders/documents/download/(:num)', 'Financial\PurchaseOrderDocumentController::download_document/$1', ['as' => 'suppliers.po.documents.download']);
            $routes->post('purchase-orders/documents/delete/(:num)', 'Financial\PurchaseOrderDocumentController::delete_document/$1', ['as' => 'suppliers.po.documents.delete', 'filter' => 'permission:catalog.po-documents']);

            // ── Correo de OC ─────────────────────────────────────────────
            $routes->get('purchase-orders/(:num)/email/compose', 'Financial\PurchaseOrderDocumentController::compose_email/$1', ['as' => 'suppliers.po.email.compose']);
            $routes->post('purchase-orders/(:num)/email/send', 'Financial\PurchaseOrderDocumentController::send_email/$1', ['as' => 'suppliers.po.email.send', 'filter' => 'permission:catalog.po-send-email']);

            // ── Servicios recurrentes ────────────────────────────────────
            $routes->get('recurring', 'Financial\RecurringExpenseController::index', ['as' => 'suppliers.recurring.index']);
            $routes->post('recurring/list_ajax', 'Financial\RecurringExpenseController::list_ajax', ['as' => 'suppliers.recurring.list_ajax']);
            $routes->get('recurring/calendar_ajax', 'Financial\RecurringExpenseController::calendar_ajax', ['as' => 'suppliers.recurring.calendar_ajax']);
            $routes->post('recurring/generate', 'Financial\RecurringExpenseController::generate', ['as' => 'suppliers.recurring.generate', 'filter' => 'permission:catalog.recurring-manage']);
            $routes->post('recurring/templates/store', 'Financial\RecurringExpenseController::store_template', ['as' => 'suppliers.recurring.templates.store', 'filter' => 'permission:catalog.recurring-manage']);
            $routes->get('recurring/templates/get_ajax/(:num)', 'Financial\RecurringExpenseController::get_template/$1', ['as' => 'suppliers.recurring.templates.get']);
            $routes->post('recurring/templates/update/(:num)', 'Financial\RecurringExpenseController::update_template/$1', ['as' => 'suppliers.recurring.templates.update', 'filter' => 'permission:catalog.recurring-manage']);
            $routes->post('recurring/templates/toggle/(:num)', 'Financial\RecurringExpenseController::toggle_template/$1', ['as' => 'suppliers.recurring.templates.toggle', 'filter' => 'permission:catalog.recurring-manage']);
            $routes->post('recurring/expenses/(:num)/pay', 'Financial\RecurringExpenseController::mark_paid/$1', ['as' => 'suppliers.recurring.pay', 'filter' => 'permission:catalog.recurring-manage']);
            $routes->post('recurring/expenses/(:num)/cancel', 'Financial\RecurringExpenseController::cancel_expense/$1', ['as' => 'suppliers.recurring.cancel', 'filter' => 'permission:catalog.recurring-manage']);
            $routes->post('recurring/expenses/(:num)/reschedule', 'Financial\RecurringExpenseController::reschedule_expense/$1', ['as' => 'suppliers.recurring.reschedule', 'filter' => 'permission:catalog.recurring-manage']);
            $routes->get('recurring/expenses/(:num)/documents', 'Financial\RecurringExpenseController::list_documents/$1', ['as' => 'suppliers.recurring.documents.list']);
            $routes->post('recurring/expenses/(:num)/documents', 'Financial\RecurringExpenseController::upload_document/$1', ['as' => 'suppliers.recurring.documents.upload', 'filter' => 'permission:catalog.recurring-manage']);
            $routes->get('recurring/documents/download/(:num)', 'Financial\RecurringExpenseController::download_document/$1', ['as' => 'suppliers.recurring.documents.download']);
            $routes->post('recurring/documents/delete/(:num)', 'Financial\RecurringExpenseController::delete_document/$1', ['as' => 'suppliers.recurring.documents.delete', 'filter' => 'permission:catalog.recurring-manage']);

            // ── Activity Timeline (Offcanvas) (§10) ──────────────────────
            $routes->get('(:num)/activity', 'Financial\SupplierController::activity/$1', ['as' => 'suppliers.activity']);

            // ── Recurring Expenses / Services Association (§11) ──────────
            $routes->get('(:num)/services', 'Financial\SupplierController::list_services/$1', ['as' => 'suppliers.services.list']);
            $routes->post('(:num)/services/store', 'Financial\SupplierController::store_service/$1', ['as' => 'suppliers.services.store', 'filter' => 'permission:catalog.recurring-manage']);

        }); // fin del grupo suppliers

        // ── Catálogo de Productos y Servicios ──────────────────────────
    $routes->group('catalog', ['filter' => 'permission:catalog.access'], function ($routes) {
        
        // Categorías
        $routes->get('categories', 'Catalog\CatalogCategoryController::index', ['as' => 'catalog.categories']);
        $routes->post('categories/list_ajax', 'Catalog\CatalogCategoryController::categories_ajax', ['as' => 'catalog.categories_ajax']);
        $routes->get('categories/get_ajax/(:num)', 'Catalog\CatalogCategoryController::get_ajax/$1', ['as' => 'catalog.categories.get']);
        $routes->post('categories/save', 'Catalog\CatalogCategoryController::save_ajax', ['as' => 'catalog.categories.save', 'filter' => 'permission:catalog.manage']);
        $routes->post('categories/delete/(:num)', 'Catalog\CatalogCategoryController::delete_ajax/$1', ['as' => 'catalog.categories.delete', 'filter' => 'permission:catalog.manage']);
        $routes->post('categories/toggle_status/(:num)', 'Catalog\CatalogCategoryController::toggle_status_ajax/$1', ['as' => 'catalog.categories.toggle_status', 'filter' => 'permission:catalog.manage']);

        // Productos
        $routes->get('products', 'Catalog\CatalogProductController::index', ['as' => 'catalog.products']);
        $routes->post('products/list_ajax', 'Catalog\CatalogProductController::products_ajax', ['as' => 'catalog.products_ajax']);
        $routes->get('products/new', 'Catalog\CatalogProductController::create', ['as' => 'catalog.products.create', 'filter' => 'permission:catalog.manage']);
        $routes->post('products/store', 'Catalog\CatalogProductController::store', ['as' => 'catalog.products.store', 'filter' => 'permission:catalog.manage']);
        $routes->get('products/edit/(:num)', 'Catalog\CatalogProductController::edit/$1', ['as' => 'catalog.products.edit', 'filter' => 'permission:catalog.manage']);
        $routes->post('products/update/(:num)', 'Catalog\CatalogProductController::update/$1', ['as' => 'catalog.products.update', 'filter' => 'permission:catalog.manage']);
        $routes->post('products/delete/(:num)', 'Catalog\CatalogProductController::delete/$1', ['as' => 'catalog.products.delete', 'filter' => 'permission:catalog.manage']);
        $routes->post('products/restore/(:num)', 'Catalog\CatalogProductController::restore/$1', ['as' => 'catalog.products.restore', 'filter' => 'permission:catalog.manage']);
        $routes->post('products/toggle_status/(:num)', 'Catalog\CatalogProductController::toggle_status_ajax/$1', ['as' => 'catalog.products.toggle_status', 'filter' => 'permission:catalog.manage']);

        // Imágenes de producto
        $routes->post('products/images/delete/(:num)', 'Catalog\CatalogProductController::delete_image/$1', ['as' => 'catalog.products.image.delete', 'filter' => 'permission:catalog.manage']);
        $routes->post('products/images/set_main/(:num)', 'Catalog\CatalogProductController::set_main_image/$1', ['as' => 'catalog.products.image.set_main', 'filter' => 'permission:catalog.manage']);

        // ── Planes de Precios (Motor de Precios) ──
        $routes->get('products/(:num)/plans', 'Catalog\CatalogPlanController::getPlans/$1', ['as' => 'catalog.plans.list']);
        $routes->post('products/(:num)/plans/store', 'Catalog\CatalogPlanController::storePlan/$1', ['as' => 'catalog.plans.store', 'filter' => 'permission:catalog.manage']);
        $routes->post('plans/update/(:num)', 'Catalog\CatalogPlanController::updatePlan/$1', ['as' => 'catalog.plans.update', 'filter' => 'permission:catalog.manage']);
        $routes->post('plans/delete/(:num)', 'Catalog\CatalogPlanController::deletePlan/$1', ['as' => 'catalog.plans.delete', 'filter' => 'permission:catalog.manage']);
        $routes->post('plans/toggle/(:num)', 'Catalog\CatalogPlanController::togglePlan/$1', ['as' => 'catalog.plans.toggle', 'filter' => 'permission:catalog.manage']);

        // ── Relaciones de Productos (Bundles / Gifts / Upsells) ──
        $routes->get('products/(:num)/relations', 'Catalog\CatalogPlanController::getRelations/$1', ['as' => 'catalog.relations.list']);
        $routes->post('products/(:num)/relations/store', 'Catalog\CatalogPlanController::storeRelation/$1', ['as' => 'catalog.relations.store', 'filter' => 'permission:catalog.manage']);
        $routes->post('relations/delete/(:num)', 'Catalog\CatalogPlanController::deleteRelation/$1', ['as' => 'catalog.relations.delete', 'filter' => 'permission:catalog.manage']);

        // ── Inventario y Stock (Hito 4) ──
        $routes->get('products/(:num)/stock',              'Catalog\InventoryController::getStock/$1',        ['as' => 'catalog.inventory.stock']);
        $routes->get('products/(:num)/kardex',             'Catalog\InventoryController::getKardex/$1',       ['as' => 'catalog.inventory.kardex']);
        $routes->post('products/(:num)/stock/movement',    'Catalog\InventoryController::registerMovement/$1',['as' => 'catalog.inventory.movement', 'filter' => 'permission:catalog.manage']);
        $routes->post('products/(:num)/stock/min_alert',   'Catalog\InventoryController::updateMinAlert/$1',  ['as' => 'catalog.inventory.min_alert', 'filter' => 'permission:catalog.manage']);
    });

        $routes->get('session/checkout-logout', 'HR\AttendanceController::checkoutLogout', ['as' => 'hr.attendance.checkout_logout']);
        $routes->get('session/clock/status', 'HR\AttendanceController::clockStatus', ['as' => 'hr.clock.status']);
        $routes->post('session/clock/punch', 'HR\AttendanceController::punchAjax', ['as' => 'hr.clock.punch']);
        $routes->get('session/my-vacations', 'HR\WorkerVacationController::myVacations', ['as' => 'hr.my_vacations']);
        $routes->post('session/my-vacations/request', 'HR\WorkerVacationController::requestMyVacation', ['as' => 'hr.my_vacations.request']);
        $routes->get('session/my-incidences', 'HR\WorkerIncidenceController::myIncidences', ['as' => 'hr.my_incidences']);
        $routes->post('session/my-incidences/request', 'HR\WorkerIncidenceController::requestMyIncidence', ['as' => 'hr.my_incidences.request']);

        // ── Sistema de Alertas / Notificaciones ─────────────────────────
        $routes->group('alerts', function ($routes) {
            // AJAX: Obtener alertas no leídas para el dropdown del topbar
            $routes->get('get-unread', 'System\AlertController::get_unread_ajax', [
                'as' => 'alerts.get_unread',
            ]);

            // AJAX: Marcar una alerta como leída
            $routes->post('mark-read', 'System\AlertController::mark_read_ajax', [
                'as' => 'alerts.mark_read',
            ]);

            // AJAX: Marcar todas como leídas
            $routes->post('mark-all-read', 'System\AlertController::mark_all_read_ajax', [
                'as' => 'alerts.mark_all_read',
            ]);

            // Vista HTML: Historial completo de notificaciones
            $routes->get('history', 'System\AlertController::history', [
                'as' => 'alerts.history',
            ]);

            // AJAX: DataTable del historial
            $routes->post('history-ajax', 'System\AlertController::history_ajax', [
                'as' => 'alerts.history_ajax',
            ]);
        });

    // ── Contabilidad / tesorería ──────────────────────────────────────────
    $routes->group('accounting', ['filter' => 'permission:finance.access'], function ($routes) {
      $routes->get('/', 'Accounting\DashboardController::index', ['as' => 'accounting.dashboard']);
      $routes->post('ledger_ajax', 'Accounting\DashboardController::ledger_ajax', ['as' => 'accounting.ledger_ajax']);

      $routes->get('funds', 'Accounting\FundRequestController::index', ['as' => 'accounting.funds']);
      $routes->post('funds/list_ajax', 'Accounting\FundRequestController::list_ajax', ['as' => 'accounting.funds.ajax']);
      $routes->post('funds/store', 'Accounting\FundRequestController::store', ['as' => 'accounting.funds.store', 'filter' => 'permission:finance.transactions']);
      $routes->post('funds/approve/(:num)', 'Accounting\FundRequestController::approve/$1', ['as' => 'accounting.funds.approve', 'filter' => 'permission:finance.transactions']);
      $routes->post('funds/reject/(:num)', 'Accounting\FundRequestController::reject/$1', ['as' => 'accounting.funds.reject', 'filter' => 'permission:finance.transactions']);
      $routes->post('funds/execute/(:num)', 'Accounting\FundRequestController::execute/$1', ['as' => 'accounting.funds.execute', 'filter' => 'permission:finance.transactions']);

      $routes->get('expenses', 'Accounting\ExpenseController::index', ['as' => 'accounting.expenses']);
      $routes->post('expenses/list_ajax', 'Accounting\ExpenseController::list_ajax', ['as' => 'accounting.expenses.ajax']);
      $routes->post('expenses/store', 'Accounting\ExpenseController::store', ['as' => 'accounting.expenses.store', 'filter' => 'permission:finance.transactions']);
      $routes->post('expenses/mark_paid/(:num)', 'Accounting\ExpenseController::mark_paid/$1', ['as' => 'accounting.expenses.pay', 'filter' => 'permission:finance.transactions']);

      $routes->get('invoices', 'Accounting\InvoiceController::index', ['as' => 'accounting.invoices']);
      $routes->post('invoices/supplier_ajax', 'Accounting\InvoiceController::supplier_list_ajax', ['as' => 'accounting.invoices.supplier_ajax']);
      $routes->post('invoices/sales_ajax', 'Accounting\InvoiceController::sales_list_ajax', ['as' => 'accounting.invoices.sales_ajax']);
      $routes->post('invoices/supplier/store', 'Accounting\InvoiceController::store_supplier', ['as' => 'accounting.invoices.supplier.store', 'filter' => 'permission:finance.transactions']);
      $routes->post('invoices/supplier/pay/(:num)', 'Accounting\InvoiceController::pay_supplier/$1', ['as' => 'accounting.invoices.supplier.pay', 'filter' => 'permission:finance.transactions']);
      $routes->post('invoices/sales/issue/(:num)', 'Accounting\InvoiceController::issue_sales/$1', ['as' => 'accounting.invoices.sales.issue', 'filter' => 'permission:finance.transactions']);

      $routes->get('accounts', 'Accounting\AccountController::index', ['as' => 'accounting.accounts', 'filter' => 'permission:finance.settings']);
      $routes->post('accounts/list_ajax', 'Accounting\AccountController::list_ajax', ['as' => 'accounting.accounts.ajax', 'filter' => 'permission:finance.settings']);
      $routes->post('accounts/store', 'Accounting\AccountController::store', ['as' => 'accounting.accounts.store', 'filter' => 'permission:finance.settings']);
    });

  });//fin del grupo protegido por sesion

});


/*
$routes->group('user', function($routes)
{   
  //shield routes

  //Dashboards del erp
  //rutas de administracion de usuario
  //$routes->presenter('user',  ['controller' => 'Users\UserController', 'only' => 'index,new,create', 'as'  => 'usr' ] );        


  //$routes->get('new', 'Usuarios\Usuario::new', ['as'  => 'usuario.new']);
  //$routes->get('/', 'Usuarios\Usuario::listar_usuarios'); //acceso principal 
  //$routes->get('show/(:num)', 'Usuarios\Usuario::show/$1', ['as'  => 'usuario.show' ] );//ruta para el dashboard del admin    
  //$routes->get('new', 'Usuarios\Usuario::new', ['as'  => 'usuario.new']);
  //$routes->get('edit/(:num)', 'Usuarios\Usuario::edit/$1', ['as'  => 'usuario.edit']);
  //$routes->get('remove/(:num)', 'Usuarios\Usuario::remove/$1', ['as'  => 'usuario.remove']);
  //$routes->get('/(.*)', 'Usuarios\Usuario::show/$1', ['as'  => 'usuario.show']);
  //$routes->get('create', 'Usuarios\Usuario::create', ['as'  => 'usuario.create']);
  //$routes->post('update/(:num)', 'Usuarios\Usuario::update/$1', ['as'  => 'usuario.update']);
  //$routes->post('delete/(:num)', 'Usuarios\Usuario::delete/$1', ['as'  => 'usuario.delete']);

});
*/



//$routes->presenter('home');// para consumir desde el navegador

//$routes->resource('home');// para api rest ('api/photo');

// Plugin System: rutas de plugins activos. Fuera del grupo nat; cada plugin declara session y permission.
if (class_exists(\App\Libraries\PluginSystem\PluginManager::class)) {
    \App\Libraries\PluginSystem\PluginManager::loadRoutes($routes);
}