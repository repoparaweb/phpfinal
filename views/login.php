<h1>Iniciar sesión</h1>

<form action="index.php?page=login&action=login" method="POST">
    <label for="usuario">Usuario</label>
    <input type="text" id="usuario" name="usuario" required>

    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Entrar</button>
</form>

<p>
    ¿No tienes cuenta?
    <a href="index.php?page=registro">Regístrate</a>
</p>
