<?php

class Encaminhamento
{
    private static function run($sql, $p = [])
    {
        $s = Database::pdo()->prepare($sql);
        $s->execute($p);
        return $s;
    }
    // Encaminhamentos de um estudante, agrupados por atendimento
    static function porEstudante($id)
    {
        $g = [];
        foreach (
            self::run(
                'SELECT e.* FROM encaminhamentos e JOIN atendimentos a ON a.id=e.atendimento_id WHERE a.estudante_id=? ORDER BY e.id',
                [$id],
            )->fetchAll()
            as $r
        ) {
            $g[$r['atendimento_id']][] = $r;
        }
        return $g;
    }

    static function achar($id)
    {
        return self::run('SELECT * FROM encaminhamentos WHERE id=?', [$id])->fetch();
    }

    static function criar($atend, $destino, $desc, $resp, $prazo)
    {
        self::run(
            'INSERT INTO encaminhamentos(atendimento_id,destino,descricao,responsavel,prazo) VALUES(?,?,?,?,?)',
            [$atend, $destino ?: null, $desc, $resp ?: null, $prazo ?: null],
        );
    }

    static function concluir($id)
    {
        self::run(
            "UPDATE encaminhamentos SET status='concluido',concluido_em=NOW() WHERE id=? AND status='pendente'",
            [$id],
        );
    }

    static function pendentes()
    {
        return self::run(
            "SELECT e.*,est.nome estudante FROM encaminhamentos e JOIN atendimentos a ON a.id=e.atendimento_id JOIN estudantes est ON est.id=a.estudante_id WHERE e.status='pendente' ORDER BY e.prazo IS NULL,e.prazo",
        )->fetchAll();
    }
}
