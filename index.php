<?php


require_once __DIR__ . '/core/App.php';
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/core/Request.php';
require_once __DIR__ . '/config/app.php';
//require_once __DIR__ . '/core/Session.php';

//Session::start();

$app = new App();
$app->run();