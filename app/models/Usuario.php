<?php

class Usuario
{
    const PERFIS = [
        'admin' => 'Administrador',
        'psicologo' => 'Psicólogo',
        'assistente' => 'Assistente social',
        'gestor' => 'Gestor',
        'escolar' => 'Equipe escolar',
    ];
    const RELATORIOS = ['admin', 'psicologo', 'assistente', 'gestor'];
    static function senhaForte($s)
    {
        return strlen($s) >= 8 && preg_match('/[A-Za-z]/', $s) && preg_match('/\d/', $s);
    }
    private static function run($sql, $p = [])
    {
        $s = Database::pdo()->prepare($sql);
        $s->execute($p);
        return $s;
    }

    static function porLogin($l)
    {
        return self::run('SELECT * FROM usuarios WHERE login=?', [$l])->fetch();
    }

    static function achar($id)
    {
        return self::run('SELECT * FROM usuarios WHERE id=?', [$id])->fetch();
    }

    static function todos()
    {
        return Database::pdo()
            ->query('SELECT id,nome,login,perfil FROM usuarios ORDER BY nome')
            ->fetchAll();
    }

    static function criar($n, $l, $s, $p)
    {
        self::run('INSERT INTO usuarios(nome,login,senha,perfil) VALUES(?,?,?,?)', [
            $n,
            $l,
            password_hash($s, PASSWORD_DEFAULT),
            $p,
        ]);
    }

    static function trocarSenha($id, $s)
    {
        self::run('UPDATE usuarios SET senha=? WHERE id=?', [
            password_hash($s, PASSWORD_DEFAULT),
            $id,
        ]);
    }

    static function excluir($id)
    {
        self::run('DELETE FROM usuarios WHERE id=?', [$id]);
    }
    // Bloqueio contra tentativas de adivinhar a senha: 5 falhas por login (ou 30 por IP) em 10 minutos
    static function bloqueado($login, $ip)
    {
        $a = self::run(
            'SELECT COUNT(*) FROM login_tentativas WHERE login=? AND criado_em>DATE_SUB(NOW(),INTERVAL 10 MINUTE)',
            [$login],
        )->fetchColumn();
        $b = self::run(
            'SELECT COUNT(*) FROM login_tentativas WHERE ip=? AND criado_em>DATE_SUB(NOW(),INTERVAL 10 MINUTE)',
            [$ip],
        )->fetchColumn();
        return $a >= 5 || $b >= 30;
    }

    static function registrarFalha($login, $ip)
    {
        self::run('INSERT INTO login_tentativas(login,ip) VALUES(?,?)', [
            mb_substr($login, 0, 40),
            $ip,
        ]);
    }

    static function limparFalhas($login)
    {
        self::run('DELETE FROM login_tentativas WHERE login=?', [$login]);
    }
}
