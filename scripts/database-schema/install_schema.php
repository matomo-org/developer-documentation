<?php
/**
 * Installs a clean Matomo schema (core tables + default core plugins only) into an existing, empty
 * scratch database, so the schema can be compared and drawn. All config and cache writes go to the
 * given scratch user path (a copy of the config), never to the Matomo checkout.
 *
 * Usage: php install_schema.php <matomo_root> <scratch_db_name> <scratch_user_path>
 */

$root = $argv[1];
$dbName = $argv[2];

// all config and cache writes go to a scratch user path, never to the Matomo checkout
define('PIWIK_USER_PATH', $argv[3]);

define('PIWIK_DOCUMENT_ROOT', $root);
define('PIWIK_INCLUDE_PATH', $root);
define('PIWIK_ENABLE_SESSION_START', false);
require_once $root . '/core/bootstrap.php';

use Piwik\Config;
use Piwik\Db;
use Piwik\DbHelper;
use Piwik\Plugin\Manager as PluginManager;

$environment = new \Piwik\Application\Environment('cli');
$environment->init();

// default plugin list shipped with core (global.ini.php [Plugins])
$globalIni = file_get_contents($root . '/config/global.ini.php');
preg_match('/^\[Plugins\]\s*\n(.*?)^\[/ms', $globalIni, $m);
preg_match_all('/^Plugins\[\]\s*=\s*(\w+)/m', $m[1], $pm);
$defaultPlugins = $pm[1];
// plugins that are always activated
$defaultPlugins = array_values(array_unique(array_merge(
    $defaultPlugins,
    ['CoreHome', 'CoreUpdater', 'CoreAdminHome', 'CoreConsole', 'CorePluginsAdmin', 'CoreVisualizations', 'Installation', 'SitesManager', 'UsersManager', 'API', 'Proxy', 'LanguagesManager', 'Login', 'Dashboard', 'Actions', 'Goals', 'Referrers', 'Live', 'Diagnostics', 'Intl']
)));

$config = Config::getInstance();
$db = $config->database;
$db['dbname'] = $dbName;
$db['tables_prefix'] = '';
$config->database = $db;

Db::destroyDatabaseObject();
// database is created beforehand
Db::destroyDatabaseObject();
Db::createDatabaseObject();

DbHelper::createTables();

$pluginManager = PluginManager::getInstance();
$pluginManager->unloadPlugins();
$pluginManager->loadPlugins($defaultPlugins);
\Piwik\Cache::flushAll();

foreach ($pluginManager->getLoadedPlugins() as $plugin) {
    $plugin->install();
}

// add all dimension columns (log_visit, log_link_visit_action, log_conversion), the same way
// Piwik\Columns\Updater does for a newly installed dimension
\Piwik\Cache::getTransientCache()->flushAll();
$dimensionsByTable = [
    'log_visit' => \Piwik\Plugin\Dimension\VisitDimension::getAllDimensions(),
    'log_link_visit_action' => \Piwik\Plugin\Dimension\ActionDimension::getAllDimensions(),
    'log_conversion' => \Piwik\Plugin\Dimension\ConversionDimension::getAllDimensions(),
];
foreach ($dimensionsByTable as $tableForDimension => $dimensions) {
    echo $tableForDimension . ': ' . count($dimensions) . " dimensions\n";
    foreach ($dimensions as $dimension) {
        $existing = DbHelper::getTableColumns(\Piwik\Common::prefixTable($tableForDimension));
        if (!$dimension->getColumnName() || array_key_exists($dimension->getColumnName(), $existing)) {
            continue;
        }
        foreach ((array) $dimension->install() as $table => $alters) {
            $existingInTable = DbHelper::getTableColumns(\Piwik\Common::prefixTable($table));
            foreach ($alters as $alter) {
                // skip columns another dimension already added
                if (preg_match('/^ADD COLUMN `?(\w+)`?/i', $alter, $am) && array_key_exists($am[1], $existingInTable)) {
                    continue;
                }
                Db::exec('ALTER TABLE `' . \Piwik\Common::prefixTable($table) . '` ' . $alter);
                $existingInTable = DbHelper::getTableColumns(\Piwik\Common::prefixTable($table));
            }
        }
    }
}

// archive tables are created on demand per month; create one pair from core's definition for the diagram
foreach (['archive_numeric', 'archive_blob'] as $archiveType) {
    $sql = DbHelper::getTableCreateSql($archiveType);
    $sql = str_replace('CREATE TABLE ' . $archiveType . ' ', 'CREATE TABLE `' . $archiveType . '_{year}_{month}` ', $sql);
    Db::exec($sql);
}

echo "Loaded plugins: " . implode(', ', array_keys($pluginManager->getLoadedPlugins())) . "\n";
echo "Tables: " . implode(', ', array_map('current', Db::fetchAll('SHOW TABLES'))) . "\n";
