<?php
$pageTitle = 'Carrito de Compras — EMI';
$baseUrl   = '/tienda-emi';
$moduloCss = $baseUrl . '/modulo-02-carrito/css/carrito.css';
require_once __DIR__ . '/../dashboard/header.php';
?>

<section class="bg-emi-azul py-3">
  <div class="container">
    <h1 class="text-white fw-black mb-0" style="font-size:1.4rem; text-transform:uppercase; letter-spacing:0.08em;">
      <i class="bi bi-cart3 me-2"></i>Carrito de Compras
    </h1>
  </div>
</section>

<main class="py-4">
<div class="container">
  <div class="row g-4">

    <!-- ── Columna carrito ── -->
    <div class="col-lg-8">

      <!-- Uniformes y Prendas -->
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 style="font-size:0.78rem; font-weight:800; text-transform:uppercase; letter-spacing:0.12em; color:#002D62; margin:0;">
          <i class="bi bi-person-badge me-1"></i>Uniformes y Prendas
        </h5>
        <span class="badge bg-emi-azul" id="count-uniformes">0</span>
      </div>
      <div id="lista-uniformes">
        <!-- JS renderiza aquí -->
      </div>

      <!-- Tus Complementos (acordeón colapsable) -->
      <div class="accordion complementos-accordion mt-3" id="accordionComplementos">
        <div class="accordion-item" style="border-radius:0; border:none;">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button"
                    data-bs-toggle="collapse" data-bs-target="#collapseComplementos">
              <i class="bi bi-bag me-2"></i>TUS COMPLEMENTOS
              <span class="badge bg-emi-oro ms-2 text-dark" id="count-complementos">0</span>
            </button>
          </h2>
          <div id="collapseComplementos" class="accordion-collapse collapse" data-bs-parent="#accordionComplementos">
            <div class="accordion-body p-0">
              <div id="lista-complementos" class="p-3">
                <!-- JS renderiza aquí -->
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Carrito vacío -->
      <div id="carrito-vacio" class="carrito-vacio d-none">
        <i class="bi bi-cart-x"></i>
        <h5>Tu carrito está vacío</h5>
        <p class="text-muted" style="font-size:0.8rem;">Agrega productos desde el catálogo para continuar.</p>
        <a href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php" class="btn btn-emi-azul mt-2">
          <i class="bi bi-shop me-2"></i>IR A LA TIENDA
        </a>
      </div>

    </div>

    <!-- ── Panel de resumen ── -->
    <div class="col-lg-4">
      <div class="resumen-panel">
        <h5 style="font-size:0.75rem; font-weight:800; text-transform:uppercase; letter-spacing:0.15em; color:#002D62; margin-bottom:1.25rem;">
          RESUMEN DEL PEDIDO
        </h5>

        <div id="resumen-items" class="mb-3"></div>

        <div class="subtotal-row">
          <span>Subtotal uniformes</span>
          <span id="subtotal-uniformes">Bs. 0.00</span>
        </div>
        <div class="subtotal-row">
          <span>Subtotal complementos</span>
          <span id="subtotal-complementos">Bs. 0.00</span>
        </div>
        <div class="subtotal-row total">
          <span>TOTAL</span>
          <span id="total-pedido">Bs. 0.00</span>
        </div>

        <!-- Método de pago -->
        <div class="mt-3 mb-3">
          <p style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:0.1em; color:#002D62; margin-bottom:0.75rem;">
            MÉTODO DE PAGO
          </p>

          <label class="metodo-pago-card selected" id="mp-caja">
            <input type="radio" name="metodo_pago" value="Caja" checked>
            <span class="pago-icono"><i class="bi bi-building"></i></span>
            <div>
              <strong style="font-size:0.78rem;">Pago en Caja</strong><br>
              <small class="text-muted" style="font-size:0.65rem;">Cancela directamente en la caja de la tienda.</small>
            </div>
          </label>

          <label class="metodo-pago-card" id="mp-transferencia">
            <input type="radio" name="metodo_pago" value="Transferencia">
            <span class="pago-icono"><i class="bi bi-qr-code-scan"></i></span>
            <div>
              <strong style="font-size:0.78rem;">Transferencia / QR</strong><br>
              <small class="text-muted" style="font-size:0.65rem;">Transferencia bancaria o pago por QR.</small>
            </div>
          </label>

          <label class="metodo-pago-card" id="mp-efectivo">
            <input type="radio" name="metodo_pago" value="Efectivo">
            <span class="pago-icono"><i class="bi bi-wallet2"></i></span>
            <div>
              <strong style="font-size:0.78rem;">Efectivo al Recoger</strong><br>
              <small class="text-muted" style="font-size:0.65rem;">Cancela cuando recojas tu pedido.</small>
            </div>
          </label>
        </div>

        <!-- Nombre del cliente -->
        <div class="mb-3">
          <label style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:#002D62;">
            Tu nombre (opcional)
          </label>
          <input type="text" id="nombre-cliente" class="form-control form-control-sm mt-1"
                 placeholder="Ej: Cadete Pérez Mamani">
        </div>

        <button id="btn-confirmar" class="btn btn-emi-azul w-100 py-2">
          CONFIRMAR PEDIDO <i class="bi bi-arrow-right ms-1"></i>
        </button>
        <a href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php" class="btn btn-emi-outline w-100 mt-2">
          <i class="bi bi-arrow-left me-1"></i>SEGUIR COMPRANDO
        </a>

        <div id="error-pago" class="alert alert-danger mt-2 d-none" style="font-size:0.75rem;"></div>
      </div>
    </div>

  </div>
</div>
</main>

<script src="<?= $baseUrl ?>/modulo-02-carrito/js/carrito.js"></script>
<?php require_once __DIR__ . '/../dashboard/footer.php'; ?>
