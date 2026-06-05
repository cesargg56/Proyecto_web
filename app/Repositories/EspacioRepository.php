<?php

class EspacioRepository
{
    public function __construct(private ?PDO $db = null)
    {
        $this->db = $db ?: Database::getConnection();
    }

    public function all(): array
    {
        $sql = "SELECT e.id_espacio, e.nombre, e.capacidad, e.descripcion, e.activo, e.imagen_url,
                       t.nombre AS tipo_espacio, p.nombre_piso, p.numero_piso,
                       ed.nombre AS edificio, ed.ubicacion
                FROM espacios e
                JOIN tipos_espacio t ON e.id_tipo = t.id_tipo
                JOIN pisos p ON e.id_piso = p.id_piso
                JOIN edificios ed ON p.id_edificio = ed.id_edificio
                ORDER BY ed.nombre, p.numero_piso, e.nombre";
        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM espacios WHERE id_espacio = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function available(?string $fecha, ?string $inicio, ?string $fin): array
    {
        $fecha = $fecha ?: date('Y-m-d');
        $inicio = $inicio ?: '07:00:00';
        $fin = $fin ?: '21:00:00';

        $sql = "SELECT e.id_espacio, e.nombre AS espacio, t.nombre AS tipo,
                       CONCAT(ed.nombre, ', ', p.nombre_piso) AS ubicacion, e.capacidad
                FROM espacios e
                JOIN tipos_espacio t ON e.id_tipo = t.id_tipo
                JOIN pisos p ON e.id_piso = p.id_piso
                JOIN edificios ed ON p.id_edificio = ed.id_edificio
                WHERE e.activo = 1
                  AND NOT EXISTS (
                      SELECT 1
                      FROM reservaciones r
                      JOIN estados_reservacion er ON r.id_estado = er.id_estado
                      WHERE r.id_espacio = e.id_espacio
                        AND r.fecha_reserva = :fecha
                        AND er.nombre NOT IN ('CANCELADA', 'RECHAZADA')
                        AND :inicio < r.hora_fin
                        AND :fin > r.hora_inicio
                  )
                ORDER BY e.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['fecha' => $fecha, 'inicio' => $inicio, 'fin' => $fin]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO espacios (id_piso, id_tipo, nombre, capacidad, descripcion, imagen_url)
             VALUES (:id_piso, :id_tipo, :nombre, :capacidad, :descripcion, :imagen_url)"
        );
        $stmt->execute([
            'id_piso' => $data['id_piso'],
            'id_tipo' => $data['id_tipo'],
            'nombre' => $data['nombre'],
            'capacidad' => $data['capacidad'],
            'descripcion' => $data['descripcion'] ?? null,
            'imagen_url' => $data['imagen_url'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $fields = [];
        $params = ['id' => $id];
        foreach (['id_piso', 'id_tipo', 'nombre', 'capacidad', 'descripcion', 'activo', 'imagen_url'] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "{$field} = :{$field}";
                $params[$field] = $data[$field];
            }
        }

        if ($fields === []) {
            return false;
        }

        $stmt = $this->db->prepare('UPDATE espacios SET ' . implode(', ', $fields) . ' WHERE id_espacio = :id');
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE espacios SET activo = 0 WHERE id_espacio = ?');
        return $stmt->execute([$id]);
    }
}
