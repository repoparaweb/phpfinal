<nav>
    <a class="<?= ($page ?? '') === 'home' ? 'active' : '' ?>" href="index.php?page=home">Inicio</a>
    <a class="<?= ($page ?? '') === 'noticias' ? 'active' : '' ?>" href="index.php?page=noticias">Noticias</a>
    <a class="<?= ($page ?? '') === 'usuarios-administracion' ? 'active' : '' ?>" href="index.php?page=usuarios-administracion">Usuarios</a>
    <a class="<?= ($page ?? '') === 'citas-administracion' ? 'active' : '' ?>" href="index.php?page=citas-administracion">Citas</a>
    <a class="<?= ($page ?? '') === 'noticias-administracion' ? 'active' : '' ?>" href="index.php?page=noticias-administracion">Noticias admin</a>
    <a class="<?= ($page ?? '') === 'perfil' ? 'active' : '' ?>" href="index.php?page=perfil">Perfil</a>
    <a href="index.php?page=logout">Cerrar sesión</a>
</nav>
