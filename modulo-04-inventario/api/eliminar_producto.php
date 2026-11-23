<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['exito' => false, 'mensaje' => 'No autorizado']);
    exit;
}

require_once __DIR__ . '/../../shared/config/conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$id   = (int)($data['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['exito' => false, 'mensaje' => 'ID inválido']);
    exit;
}

/* Verificar que no tenga pedidos asociados */
$enUso = $pdo->prepare("SELECT COUNT(*) FROM detalle_pedido WHERE producto_id = ?");
$enUso->execute([$id]);
if ($enUso->fetchColumn() > 0) {
    echo json_encode(['exito' => false, 'mensaje' => 'No se puede eliminar: el producto tiene pedidos asociados. Puedes poner el stock en 0 en su lugar.']);
    exit;
}

$pdo->prepare("DELETE FROM productos WHERE id = ?")->execute([$id]);
echo json_encode(['exito' => true, 'mensaje' => 'Producto eliminado correctamente']);
