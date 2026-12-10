<?php

class EstudanteController extends Controller
{
    const P = ['psicologo', 'assistente'];
    function index()
    {
        $this->auth(self::P);
        $q = trim($_GET['q'] ?? '');
        $lista = Estudante::todos($q);
        $this->view('estudante/index', compact('lista', 'q'));
    }

    function novo()
    {
        $this->form(null);
    }

    function editar()
    {
        $this->auth(self::P);
        $est = Estudante::achar((int) ($_GET['id'] ?? 0)) ?: $this->nf();
        $this->form($est);
    }

    private function form($est)
    {
        $this->auth(self::P);
        $erro = $_SESSION['erro'] ?? null;
        unset($_SESSION['erro']);
        $this->view('estudante/form', compact('est', 'erro'));
    }

    function salvar()
    {
        $this->auth(self::P);
        $this->post();
        $id = (int) ($_POST['id'] ?? 0);
        $d = [];
        foreach (Estudante::CAMPOS as $k) {
            $d[$k] = trim($_POST[$k] ?? '');
        }
        $d['apoio'] = isset($_POST['apoio']) ? 1 : 0;
        if (!$d['apoio']) {
            $d['acessibilidade'] = '';
        }
        $ok =
            $d['nome'] !== '' &&
            $d['turma'] !== '' &&
            in_array($d['turno'], ['Manhã', 'Tarde', 'Noite']) &&
            in_array($d['etapa_ensino'], Estudante::ETAPAS_ENSINO) &&
            strtotime($d['nascimento']) !== false &&
            $d['nascimento'] <= date('Y-m-d');
        if (!$ok) {
            $_SESSION['erro'] =
                'Preencha corretamente nome, nascimento, etapa de ensino, turma e turno.';
            $this->go($id ? 'estudante/editar&id=' . $id : 'estudante/novo');
        }
        if ($id) {
            $antes = Estudante::achar($id);
            Estudante::atualizar($id, $d);
            Log::diff('estudantes', $id, $antes, $d, [
                'composicao_familiar',
                'historico_previo',
                'acessibilidade',
            ]);
            Log::reg("Editou estudante #$id");
        } else {
            $id = Estudante::criar($d);
            Log::reg("Cadastrou estudante #$id");
        }
        $this->flash('Estudante salvo com sucesso.');
        $this->go('estudante/ver&id=' . $id);
    }

    function excluir()
    {
        $this->auth(['psicologo']);
        $this->post();
        $id = (int) ($_POST['id'] ?? 0);
        Estudante::excluir($id);
        Log::reg("Excluiu estudante #$id");
        $this->flash('Estudante excluído.', 'warning');
        $this->go('estudante');
    }

    function ver()
    {
        $this->auth(self::P);
        $id = (int) ($_GET['id'] ?? 0);
        $est = Estudante::achar($id) ?: $this->nf();
        $hist = Atendimento::porEstudante($id);
        $encs = Encaminhamento::porEstudante($id);
        $cats = Opcao::lista('categoria');
        $acoes = Opcao::lista('acao');
        $destinos = Opcao::nomes('destino');
        $this->view('estudante/ver', compact('est', 'hist', 'encs', 'cats', 'acoes', 'destinos'));
    }
}
