<?php session_start(); ?> 
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ferreteria Don Toño</title>
    
    <!-- Estilos estables integrados -->
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; color: #333; line-height: 1.6; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        
        /* Barra de Navegación */
        .navbar { background: #f8f9fa; padding: 15px 0; border-bottom: 1px solid #ddd; }
        .navbar .container { display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { font-size: 24px; font-weight: bold; text-decoration: none; color: #111; }
        .navbar-nav { display: flex; list-style: none; gap: 20px; }
        
        /* Enlaces del Menú y Animación de Color Azul al pasar el cursor (Hover) */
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

        .auth-buttons { display: flex; gap: 10px; align-items: center; }
        
        /* Botones Generales y sus Efectos Hover */
        .btn { padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: 500; display: inline-block; cursor: pointer; border: 1px solid transparent; transition: all 0.3s ease; }
        
        .btn-primary { background: #0d6efd; color: white; }
        .btn-primary:hover { background: #0b5ed7; }
        
        .btn-outline-primary { border-color: #0d6efd; color: #0d6efd; }
        .btn-outline-primary:hover { background: #0d6efd; color: white; }
        
        .btn-outline-secondary { border-color: #6c757d; color: #6c757d; }
        .btn-outline-secondary:hover { background: #6c757d; color: white; }
        
        .btn-danger { background: #dc3545; color: white; }
        .btn-danger:hover { background: #bb2d3b; }

        /* CARRUSEL ANIMADO AUTOMÁTICO */
        .carousel-wrapper { width: 100%; overflow: hidden; position: relative; background: #000; height: 400px; }
        .carousel-slider { display: flex; width: 300%; height: 100%; animation: slideAnimation 12s infinite ease-in-out; }
        .carousel-slide { width: 33.333%; height: 100%; position: relative; }
        .carousel-slide img { width: 100%; height: 100%; object-fit: cover; }
        
        @keyframes slideAnimation {
            0%, 28% { transform: translateX(0%); }
            33%, 61% { transform: translateX(-33.333%); }
            66%, 95% { transform: translateX(-66.666%); }
            100% { transform: translateX(0%); }
        }

        /* SECCIÓN TEXTO AL LADO DE LA IMAGEN */
        .hero-section { padding: 60px 0; }
        .hero-row { display: flex; align-items: center; gap: 40px; flex-wrap: wrap; }
        .hero-col-text { flex: 1; min-width: 300px; }
        .hero-col-img { flex: 1; min-width: 300px; }
        .hero-col-img img { width: 100%; height: auto; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        
        .display-5 { font-size: 42px; font-weight: bold; margin-bottom: 20px; line-height: 1.2; }
        .lead { font-size: 18px; color: #666; margin-bottom: 25px; }
        .hero-buttons { display: flex; gap: 15px; }
    </style>
    
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

    <!-- Barra de Navegación -->
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="#">Don Toño</a>
            <ul class="navbar-nav">
                <li><a class="nav-link" href="sucursales.php">Sucursales</a></li>
                <li><a class="nav-link" href="#">Precios</a></li>
                <!-- Enlace actualizado para que busque el archivo correcto de tu catálogo -->
                <li><a class="nav-link" href="productos.php">Productos</a></li>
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

    <!-- 1. Carrusel de imágenes arriba -->
    <div class="carousel-wrapper">
        <div class="carousel-slider">
            <div class="carousel-slide">
                <img src="img/OIP (2) (1) (1).jpg" alt="Ferretería Banner 1">
            </div>
            <div class="carousel-slide">
                <img src="img/dontono (1).jpg" alt="Ferretería Banner 2">
            </div>
            <div class="carousel-slide">
                <img src="img/OIP (2) - Copy (1).webp" alt="Ferretería Banner 3">
            </div>
        </div>
    </div>

    <!-- 2. Sección de Bienvenida -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-row">
                <div class="hero-col-text">
                    <h1 class="display-5">Bienvenidos a Ferretería Don Toño</h1>
                    <p class="lead">Encuentra las mejores herramientas, materiales de construcción y todo lo que necesitas para tus proyectos de hogar y negocio. Calidad garantizada y excelente atención al cliente.</p>
                    <div class="hero-buttons">
                        <!-- También actualizamos el enlace en este botón central -->
                        <a href="productos.php" class="btn btn-primary" style="padding: 12px 24px;">Ver Productos</a>
                        <button type="button" class="btn btn-outline-secondary" style="padding: 12px 24px;">Contacto</button>
                    </div>
                </div>
                <div class="hero-col-img">
                    <img src="img/dontono (1).jpg" alt="Fachada Ferretería Don Toño">
                </div>
            </div>
        </div>
    </section>

</body>
</html>
