<?php
$pageTitle = 'Uniforme Multicam / Táctico — EMI';
$baseUrl   = '/tienda-emi';
$moduloCss = $baseUrl . '/modulo-01-catalogo/css/tienda.css';
require_once __DIR__ . '/../dashboard/header.php';

$exito = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $campos = ['nombre','ci','grado','talla_saco','talla_pantalon','color_base','observaciones'];
    $datos = [];
    foreach ($campos as $c) $datos[$c] = trim($_POST[$c] ?? '');

    if (!$datos['nombre'] || !$datos['ci'] || !$datos['talla_saco']) {
        $error = 'Completa los campos obligatorios (*)';
    } else {
        /* Aquí se podría guardar en BD en una tabla "pedidos_especiales" */
        $exito = 'Solicitud enviada. Nos contactaremos con ' . htmlspecialchars($datos['nombre']) . ' a la brevedad.';
    }
}
?>

<section class="bg-emi-azul py-3">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0" style="font-size:0.7rem;">
        <li class="breadcrumb-item"><a href="<?= $baseUrl ?>/dashboard/index.php" class="text-white opacity-75">Inicio</a></li>
        <li class="breadcrumb-item"><a href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php" class="text-white opacity-75">Tienda</a></li>
        <li class="breadcrumb-item active text-white">Uniforme Multicam</li>
      </ol>
    </nav>
    <h1 class="text-white fw-black mt-1 mb-0" style="font-size:1.5rem; text-transform:uppercase; letter-spacing:0.08em;">
      Uniforme Multicam / Táctico
    </h1>
  </div>
</section>

<main class="py-5">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-7">

      <!-- Imagen referencial -->
      <div class="mb-4 text-center">
        <img src="<?= $baseUrl ?>/shared/img/hero/multicam.jpg"
             onerror="this.src='https://placehold.co/800x400/002D62/FFFFFF?text=Uniforme+Multicam+Táctico'"
             alt="Uniforme Multicam" class="img-fluid" style="max-height:260px; object-fit:cover; width:100%;">
      </div>

      <div class="mb-4">
        <h2 class="section-title mb-1">Solicitud de Pedido</h2>
        <div class="section-divider"></div>
        <p class="text-muted" style="font-size:0.8rem;">
          Completa el formulario para solicitar tu uniforme táctico Multicam. Un encargado confirmará disponibilidad y tiempo de entrega.
        </p>
      </div>

      <?php if ($exito): ?>
        <div class="alert alert-success" style="border-radius:0; border-left:4px solid #002D62;">
          <i class="bi bi-check-circle me-2"></i><?= $exito ?>
        </div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-danger" style="border-radius:0; border-left:4px solid #dc3545;">
          <i class="bi bi-exclamation-triangle me-2"></i><?= $error ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="form-pedido-especial" novalidate>

        <div class="mb-4">
          <div class="form-section-title">Datos del Solicitante</div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nombre Completo *</label>
              <input type="text" name="nombre" class="form-control" placeholder="Ej: Juan Pérez Mamani" required
                     value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">N° de CI *</label>
              <input type="text" name="ci" class="form-control" placeholder="Ej: 12345678"
                     value="<?= htmlspecialchars($_POST['ci'] ?? '') ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Grado / Año</label>
              <select name="grado" class="form-select">
                <option value="">—</option>
                <?php foreach (['Cadete 1°','Cadete 2°','Cadete 3°','Cadete 4°','Cadete 5°','Personal Docente','Administrativo'] as $g): ?>
                <option <?= ($_POST['grado'] ?? '') === $g ? 'selected' : '' ?>><?= $g ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>

        <div class="mb-4">
          <div class="form-section-title">Especificaciones del Uniforme</div>
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Talla Saco *</label>
              <select name="talla_saco" class="form-select" required>
                <option value="">Seleccionar</option>
                <?php foreach (['XS','S','M','L','XL','XXL'] as $t): ?>
                <option <?= ($_POST['talla_saco'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Talla Pantalón</label>
              <select name="talla_pantalon" class="form-select">
                <option value="">Seleccionar</option>
                <?php foreach (['28','30','32','34','36','38','40','42'] as $t): ?>
                <option <?= ($_POST['talla_pantalon'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Color Base</label>
              <select name="color_base" class="form-select">
                <option value="Multicam">Multicam (estándar)</option>
                <option value="Verde Olivo" <?= ($_POST['color_base'] ?? '') === 'Verde Olivo' ? 'selected' : '' ?>>Verde Olivo</option>
                <option value="Negro Táctico" <?= ($_POST['color_base'] ?? '') === 'Negro Táctico' ? 'selected' : '' ?>>Negro Táctico</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Observaciones / Medidas especiales</label>
              <textarea name="observaciones" class="form-control" rows="3"
                        placeholder="Ej: Pecho 102cm, largo especial, parches adicionales..."><?= htmlspecialchars($_POST['observaciones'] ?? '') ?></textarea>
            </div>
          </div>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-emi-azul px-5">
            <i class="bi bi-send me-2"></i>ENVIAR SOLICITUD
          </button>
          <a href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php" class="btn btn-emi-outline">VOLVER</a>
        </div>

      </form>

    </div>
  </div>
</div>
</main>

<?php require_once __DIR__ . '/../dashboard/footer.php'; ?>
