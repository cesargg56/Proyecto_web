<?php

class ReservacionService
{
    public function __construct(private ?ReservacionRepository $repository = null)
    {
        $this->repository = $repository ?: new ReservacionRepository();
    }

    public function all(): array
    {
        return $this->repository->all();
    }

    public function find(int $id): array
    {
        $reservation = $this->repository->find($id);
        if (!$reservation) {
            throw new InvalidArgumentException('Reservacion no encontrada.');
        }
        return $reservation;
    }

    public function create(array $data): array
    {
        $data = ReservacionValidator::save($data);
        if ($this->repository->hasConflict((int) $data['id_espacio'], $data['fecha_reserva'], $data['hora_inicio'], $data['hora_fin'])) {
            throw new InvalidArgumentException('Conflicto de horario: el espacio ya tiene una reserva en ese rango.');
        }

        $id = $this->repository->create($data);
        return $this->find($id);
    }

    public function update(int $id, array $data): array
    {
        $this->find($id);
        $current = $this->repository->rawFind($id);
        $data = ReservacionValidator::save($data, true);

        $spaceId = (int) ($data['id_espacio'] ?? $current['id_espacio']);
        $date = $data['fecha_reserva'] ?? $current['fecha_reserva'];
        $start = $data['hora_inicio'] ?? $current['hora_inicio'];
        $end = $data['hora_fin'] ?? $current['hora_fin'];

        if ($this->repository->hasConflict($spaceId, $date, $start, $end, $id)) {
            throw new InvalidArgumentException('Conflicto de horario: el espacio ya tiene una reserva en ese rango.');
        }

        $this->repository->update($id, $data);
        return $this->find($id);
    }

    public function cancel(int $id): array
    {
        $this->find($id);
        $this->repository->cancel($id);
        return $this->find($id);
    }
}
