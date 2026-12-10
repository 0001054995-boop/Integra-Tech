<?php
/**
 * @var array $a     Atendimento em edição
 * @var array $acoes Tipos de ação disponíveis
 */
?>
<h1 class="h3 text-integra">Editar registro de atendimento</h1>
<p class="text-muted">Toda alteração fica registrada no histórico (valor antes e depois).</p>

<form method="post" action="index.php?r=atendimento/atualizar" class="card shadow-sm p-3">
    <input type="hidden" name="t" value="<?= token() ?>">
    <input type="hidden" name="id" value="<?= $a['id'] ?>">

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Modalidade</label>
            <select class="form-select" name="modalidade">
                <?php foreach (Atendimento::MODALIDADES as $m): ?>
                    <option <?= $a['modalidade'] === $m ? 'selected' : '' ?>><?= $m ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-8">
            <label class="form-label">Tipo de ação</label>
            <select class="form-select" name="tipo_acao">
                <?php foreach ($acoes as $acao): ?>
                    <option <?= $a['tipo_acao'] === $acao ? 'selected' : '' ?>><?= e($acao) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label">Descrição objetiva da intervenção</label>
            <textarea class="form-control" name="descricao" rows="4" required><?= e($a['descricao']) ?></textarea>
        </div>
        <div class="col-md-8">
            <label class="form-label">Responsável pelo acompanhamento</label>
            <input class="form-control" name="responsavel" maxlength="100" value="<?= e($a['responsavel']) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Retorno / prazo</label>
            <input type="date" class="form-control" name="retorno" value="<?= e($a['retorno']) ?>">
        </div>
    </div>

    <div class="mt-3">
        <button class="btn btn-primary">Salvar alterações</button>
        <a class="btn btn-link" href="index.php?r=estudante/ver&id=<?= $a['estudante_id'] ?>">Cancelar</a>
    </div>
</form>
