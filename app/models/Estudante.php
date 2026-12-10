<?php

class Estudante
{
    const ETAPAS_ENSINO = ['Ensino Fundamental', 'Ensino Médio', 'Ensino Técnico', 'Outra'];
    const CAMPOS = [
        'nome',
        'nascimento',
        'matricula',
        'unidade',
        'etapa_ensino',
        'turma',
        'turno',
        'responsavel',
        'contato',
        'composicao_familiar',
        'historico_previo',
        'apoio',
        'acessibilidade',
    ];
    private static function valores($d)
    {
        return array_map(fn($k) => $d[$k], self::CAMPOS);
    }

    static function todos($q = '')
    {
        $s = Database::pdo()->prepare('SELECT * FROM estudantes WHERE nome LIKE ? ORDER BY nome');
        $s->execute(["%$q%"]);
        return $s->fetchAll();
    }

    static function achar($id)
    {
        $s = Database::pdo()->prepare('SELECT * FROM estudantes WHERE id=?');
        $s->execute([$id]);
        return $s->fetch();
    }

    static function criar($d)
    {
        $c = self::CAMPOS;
        $s = Database::pdo()->prepare(
            'INSERT INTO estudantes(' .
                implode(',', $c) .
                ') VALUES(' .
                implode(',', array_fill(0, count($c), '?')) .
                ')',
        );
        $s->execute(self::valores($d));
        return Database::pdo()->lastInsertId();
    }

    static function atualizar($id, $d)
    {
        $s = Database::pdo()->prepare(
            'UPDATE estudantes SET ' . implode('=?,', self::CAMPOS) . '=? WHERE id=?',
        );
        $s->execute([...self::valores($d), $id]);
    }

    static function excluir($id)
    {
        Database::pdo()
            ->prepare('DELETE FROM estudantes WHERE id=?')
            ->execute([$id]);
    }
}
