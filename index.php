<?php

session_start();

require_once __DIR__ . '/config/database.php';

$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? null;

$allowedPages = [
    'home' => 'views/home.php',
    'sobremi' => 'views/sobremi.php',
    'servicios' => 'views/servicios.php',
    'proyectos' => 'views/proyectos.php',
    'noticias' => 'views/noticias.php',
    'noticia-detalle' => 'views/noticia-detalle.php',
    'login' => 'views/login.php',
    'registro' => 'views/registro.php',
    'logout' => 'views/home.php',
    'citaciones' => 'views/citaciones.php',
    'perfil' => 'views/perfil.php',
    'usuarios-administracion' => 'views/usuarios-administracion.php',
    'citas-administracion' => 'views/citas-administracion.php',
    'noticias-administracion' => 'views/noticias-administracion.php',
];

if (!array_key_exists($page, $allowedPages)) {
    $page = 'home';
}

if ($page === 'logout') {
    session_unset();
    session_destroy();

    header('Location: index.php?page=home');
    exit;
}

$privatePages = ['perfil', 'citaciones'];

$adminPages = [
    'usuarios-administracion',
    'citas-administracion',
    'noticias-administracion',
];

if (in_array($page, $privatePages, true) && !isset($_SESSION['idUser'])) {
    $_SESSION['error'] = 'Debes iniciar sesion para acceder a esta pagina.';
    header('Location: index.php?page=login');
    exit;
}

if (in_array($page, $adminPages, true) && (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin')) {
    $_SESSION['error'] = 'No tienes permisos para acceder a esta pagina.';
    header('Location: index.php?page=home');
    exit;
}

if ($page === 'registro' && $action === 'registrar') {
    require_once __DIR__ . '/controllers/UsuarioController.php';

    $controller = new UsuarioController($pdo);
    $controller->registrar();
}

if ($page === 'login' && $action === 'login') {
    require_once __DIR__ . '/controllers/UsuarioController.php';

    $controller = new UsuarioController($pdo);
    $controller->login();
}

if ($page === 'perfil' && $action === 'actualizar') {
    require_once __DIR__ . '/controllers/UsuarioController.php';

    $controller = new UsuarioController($pdo);
    $controller->actualizarPerfil();
}

if ($page === 'perfil' && $action === 'cambiar-password') {
    require_once __DIR__ . '/controllers/UsuarioController.php';

    $controller = new UsuarioController($pdo);
    $controller->cambiarPassword();
}

if ($page === 'citaciones' && $action === 'crear') {
    require_once __DIR__ . '/controllers/CitaController.php';

    $controller = new CitaController($pdo);
    $controller->crear();
}

if ($page === 'citaciones' && $action === 'borrar') {
    require_once __DIR__ . '/controllers/CitaController.php';

    $controller = new CitaController($pdo);
    $controller->borrar();
}

if ($page === 'citaciones' && $action === 'actualizar') {
    require_once __DIR__ . '/controllers/CitaController.php';

    $controller = new CitaController($pdo);
    $controller->actualizar();
}

if ($page === 'usuarios-administracion' && $action === 'crear') {
    require_once __DIR__ . '/controllers/UsuarioController.php';

    $controller = new UsuarioController($pdo);
    $controller->crearAdmin();
}

if ($page === 'usuarios-administracion' && $action === 'actualizar') {
    require_once __DIR__ . '/controllers/UsuarioController.php';

    $controller = new UsuarioController($pdo);
    $controller->actualizarAdmin();
}

if ($page === 'usuarios-administracion' && $action === 'borrar') {
    require_once __DIR__ . '/controllers/UsuarioController.php';

    $controller = new UsuarioController($pdo);
    $controller->borrarAdmin();
}

if ($page === 'citas-administracion' && $action === 'crear') {
    require_once __DIR__ . '/controllers/CitaController.php';

    $controller = new CitaController($pdo);
    $controller->crearAdmin();
}

if ($page === 'citas-administracion' && $action === 'actualizar') {
    require_once __DIR__ . '/controllers/CitaController.php';

    $controller = new CitaController($pdo);
    $controller->actualizarAdmin();
}

if ($page === 'citas-administracion' && $action === 'borrar') {
    require_once __DIR__ . '/controllers/CitaController.php';

    $controller = new CitaController($pdo);
    $controller->borrarAdmin();
}

if ($page === 'noticias-administracion' && $action === 'crear') {
    require_once __DIR__ . '/controllers/NoticiaController.php';

    $controller = new NoticiaController($pdo);
    $controller->crear();
}

if ($page === 'noticias-administracion' && $action === 'borrar') {
    require_once __DIR__ . '/controllers/NoticiaController.php';

    $controller = new NoticiaController($pdo);
    $controller->borrar();
}

if ($page === 'noticias-administracion' && $action === 'actualizar') {
    require_once __DIR__ . '/controllers/NoticiaController.php';

    $controller = new NoticiaController($pdo);
    $controller->actualizar();
}

if ($page === 'perfil' && isset($_SESSION['idUser'])) {
    require_once __DIR__ . '/controllers/UsuarioController.php';

    $controller = new UsuarioController($pdo);
    $usuario = $controller->perfil();
}

if ($page === 'citaciones' && isset($_SESSION['idUser'])) {
    require_once __DIR__ . '/controllers/CitaController.php';

    $controller = new CitaController($pdo);

    if ($action === 'editar') {
        $citaEditar = $controller->editar();
    }

    $citas = $controller->index();
}

if ($page === 'noticias') {
    require_once __DIR__ . '/controllers/NoticiaController.php';

    $controller = new NoticiaController($pdo);
    $noticias = $controller->index();
}

if ($page === 'noticia-detalle') {
    require_once __DIR__ . '/controllers/NoticiaController.php';

    $controller = new NoticiaController($pdo);
    $idNoticia = (int) ($_GET['id'] ?? 0);
    $noticiaDetalle = $idNoticia > 0 ? $controller->detalle($idNoticia) : null;
}

if ($page === 'usuarios-administracion') {
    require_once __DIR__ . '/controllers/UsuarioController.php';

    $controller = new UsuarioController($pdo);

    if ($action === 'editar') {
        $usuarioEditar = $controller->editarAdmin();
    }

    $usuariosAdmin = $controller->administracion();
}

if ($page === 'citas-administracion') {
    require_once __DIR__ . '/controllers/CitaController.php';
    require_once __DIR__ . '/controllers/UsuarioController.php';

    $citaController = new CitaController($pdo);
    $usuarioController = new UsuarioController($pdo);

    if ($action === 'editar') {
        $citaEditarAdmin = $citaController->editarAdmin();
    }

    $citasAdmin = $citaController->adminIndex();
    $usuariosCitas = $usuarioController->administracion();
}

if ($page === 'noticias-administracion') {
    require_once __DIR__ . '/controllers/NoticiaController.php';

    $controller = new NoticiaController($pdo);

    if ($action === 'editar') {
        $noticiaEditar = $controller->editar();
    }

    $noticiasAdmin = $controller->index();
}

$view = $allowedPages[$page];

require_once __DIR__ . '/views/layouts/main.php';
