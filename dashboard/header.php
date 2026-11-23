<?php
/* header.php — incluir en todas las páginas públicas */
if (session_status() === PHP_SESSION_NONE) session_start();

$esAdmin = isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';

/* Ruta base relativa desde la carpeta del archivo que incluye este header */
$baseUrl = '/tienda-emi';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?? 'Tienda Institucional EMI' ?></title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <!-- Estilos compartidos -->
  <link rel="stylesheet" href="<?= $baseUrl ?>/shared/css/theme.css">
  <link rel="stylesheet" href="<?= $baseUrl ?>/shared/css/base.css">

  <!-- CSS del módulo actual (si $moduloCss está definido) -->
  <?php if (!empty($moduloCss)): ?>
  <link rel="stylesheet" href="<?= $moduloCss ?>">
  <?php endif; ?>
</head>
<body>

<!-- ══════════════ TOPBAR INSTITUCIONAL ══════════════ -->
<div class="bg-emi-azul py-1 d-none d-md-block">
  <div class="container d-flex justify-content-between align-items-center">
    <small class="text-white opacity-75" style="font-size:0.7rem; letter-spacing:0.05em;">
      <i class="bi bi-geo-alt-fill me-1"></i>
      Escuela Militar de Ingeniería — La Paz, Bolivia
    </small>
    <small class="text-white opacity-75" style="font-size:0.7rem;">
      <i class="bi bi-clock me-1"></i> Lun–Vie 08:00–17:00
    </small>
  </div>
</div>

<!-- ══════════════ NAVBAR PRINCIPAL ══════════════ -->
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top shadow-sm" id="main-navbar">
  <div class="container">

    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?= $baseUrl ?>/dashboard/index.php">
      <img src="<?= $baseUrl ?>/shared/img/logo/escudo-emi.png"
           onerror="this.src='https://placehold.co/44x44/002D62/FFC72C?text=EMI'"
           alt="EMI" width="44" height="44" style="object-fit:contain;">
      <div>
        <div style="font-size:0.65rem; color:#6c757d; letter-spacing:0.15em; text-transform:uppercase; line-height:1;">Tienda</div>
        <div style="font-size:1rem; font-weight:800; color:#002D62; letter-spacing:0.05em; line-height:1.1;">INSTITUCIONAL EMI</div>
      </div>
    </a>

    <!-- Toggler móvil -->
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menú -->
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav mx-auto gap-1">

        <!-- Asistencia dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle fw-600 text-uppercase"
             style="font-size:0.72rem; letter-spacing:0.08em; color:#002D62;"
             href="#" data-bs-toggle="dropdown">ASISTENCIA</a>
          <ul class="dropdown-menu" style="border-radius:0; border-top:3px solid #002D62;">
            <li><a class="dropdown-item" href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php?tab=uniformes">Uniformes Completos</a></li>
            <li><a class="dropdown-item" href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php?tab=insignias">Insignias y Distintivos</a></li>
            <li><a class="dropdown-item" href="<?= $baseUrl ?>/modulo-01-catalogo/traje-medida.php">Traje a Medida</a></li>
          </ul>
        </li>

        <!-- Deportivo dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle fw-600 text-uppercase"
             style="font-size:0.72rem; letter-spacing:0.08em; color:#002D62;"
             href="#" data-bs-toggle="dropdown">DEPORTIVO</a>
          <ul class="dropdown-menu" style="border-radius:0; border-top:3px solid #002D62;">
            <li><a class="dropdown-item" href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php?tab=uniformes">Uniforme Deportivo</a></li>
            <li><a class="dropdown-item" href="<?= $baseUrl ?>/modulo-01-catalogo/deportivo.php">Pedido Personalizado</a></li>
          </ul>
        </li>

        <!-- Multicam dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle fw-600 text-uppercase"
             style="font-size:0.72rem; letter-spacing:0.08em; color:#002D62;"
             href="#" data-bs-toggle="dropdown">MULTICAM</a>
          <ul class="dropdown-menu" style="border-radius:0; border-top:3px solid #002D62;">
            <li><a class="dropdown-item" href="<?= $baseUrl ?>/modulo-01-catalogo/multicam.php">Uniforme Táctico</a></li>
          </ul>
        </li>

        <!-- Accesorios dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle fw-600 text-uppercase"
             style="font-size:0.72rem; letter-spacing:0.08em; color:#002D62;"
             href="#" data-bs-toggle="dropdown">ACCESORIOS</a>
          <ul class="dropdown-menu" style="border-radius:0; border-top:3px solid #002D62;">
            <li><a class="dropdown-item" href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php?tab=accesorios">Accesorios Reglamentarios</a></li>
            <li><a class="dropdown-item" href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php?tab=insumos">Insumos y Mantenimiento</a></li>
          </ul>
        </li>

        <!-- Tienda directa -->
        <li class="nav-item">
          <a class="nav-link fw-600 text-uppercase"
             style="font-size:0.72rem; letter-spacing:0.08em; color:#002D62;"
             href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php">TIENDA</a>
        </li>
      </ul>

      <!-- Íconos derecha -->
      <div class="d-flex align-items-center gap-3">

        <!-- Carrito -->
        <a href="<?= $baseUrl ?>/modulo-02-carrito/carrito.php" class="position-relative text-decoration-none">
          <i class="bi bi-cart2 fs-5 text-emi-azul"></i>
          <span id="carrito-badge"
                class="position-absolute top-0 start-100 translate-middle badge bg-emi-azul"
                style="display:none; font-size:0.6rem; border-radius:50% !important;">0</span>
        </a>

        <!-- Usuario / Admin -->
        <?php if ($esAdmin): ?>
          <div class="dropdown">
            <a href="#" class="d-flex align-items-center gap-1 text-decoration-none text-emi-azul" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle fs-5"></i>
              <span style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:0.05em;">
                <?= htmlspecialchars($_SESSION['nombre'] ?? 'Admin') ?>
              </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" style="border-radius:0;">
              <li><a class="dropdown-item" href="<?= $baseUrl ?>/modulo-03-administracion/panel.php">
                <i class="bi bi-speedometer2 me-2"></i>Panel Admin</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="<?= $baseUrl ?>/modulo-03-administracion/logout.php">
                <i class="bi bi-box-arrow-right me-2"></i>Salir</a></li>
            </ul>
          </div>
        <?php else: ?>
          <a href="<?= $baseUrl ?>/modulo-03-administracion/login.php"
             class="text-emi-azul" title="Panel Administrativo">
            <i class="bi bi-person-circle fs-5"></i>
          </a>
        <?php endif; ?>

      </div>
    </div>
  </div>
</nav>
<!-- Fin navbar -->
