<?php

use App\Controllers\DashboardController;
use App\Controllers\RolesController;

$router->get('/dashboard', [DashboardController::class, 'index']);

$router->get('/roles', [RolesController::class, 'index']);
$router->get('/roles/create', [RolesController::class, 'create']);
$router->post('/roles/store', [RolesController::class, 'store']);
$router->get('/roles/edit', [RolesController::class, 'edit']);
$router->post('/roles/update', [RolesController::class, 'update']);
$router->get('/roles/delete', [RolesController::class, 'delete']);

