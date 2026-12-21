<?php
require __DIR__ . '/../src/bootstrap.php';
requiere_login();
$pdo = db();
const GRAVEDADES = ['baja', 'media', 'alta', 'critica'];
const ESTADOS    = ['abierta', 'en_proceso', 'resuelta'];
$errores = [];

function opciones(array $valores, $elegido, bool $conTodos = false): string {
    $html = $conTodos ? '<option value="">Todos</option>' : '';
    foreach ($valores as $valor => $texto) {
        $sel = ((string)$valor === (string)$elegido) ? ' selected' : '';
        $html .= '<option value="' . e($valor) . '"' . $sel . '>' . e($texto) . '</option>';
    }
    return $html;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_comprobar();
    $accion = (string)($_POST['accion'] ?? '');
    $id     = (int)($_POST['id'] ?? 0);
    try {
        if ($accion === 'borrar') {
            requiere_admin();
            $pdo->prepare('DELETE FROM vulnerabilidades WHERE id = ?')->execute([$id]);
            redirigir('vulnerabilidades.php', 'Vulnerabilidad borrada.');
        }
        $servidor = (int)($_POST['servidor_id'] ?? 0);
        $cve      = strtoupper(trim((string)($_POST['cve'] ?? '')));
        $gravedad = (string)($_POST['gravedad'] ?? '');
        $estado   = (string)($_POST['estado'] ?? '');
        if (!preg_match('/^CVE-\d{4}-\d{4,}$/', $cve)) { $errores[] = 'El CVE debe tener el formato CVE-AAAA-NNNN.'; }
        if (!in_array($gravedad, GRAVEDADES, true))    { $errores[] = 'Gravedad no válida.'; }
        if (!in_array($estado, ESTADOS, true))         { $errores[] = 'Estado no válido.'; }
        if (!$errores && $accion === 'crear') {
            $pdo->prepare('INSERT INTO vulnerabilidades (servidor_id, cve, gravedad, estado) VALUES (?, ?, ?, ?)')
                ->execute([$servidor, $cve, $gravedad, $estado]);
            redirigir('vulnerabilidades.php', "$cve añadida.");
        }
        if (!$errores && $accion === 'editar') {
            $pdo->prepare('UPDATE vulnerabilidades SET servidor_id = ?, cve = ?, gravedad = ?, estado = ? WHERE id = ?')
                ->execute([$servidor, $cve, $gravedad, $estado, $id]);
            redirigir('vulnerabilidades.php', "$cve actualizada.");
        }
    } catch (PDOException $ex) {
        $errores[] = match ((int)($ex->errorInfo[1] ?? 0)) {
            1062    => 'Ese CVE ya está registrado en ese servidor.',
            1452    => 'El servidor elegido no existe.',
            3819, 4025 => 'El CVE no cumple el formato que exige la base de datos.',
            default => 'No se ha podido guardar. Revisa los datos.',
        };
    }
}

$f = [
    'servidor' => (int)($_GET['servidor'] ?? 0),
    'gravedad' => in_array($_GET['gravedad'] ?? '', GRAVEDADES, true) ? $_GET['gravedad'] : '',
    'estado'   => in_array($_GET['estado'] ?? '', ESTADOS, true) ? $_GET['estado'] : '',
    'cve'      => strtoupper(trim((string)($_GET['cve'] ?? ''))),
];
$where = []; $params = [];
if ($f['servidor'])        { $where[] = 'v.servidor_id = ?'; $params[] = $f['servidor']; }
if ($f['gravedad'] !== '') { $where[] = 'v.gravedad = ?';    $params[] = $f['gravedad']; }
if ($f['estado'] !== '')   { $where[] = 'v.estado = ?';      $params[] = $f['estado']; }
if ($f['cve'] !== '')      { $where[] = 'v.cve LIKE ?';      $params[] = '%' . $f['cve'] . '%'; }

$sql = "SELECT v.id, v.cve, v.gravedad, v.estado, s.nombre AS servidor, c.puntuacion
        FROM vulnerabilidades v
        JOIN servidores s ON s.id = v.servidor_id
        LEFT JOIN cves_cache c ON c.cve = v.cve"
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
     . " ORDER BY FIELD(v.gravedad, 'critica', 'alta', 'media', 'baja'), s.nombre";
$st = $pdo->prepare($sql);
$st->execute($params);
$lista = $st->fetchAll();

$editar = null;
if (isset($_GET['editar'])) {
    $s2 = $pdo->prepare('SELECT * FROM vulnerabilidades WHERE id = ?');
    $s2->execute([(int)$_GET['editar']]);
    $editar = $s2->fetch() ?: null;
}
$mapaServ = array_column($pdo->query('SELECT id, nombre FROM servidores ORDER BY nombre')->fetchAll(), 'nombre', 'id');
$mapaGrav = array_combine(GRAVEDADES, GRAVEDADES);
$mapaEst  = array_combine(ESTADOS, ESTADOS);
$titulo = 'Vulnerabilidades';
require RAIZ . '/src/vistas/cabecera.php';
?>
<main>
  <h1>Vulnerabilidades</h1>
  <?php foreach ($errores as $err): ?><p class="aviso error"><?= e($err) ?></p><?php endforeach; ?>

  <form method="get" class="filtros">
    <label>Servidor <select name="servidor"><?= opciones($mapaServ, $f['servidor'] ?: '', true) ?></select></label>
    <label>Gravedad <select name="gravedad"><?= opciones($mapaGrav, $f['gravedad'], true) ?></select></label>
    <label>Estado <select name="estado"><?= opciones($mapaEst, $f['estado'], true) ?></select></label>
    <label>CVE <input name="cve" value="<?= e($f['cve']) ?>" placeholder="2021-44"></label>
    <button>Filtrar</button> <a href="vulnerabilidades.php">Quitar filtros</a>
  </form>

  <h2><?= $editar ? 'Editar ' . e($editar['cve']) : 'Añadir vulnerabilidad' ?></h2>
  <form method="post" action="vulnerabilidades.php" class="ficha">
    <?= csrf_campo() ?>
    <input type="hidden" name="accion" value="<?= $editar ? 'editar' : 'crear' ?>">
    <input type="hidden" name="id" value="<?= (int)($editar['id'] ?? 0) ?>">
    <label>Servidor <select name="servidor_id" required><?= opciones($mapaServ, $editar['servidor_id'] ?? '') ?></select></label>
    <label>CVE <input name="cve" required pattern="CVE-\d{4}-\d{4,}" value="<?= e($editar['cve'] ?? '') ?>" placeholder="CVE-2021-44228"></label>
    <label>Gravedad <select name="gravedad"><?= opciones($mapaGrav, $editar['gravedad'] ?? 'media') ?></select></label>
    <label>Estado <select name="estado"><?= opciones($mapaEst, $editar['estado'] ?? 'abierta') ?></select></label>
    <button><?= $editar ? 'Guardar' : 'Añadir' ?></button>
  </form>

  <p><?= count($lista) ?> resultados</p>
  <div class="tabla"><table>
    <thead><tr><th>CVE</th><th>Servidor</th><th>Gravedad</th><th>Estado</th><th>CVSS</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php foreach ($lista as $v): ?>
      <tr>
        <td><a href="cve.php?id=<?= e($v['cve']) ?>"><?= e($v['cve']) ?></a></td>
        <td><?= e($v['servidor']) ?></td>
        <td class="g-<?= e($v['gravedad']) ?>"><?= e($v['gravedad']) ?></td>
        <td><?= e($v['estado']) ?></td>
        <td><?= e($v['puntuacion'] ?? '—') ?></td>
        <td class="acciones">
          <a href="vulnerabilidades.php?editar=<?= (int)$v['id'] ?>">Editar</a>
          <?php if (es_admin()): ?>
          <form method="post" action="vulnerabilidades.php" data-confirmar="¿Borrar <?= e($v['cve']) ?> de <?= e($v['servidor']) ?>?">
            <?= csrf_campo() ?>
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
            <button class="peligro">Borrar</button>
          </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</main>
<?php require RAIZ . '/src/vistas/pie.php'; ?>
