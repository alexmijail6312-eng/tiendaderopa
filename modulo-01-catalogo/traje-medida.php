<?php
$pageTitle = 'Traje a Medida — EMI';
$baseUrl   = '/tienda-emi';
$moduloCss = $baseUrl . '/modulo-01-catalogo/css/tienda.css';
require_once __DIR__ . '/../dashboard/header.php';

$exito = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $ci     = trim($_POST['ci'] ?? '');
    $pecho  = trim($_POST['pecho'] ?? '');
    $cintura= trim($_POST['cintura'] ?? '');
    $cadera = trim($_POST['cadera'] ?? '');
    $hombro = trim($_POST['hombro'] ?? '');
    $largo  = trim($_POST['largo'] ?? '');
    $tipo   = trim($_POST['tipo_traje'] ?? '');

    if (!$nombre || !$ci || !$pecho || !$tipo) {
        $error = 'Completa los campos obligatorios (*)';
    } else {
        $exito = 'Tu solicitud de traje a medida ha sido recibida. Un sastre institucional te contactará para agendar la toma de medidas.';
    }
}
?>

<section class="bg-emi-azul py-3">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0" style="font-size:0.7rem;">
        <li class="breadcrumb-item"><a href="<?= $baseUrl ?>/dashboard/index.php" class="text-white opacity-75">Inicio</a></li>
        <li class="breadcrumb-item"><a href="<?= $baseUrl ?>/modulo-01-catalogo/tienda.php" class="text-white opacity-75">Tienda</a></li>
        <li class="breadcrumb-item active text-white">Traje a Medida</li>
      </ol>
    </nav>
    <h1 class="text-white fw-black mt-1 mb-0" style="font-size:1.5rem; text-transform:uppercase; letter-spacing:0.08em;">
      Traje Institucional a Medida
    </h1>
  </div>
</section>

<main class="py-5">
<div class="container">
  <div class="row g-5 justify-content-center">
    <div class="col-lg-8">
      <h2 class="section-title mb-1">Formulario de Pedido</h2>
      <div class="section-divider"></div>
      <p class="text-muted mb-4" style="font-size:0.8rem;">
        Proporcionamos confección a medida para uniformes de gala, asistencia y trajes de salida. Tiempo de entrega: 10–15 días hábiles.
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

        <!-- Datos personales -->
        <div class="mb-4">
          <div class="form-section-title">1. Datos del Solicitante</div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nombre Completo *</label>
              <input type="text" name="nombre" class="form-control" required
                     value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">N° CI *</label>
              <input type="text" name="ci" class="form-control"
                     value="<?= htmlspecialchars($_POST['ci'] ?? '') ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Teléfono</label>
              <input type="tel" name="telefono" class="form-control" placeholder="+591 7..."
                     value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Grado / Cargo</label>
              <select name="grado" class="form-select">
                <option value="">—</option>
                <?php foreach (['Cadete 1°','Cadete 2°','Cadete 3°','Cadete 4°','Cadete 5°','Subteniente','Teniente','Capitán','Mayor','Personal Civil'] as $g): ?>
                <option value="<?= $g ?>" <?= ($_POST['grado'] ?? '') === $g ? 'selected' : '' ?>><?= $g ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Tipo de Traje *</label>
              <select name="tipo_traje" class="form-select" required>
                <option value="">Seleccionar</option>
                <option value="Asistencia Hombre" <?= ($_POST['tipo_traje'] ?? '') === 'Asistencia Hombre' ? 'selected' : '' ?>>Asistencia Hombre</option>
                <option value="Asistencia Dama"   <?= ($_POST['tipo_traje'] ?? '') === 'Asistencia Dama'   ? 'selected' : '' ?>>Asistencia Dama</option>
                <option value="Gala Completo"      <?= ($_POST['tipo_traje'] ?? '') === 'Gala Completo'     ? 'selected' : '' ?>>Gala Completo</option>
                <option value="Traje de Salida"    <?= ($_POST['tipo_traje'] ?? '') === 'Traje de Salida'   ? 'selected' : '' ?>>Traje de Salida</option>
                <option value="Lunes Completo"     <?= ($_POST['tipo_traje'] ?? '') === 'Lunes Completo'    ? 'selected' : '' ?>>Lunes Completo</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Urgencia</label>
              <select name="urgencia" class="form-select">
                <option value="Normal">Normal (10–15 días)</option>
                <option value="Urgente">Urgente (5–7 días, +20%)</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Medidas -->
        <div class="mb-4">
          <div class="form-section-title">2. Medidas (en centímetros)</div>
          <div class="alert" style="background:#fff3cd; border:none; border-left:4px solid #FFC72C; font-size:0.75rem; border-radius:0;">
            <i class="bi bi-info-circle me-2"></i>
            Si no conoces tus medidas exactas, déjalos en blanco. Un sastre las tomará en la tienda.
          </div>
          <div class="row g-3">
            <?php
            $medidas = [
              ['pecho',    'Pecho (cm) *',      '102'],
              ['cintura',  'Cintura (cm)',       '88'],
              ['cadera',   'Cadera (cm)',        '96'],
              ['hombro',   'Hombro (cm)',        '46'],
              ['largo_saco','Largo Saco (cm)',   '72'],
              ['manga',    'Manga (cm)',         '62'],
              ['tiro',     'Tiro (cm)',          '30'],
              ['largo_pan','Largo Pantalón (cm)','102'],
            ];
            foreach ($medidas as [$name, $label, $ph]): ?>
            <div class="col-md-3 col-6">
              <label class="form-label"><?= $label ?></label>
              <div class="input-group input-group-sm">
                <input type="number" name="<?= $name ?>" class="form-control" placeholder="<?= $ph ?>"
                       value="<?= htmlspecialchars($_POST[$name] ?? '') ?>" min="0" max="200">
                <span class="input-group-text" style="border-radius:0; font-size:0.7rem;">cm</span>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Observaciones -->
        <div class="mb-4">
          <div class="form-section-title">3. Detalles Adicionales</div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Tela preferida</label>
              <select name="tela" class="form-select">
                <option>Gabardina estándar (incluida)</option>
                <option>Gabardina premium (+Bs. 80)</option>
                <option>Lana fría (+Bs. 120)</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Método de pago preferido</label>
              <select name="metodo_pago" class="form-select">
                <option>Pago en Caja</option>
                <option>Transferencia</option>
                <option>Efectivo al Recoger</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Observaciones y Preferencias</label>
              <textarea name="observaciones" class="form-control" rows="3"
                        placeholder="Indicaciones especiales, parches adicionales, bordados..."><?= htmlspecialchars($_POST['observaciones'] ?? '') ?></textarea>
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
  </div>
</div>
</main>

<?php require_once __DIR__ . '/../dashboard/footer.php'; ?>
