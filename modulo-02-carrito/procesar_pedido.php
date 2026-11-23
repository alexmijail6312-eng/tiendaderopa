<?php
/* procesar_pedido.php — recibe JSON del carrito y guarda en MySQL */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../shared/config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['exito' => false, 'mensaje' => 'Método no permitido']);
    exit;
}

$body = json_decode(file_get_contents('php://input'), true);
if (!$body || empty($body['carrito'])) {
    echo json_encode(['exito' => false, 'mensaje' => 'Carrito vacío o datos inválidos']);
    exit;
}

$carrito       = $body['carrito'];
$metodoPago    = $body['metodo_pago'] ?? 'Caja';
$nombreCliente = trim($body['nombre_cliente'] ?? '');

$metodosValidos = ['Caja', 'Transferencia', 'Efectivo'];
if (!in_array($metodoPago, $metodosValidos)) {
    echo json_encode(['exito' => false, 'mensaje' => 'Método de pago inválido']);
    exit;
}

/* Calcular total verificando precios reales en la BD */
$total = 0.0;
$itemsVerificados = [];

foreach ($carrito as $item) {
    $id       = (int)($item['id'] ?? 0);
    $cantidad = max(1, (int)($item['cantidad'] ?? 1));

    if ($id <= 0) continue;

    $stmt = $pdo->prepare("SELECT id, precio, stock_actual, nombre, requiere_texto FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $producto = $stmt->fetch();

    if (!$producto) continue;
    if ($producto['stock_actual'] < $cantidad && $producto['stock_actual'] > 0) {
        $cantidad = $producto['stock_actual']; /* Ajustar al stock disponible */
    }

    $talla = isset($item['talla']) ? substr(trim($item['talla']), 0, 10) : null;
    $texto = null;
    if ($producto['requiere_texto']) {
        $texto = strtoupper(substr(trim($item['texto_personalizado'] ?? ''), 0, 50));
    }

    $subtotal = (float)$producto['precio'] * $cantidad;
    $total   += $subtotal;

    $itemsVerificados[] = [
        'producto_id'         => $producto['id'],
        'cantidad'            => $cantidad,
        'precio_unitario'     => (float)$producto['precio'],
        'talla'               => $talla,
        'texto_personalizado' => $texto,
    ];
}

if (empty($itemsVerificados)) {
    echo json_encode(['exito' => false, 'mensaje' => 'No hay productos válidos en el carrito']);
    exit;
}

/* Insertar pedido en transacción */
try {
    $pdo->beginTransaction();

    $stmtPedido = $pdo->prepare("
        INSERT INTO pedidos (nombre_cliente, estado, metodo_pago, total)
        VALUES (?, 'Recibido', ?, ?)
    ");
    $stmtPedido->execute([$nombreCliente ?: null, $metodoPago, $total]);
    $pedidoId = (int)$pdo->lastInsertId();

    $stmtDetalle = $pdo->prepare("
        INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio_unitario, talla, texto_personalizado)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    foreach ($itemsVerificados as $item) {
        $stmtDetalle->execute([
            $pedidoId,
            $item['producto_id'],
            $item['cantidad'],
            $item['precio_unitario'],
            $item['talla'],
            $item['texto_personalizado'],
        ]);

        /* Descontar stock */
        $pdo->prepare("UPDATE productos SET stock_actual = stock_actual - ? WHERE id = ? AND stock_actual >= ?")
            ->execute([$item['cantidad'], $item['producto_id'], $item['cantidad']]);
    }

    $pdo->commit();
    echo json_encode(['exito' => true, 'pedido_id' => $pedidoId, 'total' => $total]);

} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode(['exito' => false, 'mensaje' => 'Error al guardar el pedido: ' . $e->getMessage()]);
}
