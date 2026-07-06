<?php

class Usuario
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function buscarPorUsuario(string $usuario): ?array
    {
        $sql = 'SELECT ul.*, ud.nombre, ud.apellidos, ud.email
                FROM users_login ul
                INNER JOIN users_data ud ON ul.idUser = ud.idUser
                WHERE ul.usuario = :usuario
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['usuario' => $usuario]);
        $resultado = $stmt->fetch();

        return $resultado ?: null;
    }

    public function buscarPorEmail(string $email): ?array
    {
        $sql = 'SELECT * FROM users_data WHERE email = :email LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        $resultado = $stmt->fetch();

        return $resultado ?: null;
    }

    public function buscarPorId(int $idUser): ?array
    {
        $sql = 'SELECT ud.*, ul.usuario, ul.rol
                FROM users_data ud
                INNER JOIN users_login ul ON ud.idUser = ul.idUser
                WHERE ud.idUser = :idUser
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['idUser' => $idUser]);
        $resultado = $stmt->fetch();

        return $resultado ?: null;
    }

    public function buscarLoginPorId(int $idUser): ?array
    {
        $sql = 'SELECT * FROM users_login WHERE idUser = :idUser LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['idUser' => $idUser]);
        $resultado = $stmt->fetch();

        return $resultado ?: null;
    }

    public function crear(array $datos): bool
    {
        try {
            $this->db->beginTransaction();

            $sqlDatos = 'INSERT INTO users_data
                (nombre, apellidos, email, telefono, fecha_nacimiento, direccion, sexo)
                VALUES
                (:nombre, :apellidos, :email, :telefono, :fecha_nacimiento, :direccion, :sexo)';

            $stmtDatos = $this->db->prepare($sqlDatos);
            $stmtDatos->execute([
                'nombre' => $datos['nombre'],
                'apellidos' => $datos['apellidos'],
                'email' => $datos['email'],
                'telefono' => $datos['telefono'],
                'fecha_nacimiento' => $datos['fecha_nacimiento'],
                'direccion' => $datos['direccion'] ?? null,
                'sexo' => $datos['sexo'] ?? null,
            ]);

            $idUser = (int) $this->db->lastInsertId();

            $sqlLogin = 'INSERT INTO users_login
                (idUser, usuario, password, rol)
                VALUES
                (:idUser, :usuario, :password, :rol)';

            $stmtLogin = $this->db->prepare($sqlLogin);
            $stmtLogin->execute([
                'idUser' => $idUser,
                'usuario' => $datos['usuario'],
                'password' => password_hash($datos['password'], PASSWORD_DEFAULT),
                'rol' => $datos['rol'] ?? 'user',
            ]);

            return $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            return false;
        }
    }

    public function listarTodos(): array
    {
        $sql = 'SELECT
                    l.idLogin,
                    l.idUser,
                    l.usuario,
                    l.rol,
                    d.nombre,
                    d.apellidos,
                    d.email,
                    d.telefono,
                    d.fecha_nacimiento,
                    d.direccion,
                    d.sexo
                FROM users_login l
                INNER JOIN users_data d ON l.idUser = d.idUser
                ORDER BY d.idUser ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function buscarPorEmailExcluyendoId(string $email, int $idUser): ?array
    {
        $sql = 'SELECT * FROM users_data WHERE email = :email AND idUser != :idUser LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'email' => $email,
            'idUser' => $idUser,
        ]);
        $resultado = $stmt->fetch();

        return $resultado ?: null;
    }

    public function buscarPorUsuarioExcluyendoId(string $usuario, int $idUser): ?array
    {
        $sql = 'SELECT * FROM users_login WHERE usuario = :usuario AND idUser != :idUser LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'usuario' => $usuario,
            'idUser' => $idUser,
        ]);
        $resultado = $stmt->fetch();

        return $resultado ?: null;
    }

    public function actualizarAdmin(int $idUser, array $datos): bool
    {
        try {
            $this->db->beginTransaction();

            $sqlDatos = 'UPDATE users_data
                SET nombre = :nombre,
                    apellidos = :apellidos,
                    email = :email,
                    telefono = :telefono,
                    fecha_nacimiento = :fecha_nacimiento,
                    direccion = :direccion,
                    sexo = :sexo
                WHERE idUser = :idUser';

            $stmtDatos = $this->db->prepare($sqlDatos);
            $stmtDatos->execute([
                'idUser' => $idUser,
                'nombre' => $datos['nombre'],
                'apellidos' => $datos['apellidos'],
                'email' => $datos['email'],
                'telefono' => $datos['telefono'],
                'fecha_nacimiento' => $datos['fecha_nacimiento'],
                'direccion' => $datos['direccion'] ?? null,
                'sexo' => $datos['sexo'] ?? null,
            ]);

            $sqlLogin = 'UPDATE users_login
                SET usuario = :usuario,
                    rol = :rol
                WHERE idUser = :idUser';

            $stmtLogin = $this->db->prepare($sqlLogin);
            $stmtLogin->execute([
                'idUser' => $idUser,
                'usuario' => $datos['usuario'],
                'rol' => $datos['rol'],
            ]);

            if (!empty($datos['password'])) {
                $sqlPassword = 'UPDATE users_login
                    SET password = :password
                    WHERE idUser = :idUser';

                $stmtPassword = $this->db->prepare($sqlPassword);
                $stmtPassword->execute([
                    'idUser' => $idUser,
                    'password' => password_hash($datos['password'], PASSWORD_DEFAULT),
                ]);
            }

            return $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            return false;
        }
    }

    public function actualizarPerfil(int $idUser, array $datos): bool
    {
        $sql = 'UPDATE users_data
                SET nombre = :nombre,
                    apellidos = :apellidos,
                    email = :email,
                    telefono = :telefono,
                    fecha_nacimiento = :fecha_nacimiento,
                    direccion = :direccion,
                    sexo = :sexo
                WHERE idUser = :idUser';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'idUser' => $idUser,
            'nombre' => $datos['nombre'],
            'apellidos' => $datos['apellidos'],
            'email' => $datos['email'],
            'telefono' => $datos['telefono'],
            'fecha_nacimiento' => $datos['fecha_nacimiento'],
            'direccion' => $datos['direccion'] ?? null,
            'sexo' => $datos['sexo'] ?? null,
        ]);
    }

    public function cambiarPassword(int $idUser, string $password): bool
    {
        $sql = 'UPDATE users_login
                SET password = :password
                WHERE idUser = :idUser';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'idUser' => $idUser,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);
    }

    public function borrar(int $idUser): bool
    {
        $sql = 'DELETE FROM users_data WHERE idUser = :idUser';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['idUser' => $idUser]);
    }
}
