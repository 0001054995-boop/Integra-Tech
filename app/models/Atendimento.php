<?php

class Atendimento
{
    const MODALIDADES = ['Presencial', 'Remoto', 'Visita domiciliar'];
    const ETAPAS = [
        'identificacao' => 'Identificação da demanda',
        'acolhimento' => 'Acolhimento inicial',
        'avaliacao' => 'Avaliação da situação',
        'responsaveis' => 'Definição dos responsáveis',
        'plano' => 'Plano de acompanhamento',
        'intervencao' => 'Intervenções',
        'encaminhamento' => 'Encaminhamento à rede',
        'monitoramento' => 'Monitoramento',
        'encerrado' => 'Encerrado',
    ];
    const CAT_SQL = '(SELECT GROUP_CONCAT(c.categoria SEPARATOR " | ") FROM atendimento_categorias c WHERE c.atendimento_id=a.id)';
    private static function run($sql, $p = [])
    {
        $s = Database::pdo()->prepare($sql);
        $s->execute($p);
        return $s;
    }

    static function porEstudante($id)
    {
        return self::run(
            'SELECT a.*,u.nome profissional,u.perfil profissional_perfil,' .
                self::CAT_SQL .
                ' categorias FROM atendimentos a JOIN usuarios u ON u.id=a.usuario_id WHERE a.estudante_id=? ORDER BY a.data_atendimento DESC,a.id DESC',
            [$id],
        )->fetchAll();
    }

    static function criar($d)
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        self::run(
            'INSERT INTO atendimentos(estudante_id,usuario_id,data_atendimento,modalidade,tipo_acao,descricao,responsavel,retorno,urgente) VALUES(?,?,?,?,?,?,?,?,?)',
            [
                $d['estudante_id'],
                $d['usuario_id'],
                $d['data'],
                $d['modalidade'],
                $d['tipo_acao'],
                $d['descricao'],
                $d['responsavel'] ?: null,
                $d['retorno'] ?: null,
                $d['urgente'],
            ],
        );
        $id = $pdo->lastInsertId();
        foreach ($d['categorias'] as $c) {
            self::run('INSERT INTO atendimento_categorias(atendimento_id,categoria) VALUES(?,?)', [
                $id,
                $c,
            ]);
        }
        $pdo->commit();
        return $id;
    }

    static function achar($id)
    {
        return self::run('SELECT * FROM atendimentos WHERE id=?', [$id])->fetch();
    }

    static function atualizar($id, $d)
    {
        self::run(
            'UPDATE atendimentos SET modalidade=?,tipo_acao=?,descricao=?,responsavel=?,retorno=? WHERE id=?',
            [
                $d['modalidade'],
                $d['tipo_acao'],
                $d['descricao'],
                $d['responsavel'] ?: null,
                $d['retorno'] ?: null,
                $id,
            ],
        );
    }
    // Continuidade: mantém o acompanhamento aberto, reinicia no plano e define novo retorno
    static function continuar($id, $retorno)
    {
        self::run(
            "UPDATE atendimentos SET etapa='plano',continuidade=1,retorno=?,status='aberto' WHERE id=? AND status='aberto'",
            [$retorno, $id],
        );
    }

    static function estudanteDe($id)
    {
        return self::run('SELECT estudante_id FROM atendimentos WHERE id=?', [$id])->fetchColumn();
    }

    static function avancar($id)
    {
        $k = array_keys(self::ETAPAS);
        $i = array_search(
            self::run('SELECT etapa FROM atendimentos WHERE id=?', [$id])->fetchColumn(),
            $k,
        );
        if ($i === false || $i >= count($k) - 1) {
            return;
        }
        $n = $k[$i + 1];
        self::run('UPDATE atendimentos SET etapa=?,status=? WHERE id=?', [
            $n,
            $n === 'encerrado' ? 'concluido' : 'aberto',
            $id,
        ]);
    }
    // Protocolo de urgência: salta direto para o encaminhamento, sem exigir as etapas administrativas
    static function imediato($id)
    {
        self::run(
            "UPDATE atendimentos SET etapa='encaminhamento' WHERE id=? AND urgente=1 AND status='aberto'",
            [$id],
        );
    }

    static function concluir($id)
    {
        self::run("UPDATE atendimentos SET etapa='encerrado',status='concluido' WHERE id=?", [$id]);
    }

    static function pendentes()
    {
        return self::run(
            'SELECT a.id,a.responsavel,a.retorno,a.etapa,a.urgente,e.nome estudante,' .
                self::CAT_SQL .
                " categorias FROM atendimentos a JOIN estudantes e ON e.id=a.estudante_id WHERE a.status='aberto' ORDER BY a.urgente DESC,a.retorno IS NULL,a.retorno",
        )->fetchAll();
    }

    static function filtrar($ini, $fim, $cat)
    {
        $w = ['1=1'];
        $p = [];
        if ($ini) {
            $w[] = 'a.data_atendimento>=?';
            $p[] = $ini;
        }
        if ($fim) {
            $w[] = 'a.data_atendimento<=?';
            $p[] = $fim;
        }
        if ($cat) {
            $w[] =
                'EXISTS (SELECT 1 FROM atendimento_categorias c WHERE c.atendimento_id=a.id AND c.categoria=?)';
            $p[] = $cat;
        }
        return self::run(
            'SELECT a.data_atendimento,a.modalidade,a.etapa,a.status,a.urgente,a.retorno,' .
                self::CAT_SQL .
                ' categorias FROM atendimentos a WHERE ' .
                implode(' AND ', $w) .
                ' ORDER BY a.data_atendimento DESC',
            $p,
        )->fetchAll();
    }

    static function indicadores()
    {
        $p = Database::pdo();
        $i = $p
            ->query(
                "SELECT COUNT(*) total,COALESCE(SUM(status='aberto'),0) abertos,COALESCE(SUM(status='concluido'),0) concluidos,
      COALESCE(SUM(urgente=1 AND status='aberto'),0) urgentes,COALESCE(SUM(status='aberto' AND retorno<CURDATE()),0) atrasados,
      COALESCE(SUM(status='aberto' AND retorno BETWEEN CURDATE() AND DATE_ADD(CURDATE(),INTERVAL 7 DAY)),0) proximos,COUNT(DISTINCT estudante_id) atendidos FROM atendimentos",
            )
            ->fetch();
        $e = $p
            ->query(
                "SELECT COALESCE(SUM(status='pendente'),0) pendentes,COALESCE(SUM(status='concluido'),0) concluidos,COALESCE(SUM(status='pendente' AND prazo<CURDATE()),0) atrasados FROM encaminhamentos",
            )
            ->fetch();
        $i['enc_pendentes'] = $e['pendentes'];
        $i['enc_concluidos'] = $e['concluidos'];
        $i['enc_atrasados'] = $e['atrasados'];
        $i['estudantes'] = $p->query('SELECT COUNT(*) FROM estudantes')->fetchColumn();
        $i['categorias'] = $p
            ->query(
                'SELECT categoria,COUNT(*) n FROM atendimento_categorias GROUP BY categoria ORDER BY n DESC',
            )
            ->fetchAll();
        $i['meses'] = $p
            ->query(
                "SELECT DATE_FORMAT(data_atendimento,'%Y-%m') mes,COUNT(*) n FROM atendimentos WHERE data_atendimento>=DATE_SUB(CURDATE(),INTERVAL 5 MONTH) GROUP BY mes ORDER BY mes",
            )
            ->fetchAll();
        $i['etapas'] = $p
            ->query(
                "SELECT etapa,COUNT(*) n FROM atendimentos WHERE status='aberto' GROUP BY etapa",
            )
            ->fetchAll(PDO::FETCH_KEY_PAIR);
        return $i;
    }
}
