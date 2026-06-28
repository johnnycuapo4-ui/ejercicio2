<?php
require_once "app/controllers/MensajeController.php";

$controller = new MensajeController();

$action = $_GET['action'] ?? 'formulario';

switch ($action) {

    case 'guardar':
        $controller->guardar();
        break;

    case 'listar':
        $controller->listar();
        break;

    default:
        $controller->formulario();
        break;
}
?>