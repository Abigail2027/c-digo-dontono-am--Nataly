<?php 
    session_start(); 
    include("php/conexion.php"); 

    // PUENTE: Si tu conexión usa $conn, la pasamos a $conexion automáticamente
    if (isset($conn) && !isset($conexion)) {
        $conexion = $conn;
    }
    if (!isset($conexion) || $conexion === null) {
        $conexion = new mysqli("localhost", "root", "", "dontono_db");
        $conexion->set_charset("utf8mb4");
    }

    // Consulta productos 
    $sql = "SELECT * FROM productos"; 
    $resultado = $conexion->query($sql); 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuestros Productos - Ferretería Don Toño</title>
    
    <!-- Estilos estables integrados para garantizar el diseño sin depender de archivos rotos -->
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; color: #333; background-color: #f8f9fa; line-height: 1.6; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        
        /* Barra de Navegación */
        .navbar { background: #f8f9fa; padding: 15px 0; border-bottom: 1px solid #ddd; }
        .navbar .container { display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { font-size: 24px; font-weight: bold; text-decoration: none; color: #111; }
        .navbar-nav { display: flex; list-style: none; gap: 20px; }
        
        .nav-link { 
            text-decoration: none; 
            color: #555; 
            font-weight: 500; 
            padding: 8px 0;
            transition: color 0.3s ease;
        }
        .nav-link:hover { 
            color: #0d6efd !important; 
        }
        .nav-link-active {
            color: #0d6efd;
            font-weight: bold;
        }

        .auth-buttons { display: flex; gap: 10px; align-items: center; }
        
        /* Botones */
        .btn { padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: 500; display: inline-block; cursor: pointer; border: 1px solid transparent; transition: all 0.3s ease; }
        .btn-primary { background: #0d6efd; color: white; width: 100%; text-align: center; }
        .btn-primary:hover { background: #0b5ed7; }
        .btn-outline-primary { border-color: #0d6efd; color: #0d6efd; }
        .btn-outline-primary:hover { background: #0d6efd; color: white; }
        .btn-danger { background: #dc3545; color: white; }

        /* Cuadrícula de Productos */
        .mt-5 { margin-top: 3rem !important; }
        .mb-4 { margin-bottom: 1.5rem !important; }
        .row-grid { display: flex; flex-wrap: wrap; gap: 25px; margin-top: 20px; }
        .col-card { flex: 1; min-width: 300px; max-width: 380px; }
        
        /* Tarjetas */
        .card { background: white; border: 1px solid #e0e0e0; border-radius: 8px; display: flex; flex-direction: column; height: 100%; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden; transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); }
        .card-img-top { height: 220px; object-fit: contain; padding: 20px; background-color: #fff; width: 100%; display: block; border-bottom: 1px solid #f0f0f0; }
        .card-body { padding: 20px; display: flex; flex-direction: column; flex-grow: 1; }
        .card-title { font-size: 20px; font-weight: bold; margin-bottom: 10px; color: #111; }
        .card-text { color: #666; font-size: 15px; margin-bottom: 15px; flex-grow: 1; }
        .fw-bold { font-weight: bold !important; }
        .text-primary { color: #0d6efd !important; }
        .fs-5 { font-size: 20px; }
    </style>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

    <!-- Barra de Navegación Integrada -->
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">Don Toño</a>
            <ul class="navbar-nav">
                <li><a class="nav-link" href="sucursales.php">Sucursales</a></li>
                <li><a class="nav-link" href="#">Precios</a></li>
                <li><a class="nav-link nav-link-active" href="#">Productos</a></li>
            </ul>
            <div class="auth-buttons">
            <?php if (isset($_SESSION['usuario_id'])): ?> 
                <a class="btn btn-outline-secondary" href="profile.php">👤 <?php echo htmlspecialchars($_SESSION['nombre']); ?></a>
                <a class="btn btn-danger" href="php/logout.php">Cerrar Sesión</a>
            <?php else: ?> 
                <a class="btn btn-outline-primary" href="login.php">Login</a> 
                <a class="btn btn-primary" href="registro.html">Registrarse</a> 
            <?php endif; ?> 
            </div>
        </div>
    </nav>

    <!-- Contenido del Catálogo -->
    <div class="container mt-5"> 
     
        <h2 class="mb-4">Nuestros Productos</h2> 
     
        <div class="row-grid"> 
     
        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while($producto = $resultado->fetch_assoc()): ?> 
                
                <?php 
                    // Mapeo automático a tus nombres de archivo en inglés
                    $nombre_producto = strtolower($producto['nombre']);
                    $imagen_real = $producto['imagen']; 

                    if (strpos($nombre_producto, 'martillo') !== false) {
                        $imagen_real = 'hammer (1).png';
                    } elseif (strpos($nombre_producto, 'tornillo') !== false) {
                        $imagen_real = 'crew.png';
                    } elseif (strpos($nombre_producto, 'llave') !== false) {
                        $imagen_real = 'wrench (2).png';
                    } elseif (strpos($nombre_producto, 'woodburning') !== false || strpos($nombre_producto, 'grabado') !== false) {
                        // Agregamos tu archivo real para el grabador de madera
                        $imagen_real = 'woodburning pen (2).png';
                    }
                ?>
     
                <div class="col-card"> 
                    <div class="card"> 
     
                        <img src="img/productos/<?php echo $imagen_real; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($producto['nombre']); ?>"> 
     
                        <div class="card-body"> 
                            <h5 class="card-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5> 
                             
                            <p class="card-text"> 
                                <?php echo htmlspecialchars($producto['descripcion']); ?> 
                            </p> 
     
                            <p class="fw-bold text-primary fs-5"> 
                                $<?php echo number_format($producto['precio'], 2); ?> 
                            </p> 
         
                            <a href="#" class="btn btn-primary">Ver más</a> 
                        </div> 
     
                    </div> 
                </div> 
         
            <?php endwhile; ?> 
        <?php else: ?>
            <div style="width: 100%; text-align: center; padding: 50px 0; color: #666; font-size: 18px;">
                No se encontraron productos registrados en la tienda.
            </div>
        <?php endif; ?>
     
        </div> 
     
    </div> 

</body>
</html>
