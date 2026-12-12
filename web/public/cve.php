<?php
require __DIR__ . '/../src/bootstrap.php';
requiere_login();
$cve    = strtoupper(trim((string)($_GET['id'] ?? '')));
$forzar = isset($_GET['forzar']);
try {
    $r = cve_consultar($cve, $forzar);
} catch (InvalidArgumentException $ex) {
    http_response_code(400);
    $r = ['datos' => null, 'origen' => null, 'aviso' => $ex->getMessage()];
}
$st = db()->prepare('SELECT s.nombre, s.ip, v.gravedad, v.estado FROM vulnerabilidades v
                     JOIN servidores s ON s.id = v.servidor_id WHERE v.cve = ? ORDER BY s.nombre');
$st->execute([$cve]);
$afectados = $st->fetchAll();
$titulo = $cve;
require RAIZ . '/src/vistas/cabecera.php';
?>
<main>
  <h1><?= e($cve) ?></h1>
  <?php if ($r['aviso']): ?><p class="aviso error"><?= e($r['aviso']) ?></p><?php endif; ?>
  <?php if ($r['datos']): ?>
    <p><strong>CVSS:</strong> <?= e($r['datos']['puntuacion'] ?? 'sin dato') ?> ·
       <strong>Origen:</strong> <?= $r['origen'] === 'nvd' ? 'NVD en directo' : 'caché del ' . e($r['datos']['consultado_en']) ?></p>
    <p><?= e($r['datos']['descripcion']) ?></p>
  <?php endif; ?>
  <p><a href="cve.php?id=<?= e($cve) ?>&amp;forzar=1">Actualizar desde el NVD</a> ·
     <a href="https://nvd.nist.gov/vuln/detail/<?= e($cve) ?>" target="_blank" rel="noopener">Ver en la web del NVD</a></p>
  <h2>Servidores afectados</h2>
  <div class="tabla"><table>
    <thead><tr><th>Servidor</th><th>IP</th><th>Gravedad</th><th>Estado</th></tr></thead>
    <tbody>
    <?php foreach ($afectados as $a): ?>
      <tr><td><?= e($a['nombre']) ?></td><td><?= e($a['ip']) ?></td>
          <td class="g-<?= e($a['gravedad']) ?>"><?= e($a['gravedad']) ?></td><td><?= e($a['estado']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</main>
<?php require RAIZ . '/src/vistas/pie.php'; ?>
