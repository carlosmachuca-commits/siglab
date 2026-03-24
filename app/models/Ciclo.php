<?php
/**
 * Modelo: Ciclo
 * Descripción: Gestiona los ciclos académicos (semestres).
 */
class Ciclo {
    public static function obtenerActivos($conexion) {
        $sql = "SELECT id_ciclo, nombre_ciclo, fecha_inicio, fecha_fin 
                FROM ciclos WHERE estado = 'activo' ORDER BY fecha_inicio DESC";
        $stmt = $conexion->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $ciclos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $ciclos[] = $fila;
        }
        $stmt->close();
        return $ciclos;
    }
}
?>