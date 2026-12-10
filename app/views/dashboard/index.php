<?php
/**
 * @var array $i Indicadores (Atendimento::indicadores)
 */
$cards = [
    ['Estudantes cadastrados', $i['estudantes'], 'people'],
    ['Estudantes atendidos',   $i['atendidos'],  'person-check'],
    ['Atendimentos',           $i['total'],      'journal-text'],
    ['Em aberto',              $i['abertos'],    'hourglass-split'],
    ['Concluídos',             $i['concluidos'], 'check-circle'],
    ['Retornos em 7 dias',     $i['proximos'],   'calendar-event'],
    ['Encaminhamentos pendentes',  $i['enc_pendentes'],  'send'],
    ['Encaminhamentos concluídos', $i['enc_concluidos'], 'send-check'],
];
$categorias = array_column($i['categorias'], 'categoria');
$quantidades = array_map('intval', array_column($i['categorias'], 'n'));
$meses = array_map(fn($m) => substr($m['mes'], 5, 2) . '/' . substr($m['mes'], 0, 4), $i['meses']);
$porMes = array_map('intval', array_column($i['meses'], 'n'));
$maxEtapa = $i['etapas'] ? max($i['etapas']) : 1;
?>
<h1 class="h3 mb-3 text-integra">Painel de acompanhamento</h1>

<?php if ($i['urgentes'] > 0): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <b><?= (int) $i['urgentes'] ?> caso(s) urgente(s)</b> em aberto.
        Siga o protocolo de proteção e use o encaminhamento imediato.
    </div>
<?php endif; ?>

<?php if ($i['atrasados'] > 0): ?>
    <div class="alert alert-warning">
        <i class="bi bi-clock-history"></i>
        <b><?= (int) $i['atrasados'] ?> retorno(s) atrasado(s).</b>
        Veja a <a href="index.php?r=agenda" class="alert-link">Agenda</a>.
    </div>
<?php endif; ?>

<?php if ($i['enc_atrasados'] > 0): ?>
    <div class="alert alert-warning">
        <i class="bi bi-send-exclamation"></i>
        <b><?= (int) $i['enc_atrasados'] ?> encaminhamento(s) com prazo vencido.</b>
        Veja a <a href="index.php?r=agenda" class="alert-link">Agenda</a>.
    </div>
<?php endif; ?>

<div class="row g-3 mb-3">
    <?php foreach ($cards as [$titulo, $valor, $icone]): ?>
        <div class="col-6 col-md-3">
            <div class="card kpi text-center shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-<?= $icone ?> fs-3 text-primary"></i>
                    <div class="fs-2 fw-bold"><?= (int) $valor ?></div>
                    <small class="text-muted"><?= $titulo ?></small>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h5">Demandas por categoria</h2>
                <?php if ($categorias): ?>
                    <div style="height: <?= max(180, count($categorias) * 52 + 40) ?>px">
                        <canvas id="grafico"
                                data-labels="<?= e(json_encode($categorias)) ?>"
                                data-values="<?= e(json_encode($quantidades)) ?>"></canvas>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Sem atendimentos registrados.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h2 class="h5">Atendimentos por mês</h2>
                <?php if ($meses): ?>
                    <div style="height: 200px">
                        <canvas id="graficoMes"
                                data-labels="<?= e(json_encode($meses)) ?>"
                                data-values="<?= e(json_encode($porMes)) ?>"></canvas>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Sem dados no período.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h5">Situação dos planos (em aberto)</h2>
                <?php foreach (Atendimento::ETAPAS as $chave => $nome): ?>
                    <?php $n = (int) ($i['etapas'][$chave] ?? 0); ?>
                    <?php if ($n > 0): ?>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small">
                                <span><?= e($nome) ?></span><b><?= $n ?></b>
                            </div>
                            <div class="progress" style="height: 6px">
                                <div class="progress-bar" style="width: <?= round($n / $maxEtapa * 100) ?>%"></div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if (!$i['etapas']): ?>
                    <p class="text-muted mb-0">Nenhum plano em aberto.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
