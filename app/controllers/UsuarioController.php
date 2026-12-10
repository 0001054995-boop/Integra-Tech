<?php

class UsuarioController extends Controller
{
    const MSG_SENHA = 'A senha precisa ter 8 ou mais caracteres, com letras e números.';
    function index()
    {
        $this->auth(['admin']);
        $lista = Usuario::todos();
        $logs = Log::ultimos();
        $alteracoes = Log::alteracoes();
        $this->view('usuario/index', compact('lista', 'logs', 'alteracoes'));
    }

    function salvar()
    {
        $this->auth(['admin']);
        $this->post();
        $n = trim($_POST['nome'] ?? '');
        $l = trim($_POST['login'] ?? '');
        $s = $_POST['senha'] ?? '';
        $p = $_POST['perfil'] ?? '';
        if ($n === '' || !preg_match('/^[A-Za-z0-9_]{3,40}$/', $l) || !isset(Usuario::PERFIS[$p])) {
            $this->flash('Dados inválidos (login: 3 a 40 letras, números ou _).', 'danger');
        } elseif (!Usuario::senhaForte($s)) {
            $this->flash(self::MSG_SENHA, 'danger');
        } else {
            try {
                Usuario::criar($n, $l, $s, $p);
                Log::reg("Criou usuário $l ($p)");
                $this->flash('Usuário criado.');
            } catch (PDOException $e) {
                $this->flash('Esse login já existe.', 'danger');
            }
        }
        $this->go('usuario');
    }

    function redefinir()
    {
        $this->auth(['admin']);
        $this->post();
        $id = (int) ($_POST['id'] ?? 0);
        if (!Usuario::achar($id)) {
            $this->nf();
        }
        if (!Usuario::senhaForte($_POST['senha'] ?? '')) {
            $this->flash(self::MSG_SENHA, 'danger');
        } else {
            Usuario::trocarSenha($id, $_POST['senha']);
            Log::reg("Redefiniu a senha do usuário #$id");
            $this->flash('Senha redefinida.');
        }
        $this->go('usuario');
    }

    function excluir()
    {
        $this->auth(['admin']);
        $this->post();
        $id = (int) ($_POST['id'] ?? 0);
        if ($id === $_SESSION['u']['id']) {
            $this->flash('Você não pode excluir o próprio usuário.', 'danger');
        } else {
            try {
                Usuario::excluir($id);
                Log::reg("Excluiu usuário #$id");
                $this->flash('Usuário excluído.', 'warning');
            } catch (PDOException $e) {
                $this->flash('Usuário possui atendimentos e não pode ser excluído.', 'danger');
            }
        }
        $this->go('usuario');
    }
}
