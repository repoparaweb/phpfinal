<?php if (isset($noticiaDetalle) && $noticiaDetalle): ?>
    <article class="noticia-detalle">
        <h1><?= htmlspecialchars($noticiaDetalle['titulo']) ?></h1>

        <p class="noticia-meta">
            Publicado el <?= htmlspecialchars($noticiaDetalle['fecha']) ?>
            por <?= htmlspecialchars($noticiaDetalle['nombre'] . ' ' . $noticiaDetalle['apellidos']) ?>
        </p>

        <?php if (!empty($noticiaDetalle['imagen'])): ?>
            <img
                src="<?= htmlspecialchars($noticiaDetalle['imagen']) ?>"
                alt="<?= htmlspecialchars($noticiaDetalle['titulo']) ?>"
            >
        <?php endif; ?>

        <div class="noticia-contenido">
            <?= nl2br(htmlspecialchars($noticiaDetalle['texto'])) ?>
        </div>

        <a class="text-link" href="index.php?page=noticias">Volver a noticias</a>
    </article>
<?php else: ?>
    <h1>Noticia no encontrada</h1>
    <p>La noticia que intentas consultar no existe o ya no está disponible.</p>
    <a class="text-link" href="index.php?page=noticias">Volver a noticias</a>
<?php endif; ?>
