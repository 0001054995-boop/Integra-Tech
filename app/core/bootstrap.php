<?php
define('APP', dirname(__DIR__));
spl_autoload_register(function ($c) {
    foreach (['core', 'models'] as $d) {
        $f = APP . "/$d/$c.php";
        if (is_file($f)) {
            require $f;
        }
    }
});
function e($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}
function token()
{
    return $_SESSION['t'] ??= bin2hex(random_bytes(16));
}
function dt($d)
{
    return $d ? date('d/m/Y', strtotime($d)) : '—';
}
