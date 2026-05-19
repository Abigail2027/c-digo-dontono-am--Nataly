<?php 
session_start(); 

// 1. Cargamos tu archivo de conexión original
include("php/conexion.php"); 

// 2. PUENTE: Si tu conexión usa $conn, la pasamos a $conexion automáticamente
if (isset($conn) && !isset($conexion)) {
    $conexion = $conn;
}

// 3. RESPALDO: Si por alguna razón falló el archivo, nos conectamos directo aquí
if (!isset($conexion) || $conexion === null) {
    $conexion = new mysqli("localhost", "root", "", "dontono_db");
    $conexion->set_charset("utf8mb4");
}

$error_mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $correo = $_POST["correo"]; 
    $password = $_POST["password"] ?? ''; 
    
    // Buscamos al usuario en la base de datos por correo
    $sql = "SELECT * FROM usuarios WHERE correo = ?"; 
    $stmt = $conexion->prepare($sql); 
    $stmt->bind_param("s", $correo); 
    $stmt->execute(); 
    $resultado = $stmt->get_result(); 

    if ($usuario = $resultado->fetch_assoc()) { 
        // Verificamos contraseña (funciona con texto plano o con password_verify)
        if (password_verify($password, $usuario['password']) || $password == $usuario['password']) { 
            
            // Guardamos las variables de sesión para el index.php
            $_SESSION['usuario_id'] = $usuario['usuario_id']; 
            $_SESSION['nombre'] = $usuario['nombre']; 
            
            // Redirección directa a la página principal de la ferretería
            header("Location: index.php"); 
            exit(); 
        } else { 
            $error_mensaje = "Contraseña incorrecta."; 
        } 
    } else { 
        $error_mensaje = "El correo electrónico no está registrado."; 
    } 
} 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Ferretería Don Toño</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; color: #333; background-color: #f8f9fa; line-height: 1.6; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .container { max-width: 1000px; width: 100%; padding: 20px; margin: 0 auto; }
        .row { display: flex; align-items: center; gap: 40px; flex-wrap: wrap; }
        .col-text { flex: 1; min-width: 300px; text-align: center; }
        .col-form { flex: 1; min-width: 300px; }
        .display-4 { font-size: 36px; font-weight: bold; margin-bottom: 20px; color: #111; }
        .w-50 { width: 70%; max-width: 300px; height: auto; margin-top: 15px; }
        .card-form { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border: 1px solid #ddd; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; color: #555; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px; }
        .form-control:focus { border-color: #0d6efd; outline: none; }
        .alert-error { background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 15px; border: 1px solid #f5c6cb; text-align: center; }
        .btn-primary { width: 100%; padding: 12px; background: #0d6efd; color: white; border: none; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; }
        .btn-primary:hover { background: #0b5ed7; }
        .text-muted { color: #666; font-size: 14px; text-align: center; margin-top: 15px; display: block; }
        hr { border: 0; border-top: 1px solid #eee; margin: 20px 0; }
    </style>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
       
    <div class="container"> 
        <div class="row"> 
            <div class="col-text"> 
                <h1 class="display-4">Ingresa a tu cuenta</h1> 
                <img class="w-50" src="img/authentication-1-3 (1).png" alt="Autenticación Don Toño"> 
            </div> 
            
            <div class="col-form"> 
                <form class="card-form" method="post" action="login.php"> 
                    
                    <?php if(!empty($error_mensaje)): ?>
                        <div class="alert-error"><?php echo $error_mensaje; ?></div>
                    <?php endif; ?>

                    <div class="form-group"> 
                        <label>Correo electrónico</label>
                        <input type="email" class="form-control" placeholder="nombre@ejemplo.com" name="correo" required> 
                    </div> 
                    <div class="form-group"> 
                        <label>Contraseña</label>
                        <input type="password" class="form-control" placeholder="Introduce tu contraseña" name="password" required> 
                    </div> 
                   
                    <button class="btn-primary" type="submit">Iniciar sesión</button> 
                    <hr> 
                    <small class="text-muted">Ferretería Don Toño © 2026 - Todos los derechos reservados.</small> 
                </form> 
            </div> 
        </div> 
    </div>

</body>
</html>
