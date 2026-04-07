<?php
require_once 'models/TaskModel.php';
require_once 'controllers/TaskController.php';

$controller = new TaskController();

$action = $_GET['action'] ?? 'index';
$id = $_GET['id']  ?? null;

switch ($action) {
    case 'index':
        $controller->index();
        break;
    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->store($_POST);
        } else {
            echo "Invalid Request Method";
        }
        break;
    case 'done':
        if ($id) {
            $controller->update($id);
        } else {
            echo "ID tidak ditemukan untuk update";
        }
        break;
    case 'delete':
        if ($id) {
            $controller->destroy($id);
        } else {
            echo "ID tidak ditemukan untuk delete";
        }
        break;
    default:
        echo "<h1>404 Not Found</h1>";
        echo "Halaman yang kamu cari tidak ada.";
        break;
}
