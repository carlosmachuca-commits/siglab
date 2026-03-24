<?php
/**
 * Modelo: Docente
 * Descripción: Gestiona las transacciones CRUD sobre la tabla docentes.
 */
class Docente {
    
    // 1. Obtener todos los docentes (Para la tabla)
    public static function obtenerTodos($conexion) {
        $sql = "SELECT id_docente, nombre_docente FROM docentes ORDER BY nombre_docente ASC";
        $stmt = $conexion->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $docentes = [];
        while ($fila = $resultado->fetch_assoc()) {
            $docentes[] = $fila;
        }
        $stmt->close();
        return $docentes;
    }

    // 2. Obtener un solo docente por su ID (Para rellenar el formulario de editar)
    public static function obtenerPorId($conexion, $id_docente) {
        $sql = "SELECT id_docente, nombre_docente FROM docentes WHERE id_docente = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id_docente);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $docente = $resultado->fetch_assoc();
        $stmt->close();
        return $docente;
    }

    // 3. Crear nuevo docente
    public static function crearDocente($conexion, $nombre_docente) {
        $sql = "INSERT INTO docentes (nombre_docente) VALUES (?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("s", $nombre_docente);
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }

    // 4. Actualizar docente existente
    public static function actualizarDocente($conexion, $id_docente, $nombre_docente) {
        $sql = "UPDATE docentes SET nombre_docente = ? WHERE id_docente = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("si", $nombre_docente, $id_docente);
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }

    // 5. Eliminar docente con validación de integridad
    public static function eliminarDocente($conexion, $id_docente) {
        try {
            $sql = "DELETE FROM docentes WHERE id_docente = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("i", $id_docente);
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