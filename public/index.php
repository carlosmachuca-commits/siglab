<?php
session_start();
if (isset($_SESSION['id_usuario'])) {
    header("Location: ../app/controllers/panel_controller.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGLAB - UTEC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            /* RUTA CORREGIDA: Sale de public y entra a assets */
            /* Le bajamos la opacidad al 40% - 60% para que la foto roja se vea nítida */
            background: linear-gradient(rgba(94, 46, 58, 0.40), rgba(94, 46, 58, 0.60)), url('../assets/img/fondologin.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh; 
        }
        .login-card { 
            width: 100%; 
            max-width: 420px; 
            border: none; 
            border-radius: 24px; 
            box-shadow: 0 20px 50px rgba(0,0,0,0.3); 
            padding: 1rem;
        }
        .form-control {
            border-radius: 12px;
            padding: 0.7rem 1rem;
            background-color: #f8fafc;
            border: 1.5px solid #e2e8f0;
        }
        .form-control:focus {
            border-color: #5e2e3a;
            box-shadow: 0 0 0 4px rgba(94, 46, 58, 0.1);
        }
        .btn-custom {
            background-color: #5e2e3a;
            color: white;
            border-radius: 12px;
            font-weight: 700;
            padding: 0.8rem;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            background-color: #4a242e;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(94, 46, 58, 0.4);
        }
    </style>
</head>
<body>

<div class="card login-card">
    <div class="card-body p-4">
        
        <div class="text-center mb-4">
            <img src="../assets/img/logo.png" alt="Logo UTEC" style="max-height: 85px; margin-bottom: 15px;">
            <h3 style="color: #5e2e3a; font-weight: 800; letter-spacing: -0.5px;">SIGLAB</h3>
            <p class="text-muted small fw-bold text-uppercase">Sistema de Gestión de Laboratorios</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger small text-center fw-bold border-0" style="border-radius: 12px; background-color: #fee2e2; color: #b91c1c;">
                <i class="bi bi-exclamation-circle me-1"></i> Credenciales incorrectas.
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'logout'): ?>
            <div class="alert alert-info small text-center fw-bold border-0" style="border-radius: 12px;">
                <i class="bi bi-info-circle me-1"></i> Sesión finalizada correctamente.
            </div>
        <?php endif; ?>

        <form action="../app/controllers/auth_controller.php" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Correo Institucional</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-0" style="border-radius: 12px 0 0 12px;"><i class="bi bi-person-circle text-muted"></i></span>
                    <input type="email" class="form-control border-start-0" name="correo" required placeholder="ejemplo@utec.edu.sv">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-0" style="border-radius: 12px 0 0 12px;"><i class="bi bi-key text-muted"></i></span>
                    <input type="password" class="form-control border-start-0" name="contrasena" required placeholder="••••••••">
                </div>
            </div>
            <button type="submit" class="btn btn-custom w-100 mt-2">
                Ingresar al Sistema <i class="bi bi-box-arrow-in-right ms-1"></i>
            </button>
        </form>
        
    </div>
</div>

</body>
</html>