<?php
$pageTitle = 'Pedido Confirmado — EMI';
$baseUrl   = '/tienda-emi';
require_once __DIR__ . '/../shared/config/conexion.php';
require_once __DIR__ . '/../dashboard/header.php';

$pedidoId = (int)($_GET['id'] ?? 0);
$pedido   = null;
$detalle  = [];

if ($pedidoId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ?");
    $stmt->execute([$pedidoId]);
    $pedido = $stmt->fetch();

    if ($pedido) {
        $stmt2 = $pdo->prepare("
            SELECT dp.*, p.nombre, p.imagen
            FROM detalle_pedido dp
            JOIN productos p ON dp.producto_id = p.id
            WHERE dp.pedido_id = ?
        ");
        $stmt2->execute([$pedidoId]);
        $detalle = $stmt2->fetchAll();
    }
}
?>

<main class="py-5">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-7">

      <?php if (!$pedido): ?>
        <div class="text-center py-5">
          <i class="bi bi-exclamation-circle" style="font-size:3rem; color:#dee2e6;"></i>
          <h5 class="mt-3 text-muted">Pedido no encontrado</h5>
          <a href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php" class="btn btn-emi-azul mt-3">IR A LA TIENDA</a>
        </div>
      <?php else: ?>

        <!-- Checkmark animado -->
        <div class="text-center mb-5">
          <div class="d-inline-flex align-items-center justify-content-center"
               style="width:80px; height:80px; background:#002D62; border-radius:50%;">
            <i class="bi bi-check2 text-white" style="font-size:2.5rem;"></i>
          </div>
          <h2 class="mt-3 fw-black" style="color:#002D62; font-size:1.5rem; text-transform:uppercase; letter-spacing:0.05em;">
            ¡Pedido Confirmado!
          </h2>
          <p class="text-muted" style="font-size:0.85rem;">
            Tu pedido ha sido registrado. Preséntate en la tienda para recogerlo y realizar el pago.
          </p>
        </div>

        <!-- Tarjeta de resumen -->
        <div class="bg-emi-gris p-4 mb-4">
          <div class="row g-3 text-center">
            <div class="col-4">
              <div style="font-size:0.6rem; text-transform:uppercase; letter-spacing:0.1em; color:#6c757d;">N° Pedido</div>
              <div style="font-size:1.3rem; font-weight:900; color:#002D62;">#<?= str_pad($pedido['id'], 4, '0', STR_PAD_LEFT) ?></div>
            </div>
            <div class="col-4">
              <div style="font-size:0.6rem; text-transform:uppercase; letter-spacing:0.1em; color:#6c757d;">Fecha</div>
              <div style="font-size:0.85rem; font-weight:700; color:#002D62;">
                <?= date('d/m/Y H:i', strtotime($pedido['fecha'])) ?>
              </div>
            </div>
            <div class="col-4">
              <div style="font-size:0.6rem; text-transform:uppercase; letter-spacing:0.1em; color:#6c757d;">Total</div>
              <div style="font-size:1.3rem; font-weight:900; color:#002D62;">Bs. <?= number_format($pedido['total'], 2) ?></div>
            </div>
          </div>
        </div>

        <!-- Detalles del pago -->
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <span style="font-size:0.68rem; text-transform:uppercase; letter-spacing:0.08em; color:#6c757d;">Método de Pago:</span>
            <strong style="font-size:0.82rem; color:#002D62; margin-left:0.5rem;">
              <?= htmlspecialchars($pedido['metodo_pago']) ?>
            </strong>
          </div>
          <span class="badge" style="background:#002D62; font-size:0.7rem;">
            <?= htmlspecialchars($pedido['estado']) ?>
          </span>
        </div>

        <!-- Ítems del pedido -->
        <h6 style="font-size:0.72rem; font-weight:800; text-transform:uppercase; letter-spacing:0.12em; color:#002D62; margin-bottom:1rem;">
          DETALLE DEL PEDIDO
        </h6>
        <div class="border">
          <?php foreach ($detalle as $i => $item): ?>
          <div class="d-flex align-items-center gap-3 p-3 <?= $i > 0 ? 'border-top' : '' ?>">
            <img src="<?= $baseUrl ?>/shared/img/<?= htmlspecialchars($item['imagen'] ?? '') ?>"
                 onerror="this.src='https://placehold.co/60x60/002D62/FFFFFF?text=EMI'"
                 width="50" height="50" style="object-fit:cover;">
            <div class="flex-fill">
              <div style="font-size:0.82rem; font-weight:700;"><?= htmlspecialchars($item['nombre']) ?></div>
              <small class="text-muted" style="font-size:0.68rem;">
                <?= $item['talla'] ? 'Talla: ' . htmlspecialchars($item['talla']) . ' · ' : '' ?>
                <?= $item['texto_personalizado'] ? 'Apellido: ' . htmlspecialchars($item['texto_personalizado']) . ' · ' : '' ?>
                Cant: <?= $item['cantidad'] ?>
              </small>
            </div>
            <div style="font-size:0.88rem; font-weight:700; color:#002D62; white-space:nowrap;">
              Bs. <?= number_format($item['precio_unitario'] * $item['cantidad'], 2) ?>
            </div>
          </div>
          <?php endforeach; ?>
          <div class="d-flex justify-content-between align-items-center p-3 bg-emi-gris border-top">
            <strong style="font-size:0.8rem; text-transform:uppercase; letter-spacing:0.08em;">TOTAL</strong>
            <strong style="font-size:1rem; color:#002D62;">Bs. <?= number_format($pedido['total'], 2) ?></strong>
          </div>
        </div>

        <!-- Instrucciones -->
        <div class="mt-4 p-3 border-start border-4" style="border-color:#FFC72C !important; background:#fffbeb;">
          <h6 style="font-size:0.72rem; font-weight:800; text-transform:uppercase; letter-spacing:0.08em; color:#92400e; margin-bottom:0.5rem;">
            ¿QUÉ SIGUE?
          </h6>
          <ol style="font-size:0.78rem; color:#92400e; padding-left:1.2rem; margin:0; line-height:2;">
            <li>Guarda tu número de pedido: <strong>#<?= str_pad($pedido['id'], 4, '0', STR_PAD_LEFT) ?></strong></li>
            <li>Espera a que te avisemos cuando esté listo (estado: <em>Listo</em>).</li>
            <li>Preséntate en la tienda EMI con tu CI.</li>
            <?php if ($pedido['metodo_pago'] === 'Caja' || $pedido['metodo_pago'] === 'Efectivo'): ?>
            <li>Cancela <strong>Bs. <?= number_format($pedido['total'], 2) ?></strong> al recoger.</li>
            <?php else: ?>
            <li>Realiza la transferencia y trae el comprobante.</li>
            <?php endif; ?>
          </ol>
        </div>

        <!-- Botones -->
        <div class="d-flex gap-2 mt-4 flex-wrap">
          <a href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php" class="btn btn-emi-azul">
            <i class="bi bi-shop me-2"></i>SEGUIR COMPRANDO
          </a>
          <a href="<?= $baseUrl ?>/dashboard/index.php" class="btn btn-emi-outline">
            <i class="bi bi-house me-2"></i>INICIO
          </a>
          <button onclick="window.print()" class="btn btn-emi-outline">
            <i class="bi bi-printer me-2"></i>IMPRIMIR
          </button>
        </div>

      <?php endif; ?>
    </div>
  </div>
</div>
</main>

<?php require_once __DIR__ . '/../dashboard/footer.php'; ?>
