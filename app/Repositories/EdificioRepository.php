<?php

class EdificioRepository
{
    public function __construct(private ?PDO $db = null)
    {
        $this->db = $db ?: Database::getConnection();
    }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM edificios ORDER BY nombre')->fetchAll();
    }

    public function create(array $data): int
    {
        foreach (['nombre', 'ubicacion'] as $field) {
            if (empty($data[$field])) {
                throw new InvalidArgumentException("El campo {$field} es obligatorio.");
            }
        }

        $stmt = $this->db->prepare('INSERT INTO edificios (nombre, ubicacion, descripcion) VALUES (?, ?, ?)');
        $stmt->execute([$data['nombre'], $data['ubicacion'], $data['descripcion'] ?? null]);
        return (int) $this->db->lastInsertId();
    }
}
