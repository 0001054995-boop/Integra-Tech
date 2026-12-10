<?php
// Segurança da sessão e cabeçalhos HTTP
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']),
]);
session_start();
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store');

// Encerra a sessão após 30 minutos sem atividade
if (isset($_SESSION['ultimo_acesso']) && time() - $_SESSION['ultimo_acesso'] > 1800) {
    session_unset();
    session_destroy();
    session_start();
}
$_SESSION['ultimo_acesso'] = time();

require __DIR__ . '/../app/core/bootstrap.php';
require APP . '/core/Controller.php';

$r = explode('/', $_GET['r'] ?? 'dashboard');
$a = $r[1] ?? 'index';
if (!preg_match('/^[a-z]+$/i', $r[0] . $a)) {
    Controller::erro(404);
}
$c = ucfirst(strtolower($r[0])) . 'Controller';
$f = APP . "/controllers/$c.php";
if (!is_file($f)) {
    Controller::erro(404);
}
require $f;
$o = new $c();
if (!method_exists($o, $a) || !new ReflectionMethod($o, $a)->isPublic()) {
    Controller::erro(404);
}
try {
    $o->$a();
} catch (PDOException $x) {
    http_response_code(500);
    exit('Erro de banco de dados. Verifique app/config.php e o schema.sql.');
}
