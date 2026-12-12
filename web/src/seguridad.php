<?php
// Sesión, CSRF, escape de HTML, control de acceso y log de logins fallidos

function iniciar_sesion(): void {
    session_name('VSSESSID');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/',
        'secure' => true, 'httponly' => true, 'samesite' => 'Strict',
    ]);
    ini_set('session.use_strict_mode', '1');
    session_start();
    if (isset($_SESSION['ultimo']) && time() - $_SESSION['ultimo'] > 1800) {  // 30 min
        $_SESSION = [];
        session_regenerate_id(true);
    }
    $_SESSION['ultimo'] = time();
}

function cabeceras_seguridad(): void {
    // HSTS, nosniff y X-Frame-Options los pone Nginx (SAD)
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
}

function e($texto): string {   // evita XSS
    return htmlspecialchars((string)($texto ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_campo(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_comprobar(): void {
    if (!hash_equals(csrf_token(), (string)($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Solicitud no válida (token CSRF).');
    }
}

function usuario(): ?array { return $_SESSION['usuario'] ?? null; }
function es_admin(): bool  { return (usuario()['rol'] ?? '') === 'admin'; }
function requiere_login(): void { if (!usuario()) { header('Location: login.php'); exit; } }
function requiere_admin(): void {
    requiere_login();
    if (!es_admin()) { http_response_code(403); exit('Solo un administrador puede hacer esto.'); }
}

function redirigir(string $url, string $mensaje = ''): never {
    if ($mensaje !== '') { $_SESSION['flash'] = $mensaje; }
    header('Location: ' . $url);
    exit;
}

// Formato acordado: 2026-12-08 16:40:00 LOGIN_FAIL ip=192.168.1.50
function registrar_login_fallido(): void {
    $linea = date('Y-m-d H:i:s') . ' LOGIN_FAIL ip=' . ($_SERVER['REMOTE_ADDR'] ?? '-') . "\n";
    if (@file_put_contents(config()['login_log'], $linea, FILE_APPEND | LOCK_EX) === false) {
        error_log('VulnServer: no se puede escribir en ' . config()['login_log']);
    }
}
