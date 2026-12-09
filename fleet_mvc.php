<?php
/**
 * Front Controller Entry Point for the MVC Fleet Catalog Module.
 */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/customer_auth.php';
require_once __DIR__ . '/app/Controllers/FleetController.php';

$controller = new FleetController($pdo);
$controller->index();
