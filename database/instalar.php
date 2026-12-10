<?php
// Uso (terminal): php database/instalar.php [senha_do_root]
// Cria o banco, as tabelas, os dados de teste e o usuário dedicado IntegraTech (que substitui o root no sistema).
if (PHP_SAPI !== 'cli') {
    exit('Execute pelo terminal.');
}
$cfg = require __DIR__ . '/../app/config.php';
try {
    $pdo = new PDO(
        'mysql:host=' . $cfg['host'] . ';port=' . $cfg['port'] . ';charset=utf8mb4',
        'root',
        $argv[1] ?? '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ],
    );
    $sql = preg_replace('/^--.*$/m', '', file_get_contents(__DIR__ . '/schema.sql'));
    foreach (preg_split('/;\s*\n/', $sql) as $q) {
        if (trim($q) !== '') {
            $pdo->exec($q);
        }
    }
    $u = $cfg['user'];
    $p = $cfg['pass'];
    $pdo->exec("CREATE USER IF NOT EXISTS '$u'@'localhost' IDENTIFIED BY '$p'");
    $pdo->exec("ALTER USER '$u'@'localhost' IDENTIFIED BY '$p'");
    $pdo->exec("GRANT ALL PRIVILEGES ON {$cfg['db']}.* TO '$u'@'localhost'");
    $pdo->exec('FLUSH PRIVILEGES');
    echo "OK! Banco '{$cfg['db']}' criado. Usuário MySQL: $u / Senha: $p\nInicie com: php -S localhost:8000 -t public\n";
} catch (PDOException $e) {
    echo 'Erro: ' . $e->getMessage() . "\nSe o root tiver senha: php database/instalar.php SENHA\n";
    exit(1);
}
