<?php
/**
 * @var array|null  $est  Estudante em edição (null = novo cadastro)
 * @var string|null $erro Mensagem de validação
 */
$valor = fn(string $campo) => e($est[$campo] ?? '');
$apoio = !empty($est['apoio']);
?>
<h1 class="h3 text-integra"><?= $est ? 'Editar' : 'Novo' ?> estudante</h1>
<p class="text-muted">Colete apenas o necessário para o atendimento (minimização de dados, LGPD).</p>

<form method="post" action="index.php?r=estudante/salvar" class="card shadow-sm p-3" data-wizard>
    <?php if ($erro): ?>
        <div class="alert alert-danger"><?= e($erro) ?></div>
    <?php endif; ?>

    <input type="hidden" name="t" value="<?= token() ?>">
    <input type="hidden" name="id" value="<?= (int) ($est['id'] ?? 0) ?>">

    <ul class="nav nav-pills mb-3 gap-1">
        <li class="nav-item"><span class="nav-link pill">1. Identificação</span></li>
        <li class="nav-item"><span class="nav-link pill">2. Família e responsáveis</span></li>
        <li class="nav-item"><span class="nav-link pill">3. Acessibilidade</span></li>
    </ul>

    <!-- Passo 1 -->
    <div class="passo row g-3">
        <div class="col-md-8">
            <label class="form-label">Nome completo</label>
            <input class="form-control" name="nome" required value="<?= $valor('nome') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Data de nascimento</label>
            <input type="date" class="form-control" name="nascimento" required
                   max="<?= date('Y-m-d') ?>" value="<?= $valor('nascimento') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Matrícula (identificação institucional)</label>
            <input class="form-control" name="matricula" maxlength="30" value="<?= $valor('matricula') ?>">
        </div>
        <div class="col-md-8">
            <label class="form-label">Unidade escolar</label>
            <input class="form-control" name="unidade" maxlength="100" value="<?= $valor('unidade') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Etapa de ensino</label>
            <select class="form-select" name="etapa_ensino">
                <?php foreach (Estudante::ETAPAS_ENSINO as $etapa): ?>
                    <option <?= ($est['etapa_ensino'] ?? 'Ensino Médio') === $etapa ? 'selected' : '' ?>><?= $etapa ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Turma</label>
            <input class="form-control" name="turma" required maxlength="20" value="<?= $valor('turma') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Turno</label>
            <select class="form-select" name="turno">
                <?php foreach (['Manhã', 'Tarde', 'Noite'] as $turno): ?>
                    <option <?= ($est['turno'] ?? '') === $turno ? 'selected' : '' ?>><?= $turno ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <!-- Passo 2 -->
    <div class="passo row g-3">
        <div class="col-md-8">
            <label class="form-label">Responsável legal</label>
            <input class="form-control" name="responsavel" value="<?= $valor('responsavel') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Contato</label>
            <input class="form-control" name="contato" data-mask="tel"
                   placeholder="(31) 90000-0000" value="<?= $valor('contato') ?>">
        </div>
        <div class="col-12">
            <label class="form-label">Composição familiar e informações sociofamiliares relevantes</label>
            <textarea class="form-control" name="composicao_familiar" rows="4"
                      placeholder="Apenas o que for necessário ao atendimento."><?= $valor('composicao_familiar') ?></textarea>
        </div>
        <div class="col-12">
            <label class="form-label">Histórico de atendimentos e encaminhamentos institucionais anteriores (se houver)</label>
            <textarea class="form-control" name="historico_previo" rows="3"
                      placeholder="Ex.: acompanhamento anterior na rede, ano e instituição."><?= $valor('historico_previo') ?></textarea>
        </div>
    </div>

    <!-- Passo 3 -->
    <div class="passo row g-3">
        <div class="col-12">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="apoio" id="apoio" <?= $apoio ? 'checked' : '' ?>>
                <label class="form-check-label" for="apoio">O estudante necessita de apoio ou recursos de acessibilidade</label>
            </div>
        </div>
        <div class="col-12 <?= $apoio ? '' : 'd-none' ?>" id="boxAcessibilidade">
            <label class="form-label">Descreva as necessidades de apoio</label>
            <textarea class="form-control" name="acessibilidade" rows="3"><?= $valor('acessibilidade') ?></textarea>
        </div>
        <div class="col-12">
            <div class="alert alert-info small mb-0">
                <i class="bi bi-info-circle"></i> As informações cadastradas servem apenas à finalidade do atendimento
                e ficam protegidas por perfil de acesso.
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-3">
        <button type="button" class="btn btn-outline-secondary btn-voltar">Voltar</button>
        <div>
            <a class="btn btn-link" href="index.php?r=estudante">Cancelar</a>
            <button type="button" class="btn btn-primary btn-proximo">Próximo</button>
            <button class="btn btn-success btn-salvar">Salvar</button>
        </div>
    </div>
</form>
