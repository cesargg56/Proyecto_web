<?php

declare(strict_types=1);

class UsuarioRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function getAll(): array
    {
        $statement = $this->connection->query(
            'SELECT u.id_usuario AS id, u.nombre, u.apellido, u.email, u.carnet, u.telefono, u.activo, ur.id_rol
             FROM usuarios u
             LEFT JOIN usuario_rol ur ON u.id_usuario = ur.id_usuario
             ORDER BY u.id_usuario DESC'
        );
        return $statement->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $statement = $this->connection->prepare(
            'SELECT u.id_usuario AS id, u.nombre, u.apellido, u.email, u.carnet, u.telefono, u.activo, ur.id_rol, u.contrasena_hash
             FROM usuarios u
             LEFT JOIN usuario_rol ur ON u.id_usuario = ur.id_usuario
             WHERE u.id_usuario = :id'
        );
        $statement->execute(['id' => $id]);

        return $statement->fetch();
    }

    public function findByEmail(string $email): array|false
    {
        $statement = $this->connection->prepare(
            'SELECT u.id_usuario AS id, u.nombre, u.apellido, u.email, u.carnet, u.telefono, u.activo, ur.id_rol, u.contrasena_hash
             FROM usuarios u
             LEFT JOIN usuario_rol ur ON u.id_usuario = ur.id_usuario
             WHERE u.email = :email'
        );
        $statement->execute(['email' => $email]);

        return $statement->fetch();
    }

    public function create(array $data): int
    {
        $this->connection->beginTransaction();
        try {
            $statement = $this->connection->prepare(
                'INSERT INTO usuarios (nombre, apellido, email, carnet, telefono, contrasena_hash, activo)
                 VALUES (:nombre, :apellido, :email, :carnet, :telefono, :contrasena_hash, :activo)'
            );

            $contrasena_hash = password_hash($data['contrasena'], PASSWORD_DEFAULT);

            $statement->execute([
                'nombre' => $data['nombre'],
                'apellido' => $data['apellido'],
                'email' => $data['email'],
                'carnet' => $data['carnet'] ?? null,
                'telefono' => $data['telefono'] ?? null,
                'contrasena_hash' => $contrasena_hash,
                'activo' => $data['activo'] ?? 1,
            ]);

            $newUserId = (int) $this->connection->lastInsertId();

            $rolId = (int) ($data['id_rol'] ?? $data['rol_id'] ?? 3);
            $rolStatement = $this->connection->prepare(
                'INSERT INTO usuario_rol (id_usuario, id_rol) VALUES (:id_usuario, :id_rol)'
            );
            $rolStatement->execute([
                'id_usuario' => $newUserId,
                'id_rol' => $rolId,
            ]);

            $this->connection->commit();
            return $newUserId;
        } catch (Exception $exception) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }
            throw $exception;
        }
    }

    public function update(int $id, array $data): bool
    {
        $this->connection->beginTransaction();
        try {
            $sql = 'UPDATE usuarios
                    SET nombre = :nombre,
                        apellido = :apellido,
                        email = :email,
                        carnet = :carnet,
                        telefono = :telefono,
                        activo = :activo';
            
            $params = [
                'id' => $id,
                'nombre' => $data['nombre'],
                'apellido' => $data['apellido'],
                'email' => $data['email'],
                'carnet' => $data['carnet'] ?? null,
                'telefono' => $data['telefono'] ?? null,
                'activo' => $data['activo'] ?? 1,
            ];

            if (!empty($data['contrasena'])) {
                $sql .= ', contrasena_hash = :contrasena_hash';
                $params['contrasena_hash'] = password_hash($data['contrasena'], PASSWORD_DEFAULT);
            }

            $sql .= ' WHERE id_usuario = :id';

            $statement = $this->connection->prepare($sql);
            $statement->execute($params);

            $rolId = (int) ($data['id_rol'] ?? $data['rol_id'] ?? 0);
            if ($rolId > 0) {
                $deleteStatement = $this->connection->prepare('DELETE FROM usuario_rol WHERE id_usuario = :id_usuario');
                $deleteStatement->execute(['id_usuario' => $id]);

                $insertStatement = $this->connection->prepare(
                    'INSERT INTO usuario_rol (id_usuario, id_rol) VALUES (:id_usuario, :id_rol)'
                );
                $insertStatement->execute([
                    'id_usuario' => $id,
                    'id_rol' => $rolId,
                ]);
            }

            $this->connection->commit();
            return true;
        } catch (Exception $exception) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }
            throw $exception;
        }
    }

    public function delete(int $id): bool
    {
        $statement = $this->connection->prepare('UPDATE usuarios SET activo = 0 WHERE id_usuario = :id');
        return $statement->execute(['id' => $id]);
    }
}
