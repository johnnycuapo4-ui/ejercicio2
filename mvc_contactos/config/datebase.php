<?php
class Database {
    public static function conectar() {
        return new mysqli("localhost", "root", "", "mvc_contactos");
    }
}
?>