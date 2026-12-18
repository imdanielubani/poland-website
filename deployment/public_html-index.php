<?php

/*
| Front controller for hosting where the domain's document root is fixed to
| public_html and cannot point at the application's public/ folder (deployment
| option B in docs/HOSTBEAK_DEPLOYMENT.md).
|
| Copy this file to public_html/index.php together with the contents of the
| release's public/ folder. The application itself lives outside the web root
| in ~/ravhold/current.
*/

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$appRoot = dirname(__DIR__).'/ravhold/current';

if (file_exists($maintenance = $appRoot.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $appRoot.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $appRoot.'/bootstrap/app.php';

// public_path(), the Vite manifest and storage:link resolve to public_html.
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
