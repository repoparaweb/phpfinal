<nav>
    <a class="<?= ($page ?? '') === 'home' ? 'active' : '' ?>" href="index.php?page=home">Inicio</a>
    <a class="<?= ($page ?? '') === 'noticias' ? 'active' : '' ?>" href="index.php?page=noticias">Noticias</a>
    <a class="<?= ($page ?? '') === 'citaciones' ? 'active' : '' ?>" href="index.php?page=citaciones">Citaciones</a>
    <a class="<?= ($page ?? '') === 'perfil' ? 'active' : '' ?>" href="index.php?page=perfil">Perfil</a>
    <a href="index.php?page=logout">Cerrar sesión</a>
</nav>
