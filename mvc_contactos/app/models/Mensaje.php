<?php
require_once "config/database.php";

class Mensaje {

    public function guardar($nombre, $correo, $asunto, $mensaje) {
        $db = Database::conectar();
        $stmt = $db->prepare("INSERT INTO mensajes(nombre, correo, asunto, mensaje) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $correo, $asunto, $mensaje);
        return $stmt->execute();
    }

    public function obtenerTodos() {
        $db = Database::conectar();
        return $db->query("SELECT * FROM mensajes ORDER BY id DESC");
    }
}
?>