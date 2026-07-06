<?php

require_once __DIR__ . '/../models/Cita.php';

class CitaController
{
    private Cita $citaModel;

    public function __construct(PDO $pdo)
    {
        $this->citaModel = new Cita($pdo);
    }

    public function index(): array
    {
        //llamo a la model para que me devuelva todas las citas del usuario logueado
        return $this->citaModel->listarPorUsuario((int) $_SESSION['idUser']);
    }

    public function crear(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=citaciones');
            exit;
        }

        $fechaCita = trim($_POST['fecha_cita'] ?? '');
        $motivoCita = trim($_POST['motivo_cita'] ?? '');

        if ($fechaCita === '') {
            $_SESSION['error'] = 'Debes indicar la fecha de la cita.';
            header('Location: index.php?page=citaciones');
            exit;
        }

        if ($fechaCita < date('Y-m-d')) {
            $_SESSION['error'] = 'No puedes solicitar una cita en una fecha pasada.';
            header('Location: index.php?page=citaciones');
            exit;
        }

        if ($this->citaModel->crear((int) $_SESSION['idUser'], $fechaCita, $motivoCita)) {
            $_SESSION['success'] = 'Cita solicitada correctamente.';
            header('Location: index.php?page=citaciones');
            exit;
        }

        $_SESSION['error'] = 'No se pudo solicitar la cita.';
        header('Location: index.php?page=citaciones');
        exit;
    }

    public function borrar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=citaciones');
            exit;
        }

        $idCita = (int) ($_POST['id'] ?? 0);
        $idUser = (int) $_SESSION['idUser'];

        if ($idCita <= 0) {
            $_SESSION['error'] = 'La cita seleccionada no es valida.';
            header('Location: index.php?page=citaciones');
            exit;
        }

        $cita = $this->citaModel->buscarPorIdYUsuario($idCita, $idUser);

        if (!$cita) {
            $_SESSION['error'] = 'La cita no existe o no te pertenece.';
            header('Location: index.php?page=citaciones');
            exit;
        }

        if ($cita['fecha_cita'] < date('Y-m-d')) {
            $_SESSION['error'] = 'No puedes borrar una cita ya realizada.';
            header('Location: index.php?page=citaciones');
            exit;
        }

        if ($this->citaModel->borrar($idCita, $idUser)) {
            $_SESSION['success'] = 'Cita borrada correctamente.';
            header('Location: index.php?page=citaciones');
            exit;
        }

        $_SESSION['error'] = 'No se pudo borrar la cita.';
        header('Location: index.php?page=citaciones');
        exit;
    }

    public function editar(): ?array
    {
        $idCita = (int) ($_GET['id'] ?? 0);
        $idUser = (int) $_SESSION['idUser'];

        if ($idCita <= 0) {
            $_SESSION['error'] = 'La cita seleccionada no es valida.';
            return null;
        }

        $cita = $this->citaModel->buscarPorIdYUsuario($idCita, $idUser);

        if (!$cita) {
            $_SESSION['error'] = 'La cita no existe o no te pertenece.';
            return null;
        }

        if ($cita['fecha_cita'] < date('Y-m-d')) {
            $_SESSION['error'] = 'No puedes modificar una cita ya realizada.';
            return null;
        }

        return $cita;
    }

    public function actualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=citaciones');
            exit;
        }

        $idCita = (int) ($_POST['id'] ?? 0);
        $idUser = (int) $_SESSION['idUser'];
        $fechaCita = trim($_POST['fecha_cita'] ?? '');
        $motivoCita = trim($_POST['motivo_cita'] ?? '');

        if ($idCita <= 0 || $fechaCita === '') {
            $_SESSION['error'] = 'Debes indicar una cita valida y una fecha.';
            header('Location: index.php?page=citaciones');
            exit;
        }

        $cita = $this->citaModel->buscarPorIdYUsuario($idCita, $idUser);

        if (!$cita) {
            $_SESSION['error'] = 'La cita no existe o no te pertenece.';
            header('Location: index.php?page=citaciones');
            exit;
        }

        if ($cita['fecha_cita'] < date('Y-m-d')) {
            $_SESSION['error'] = 'No puedes modificar una cita ya realizada.';
            header('Location: index.php?page=citaciones');
            exit;
        }

        if ($fechaCita < date('Y-m-d')) {
            $_SESSION['error'] = 'No puedes cambiar la cita a una fecha pasada.';
            header('Location: index.php?page=citaciones&action=editar&id=' . $idCita);
            exit;
        }

        if ($this->citaModel->actualizar($idCita, $idUser, $fechaCita, $motivoCita)) {
            $_SESSION['success'] = 'Cita actualizada correctamente.';
            header('Location: index.php?page=citaciones');
            exit;
        }

        $_SESSION['error'] = 'No se pudo actualizar la cita.';
        header('Location: index.php?page=citaciones&action=editar&id=' . $idCita);
        exit;
    }

    public function adminIndex(): array
    {
        return $this->citaModel->listarTodas();
    }

    public function editarAdmin(): ?array
    {
        $idCita = (int) ($_GET['id'] ?? 0);

        if ($idCita <= 0) {
            $_SESSION['error'] = 'La cita seleccionada no es valida.';
            return null;
        }

        $cita = $this->citaModel->buscarPorId($idCita);

        if (!$cita) {
            $_SESSION['error'] = 'La cita no existe.';
            return null;
        }

        return $cita;
    }

    public function crearAdmin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=citas-administracion');
            exit;
        }

        $idUser = (int) ($_POST['idUser'] ?? 0);
        $fechaCita = trim($_POST['fecha_cita'] ?? '');
        $motivoCita = trim($_POST['motivo_cita'] ?? '');

        if ($idUser <= 0 || $fechaCita === '') {
            $_SESSION['error'] = 'Debes seleccionar un usuario y una fecha.';
            header('Location: index.php?page=citas-administracion');
            exit;
        }

        if ($this->citaModel->crear($idUser, $fechaCita, $motivoCita)) {
            $_SESSION['success'] = 'Cita creada correctamente.';
            header('Location: index.php?page=citas-administracion');
            exit;
        }

        $_SESSION['error'] = 'No se pudo crear la cita.';
        header('Location: index.php?page=citas-administracion');
        exit;
    }

    public function actualizarAdmin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=citas-administracion');
            exit;
        }

        $idCita = (int) ($_POST['id'] ?? 0);
        $idUser = (int) ($_POST['idUser'] ?? 0);
        $fechaCita = trim($_POST['fecha_cita'] ?? '');
        $motivoCita = trim($_POST['motivo_cita'] ?? '');

        if ($idCita <= 0 || $idUser <= 0 || $fechaCita === '') {
            $_SESSION['error'] = 'Debes indicar una cita valida, usuario y fecha.';
            header('Location: index.php?page=citas-administracion');
            exit;
        }

        if (!$this->citaModel->buscarPorId($idCita)) {
            $_SESSION['error'] = 'La cita no existe.';
            header('Location: index.php?page=citas-administracion');
            exit;
        }

        if ($this->citaModel->actualizarAdmin($idCita, $idUser, $fechaCita, $motivoCita)) {
            $_SESSION['success'] = 'Cita actualizada correctamente.';
            header('Location: index.php?page=citas-administracion');
            exit;
        }

        $_SESSION['error'] = 'No se pudo actualizar la cita.';
        header('Location: index.php?page=citas-administracion&action=editar&id=' . $idCita);
        exit;
    }

    public function borrarAdmin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=citas-administracion');
            exit;
        }

        $idCita = (int) ($_POST['id'] ?? 0);

        if ($idCita <= 0) {
            $_SESSION['error'] = 'La cita seleccionada no es valida.';
            header('Location: index.php?page=citas-administracion');
            exit;
        }

        if (!$this->citaModel->buscarPorId($idCita)) {
            $_SESSION['error'] = 'La cita no existe.';
            header('Location: index.php?page=citas-administracion');
            exit;
        }

        if ($this->citaModel->borrarAdmin($idCita)) {
            $_SESSION['success'] = 'Cita borrada correctamente.';
            header('Location: index.php?page=citas-administracion');
            exit;
        }

        $_SESSION['error'] = 'No se pudo borrar la cita.';
        header('Location: index.php?page=citas-administracion');
        exit;
    }
}
