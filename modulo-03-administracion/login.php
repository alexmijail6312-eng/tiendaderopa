<?php
session_start();
require_once __DIR__ . '/../shared/config/conexion.php';

/* Si ya está logueado, redirigir */
if (isset($_SESSION['rol'])) {
    header('Location: ' . ($_SESSION['rol'] === 'admin' ? 'panel.php' : '../dashboard/index.php'));
    exit;
}

$error    = '';
$intentos = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    /* Protección básica de longitud */
    if (strlen($usuario) > 50 || strlen($password) > 72) {
        $error = 'Datos inválidos.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        $stmt->execute([$usuario]);
        $user = $stmt->fetch();

        if ($user) {
            /* Verificar bloqueo */
            if ($user['bloqueado_hasta'] && strtotime($user['bloqueado_hasta']) > time()) {
                $minutos = ceil((strtotime($user['bloqueado_hasta']) - time()) / 60);
                $error = "Cuenta bloqueada. Intenta en $minutos minuto(s).";
            } elseif (password_verify($password, $user['password_hash'])) {
                /* Login exitoso */
                $pdo->prepare("UPDATE usuarios SET intentos_fallidos = 0, bloqueado_hasta = NULL WHERE id = ?")
                    ->execute([$user['id']]);

                session_regenerate_id(true);
                $_SESSION['usuario_id'] = $user['id'];
                $_SESSION['nombre']     = $user['nombre_completo'];
                $_SESSION['rol']        = $user['rol'];

                /* Recordarme: cookie de 7 días (solo guarda ID, no la sesión) */
                if (!empty($_POST['recordarme'])) {
                    $token = bin2hex(random_bytes(32));
                    setcookie('emi_remember', $token, time() + 7 * 86400, '/', '', false, true);
                }

                header('Location: ' . ($user['rol'] === 'admin' ? 'panel.php' : '../dashboard/index.php'));
                exit;
            } else {
                /* Contraseña incorrecta: incrementar intentos */
                $intentos = $user['intentos_fallidos'] + 1;
                $bloqueo  = $intentos >= 5 ? date('Y-m-d H:i:s', strtotime('+15 minutes')) : null;
                $pdo->prepare("UPDATE usuarios SET intentos_fallidos = ?, bloqueado_hasta = ? WHERE id = ?")
                    ->execute([$intentos, $bloqueo, $user['id']]);

                $restantes = max(0, 5 - $intentos);
                $error = $bloqueo
                    ? "Cuenta bloqueada 15 minutos por exceso de intentos."
                    : "Usuario o contraseña incorrectos." . ($restantes <= 2 ? " Te quedan $restantes intentos." : '');
            }
        } else {
            $error = "Usuario o contraseña incorrectos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Administrativo — EMI</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/tienda-emi/shared/css/theme.css">
  <link rel="stylesheet" href="/tienda-emi/modulo-03-administracion/css/admin.css">
</head>
<body>

<div class="login-page">
  <div class="login-overlay"></div>

  <div class="login-card">

    <!-- Escudo -->
    <div class="text-center mb-3">
      <img src="/tienda-emi/shared/img/logo/escudo-emi.png"
           onerror="this.src='https://placehold.co/80x80/002D62/FFC72C?text=EMI'"
           alt="EMI" width="80" height="80" style="object-fit:contain;">
    </div>

    <!-- Título -->
    <h1 style="font-size:0.9rem; font-weight:900; color:#002D62; text-transform:uppercase; letter-spacing:0.2em; text-align:center; margin-bottom:0.25rem;">
      PANEL ADMINISTRATIVO
    </h1>
    <p style="font-size:0.72rem; color:#6c757d; text-align:center; margin-bottom:0.75rem;">
      Escuela Militar de Ingeniería
    </p>

    <!-- Línea dorada -->
    <div class="login-title-divider mx-auto"></div>

    <!-- Error -->
    <?php if ($error): ?>
    <div class="login-error">
      <i class="bi bi-shield-exclamation me-1"></i><?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <!-- Formulario -->
    <form method="POST" novalidate>

      <!-- Usuario -->
      <div class="login-input-group">
        <i class="bi bi-person input-icon"></i>
        <input type="text"
               name="usuario"
               placeholder="Usuario"
               value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>"
               autocomplete="username"
               required>
      </div>

      <!-- Contraseña -->
      <div class="login-input-group">
        <i class="bi bi-lock input-icon"></i>
        <input type="password"
               name="password"
               id="passwordInput"
               placeholder="Contraseña"
               autocomplete="current-password"
               required>
        <button type="button" class="toggle-pass" id="togglePass" title="Mostrar/ocultar contraseña">
          <i class="bi bi-eye" id="toggleIcon"></i>
        </button>
      </div>

      <!-- Recordarme -->
      <div class="d-flex align-items-center justify-content-between mb-4" style="margin-top:-0.5rem;">
        <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
          <input type="checkbox" name="recordarme" style="accent-color:#002D62;">
          <span style="font-size:0.72rem; color:#6c757d;">Recordarme</span>
        </label>
      </div>

      <!-- Botón -->
      <button type="submit" class="btn btn-emi-azul w-100 py-2" style="font-size:0.78rem; letter-spacing:0.2em;">
        INGRESAR
      </button>

    </form>

    <!-- Volver -->
    <div class="text-center mt-3">
      <a href="/tienda-emi/dashboard/index.php"
         style="font-size:0.68rem; color:#6c757d; text-decoration:none;">
        <i class="bi bi-arrow-left me-1"></i>Volver al inicio
      </a>
    </div>

  </div><!-- /login-card -->
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('togglePass')?.addEventListener('click', () => {
  const input = document.getElementById('passwordInput');
  const icon  = document.getElementById('toggleIcon');
  if (input.type === 'password') {
    input.type = 'text';
    icon.className = 'bi bi-eye-slash';
  } else {
    input.type = 'password';
    icon.className = 'bi bi-eye';
  }
});
</script>
</body>
</html>
