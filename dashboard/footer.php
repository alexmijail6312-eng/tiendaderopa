<?php /* footer.php — incluir en todas las páginas públicas */ ?>

<!-- ══════════════ FOOTER INSTITUCIONAL ══════════════ -->
<footer class="bg-emi-azul text-white mt-auto" style="padding-top:3rem; padding-bottom:1.5rem;">
  <div class="container">
    <div class="row g-4">

      <!-- Columna 1: Marca -->
      <div class="col-lg-3 col-md-6">
        <div class="d-flex align-items-center gap-2 mb-3">
          <img src="<?= $baseUrl ?? '/tienda-emi' ?>/shared/img/logo/escudo-emi-blanco.png"
               onerror="this.src='https://placehold.co/50x50/FFFFFF/002D62?text=EMI'"
               alt="EMI" width="50" height="50" style="object-fit:contain;">
          <div>
            <div style="font-size:0.6rem; opacity:0.7; letter-spacing:0.15em; text-transform:uppercase;">Tienda</div>
            <div style="font-size:0.95rem; font-weight:800; letter-spacing:0.05em; color:#FFC72C;">INSTITUCIONAL EMI</div>
          </div>
        </div>
        <p style="font-size:0.75rem; opacity:0.7; line-height:1.7;">
          Tienda oficial de la Escuela Militar de Ingeniería.<br>
          Uniformes, insignias y equipamiento reglamentario de alta calidad.
        </p>
      </div>

      <!-- Columna 2: Catálogo -->
      <div class="col-lg-2 col-md-6">
        <h6 style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:0.15em; color:#FFC72C; margin-bottom:1rem;">
          Catálogo
        </h6>
        <ul class="list-unstyled" style="font-size:0.75rem;">
          <li class="mb-2"><a href="<?= $baseUrl ?? '/tienda-emi' ?>/modulo-01-catalogo/tienda.php?tab=uniformes"
              class="text-white text-decoration-none opacity-75 hover-opacity">
              <i class="bi bi-chevron-right me-1" style="font-size:0.6rem;"></i>Uniformes Completos</a></li>
          <li class="mb-2"><a href="<?= $baseUrl ?? '/tienda-emi' ?>/modulo-01-catalogo/tienda.php?tab=insignias"
              class="text-white text-decoration-none opacity-75">
              <i class="bi bi-chevron-right me-1" style="font-size:0.6rem;"></i>Insignias y Distintivos</a></li>
          <li class="mb-2"><a href="<?= $baseUrl ?? '/tienda-emi' ?>/modulo-01-catalogo/tienda.php?tab=accesorios"
              class="text-white text-decoration-none opacity-75">
              <i class="bi bi-chevron-right me-1" style="font-size:0.6rem;"></i>Accesorios</a></li>
          <li class="mb-2"><a href="<?= $baseUrl ?? '/tienda-emi' ?>/modulo-01-catalogo/tienda.php?tab=insumos"
              class="text-white text-decoration-none opacity-75">
              <i class="bi bi-chevron-right me-1" style="font-size:0.6rem;"></i>Insumos</a></li>
          <li class="mb-2"><a href="<?= $baseUrl ?? '/tienda-emi' ?>/modulo-01-catalogo/multicam.php"
              class="text-white text-decoration-none opacity-75">
              <i class="bi bi-chevron-right me-1" style="font-size:0.6rem;"></i>Multicam / Táctico</a></li>
        </ul>
      </div>

      <!-- Columna 3: Pedidos especiales -->
      <div class="col-lg-2 col-md-6">
        <h6 style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:0.15em; color:#FFC72C; margin-bottom:1rem;">
          Pedidos Especiales
        </h6>
        <ul class="list-unstyled" style="font-size:0.75rem;">
          <li class="mb-2"><a href="<?= $baseUrl ?? '/tienda-emi' ?>/modulo-01-catalogo/deportivo.php"
              class="text-white text-decoration-none opacity-75">
              <i class="bi bi-chevron-right me-1" style="font-size:0.6rem;"></i>Uniforme Deportivo</a></li>
          <li class="mb-2"><a href="<?= $baseUrl ?? '/tienda-emi' ?>/modulo-01-catalogo/multicam.php"
              class="text-white text-decoration-none opacity-75">
              <i class="bi bi-chevron-right me-1" style="font-size:0.6rem;"></i>Uniforme Multicam</a></li>
          <li class="mb-2"><a href="<?= $baseUrl ?? '/tienda-emi' ?>/modulo-01-catalogo/traje-medida.php"
              class="text-white text-decoration-none opacity-75">
              <i class="bi bi-chevron-right me-1" style="font-size:0.6rem;"></i>Traje a Medida</a></li>
        </ul>
      </div>

      <!-- Columna 4: Métodos de pago -->
      <div class="col-lg-2 col-md-6">
        <h6 style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:0.15em; color:#FFC72C; margin-bottom:1rem;">
          Métodos de Pago
        </h6>
        <div class="d-flex flex-column gap-2" style="font-size:0.75rem; opacity:0.8;">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-cash-coin" style="font-size:1.1rem; color:#FFC72C;"></i>
            <span>Pago en Caja</span>
          </div>
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-qr-code-scan" style="font-size:1.1rem; color:#FFC72C;"></i>
            <span>Transferencia / QR</span>
          </div>
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-wallet2" style="font-size:1.1rem; color:#FFC72C;"></i>
            <span>Efectivo al Recoger</span>
          </div>
        </div>
      </div>

      <!-- Columna 5: Contacto -->
      <div class="col-lg-3 col-md-6">
        <h6 style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:0.15em; color:#FFC72C; margin-bottom:1rem;">
          Contacto
        </h6>
        <ul class="list-unstyled" style="font-size:0.75rem; opacity:0.8; line-height:2;">
          <li><i class="bi bi-geo-alt me-2" style="color:#FFC72C;"></i>Av. Arce N° 2022, Miraflores, La Paz</li>
          <li><i class="bi bi-telephone me-2" style="color:#FFC72C;"></i>(591) 2-2441210</li>
          <li><i class="bi bi-clock me-2" style="color:#FFC72C;"></i>Lun–Vie: 08:00 – 17:00</li>
          <li><i class="bi bi-envelope me-2" style="color:#FFC72C;"></i>tienda@emi.edu.bo</li>
        </ul>
      </div>

    </div>

    <!-- Divisor dorado -->
    <hr style="border-color: rgba(255,199,44,0.3); margin: 2rem 0 1rem;">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
      <small style="font-size:0.65rem; opacity:0.5; letter-spacing:0.05em;">
        © <?= date('Y') ?> Escuela Militar de Ingeniería · Todos los derechos reservados
      </small>
      <small style="font-size:0.65rem; opacity:0.5;">
        Sistema de Tienda Institucional v1.0
      </small>
    </div>
  </div>
</footer>

<!-- Toast container -->
<div id="toast-container"></div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Carrito storage compartido -->
<script src="<?= $baseUrl ?? '/tienda-emi' ?>/shared/js/carrito-storage.js"></script>
<!-- JS del módulo actual (si $moduloJs está definido) -->
<?php if (!empty($moduloJs)): ?>
<script src="<?= $moduloJs ?>"></script>
<?php endif; ?>
</body>
</html>
