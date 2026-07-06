<h1>Registro</h1>

<?php
$registroOld = $_SESSION['old_registro'] ?? [];
unset($_SESSION['old_registro']);
?>

<form action="index.php?page=registro&action=registrar" method="POST">
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($registroOld['nombre'] ?? '') ?>" required>

    <label for="apellidos">Apellidos</label>
    <input type="text" id="apellidos" name="apellidos" value="<?= htmlspecialchars($registroOld['apellidos'] ?? '') ?>" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars($registroOld['email'] ?? '') ?>" required>

    <label for="telefono">Teléfono</label>
    <input type="text" id="telefono" name="telefono" value="<?= htmlspecialchars($registroOld['telefono'] ?? '') ?>" required>

    <label for="fecha_nacimiento">Fecha de nacimiento</label>
    <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?= htmlspecialchars($registroOld['fecha_nacimiento'] ?? '') ?>" required>

    <label for="direccion">Dirección</label>
    <input type="text" id="direccion" name="direccion" value="<?= htmlspecialchars($registroOld['direccion'] ?? '') ?>">

    <label for="sexo">Sexo</label>
    <select id="sexo" name="sexo">
        <option value="">Selecciona una opción</option>
        <option value="hombre" <?= ($registroOld['sexo'] ?? '') === 'hombre' ? 'selected' : '' ?>>Hombre</option>
        <option value="mujer" <?= ($registroOld['sexo'] ?? '') === 'mujer' ? 'selected' : '' ?>>Mujer</option>
        <option value="otro" <?= ($registroOld['sexo'] ?? '') === 'otro' ? 'selected' : '' ?>>Otro</option>
    </select>

    <label for="usuario">Usuario</label>
    <input type="text" id="usuario" name="usuario" value="<?= htmlspecialchars($registroOld['usuario'] ?? '') ?>" required>

    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" minlength="6" required>

    <button type="submit">Registrarse</button>
</form>

<p>
    ¿Ya tienes cuenta?
    <a href="index.php?page=login">Inicia sesión</a>
</p>
