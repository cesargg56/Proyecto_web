<?php

class PisoRepository
{
    public function __construct(private ?PDO $db = null)
    {
        $this->db = $db ?: Database::getConnection();
    }

    public function all(): array
    {
        $sql = "SELECT p.*, e.nombre AS edificio
                FROM pisos p
                JOIN edificios e ON p.id_edificio = e.id_edificio
                ORDER BY e.nombre, p.numero_piso";
        return $this->db->query($sql)->fetchAll();
    }

    public function create(array $data): int
    {
        foreach (['id_edificio', 'numero_piso'] as $field) {
            if (!isset($data[$field])) {
                throw new InvalidArgumentException("El campo {$field} es obligatorio.");
            }
        }

        $stmt = $this->db->prepare('INSERT INTO pisos (id_edificio, numero_piso, nombre_piso) VALUES (?, ?, ?)');
        $stmt->execute([$data['id_edificio'], $data['numero_piso'], $data['nombre_piso'] ?? null]);
        return (int) $this->db->lastInsertId();
    }
}
