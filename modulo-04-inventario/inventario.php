<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Location: /tienda-emi/modulo-03-administracion/login.php');
    exit;
}
require_once __DIR__ . '/../shared/config/conexion.php';
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inventario — EMI</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/tienda-emi/shared/css/theme.css">
  <link rel="stylesheet" href="/tienda-emi/shared/css/base.css">
  <link rel="stylesheet" href="/tienda-emi/modulo-03-administracion/css/admin.css">
  <link rel="stylesheet" href="/tienda-emi/modulo-04-inventario/css/inventario.css">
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
      <li><a class="nav-link" href="/tienda-emi/modulo-05-pedidos-reportes/pedidos.php"><i class="bi bi-kanban me-1"></i>Pedidos</a></li>
      <li><a class="nav-link active" href="inventario.php"><i class="bi bi-box-seam me-1"></i>Inventario</a></li>
      <li><a class="nav-link" href="/tienda-emi/modulo-05-pedidos-reportes/reportes.php"><i class="bi bi-graph-up me-1"></i>Reportes</a></li>
    </ul>
    <a href="/tienda-emi/modulo-03-administracion/logout.php" style="font-size:0.68rem; color:#FFC72C; text-decoration:none;">
      <i class="bi bi-box-arrow-right me-1"></i>Salir
    </a>
  </div>
</nav>

<div class="container py-4">

  <!-- Encabezado -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h1 style="font-size:1.2rem; font-weight:900; color:#002D62; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0;">
        Gestión de Inventario
      </h1>
      <small class="text-muted paginacion-info" id="total-info">Cargando...</small>
    </div>
    <button class="btn btn-emi-azul" id="btn-nuevo">
      <i class="bi bi-plus-lg me-1"></i>NUEVO PRODUCTO
    </button>
  </div>

  <!-- Filtros -->
  <div class="filtros-bar">
    <div class="search-bar d-flex">
      <input type="text" id="busqueda" class="form-control form-control-sm" placeholder="Buscar producto...">
      <button class="btn btn-emi-azul btn-sm ms-1" onclick="cargarProductos()">
        <i class="bi bi-search"></i>
      </button>
    </div>
    <select id="filtro-categoria" class="form-select form-select-sm" style="max-width:200px;" onchange="cargarProductos()">
      <option value="0">Todas las categorías</option>
      <?php foreach ($categorias as $cat): ?>
      <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
      <?php endforeach; ?>
    </select>
    <select id="filtro-stock" class="form-select form-select-sm" style="max-width:160px;" onchange="cargarProductos()">
      <option value="">Todo el stock</option>
      <option value="alto">Stock Alto</option>
      <option value="poco">Poco Stock</option>
      <option value="agotado">Agotado</option>
    </select>
    <button class="btn btn-emi-outline btn-sm" onclick="limpiarFiltros()">
      <i class="bi bi-x-circle me-1"></i>Limpiar
    </button>
  </div>

  <!-- Leyenda de colores -->
  <div class="d-flex gap-3 mb-3" style="font-size:0.68rem;">
    <span><span class="badge badge-stock-alto me-1">●</span>Stock Alto</span>
    <span><span class="badge badge-stock-poco me-1">●</span>Poco Stock</span>
    <span><span class="badge badge-stock-agotado me-1">●</span>Agotado</span>
  </div>

  <!-- Tabla -->
  <div class="bg-white border">
    <div class="table-responsive">
      <table class="table table-emi mb-0">
        <thead>
          <tr>
            <th>Producto</th>
            <th>Categoría</th>
            <th>Subcategoría</th>
            <th>Talla</th>
            <th>Stock</th>
            <th>Mínimo</th>
            <th>Precio</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody id="tabla-body">
          <tr><td colspan="9" class="text-center py-4"><div class="emi-spinner"></div></td></tr>
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- ══════════════ MODAL CREAR / EDITAR ══════════════ -->
<div class="modal fade" id="modalProducto" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header modal-header-emi">
        <h5 class="modal-title" id="modal-titulo" style="font-size:0.85rem; font-weight:800; text-transform:uppercase; letter-spacing:0.1em;">
          NUEVO PRODUCTO
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="form-id">
        <div class="row g-3">
          <div class="col-md-8">
            <label class="form-label" style="font-size:0.7rem; font-weight:700; text-transform:uppercase; color:#002D62;">Nombre *</label>
            <input type="text" id="form-nombre" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label" style="font-size:0.7rem; font-weight:700; text-transform:uppercase; color:#002D62;">Categoría *</label>
            <select id="form-categoria" class="form-select" onchange="actualizarBadgePreview()">
              <?php foreach ($categorias as $cat): ?>
              <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label" style="font-size:0.7rem; font-weight:700; text-transform:uppercase; color:#002D62;">Subcategoría</label>
            <input type="text" id="form-subcategoria" class="form-control" placeholder="Ej: Uniformes de Asistencia">
          </div>
          <div class="col-md-3">
            <label class="form-label" style="font-size:0.7rem; font-weight:700; text-transform:uppercase; color:#002D62;">Talla</label>
            <input type="text" id="form-talla" class="form-control" placeholder="Ej: M, 42, Única">
          </div>
          <div class="col-md-3">
            <label class="form-label" style="font-size:0.7rem; font-weight:700; text-transform:uppercase; color:#002D62;">Precio (Bs.) *</label>
            <input type="number" id="form-precio" class="form-control" min="0" step="0.01" placeholder="0.00">
          </div>
          <div class="col-md-3">
            <label class="form-label" style="font-size:0.7rem; font-weight:700; text-transform:uppercase; color:#002D62;">Stock Actual</label>
            <input type="number" id="form-stock" class="form-control" min="0" value="0">
          </div>
          <div class="col-md-3">
            <label class="form-label" style="font-size:0.7rem; font-weight:700; text-transform:uppercase; color:#002D62;">Stock Mínimo</label>
            <input type="number" id="form-stock-min" class="form-control" min="0" value="5">
          </div>
          <div class="col-md-6">
            <label class="form-label" style="font-size:0.7rem; font-weight:700; text-transform:uppercase; color:#002D62;">Imagen (ruta)</label>
            <input type="text" id="form-imagen" class="form-control" placeholder="productos/uniformes/nombre.jpg">
          </div>
          <div class="col-md-6 d-flex align-items-center gap-3">
            <div>
              <label class="form-label" style="font-size:0.7rem; font-weight:700; text-transform:uppercase; color:#002D62;">Preview</label>
              <div>
                <span id="modal-badge-preview" class="badge-cat-uniforme">Uniforme</span>
              </div>
            </div>
            <div>
              <label class="form-check-label" style="font-size:0.72rem; cursor:pointer;">
                <input type="checkbox" id="form-requiere-texto" class="form-check-input me-1">
                Requiere texto (marbete)
              </label>
            </div>
          </div>
          <div class="col-12">
            <label class="form-label" style="font-size:0.7rem; font-weight:700; text-transform:uppercase; color:#002D62;">Descripción</label>
            <textarea id="form-descripcion" class="form-control" rows="2"></textarea>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <div id="modal-error" class="text-danger me-auto" style="font-size:0.75rem; display:none;"></div>
        <button type="button" class="btn btn-emi-outline" data-bs-dismiss="modal">CANCELAR</button>
        <button type="button" class="btn btn-emi-azul" id="btn-guardar">GUARDAR</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal confirmación eliminar -->
<div class="modal fade" id="modalEliminar" tabindex="-1">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header modal-header-emi">
        <h5 class="modal-title" style="font-size:0.8rem; font-weight:800; text-transform:uppercase;">CONFIRMAR ELIMINACIÓN</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p style="font-size:0.82rem;">¿Eliminar <strong id="del-nombre"></strong>? Esta acción no se puede deshacer.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-emi-outline btn-sm" data-bs-dismiss="modal">CANCELAR</button>
        <button type="button" class="btn btn-danger btn-sm" id="btn-confirmar-eliminar">ELIMINAR</button>
      </div>
    </div>
  </div>
</div>

<div id="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/tienda-emi/shared/js/carrito-storage.js"></script>
<script src="/tienda-emi/modulo-04-inventario/js/inventario.js"></script>
</body>
</html>
