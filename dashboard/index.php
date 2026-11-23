<?php
$pageTitle = 'Tienda Institucional EMI — Inicio';
$baseUrl   = '/tienda-emi';
require_once __DIR__ . '/header.php';
?>

<!-- ══════════════ HERO — BLOQUES FOTOGRÁFICOS ══════════════ -->
<section style="min-height: 90vh; background:#f5f5f5;">
  <div class="container-fluid px-0" style="min-height:90vh;">
    <div class="row g-0" style="min-height:90vh;">

      <!-- Columna izquierda: ASISTENCIA (altura completa) -->
      <div class="col-lg-5 position-relative" style="min-height:50vh;">
        <img src="<?= $baseUrl ?>/shared/img/hero/asistencia.jpg"
             onerror="this.src='https://placehold.co/800x1200/002D62/FFFFFF?text=ASISTENCIA'"
             alt="Uniformes de Asistencia"
             class="w-100 h-100" style="object-fit:cover; min-height:50vh;">
        <div class="position-absolute top-0 start-0 w-100 h-100"
             style="background:linear-gradient(to top, rgba(0,45,98,0.85) 0%, rgba(0,45,98,0.2) 60%, transparent 100%);"></div>
        <div class="position-absolute bottom-0 start-0 p-4 p-lg-5">
          <p style="font-size:0.65rem; color:#FFC72C; letter-spacing:0.25em; text-transform:uppercase; margin-bottom:0.5rem;">CATEGORÍA</p>
          <h2 class="text-white fw-black ls-wide mb-3" style="font-size:clamp(1.8rem,3vw,2.8rem); text-transform:uppercase; line-height:1.1;">ASISTENCIA</h2>
          <p class="text-white mb-4" style="font-size:0.8rem; opacity:0.85; max-width:300px;">
            Uniformes completos reglamentarios: saco, pantalón, falda, camisa y traje de lunes.
          </p>
          <a href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php?tab=uniformes"
             class="btn btn-emi-outline-blanco">VER UNIFORMES</a>
        </div>
      </div>

      <!-- Columna derecha: 3 bloques apilados -->
      <div class="col-lg-7 d-flex flex-column">

        <!-- Bloque superior: DEPORTIVO (ancho completo) -->
        <div class="position-relative flex-fill" style="min-height:33.33vh;">
          <img src="<?= $baseUrl ?>/shared/img/hero/deportivo.jpg"
               onerror="this.src='https://placehold.co/1600x800/0a4a9e/FFFFFF?text=DEPORTIVO'"
               alt="Uniforme Deportivo"
               class="w-100 h-100" style="object-fit:cover; min-height:33.33vh;">
          <div class="position-absolute top-0 start-0 w-100 h-100"
               style="background:rgba(0,45,98,0.5);"></div>
          <div class="position-absolute top-50 start-50 translate-middle text-center">
            <p style="font-size:0.6rem; color:#FFC72C; letter-spacing:0.25em; text-transform:uppercase; margin-bottom:0.25rem;">CATEGORÍA</p>
            <h3 class="text-white fw-black" style="font-size:clamp(1.5rem,2.5vw,2.2rem); text-transform:uppercase; letter-spacing:0.1em;">DEPORTIVO</h3>
            <a href="<?= $baseUrl ?>/modulo-01-catalogo/deportivo.php"
               class="btn btn-emi-oro btn-sm mt-2">PEDIR AHORA</a>
          </div>
        </div>

        <!-- Fila inferior: 2 bloques -->
        <div class="row g-0 flex-fill">

          <!-- MULTICAM -->
          <div class="col-6 position-relative" style="min-height:33.33vh;">
            <img src="<?= $baseUrl ?>/shared/img/hero/multicam.jpg"
                 onerror="this.src='https://placehold.co/800x800/1a3a5c/FFFFFF?text=MULTICAM'"
                 alt="Multicam"
                 class="w-100 h-100" style="object-fit:cover; min-height:33.33vh;">
            <div class="position-absolute top-0 start-0 w-100 h-100"
                 style="background:rgba(0,45,98,0.6);"></div>
            <div class="position-absolute top-50 start-50 translate-middle text-center">
              <p style="font-size:0.55rem; color:#FFC72C; letter-spacing:0.2em; text-transform:uppercase; margin-bottom:0.2rem;">CATEGORÍA</p>
              <h4 class="text-white fw-black" style="font-size:clamp(1rem,1.8vw,1.6rem); text-transform:uppercase; letter-spacing:0.08em;">MULTICAM</h4>
              <a href="<?= $baseUrl ?>/modulo-01-catalogo/multicam.php"
                 class="btn btn-emi-outline-blanco btn-sm mt-2">VER</a>
            </div>
          </div>

          <!-- ACCESORIOS Y GRADOS -->
          <div class="col-6 position-relative" style="min-height:33.33vh;">
            <img src="<?= $baseUrl ?>/shared/img/hero/accesorios-grados.jpg"
                 onerror="this.src='https://placehold.co/800x800/002D62/FFC72C?text=ACCESORIOS'"
                 alt="Accesorios y Grados"
                 class="w-100 h-100" style="object-fit:cover; min-height:33.33vh;">
            <div class="position-absolute top-0 start-0 w-100 h-100"
                 style="background:rgba(0,45,98,0.55);"></div>
            <div class="position-absolute top-50 start-50 translate-middle text-center">
              <p style="font-size:0.55rem; color:#FFC72C; letter-spacing:0.2em; text-transform:uppercase; margin-bottom:0.2rem;">CATEGORÍA</p>
              <h4 class="text-white fw-black" style="font-size:clamp(0.9rem,1.5vw,1.4rem); text-transform:uppercase; letter-spacing:0.05em; white-space:nowrap;">ACCESORIOS</h4>
              <a href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php?tab=accesorios"
                 class="btn btn-emi-outline-blanco btn-sm mt-2">VER</a>
            </div>
          </div>

        </div><!-- /row inferior -->
      </div><!-- /col-lg-7 -->

    </div><!-- /row g-0 -->
  </div>
</section>

<!-- ══════════════ BANNER INSTITUCIONAL ══════════════ -->
<section class="bg-emi-azul text-white py-4">
  <div class="container text-center">
    <p style="font-size:0.65rem; letter-spacing:0.25em; color:#FFC72C; text-transform:uppercase; margin-bottom:0.25rem;">ESCUELA MILITAR DE INGENIERÍA</p>
    <h2 style="font-size:clamp(1.2rem,2.5vw,1.8rem); font-weight:900; letter-spacing:0.08em; text-transform:uppercase;">
      Equipamiento Reglamentario Oficial
    </h2>
    <p class="mt-2 mb-0" style="font-size:0.8rem; opacity:0.75; max-width:550px; margin:0 auto;">
      Adquiere tu uniforme y equipamiento directamente en la tienda institucional. Calidad garantizada, precios oficiales.
    </p>
  </div>
</section>

<!-- ══════════════ DESTACADOS ══════════════ -->
<section class="py-5 bg-emi-gris">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="section-title">Productos Destacados</h2>
      <div class="section-divider mx-auto"></div>
    </div>

    <div class="row g-3" id="destacados-grid">
      <!-- Cargado dinámicamente por JS -->
      <div class="col-12 text-center py-4">
        <div class="emi-spinner"></div>
        <p class="text-muted mt-2" style="font-size:0.8rem;">Cargando productos...</p>
      </div>
    </div>

    <div class="text-center mt-4">
      <a href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php" class="btn btn-emi-azul px-5">
        VER CATÁLOGO COMPLETO <i class="bi bi-arrow-right ms-2"></i>
      </a>
    </div>
  </div>
</section>

<!-- ══════════════ VALORES INSTITUCIONALES ══════════════ -->
<section class="py-5">
  <div class="container">
    <div class="row g-4 text-center">
      <div class="col-md-3 col-6">
        <div class="p-3">
          <i class="bi bi-shield-check" style="font-size:2rem; color:#002D62;"></i>
          <h6 class="mt-2 mb-1" style="font-weight:700; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.05em;">Calidad Garantizada</h6>
          <p class="text-muted" style="font-size:0.72rem;">Materiales reglamentarios aprobados por la institución.</p>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="p-3">
          <i class="bi bi-cash-stack" style="font-size:2rem; color:#002D62;"></i>
          <h6 class="mt-2 mb-1" style="font-weight:700; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.05em;">Precios Oficiales</h6>
          <p class="text-muted" style="font-size:0.72rem;">Precios fijos sin sobrecostos. Paga en caja o transferencia.</p>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="p-3">
          <i class="bi bi-rulers" style="font-size:2rem; color:#002D62;"></i>
          <h6 class="mt-2 mb-1" style="font-weight:700; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.05em;">A Tu Medida</h6>
          <p class="text-muted" style="font-size:0.72rem;">Uniformes confeccionados según tus medidas exactas.</p>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="p-3">
          <i class="bi bi-lightning" style="font-size:2rem; color:#002D62;"></i>
          <h6 class="mt-2 mb-1" style="font-weight:700; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.05em;">Entrega Rápida</h6>
          <p class="text-muted" style="font-size:0.72rem;">Retira tu pedido directamente en la tienda institucional.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════ CTA FINAL ══════════════ -->
<section class="py-5" style="background:#002D62;">
  <div class="container text-center text-white">
    <h2 style="font-weight:900; font-size:clamp(1.3rem,2.5vw,2rem); text-transform:uppercase; letter-spacing:0.08em;">
      ¿Necesitas un uniforme a medida?
    </h2>
    <p class="mt-2 mb-4" style="font-size:0.85rem; opacity:0.75;">
      Completa tu formulario de pedido especial y te contactaremos para la toma de medidas.
    </p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="<?= $baseUrl ?>/modulo-01-catalogo/traje-medida.php" class="btn btn-emi-oro">TRAJE A MEDIDA</a>
      <a href="<?= $baseUrl ?>/modulo-01-catalogo/deportivo.php"    class="btn btn-emi-outline-blanco">DEPORTIVO PERSONALIZADO</a>
      <a href="<?= $baseUrl ?>/modulo-01-catalogo/multicam.php"     class="btn btn-emi-outline-blanco">UNIFORME MULTICAM</a>
    </div>
  </div>
</section>

<script>
/* Cargar productos destacados desde la API */
document.addEventListener('DOMContentLoaded', async () => {
  try {
    const res = await fetch('/tienda-emi/modulo-04-inventario/api/listar_productos.php?destacados=1&limit=8');
    const data = await res.json();
    const grid = document.getElementById('destacados-grid');

    if (!data.productos || data.productos.length === 0) {
      grid.innerHTML = '<div class="col-12 text-center text-muted py-4">No hay productos disponibles.</div>';
      return;
    }

    grid.innerHTML = data.productos.map(p => `
      <div class="col-lg-3 col-md-4 col-6">
        <div class="product-card card h-100">
          <img src="/tienda-emi/shared/img/${p.imagen || ''}"
               onerror="this.src='https://placehold.co/400x400/002D62/FFFFFF?text=${encodeURIComponent(p.nombre)}'"
               class="card-img-top" alt="${p.nombre}" style="height:180px; object-fit:cover;">
          <div class="card-body d-flex flex-column">
            <small class="text-muted mb-1" style="font-size:0.65rem; text-transform:uppercase; letter-spacing:0.05em;">
              ${p.subcategoria || p.categoria}
            </small>
            <h6 class="card-title mb-2" style="font-size:0.82rem; font-weight:700; line-height:1.3;">${p.nombre}</h6>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="product-price">Bs. ${parseFloat(p.precio).toFixed(2)}</span>
              <a href="/tienda-emi/modulo-01-catalogo/tienda.php?tab=uniformes" class="btn btn-emi-azul btn-sm">VER</a>
            </div>
          </div>
        </div>
      </div>
    `).join('');
  } catch (e) {
    document.getElementById('destacados-grid').innerHTML =
      '<div class="col-12 text-center text-muted py-4">No se pudieron cargar los productos.</div>';
  }
});
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
