<?php

declare(strict_types=1);

class RolService
{
    public function __construct(private RolRepository $repository)
    {
    }

    public function list(): array
    {
        return $this->repository->getAll();
    }

    public function getById(int $id): array|false
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): array|false
    {
        $id = $this->repository->create($data);
        return $this->getById($id);
    }

    public function update(int $id, array $data): array|false
    {
        $updated = $this->repository->update($id, $data);
        if (!$updated) {
            return false;
        }
        return $this->getById($id);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
