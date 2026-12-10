<?php

class AuthController extends Controller
{
    function login()
    {
        $erro = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->post();
            $l = trim($_POST['login'] ?? '');
            $ip = $_SERVER['REMOTE_ADDR'] ?? '';
            if (Usuario::bloqueado($l, $ip)) {
                $erro = 'Muitas tentativas incorretas. Aguarde 10 minutos e tente novamente.';
            } else {
                $x = Usuario::porLogin($l);
                if ($x && password_verify($_POST['senha'] ?? '', $x['senha'])) {
                    session_regenerate_id(true);
                    Usuario::limparFalhas($l);
                    $_SESSION['u'] = [
                        'id' => $x['id'],
                        'nome' => $x['nome'],
                        'perfil' => $x['perfil'],
                    ];
                    Log::reg('Login realizado');
                    $this->go('dashboard');
                }
                Usuario::registrarFalha($l, $ip);
                $erro = 'Login ou senha inválidos.';
            }
        }
        $this->view('auth/login', compact('erro'));
    }

    function sair()
    {
        $this->post();
        Log::reg('Logout');
        session_destroy();
        header('Location: index.php?r=auth/login');
        exit();
    }
}
