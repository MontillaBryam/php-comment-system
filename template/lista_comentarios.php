<?php
// Autor: Hadi
// Usa las variables $comentarios y $total que se crean en comentarios.php
?>
<section class="mt-5" aria-labelledby="titulo-lista">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 id="titulo-lista" class="lista-titulo">Comentarios publicados</h2>
        <span class="contador"><?php echo $total; ?> <?php echo $total == 1 ? 'comentario' : 'comentarios'; ?></span>
    </div>

    <?php if ($total == 0) { ?>
        <div class="vacio">
            Todavía no hay comentarios. Escribe el primero en el formulario.
        </div>
    <?php } else { ?>
        <?php foreach ($comentarios as $c) { ?>
            <article class="comentario">
                <div class="avatar" aria-hidden="true">
                    <?php echo htmlspecialchars(mb_strtoupper(mb_substr(trim($c['nombre']), 0, 1, 'UTF-8'), 'UTF-8')); ?>
                </div>
                <div>
                    <p class="autor"><?php echo htmlspecialchars($c['nombre']); ?></p>
                    <time class="fecha" datetime="<?php echo date('c', strtotime($c['fecha'])); ?>">
                        <?php echo date('d/m/Y H:i', strtotime($c['fecha'])); ?>
                    </time>
                    <p class="texto"><?php echo nl2br(htmlspecialchars($c['texto'])); ?></p>
                </div>
            </article>
        <?php } ?>
    <?php } ?>
</section>