<?php
require_once "app/models/Mensaje.php";

class MensajeController {

    public function formulario() {
        require "app/views/mensajes/formulario.php";
    }

    public function guardar() {
        if ($_POST) {

            $mensaje = new Mensaje();

            $nombre = $_POST['nombre'];
            $correo = $_POST['correo'];
            $asunto = $_POST['asunto'];
            $texto = $_POST['mensaje'];

            $mensaje->guardar($nombre, $correo, $asunto, $texto);

            header("Location: index.php?action=listar");
        }
    }

    public function listar() {
        $mensaje = new Mensaje();
        $mensajes = $mensaje->obtenerTodos();

        require "app/views/mensajes/listar.php";
    }
}
?>