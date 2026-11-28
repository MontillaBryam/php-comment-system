<?php
// Autor: Hadi
// Usa las variables $comentarios y $total que se crean en comentarios.php
?>
<section class="mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Comentarios publicados</h3>
        <span class="badge bg-primary badge-primary fs-6"><?php echo $total; ?> comentarios</span>
    </div>

    <?php if ($total == 0) { ?>
        <div class="alert alert-secondary">
            Todavía no hay comentarios. Escribe el primero en el formulario.
        </div>
    <?php } else { ?>
        <?php foreach ($comentarios as $c) { ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($c['nombre']); ?></h5>
                    <h6 class="card-subtitle mb-2 text-muted">
                        <?php echo date('d/m/y H:i' , strtotime($c['fecha'])); ?>
                    </h6>
                    <p class="card-text"><?php echo nl2br( htmlspecialchars($c['texto'])); ?></p>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
</section>
