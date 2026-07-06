<?php
if (!isset($view)) {
    $view = 'views/home.php';
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campins Developer</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="page-<?= htmlspecialchars($page ?? 'home') ?>">
    <!-- con htmlspecialchars($page ?? 'home') convierto el codigo a html para evitar inyecciones de codigo malicioso -->

    <header>
        <a class="brand" href="index.php?page=home">
            <span class="brand-mark">&lt;/&gt;</span>
            <span>
                <strong>Campins</strong>
                <small>Developer</small>
            </span>
        </a>

        <?php
        // Mostrar el menú de navegación según el rol del usuario
        if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin') {
            require_once 'views/layouts/menu_admin.php';
        } elseif (isset($_SESSION['rol']) && $_SESSION['rol'] === 'user') {
            require_once 'views/layouts/menu_user.php';
        } else {
            require_once 'views/layouts/menu_guest.php';
        }
        ?>
    </header>

    <main>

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

        <?php require_once $view; ?>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Campins Developer</p>
    </footer>

</body>

</html>