<?php
require __DIR__ . '/../src/bootstrap.php';
requiere_login();
$pdo = db();

$t = $pdo->query("SELECT
    (SELECT COUNT(*) FROM servidores) AS servidores,
    (SELECT COUNT(*) FROM vulnerabilidades) AS total,
    (SELECT COUNT(*) FROM vulnerabilidades WHERE estado <> 'resuelta') AS pendientes,
    (SELECT COUNT(*) FROM vulnerabilidades WHERE gravedad = 'critica' AND estado <> 'resuelta') AS criticas")->fetch();

$porGravedad = ['baja' => 0, 'media' => 0, 'alta' => 0, 'critica' => 0];
foreach ($pdo->query("SELECT gravedad, COUNT(*) AS n FROM vulnerabilidades
                      WHERE estado <> 'resuelta' GROUP BY gravedad") as $f) {
    $porGravedad[$f['gravedad']] = (int)$f['n'];
}

$top = $pdo->query("SELECT v.cve, v.gravedad, v.estado, s.nombre AS servidor, c.puntuacion
    FROM vulnerabilidades v
    JOIN servidores s ON s.id = v.servidor_id
    LEFT JOIN cves_cache c ON c.cve = v.cve
    WHERE v.estado <> 'resuelta'
    ORDER BY FIELD(v.gravedad, 'critica', 'alta', 'media', 'baja'), c.puntuacion DESC
    LIMIT 5")->fetchAll();

$dam = dam_get('/vulnerabilidades');
$titulo = 'Cuadro de mando';
require RAIZ . '/src/vistas/cabecera.php';
?>
<main>
  <h1>Cuadro de mando</h1>
  <section class="tarjetas">
    <div><span><?= (int)$t['servidores'] ?></span>Servidores vigilados</div>
    <div><span><?= (int)$t['total'] ?></span>Vulnerabilidades</div>
    <div><span><?= (int)$t['pendientes'] ?></span>Sin resolver</div>
    <div class="g-critica"><span><?= (int)$t['criticas'] ?></span>Críticas sin resolver</div>
  </section>

  <section>
    <h2>Sin resolver por gravedad</h2>
    <canvas id="grafico" data-valores="<?= e(json_encode($porGravedad)) ?>"></canvas>
  </section>

  <section>
    <h2>Prioridades</h2>
    <div class="tabla"><table>
      <thead><tr><th>CVE</th><th>Servidor</th><th>Gravedad</th><th>Estado</th><th>CVSS</th></tr></thead>
      <tbody>
      <?php foreach ($top as $v): ?>
        <tr>
          <td><a href="cve.php?id=<?= e($v['cve']) ?>"><?= e($v['cve']) ?></a></td>
          <td><?= e($v['servidor']) ?></td>
          <td class="g-<?= e($v['gravedad']) ?>"><?= e($v['gravedad']) ?></td>
          <td><?= e($v['estado']) ?></td>
          <td><?= e($v['puntuacion'] ?? '—') ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </section>

  <section>
    <h2>Datos de VulnFollowUp (API de DAM)</h2>
    <?php if (!$dam['ok']): ?>
      <p class="aviso error"><?= e($dam['aviso']) ?></p>
    <?php else: ?>
      <?= tabla_generica($dam['datos']) ?>
    <?php endif; ?>
  </section>
</main>
<?php require RAIZ . '/src/vistas/pie.php'; ?>
