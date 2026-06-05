<?php

class EdificioService
{
    public function __construct(private ?EdificioRepository $repository = null)
    {
        $this->repository = $repository ?: new EdificioRepository();
    }

    public function all(): array
    {
        return $this->repository->all();
    }

    public function create(array $data): array
    {
        $id = $this->repository->create($data);
        return ['id_edificio' => $id];
    }
}
