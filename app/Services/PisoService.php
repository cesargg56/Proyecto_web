<?php

class PisoService
{
    public function __construct(private ?PisoRepository $repository = null)
    {
        $this->repository = $repository ?: new PisoRepository();
    }

    public function all(): array
    {
        return $this->repository->all();
    }

    public function create(array $data): array
    {
        $id = $this->repository->create($data);
        return ['id_piso' => $id];
    }
}
