<?php
$pageTitle = 'Uniforme Deportivo Personalizado — EMI';
$baseUrl   = '/tienda-emi';
$moduloCss = $baseUrl . '/modulo-01-catalogo/css/tienda.css';
require_once __DIR__ . '/../dashboard/header.php';

$exito = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre     = trim($_POST['nombre'] ?? '');
    $ci         = trim($_POST['ci'] ?? '');
    $talla_cam  = trim($_POST['talla_camiseta'] ?? '');
    $talla_pan  = trim($_POST['talla_pantalon'] ?? '');

    if (!$nombre || !$ci || !$talla_cam || !$talla_pan) {
        $error = 'Completa todos los campos obligatorios (*)';
    } else {
        $exito = 'Solicitud recibida para ' . htmlspecialchars($nombre) . '. Te confirmaremos el tiempo de entrega.';
    }
}
?>

<section class="bg-emi-azul py-3">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0" style="font-size:0.7rem;">
        <li class="breadcrumb-item"><a href="<?= $baseUrl ?>/dashboard/index.php" class="text-white opacity-75">Inicio</a></li>
        <li class="breadcrumb-item"><a href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php" class="text-white opacity-75">Tienda</a></li>
        <li class="breadcrumb-item active text-white">Uniforme Deportivo</li>
      </ol>
    </nav>
    <h1 class="text-white fw-black mt-1 mb-0" style="font-size:1.5rem; text-transform:uppercase; letter-spacing:0.08em;">
      Uniforme Deportivo Personalizado
    </h1>
  </div>
</section>

<main class="py-5">
<div class="container">
  <div class="row g-5 justify-content-center">

    <!-- Formulario -->
    <div class="col-lg-7">
      <h2 class="section-title mb-1">Solicitar Uniforme Deportivo</h2>
      <div class="section-divider"></div>
      <p class="text-muted mb-4" style="font-size:0.8rem;">
        El uniforme deportivo incluye camiseta con escudo EMI bordado y pantalón corto institucional. Entrega en 5–7 días hábiles.
      </p>

      <?php if ($exito): ?>
        <div class="alert alert-success" style="border-radius:0; border-left:4px solid #002D62;">
          <i class="bi bi-check-circle me-2"></i><?= $exito ?>
        </div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-danger" style="border-radius:0;">
          <i class="bi bi-exclamation-triangle me-2"></i><?= $error ?>
        </div>
      <?php endif; ?>

      <form method="POST" novalidate>
        <div class="mb-4">
          <div class="form-section-title">Datos Personales</div>
          <div class="row g-3">
            <div class="col-md-7">
              <label class="form-label">Nombre Completo *</label>
              <input type="text" name="nombre" class="form-control" required
                     value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">N° CI *</label>
              <input type="text" name="ci" class="form-control"
                     value="<?= htmlspecialchars($_POST['ci'] ?? '') ?>">
            </div>
            <div class="col-md-2">
              <label class="form-label">Año</label>
              <select name="anio" class="form-select">
                <?php foreach (range(1,5) as $a): ?>
                <option><?= $a ?>°</option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>

        <div class="mb-4">
          <div class="form-section-title">Tallas</div>
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Camiseta *</label>
              <select name="talla_camiseta" class="form-select" required>
                <option value="">Seleccionar</option>
                <?php foreach (['XS','S','M','L','XL','XXL'] as $t): ?>
                <option value="<?= $t ?>" <?= ($_POST['talla_camiseta'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Pantalón corto *</label>
              <select name="talla_pantalon" class="form-select" required>
                <option value="">Seleccionar</option>
                <?php foreach (['XS','S','M','L','XL','XXL'] as $t): ?>
                <option value="<?= $t ?>" <?= ($_POST['talla_pantalon'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Color preferido</label>
              <select name="color" class="form-select">
                <option>Azul Institucional</option>
                <option>Blanco</option>
                <option>Negro</option>
              </select>
            </div>
          </div>
        </div>

        <div class="mb-4">
          <div class="form-section-title">Personalización</div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nombre a bordar (opcional)</label>
              <input type="text" name="nombre_bordado" class="form-control marbete-input"
                     placeholder="TU APELLIDO" maxlength="20"
                     value="<?= htmlspecialchars($_POST['nombre_bordado'] ?? '') ?>">
              <small class="text-muted" style="font-size:0.65rem;">Se bordará en la espalda de la camiseta (+Bs. 15)</small>
            </div>
            <div class="col-md-6">
              <label class="form-label">Número de identificación</label>
              <input type="text" name="numero_id" class="form-control"
                     placeholder="Ej: 2024-001"
                     value="<?= htmlspecialchars($_POST['numero_id'] ?? '') ?>">
              <small class="text-muted" style="font-size:0.65rem;">Número de la institución (si aplica)</small>
            </div>
            <div class="col-12">
              <label class="form-label">Observaciones</label>
              <textarea name="observaciones" class="form-control" rows="2"
                        placeholder="Indicaciones especiales..."><?= htmlspecialchars($_POST['observaciones'] ?? '') ?></textarea>
            </div>
          </div>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-emi-azul px-5">
            <i class="bi bi-send me-2"></i>ENVIAR SOLICITUD
          </button>
          <a href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php?tab=uniformes" class="btn btn-emi-outline">VOLVER</a>
        </div>
      </form>
    </div>

    <!-- Panel informativo -->
    <div class="col-lg-4">
      <div class="bg-emi-gris p-4">
        <h5 style="font-size:0.75rem; font-weight:800; text-transform:uppercase; letter-spacing:0.12em; color:#002D62; margin-bottom:1rem;">
          INCLUYE EN EL CONJUNTO
        </h5>
        <ul class="list-unstyled" style="font-size:0.8rem; line-height:2.2;">
          <li><i class="bi bi-check2 me-2 text-emi-azul"></i>Camiseta polo institucional</li>
          <li><i class="bi bi-check2 me-2 text-emi-azul"></i>Pantalón corto azul EMI</li>
          <li><i class="bi bi-check2 me-2 text-emi-azul"></i>Escudo bordado al frente</li>
          <li><i class="bi bi-check2 me-2 text-emi-azul"></i>Telas de alta durabilidad</li>
        </ul>
        <hr>
        <div class="text-center">
          <span style="font-size:0.65rem; text-transform:uppercase; letter-spacing:0.1em; color:#6c757d;">Precio base</span>
          <div class="product-price" style="font-size:1.6rem;">Bs. 220.00</div>
          <small class="text-muted" style="font-size:0.65rem;">+ bordado opcional Bs. 15</small>
        </div>
        <hr>
        <div style="font-size:0.72rem; color:#6c757d; line-height:1.7;">
          <i class="bi bi-clock me-1"></i><strong>Entrega:</strong> 5–7 días hábiles<br>
          <i class="bi bi-geo-alt me-1"></i><strong>Retiro:</strong> Tienda EMI, piso 1<br>
          <i class="bi bi-telephone me-1"></i>(591) 2-2441210
        </div>
      </div>
    </div>

  </div>
</div>
</main>

<?php require_once __DIR__ . '/../dashboard/footer.php'; ?>
