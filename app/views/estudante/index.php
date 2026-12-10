<?php
/**
 * @var array  $lista Estudantes encontrados
 * @var string $q     Texto da busca
 */
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 text-integra">Estudantes</h1>
    <a class="btn btn-primary" href="index.php?r=estudante/novo">
        <i class="bi bi-plus-lg"></i> Novo estudante
    </a>
</div>

<form method="get" class="mb-3">
    <input type="hidden" name="r" value="estudante">
    <div class="input-group">
        <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Buscar por nome">
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Turma</th>
                    <th>Turno</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lista as $s): ?>
                    <tr>
                        <td><?= e($s['nome']) ?></td>
                        <td><?= e($s['turma']) ?></td>
                        <td><?= e($s['turno']) ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary"
                               href="index.php?r=estudante/ver&id=<?= $s['id'] ?>">Abrir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$lista): ?>
                    <tr><td colspan="4" class="text-muted">Nenhum estudante encontrado.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
