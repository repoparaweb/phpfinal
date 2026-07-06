<?php

require_once __DIR__ . '/../models/Noticia.php';

class NoticiaController
{
    private Noticia $noticiaModel;

    public function __construct(PDO $pdo)
    {
        $this->noticiaModel = new Noticia($pdo);
    }

    public function index(): array
    {
        return $this->noticiaModel->listarTodas();
    }

    public function detalle(int $idNoticia): ?array
    {
        return $this->noticiaModel->buscarPorId($idNoticia);
    }

    public function crear(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=noticias-administracion');
            exit;
        }

        $rutaImagen = $this->subirImagen();

        if ($rutaImagen === null) {
            header('Location: index.php?page=noticias-administracion');
            exit;
        }

        $datos = [
            'titulo' => trim($_POST['titulo'] ?? ''),
            'imagen' => $rutaImagen,
            'texto' => trim($_POST['texto'] ?? ''),
            'fecha' => trim($_POST['fecha'] ?? ''),
            'idUser' => (int) $_SESSION['idUser'],
        ];

        if (
            $datos['titulo'] === '' ||
            $datos['imagen'] === '' ||
            $datos['texto'] === '' ||
            $datos['fecha'] === ''
        ) {
            $_SESSION['error'] = 'Todos los campos de la noticia son obligatorios.';
            header('Location: index.php?page=noticias-administracion');
            exit;
        }

        if ($this->noticiaModel->crear($datos)) {
            $_SESSION['success'] = 'Noticia creada correctamente.';
            header('Location: index.php?page=noticias-administracion');
            exit;
        }

        $_SESSION['error'] = 'No se pudo crear la noticia. Revisa que el titulo no exista ya.';
        header('Location: index.php?page=noticias-administracion');
        exit;
    }

    public function borrar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=noticias-administracion');
            exit;
        }

        $idNoticia = (int) ($_POST['id'] ?? 0);

        if ($idNoticia <= 0) {
            $_SESSION['error'] = 'La noticia seleccionada no es valida.';
            header('Location: index.php?page=noticias-administracion');
            exit;
        }

        $noticia = $this->noticiaModel->buscarPorId($idNoticia);

        if (!$noticia) {
            $_SESSION['error'] = 'La noticia no existe.';
            header('Location: index.php?page=noticias-administracion');
            exit;
        }

        if ($this->noticiaModel->borrar($idNoticia)) {
            $this->borrarImagen($noticia['imagen']);
            $_SESSION['success'] = 'Noticia borrada correctamente.';
            header('Location: index.php?page=noticias-administracion');
            exit;
        }

        $_SESSION['error'] = 'No se pudo borrar la noticia.';
        header('Location: index.php?page=noticias-administracion');
        exit;
    }

    public function editar(): ?array
    {
        $idNoticia = (int) ($_GET['id'] ?? 0);

        if ($idNoticia <= 0) {
            $_SESSION['error'] = 'La noticia seleccionada no es valida.';
            return null;
        }

        $noticia = $this->noticiaModel->buscarPorId($idNoticia);

        if (!$noticia) {
            $_SESSION['error'] = 'La noticia no existe.';
            return null;
        }

        return $noticia;
    }

    public function actualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=noticias-administracion');
            exit;
        }

        $idNoticia = (int) ($_POST['id'] ?? 0);

        if ($idNoticia <= 0) {
            $_SESSION['error'] = 'La noticia seleccionada no es valida.';
            header('Location: index.php?page=noticias-administracion');
            exit;
        }

        $noticiaActual = $this->noticiaModel->buscarPorId($idNoticia);

        if (!$noticiaActual) {
            $_SESSION['error'] = 'La noticia no existe.';
            header('Location: index.php?page=noticias-administracion');
            exit;
        }

        $rutaImagen = $noticiaActual['imagen'];

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
            $nuevaRutaImagen = $this->subirImagen();

            if ($nuevaRutaImagen === null) {
                header('Location: index.php?page=noticias-administracion&action=editar&id=' . $idNoticia);
                exit;
            }

            $rutaImagen = $nuevaRutaImagen;
        }

        $datos = [
            'titulo' => trim($_POST['titulo'] ?? ''),
            'imagen' => $rutaImagen,
            'texto' => trim($_POST['texto'] ?? ''),
            'fecha' => trim($_POST['fecha'] ?? ''),
        ];

        if (
            $datos['titulo'] === '' ||
            $datos['imagen'] === '' ||
            $datos['texto'] === '' ||
            $datos['fecha'] === ''
        ) {
            $_SESSION['error'] = 'Todos los campos de la noticia son obligatorios.';
            header('Location: index.php?page=noticias-administracion&action=editar&id=' . $idNoticia);
            exit;
        }

        if ($this->noticiaModel->actualizar($idNoticia, $datos)) {
            if ($rutaImagen !== $noticiaActual['imagen']) {
                $this->borrarImagen($noticiaActual['imagen']);
            }

            $_SESSION['success'] = 'Noticia actualizada correctamente.';
            header('Location: index.php?page=noticias-administracion');
            exit;
        }

        if ($rutaImagen !== $noticiaActual['imagen']) {
            $this->borrarImagen($rutaImagen);
        }

        $_SESSION['error'] = 'No se pudo actualizar la noticia. Revisa que el titulo no exista ya.';
        header('Location: index.php?page=noticias-administracion&action=editar&id=' . $idNoticia);
        exit;
    }

    private function borrarImagen(string $rutaImagen): void
    {
        $prefijoPermitido = 'assets/img/noticias/';

        if (!str_starts_with($rutaImagen, $prefijoPermitido)) {
            return;
        }

        $rutaCompleta = realpath(__DIR__ . '/../' . $rutaImagen);
        $carpetaNoticias = realpath(__DIR__ . '/../assets/img/noticias');

        if (
            $rutaCompleta !== false &&
            $carpetaNoticias !== false &&
            str_starts_with($rutaCompleta, $carpetaNoticias) &&
            is_file($rutaCompleta)
        ) {
            unlink($rutaCompleta);
        }
    }

    private function subirImagen(): ?string
    {
        if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = 'Debes subir una imagen valida.';
            return null;
        }

        $imagen = $_FILES['imagen'];
        $tamanoMaximo = 2 * 1024 * 1024;

        if ($imagen['size'] > $tamanoMaximo) {
            $_SESSION['error'] = 'La imagen no puede superar los 2 MB.';
            return null;
        }

        $tiposPermitidos = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $tipoMime = $finfo->file($imagen['tmp_name']);

        if (!isset($tiposPermitidos[$tipoMime])) {
            $_SESSION['error'] = 'Solo se permiten imagenes JPG, PNG o WEBP.';
            return null;
        }

        $nombreArchivo = 'noticia_' . uniqid('', true) . '.' . $tiposPermitidos[$tipoMime];
        $carpetaDestino = __DIR__ . '/../assets/img/noticias/';
        $rutaDestino = $carpetaDestino . $nombreArchivo;

        if (!move_uploaded_file($imagen['tmp_name'], $rutaDestino)) {
            $_SESSION['error'] = 'No se pudo guardar la imagen subida.';
            return null;
        }

        return 'assets/img/noticias/' . $nombreArchivo;
    }
}
