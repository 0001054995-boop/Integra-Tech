<?php
/**
 * @var int    $codigo Código HTTP
 * @var string $titulo Título do erro
 * @var string $texto  Explicação
 */
?>
<div class="container py-5 text-center">
    <div class="display-1 fw-bold text-integra"><?= (int) $codigo ?></div>
    <h1 class="h3"><?= e($titulo) ?></h1>
    <p class="text-muted"><?= e($texto) ?></p>
    <a class="btn btn-primary" href="index.php?r=dashboard"><i class="bi bi-house"></i> Voltar ao início</a>
</div>
