<?php

class Log
{
    static function reg($a)
    {
        Database::pdo()
            ->prepare('INSERT INTO logs(usuario_id,acao) VALUES(?,?)')
            ->execute([$_SESSION['u']['id'] ?? null, $a]);
    }

    static function ultimos()
    {
        return Database::pdo()
            ->query(
                'SELECT l.acao,l.criado_em,u.nome FROM logs l LEFT JOIN usuarios u ON u.id=l.usuario_id ORDER BY l.id DESC LIMIT 30',
            )
            ->fetchAll();
    }
    // Histórico de alterações: guarda o valor antes e depois de cada campo modificado
    static function diff($tabela, $id, $antes, $depois, $ocultar = [])
    {
        $s = Database::pdo()->prepare(
            'INSERT INTO alteracoes(usuario_id,tabela,registro_id,campo,valor_antes,valor_depois) VALUES(?,?,?,?,?,?)',
        );
        foreach ($depois as $k => $novo) {
            $velho = (string) ($antes[$k] ?? '');
            $novo = (string) $novo;
            if ($velho === $novo) {
                continue;
            }
            $oculto = in_array($k, $ocultar);
            $s->execute([
                $_SESSION['u']['id'] ?? null,
                $tabela,
                $id,
                $k,
                $oculto ? '(oculto)' : $velho,
                $oculto ? '(alterado)' : $novo,
            ]);
        }
    }

    static function alteracoes()
    {
        return Database::pdo()
            ->query(
                'SELECT a.*,u.nome FROM alteracoes a LEFT JOIN usuarios u ON u.id=a.usuario_id ORDER BY a.id DESC LIMIT 40',
            )
            ->fetchAll();
    }
}
