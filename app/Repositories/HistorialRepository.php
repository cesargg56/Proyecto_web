<?php

class HistorialRepository
{
    public function __construct(private ?PDO $db = null)
    {
        $this->db = $db ?: Database::getConnection();
    }

    public function reservations(): array
    {
        return $this->db->query('SELECT * FROM v_historial_usuario')->fetchAll();
    }

    public function stateChanges(): array
    {
        $sql = "SELECT h.id_historial, h.id_reservacion,
                       anterior.nombre AS estado_anterior,
                       nuevo.nombre AS estado_nuevo,
                       CONCAT(u.nombre, ' ', u.apellido) AS usuario,
                       h.fecha_cambio, h.observacion
                FROM historial_estados h
                LEFT JOIN estados_reservacion anterior ON h.id_estado_anterior = anterior.id_estado
                JOIN estados_reservacion nuevo ON h.id_estado_nuevo = nuevo.id_estado
                JOIN usuarios u ON h.id_usuario = u.id_usuario
                ORDER BY h.fecha_cambio DESC";
        return $this->db->query($sql)->fetchAll();
    }
}
