<?php

class EspacioService
{
    public function __construct(private ?EspacioRepository $repository = null)
    {
        $this->repository = $repository ?: new EspacioRepository();
    }

    public function all(): array
    {
        return $this->repository->all();
    }

    public function find(int $id): array
    {
        $space = $this->repository->find($id);
        if (!$space) {
            throw new InvalidArgumentException('Espacio no encontrado.');
        }
        return $space;
    }

    public function available(array $filters): array
    {
        return $this->repository->available(
            $filters['fecha'] ?? null,
            $filters['hora_inicio'] ?? null,
            $filters['hora_fin'] ?? null
        );
    }

    public function create(array $data): array
    {
        $id = $this->repository->create(EspacioValidator::save($data));
        return $this->find($id);
    }

    public function update(int $id, array $data): array
    {
        $this->find($id);
        $this->repository->update($id, EspacioValidator::save($data, true));
        return $this->find($id);
    }

    public function delete(int $id): array
    {
        $this->find($id);
        $this->repository->delete($id);
        return ['mensaje' => 'Espacio desactivado correctamente.'];
    }
}
