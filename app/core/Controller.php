<?php

class Controller
{
    protected function view($v, $d = [])
    {
        extract($d);
        $u = $_SESSION['u'] ?? null;
        ob_start();
        require APP . "/views/$v.php";
        $content = ob_get_clean();
        require APP . '/views/layout.php';
    }

    protected function go($r)
    {
        header('Location: index.php?r=' . $r);
        exit();
    }

    protected function flash($m, $t = 'success')
    {
        $_SESSION['f'] = [$t, $m];
    }

    protected function nf()
    {
        self::erro(404);
    }
    // Página de erro amigável (403, 404, 405, 400)
    static function erro($codigo)
    {
        $t = [
            400 => [
                'Requisição inválida',
                'O formulário expirou ou é inválido. Volte e tente novamente.',
            ],
            403 => ['Acesso negado', 'Seu perfil não tem permissão para acessar esta página.'],
            404 => [
                'Página não encontrada',
                'O endereço acessado não existe ou o registro foi removido.',
            ],
            405 => ['Método não permitido', 'Esta ação não pode ser feita por este endereço.'],
        ][$codigo];
        http_response_code($codigo);
        new self()->view('erro/erro', ['codigo' => $codigo, 'titulo' => $t[0], 'texto' => $t[1]]);
        exit();
    }
    // Bloqueia quem não está logado e quem não tem o perfil exigido (vale também para quem digita a URL)
    protected function auth(array $perfis = [])
    {
        if (empty($_SESSION['u'])) {
            $this->go('auth/login');
        }
        if ($perfis && !in_array($_SESSION['u']['perfil'], $perfis)) {
            Log::reg('Tentativa de acesso negado: ' . ($_GET['r'] ?? ''));
            self::erro(403);
        }
    }
    // Toda ação que altera dados exige POST + token CSRF
    protected function post()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            self::erro(405);
        }
        if (!hash_equals($_SESSION['t'] ?? '', $_POST['t'] ?? '')) {
            self::erro(400);
        }
    }
}
