<?php
require __DIR__ . '/../src/bootstrap.php';
if (usuario()) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_comprobar();
    $nombre = trim((string)($_POST['usuario'] ?? ''));
    $clave  = (string)($_POST['clave'] ?? '');
    $st = db()->prepare('SELECT id, usuario, password_hash, rol FROM usuarios WHERE usuario = ?');
    $st->execute([$nombre]);
    $u = $st->fetch();
    if ($u && password_verify($clave, $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = ['id' => (int)$u['id'], 'nombre' => $u['usuario'], 'rol' => $u['rol']];
        header('Location: index.php');
        exit;
    }
    registrar_login_fallido();
    $error = 'Usuario o contraseña incorrectos.';
}
$titulo = 'Entrar';
require RAIZ . '/src/vistas/cabecera.php';
?>
<main class="login">
  <h1>VulnServer</h1>
  <?php if ($error): ?><p class="aviso error"><?= e($error) ?></p><?php endif; ?>
  <form method="post" action="login.php">
    <?= csrf_campo() ?>
    <label>Usuario <input name="usuario" required maxlength="50" autocomplete="username"></label>
    <label>Contraseña <input type="password" name="clave" required autocomplete="current-password"></label>
    <button>Entrar</button>
  </form>
</main>
<?php require RAIZ . '/src/vistas/pie.php'; ?>
