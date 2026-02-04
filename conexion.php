<?php

class Conexion
{
    public static function conectar()
    {
        try {
            $conn = new mysqli(
                "127.0.0.1",   // host
                "root",        // usuario
                "",            // contraseña (vacía en XAMPP)
                "medicalpet_system", // nombre REAL de tu BD
                3306
            );

            if ($conn->connect_error) {
                die("Error de conexión: " . $conn->connect_error);
            }

            $conn->set_charset("utf8");
            return $conn;

        } catch (Exception $e) {
            return null;
        }
    }
}
