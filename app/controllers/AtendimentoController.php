<?php

class AtendimentoController extends Controller
{
    const P = ['psicologo', 'assistente'];
    private function auditar($id, $antes)
    {
        $a = Atendimento::achar($id);
        if (!$antes || !$a) {
            return;
        }
        Log::diff(
            'atendimentos',
            $id,
            $antes,
            array_intersect_key($a, array_flip(['etapa', 'status', 'retorno', 'continuidade'])),
        );
    }

    function salvar()
    {
        $this->auth(self::P);
        $this->post();
        $id = (int) ($_POST['estudante_id'] ?? 0);
        $acao = $_POST['tipo_acao'] ?? '';
        $pedeRede = Opcao::gatilho('acao', $acao) === 'rede';
        $d = [
            'estudante_id' => $id,
            'usuario_id' => $_SESSION['u']['id'],
            'data' => $_POST['data'] ?? '',
            'modalidade' => $_POST['modalidade'] ?? '',
            'tipo_acao' => $acao,
            'categorias' => array_values(
                array_intersect((array) ($_POST['categorias'] ?? []), Opcao::nomes('categoria')),
            ),
            'descricao' => trim($_POST['descricao'] ?? ''),
            'encaminhamento' => trim($_POST['encaminhamento'] ?? ''),
            'destino_rede' => $pedeRede ? $_POST['destino_rede'] ?? '' : '',
            'responsavel' => trim($_POST['responsavel'] ?? ''),
            'retorno' => $_POST['retorno'] ?? '',
            'urgente' => isset($_POST['urgente']) ? 1 : 0,
        ];
        foreach ($d['categorias'] as $c) {
            if (Opcao::gatilho('categoria', $c) === 'urgencia') {
                $d['urgente'] = 1;
            }
        }
        $ok =
            Estudante::achar($id) &&
            strtotime($d['data']) !== false &&
            $d['categorias'] &&
            in_array($d['modalidade'], Atendimento::MODALIDADES) &&
            in_array($acao, Opcao::nomes('acao')) &&
            ($d['destino_rede'] === '' || in_array($d['destino_rede'], Opcao::nomes('destino'))) &&
            mb_strlen($d['encaminhamento']) <= 200 &&
            $d['descricao'] !== '' &&
            (!$d['retorno'] || $d['retorno'] >= $d['data']);
        if ($ok) {
            $novo = Atendimento::criar($d);
            if ($d['encaminhamento'] !== '') {
                Encaminhamento::criar(
                    $novo,
                    $d['destino_rede'],
                    $d['encaminhamento'],
                    $d['responsavel'],
                    $d['retorno'],
                );
            }
            Log::reg("Registrou atendimento do estudante #$id");
            $this->flash('Atendimento registrado.');
        } else {
            $this->flash(
                'Dados inválidos: marque ao menos uma categoria e confira as datas.',
                'danger',
            );
        }
        $this->go('estudante/ver&id=' . $id);
    }
    // Correção de um registro: só o profissional que o criou pode editar, e a alteração fica no histórico (antes e depois)
    private function meu($id)
    {
        $a = Atendimento::achar($id) ?: $this->nf();
        if ((int) $a['usuario_id'] !== (int) $_SESSION['u']['id']) {
            self::erro(403);
        }
        return $a;
    }

    function editar()
    {
        $this->auth(self::P);
        $a = $this->meu((int) ($_GET['id'] ?? 0));
        $acoes = Opcao::nomes('acao');
        if (!in_array($a['tipo_acao'], $acoes)) {
            $acoes[] = $a['tipo_acao'];
        }
        $this->view('atendimento/editar', compact('a', 'acoes'));
    }

    function atualizar()
    {
        $this->auth(self::P);
        $this->post();
        $id = (int) ($_POST['id'] ?? 0);
        $a = $this->meu($id);
        $d = [
            'modalidade' => $_POST['modalidade'] ?? '',
            'tipo_acao' => $_POST['tipo_acao'] ?? '',
            'descricao' => trim($_POST['descricao'] ?? ''),
            'responsavel' => trim($_POST['responsavel'] ?? ''),
            'retorno' => $_POST['retorno'] ?? '',
        ];
        $ok =
            in_array($d['modalidade'], Atendimento::MODALIDADES) &&
            ($d['tipo_acao'] === $a['tipo_acao'] ||
                in_array($d['tipo_acao'], Opcao::nomes('acao'))) &&
            $d['descricao'] !== '' &&
            (!$d['retorno'] || $d['retorno'] >= $a['data_atendimento']);
        if (!$ok) {
            $this->flash('Dados inválidos. Confira os campos e a data de retorno.', 'danger');
            $this->go('atendimento/editar&id=' . $id);
        }
        Atendimento::atualizar($id, $d);
        Log::diff('atendimentos', $id, $a, $d, ['descricao']);
        Log::reg("Editou atendimento #$id");
        $this->flash('Atendimento atualizado.');
        $this->go('estudante/ver&id=' . $a['estudante_id']);
    }

    function avancar()
    {
        $this->auth(self::P);
        $this->post();
        $a = (int) ($_POST['id'] ?? 0);
        $antes = Atendimento::achar($a);
        Atendimento::avancar($a);
        $this->auditar($a, $antes);
        Log::reg("Avançou etapa do atendimento #$a");
        $this->go('estudante/ver&id=' . Atendimento::estudanteDe($a));
    }

    function imediato()
    {
        $this->auth(self::P);
        $this->post();
        $a = (int) ($_POST['id'] ?? 0);
        $antes = Atendimento::achar($a);
        Atendimento::imediato($a);
        $this->auditar($a, $antes);
        Log::reg("Acionou encaminhamento imediato do atendimento #$a");
        $this->flash('Protocolo de urgência: caso encaminhado à rede de proteção.', 'danger');
        $this->go('estudante/ver&id=' . Atendimento::estudanteDe($a));
    }

    function continuar()
    {
        $this->auth(self::P);
        $this->post();
        $a = (int) ($_POST['id'] ?? 0);
        $r = $_POST['retorno'] ?? '';
        $antes = Atendimento::achar($a);
        if (strtotime($r) === false || $r < date('Y-m-d')) {
            $this->flash(
                'Informe uma data de retorno válida para manter o acompanhamento.',
                'danger',
            );
        } else {
            Atendimento::continuar($a, $r);
            $this->auditar($a, $antes);
            Log::reg("Manteve em continuidade o atendimento #$a");
            $this->flash('Acompanhamento mantido em continuidade.');
        }
        $this->go('estudante/ver&id=' . Atendimento::estudanteDe($a));
    }

    function concluir()
    {
        $this->auth(self::P);
        $this->post();
        $a = (int) ($_POST['id'] ?? 0);
        $antes = Atendimento::achar($a);
        Atendimento::concluir($a);
        $this->auditar($a, $antes);
        Log::reg("Concluiu atendimento #$a");
        $this->flash('Atendimento concluído.');
        $this->go('agenda');
    }
}
