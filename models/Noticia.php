<?php

class Noticia
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function listarTodas(): array
    {
        $sql = 'SELECT n.*, ud.nombre, ud.apellidos
                FROM noticias n
                INNER JOIN users_data ud ON n.idUser = ud.idUser
                ORDER BY n.fecha DESC, n.idNoticia DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function buscarPorId(int $idNoticia): ?array
    {
        $sql = 'SELECT n.*, ud.nombre, ud.apellidos
                FROM noticias n
                INNER JOIN users_data ud ON n.idUser = ud.idUser
                WHERE n.idNoticia = :idNoticia
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['idNoticia' => $idNoticia]);
        $resultado = $stmt->fetch();

        return $resultado ?: null;
    }

    public function crear(array $datos): bool
    {
        $sql = 'INSERT INTO noticias (titulo, imagen, texto, fecha, idUser)
                VALUES (:titulo, :imagen, :texto, :fecha, :idUser)';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'titulo' => $datos['titulo'],
            'imagen' => $datos['imagen'],
            'texto' => $datos['texto'],
            'fecha' => $datos['fecha'],
            'idUser' => $datos['idUser'],
        ]);
    }

    public function actualizar(int $idNoticia, array $datos): bool
    {
        $sql = 'UPDATE noticias
                SET titulo = :titulo, imagen = :imagen, texto = :texto, fecha = :fecha
                WHERE idNoticia = :idNoticia';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'idNoticia' => $idNoticia,
            'titulo' => $datos['titulo'],
            'imagen' => $datos['imagen'],
            'texto' => $datos['texto'],
            'fecha' => $datos['fecha'],
        ]);
    }

    public function borrar(int $idNoticia): bool
    {
        $sql = 'DELETE FROM noticias WHERE idNoticia = :idNoticia';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['idNoticia' => $idNoticia]);
    }
}
