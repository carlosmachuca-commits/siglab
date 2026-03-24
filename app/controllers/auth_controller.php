<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo']);
    $contrasena_ingresada = $_POST['contrasena'];

    // Buscar al usuario por correo
    $sql = "SELECT id_usuario, nombre, contrasena, rol FROM usuarios WHERE correo = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();
        
        // Verificar la contraseña encriptada (BCRYPT)
        if (password_verify($contrasena_ingresada, $usuario['contrasena'])) {
            // Generar variables de sesión seguras
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['rol'] = $usuario['rol'];
            
            // Redirigir al panel principal
            header("Location: panel_controller.php");
            exit();
        }
    }
    
    // Si falla el correo o la contraseña, regresa al index con error
    header("Location: ../../public/index.php?error=1");
    exit();
}
?>