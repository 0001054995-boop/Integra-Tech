<?php

class ContaController extends Controller
{
    function senha()
    {
        $this->auth();
        $erro = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->post();
            $x = Usuario::achar($_SESSION['u']['id']);
            $nova = $_POST['nova'] ?? '';
            if (!password_verify($_POST['atual'] ?? '', $x['senha'])) {
                $erro = 'A senha atual está incorreta.';
            } elseif (!Usuario::senhaForte($nova)) {
                $erro = 'A nova senha precisa ter 8 ou mais caracteres, com letras e números.';
            } elseif ($nova !== ($_POST['confirma'] ?? '')) {
                $erro = 'A confirmação não confere com a nova senha.';
            } else {
                Usuario::trocarSenha($x['id'], $nova);
                Log::reg('Alterou a própria senha');
                $this->flash('Senha alterada com sucesso.');
                $this->go('dashboard');
            }
        }
        $this->view('conta/senha', compact('erro'));
    }
}
