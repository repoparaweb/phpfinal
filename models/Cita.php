<?php

class Cita
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function listarPorUsuario(int $idUser): array
    {
        $sql = 'SELECT *
                FROM citas
                WHERE idUser = :idUser
                ORDER BY fecha_cita ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['idUser' => $idUser]);

        return $stmt->fetchAll();
    }

    public function buscarPorIdYUsuario(int $idCita, int $idUser): ?array
    {
        $sql = 'SELECT *
                FROM citas
                WHERE idCita = :idCita AND idUser = :idUser
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'idCita' => $idCita,
            'idUser' => $idUser,
        ]);
        $resultado = $stmt->fetch();

        return $resultado ?: null;
    }

    public function crear(int $idUser, string $fechaCita, string $motivoCita): bool
    {
        $sql = 'INSERT INTO citas (idUser, fecha_cita, motivo_cita)
                VALUES (:idUser, :fecha_cita, :motivo_cita)';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'idUser' => $idUser,
            'fecha_cita' => $fechaCita,
            'motivo_cita' => $motivoCita,
        ]);
    }

    public function actualizar(int $idCita, int $idUser, string $fechaCita, string $motivoCita): bool
    {
        $sql = 'UPDATE citas
                SET fecha_cita = :fecha_cita, motivo_cita = :motivo_cita
                WHERE idCita = :idCita AND idUser = :idUser';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'idCita' => $idCita,
            'idUser' => $idUser,
            'fecha_cita' => $fechaCita,
            'motivo_cita' => $motivoCita,
        ]);
    }

    public function borrar(int $idCita, int $idUser): bool
    {
        $sql = 'DELETE FROM citas
                WHERE idCita = :idCita AND idUser = :idUser';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'idCita' => $idCita,
            'idUser' => $idUser,
        ]);
    }

    public function listarTodas(): array
    {
        $sql = 'SELECT c.*, ud.nombre, ud.apellidos, ul.usuario
                FROM citas c
                INNER JOIN users_data ud ON c.idUser = ud.idUser
                INNER JOIN users_login ul ON c.idUser = ul.idUser
                ORDER BY c.fecha_cita ASC, c.idCita ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function buscarPorId(int $idCita): ?array
    {
        $sql = 'SELECT c.*, ud.nombre, ud.apellidos, ul.usuario
                FROM citas c
                INNER JOIN users_data ud ON c.idUser = ud.idUser
                INNER JOIN users_login ul ON c.idUser = ul.idUser
                WHERE c.idCita = :idCita
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['idCita' => $idCita]);
        $resultado = $stmt->fetch();

        return $resultado ?: null;
    }

    public function actualizarAdmin(int $idCita, int $idUser, string $fechaCita, string $motivoCita): bool
    {
        $sql = 'UPDATE citas
                SET idUser = :idUser,
                    fecha_cita = :fecha_cita,
                    motivo_cita = :motivo_cita
                WHERE idCita = :idCita';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'idCita' => $idCita,
            'idUser' => $idUser,
            'fecha_cita' => $fechaCita,
            'motivo_cita' => $motivoCita,
        ]);
    }

    public function borrarAdmin(int $idCita): bool
    {
        $sql = 'DELETE FROM citas WHERE idCita = :idCita';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['idCita' => $idCita]);
    }
}
