<?php
/**
 * @var string|null $erro Mensagem de validação
 */
?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <h1 class="h3 text-integra mb-3">Alterar senha</h1>

        <form method="post" class="card shadow-sm p-4">
            <?php if ($erro): ?>
                <div class="alert alert-danger"><?= e($erro) ?></div>
            <?php endif; ?>

            <input type="hidden" name="t" value="<?= token() ?>">

            <div class="mb-3">
                <label class="form-label">Senha atual</label>
                <input type="password" class="form-control" name="atual" required autocomplete="current-password">
            </div>
            <div class="mb-3">
                <label class="form-label">Nova senha</label>
                <input type="password" class="form-control" name="nova" required minlength="8" autocomplete="new-password">
                <div class="form-text">Mínimo de 8 caracteres, com letras e números.</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Confirmar nova senha</label>
                <input type="password" class="form-control" name="confirma" required autocomplete="new-password">
            </div>

            <button class="btn btn-primary">Salvar nova senha</button>
        </form>
    </div>
</div>
