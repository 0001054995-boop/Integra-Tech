<?php
/**
 * @var array $lista Atendimentos em aberto
 * @var array $encs  Encaminhamentos pendentes
 * @var array $u     Usuário logado
 */
$ehProfissional = in_array($u['perfil'], ['psicologo', 'assistente']);
$hoje = date('Y-m-d');
?>
<h1 class="h3 text-integra mb-3">Agenda e pendências</h1>

<h2 class="h5">Encaminhamentos pendentes</h2>
<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <?php if ($ehProfissional): ?><th>Estudante</th><?php endif; ?>
                    <th>Encaminhamento</th>
                    <th>Destino</th>
                    <th>Responsável</th>
                    <th>Prazo</th>
                    <?php if ($ehProfissional): ?><th></th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($encs as $en): ?>
                    <?php $atrasado = $en['prazo'] && $en['prazo'] < $hoje; ?>
                    <tr class="<?= $atrasado ? 'table-warning' : '' ?>">
                        <?php if ($ehProfissional): ?><td><?= e($en['estudante']) ?></td><?php endif; ?>
                        <td><?= e($en['descricao']) ?></td>
                        <td><?= e($en['destino'] ?: '—') ?></td>
                        <td><?= e($en['responsavel'] ?: '—') ?></td>
                        <td><?= dt($en['prazo']) ?><?= $atrasado ? ' (atrasado)' : '' ?></td>
                        <?php if ($ehProfissional): ?>
                            <td>
                                <form method="post" action="index.php?r=encaminhamento/concluir">
                                    <input type="hidden" name="t" value="<?= token() ?>">
                                    <input type="hidden" name="id" value="<?= $en['id'] ?>">
                                    <input type="hidden" name="volta" value="agenda">
                                    <button class="btn btn-sm btn-success">Concluir</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$encs): ?>
                    <tr><td colspan="6" class="text-muted">Nenhum encaminhamento pendente.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<h2 class="h5">Acompanhamentos em aberto</h2>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <?php if ($ehProfissional): ?><th>Estudante</th><?php endif; ?>
                    <th>Categorias</th>
                    <th>Etapa</th>
                    <th>Responsável</th>
                    <th>Retorno</th>
                    <?php if ($ehProfissional): ?><th></th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lista as $l): ?>
                    <?php
                    $atrasado = $l['retorno'] && $l['retorno'] < $hoje;
                    $classe = $l['urgente'] ? 'table-danger' : ($atrasado ? 'table-warning' : '');
                    ?>
                    <tr class="<?= $classe ?>">
                        <?php if ($ehProfissional): ?><td><?= e($l['estudante']) ?></td><?php endif; ?>
                        <td>
                            <?= e(str_replace(' | ', ', ', (string) $l['categorias'])) ?>
                            <?php if ($l['urgente']): ?><span class="badge text-bg-danger">Urgente</span><?php endif; ?>
                        </td>
                        <td><?= e(Atendimento::ETAPAS[$l['etapa']]) ?></td>
                        <td><?= e($l['responsavel'] ?: '—') ?></td>
                        <td><?= dt($l['retorno']) ?><?= $atrasado ? ' (atrasado)' : '' ?></td>
                        <?php if ($ehProfissional): ?>
                            <td>
                                <form method="post" action="index.php?r=atendimento/concluir"
                                      data-confirm="Concluir este acompanhamento?">
                                    <input type="hidden" name="t" value="<?= token() ?>">
                                    <input type="hidden" name="id" value="<?= $l['id'] ?>">
                                    <button class="btn btn-sm btn-outline-success">Concluir</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$lista): ?>
                    <tr><td colspan="6" class="text-muted">Nenhum acompanhamento em aberto.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
