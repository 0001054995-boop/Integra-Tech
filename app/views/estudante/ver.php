<?php
/**
 * @var array $est      Estudante
 * @var array $hist     Histórico de atendimentos
 * @var array $encs     Encaminhamentos agrupados por atendimento
 * @var array $cats     Categorias ativas (id, nome, gatilho)
 * @var array $acoes    Tipos de ação ativos (id, nome, gatilho)
 * @var array $destinos Destinos ativos na rede de proteção
 * @var array $u        Usuário logado
 */
$etapas = array_keys(Atendimento::ETAPAS);
$posicaoEncaminhamento = array_search('encaminhamento', $etapas);
$idade = (new DateTime($est['nascimento']))->diff(new DateTime())->y;
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h3 text-integra mb-0"><?= e($est['nome']) ?></h1>

    <div>
        <a class="btn btn-sm btn-outline-primary" href="index.php?r=estudante/editar&id=<?= $est['id'] ?>">
            <i class="bi bi-pencil"></i> Editar
        </a>

        <?php if ($u['perfil'] === 'psicologo'): ?>
            <form method="post" action="index.php?r=estudante/excluir" class="d-inline"
                  data-confirm="Excluir o estudante e todo o histórico?">
                <input type="hidden" name="t" value="<?= token() ?>">
                <input type="hidden" name="id" value="<?= $est['id'] ?>">
                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Excluir</button>
            </form>
        <?php endif; ?>

        <a class="btn btn-sm btn-link" href="index.php?r=estudante">Voltar</a>
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="row g-2 small">
            <div class="col-md-4"><b>Idade:</b> <?= $idade ?> anos (<?= dt($est['nascimento']) ?>)</div>
            <div class="col-md-4"><b>Matrícula:</b> <?= e($est['matricula'] ?: '—') ?></div>
            <div class="col-md-4"><b>Unidade:</b> <?= e($est['unidade'] ?: '—') ?></div>
            <div class="col-md-4"><b>Etapa:</b> <?= e($est['etapa_ensino']) ?></div>
            <div class="col-md-4"><b>Turma:</b> <?= e($est['turma']) ?> · <?= e($est['turno']) ?></div>
            <div class="col-md-4"><b>Responsável:</b> <?= e($est['responsavel'] ?: '—') ?> · <?= e($est['contato']) ?></div>
            <?php if ($est['composicao_familiar']): ?>
                <div class="col-12"><b>Composição familiar:</b> <?= e($est['composicao_familiar']) ?></div>
            <?php endif; ?>
            <?php if ($est['historico_previo']): ?>
                <div class="col-12"><b>Histórico institucional anterior:</b> <?= e($est['historico_previo']) ?></div>
            <?php endif; ?>
            <?php if ($est['apoio']): ?>
                <div class="col-12">
                    <span class="badge text-bg-info">Apoio / acessibilidade</span>
                    <?= e($est['acessibilidade']) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<form method="post" action="index.php?r=atendimento/salvar" class="card shadow-sm p-3 mb-4">
    <h2 class="h5">Registrar atendimento</h2>
    <input type="hidden" name="t" value="<?= token() ?>">
    <input type="hidden" name="estudante_id" value="<?= $est['id'] ?>">

    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label">Data</label>
            <input type="date" class="form-control" name="data" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Modalidade</label>
            <select class="form-select" name="modalidade">
                <?php foreach (Atendimento::MODALIDADES as $m): ?><option><?= $m ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Tipo de ação</label>
            <select class="form-select" name="tipo_acao">
                <?php foreach ($acoes as $acao): ?>
                    <option data-gatilho="<?= e($acao['gatilho']) ?>"><?= e($acao['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-12">
            <label class="form-label">Categorias da demanda (marque uma ou mais)</label>
            <div class="row">
                <?php foreach ($cats as $n => $categoria): ?>
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="categorias[]"
                                   id="cat<?= $n ?>" value="<?= e($categoria['nome']) ?>"
                                   data-gatilho="<?= e($categoria['gatilho']) ?>">
                            <label class="form-check-label small" for="cat<?= $n ?>"><?= e($categoria['nome']) ?></label>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="form-text">As categorias organizam o atendimento e não representam diagnóstico.</div>
            <div class="alert alert-danger small mt-2 mb-0 d-none" id="avisoViolencia">
                <i class="bi bi-exclamation-triangle-fill"></i>
                Esta categoria indica situação prioritária: o caso será marcado como urgente.
                Avalie o encaminhamento imediato à rede de proteção.
            </div>
        </div>

        <div class="col-12">
            <label class="form-label">Descrição objetiva da intervenção</label>
            <textarea class="form-control" name="descricao" rows="3" required></textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">Encaminhamento (opcional)</label>
            <input class="form-control" name="encaminhamento" maxlength="200"
                   placeholder="Ex.: reunião com responsáveis">
        </div>
        <div class="col-md-6 d-none" id="boxRede">
            <label class="form-label">Destino na rede de proteção</label>
            <select class="form-select" name="destino_rede">
                <option value="">Selecione</option>
                <?php foreach ($destinos as $destino): ?><option><?= e($destino) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label">Responsável pelo acompanhamento</label>
            <input class="form-control" name="responsavel" maxlength="100">
        </div>
        <div class="col-md-3">
            <label class="form-label">Retorno / prazo</label>
            <input type="date" class="form-control" name="retorno">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="urgente" id="urgente">
                <label class="form-check-label text-danger" for="urgente">
                    Situação urgente (habilita o encaminhamento imediato)
                </label>
            </div>
        </div>
    </div>

    <div class="mt-3"><button class="btn btn-primary">Registrar</button></div>
</form>

<h2 class="h5">Histórico</h2>

<?php foreach ($hist as $h): ?>
    <?php
    $posicao = array_search($h['etapa'], $etapas);
    $progresso = round($posicao / (count($etapas) - 1) * 100);
    $emAberto = $h['status'] === 'aberto';
    $podeLer = $h['profissional_perfil'] === $u['perfil'];
    $meu = (int) $h['usuario_id'] === (int) $u['id'];
    $lista = $encs[$h['id']] ?? [];
    ?>
    <div class="card shadow-sm mb-3 <?= $h['urgente'] && $emAberto ? 'border-danger' : '' ?>">
        <div class="card-body">
            <div class="d-flex justify-content-between flex-wrap">
                <b><?= dt($h['data_atendimento']) ?> · <?= e($h['tipo_acao']) ?> (<?= e($h['modalidade']) ?>)</b>
                <span>
                    <?php if ($h['urgente']): ?><span class="badge text-bg-danger">Urgente</span><?php endif; ?>
                    <?php if ($h['continuidade']): ?><span class="badge text-bg-info">Em continuidade</span><?php endif; ?>
                    <span class="badge text-bg-<?= $emAberto ? 'warning' : 'success' ?>"><?= e($h['status']) ?></span>
                </span>
            </div>

            <small class="text-muted">
                Por <?= e($h['profissional']) ?> (<?= e(Usuario::PERFIS[$h['profissional_perfil']]) ?>)
                <?php if ($meu): ?>
                    · <a href="index.php?r=atendimento/editar&id=<?= $h['id'] ?>">Editar registro</a>
                <?php endif; ?>
            </small>

            <div class="mt-2">
                <?php foreach (explode(' | ', (string) $h['categorias']) as $categoria): ?>
                    <span class="badge rounded-pill text-bg-light border"><?= e($categoria) ?></span>
                <?php endforeach; ?>
            </div>

            <div class="progress my-2" style="height: 8px">
                <div class="progress-bar" style="width: <?= $progresso ?>%"></div>
            </div>
            <small>Etapa: <b><?= e(Atendimento::ETAPAS[$h['etapa']]) ?></b></small>

            <?php if ($podeLer): ?>
                <p class="mt-2 mb-1"><?= nl2br(e($h['descricao'])) ?></p>
            <?php else: ?>
                <p class="text-muted mt-2 mb-1">
                    <i class="bi bi-lock"></i> Registro técnico restrito ao profissional da área que o produziu (sigilo profissional).
                </p>
            <?php endif; ?>

            <p class="mb-1 small">
                <?php if ($h['responsavel']): ?>Responsável: <?= e($h['responsavel']) ?> · <?php endif; ?>
                Retorno: <?= dt($h['retorno']) ?>
            </p>

            <!-- Encaminhamentos -->
            <div class="mt-3">
                <b class="small">Encaminhamentos</b>
                <?php foreach ($lista as $en): ?>
                    <?php $pendente = $en['status'] === 'pendente'; ?>
                    <div class="d-flex justify-content-between align-items-center gap-2 border rounded p-2 mt-1 small">
                        <div>
                            <span class="badge text-bg-<?= $pendente ? 'warning' : 'success' ?>"><?= e($en['status']) ?></span>
                            <?= e($en['descricao']) ?>
                            <?php if ($en['destino']): ?> → <b><?= e($en['destino']) ?></b><?php endif; ?>
                            <span class="text-muted">
                                <?php if ($en['responsavel']): ?>· Resp.: <?= e($en['responsavel']) ?><?php endif; ?>
                                · Prazo: <?= dt($en['prazo']) ?>
                            </span>
                        </div>
                        <?php if ($pendente): ?>
                            <form method="post" action="index.php?r=encaminhamento/concluir">
                                <input type="hidden" name="t" value="<?= token() ?>">
                                <input type="hidden" name="id" value="<?= $en['id'] ?>">
                                <button class="btn btn-sm btn-outline-success text-nowrap">Concluir</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <?php if (!$lista): ?>
                    <div class="text-muted small">Nenhum encaminhamento registrado.</div>
                <?php endif; ?>

                <?php if ($emAberto): ?>
                    <details class="mt-2">
                        <summary class="small text-primary" style="cursor: pointer">+ Adicionar encaminhamento</summary>
                        <form method="post" action="index.php?r=encaminhamento/salvar" class="row g-2 mt-1">
                            <input type="hidden" name="t" value="<?= token() ?>">
                            <input type="hidden" name="atendimento_id" value="<?= $h['id'] ?>">
                            <div class="col-md-5">
                                <input class="form-control form-control-sm" name="descricao" maxlength="200"
                                       placeholder="O que será feito" required>
                            </div>
                            <div class="col-md-3">
                                <select class="form-select form-select-sm" name="destino">
                                    <option value="">Destino (opcional)</option>
                                    <?php foreach ($destinos as $destino): ?><option><?= e($destino) ?></option><?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input class="form-control form-control-sm" name="responsavel" maxlength="100" placeholder="Responsável">
                            </div>
                            <div class="col-md-2">
                                <input type="date" class="form-control form-control-sm" name="prazo" min="<?= date('Y-m-d') ?>" title="Prazo">
                            </div>
                            <div class="col-12"><button class="btn btn-sm btn-primary">Adicionar</button></div>
                        </form>
                    </details>
                <?php endif; ?>
            </div>

            <?php if ($emAberto): ?>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <form method="post" action="index.php?r=atendimento/avancar">
                        <input type="hidden" name="t" value="<?= token() ?>">
                        <input type="hidden" name="id" value="<?= $h['id'] ?>">
                        <button class="btn btn-sm btn-outline-primary">
                            <?= $h['etapa'] === 'monitoramento' ? 'Encerrar acompanhamento' : 'Avançar etapa' ?>
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </form>

                    <?php if ($h['etapa'] === 'monitoramento'): ?>
                        <form method="post" action="index.php?r=atendimento/continuar" class="d-flex gap-1">
                            <input type="hidden" name="t" value="<?= token() ?>">
                            <input type="hidden" name="id" value="<?= $h['id'] ?>">
                            <input type="date" name="retorno" class="form-control form-control-sm" required
                                   min="<?= date('Y-m-d') ?>" title="Novo retorno">
                            <button class="btn btn-sm btn-outline-info text-nowrap">Manter em continuidade</button>
                        </form>
                    <?php endif; ?>

                    <?php if ($h['urgente'] && $posicao < $posicaoEncaminhamento): ?>
                        <form method="post" action="index.php?r=atendimento/imediato"
                              data-confirm="Acionar o encaminhamento imediato à rede de proteção?">
                            <input type="hidden" name="t" value="<?= token() ?>">
                            <input type="hidden" name="id" value="<?= $h['id'] ?>">
                            <button class="btn btn-sm btn-danger"><i class="bi bi-lightning-fill"></i> Encaminhamento imediato</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>

<?php if (!$hist): ?>
    <p class="text-muted">Nenhum atendimento registrado.</p>
<?php endif; ?>
