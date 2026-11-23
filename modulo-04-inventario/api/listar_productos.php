<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../shared/config/conexion.php';

$busqueda    = trim($_GET['busqueda']    ?? '');
$categoriaId = (int)($_GET['categoria']  ?? 0);
$filtroStock = trim($_GET['stock']       ?? '');
$destacados  = !empty($_GET['destacados']);
$limit       = (int)($_GET['limit']      ?? 0);

$where  = ['1=1'];
$params = [];

if ($busqueda) {
    $where[]  = "(p.nombre LIKE ? OR p.subcategoria LIKE ?)";
    $params[] = "%$busqueda%";
    $params[] = "%$busqueda%";
}
if ($categoriaId > 0) {
    $where[]  = "p.categoria_id = ?";
    $params[] = $categoriaId;
}
if ($filtroStock === 'alto') {
    $where[] = "p.stock_actual > p.stock_minimo";
} elseif ($filtroStock === 'poco') {
    $where[] = "p.stock_actual > 0 AND p.stock_actual <= p.stock_minimo";
} elseif ($filtroStock === 'agotado') {
    $where[] = "p.stock_actual = 0";
}

if ($destacados) {
    $where[] = "p.stock_actual > 0";
}

$whereStr = implode(' AND ', $where);
$limitStr = $limit > 0 ? "LIMIT $limit" : "";

$sql = "
    SELECT p.*, c.nombre AS categoria
    FROM productos p
    JOIN categorias c ON p.categoria_id = c.id
    WHERE $whereStr
    ORDER BY p.categoria_id, p.nombre
    $limitStr
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$productos = $stmt->fetchAll();

/* Calcular estado de stock */
foreach ($productos as &$p) {
    if ($p['stock_actual'] == 0) {
        $p['estado_stock'] = 'agotado';
    } elseif ($p['stock_actual'] <= $p['stock_minimo']) {
        $p['estado_stock'] = 'poco';
    } else {
        $p['estado_stock'] = 'alto';
    }
}

echo json_encode(['productos' => $productos, 'total' => count($productos)]);
