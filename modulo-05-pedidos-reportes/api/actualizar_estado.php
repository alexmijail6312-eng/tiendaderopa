<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['exito' => false, 'mensaje' => 'No autorizado']);
    exit;
}

require_once __DIR__ . '/../../shared/config/conexion.php';

$data   = json_decode(file_get_contents('php://input'), true);
$id     = (int)($data['id']     ?? 0);
$estado = trim($data['estado']  ?? '');

$estadosValidos = ['Recibido', 'En Proceso', 'Listo', 'Entregado'];
if ($id <= 0 || !in_array($estado, $estadosValidos)) {
    echo json_encode(['exito' => false, 'mensaje' => 'Datos inválidos']);
    exit;
}

$pdo->prepare("UPDATE pedidos SET estado = ? WHERE id = ?")
    ->execute([$estado, $id]);

echo json_encode(['exito' => true, 'mensaje' => "Pedido #$id movido a $estado"]);
