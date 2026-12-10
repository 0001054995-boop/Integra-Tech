<?php
/**
 * @var array $grupos Opções por tipo (categoria, acao, destino)
 */
$ajuda = [
    'categoria' => 'Marcar "alerta de urgência" faz a categoria gerar aviso e marcar o caso como urgente.',
    'acao'      => 'Marcar "pede destino na rede" exibe o campo de destino ao escolher essa ação.',
    'destino'   => '',
];
?>
<h1 class="h3 text-integra mb-1">Listas do sistema</h1>
<p class="text-muted">Adapte as opções às rotinas e protocolos da instituição. Opções desativadas deixam de aparecer nos formulários, mas o histórico é preservado.</p>

<?php foreach (Opcao::TIPOS as $tipo => $titulo): ?>
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h5"><?= e($titulo) ?></h2>
            <?php if ($ajuda[$tipo]): ?><p class="small text-muted"><?= e($ajuda[$tipo]) ?></p><?php endif; ?>

            <div class="table-responsive">
                <table class="table align-middle mb-3">
                    <tbody>
                        <?php foreach ($grupos[$tipo] as $o): ?>
                            <tr class="<?= $o['ativo'] ? '' : 'text-muted' ?>">
                                <td>
                                    <form method="post" action="index.php?r=opcao/renomear" class="d-flex gap-1">
                                        <input type="hidden" name="t" value="<?= token() ?>">
                                        <input type="hidden" name="id" value="<?= $o['id'] ?>">
                                        <input class="form-control form-control-sm" name="nome" maxlength="120"
                                               value="<?= e($o['nome']) ?>" required>
                                        <button class="btn btn-sm btn-outline-secondary">Renomear</button>
                                    </form>
                                </td>
                                <td class="text-nowrap">
                                    <?php if ($o['gatilho'] === 'urgencia'): ?><span class="badge text-bg-danger">alerta de urgência</span><?php endif; ?>
                                    <?php if ($o['gatilho'] === 'rede'): ?><span class="badge text-bg-info">pede destino na rede</span><?php endif; ?>
                                    <?php if (!$o['ativo']): ?><span class="badge text-bg-secondary">desativada</span><?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <form method="post" action="index.php?r=opcao/alternar">
                                        <input type="hidden" name="t" value="<?= token() ?>">
                                        <input type="hidden" name="id" value="<?= $o['id'] ?>">
                                        <button class="btn btn-sm btn-outline-<?= $o['ativo'] ? 'danger' : 'success' ?>">
                                            <?= $o['ativo'] ? 'Desativar' : 'Reativar' ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <form method="post" action="index.php?r=opcao/salvar" class="row g-2 align-items-center">
                <input type="hidden" name="t" value="<?= token() ?>">
                <input type="hidden" name="tipo" value="<?= $tipo ?>">
                <div class="col-md-6">
                    <input class="form-control" name="nome" maxlength="120" placeholder="Nova opção" required>
                </div>
                <?php if ($ajuda[$tipo]): ?>
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="gatilho" id="g<?= $tipo ?>">
                            <label class="form-check-label small" for="g<?= $tipo ?>">
                                <?= $tipo === 'categoria' ? 'Alerta de urgência' : 'Pede destino na rede' ?>
                            </label>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="col-md-2"><button class="btn btn-primary w-100">Adicionar</button></div>
            </form>
        </div>
    </div>
<?php endforeach; ?>
