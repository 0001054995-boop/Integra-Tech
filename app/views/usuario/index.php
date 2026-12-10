<?php
/**
 * @var array $lista       Usuários cadastrados
 * @var array $logs        Últimas ações registradas
 * @var array $alteracoes  Histórico de alterações (antes e depois)
 */
?>
<h1 class="h3 text-integra mb-3">Administração</h1>

<div class="card shadow-sm p-3 mb-3 d-flex flex-row justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <b><i class="bi bi-database-down"></i> Cópia de segurança</b><br>
        <small class="text-muted">Baixa um arquivo .sql com todo o banco. Guarde-o em local seguro: ele contém dados sensíveis.</small>
    </div>
    <form method="post" action="index.php?r=backup/baixar">
        <input type="hidden" name="t" value="<?= token() ?>">
        <button class="btn btn-outline-primary">Gerar backup</button>
    </form>
</div>

<h2 class="h5">Novo usuário</h2>
<form method="post" action="index.php?r=usuario/salvar" class="card shadow-sm p-3 mb-3">
    <input type="hidden" name="t" value="<?= token() ?>">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Nome</label>
            <input class="form-control" name="nome" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Login</label>
            <input class="form-control" name="login" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Senha (8+, letras e números)</label>
            <input type="password" class="form-control" name="senha" required minlength="8">
        </div>
        <div class="col-md-2">
            <label class="form-label">Perfil</label>
            <select class="form-select" name="perfil">
                <?php foreach (Usuario::PERFIS as $chave => $nome): ?>
                    <option value="<?= $chave ?>"><?= e($nome) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Criar</button>
        </div>
    </div>
</form>

<h2 class="h5">Usuários</h2>
<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr><th>Nome</th><th>Login</th><th>Perfil</th><th>Redefinir senha</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach ($lista as $x): ?>
                    <tr>
                        <td><?= e($x['nome']) ?></td>
                        <td><?= e($x['login']) ?></td>
                        <td><?= e(Usuario::PERFIS[$x['perfil']]) ?></td>
                        <td>
                            <form method="post" action="index.php?r=usuario/redefinir" class="d-flex gap-1">
                                <input type="hidden" name="t" value="<?= token() ?>">
                                <input type="hidden" name="id" value="<?= $x['id'] ?>">
                                <input type="password" name="senha" class="form-control form-control-sm"
                                       placeholder="Nova senha" required minlength="8">
                                <button class="btn btn-sm btn-outline-secondary">OK</button>
                            </form>
                        </td>
                        <td class="text-end">
                            <form method="post" action="index.php?r=usuario/excluir" class="d-inline"
                                  data-confirm="Excluir este usuário?">
                                <input type="hidden" name="t" value="<?= token() ?>">
                                <input type="hidden" name="id" value="<?= $x['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<h2 class="h5">Histórico de alterações (antes e depois)</h2>
<div class="card shadow-sm mb-4">
    <ul class="list-group list-group-flush">
        <?php foreach ($alteracoes as $a): ?>
            <li class="list-group-item small">
                <?= dt($a['criado_em']) ?> <?= e(substr($a['criado_em'], 11, 5)) ?> ·
                <b><?= e($a['nome'] ?? '—') ?></b> alterou
                <code><?= e($a['tabela']) ?>#<?= (int) $a['registro_id'] ?>.<?= e($a['campo']) ?></code>:
                <s class="text-muted"><?= e($a['valor_antes'] ?: '—') ?></s> →
                <b><?= e($a['valor_depois'] ?: '—') ?></b>
            </li>
        <?php endforeach; ?>
        <?php if (!$alteracoes): ?>
            <li class="list-group-item small text-muted">Nenhuma alteração registrada ainda.</li>
        <?php endif; ?>
    </ul>
</div>

<h2 class="h5">Últimas ações (rastreabilidade)</h2>
<div class="card shadow-sm">
    <ul class="list-group list-group-flush">
        <?php foreach ($logs as $l): ?>
            <li class="list-group-item small">
                <?= dt($l['criado_em']) ?> <?= e(substr($l['criado_em'], 11, 5)) ?> ·
                <b><?= e($l['nome'] ?? '—') ?></b>: <?= e($l['acao']) ?>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
