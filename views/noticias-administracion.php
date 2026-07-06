<h1>Administración de noticias</h1>

<?php if (isset($_SESSION['success'])): ?>
    <p class="success">
        <?= htmlspecialchars($_SESSION['success']) ?>
    </p>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <p class="error">
        <?= htmlspecialchars($_SESSION['error']) ?>
    </p>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<section>
    <h2>Crear noticia</h2>

    <form action="index.php?page=noticias-administracion&action=crear" method="POST" enctype="multipart/form-data">
        <label for="titulo">Titulo</label>
        <input type="text" id="titulo" name="titulo" required>

        <label for="imagen">Imagen</label>
        <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp" required>

        <label for="texto">Texto</label>
        <textarea id="texto" name="texto" rows="6" required></textarea>

        <label for="fecha">Fecha</label>
        <input type="date" id="fecha" name="fecha" value="<?= date('Y-m-d') ?>" required>

        <button type="submit">Crear noticia</button>
    </form>
</section>

<?php if (isset($noticiaEditar) && $noticiaEditar): ?>
    <section>
        <h2>Editar noticia</h2>

        <form action="index.php?page=noticias-administracion&action=actualizar" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $noticiaEditar['idNoticia'] ?>">

            <label for="editar_titulo">Titulo</label>
            <input
                type="text"
                id="editar_titulo"
                name="titulo"
                value="<?= htmlspecialchars($noticiaEditar['titulo']) ?>"
                required
            >

            <p>Imagen actual</p>
            <img
                src="<?= htmlspecialchars($noticiaEditar['imagen']) ?>"
                alt="<?= htmlspecialchars($noticiaEditar['titulo']) ?>"
                width="160"
            >

            <label for="editar_imagen">Cambiar imagen</label>
            <input type="file" id="editar_imagen" name="imagen" accept="image/jpeg,image/png,image/webp">

            <label for="editar_texto">Texto</label>
            <textarea id="editar_texto" name="texto" rows="6" required><?= htmlspecialchars($noticiaEditar['texto']) ?></textarea>

            <label for="editar_fecha">Fecha</label>
            <input
                type="date"
                id="editar_fecha"
                name="fecha"
                value="<?= htmlspecialchars($noticiaEditar['fecha']) ?>"
                required
            >

            <button type="submit">Guardar cambios</button>
            <a href="index.php?page=noticias-administracion">Cancelar</a>
        </form>
    </section>
<?php endif; ?>

<section>
    <h2>Noticias creadas</h2>

    <?php if (!empty($noticiasAdmin)): ?>
        <table>
            <thead>
                <tr>
                    <th>Titulo</th>
                    <th>Fecha</th>
                    <th>Autor</th>
                    <th>Imagen</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($noticiasAdmin as $noticia): ?>
                    <tr>
                        <td><?= htmlspecialchars($noticia['titulo']) ?></td>
                        <td><?= htmlspecialchars($noticia['fecha']) ?></td>
                        <td><?= htmlspecialchars($noticia['nombre'] . ' ' . $noticia['apellidos']) ?></td>
                        <td>
                            <img
                                src="<?= htmlspecialchars($noticia['imagen']) ?>"
                                alt="<?= htmlspecialchars($noticia['titulo']) ?>"
                                width="120"
                            >
                        </td>
                        <td>
                            <a href="index.php?page=noticias-administracion&action=editar&id=<?= $noticia['idNoticia'] ?>">
                                Editar
                            </a>
                            <form class="form-accion" action="index.php?page=noticias-administracion&action=borrar" method="POST">
                                <input type="hidden" name="id" value="<?= $noticia['idNoticia'] ?>">
                                <button type="submit">Borrar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No hay noticias creadas.</p>
    <?php endif; ?>
</section>
