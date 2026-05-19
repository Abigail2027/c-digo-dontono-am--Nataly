<?php
 
session_start();
 
require_once "../php/conexion.php";
 
// Verificar acceso de administrador
if (
    !isset($_SESSION['usuario_id']) ||
    ($_SESSION['rol'] ?? '') !== 'admin'
) {
    header("Location: ../index.php");
    exit;
}
 
// Validar ID recibido
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
 
if (!$id) {
    die("ID de producto inválido.");
}
 
// Consultar producto
$sql = "SELECT * FROM productos WHERE id = ?";
 
$stmt = $conn->prepare($sql);
 
if (!$stmt) {
    die("Error al preparar la consulta.");
}
 
$stmt->bind_param("i", $id);
$stmt->execute();
 
$resultado = $stmt->get_result();
$producto = $resultado->fetch_assoc();
 
// Verificar si el producto existe
if (!$producto) {
    die("Producto no encontrado.");
}
?>
 
 
 
<!DOCTYPE html>
<html lang="es">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
 
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>
 
<body>
 
    <!-- NAVBAR -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <span class="navbar-brand">
                Editar Producto
            </span>
 
            <a href="ver-productos.php" class="btn btn-secondary">
                Volver
            </a>
        </div>
    </nav>
 
    <!-- CONTENIDO -->
    <div class="container mt-5">
        <div class="card shadow p-4">
 
            <h2 class="mb-4">Editar Producto</h2>
 
            <form
                method="POST"
                action="../php/editar-producto.php"
                enctype="multipart/form-data"
            >
 
                <!-- ID OCULTO -->
                <input
                    type="hidden"
                    name="id"
                    value="<?php echo htmlspecialchars($producto['id']); ?>"
                >
 
                <!-- NOMBRE -->
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
 
                    <input
                        type="text"
                        name="nombre"
                        class="form-control"
                        value="<?php echo htmlspecialchars($producto['nombre']); ?>"
                        required
                    >
                </div>
 
                <!-- DESCRIPCIÓN -->
                <div class="mb-3">
                    <label class="form-label">Descripción</label>
 
                    <textarea
                        name="descripcion"
                        class="form-control"
                        rows="3"
                        required
                    ><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
                </div>
 
                <!-- PRECIO -->
                <div class="mb-3">
                    <label class="form-label">Precio</label>
 
                    <input
                        type="number"
                        step="0.01"
                        name="precio"
                        class="form-control"
                        value="<?php echo htmlspecialchars($producto['precio']); ?>"
                        required
                    >
                </div>
 
                <!-- CATEGORÍA -->
                <div class="mb-3">
                    <label class="form-label">Categoría</label>
 
                    <input
                        type="text"
                        name="categoria"
                        class="form-control"
                        value="<?php echo htmlspecialchars($producto['categoria']); ?>"
                        required
                    >
                </div>
 
                <!-- STOCK -->
                <div class="mb-3">
                    <label class="form-label">Stock</label>
 
                    <input
                        type="number"
                        name="stock"
                        class="form-control"
                        value="<?php echo htmlspecialchars($producto['stock']); ?>"
                        required
                    >
                </div>
 
                <!-- IMAGEN ACTUAL -->
                <div class="mb-3">
                    <label class="form-label">
                        Imagen actual
                    </label>
 
                    <div>
                        <img
                            src="../img/productos/<?php echo htmlspecialchars($producto['imagen']); ?>"
                            alt="Imagen del producto"
                            class="img-fluid rounded"
                            style="max-width: 200px;"
                        >
                    </div>
                </div>
 
                <!-- NUEVA IMAGEN -->
                <div class="mb-3">
                    <label class="form-label">
                        Nueva imagen
                    </label>
 
                    <input
                        type="file"
                        name="imagen"
                        class="form-control"
                        accept="image/*"
                    >
                </div>
 
                <!-- BOTÓN -->
                <button type="submit" class="btn btn-primary">
                    Guardar cambios
                </button>
 
            </form>
        </div>
    </div>
 
</body>
 
</html>