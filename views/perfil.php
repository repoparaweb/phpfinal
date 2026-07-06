<h1>Mi perfil</h1>

<?php if (isset($usuario) && $usuario): ?>
    <section>
        <h2>Datos de acceso</h2>

        <p><strong>Usuario:</strong> <?= htmlspecialchars($usuario['usuario']) ?></p>
        <p><strong>Rol:</strong> <?= htmlspecialchars($usuario['rol']) ?></p>
    </section>

    <section>
        <h2>Editar datos personales</h2>

        <form action="index.php?page=perfil&action=actualizar" method="POST">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>

            <label for="apellidos">Apellidos</label>
            <input type="text" id="apellidos" name="apellidos" value="<?= htmlspecialchars($usuario['apellidos']) ?>" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>

            <label for="telefono">Teléfono</label>
            <input type="text" id="telefono" name="telefono" value="<?= htmlspecialchars($usuario['telefono']) ?>" required>

            <label for="fecha_nacimiento">Fecha de nacimiento</label>
            <input
                type="date"
                id="fecha_nacimiento"
                name="fecha_nacimiento"
                value="<?= htmlspecialchars($usuario['fecha_nacimiento']) ?>"
                required
            >

            <label for="direccion">Dirección</label>
            <input type="text" id="direccion" name="direccion" value="<?= htmlspecialchars($usuario['direccion'] ?? '') ?>">

            <label for="sexo">Sexo</label>
            <select id="sexo" name="sexo">
                <option value="">Selecciona una opción</option>
                <option value="hombre" <?= ($usuario['sexo'] ?? '') === 'hombre' ? 'selected' : '' ?>>Hombre</option>
                <option value="mujer" <?= ($usuario['sexo'] ?? '') === 'mujer' ? 'selected' : '' ?>>Mujer</option>
                <option value="otro" <?= ($usuario['sexo'] ?? '') === 'otro' ? 'selected' : '' ?>>Otro</option>
            </select>

            <button type="submit">Guardar perfil</button>
        </form>
    </section>

    <section>
        <h2>Cambiar contraseña</h2>

        <form action="index.php?page=perfil&action=cambiar-password" method="POST">
            <label for="password_actual">Contraseña actual</label>
            <input type="password" id="password_actual" name="password_actual" required>

            <label for="password_nueva">Nueva contraseña</label>
            <input type="password" id="password_nueva" name="password_nueva" minlength="6" required>

            <label for="password_confirmar">Confirmar nueva contraseña</label>
            <input type="password" id="password_confirmar" name="password_confirmar" minlength="6" required>

            <button type="submit">Cambiar contraseña</button>
        </form>
    </section>
<?php else: ?>
    <p>No se pudieron cargar los datos del perfil.</p>
<?php endif; ?>
