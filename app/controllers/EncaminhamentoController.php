<?php

class EncaminhamentoController extends Controller
{
    const P = ['psicologo', 'assistente'];
    function salvar()
    {
        $this->auth(self::P);
        $this->post();
        $a = (int) ($_POST['atendimento_id'] ?? 0);
        Atendimento::achar($a) ?: $this->nf();
        $destino = trim($_POST['destino'] ?? '');
        $desc = trim($_POST['descricao'] ?? '');
        $resp = trim($_POST['responsavel'] ?? '');
        $prazo = $_POST['prazo'] ?? '';
        $ok =
            $desc !== '' &&
            mb_strlen($desc) <= 200 &&
            ($destino === '' || in_array($destino, Opcao::nomes('destino'))) &&
            ($prazo === '' || (strtotime($prazo) !== false && $prazo >= date('Y-m-d')));
        if ($ok) {
            Encaminhamento::criar($a, $destino, $desc, $resp, $prazo);
            Log::reg("Registrou encaminhamento do atendimento #$a");
            $this->flash('Encaminhamento registrado.');
        } else {
            $this->flash('Encaminhamento inválido: descreva a ação e confira o prazo.', 'danger');
        }
        $this->go('estudante/ver&id=' . Atendimento::estudanteDe($a));
    }

    function concluir()
    {
        $this->auth(self::P);
        $this->post();
        $id = (int) ($_POST['id'] ?? 0);
        $e = Encaminhamento::achar($id) ?: $this->nf();
        Encaminhamento::concluir($id);
        Log::diff('encaminhamentos', $id, $e, ['status' => 'concluido']);
        Log::reg("Concluiu encaminhamento #$id");
        $this->flash('Encaminhamento concluído.');
        ($_POST['volta'] ?? '') === 'agenda'
            ? $this->go('agenda')
            : $this->go('estudante/ver&id=' . Atendimento::estudanteDe($e['atendimento_id']));
    }
}
