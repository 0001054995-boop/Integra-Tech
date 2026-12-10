<?php
/**
 * @var string|null $erro Mensagem de erro do login
 */
?>
<div class="login-page">

    <!-- Painel da marca -->
    <section class="login-brand d-none d-lg-flex">
        <div class="login-marca">
            <i class="bi bi-heart-pulse login-icone"></i>
            <div class="login-logo">Integra Tech</div>
            <p class="login-sub">Atendimento psicossocial integrado</p>
        </div>
    </section>

    <!-- Formulário -->
    <section class="login-form-area">
        <form method="post" class="login-card">
            <div class="d-lg-none text-center text-integra fw-bold fs-4 mb-3">
                <i class="bi bi-heart-pulse"></i> Integra Tech
            </div>

            <h1 class="h4 fw-bold mb-1">Bem-vindo(a)</h1>
            <p class="text-muted mb-4">Entre com seu login para acessar o sistema.</p>

            <?php if ($erro): ?>
                <div class="alert alert-danger py-2 small"><?= e($erro) ?></div>
            <?php endif; ?>

            <input type="hidden" name="t" value="<?= token() ?>">

            <label class="form-label small fw-semibold">Login</label>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input class="form-control" name="login" placeholder="Seu login" required autofocus>
            </div>

            <label class="form-label small fw-semibold">Senha</label>
            <div class="input-group mb-4">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" class="form-control" name="senha" placeholder="Sua senha" required>
                <button type="button" class="btn btn-outline-secondary" data-toggle-senha
                        aria-label="Mostrar ou ocultar a senha">
                    <i class="bi bi-eye"></i>
                </button>
            </div>

            <button class="btn btn-primary w-100 py-2 fw-semibold">
                Entrar <i class="bi bi-arrow-right"></i>
            </button>

            <p class="text-center text-muted small mt-4 mb-0">
                <i class="bi bi-shield-check"></i> Acesso restrito a usuários autorizados.
            </p>
        </form>
    </section>
</div>
