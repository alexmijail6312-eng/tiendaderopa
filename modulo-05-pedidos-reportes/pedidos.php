<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Location: /tienda-emi/modulo-03-administracion/login.php');
    exit;
}
require_once __DIR__ . '/../shared/config/conexion.php';

/* Cargar todos los pedidos agrupados por estado */
$stmt = $pdo->query("
    SELECT p.id, p.nombre_cliente, p.estado, p.metodo_pago, p.total, p.fecha,
           COUNT(dp.id) AS items
    FROM pedidos p
    LEFT JOIN detalle_pedido dp ON dp.pedido_id = p.id
    GROUP BY p.id
    ORDER BY p.fecha DESC
");
$todosPedidos = $stmt->fetchAll();

$columnas = [
    'Recibido'   => [],
    'En Proceso' => [],
    'Listo'      => [],
    'Entregado'  => [],
];
foreach ($todosPedidos as $p) {
    $columnas[$p['estado']][] = $p;
}

$colConfig = [
    'Recibido'   => ['clase' => 'col-recibido',  'icono' => 'bi-inbox',           'color' => '#002D62'],
    'En Proceso' => ['clase' => 'col-proceso',   'icono' => 'bi-arrow-repeat',    'color' => '#d97706'],
    'Listo'      => ['clase' => 'col-listo',     'icono' => 'bi-check-circle',    'color' => '#16a34a'],
    'Entregado'  => ['clase' => 'col-entregado', 'icono' => 'bi-bag-check',       'color' => '#6c757d'],
];
$estadoSiguiente = [
    'Recibido'   => 'En Proceso',
    'En Proceso' => 'Listo',
    'Listo'      => 'Entregado',
    'Entregado'  => null,
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pedidos — EMI</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/tienda-emi/shared/css/theme.css">
  <link rel="stylesheet" href="/tienda-emi/shared/css/base.css">
  <link rel="stylesheet" href="/tienda-emi/modulo-03-administracion/css/admin.css">
  <link rel="stylesheet" href="/tienda-emi/modulo-05-pedidos-reportes/css/pedidos.css">
</head>
<body class="panel-page">

<!-- Barra Admin -->
<nav class="admin-topbar">
  <div class="container d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-2">
      <img src="/tienda-emi/shared/img/logo/escudo-emi-blanco.png"
           onerror="this.src='https://placehold.co/36x36/FFFFFF/002D62?text=EMI'"
           alt="EMI" width="36" height="36" style="object-fit:contain;">
      <span style="font-size:0.7rem; font-weight:700; color:#fff; text-transform:uppercase; letter-spacing:0.1em;">Panel Admin</span>
    </div>
    <ul class="nav">
      <li><a class="nav-link" href="/tienda-emi/modulo-03-administracion/panel.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
      <li><a class="nav-link active" href="pedidos.php"><i class="bi bi-kanban me-1"></i>Pedidos</a></li>
      <li><a class="nav-link" href="/tienda-emi/modulo-04-inventario/inventario.php"><i class="bi bi-box-seam me-1"></i>Inventario</a></li>
      <li><a class="nav-link" href="reportes.php"><i class="bi bi-graph-up me-1"></i>Reportes</a></li>
    </ul>
    <a href="/tienda-emi/modulo-03-administracion/logout.php" style="font-size:0.68rem; color:#FFC72C; text-decoration:none;">
      <i class="bi bi-box-arrow-right me-1"></i>Salir
    </a>
  </div>
</nav>

<div class="container-fluid py-4 px-4">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 style="font-size:1.2rem; font-weight:900; color:#002D62; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0;">
        Gestión de Pedidos
      </h1>
      <small class="text-muted" style="font-size:0.72rem;">
        <?= count($todosPedidos) ?> pedido(s) en total
      </small>
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-emi-outline btn-sm" onclick="location.reload()">
        <i class="bi bi-arrow-clockwise me-1"></i>Actualizar
      </button>
      <a href="reportes.php" class="btn btn-emi-azul btn-sm">
        <i class="bi bi-graph-up me-1"></i>Ver Reportes
      </a>
    </div>
  </div>

  <!-- KANBAN -->
  <div class="kanban-board">
    <?php foreach ($columnas as $estado => $pedidos):
      $cfg  = $colConfig[$estado];
      $next = $estadoSiguiente[$estado];
    ?>
    <div class="kanban-col <?= $cfg['clase'] ?>" data-estado="<?= $estado ?>">
      <div class="kanban-col-header">
        <h6 style="color:<?= $cfg['color'] ?>">
          <i class="bi <?= $cfg['icono'] ?> me-1"></i><?= $estado ?>
        </h6>
        <span class="kanban-count" style="background:<?= $cfg['color'] ?>"><?= count($pedidos) ?></span>
      </div>
      <div class="kanban-cards" id="col-<?= str_replace(' ','-',strtolower($estado)) ?>">
        <?php if (empty($pedidos)): ?>
          <div style="font-size:0.72rem; color:#adb5bd; text-align:center; padding:1rem 0;">
            Sin pedidos
          </div>
        <?php endif; ?>
        <?php foreach ($pedidos as $p):
          $fecha = date('d/m/Y H:i', strtotime($p['fecha']));
          $num   = '#' . str_pad($p['id'], 4, '0', STR_PAD_LEFT);
        ?>
        <div class="pedido-card" draggable="true" data-id="<?= $p['id'] ?>" data-estado="<?= $estado ?>">
          <div class="d-flex justify-content-between align-items-start">
            <span class="pedido-num"><?= $num ?></span>
            <small style="font-size:0.6rem; color:#adb5bd;"><?= $fecha ?></small>
          </div>
          <div class="pedido-cliente"><?= htmlspecialchars($p['nombre_cliente'] ?? 'Anónimo') ?></div>
          <div class="pedido-info">
            <i class="bi bi-bag me-1"></i><?= $p['items'] ?> ítem(s)
            &nbsp;·&nbsp;<i class="bi bi-credit-card me-1"></i><?= $p['metodo_pago'] ?>
          </div>
          <div class="pedido-total">Bs. <?= number_format($p['total'], 2) ?></div>
          <?php if ($next): ?>
          <button class="btn-avanzar" onclick="avanzarEstado(<?= $p['id'] ?>, '<?= $next ?>', this)">
            <i class="bi bi-arrow-right me-1"></i>Mover a <?= $next ?>
          </button>
          <?php else: ?>
          <button class="btn-avanzar" disabled>
            <i class="bi bi-check-all me-1"></i>Finalizado
          </button>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

</div>

<div id="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/tienda-emi/shared/js/carrito-storage.js"></script>
<script src="/tienda-emi/modulo-05-pedidos-reportes/js/pedidos.js"></script>
</body>
</html>
