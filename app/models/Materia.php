<?php
/**
 * Modelo: Materia
 * Descripción: Gestiona las transacciones CRUD sobre la tabla materias.
 */
class Materia {
    
    public static function obtenerTodas($conexion) {
        $sql = "SELECT id_materia, codigo_materia, nombre_materia FROM materias ORDER BY nombre_materia ASC";
        $stmt = $conexion->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $materias = [];
        while ($fila = $resultado->fetch_assoc()) {
            $materias[] = $fila;
        }
        $stmt->close();
        return $materias;
    }

    public static function obtenerPorId($conexion, $id_materia) {
        $sql = "SELECT id_materia, codigo_materia, nombre_materia FROM materias WHERE id_materia = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id_materia);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $materia = $resultado->fetch_assoc();
        $stmt->close();
        return $materia;
    }

    public static function crearMateria($conexion, $codigo_materia, $nombre_materia) {
        $sql = "INSERT INTO materias (codigo_materia, nombre_materia) VALUES (?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ss", $codigo_materia, $nombre_materia);
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }

    public static function actualizarMateria($conexion, $id_materia, $codigo_materia, $nombre_materia) {
        $sql = "UPDATE materias SET codigo_materia = ?, nombre_materia = ? WHERE id_materia = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssi", $codigo_materia, $nombre_materia, $id_materia);
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }

    public static function eliminarMateria($conexion, $id_materia) {
        try {
            $sql = "DELETE FROM materias WHERE id_materia = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("i", $id_materia);
            $exito = $stmt->execute();
            $stmt->close();
            return $exito ? 'exito' : 'error';
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1451) {
                return 'integridad';
            }
            return 'error';
        }
    }
}
?>