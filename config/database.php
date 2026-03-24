<?php
/**
 * Capa de Configuración: Conexión a Base de Datos (SIGLAB)
 * Descripción: Establece el enlace con el motor MySQL utilizando MySQLi.
 */

// Definición de constantes del entorno local (XAMPP)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Credencial vacía por defecto en entornos XAMPP
define('DB_NAME', 'siglab_db');

// Habilitar el reporte estricto de excepciones de MySQLi
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Instanciación del objeto de conexión
    $conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Configuración del conjunto de caracteres para soporte de tildes y caracteres especiales (UTF-8)
    $conexion->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {
    // Registro interno del error (Log) y finalización segura del proceso
    error_log("Falla crítica en la conexión a la base de datos: " . $e->getMessage());
    die("Error 500: No se pudo establecer comunicación con el servidor de datos. Contacte al administrador.");
}
?>