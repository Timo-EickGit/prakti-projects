<?php
// This file serves as the entry point for the application.
// It initializes the application and routes requests to the appropriate controllers.

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Controllers\HomeController;

$controller = new HomeController();
$controller->index();
?>