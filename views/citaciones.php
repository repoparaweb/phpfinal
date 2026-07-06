<h1>Citaciones</h1>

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
    <h2>Solicitar cita</h2>

    <form action="index.php?page=citaciones&action=crear" method="POST">
        <label for="fecha_cita">Fecha de la cita</label>
        <input type="date" id="fecha_cita" name="fecha_cita" required>

        <label for="motivo_cita">Motivo de la cita</label>
        <textarea id="motivo_cita" name="motivo_cita" rows="4"></textarea>

        <button type="submit">Solicitar cita</button>
    </form>
</section>

<?php if (isset($citaEditar) && $citaEditar): ?>
    <section>
        <h2>Editar cita</h2>

        <form action="index.php?page=citaciones&action=actualizar" method="POST">
            <input type="hidden" name="id" value="<?= $citaEditar['idCita'] ?>">

            <label for="editar_fecha_cita">Fecha de la cita</label>
            <input
                type="date"
                id="editar_fecha_cita"
                name="fecha_cita"
                value="<?= htmlspecialchars($citaEditar['fecha_cita']) ?>"
                required
            >

            <label for="editar_motivo_cita">Motivo de la cita</label>
            <textarea id="editar_motivo_cita" name="motivo_cita" rows="4"><?= htmlspecialchars($citaEditar['motivo_cita'] ?? '') ?></textarea>

            <button type="submit">Guardar cambios</button>
            <a href="index.php?page=citaciones">Cancelar</a>
        </form>
    </section>
<?php endif; ?>

<section>
    <h2>Mis citas</h2>

    <?php if (!empty($citas)): ?>
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($citas as $cita): ?>
                    <?php $esPasada = $cita['fecha_cita'] < date('Y-m-d'); ?>
                    <tr>
                        <td><?= htmlspecialchars($cita['fecha_cita']) ?></td>
                        <td><?= htmlspecialchars($cita['motivo_cita'] ?? '') ?></td>
                        <td>
                            <?= $esPasada ? 'Realizada' : 'Pendiente' ?>
                        </td>
                        <td>
                            <?php if (!$esPasada): ?>
                                <a href="index.php?page=citaciones&action=editar&id=<?= $cita['idCita'] ?>">
                                    Editar
                                </a>
                                <form class="form-accion" action="index.php?page=citaciones&action=borrar" method="POST">
                                    <input type="hidden" name="id" value="<?= $cita['idCita'] ?>">
                                    <button type="submit">Borrar</button>
                                </form>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No tienes citas registradas.</p>
    <?php endif; ?>
</section>
