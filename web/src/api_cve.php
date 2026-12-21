<?php
// NVD con caché: caché reciente -> NVD en directo -> caché antigua con aviso
function cve_consultar(string $cve, bool $forzar = false): array {
    if (!preg_match('/^CVE-\d{4}-\d{4,}$/', $cve)) {
        throw new InvalidArgumentException('El código no tiene el formato CVE-AAAA-NNNN.');
    }
    $c = config()['nvd'];
    $st = db()->prepare('SELECT cve, descripcion, puntuacion, consultado_en FROM cves_cache WHERE cve = ?');
    $st->execute([$cve]);
    $cache = $st->fetch() ?: null;

    if (!$forzar && $cache && strtotime($cache['consultado_en']) > time() - $c['cache_horas'] * 3600) {
        return ['datos' => $cache, 'origen' => 'cache', 'aviso' => null];
    }

    $cab = ['Accept: application/json'];
    if ($c['api_key'] !== '') { $cab[] = 'apiKey: ' . $c['api_key']; }
    $ch = curl_init($c['url'] . '?cveId=' . urlencode($cve));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 4,
        CURLOPT_TIMEOUT => $c['timeout'], CURLOPT_HTTPHEADER => $cab,
        CURLOPT_USERAGENT => 'VulnServer/1.0 (proyecto 2 ASIR)',
    ]);
    $cuerpo = curl_exec($ch);
    $codigo = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $fallo  = curl_error($ch);
    curl_close($ch);
    $json = ($cuerpo !== false && $codigo === 200) ? json_decode($cuerpo, true) : null;

    if (!is_array($json)) {
        $motivo = $fallo !== '' ? $fallo : "HTTP $codigo";
        return ['datos' => $cache, 'origen' => 'cache',
                'aviso' => "No se ha podido consultar el NVD ($motivo). " . ($cache
                    ? 'Se muestran los datos guardados el ' . $cache['consultado_en'] . '.'
                    : 'No hay datos guardados de este CVE.')];
    }
    $item = $json['vulnerabilities'][0]['cve'] ?? null;
    if ($item === null) {
        return ['datos' => $cache, 'origen' => 'cache', 'aviso' => 'El NVD no tiene ese CVE.'];
    }

    $descripcion = '';
    foreach ($item['descriptions'] ?? [] as $d) {
        if (($d['lang'] ?? '') === 'en') { $descripcion = $d['value']; break; }
    }
    $m = $item['metrics'] ?? [];
    $puntuacion = $m['cvssMetricV40'][0]['cvssData']['baseScore']
               ?? $m['cvssMetricV31'][0]['cvssData']['baseScore']
               ?? $m['cvssMetricV30'][0]['cvssData']['baseScore']
               ?? $m['cvssMetricV2'][0]['cvssData']['baseScore'] ?? null;

    db()->prepare('INSERT INTO cves_cache (cve, descripcion, puntuacion) VALUES (?, ?, ?)
                   ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion), puntuacion = VALUES(puntuacion),
                                           consultado_en = CURRENT_TIMESTAMP')
        ->execute([$cve, $descripcion, $puntuacion]);

    return ['datos' => ['cve' => $cve, 'descripcion' => $descripcion, 'puntuacion' => $puntuacion,
                        'consultado_en' => date('Y-m-d H:i:s')],
            'origen' => 'nvd', 'aviso' => null];
}
