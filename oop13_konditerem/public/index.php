<?php
// Hibamegjelenítés bekapcsolása fejlesztés közben
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\GymPassController;

$controller = new GymPassController();
$action = $_GET["action"] ?? 'index';

// BOMBABIZTOS VÁLTÓRENDSZER (ROUTING)
if ($action === 'search') {
    $valasz = $controller->search();
} elseif ($action === 'register') {
    $valasz = $controller->store();
} else {
    $valasz = $controller->index();
}

// Egyetlen központi helyen toljuk ki a JSON-t a képernyőre
print json_encode($valasz, JSON_UNESCAPED_UNICODE);