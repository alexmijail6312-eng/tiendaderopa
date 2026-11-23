<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Location: /tienda-emi/modulo-03-administracion/login.php');
    exit;
}
require_once __DIR__ . '/../shared/config/conexion.php';

/* ── Ventas por categoría ── */
$ventasCat = $pdo->query("
    SELECT c.nombre AS categoria, SUM(dp.precio_unitario * dp.cantidad) AS total
    FROM detalle_pedido dp
    JOIN productos p ON dp.producto_id = p.id
    JOIN categorias c ON p.categoria_id = c.id
    JOIN pedidos ped ON dp.pedido_id = ped.id
    WHERE ped.estado != 'Recibido'
    GROUP BY c.id
")->fetchAll();

/* ── Ventas últimos 7 días ── */
$ventasDias = $pdo->query("
    SELECT DATE(fecha) AS dia, SUM(total) AS total, COUNT(*) AS pedidos
    FROM pedidos
    WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(fecha)
    ORDER BY dia ASC
")->fetchAll();

/* ── Productos más vendidos (top 8) ── */
$topProductos = $pdo->query("
    SELECT p.nombre, SUM(dp.cantidad) AS cantidad, SUM(dp.precio_unitario * dp.cantidad) AS total
    FROM detalle_pedido dp
    JOIN productos p ON dp.producto_id = p.id
    GROUP BY p.id
    ORDER BY cantidad DESC
    LIMIT 8
")->fetchAll();

/* ── Pedidos por método de pago ── */
$metodoPago = $pdo->query("
    SELECT metodo_pago, COUNT(*) AS total
    FROM pedidos
    GROUP BY metodo_pago
")->fetchAll();

/* ── KPIs totales ── */
$kpis = $pdo->query("
    SELECT
        COUNT(*) AS total_pedidos,
        SUM(total) AS total_ventas,
        AVG(total) AS promedio_pedido,
        SUM(CASE WHEN estado = 'Entregado' THEN 1 ELSE 0 END) AS entregados
    FROM pedidos
")->fetch();

/* JSON para Chart.js */
$ventasCatJson   = json_encode(array_column($ventasCat, 'categoria'));
$ventasCatData   = json_encode(array_map(fn($r) => round($r['total'],2), $ventasCat));
$ventasDiasLabel = json_encode(array_map(fn($r) => date('d/m', strtotime($r['dia'])), $ventasDias));
$ventasDiasData  = json_encode(array_map(fn($r) => round($r['total'],2), $ventasDias));
$topNombres      = json_encode(array_map(fn($r) => mb_substr($r['nombre'],0,20), $topProductos));
$topCantidades   = json_encode(array_column($topProductos, 'cantidad'));
$metodoLabels    = json_encode(array_column($metodoPago, 'metodo_pago'));
$metodoData      = json_encode(array_column($metodoPago, 'total'));
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reportes — EMI</title>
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
      <li><a class="nav-link" href="pedidos.php"><i class="bi bi-kanban me-1"></i>Pedidos</a></li>
      <li><a class="nav-link" href="/tienda-emi/modulo-04-inventario/inventario.php"><i class="bi bi-box-seam me-1"></i>Inventario</a></li>
      <li><a class="nav-link active" href="reportes.php"><i class="bi bi-graph-up me-1"></i>Reportes</a></li>
    </ul>
    <a href="/tienda-emi/modulo-03-administracion/logout.php" style="font-size:0.68rem; color:#FFC72C; text-decoration:none;">
      <i class="bi bi-box-arrow-right me-1"></i>Salir
    </a>
  </div>
</nav>

<div class="container py-4">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 style="font-size:1.2rem; font-weight:900; color:#002D62; text-transform:uppercase; letter-spacing:0.05em; margin:0;">
      Reportes y Estadísticas
    </h1>
    <small class="text-muted" style="font-size:0.72rem;">
      <i class="bi bi-calendar3 me-1"></i>Generado: <?= date('d/m/Y H:i') ?>
    </small>
  </div>

  <!-- KPIs globales -->
  <div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
      <div class="kpi-card kpi-ventas">
        <div class="kpi-label">Total Ventas</div>
        <div class="kpi-valor">Bs. <?= number_format($kpis['total_ventas'] ?? 0, 0) ?></div>
        <div class="kpi-sub">Acumulado histórico</div>
        <i class="bi bi-currency-dollar kpi-icon"></i>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="kpi-card kpi-pedidos">
        <div class="kpi-label">Total Pedidos</div>
        <div class="kpi-valor"><?= $kpis['total_pedidos'] ?? 0 ?></div>
        <div class="kpi-sub">Todos los estados</div>
        <i class="bi bi-bag kpi-icon"></i>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="kpi-card kpi-clientes">
        <div class="kpi-label">Ticket Promedio</div>
        <div class="kpi-valor">Bs. <?= number_format($kpis['promedio_pedido'] ?? 0, 0) ?></div>
        <div class="kpi-sub">Por pedido</div>
        <i class="bi bi-graph-up kpi-icon"></i>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="kpi-card kpi-alertas" style="border-left-color:#16a34a;">
        <div class="kpi-label">Entregados</div>
        <div class="kpi-valor" style="color:#16a34a;"><?= $kpis['entregados'] ?? 0 ?></div>
        <div class="kpi-sub">Pedidos completados</div>
        <i class="bi bi-bag-check kpi-icon"></i>
      </div>
    </div>
  </div>

  <!-- Gráficos fila 1 -->
  <div class="row g-3 mb-3">

    <!-- Ventas por categoría (doughnut) -->
    <div class="col-lg-5">
      <div class="chart-card">
        <h6 style="font-size:0.72rem; font-weight:800; text-transform:uppercase; letter-spacing:0.12em; color:#002D62; margin-bottom:1.25rem;">
          <i class="bi bi-pie-chart me-1"></i>Ventas por Categoría
        </h6>
        <canvas id="chartCategorias"></canvas>
        <?php if (empty($ventasCat)): ?>
          <p class="text-muted text-center mt-3" style="font-size:0.78rem;">Sin datos disponibles.</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Ventas últimos 7 días (línea) -->
    <div class="col-lg-7">
      <div class="chart-card">
        <h6 style="font-size:0.72rem; font-weight:800; text-transform:uppercase; letter-spacing:0.12em; color:#002D62; margin-bottom:1.25rem;">
          <i class="bi bi-calendar-week me-1"></i>Ventas — Últimos 7 Días
        </h6>
        <canvas id="chartDias"></canvas>
      </div>
    </div>

  </div>

  <!-- Gráficos fila 2 -->
  <div class="row g-3">

    <!-- Top productos más vendidos (barras horizontales) -->
    <div class="col-lg-7">
      <div class="chart-card">
        <h6 style="font-size:0.72rem; font-weight:800; text-transform:uppercase; letter-spacing:0.12em; color:#002D62; margin-bottom:1.25rem;">
          <i class="bi bi-trophy me-1"></i>Productos Más Vendidos (Top 8)
        </h6>
        <canvas id="chartTopProductos"></canvas>
      </div>
    </div>

    <!-- Métodos de pago + tabla top -->
    <div class="col-lg-5">
      <div class="chart-card mb-3">
        <h6 style="font-size:0.72rem; font-weight:800; text-transform:uppercase; letter-spacing:0.12em; color:#002D62; margin-bottom:1.25rem;">
          <i class="bi bi-credit-card me-1"></i>Métodos de Pago
        </h6>
        <canvas id="chartMetodos"></canvas>
      </div>

      <!-- Tabla ranking productos -->
      <div class="bg-white border p-3">
        <h6 style="font-size:0.7rem; font-weight:800; text-transform:uppercase; letter-spacing:0.1em; color:#002D62; margin-bottom:0.75rem;">
          RANKING DE VENTAS
        </h6>
        <table class="table table-sm mb-0" style="font-size:0.75rem;">
          <thead style="background:#002D62; color:#fff;">
            <tr>
              <th style="font-size:0.62rem; padding:0.4rem 0.6rem;">#</th>
              <th style="font-size:0.62rem; padding:0.4rem 0.6rem;">Producto</th>
              <th style="font-size:0.62rem; padding:0.4rem 0.6rem;">Uds</th>
              <th style="font-size:0.62rem; padding:0.4rem 0.6rem;">Bs.</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($topProductos as $i => $tp): ?>
            <tr>
              <td style="font-weight:700; color:#002D62;"><?= $i + 1 ?></td>
              <td><?= htmlspecialchars(mb_substr($tp['nombre'], 0, 25)) ?></td>
              <td><?= $tp['cantidad'] ?></td>
              <td style="font-weight:700;"><?= number_format($tp['total'], 0) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($topProductos)): ?>
            <tr><td colspan="4" class="text-center text-muted py-2">Sin datos</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = "'Montserrat', sans-serif";
Chart.defaults.font.size   = 11;
Chart.defaults.color       = '#6c757d';

const azul   = '#002D62';
const oro    = '#FFC72C';
const azul2  = '#0a4a9e';
const gris   = '#6c757d';
const verde  = '#16a34a';
const lila   = '#8b5cf6';
const cyan   = '#0891b2';

/* Gráfico 1: Ventas por categoría (doughnut) */
const ctxCat = document.getElementById('chartCategorias');
if (ctxCat && <?= json_encode(count($ventasCat)) ?> > 0) {
  new Chart(ctxCat, {
    type: 'doughnut',
    data: {
      labels: <?= $ventasCatJson ?>,
      datasets: [{
        data: <?= $ventasCatData ?>,
        backgroundColor: [azul, oro, cyan, verde],
        borderWidth: 0,
      }]
    },
    options: {
      plugins: {
        legend: { position: 'bottom', labels: { padding: 16, font: { size: 10 } } }
      },
      cutout: '62%',
    }
  });
}

/* Gráfico 2: Ventas últimos 7 días (línea) */
new Chart(document.getElementById('chartDias'), {
  type: 'line',
  data: {
    labels: <?= $ventasDiasLabel ?>,
    datasets: [{
      label: 'Ventas (Bs.)',
      data: <?= $ventasDiasData ?>,
      borderColor: azul,
      backgroundColor: 'rgba(0,45,98,0.08)',
      fill: true,
      tension: 0.4,
      pointBackgroundColor: oro,
      pointBorderColor: azul,
      pointRadius: 5,
    }]
  },
  options: {
    plugins: { legend: { display: false } },
    scales: {
      y: { beginAtZero: true, grid: { color: '#f0f0f0' } },
      x: { grid: { display: false } }
    }
  }
});

/* Gráfico 3: Top productos (barras horizontales) */
new Chart(document.getElementById('chartTopProductos'), {
  type: 'bar',
  data: {
    labels: <?= $topNombres ?>,
    datasets: [{
      label: 'Unidades vendidas',
      data: <?= $topCantidades ?>,
      backgroundColor: [azul, azul2, oro, cyan, verde, lila, gris, '#f59e0b'],
      borderWidth: 0,
    }]
  },
  options: {
    indexAxis: 'y',
    plugins: { legend: { display: false } },
    scales: {
      x: { beginAtZero: true, grid: { color: '#f0f0f0' } },
      y: { grid: { display: false } }
    }
  }
});

/* Gráfico 4: Métodos de pago (pie) */
new Chart(document.getElementById('chartMetodos'), {
  type: 'pie',
  data: {
    labels: <?= $metodoLabels ?>,
    datasets: [{
      data: <?= $metodoData ?>,
      backgroundColor: [azul, oro, gris],
      borderWidth: 0,
    }]
  },
  options: {
    plugins: {
      legend: { position: 'bottom', labels: { padding: 12, font: { size: 10 } } }
    }
  }
});
</script>
</body>
</html>
