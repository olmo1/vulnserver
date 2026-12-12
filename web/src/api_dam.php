<?php
// API VulnFollowUp de DAM (ahora la simulada de SAD en 127.0.0.1:8080)
function dam_get(string $ruta): array {
    $c = config()['dam'];
    $cab = ['Accept: application/json'];
    if ($c['token'] !== '') { $cab[] = 'Authorization: Bearer ' . $c['token']; }
    $ch = curl_init(rtrim($c['url'], '/') . $ruta);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 2,
        CURLOPT_TIMEOUT => $c['timeout'], CURLOPT_HTTPHEADER => $cab,
    ]);
    $cuerpo = curl_exec($ch);
    $codigo = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $json = $cuerpo !== false ? json_decode($cuerpo, true) : null;
    if ($codigo !== 200 || !is_array($json)) {
        return ['ok' => false, 'datos' => null,
                'aviso' => "La API de DAM no responde ahora mismo (código $codigo). El resto del panel funciona con normalidad."];
    }
    return ['ok' => true, 'datos' => $json, 'aviso' => null];
}

// Pinta una lista JSON como tabla sin conocer sus campos
function tabla_generica($datos): string {
    if (is_array($datos) && !array_is_list($datos)) {
        foreach ($datos as $v) { if (is_array($v) && array_is_list($v)) { $datos = $v; break; } }
    }
    if (!is_array($datos) || $datos === [] || !array_is_list($datos) || !is_array($datos[0])) {
        return '<pre>' . e(json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) . '</pre>';
    }
    $cols = array_keys($datos[0]);
    $html = '<div class="tabla"><table><thead><tr>';
    foreach ($cols as $col) { $html .= '<th>' . e($col) . '</th>'; }
    $html .= '</tr></thead><tbody>';
    foreach ($datos as $fila) {
        $html .= '<tr>';
        foreach ($cols as $col) {
            $v = $fila[$col] ?? '';
            $html .= '<td>' . e(is_scalar($v) ? $v : json_encode($v, JSON_UNESCAPED_UNICODE)) . '</td>';
        }
        $html .= '</tr>';
    }
    return $html . '</tbody></table></div>';
}
