<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['exito' => false, 'mensaje' => 'No autorizado']);
    exit;
}

require_once __DIR__ . '/../../shared/config/conexion.php';

$data = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$id   = (int)($data['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['exito' => false, 'mensaje' => 'ID inválido']);
    exit;
}

/* Actualización de solo stock (edición inline) */
if (isset($data['solo_stock'])) {
    $nuevoStock = max(0, (int)$data['stock_actual']);
    $pdo->prepare("UPDATE productos SET stock_actual = ? WHERE id = ?")
        ->execute([$nuevoStock, $id]);
    echo json_encode(['exito' => true, 'mensaje' => 'Stock actualizado']);
    exit;
}

/* Actualización completa */
$nombre       = trim($data['nombre']       ?? '');
$categoriaId  = (int)($data['categoria_id'] ?? 0);
$subcategoria = trim($data['subcategoria']  ?? '');
$talla        = trim($data['talla']         ?? '');
$precio       = (float)($data['precio']     ?? 0);
$stock        = (int)($data['stock_actual'] ?? 0);
$stockMin     = (int)($data['stock_minimo'] ?? 5);
$imagen       = trim($data['imagen']        ?? '');
$descripcion  = trim($data['descripcion']   ?? '');
$requiereTexto= !empty($data['requiere_texto']) ? 1 : 0;

if (!$nombre || $categoriaId <= 0 || $precio <= 0) {
    echo json_encode(['exito' => false, 'mensaje' => 'Datos incompletos']);
    exit;
}

$pdo->prepare("
    UPDATE productos SET
        nombre = ?, categoria_id = ?, subcategoria = ?, talla = ?,
        precio = ?, stock_actual = ?, stock_minimo = ?,
        imagen = ?, descripcion = ?, requiere_texto = ?
    WHERE id = ?
")->execute([$nombre, $categoriaId, $subcategoria ?: null, $talla ?: null,
             $precio, $stock, $stockMin, $imagen ?: null, $descripcion ?: null,
             $requiereTexto, $id]);

echo json_encode(['exito' => true, 'mensaje' => 'Producto actualizado correctamente']);
