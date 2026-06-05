<?php

declare(strict_types=1);

class RolRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function getAll(): array
    {
        $statement = $this->connection->query('SELECT id_rol AS id, nombre, descripcion, activo FROM roles ORDER BY id_rol DESC');
        return $statement->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $statement = $this->connection->prepare('SELECT id_rol AS id, nombre, descripcion, activo FROM roles WHERE id_rol = :id');
        $statement->execute(['id' => $id]);

        return $statement->fetch();
    }

    public function create(array $data): int
    {
        $statement = $this->connection->prepare(
            'INSERT INTO roles (nombre, descripcion, activo)
             VALUES (:nombre, :descripcion, :activo)'
        );

        $statement->execute([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? null,
            'activo' => $data['activo'] ?? 1,
        ]);

        return (int) $this->connection->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $statement = $this->connection->prepare(
            'UPDATE roles
             SET nombre = :nombre,
                 descripcion = :descripcion,
                 activo = :activo
             WHERE id_rol = :id'
        );

        return $statement->execute([
            'id' => $id,
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? null,
            'activo' => $data['activo'] ?? 1,
        ]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->connection->prepare('UPDATE roles SET activo = 0 WHERE id_rol = :id');
        return $statement->execute(['id' => $id]);
    }
}
