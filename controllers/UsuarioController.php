<?php

require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController
{
    private Usuario $usuarioModel;

    public function __construct(PDO $pdo)
    {
        $this->usuarioModel = new Usuario($pdo);
    }

    public function registrar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=registro');
            exit;
        }

        $datos = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'apellidos' => trim($_POST['apellidos'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'telefono' => trim($_POST['telefono'] ?? ''),
            'fecha_nacimiento' => trim($_POST['fecha_nacimiento'] ?? ''),
            'direccion' => trim($_POST['direccion'] ?? ''),
            'sexo' => trim($_POST['sexo'] ?? ''),
            'usuario' => trim($_POST['usuario'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'rol' => 'user',
        ];

        if (!$this->validarDatosUsuario($datos, true)) {
            $this->recordarFormularioRegistro($datos);
            header('Location: index.php?page=registro');
            exit;
        }

        if ($this->usuarioModel->buscarPorEmail($datos['email'])) {
            $_SESSION['error'] = 'El email ya esta registrado.';
            $this->recordarFormularioRegistro($datos);
            header('Location: index.php?page=registro');
            exit;
        }

        if ($this->usuarioModel->buscarPorUsuario($datos['usuario'])) {
            $_SESSION['error'] = 'El nombre de usuario ya esta registrado.';
            $this->recordarFormularioRegistro($datos);
            header('Location: index.php?page=registro');
            exit;
        }

        if ($this->usuarioModel->crear($datos)) {
            $_SESSION['success'] = 'Registro completado correctamente. Ya puedes iniciar sesion.';
            header('Location: index.php?page=login');
            exit;
        }

        $_SESSION['error'] = 'No se pudo completar el registro.';
        header('Location: index.php?page=registro');
        exit;
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=login');
            exit;
        }

        $usuario = trim($_POST['usuario'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($usuario === '' || $password === '') {
            $_SESSION['error'] = 'Debes introducir usuario y contrasena.';
            header('Location: index.php?page=login');
            exit;
        }

        $usuarioEncontrado = $this->usuarioModel->buscarPorUsuario($usuario);

        if (!$usuarioEncontrado || !password_verify($password, $usuarioEncontrado['password'])) {
            $_SESSION['error'] = 'Usuario o contrasena incorrectos.';
            header('Location: index.php?page=login');
            exit;
        }

        $_SESSION['idUser'] = $usuarioEncontrado['idUser'];
        $_SESSION['usuario'] = $usuarioEncontrado['usuario'];
        $_SESSION['rol'] = $usuarioEncontrado['rol'];

        $_SESSION['success'] = 'Has iniciado sesion correctamente.';
        header('Location: index.php?page=home');
        exit;
    }

    public function perfil(): ?array
    {
        return $this->usuarioModel->buscarPorId((int) $_SESSION['idUser']);
    }

    public function actualizarPerfil(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=perfil');
            exit;
        }

        $idUser = (int) $_SESSION['idUser'];

        $datos = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'apellidos' => trim($_POST['apellidos'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'telefono' => trim($_POST['telefono'] ?? ''),
            'fecha_nacimiento' => trim($_POST['fecha_nacimiento'] ?? ''),
            'direccion' => trim($_POST['direccion'] ?? ''),
            'sexo' => trim($_POST['sexo'] ?? ''),
            'usuario' => $_SESSION['usuario'],
            'password' => '',
            'rol' => $_SESSION['rol'],
        ];

        if (!$this->validarDatosUsuario($datos, false)) {
            header('Location: index.php?page=perfil');
            exit;
        }

        if ($this->usuarioModel->buscarPorEmailExcluyendoId($datos['email'], $idUser)) {
            $_SESSION['error'] = 'El email ya esta registrado por otro usuario.';
            header('Location: index.php?page=perfil');
            exit;
        }

        if ($this->usuarioModel->actualizarPerfil($idUser, $datos)) {
            $_SESSION['success'] = 'Perfil actualizado correctamente.';
            header('Location: index.php?page=perfil');
            exit;
        }

        $_SESSION['error'] = 'No se pudo actualizar el perfil.';
        header('Location: index.php?page=perfil');
        exit;
    }

    public function cambiarPassword(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=perfil');
            exit;
        }

        $idUser = (int) $_SESSION['idUser'];
        $passwordActual = $_POST['password_actual'] ?? '';
        $passwordNueva = $_POST['password_nueva'] ?? '';
        $passwordConfirmar = $_POST['password_confirmar'] ?? '';

        if ($passwordActual === '' || $passwordNueva === '' || $passwordConfirmar === '') {
            $_SESSION['error'] = 'Debes completar todos los campos de contrasena.';
            header('Location: index.php?page=perfil');
            exit;
        }

        if ($passwordNueva !== $passwordConfirmar) {
            $_SESSION['error'] = 'La nueva contrasena y su confirmacion no coinciden.';
            header('Location: index.php?page=perfil');
            exit;
        }

        if (strlen($passwordNueva) < 6) {
            $_SESSION['error'] = 'La nueva contrasena debe tener al menos 6 caracteres.';
            header('Location: index.php?page=perfil');
            exit;
        }

        $login = $this->usuarioModel->buscarLoginPorId($idUser);

        if (!$login || !password_verify($passwordActual, $login['password'])) {
            $_SESSION['error'] = 'La contrasena actual no es correcta.';
            header('Location: index.php?page=perfil');
            exit;
        }

        if ($this->usuarioModel->cambiarPassword($idUser, $passwordNueva)) {
            $_SESSION['success'] = 'Contrasena actualizada correctamente.';
            header('Location: index.php?page=perfil');
            exit;
        }

        $_SESSION['error'] = 'No se pudo cambiar la contrasena.';
        header('Location: index.php?page=perfil');
        exit;
    }

    public function administracion(): array
    {
        return $this->usuarioModel->listarTodos();
    }

    public function editarAdmin(): ?array
    {
        $idUser = (int) ($_GET['id'] ?? 0);

        if ($idUser <= 0) {
            $_SESSION['error'] = 'El usuario seleccionado no es valido.';
            return null;
        }

        $usuario = $this->usuarioModel->buscarPorId($idUser);

        if (!$usuario) {
            $_SESSION['error'] = 'El usuario no existe.';
            return null;
        }

        return $usuario;
    }

    public function crearAdmin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=usuarios-administracion');
            exit;
        }

        $datos = $this->datosUsuarioDesdePost();

        if (!$this->validarDatosUsuario($datos, true)) {
            header('Location: index.php?page=usuarios-administracion');
            exit;
        }

        if ($this->usuarioModel->buscarPorEmail($datos['email'])) {
            $_SESSION['error'] = 'El email ya esta registrado.';
            header('Location: index.php?page=usuarios-administracion');
            exit;
        }

        if ($this->usuarioModel->buscarPorUsuario($datos['usuario'])) {
            $_SESSION['error'] = 'El nombre de usuario ya esta registrado.';
            header('Location: index.php?page=usuarios-administracion');
            exit;
        }

        if ($this->usuarioModel->crear($datos)) {
            $_SESSION['success'] = 'Usuario creado correctamente.';
            header('Location: index.php?page=usuarios-administracion');
            exit;
        }

        $_SESSION['error'] = 'No se pudo crear el usuario.';
        header('Location: index.php?page=usuarios-administracion');
        exit;
    }

    public function actualizarAdmin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=usuarios-administracion');
            exit;
        }

        $idUser = (int) ($_POST['id'] ?? 0);

        if ($idUser <= 0 || !$this->usuarioModel->buscarPorId($idUser)) {
            $_SESSION['error'] = 'El usuario seleccionado no es valido.';
            header('Location: index.php?page=usuarios-administracion');
            exit;
        }

        $datos = $this->datosUsuarioDesdePost();

        if (!$this->validarDatosUsuario($datos, false)) {
            header('Location: index.php?page=usuarios-administracion&action=editar&id=' . $idUser);
            exit;
        }

        if ($this->usuarioModel->buscarPorEmailExcluyendoId($datos['email'], $idUser)) {
            $_SESSION['error'] = 'El email ya esta registrado por otro usuario.';
            header('Location: index.php?page=usuarios-administracion&action=editar&id=' . $idUser);
            exit;
        }

        if ($this->usuarioModel->buscarPorUsuarioExcluyendoId($datos['usuario'], $idUser)) {
            $_SESSION['error'] = 'El nombre de usuario ya esta registrado por otro usuario.';
            header('Location: index.php?page=usuarios-administracion&action=editar&id=' . $idUser);
            exit;
        }

        if ($this->usuarioModel->actualizarAdmin($idUser, $datos)) {
            if ($idUser === (int) $_SESSION['idUser']) {
                $_SESSION['usuario'] = $datos['usuario'];
                $_SESSION['rol'] = $datos['rol'];
            }

            $_SESSION['success'] = 'Usuario actualizado correctamente.';
            header('Location: index.php?page=usuarios-administracion');
            exit;
        }

        $_SESSION['error'] = 'No se pudo actualizar el usuario.';
        header('Location: index.php?page=usuarios-administracion&action=editar&id=' . $idUser);
        exit;
    }

    public function borrarAdmin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=usuarios-administracion');
            exit;
        }

        $idUser = (int) ($_POST['id'] ?? 0);

        if ($idUser <= 0) {
            $_SESSION['error'] = 'El usuario seleccionado no es valido.';
            header('Location: index.php?page=usuarios-administracion');
            exit;
        }

        if ($idUser === (int) $_SESSION['idUser']) {
            $_SESSION['error'] = 'No puedes borrar tu propio usuario mientras estas conectado.';
            header('Location: index.php?page=usuarios-administracion');
            exit;
        }

        if (!$this->usuarioModel->buscarPorId($idUser)) {
            $_SESSION['error'] = 'El usuario no existe.';
            header('Location: index.php?page=usuarios-administracion');
            exit;
        }

        if ($this->usuarioModel->borrar($idUser)) {
            $_SESSION['success'] = 'Usuario borrado correctamente.';
            header('Location: index.php?page=usuarios-administracion');
            exit;
        }

        $_SESSION['error'] = 'No se pudo borrar el usuario.';
        header('Location: index.php?page=usuarios-administracion');
        exit;
    }

    private function datosUsuarioDesdePost(): array
    {
        return [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'apellidos' => trim($_POST['apellidos'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'telefono' => trim($_POST['telefono'] ?? ''),
            'fecha_nacimiento' => trim($_POST['fecha_nacimiento'] ?? ''),
            'direccion' => trim($_POST['direccion'] ?? ''),
            'sexo' => trim($_POST['sexo'] ?? ''),
            'usuario' => trim($_POST['usuario'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'rol' => ($_POST['rol'] ?? 'user') === 'admin' ? 'admin' : 'user',
        ];
    }

    private function validarDatosUsuario(array $datos, bool $passwordObligatoria): bool
    {
        if (
            $datos['nombre'] === '' ||
            $datos['apellidos'] === '' ||
            $datos['email'] === '' ||
            $datos['telefono'] === '' ||
            $datos['fecha_nacimiento'] === '' ||
            $datos['usuario'] === '' ||
            ($passwordObligatoria && $datos['password'] === '')
        ) {
            $_SESSION['error'] = 'Todos los campos obligatorios deben completarse.';
            return false;
        }

        if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'El email no tiene un formato valido.';
            return false;
        }

        if ($datos['password'] !== '' && strlen($datos['password']) < 6) {
            $_SESSION['error'] = 'La contrasena debe tener al menos 6 caracteres.';
            return false;
        }

        return true;
    }

    private function recordarFormularioRegistro(array $datos): void
    {
        unset($datos['password']);
        unset($datos['rol']);

        $_SESSION['old_registro'] = $datos;
    }
}
