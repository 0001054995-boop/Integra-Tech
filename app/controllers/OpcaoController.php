<?php

class OpcaoController extends Controller
{
    const GATILHOS = ['categoria' => 'urgencia', 'acao' => 'rede'];
    function index()
    {
        $this->auth(['admin']);
        $grupos = [];
        foreach (array_keys(Opcao::TIPOS) as $t) {
            $grupos[$t] = Opcao::lista($t, true);
        }
        $this->view('opcao/index', compact('grupos'));
    }

    function salvar()
    {
        $this->auth(['admin']);
        $this->post();
        $t = $_POST['tipo'] ?? '';
        $n = trim($_POST['nome'] ?? '');
        if (!isset(Opcao::TIPOS[$t]) || $n === '' || mb_strlen($n) > 120) {
            $this->flash('Informe um nome válido (até 120 caracteres).', 'danger');
        } else {
            try {
                Opcao::criar($t, $n, isset($_POST['gatilho']) ? self::GATILHOS[$t] ?? null : null);
                Log::reg("Adicionou opção ($t): $n");
                $this->flash('Opção adicionada.');
            } catch (PDOException $e) {
                $this->flash('Essa opção já existe.', 'danger');
            };
        }
        $this->go('opcao');
    }

    function renomear()
    {
        $this->auth(['admin']);
        $this->post();
        $id = (int) ($_POST['id'] ?? 0);
        $n = trim($_POST['nome'] ?? '');
        if (!Opcao::achar($id)) {
            $this->nf();
        }
        if ($n === '' || mb_strlen($n) > 120) {
            $this->flash('Informe um nome válido.', 'danger');
        } else {
            try {
                $o = Opcao::renomear($id, $n);
                Log::diff('opcoes', $id, $o, ['nome' => $n]);
                $this->flash('Opção renomeada (os registros antigos foram atualizados).');
            } catch (PDOException $e) {
                $this->flash('Já existe uma opção com esse nome.', 'danger');
            };
        }
        $this->go('opcao');
    }

    function alternar()
    {
        $this->auth(['admin']);
        $this->post();
        $id = (int) ($_POST['id'] ?? 0);
        $o = Opcao::achar($id) ?: $this->nf();
        Opcao::alternar($id);
        Log::reg(($o['ativo'] ? 'Desativou' : 'Reativou') . " opção #$id: {$o['nome']}");
        $this->go('opcao');
    }
}
