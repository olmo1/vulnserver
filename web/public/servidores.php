<?php
require __DIR__ . '/../src/bootstrap.php';
requiere_login();
$pdo = db();
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_comprobar();
    requiere_admin();
    $accion = (string)($_POST['accion'] ?? '');
    $id     = (int)($_POST['id'] ?? 0);
    $nombre = trim((string)($_POST['nombre'] ?? ''));
    $ip     = trim((string)($_POST['ip'] ?? ''));

    if ($accion === 'borrar') {   // ON DELETE CASCADE borra también sus vulnerabilidades
        $pdo->prepare('DELETE FROM servidores WHERE id = ?')->execute([$id]);
        redirigir('servidores.php', 'Servidor borrado junto con sus vulnerabilidades.');
    }
    if ($nombre === '' || mb_strlen($nombre) > 100) { $errores[] = 'El nombre es obligatorio (máximo 100 caracteres).'; }
    if (filter_var($ip, FILTER_VALIDATE_IP) === false) { $errores[] = 'La IP no es válida (IPv4 o IPv6).'; }
    if (!$errores && $accion === 'crear') {
        $pdo->prepare('INSERT INTO servidores (nombre, ip) VALUES (?, ?)')->execute([$nombre, $ip]);
        redirigir('servidores.php', 'Servidor añadido.');
    }
    if (!$errores && $accion === 'editar') {
        $pdo->prepare('UPDATE servidores SET nombre = ?, ip = ? WHERE id = ?')->execute([$nombre, $ip, $id]);
        redirigir('servidores.php', 'Servidor actualizado.');
    }
}

$editar = null;
if (es_admin() && isset($_GET['editar'])) {
    $st = $pdo->prepare('SELECT id, nombre, ip FROM servidores WHERE id = ?');
    $st->execute([(int)$_GET['editar']]);
    $editar = $st->fetch() ?: null;
}
$servidores = $pdo->query("SELECT s.id, s.nombre, s.ip, COUNT(v.id) AS total,
        COALESCE(SUM(v.estado <> 'resuelta'), 0) AS pendientes
    FROM servidores s LEFT JOIN vulnerabilidades v ON v.servidor_id = s.id
    GROUP BY s.id ORDER BY s.nombre")->fetchAll();

$titulo = 'Servidores';
require RAIZ . '/src/vistas/cabecera.php';
?>
<main>
  <h1>Servidores</h1>
  <?php foreach ($errores as $err): ?><p class="aviso error"><?= e($err) ?></p><?php endforeach; ?>

  <?php if (es_admin()): ?>
  <form method="post" class="ficha">
    <?= csrf_campo() ?>
    <input type="hidden" name="accion" value="<?= $editar ? 'editar' : 'crear' ?>">
    <input type="hidden" name="id" value="<?= (int)($editar['id'] ?? 0) ?>">
    <label>Nombre <input name="nombre" required maxlength="100" value="<?= e($editar['nombre'] ?? '') ?>"></label>
    <label>IP <input name="ip" required maxlength="45" value="<?= e($editar['ip'] ?? '') ?>"></label>
    <button><?= $editar ? 'Guardar cambios' : 'Añadir servidor' ?></button>
    <?php if ($editar): ?><a href="servidores.php">Cancelar</a><?php endif; ?>
  </form>
  <?php endif; ?>

  <div class="tabla"><table>
    <thead><tr><th>Nombre</th><th>IP</th><th>Vulnerabilidades</th><th>Sin resolver</th>
      <?php if (es_admin()): ?><th>Acciones</th><?php endif; ?></tr></thead>
    <tbody>
    <?php foreach ($servidores as $s): ?>
      <tr>
        <td><a href="vulnerabilidades.php?servidor=<?= (int)$s['id'] ?>"><?= e($s['nombre']) ?></a></td>
        <td><?= e($s['ip']) ?></td>
        <td><?= (int)$s['total'] ?></td>
        <td><?= (int)$s['pendientes'] ?></td>
        <?php if (es_admin()): ?>
        <td class="acciones">
          <a href="servidores.php?editar=<?= (int)$s['id'] ?>">Editar</a>
          <form method="post" action="servidores.php"
                data-confirmar="¿Borrar <?= e($s['nombre']) ?>? Se borrarán también sus <?= (int)$s['total'] ?> vulnerabilidades.">
            <?= csrf_campo() ?>
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
            <button class="peligro">Borrar</button>
          </form>
        </td>
        <?php endif; ?>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</main>
<?php require RAIZ . '/src/vistas/pie.php'; ?>
