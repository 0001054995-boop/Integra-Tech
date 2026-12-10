<?php
/**
 * Layout base. Variáveis recebidas do Controller::view():
 *
 * @var string     $content HTML da view filha
 * @var array|null $u       Usuário logado ou null
 */
$ehProfissional = $u && in_array($u['perfil'], ['psicologo', 'assistente']);
$verRelatorios = $u && in_array($u['perfil'], Usuario::RELATORIOS);
$flash = $_SESSION['f'] ?? null;
unset($_SESSION['f']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Integra Tech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php if ($u): ?>
    <nav class="navbar navbar-expand-md navbar-dark bg-integra shadow-sm d-print-none">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php?r=dashboard">
                <i class="bi bi-heart-pulse"></i> Integra Tech
            </a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div id="menu" class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?r=dashboard"><i class="bi bi-speedometer2"></i> Início</a>
                    </li>
                    <?php if ($ehProfissional): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?r=estudante"><i class="bi bi-people"></i> Estudantes</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?r=agenda"><i class="bi bi-calendar-check"></i> Agenda</a>
                    </li>
                    <?php if ($verRelatorios): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?r=relatorio"><i class="bi bi-bar-chart"></i> Relatórios</a>
                        </li>
                    <?php endif; ?>
                    <?php if ($u['perfil'] === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?r=usuario"><i class="bi bi-shield-lock"></i> Usuários</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?r=opcao"><i class="bi bi-sliders"></i> Listas</a>
                        </li>
                    <?php endif; ?>
                </ul>

                <span class="navbar-text me-3 small">
                    <?= e($u['nome']) ?> · <?= e(Usuario::PERFIS[$u['perfil']]) ?>
                </span>
                <a class="btn btn-sm btn-link text-white" href="index.php?r=conta/senha">
                    <i class="bi bi-key"></i> Alterar senha
                </a>
                <form method="post" action="index.php?r=auth/sair" class="d-inline">
                    <input type="hidden" name="t" value="<?= token() ?>">
                    <button class="btn btn-sm btn-outline-light">Sair</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash[0]) ?> alert-dismissible fade show">
                <?= e($flash[1]) ?>
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="container pb-4 small text-muted d-print-none">
        <hr>
        <i class="bi bi-shield-check"></i> Dados protegidos conforme a LGPD e o ECA. Acesso restrito por perfil e com registro de ações.
        <br>
        <i class="bi bi-exclamation-circle"></i> Em caso de falha do sistema, situações urgentes seguem o protocolo institucional (registro em papel e contato direto com a rede de proteção).
    </footer>
<?php else: ?>
    <?= $content ?>
<?php endif; ?>

<!-- VLibras: acessibilidade em Libras -->
<div vw class="enabled">
    <div vw-access-button class="active"></div>
    <div vw-plugin-wrapper>
        <div class="vw-plugin-top-wrapper"></div>
    </div>
</div>

<script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
<script>new window.VLibras.Widget('https://vlibras.gov.br/app');</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="js/app.js"></script>
</body>
</html>
