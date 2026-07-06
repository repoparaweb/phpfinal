<h1>Administración de citas</h1>

<?php
$usuariosCitas = $usuariosCitas ?? [];
$citasAdmin = $citasAdmin ?? [];
?>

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
    <h2>Crear cita</h2>

    <form action="index.php?page=citas-administracion&action=crear" method="POST">
        <label for="idUser">Usuario</label>
        <select id="idUser" name="idUser" required>
            <option value="">Selecciona un usuario</option>
            <?php foreach ($usuariosCitas as $usuario): ?>
                <option value="<?= $usuario['idUser'] ?>">
                    <?= htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellidos'] . ' (' . $usuario['usuario'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="fecha_cita">Fecha de la cita</label>
        <input type="date" id="fecha_cita" name="fecha_cita" required>

        <label for="motivo_cita">Motivo de la cita</label>
        <textarea id="motivo_cita" name="motivo_cita" rows="4"></textarea>

        <button type="submit">Crear cita</button>
    </form>
</section>

<?php if (isset($citaEditarAdmin) && $citaEditarAdmin): ?>
    <section>
        <h2>Editar cita</h2>

        <form action="index.php?page=citas-administracion&action=actualizar" method="POST">
            <input type="hidden" name="id" value="<?= $citaEditarAdmin['idCita'] ?>">

            <label for="editar_idUser">Usuario</label>
            <select id="editar_idUser" name="idUser" required>
                <?php foreach ($usuariosCitas as $usuario): ?>
                    <option value="<?= $usuario['idUser'] ?>" <?= (int) $usuario['idUser'] === (int) $citaEditarAdmin['idUser'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellidos'] . ' (' . $usuario['usuario'] . ')') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="editar_fecha_cita">Fecha de la cita</label>
            <input type="date" id="editar_fecha_cita" name="fecha_cita" value="<?= htmlspecialchars($citaEditarAdmin['fecha_cita']) ?>" required>

            <label for="editar_motivo_cita">Motivo de la cita</label>
            <textarea id="editar_motivo_cita" name="motivo_cita" rows="4"><?= htmlspecialchars($citaEditarAdmin['motivo_cita'] ?? '') ?></textarea>

            <button type="submit">Guardar cambios</button>
            <a href="index.php?page=citas-administracion">Cancelar</a>
        </form>
    </section>
<?php endif; ?>

<section>
    <h2>Citas registradas</h2>

    <?php if (!empty($citasAdmin)): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Fecha</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($citasAdmin as $cita): ?>
                    <?php $esPasada = $cita['fecha_cita'] < date('Y-m-d'); ?>
                    <tr>
                        <td><?= htmlspecialchars($cita['idCita']) ?></td>
                        <td><?= htmlspecialchars($cita['nombre'] . ' ' . $cita['apellidos'] . ' (' . $cita['usuario'] . ')') ?></td>
                        <td><?= htmlspecialchars($cita['fecha_cita']) ?></td>
                        <td><?= htmlspecialchars($cita['motivo_cita'] ?? '') ?></td>
                        <td><?= $esPasada ? 'Realizada' : 'Pendiente' ?></td>
                        <td>
                            <a href="index.php?page=citas-administracion&action=editar&id=<?= $cita['idCita'] ?>">Editar</a>
                            <form class="form-accion" action="index.php?page=citas-administracion&action=borrar" method="POST">
                                <input type="hidden" name="id" value="<?= $cita['idCita'] ?>">
                                <button type="submit">Borrar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No hay citas registradas.</p>
    <?php endif; ?>
</section>
