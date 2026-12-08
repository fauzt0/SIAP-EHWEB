<?php

declare(strict_types=1);

/**
 * Fase D — ciclo CLI del mercado (fixture temporal, no toca notas-internas).
 * php tests/smoke_plugin_cli.php
 */

$failed = 0;
$root   = dirname(__DIR__);
$dir    = $root . '/plugins/SmokeCli';
$slug   = 'smoke-cli';
$prefix = 'plg_smokecli_';
$table  = $prefix . 'items';

function cli_ok(bool $cond, string $message): void
{
    global $failed;
    if ($cond) {
        fwrite(STDOUT, "  [OK]    {$message}\n");

        return;
    }

    $failed++;
    fwrite(STDERR, "  [FAIL]  {$message}\n");
}

function cli_spark(array $args): array
{
    global $root;
    $cmd = array_merge(['php', $root . '/spark'], $args);
    $proc = proc_open(
        $cmd,
        [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
        $pipes,
        $root
    );
    if (! is_resource($proc)) {
        return ['code' => 1, 'out' => 'no se pudo lanzar spark'];
    }
    $out = stream_get_contents($pipes[1]) . stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $code = proc_close($proc);
    $out  = preg_replace('/\x1b\[[0-9;]*m/', '', (string) $out) ?? $out;

    return ['code' => $code, 'out' => trim($out)];
}

function cli_env(string $key, string $default): string
{
    global $root;
    static $map = null;
    if ($map === null) {
        $map = [];
        foreach (file($root . '/.env') ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            if (! str_contains($line, '=')) {
                continue;
            }
            [$k, $v] = array_map('trim', explode('=', $line, 2));
            $map[$k] = trim($v, "\"'");
        }
    }

    return $map[$key] ?? $default;
}

function cli_db(): mysqli
{
    $db = @new mysqli(
        cli_env('database.default.hostname', '127.0.0.1'),
        cli_env('database.default.username', 'siap'),
        cli_env('database.default.password', 'siap_local_dev'),
        cli_env('database.default.database', 'siap_ehweb'),
        (int) cli_env('database.default.port', '3306')
    );
    if ($db->connect_errno) {
        fwrite(STDERR, "  [FAIL]  BD: {$db->connect_error}\n");
        exit(1);
    }

    return $db;
}

function cli_rmdir(string $path): void
{
    if (! is_dir($path)) {
        return;
    }
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($it as $file) {
        $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
    }
    rmdir($path);
}

function cli_write_fixture(string $dir): void
{
    cli_rmdir($dir);
    mkdir($dir . '/Database/Migrations', 0775, true);

    $manifest = [
        'slug'         => 'smoke-cli',
        'directory'    => 'SmokeCli',
        'class'        => 'Plugins\\SmokeCli\\SmokeCliPlugin',
        'name'         => 'Smoke CLI',
        'version'      => '1.0.0',
        'description'  => 'Plugin temporal de prueba CLI: instala una tabla de humo y no debe quedar en disco.',
        'author'       => 'CI',
        'icon'         => 'fa-vial',
        'table_prefix' => 'plg_smokecli_',
        'permissions'  => [
            'smokecli.access' => 'Usar el plugin de humo CLI',
        ],
        'settings'     => [
            'note' => [
                'type'    => 'text',
                'label'   => 'Nota',
                'default' => '',
            ],
            'secret' => [
                'type'    => 'password',
                'label'   => 'Secreto',
                'default' => '',
            ],
        ],
    ];
    file_put_contents($dir . '/plugin.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    file_put_contents($dir . '/SmokeCliPlugin.php', <<<'PHP'
<?php

declare(strict_types=1);

namespace Plugins\SmokeCli;

use App\Libraries\PluginSystem\BasePlugin;

class SmokeCliPlugin extends BasePlugin
{
    public function registerHooks(): void
    {
    }
}
PHP);

    file_put_contents(
        $dir . '/Database/Migrations/2026-12-08-010000_CreateSmokeCliItems.php',
        <<<'PHP'
<?php

declare(strict_types=1);

namespace Plugins\SmokeCli\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSmokeCliItems extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 80],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('plg_smokecli_items', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('plg_smokecli_items', true);
    }
}
PHP
    );
}

$action = (string) file_get_contents($root . '/app/Commands/PluginAction.php');
$doctor = (string) file_get_contents($root . '/app/Commands/PluginDoctor.php');
$make   = (string) file_get_contents($root . '/app/Commands/PluginMake.php');
$routes = (string) file_get_contents($root . '/app/Config/Routes.php');

cli_ok(str_contains($action, "'install'"), 'plugin:action install');
cli_ok(str_contains($action, "'uninstall'"), 'plugin:action uninstall');
cli_ok(str_contains($action, "'restore'"), 'plugin:action restore');
cli_ok(str_contains($action, "'purge'"), 'plugin:action purge');
cli_ok(str_contains($action, "\$extra === 'ELIMINAR'"), 'purga CLI exige ELIMINAR');
cli_ok(str_contains($action, 'type === \'password\''), 'settings password no se guarda por CLI');
cli_ok(str_contains($doctor, 'wiredHooks'), 'plugin:doctor valida hooks cableados');
cli_ok(str_contains($make, 'plugin:make'), 'existe plugin:make');
cli_ok(str_contains($routes, 'admin.plugins.install'), 'ruta Market install');
cli_ok(str_contains($routes, 'permission:admin.manage-plugins'), 'Market con permiso Shield');

$routesOut = cli_spark(['routes']);
cli_ok($routesOut['code'] === 0 && str_contains($routesOut['out'], 'admin.plugins.index'), 'spark routes lista el Market');
cli_ok(str_contains($routesOut['out'], 'notasinternas.index'), 'spark routes lista notas-internas');

$db = cli_db();
$notasBefore = (int) ($db->query("SELECT COUNT(*) AS c FROM sys_plugins WHERE slug = 'notas-internas'")->fetch_assoc()['c'] ?? 0);
cli_ok($notasBefore === 1, 'notas-internas sigue instalado antes del ciclo');

register_shutdown_function(static function () use ($dir, $slug, $table, $db): void {
    $bak = $db->query("SHOW TABLES LIKE '_bak_{$table}_%'");
    if ($bak) {
        while ($row = $bak->fetch_row()) {
            $name = $row[0] ?? '';
            if (is_string($name) && $name !== '' && preg_match('/^_bak_plg_smokecli_/', $name)) {
                $db->query('DROP TABLE IF EXISTS `' . $db->real_escape_string($name) . '`');
            }
        }
    }
    $db->query("DROP TABLE IF EXISTS `{$table}`");
    $db->query("DELETE FROM sys_plugin_backups WHERE plugin_slug = '{$slug}'");
    $db->query("DELETE FROM sys_plugin_settings WHERE plugin_slug = '{$slug}'");
    $db->query("DELETE FROM sys_plugin_permissions WHERE plugin_slug = '{$slug}'");
    $db->query("DELETE FROM sys_plugins WHERE slug = '{$slug}'");
    $db->query("DELETE FROM migrations WHERE namespace = 'Plugins\\\\SmokeCli'");
    cli_rmdir($dir);
});

$stale = $db->query("SELECT id FROM sys_plugin_backups WHERE plugin_slug = '{$slug}'")->fetch_all();
foreach ($stale as $row) {
    cli_spark(['plugin:action', 'purge', (string) $row[0], 'ELIMINAR']);
}
$db->query("DELETE FROM sys_plugins WHERE slug = '{$slug}'");
cli_write_fixture($dir);

$install = cli_spark(['plugin:action', 'install', $slug]);
cli_ok($install['code'] === 0, 'install smoke-cli: ' . $install['out']);

$row = $db->query("SELECT status, class_dir, table_prefix FROM sys_plugins WHERE slug = '{$slug}'")->fetch_assoc();
cli_ok(($row['status'] ?? '') === 'active', 'sys_plugins status=active');
cli_ok(($row['class_dir'] ?? '') === 'SmokeCli', 'class_dir = SmokeCli');
cli_ok(($row['table_prefix'] ?? '') === $prefix, 'table_prefix persistido');

$hasTable = $db->query("SHOW TABLES LIKE '{$table}'");
cli_ok($hasTable && $hasTable->num_rows === 1, 'tabla plg_smokecli_items creada');

$perm = (int) ($db->query("SELECT COUNT(*) AS c FROM sys_plugin_permissions WHERE plugin_slug = '{$slug}' AND permission = 'smokecli.access'")->fetch_assoc()['c'] ?? 0);
cli_ok($perm === 1, 'permiso smokecli.access registrado');

$settings = cli_spark(['plugin:action', 'settings', $slug, 'note', 'hola-cli']);
cli_ok($settings['code'] === 0, 'settings texto por CLI');
$secret = cli_spark(['plugin:action', 'settings', $slug, 'secret', 'no-guardar']);
cli_ok($secret['code'] !== 0, 'settings password rechazado por CLI');

$activeUninstall = cli_spark(['plugin:action', 'uninstall', $slug]);
cli_ok($activeUninstall['code'] !== 0, 'uninstall de plugin activo se niega');

$deact = cli_spark(['plugin:action', 'deactivate', $slug]);
cli_ok($deact['code'] === 0, 'deactivate');
$uninst = cli_spark(['plugin:action', 'uninstall', $slug]);
cli_ok($uninst['code'] === 0, 'uninstall: ' . $uninst['out']);

$gone = (int) ($db->query("SELECT COUNT(*) AS c FROM sys_plugins WHERE slug = '{$slug}'")->fetch_assoc()['c'] ?? 0);
cli_ok($gone === 0, 'fila sys_plugins eliminada al desinstalar');
$mig = (int) ($db->query("SELECT COUNT(*) AS c FROM migrations WHERE namespace = 'Plugins\\\\SmokeCli'")->fetch_assoc()['c'] ?? 0);
cli_ok($mig === 0, 'historial de migraciones del fixture limpio');

$backup = $db->query("SELECT id, backup_file, purged_at FROM sys_plugin_backups WHERE plugin_slug = '{$slug}' AND restored_at IS NULL AND purged_at IS NULL ORDER BY id DESC LIMIT 1")->fetch_assoc();
cli_ok(is_array($backup) && (int) $backup['id'] > 0, 'sys_plugin_backups tiene respaldo pendiente');
$backupId = (string) ((int) ($backup['id'] ?? 0));

$purgeNo = cli_spark(['plugin:action', 'purge', $backupId]);
cli_ok($purgeNo['code'] !== 0, 'purge sin ELIMINAR se niega');

$restore = cli_spark(['plugin:action', 'restore', $backupId]);
cli_ok($restore['code'] === 0, 'restore: ' . $restore['out']);
$afterRestore = $db->query("SELECT status FROM sys_plugins WHERE slug = '{$slug}'")->fetch_assoc();
cli_ok(($afterRestore['status'] ?? '') === 'inactive', 'restore deja inactive');
$hasTable2 = $db->query("SHOW TABLES LIKE '{$table}'");
cli_ok($hasTable2 && $hasTable2->num_rows === 1, 'tabla restaurada');

cli_spark(['plugin:action', 'deactivate', $slug]);
$uninst2 = cli_spark(['plugin:action', 'uninstall', $slug]);
cli_ok($uninst2['code'] === 0, 'segundo uninstall');
$backup2 = $db->query("SELECT id FROM sys_plugin_backups WHERE plugin_slug = '{$slug}' AND purged_at IS NULL AND restored_at IS NULL ORDER BY id DESC LIMIT 1")->fetch_assoc();
$backupId2 = (string) ((int) ($backup2['id'] ?? 0));
cli_ok($backupId2 !== '0', 'nuevo respaldo tras segundo uninstall');

$purge = cli_spark(['plugin:action', 'purge', $backupId2, 'ELIMINAR']);
cli_ok($purge['code'] === 0, 'purge ELIMINAR: ' . $purge['out']);
$hasTable3 = $db->query("SHOW TABLES LIKE '{$table}'");
cli_ok(! $hasTable3 || $hasTable3->num_rows === 0, 'tabla real no queda tras purga');

$notasAfter = (int) ($db->query("SELECT COUNT(*) AS c FROM sys_plugins WHERE slug = 'notas-internas' AND status = 'active'")->fetch_assoc()['c'] ?? 0);
cli_ok($notasAfter === 1, 'notas-internas sigue activo después del ciclo');

cli_rmdir($dir);
cli_ok(! is_dir($dir), 'carpeta fixture eliminada');

$doc = cli_spark(['plugin:doctor']);
cli_ok($doc['code'] === 0 && str_contains($doc['out'], '0 errores'), 'plugin:doctor 0 errores tras el ciclo');
cli_ok(str_contains($doc['out'], 'dashboard.widgets'), 'doctor lista dashboard.widgets');

if ($failed > 0) {
    fwrite(STDERR, "{$failed} comprobaciones CLI fallaron\n");
    exit(1);
}

fwrite(STDOUT, "Market CLI: ciclo fixture en verde\n");
exit(0);
