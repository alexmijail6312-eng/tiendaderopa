<?php
$pageTitle = 'Tienda EMI — Catálogo';
$baseUrl   = '/tienda-emi';
$moduloCss = $baseUrl . '/modulo-01-catalogo/css/tienda.css';
require_once __DIR__ . '/../shared/config/conexion.php';
require_once __DIR__ . '/../dashboard/header.php';

/* Leer tab activo desde GET */
$tabActivo = $_GET['tab'] ?? 'uniformes';
$tabsValidos = ['uniformes','insignias','accesorios','insumos'];
if (!in_array($tabActivo, $tabsValidos)) $tabActivo = 'uniformes';

/* Cargar todos los productos agrupados */
$stmt = $pdo->query("
    SELECT p.*, c.nombre AS categoria
    FROM productos p
    JOIN categorias c ON p.categoria_id = c.id
    WHERE p.stock_actual > 0
    ORDER BY p.categoria_id, p.nombre
");
$todosProductos = $stmt->fetchAll();

$uniformes  = array_filter($todosProductos, fn($p) => $p['categoria_id'] == 1);
$insignias  = array_filter($todosProductos, fn($p) => $p['categoria_id'] == 2);
$accesorios = array_filter($todosProductos, fn($p) => $p['categoria_id'] == 3);
$insumos    = array_filter($todosProductos, fn($p) => $p['categoria_id'] == 4);

$tallas = ['XS','S','M','L','XL','XXL'];
?>

<!-- ══════════════ ENCABEZADO DE PÁGINA ══════════════ -->
<section class="bg-emi-azul py-3">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0" style="font-size:0.7rem;">
        <li class="breadcrumb-item"><a href="<?= $baseUrl ?>/dashboard/index.php" class="text-white opacity-75">Inicio</a></li>
        <li class="breadcrumb-item active text-white">Tienda</li>
      </ol>
    </nav>
    <h1 class="text-white fw-black mt-1 mb-0" style="font-size:1.5rem; text-transform:uppercase; letter-spacing:0.08em;">
      Catálogo Institucional
    </h1>
  </div>
</section>

<!-- ══════════════ TABS DE CATEGORÍA ══════════════ -->
<div class="bg-white border-bottom sticky-top" style="top:72px; z-index:100;">
  <div class="container">
    <ul class="nav tab-cat" id="tabsCatalogo">
      <li class="nav-item">
        <button class="nav-link <?= $tabActivo === 'uniformes'  ? 'active' : '' ?>" data-tab="uniformes">
          <i class="bi bi-person-badge me-1"></i>Uniformes
        </button>
      </li>
      <li class="nav-item">
        <button class="nav-link <?= $tabActivo === 'insignias'  ? 'active' : '' ?>" data-tab="insignias">
          <i class="bi bi-star me-1"></i>Insignias y Distintivos
        </button>
      </li>
      <li class="nav-item">
        <button class="nav-link <?= $tabActivo === 'accesorios' ? 'active' : '' ?>" data-tab="accesorios">
          <i class="bi bi-bag me-1"></i>Accesorios
        </button>
      </li>
      <li class="nav-item">
        <button class="nav-link <?= $tabActivo === 'insumos'    ? 'active' : '' ?>" data-tab="insumos">
          <i class="bi bi-tools me-1"></i>Insumos
        </button>
      </li>
    </ul>
  </div>
</div>

<!-- ══════════════ CONTENIDO ══════════════ -->
<main class="py-5">
<div class="container">

  <!-- ── TAB A: UNIFORMES COMPLETOS ── -->
  <div id="tab-uniformes" class="tab-content-panel <?= $tabActivo !== 'uniformes' ? 'd-none' : '' ?>">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="section-title mb-1">Uniformes Completos</h2>
        <div class="section-divider"></div>
      </div>
      <a href="<?= $baseUrl ?>/modulo-01-catalogo/traje-medida.php" class="btn btn-emi-outline btn-sm">
        <i class="bi bi-rulers me-1"></i>PEDIR A MEDIDA
      </a>
    </div>

    <div class="row g-3">
      <?php foreach ($uniformes as $p): ?>
      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="product-card card h-100 product-card-lg">
          <img src="<?= $baseUrl ?>/shared/img/<?= htmlspecialchars($p['imagen'] ?? '') ?>"
               onerror="this.src='https://placehold.co/800x800/002D62/FFFFFF?text=<?= urlencode($p['nombre']) ?>'"
               class="card-img-top" alt="<?= htmlspecialchars($p['nombre']) ?>">
          <div class="card-body d-flex flex-column">
            <small class="text-muted mb-1" style="font-size:0.65rem; text-transform:uppercase; letter-spacing:0.05em;">
              <?= htmlspecialchars($p['subcategoria'] ?? '') ?>
            </small>
            <h5 class="card-title" style="font-size:0.88rem; font-weight:700; line-height:1.3;">
              <?= htmlspecialchars($p['nombre']) ?>
            </h5>
            <p class="text-muted mb-2" style="font-size:0.72rem; line-height:1.5;">
              <?= htmlspecialchars(mb_substr($p['descripcion'] ?? '', 0, 80)) ?>...
            </p>

            <!-- Selector de talla -->
            <div class="talla-group mb-3" data-producto="<?= $p['id'] ?>">
              <?php foreach ($tallas as $t): ?>
              <button type="button" class="size-btn" data-talla="<?= $t ?>"><?= $t ?></button>
              <?php endforeach; ?>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-auto">
              <span class="product-price">Bs. <?= number_format($p['precio'], 2) ?></span>
              <button class="btn btn-emi-azul btn-sm btn-agregar"
                      data-id="<?= $p['id'] ?>"
                      data-nombre="<?= htmlspecialchars($p['nombre']) ?>"
                      data-precio="<?= $p['precio'] ?>"
                      data-imagen="<?= htmlspecialchars($p['imagen'] ?? '') ?>"
                      data-categoria="<?= $p['categoria_id'] ?>"
                      data-requiere-talla="1">
                <i class="bi bi-cart-plus me-1"></i>AGREGAR
              </button>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div><!-- /tab uniformes -->

  <!-- ── TAB B: INSIGNIAS Y DISTINTIVOS ── -->
  <div id="tab-insignias" class="tab-content-panel <?= $tabActivo !== 'insignias' ? 'd-none' : '' ?>">
    <h2 class="section-title mb-1">Insignias y Distintivos</h2>
    <div class="section-divider"></div>

    <?php
    /* Agrupar insignias por subcategoría */
    $gruposInsignias = [];
    foreach ($insignias as $p) {
        $gruposInsignias[$p['subcategoria'] ?? 'Otros'][] = $p;
    }
    ?>

    <?php foreach ($gruposInsignias as $subcat => $items): ?>
    <div class="mb-5">
      <h5 class="form-section-title"><?= htmlspecialchars($subcat) ?></h5>
      <div class="row g-3">
        <?php foreach ($items as $p): ?>
        <div class="col-lg-2 col-md-3 col-4">
          <div class="product-card card h-100 product-card-sm">
            <img src="<?= $baseUrl ?>/shared/img/<?= htmlspecialchars($p['imagen'] ?? '') ?>"
                 onerror="this.src='https://placehold.co/300x300/002D62/FFFFFF?text=<?= urlencode($p['nombre']) ?>'"
                 class="card-img-top" alt="<?= htmlspecialchars($p['nombre']) ?>">
            <div class="card-body p-2 text-center">
              <?php if ($subcat === 'Jinetas por Año'): ?>
                <span class="jineta-badge"><?= explode(' ', $p['nombre'])[2] ?? '' ?> Año</span><br>
              <?php endif; ?>
              <small style="font-size:0.7rem; font-weight:700; line-height:1.2; display:block; margin-bottom:0.3rem;">
                <?= htmlspecialchars($p['nombre']) ?>
              </small>
              <strong class="d-block mb-2" style="font-size:0.75rem; color:#002D62;">
                Bs. <?= number_format($p['precio'], 2) ?>
              </strong>

              <?php if ($p['requiere_texto']): ?>
              <!-- Marbete: input de apellido -->
              <input type="text"
                     class="form-control form-control-sm marbete-input mb-2"
                     id="apellido-<?= $p['id'] ?>"
                     placeholder="APELLIDO"
                     maxlength="20"
                     style="font-size:0.7rem;">
              <?php endif; ?>

              <button class="btn btn-emi-azul w-100 btn-agregar"
                      style="font-size:0.65rem; padding:0.25rem 0.5rem;"
                      data-id="<?= $p['id'] ?>"
                      data-nombre="<?= htmlspecialchars($p['nombre']) ?>"
                      data-precio="<?= $p['precio'] ?>"
                      data-imagen="<?= htmlspecialchars($p['imagen'] ?? '') ?>"
                      data-categoria="<?= $p['categoria_id'] ?>"
                      data-requiere-texto="<?= $p['requiere_texto'] ? '1' : '0' ?>"
                      data-texto-id="apellido-<?= $p['id'] ?>">
                <i class="bi bi-cart-plus"></i> AGREGAR
              </button>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div><!-- /tab insignias -->

  <!-- ── TAB C: ACCESORIOS REGLAMENTARIOS ── -->
  <div id="tab-accesorios" class="tab-content-panel <?= $tabActivo !== 'accesorios' ? 'd-none' : '' ?>">
    <h2 class="section-title mb-1">Accesorios Reglamentarios</h2>
    <div class="section-divider"></div>

    <div class="row g-3">
      <?php foreach ($accesorios as $p): ?>
      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="product-card card h-100">
          <img src="<?= $baseUrl ?>/shared/img/<?= htmlspecialchars($p['imagen'] ?? '') ?>"
               onerror="this.src='https://placehold.co/400x400/002D62/FFFFFF?text=<?= urlencode($p['nombre']) ?>'"
               class="card-img-top" alt="<?= htmlspecialchars($p['nombre']) ?>"
               style="height:200px; object-fit:cover;">
          <div class="card-body d-flex flex-column">
            <small class="text-muted mb-1" style="font-size:0.65rem; text-transform:uppercase; letter-spacing:0.05em;">
              <?= htmlspecialchars($p['subcategoria'] ?? '') ?>
            </small>
            <h5 class="card-title" style="font-size:0.85rem; font-weight:700; line-height:1.3;">
              <?= htmlspecialchars($p['nombre']) ?>
            </h5>
            <p class="text-muted mb-2" style="font-size:0.72rem;">
              <?= htmlspecialchars(mb_substr($p['descripcion'] ?? '', 0, 80)) ?>
            </p>

            <!-- Select de talla solo para calzado -->
            <?php if (strpos(strtolower($p['subcategoria'] ?? ''), 'calzado') !== false): ?>
            <select class="form-select form-select-sm mb-2 talla-select" id="talla-<?= $p['id'] ?>" style="font-size:0.75rem;">
              <option value="">Selecciona talla</option>
              <?php foreach ([35,36,37,38,39,40,41,42,43,44,45] as $n): ?>
              <option><?= $n ?></option>
              <?php endforeach; ?>
            </select>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mt-auto">
              <span class="product-price">Bs. <?= number_format($p['precio'], 2) ?></span>
              <button class="btn btn-emi-azul btn-sm btn-agregar"
                      data-id="<?= $p['id'] ?>"
                      data-nombre="<?= htmlspecialchars($p['nombre']) ?>"
                      data-precio="<?= $p['precio'] ?>"
                      data-imagen="<?= htmlspecialchars($p['imagen'] ?? '') ?>"
                      data-categoria="<?= $p['categoria_id'] ?>"
                      data-talla-select="<?= strpos(strtolower($p['subcategoria'] ?? ''), 'calzado') !== false ? 'talla-' . $p['id'] : '' ?>">
                <i class="bi bi-cart-plus me-1"></i>AGREGAR
              </button>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div><!-- /tab accesorios -->

  <!-- ── TAB D: INSUMOS Y MANTENIMIENTO ── -->
  <div id="tab-insumos" class="tab-content-panel <?= $tabActivo !== 'insumos' ? 'd-none' : '' ?>">
    <h2 class="section-title mb-1">Insumos y Mantenimiento</h2>
    <div class="section-divider"></div>

    <div class="row g-3">
      <?php foreach ($insumos as $p): ?>
      <div class="col-lg-6">
        <div class="product-card product-card-h">
          <img src="<?= $baseUrl ?>/shared/img/<?= htmlspecialchars($p['imagen'] ?? '') ?>"
               onerror="this.src='https://placehold.co/200x200/002D62/FFFFFF?text=<?= urlencode($p['nombre']) ?>'"
               alt="<?= htmlspecialchars($p['nombre']) ?>">
          <div class="flex-fill p-3">
            <small class="text-muted" style="font-size:0.65rem; text-transform:uppercase; letter-spacing:0.05em;">
              <?= htmlspecialchars($p['subcategoria'] ?? '') ?>
            </small>
            <h5 class="mb-1 mt-1" style="font-size:0.88rem; font-weight:700;">
              <?= htmlspecialchars($p['nombre']) ?>
            </h5>
            <p class="text-muted mb-2" style="font-size:0.72rem; line-height:1.5;">
              <?= htmlspecialchars($p['descripcion'] ?? '') ?>
            </p>
            <div class="d-flex justify-content-between align-items-center">
              <span class="product-price">Bs. <?= number_format($p['precio'], 2) ?></span>
              <button class="btn btn-emi-azul btn-sm btn-agregar"
                      data-id="<?= $p['id'] ?>"
                      data-nombre="<?= htmlspecialchars($p['nombre']) ?>"
                      data-precio="<?= $p['precio'] ?>"
                      data-imagen="<?= htmlspecialchars($p['imagen'] ?? '') ?>"
                      data-categoria="<?= $p['categoria_id'] ?>">
                <i class="bi bi-cart-plus me-1"></i>AGREGAR
              </button>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div><!-- /tab insumos -->

</div>
</main>

<script src="<?= $baseUrl ?>/modulo-01-catalogo/js/tienda.js"></script>
<?php require_once __DIR__ . '/../dashboard/footer.php'; ?>
