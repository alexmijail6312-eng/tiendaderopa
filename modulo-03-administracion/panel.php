<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../shared/config/conexion.php';

/* ── KPIs ── */
$ventasHoy = $pdo->query("
    SELECT COALESCE(SUM(total), 0) AS total
    FROM pedidos
    WHERE DATE(fecha) = CURDATE()
")->fetchColumn();

$pedidosPendientes = $pdo->query("
    SELECT COUNT(*) FROM pedidos WHERE estado IN ('Recibido','En Proceso')
")->fetchColumn();

$clientesHoy = $pdo->query("
    SELECT COUNT(*) FROM pedidos WHERE DATE(fecha) = CURDATE()
")->fetchColumn();

$alertasStock = $pdo->query("
    SELECT COUNT(*) FROM productos WHERE stock_actual <= stock_minimo
")->fetchColumn();

/* ── Pedidos recientes ── */
$pedidosRecientes = $pdo->query("
    SELECT p.id, p.nombre_cliente, p.estado, p.metodo_pago, p.total, p.fecha,
           COUNT(dp.id) AS items
    FROM pedidos p
    LEFT JOIN detalle_pedido dp ON dp.pedido_id = p.id
    GROUP BY p.id
    ORDER BY p.fecha DESC
    LIMIT 10
")->fetchAll();

/* ── Alertas de stock ── */
$productosAlerta = $pdo->query("
    SELECT id, nombre, stock_actual, stock_minimo
    FROM productos
    WHERE stock_actual <= stock_minimo
    ORDER BY stock_actual ASC
    LIMIT 8
")->fetchAll();

$badgeEstado = [
    'Recibido'   => 'badge' ,
    'En Proceso' => 'badge bg-warning text-dark',
    'Listo'      => 'badge bg-success',
    'Entregado'  => 'badge bg-secondary',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Administrativo — EMI</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/tienda-emi/shared/css/theme.css">
  <link rel="stylesheet" href="/tienda-emi/shared/css/base.css">
  <link rel="stylesheet" href="/tienda-emi/modulo-03-administracion/css/admin.css">
</head>
<body class="panel-page">

<!-- ── TOPBAR ADMIN ── -->
<nav class="admin-topbar">
  <div class="container d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-2">
      <img src="/tienda-emi/shared/img/logo/escudo-emi-blanco.png"
           onerror="this.src='https://placehold.co/36x36/FFFFFF/002D62?text=EMI'"
           alt="EMI" width="36" height="36" style="object-fit:contain;">
      <span style="font-size:0.7rem; font-weight:700; color:#fff; text-transform:uppercase; letter-spacing:0.1em;">
        Panel Admin
      </span>
    </div>

    <ul class="nav">
      <li class="nav-item">
        <a class="nav-link active" href="panel.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/tienda-emi/modulo-05-pedidos-reportes/pedidos.php"><i class="bi bi-kanban me-1"></i>Pedidos</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/tienda-emi/modulo-04-inventario/inventario.php"><i class="bi bi-box-seam me-1"></i>Inventario</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/tienda-emi/modulo-05-pedidos-reportes/reportes.php"><i class="bi bi-graph-up me-1"></i>Reportes</a>
      </li>
    </ul>

    <div class="d-flex align-items-center gap-3">
      <span style="font-size:0.68rem; color:rgba(255,255,255,0.7);">
        <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['nombre']) ?>
      </span>
      <a href="logout.php" style="font-size:0.68rem; color:#FFC72C; text-decoration:none;">
        <i class="bi bi-box-arrow-right me-1"></i>Salir
      </a>
    </div>
  </div>
</nav>

<!-- ── CONTENIDO ── -->
<div class="container py-4">

  <!-- Bienvenida -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 style="font-size:1.2rem; font-weight:900; color:#002D62; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.1rem;">
        Dashboard
      </h1>
      <small class="text-muted" style="font-size:0.72rem;">
        <i class="bi bi-calendar3 me-1"></i><?= date('l, d \d\e F \d\e Y') ?>
      </small>
    </div>
    <a href="/tienda-emi/dashboard/index.php" class="btn btn-emi-outline btn-sm" target="_blank">
      <i class="bi bi-box-arrow-up-right me-1"></i>Ver Tienda
    </a>
  </div>

  <!-- KPIs -->
  <div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
      <div class="kpi-card kpi-ventas">
        <div class="kpi-label">Ventas del Día</div>
        <div class="kpi-valor">Bs. <?= number_format($ventasHoy, 0) ?></div>
        <div class="kpi-sub"><i class="bi bi-calendar-day me-1"></i>Hoy</div>
        <i class="bi bi-currency-dollar kpi-icon"></i>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="kpi-card kpi-pedidos">
        <div class="kpi-label">Pedidos Pendientes</div>
        <div class="kpi-valor"><?= $pedidosPendientes ?></div>
        <div class="kpi-sub">Recibido + En Proceso</div>
        <i class="bi bi-hourglass-split kpi-icon"></i>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="kpi-card kpi-clientes">
        <div class="kpi-label">Pedidos Hoy</div>
        <div class="kpi-valor"><?= $clientesHoy ?></div>
        <div class="kpi-sub"><i class="bi bi-calendar-day me-1"></i>Hoy</div>
        <i class="bi bi-people kpi-icon"></i>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="kpi-card kpi-alertas">
        <div class="kpi-label">Alertas de Stock</div>
        <div class="kpi-valor" style="color:<?= $alertasStock > 0 ? '#dc3545' : '#16a34a' ?>">
          <?= $alertasStock ?>
        </div>
        <div class="kpi-sub">Productos bajo mínimo</div>
        <i class="bi bi-exclamation-triangle kpi-icon"></i>
      </div>
    </div>
  </div>

  <div class="row g-4">

    <!-- Pedidos recientes -->
    <div class="col-lg-8">
      <div class="bg-white border p-0">
        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
          <h5 style="font-size:0.78rem; font-weight:800; text-transform:uppercase; letter-spacing:0.12em; color:#002D62; margin:0;">
            Pedidos Recientes
          </h5>
          <a href="/tienda-emi/modulo-05-pedidos-reportes/pedidos.php" class="btn btn-emi-azul btn-sm">VER TODOS</a>
        </div>
        <div class="table-responsive">
          <table class="table table-emi mb-0">
            <thead>
              <tr>
                <th>#</th><th>Cliente</th><th>Estado</th><th>Pago</th><th>Total</th><th>Fecha</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($pedidosRecientes as $p): ?>
              <tr>
                <td><strong>#<?= str_pad($p['id'], 4, '0', STR_PAD_LEFT) ?></strong></td>
                <td><?= htmlspecialchars($p['nombre_cliente'] ?? 'Anónimo') ?></td>
                <td>
                  <span class="badge <?= match($p['estado']) {
                    'Recibido'   => 'bg-primary',
                    'En Proceso' => 'bg-warning text-dark',
                    'Listo'      => 'bg-success',
                    'Entregado'  => 'bg-secondary',
                    default      => 'bg-dark'
                  } ?>">
                    <?= $p['estado'] ?>
                  </span>
                </td>
                <td style="font-size:0.75rem;"><?= $p['metodo_pago'] ?></td>
                <td style="font-weight:700; color:#002D62;">Bs. <?= number_format($p['total'], 2) ?></td>
                <td style="font-size:0.72rem; color:#6c757d;"><?= date('d/m H:i', strtotime($p['fecha'])) ?></td>
              </tr>
              <?php endforeach; ?>
              <?php if (empty($pedidosRecientes)): ?>
              <tr><td colspan="6" class="text-center text-muted py-4" style="font-size:0.8rem;">No hay pedidos registrados.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Alertas de stock -->
    <div class="col-lg-4">
      <div class="bg-white border p-0">
        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
          <h5 style="font-size:0.78rem; font-weight:800; text-transform:uppercase; letter-spacing:0.12em; color:#002D62; margin:0;">
            <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>Alertas Stock
          </h5>
          <a href="/tienda-emi/modulo-04-inventario/inventario.php" class="btn btn-emi-outline btn-sm">GESTIONAR</a>
        </div>
        <div class="p-3">
          <?php if (empty($productosAlerta)): ?>
            <div class="text-center py-3">
              <i class="bi bi-check-circle" style="font-size:1.5rem; color:#16a34a;"></i>
              <p class="mt-1 mb-0" style="font-size:0.75rem; color:#16a34a; font-weight:700;">Sin alertas de stock</p>
            </div>
          <?php else: ?>
            <?php foreach ($productosAlerta as $prod): ?>
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
              <div>
                <div style="font-size:0.78rem; font-weight:700; line-height:1.3;">
                  <?= htmlspecialchars(mb_substr($prod['nombre'], 0, 30)) ?>
                </div>
                <small class="text-muted" style="font-size:0.65rem;">Mínimo: <?= $prod['stock_minimo'] ?></small>
              </div>
              <span class="badge <?= $prod['stock_actual'] == 0 ? 'badge-stock-agotado' : 'badge-stock-poco' ?>">
                <?= $prod['stock_actual'] == 0 ? 'Agotado' : $prod['stock_actual'] . ' uds' ?>
              </span>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- Links rápidos -->
      <div class="bg-white border p-3 mt-3">
        <h6 style="font-size:0.68rem; font-weight:800; text-transform:uppercase; letter-spacing:0.12em; color:#002D62; margin-bottom:1rem;">
          ACCESOS RÁPIDOS
        </h6>
        <div class="d-flex flex-column gap-2">
          <a href="/tienda-emi/modulo-05-pedidos-reportes/pedidos.php" class="btn btn-emi-azul btn-sm">
            <i class="bi bi-kanban me-2"></i>Gestionar Pedidos
          </a>
          <a href="/tienda-emi/modulo-04-inventario/inventario.php" class="btn btn-emi-outline btn-sm">
            <i class="bi bi-box-seam me-2"></i>Inventario
          </a>
          <a href="/tienda-emi/modulo-05-pedidos-reportes/reportes.php" class="btn btn-emi-outline btn-sm">
            <i class="bi bi-graph-up me-2"></i>Ver Reportes
          </a>
        </div>
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
