<?php
require_once __DIR__ . '/../../config/conexion.php';

class Mascota
{
    public static function crear($nombre, $especie, $raza, $fecha_nacimiento, $sexo, $color, $peso, $id_usuario)
    {
        $conn = Conexion::conectar();
        if (!$conn) return false;

        $sql = "INSERT INTO mascotas 
                (nombre, especie, raza, fecha_nacimiento, sexo, color, peso, id_usuario)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssdi",
            $nombre,
            $especie,
            $raza,
            $fecha_nacimiento,
            $sexo,
            $color,
            $peso,
            $id_usuario
        );

        return $stmt->execute();
    }

    public static function contarTotal()
    {
        $conn = Conexion::conectar();
        if (!$conn) return 0;

        $sql = "SELECT COUNT(*) as total FROM mascotas";
        $res = $conn->query($sql);
        $row = $res->fetch_assoc();
        return $row['total'] ?? 0;
    }

    public static function obtenerTodas()
    {
        $conn = Conexion::conectar();
        if (!$conn) return [];

        $sql = "SELECT m.*, u.nombre AS nombre_dueno
                FROM mascotas m
                INNER JOIN usuarios u ON m.id_usuario = u.id_usuario
                ORDER BY m.id DESC
                LIMIT 5";

        $res = $conn->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }
}
