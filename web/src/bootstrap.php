<?php
// Se incluye en la primera línea de cada página de public/
date_default_timezone_set('Europe/Madrid');
define('RAIZ', dirname(__DIR__));

function config(): array {
    static $c = null;
    return $c ??= require RAIZ . '/config/config.php';
}

require RAIZ . '/src/db.php';
require RAIZ . '/src/seguridad.php';
require RAIZ . '/src/api_cve.php';
require RAIZ . '/src/api_dam.php';

if (PHP_SAPI !== 'cli') {   // en la web; desde la terminal no hace falta
    iniciar_sesion();
    cabeceras_seguridad();
}
