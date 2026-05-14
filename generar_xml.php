<?php
require_once 'config.php';

try {
    // 1. Consultar los datos
    $stmt = $pdo->query("SELECT * FROM ventas");
    $ventas = $stmt->fetchAll();

    // 2. Crear el documento XML
    $xml = new DOMDocument('1.0', 'UTF-8');
    $xml->formatOutput = true;

    // Nodo raíz
    $root = $xml->createElement('reporte_ventas');
    $xml->appendChild($root);

    // Metadata
    $fechaGen = $xml->createElement('fecha_generacion', date('Y-m-d H:i:s'));
    $root->appendChild($fechaGen);

    $totalGeneral = 0;

    // Iterar sobre las ventas
    foreach ($ventas as $v) {
        $ventaNode = $xml->createElement('venta');
        $ventaNode->setAttribute('id', $v['id']);

        $producto = $xml->createElement('producto', htmlspecialchars($v['producto']));
        $cantidad = $xml->createElement('cantidad', $v['cantidad']);
        $precio = $xml->createElement('precio_unitario', $v['precio_unitario']);
        
        $subtotal = $v['cantidad'] * $v['precio_unitario'];
        $totalNode = $xml->createElement('total', number_format($subtotal, 2, '.', ''));
        $fecha = $xml->createElement('fecha', $v['fecha']);

        $ventaNode->appendChild($producto);
        $ventaNode->appendChild($cantidad);
        $ventaNode->appendChild($precio);
        $ventaNode->appendChild($totalNode);
        $ventaNode->appendChild($fecha);

        $root->appendChild($ventaNode);
        
        $totalGeneral += $subtotal;
    }

    // Resumen final
    $resumen = $xml->createElement('resumen');
    $totalVentas = $xml->createElement('gran_total', number_format($totalGeneral, 2, '.', ''));
    $resumen->appendChild($totalVentas);
    $root->appendChild($resumen);

    // 3. Guardar el archivo físicamente
    $fileName = 'reporte_ventas_' . date('Ymd_His') . '.xml';
    $xml->save($fileName);

    // 4. Preparar respuesta para el frontend
    if (isset($_GET['download'])) {
        header('Content-Type: application/xml');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        echo $xml->saveXML();
        exit;
    }

    // Redirigir de vuelta con éxito
    header("Location: index.php?success=1&file=$fileName");

} catch (Exception $e) {
    header("Location: index.php?error=" . urlencode($e->getMessage()));
}
?>
