<h1>Noticias</h1>

<?php if (!empty($noticias)): ?>
    <section class="noticias-grid">
        <?php foreach ($noticias as $noticia): ?>
            <article class="noticia-card">
                <h2><?= htmlspecialchars($noticia['titulo']) ?></h2>

                <p class="noticia-meta">
                    Publicado el <?= htmlspecialchars($noticia['fecha']) ?>
                    por <?= htmlspecialchars($noticia['nombre'] . ' ' . $noticia['apellidos']) ?>
                </p>

                <?php if (!empty($noticia['imagen'])): ?>
                    <img
                        src="<?= htmlspecialchars($noticia['imagen']) ?>"
                        alt="<?= htmlspecialchars($noticia['titulo']) ?>"
                    >
                <?php endif; ?>

                <p class="noticia-texto"><?= nl2br(htmlspecialchars($noticia['texto'])) ?></p>

                <a class="text-link" href="index.php?page=noticia-detalle&id=<?= $noticia['idNoticia'] ?>">
                    Leer noticia
                </a>
            </article>
        <?php endforeach; ?>
    </section>
<?php else: ?>
    <p>No hay noticias publicadas todavia.</p>
<?php endif; ?>
