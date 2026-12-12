<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo ?? 'Panel') ?> · VulnServer</title>
<link rel="stylesheet" href="css/estilo.css">
<script src="js/vendor/chart.umd.js" defer></script>
<script src="js/app.js" defer></script>
</head>
<body>
<?php if (usuario()): ?>
<header class="barra">
  <a class="marca" href="index.php">VulnServer</a>
  <button class="menu-boton" type="button" aria-expanded="false" aria-controls="menu">Menú</button>
  <nav id="menu">
    <a href="index.php">Cuadro de mando</a>
    <a href="servidores.php">Servidores</a>
    <a href="vulnerabilidades.php">Vulnerabilidades</a>
    <form method="post" action="logout.php"><?= csrf_campo() ?>
      <button>Salir (<?= e(usuario()['nombre']) ?>, <?= e(usuario()['rol']) ?>)</button>
    </form>
  </nav>
</header>
<?php endif; ?>
<?php if (!empty($_SESSION['flash'])): ?>
  <p class="aviso"><?= e($_SESSION['flash']) ?></p>
  <?php unset($_SESSION['flash']); ?>
<?php endif; ?>
