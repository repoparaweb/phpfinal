<h1>Administración de usuarios</h1>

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
    <h2>Crear usuario</h2>

    <form action="index.php?page=usuarios-administracion&action=crear" method="POST">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="apellidos">Apellidos</label>
        <input type="text" id="apellidos" name="apellidos" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="telefono">Teléfono</label>
        <input type="text" id="telefono" name="telefono" required>

        <label for="fecha_nacimiento">Fecha de nacimiento</label>
        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>

        <label for="direccion">Dirección</label>
        <input type="text" id="direccion" name="direccion">

        <label for="sexo">Sexo</label>
        <select id="sexo" name="sexo">
            <option value="">Selecciona una opcion</option>
            <option value="hombre">Hombre</option>
            <option value="mujer">Mujer</option>
            <option value="otro">Otro</option>
        </select>

        <label for="usuario">Usuario</label>
        <input type="text" id="usuario" name="usuario" required>

        <label for="password">Contrasena</label>
        <input type="password" id="password" name="password" required>

        <label for="rol">Rol</label>
        <select id="rol" name="rol" required>
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>

        <button type="submit">Crear usuario</button>
    </form>
</section>

<?php if (isset($usuarioEditar) && $usuarioEditar): ?>
    <section>
        <h2>Editar usuario</h2>

        <form action="index.php?page=usuarios-administracion&action=actualizar" method="POST">
            <input type="hidden" name="id" value="<?= $usuarioEditar['idUser'] ?>">

            <label for="editar_nombre">Nombre</label>
            <input type="text" id="editar_nombre" name="nombre" value="<?= htmlspecialchars($usuarioEditar['nombre']) ?>" required>

            <label for="editar_apellidos">Apellidos</label>
            <input type="text" id="editar_apellidos" name="apellidos" value="<?= htmlspecialchars($usuarioEditar['apellidos']) ?>" required>

            <label for="editar_email">Email</label>
            <input type="email" id="editar_email" name="email" value="<?= htmlspecialchars($usuarioEditar['email']) ?>" required>

            <label for="editar_telefono">Teléfono</label>
            <input type="text" id="editar_telefono" name="telefono" value="<?= htmlspecialchars($usuarioEditar['telefono']) ?>" required>

            <label for="editar_fecha_nacimiento">Fecha de nacimiento</label>
            <input type="date" id="editar_fecha_nacimiento" name="fecha_nacimiento" value="<?= htmlspecialchars($usuarioEditar['fecha_nacimiento']) ?>" required>

            <label for="editar_direccion">Dirección</label>
            <input type="text" id="editar_direccion" name="direccion" value="<?= htmlspecialchars($usuarioEditar['direccion'] ?? '') ?>">

            <label for="editar_sexo">Sexo</label>
            <select id="editar_sexo" name="sexo">
                <option value="">Selecciona una opcion</option>
                <option value="hombre" <?= $usuarioEditar['sexo'] === 'hombre' ? 'selected' : '' ?>>Hombre</option>
                <option value="mujer" <?= $usuarioEditar['sexo'] === 'mujer' ? 'selected' : '' ?>>Mujer</option>
                <option value="otro" <?= $usuarioEditar['sexo'] === 'otro' ? 'selected' : '' ?>>Otro</option>
            </select>

            <label for="editar_usuario">Usuario</label>
            <input type="text" id="editar_usuario" name="usuario" value="<?= htmlspecialchars($usuarioEditar['usuario']) ?>" required>

            <label for="editar_password">Nueva contraseña</label>
            <input type="password" id="editar_password" name="password">

            <label for="editar_rol">Rol</label>
            <select id="editar_rol" name="rol" required>
                <option value="user" <?= $usuarioEditar['rol'] === 'user' ? 'selected' : '' ?>>User</option>
                <option value="admin" <?= $usuarioEditar['rol'] === 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>

            <button type="submit">Guardar cambios</button>
            <a href="index.php?page=usuarios-administracion">Cancelar</a>
        </form>
    </section>
<?php endif; ?>

<section>
    <h2>Usuarios registrados</h2>

    <?php if (!empty($usuariosAdmin)): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Rol</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuariosAdmin as $usuario): ?>
                    <tr>
                        <td><?= htmlspecialchars($usuario['idUser']) ?></td>
                        <td><?= htmlspecialchars($usuario['usuario']) ?></td>
                        <td><?= htmlspecialchars($usuario['rol']) ?></td>
                        <td><?= htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellidos']) ?></td>
                        <td><?= htmlspecialchars($usuario['email']) ?></td>
                        <td><?= htmlspecialchars($usuario['telefono']) ?></td>
                        <td>
                            <a href="index.php?page=usuarios-administracion&action=editar&id=<?= $usuario['idUser'] ?>">Editar</a>
                            <?php if ((int) $usuario['idUser'] !== (int) $_SESSION['idUser']): ?>
                                <form class="form-accion" action="index.php?page=usuarios-administracion&action=borrar" method="POST">
                                    <input type="hidden" name="id" value="<?= $usuario['idUser'] ?>">
                                    <button type="submit">Borrar</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No hay usuarios registrados.</p>
    <?php endif; ?>
</section>
