<?php
require_once 'config.php';

// Obtener datos para la vista previa
$ventas = [];
$error_db = false;
try {
    $stmt = $pdo->query("SELECT * FROM ventas");
    $ventas = $stmt->fetchAll();
} catch (Exception $e) {
    $error_db = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Ventas XML - Práctica</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">
    <header>
        <h1>Reporte de Información</h1>
        <p class="subtitle">Generación de documentos XML desde Base de Datos</p>
    </header>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            ¡Éxito! El reporte XML ha sido generado correctamente.
            <br>
            <a href="<?php echo htmlspecialchars($_GET['file']); ?>" download style="color: inherit; font-weight: bold;">Descargar XML generado</a>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">
            Error: <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <div class="actions">
        <a href="generar_xml.php" class="btn btn-primary">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Generar Nuevo XML
        </a>
        <a href="generar_xml.php?download=1" class="btn btn-primary" style="background: #3b82f6;">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
            </svg>
            Generar y Descargar
        </a>
    </div>

    <div class="table-container">
        <?php if ($error_db): ?>
            <div class="empty-state">
                <p>No se pudo conectar a la base de datos. Asegúrate de ejecutar el archivo <code>database.sql</code> en phpMyAdmin.</p>
            </div>
        <?php elseif (empty($ventas)): ?>
            <div class="empty-state">
                <p>No hay datos disponibles en la tabla de ventas.</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unit.</th>
                        <th>Total</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ventas as $v): ?>
                        <tr>
                            <td>#<?php echo $v['id']; ?></td>
                            <td style="font-weight: 600;"><?php echo htmlspecialchars($v['producto']); ?></td>
                            <td><?php echo $v['cantidad']; ?></td>
                            <td>$<?php echo number_format($v['precio_unitario'], 2); ?></td>
                            <td>$<?php echo number_format($v['cantidad'] * $v['precio_unitario'], 2); ?></td>
                            <td style="color: var(--text-muted);"><?php echo $v['fecha']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
