<?php

declare(strict_types=1);

/**
 * PLUGIN-000b: contrato de tabs / dashboard.widgets.
 * php tests/smoke_plugin_000b.php
 */

$failed = 0;
$root   = dirname(__DIR__);

function p0b_ok(bool $cond, string $message): void
{
    global $failed;
    if ($cond) {
        fwrite(STDOUT, "  [OK]    {$message}\n");

        return;
    }

    $failed++;
    fwrite(STDERR, "  [FAIL]  {$message}\n");
}

require $root . '/app/Libraries/PluginSystem/PluginHookRegistry.php';
require $root . '/app/Libraries/PluginSystem/PluginSlotCollector.php';

use App\Libraries\PluginSystem\PluginHookRegistry;
use App\Libraries\PluginSystem\PluginSlotCollector;

$registry = (string) file_get_contents($root . '/app/Libraries/PluginSystem/PluginHookRegistry.php');
$home     = (string) file_get_contents($root . '/app/Views/Dashboards/home.php');
$homeCtrl = (string) file_get_contents($root . '/app/Controllers/Dashboard/Home.php');
$crm      = (string) file_get_contents($root . '/app/Views/CRM/clients_index.php');
$orders   = (string) file_get_contents($root . '/app/Views/Sales/orders_index.php');
$quotes   = (string) file_get_contents($root . '/app/Views/Sales/quotes_index.php');
$tools    = (string) file_get_contents($root . '/public_html/bootstrap/assets/tools.js');
$plugin   = (string) file_get_contents($root . '/plugins/NotasInternas/NotasInternasPlugin.php');
$quick    = (string) file_get_contents($root . '/plugins/NotasInternas/Views/quick_access.php');
$bridge   = (string) file_get_contents($root . '/app/Services/ClientCommerceBridge.php');

p0b_ok(in_array('dashboard.widgets', PluginHookRegistry::wiredHooks(), true), 'wiredHooks incluye dashboard.widgets');
p0b_ok(str_contains($home, '<main class="content">'), 'dashboard: main.content (§14)');
p0b_ok(str_contains($home, 'pluginWidgets'), 'dashboard: recorre pluginWidgets');
p0b_ok(str_contains($homeCtrl, 'PluginSlotCollector::widgets'), 'Home recolecta widgets');
p0b_ok(str_contains($bridge, 'PluginSlotCollector::tabs'), 'ClientCommerceBridge usa PluginSlotCollector');
p0b_ok(str_contains($tools, 'function erpPluginTabs'), 'tools.js: erpPluginTabs');
p0b_ok(str_contains($tools, 'function erpOffcanvasWithPluginTabs'), 'tools.js: erpOffcanvasWithPluginTabs');
p0b_ok(str_contains($crm, 'erpPluginTabs'), 'CRM offcanvas usa pestañas de plugin');
p0b_ok(! str_contains($crm, 'oc-plugin-tabs'), 'CRM ya no pinta alertas en #oc-plugin-tabs');
p0b_ok(str_contains($orders, 'erpOffcanvasWithPluginTabs'), 'pedidos: offcanvas con tabs');
p0b_ok(str_contains($quotes, 'erpOffcanvasWithPluginTabs'), 'cotizaciones: offcanvas con tabs');
p0b_ok(str_contains($plugin, "addAction('dashboard.widgets'"), 'notas-internas registra dashboard.widgets');
p0b_ok(! str_contains($quick, 'function renderDash'), 'notas: sin prepend DOM en el inicio');

$norm = PluginSlotCollector::normalize([
    ['id' => 'servers', 'title' => 'Servidores', 'html' => '<p>ok</p>', 'icon' => 'fa-server', 'order' => 20],
    ['title' => 'Sin html'],
    ['id' => 'x', 'title' => 'Mal icono', 'html' => '<b>x</b>', 'icon' => 'onclick=evil'],
    ['id' => '1bad', 'title' => 'Id inválido', 'html' => '<i>z</i>'],
], false);

p0b_ok(count($norm) === 3, 'normalize descarta slots sin html');
p0b_ok(($norm[count($norm) - 1]['id'] ?? '') === 'servers', 'normalize deja order 20 al final');
$byId = [];
foreach ($norm as $row) {
    $byId[$row['id']] = $row;
}
p0b_ok(isset($byId['servers']) && $byId['servers']['icon'] === 'fa-server', 'icono fa-server válido');
p0b_ok(isset($byId['x']) && $byId['x']['icon'] === '', 'icono inválido se vacía');
p0b_ok(! isset($byId['1bad']), 'id que no cumple el patrón se regenera, no se deja 1bad');
$regen = false;
foreach ($norm as $row) {
    if ($row['title'] === 'Id inválido' && preg_match('/^[a-zA-Z]/', $row['id'])) {
        $regen = true;
    }
}
p0b_ok($regen, 'id inválido se sustituye por un id seguro');

$widgets = PluginSlotCollector::normalize([
    ['id' => 'w1', 'title' => 'W', 'html' => '<p>w</p>', 'col' => 99],
], true);
p0b_ok(($widgets[0]['col'] ?? 0) === 6, 'col fuera de 3/4/6/12 cae a 6');

if ($failed > 0) {
    fwrite(STDERR, "{$failed} comprobaciones fallaron\n");
    exit(1);
}

fwrite(STDOUT, "PLUGIN-000b: comprobaciones en verde\n");
exit(0);
