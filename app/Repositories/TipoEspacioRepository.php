<?php

class TipoEspacioRepository
{
    public function __construct(private ?PDO $db = null)
    {
        $this->db = $db ?: Database::getConnection();
    }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM tipos_espacio ORDER BY nombre')->fetchAll();
    }

    public function create(array $data): int
    {
        if (empty($data['nombre'])) {
            throw new InvalidArgumentException('El campo nombre es obligatorio.');
        }

        $stmt = $this->db->prepare('INSERT INTO tipos_espacio (nombre, descripcion, capacidad_default) VALUES (?, ?, ?)');
        $stmt->execute([$data['nombre'], $data['descripcion'] ?? null, $data['capacidad_default'] ?? 30]);
        return (int) $this->db->lastInsertId();
    }
}
