<form action="comentarios.php" class="card card-body" method="post">
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input id="nombre" name="nombre" class="form-control" placeholder="¿Cómo te llamas?" maxlength="60" autocomplete="name">
    </div>
    <div class="mb-3">
        <label for="comentario" class="form-label">Comentario</label>
        <textarea id="comentario" name="comentario" class="form-control" rows="4" placeholder="Cuéntanos qué piensas"></textarea>
    </div>
    <button type="submit" name="publicar" class="btn btn-primary align-self-start">Publicar comentario</button>
</form>