<?php

class ReservacionRepository
{
    public function __construct(private ?PDO $db = null)
    {
        $this->db = $db ?: Database::getConnection();
    }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM v_reservaciones_detalle ORDER BY fecha_reserva DESC, hora_inicio DESC')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM v_reservaciones_detalle WHERE id_reservacion = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function hasConflict(int $spaceId, string $date, string $start, string $end, ?int $ignoreId = null): bool
    {
        $sql = "SELECT COUNT(*) AS total
                FROM reservaciones r
                JOIN estados_reservacion e ON r.id_estado = e.id_estado
                WHERE r.id_espacio = :id_espacio
                  AND r.fecha_reserva = :fecha_reserva
                  AND e.nombre NOT IN ('CANCELADA', 'RECHAZADA')
                  AND :hora_inicio < r.hora_fin
                  AND :hora_fin > r.hora_inicio";
        $params = [
            'id_espacio' => $spaceId,
            'fecha_reserva' => $date,
            'hora_inicio' => $start,
            'hora_fin' => $end,
        ];

        if ($ignoreId !== null) {
            $sql .= ' AND r.id_reservacion <> :ignore_id';
            $params['ignore_id'] = $ignoreId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $this->db->beginTransaction();
        try {
            $estadoId = $this->estadoId($data['estado'] ?? 'PENDIENTE');
            $stmt = $this->db->prepare(
                "INSERT INTO reservaciones
                 (id_espacio, id_usuario, id_estado, fecha_reserva, hora_inicio, hora_fin, proposito, num_asistentes)
                 VALUES (:id_espacio, :id_usuario, :id_estado, :fecha_reserva, :hora_inicio, :hora_fin, :proposito, :num_asistentes)"
            );
            $stmt->execute([
                'id_espacio' => $data['id_espacio'],
                'id_usuario' => $data['id_usuario'],
                'id_estado' => $estadoId,
                'fecha_reserva' => $data['fecha_reserva'],
                'hora_inicio' => $data['hora_inicio'],
                'hora_fin' => $data['hora_fin'],
                'proposito' => $data['proposito'],
                'num_asistentes' => $data['num_asistentes'] ?? 1,
            ]);

            $id = (int) $this->db->lastInsertId();
            $this->createDetail($id, $data);
            $this->addHistory($id, null, $estadoId, (int) $data['id_usuario'], 'Reserva creada');
            $this->db->commit();
            return $id;
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function update(int $id, array $data): bool
    {
        $current = $this->rawFind($id);
        if (!$current) {
            return false;
        }

        $fields = [];
        $params = ['id' => $id];
        foreach (['id_espacio', 'id_usuario', 'fecha_reserva', 'hora_inicio', 'hora_fin', 'proposito', 'num_asistentes'] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "{$field} = :{$field}";
                $params[$field] = $data[$field];
            }
        }

        if (array_key_exists('estado', $data)) {
            $newEstado = $this->estadoId($data['estado']);
            $fields[] = 'id_estado = :id_estado';
            $params['id_estado'] = $newEstado;
        }

        if ($fields === []) {
            return false;
        }

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('UPDATE reservaciones SET ' . implode(', ', $fields) . ' WHERE id_reservacion = :id');
            $ok = $stmt->execute($params);

            if (isset($newEstado) && (int) $current['id_estado'] !== $newEstado) {
                $userId = (int) ($data['id_usuario'] ?? $current['id_usuario']);
                $this->addHistory($id, (int) $current['id_estado'], $newEstado, $userId, 'Cambio de estado');
            }

            $this->db->commit();
            return $ok;
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function cancel(int $id): bool
    {
        $current = $this->rawFind($id);
        if (!$current) {
            return false;
        }

        $estadoCancelada = $this->estadoId('CANCELADA');
        $stmt = $this->db->prepare('UPDATE reservaciones SET id_estado = ? WHERE id_reservacion = ?');
        $ok = $stmt->execute([$estadoCancelada, $id]);
        $this->addHistory($id, (int) $current['id_estado'], $estadoCancelada, (int) $current['id_usuario'], 'Reserva cancelada');
        return $ok;
    }

    public function rawFind(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM reservaciones WHERE id_reservacion = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    private function estadoId(string $name): int
    {
        $stmt = $this->db->prepare('SELECT id_estado FROM estados_reservacion WHERE nombre = ?');
        $stmt->execute([strtoupper($name)]);
        $id = $stmt->fetchColumn();
        if (!$id) {
            throw new InvalidArgumentException('El estado de reservacion no existe.');
        }
        return (int) $id;
    }

    private function createDetail(int $reservationId, array $data): void
    {
        if (empty($data['observaciones']) && empty($data['equipo_adicional']) && !isset($data['requiere_limpieza'])) {
            return;
        }

        $stmt = $this->db->prepare(
            "INSERT INTO detalle_reservacion (id_reservacion, observaciones, equipo_adicional, requiere_limpieza)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            $reservationId,
            $data['observaciones'] ?? null,
            $data['equipo_adicional'] ?? null,
            !empty($data['requiere_limpieza']) ? 1 : 0,
        ]);
    }

    private function addHistory(int $reservationId, ?int $oldState, int $newState, int $userId, string $note): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO historial_estados
             (id_reservacion, id_estado_anterior, id_estado_nuevo, id_usuario, observacion)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$reservationId, $oldState, $newState, $userId, $note]);
    }
}
