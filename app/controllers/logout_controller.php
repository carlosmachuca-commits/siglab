<?php
session_start();
// Destruir todas las variables de sesión
$_SESSION = array();
session_destroy();

// Redirigir a la pantalla de login con mensaje
header("Location: ../../public/index.php?msg=logout");
exit();
?>