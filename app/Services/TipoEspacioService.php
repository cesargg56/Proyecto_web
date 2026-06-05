<?php

class TipoEspacioService
{
    public function __construct(private ?TipoEspacioRepository $repository = null)
    {
        $this->repository = $repository ?: new TipoEspacioRepository();
    }

    public function all(): array
    {
        return $this->repository->all();
    }

    public function create(array $data): array
    {
        $id = $this->repository->create($data);
        return ['id_tipo' => $id];
    }
}
