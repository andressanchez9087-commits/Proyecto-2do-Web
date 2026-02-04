<?php
require_once __DIR__ . '/../../config/conexion.php';

class Usuario {

    public static function buscarPorEmail($email) {
        // Llamamos al método estático para obtener la conexión
        $conn = Conexion::conectar();

        if (!$conn) {
            die("No se pudo conectar a la base de datos.");
        }

        $sql = "SELECT * FROM usuarios WHERE email = ?";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            die("Error en prepare(): " . $conn->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }
}
