<nav>
    <a class="<?= ($page ?? '') === 'home' ? 'active' : '' ?>" href="index.php?page=home">Inicio</a>
    <a class="<?= ($page ?? '') === 'sobremi' ? 'active' : '' ?>" href="index.php?page=sobremi">Sobre mí</a>
    <a class="<?= ($page ?? '') === 'servicios' ? 'active' : '' ?>" href="index.php?page=servicios">Servicios</a>
    <a class="<?= ($page ?? '') === 'proyectos' ? 'active' : '' ?>" href="index.php?page=proyectos">Proyectos</a>
    <a class="<?= ($page ?? '') === 'noticias' ? 'active' : '' ?>" href="index.php?page=noticias">Noticias</a>
    <a class="<?= ($page ?? '') === 'registro' ? 'active' : '' ?>" href="index.php?page=registro">Registro</a>
    <a class="<?= ($page ?? '') === 'login' ? 'active' : '' ?>" href="index.php?page=login">Iniciar sesión</a>
</nav>
