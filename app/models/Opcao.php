<?php

// Listas editáveis pelo administrador: categorias da demanda, tipos de ação e destinos da rede
class Opcao
{
    const TIPOS = [
        'categoria' => 'Categorias da demanda',
        'acao' => 'Tipos de ação',
        'destino' => 'Destinos na rede de proteção',
    ];
    private static function run($sql, $p = [])
    {
        $s = Database::pdo()->prepare($sql);
        $s->execute($p);
        return $s;
    }

    static function lista($tipo, $todas = false)
    {
        return self::run(
            'SELECT * FROM opcoes WHERE tipo=?' . ($todas ? '' : ' AND ativo=1') . ' ORDER BY id',
            [$tipo],
        )->fetchAll();
    }

    static function nomes($tipo, $todas = false)
    {
        return array_column(self::lista($tipo, $todas), 'nome');
    }

    static function gatilho($tipo, $nome)
    {
        return self::run('SELECT gatilho FROM opcoes WHERE tipo=? AND nome=?', [
            $tipo,
            $nome,
        ])->fetchColumn() ?:
            null;
    }

    static function achar($id)
    {
        return self::run('SELECT * FROM opcoes WHERE id=?', [$id])->fetch();
    }

    static function criar($tipo, $nome, $gatilho)
    {
        self::run('INSERT INTO opcoes(tipo,nome,gatilho) VALUES(?,?,?)', [$tipo, $nome, $gatilho]);
    }

    static function alternar($id)
    {
        self::run('UPDATE opcoes SET ativo=1-ativo WHERE id=?', [$id]);
    }
    // Renomear atualiza também os registros antigos, para o histórico continuar coerente
    static function renomear($id, $novo)
    {
        $o = self::achar($id);
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        self::run('UPDATE opcoes SET nome=? WHERE id=?', [$novo, $id]);
        $alvo = [
            'categoria' => ['atendimento_categorias', 'categoria'],
            'acao' => ['atendimentos', 'tipo_acao'],
            'destino' => ['encaminhamentos', 'destino'],
        ][$o['tipo']];
        self::run("UPDATE {$alvo[0]} SET {$alvo[1]}=? WHERE {$alvo[1]}=?", [$novo, $o['nome']]);
        $pdo->commit();
        return $o;
    }
}
