<?php

require_once __DIR__ . '/controllers/StudentController.php';

$controller = new StudentController();

$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

switch ($action) {
    case 'create':
        $controller->create();
        break;

    case 'edit':
        if ($id) {
            $controller->edit($id);
        } else {
            header('Location: index.php');
            exit;
        }
        break;

    case 'delete':
        if ($id) {
            $controller->delete($id);
        } else {
            header('Location: index.php');
            exit;
        }
        break;

    case 'index':
    default:
        $controller->index();
        break;
}
