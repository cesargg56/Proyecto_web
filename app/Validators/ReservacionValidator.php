<?php

class ReservacionValidator
{
    public static function save(array $data, bool $partial = false): array
    {
        $required = ['id_espacio', 'id_usuario', 'fecha_reserva', 'hora_inicio', 'hora_fin', 'proposito'];
        if (!$partial) {
            foreach ($required as $field) {
                if (empty($data[$field])) {
                    throw new InvalidArgumentException("El campo {$field} es obligatorio.");
                }
            }
        }

        if (isset($data['fecha_reserva']) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $data['fecha_reserva'])) {
            throw new InvalidArgumentException('La fecha debe tener formato YYYY-MM-DD.');
        }

        if (isset($data['hora_inicio'], $data['hora_fin']) && $data['hora_fin'] <= $data['hora_inicio']) {
            throw new InvalidArgumentException('La hora de fin debe ser mayor que la hora de inicio.');
        }

        if (isset($data['num_asistentes']) && (int) $data['num_asistentes'] <= 0) {
            throw new InvalidArgumentException('El numero de asistentes debe ser mayor a cero.');
        }

        return $data;
    }
}
