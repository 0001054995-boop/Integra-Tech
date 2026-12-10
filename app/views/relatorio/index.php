<?php
/**
 * @var array $f     Filtros [início, fim, categoria]
 * @var array $lista Atendimentos filtrados (sem dados do estudante)
 */
[$inicio, $fim, $categoria] = $f;
$linkCsv = 'index.php?' . http_build_query([
    'r'   => 'relatorio/csv',
    'ini' => $inicio,
    'fim' => $fim,
    'cat' => $categoria,
]);
?>
<h1 class="h3 text-integra mb-3">Relatórios e indicadores</h1>
<p class="text-muted">Dados agregados, sem identificação dos estudantes.</p>

<form method="get" class="card shadow-sm p-3 mb-3 d-print-none">
    <input type="hidden" name="r" value="relatorio">
    <div class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label">De</label>
            <input type="date" class="form-control" name="ini" value="<?= e($inicio) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Até</label>
            <input type="date" class="form-control" name="fim" value="<?= e($fim) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Categoria</label>
            <select class="form-select" name="cat">
                <option value="">Todas</option>
                <?php foreach (Opcao::nomes('categoria', true) as $c): ?>
                    <option <?= $categoria === $c ? 'selected' : '' ?>><?= e($c) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filtrar</button>
        </div>
    </div>
</form>

<div class="d-flex justify-content-between mb-2">
    <b><?= count($lista) ?> atendimento(s)</b>
    <div class="d-print-none">
        <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">
            <i class="bi bi-printer"></i> Imprimir
        </button>
        <a class="btn btn-sm btn-success" href="<?= e($linkCsv) ?>">
            <i class="bi bi-download"></i> Exportar CSV
        </a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Categoria</th>
                    <th>Etapa</th>
                    <th>Status</th>
                    <th>Retorno</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lista as $l): ?>
                    <tr>
                        <td><?= dt($l['data_atendimento']) ?></td>
                        <td>
                            <?= e(str_replace(' | ', ', ', (string) $l['categorias'])) ?>
                            <?php if ($l['urgente']): ?>
                                <span class="badge text-bg-danger">Urgente</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e(Atendimento::ETAPAS[$l['etapa']]) ?></td>
                        <td><?= e($l['status']) ?></td>
                        <td><?= dt($l['retorno']) ?></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$lista): ?>
                    <tr><td colspan="5" class="text-muted">Nenhum registro no período.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
