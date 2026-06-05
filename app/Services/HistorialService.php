<?php

class HistorialService
{
    public function __construct(private ?HistorialRepository $repository = null)
    {
        $this->repository = $repository ?: new HistorialRepository();
    }

    public function reservations(): array
    {
        return $this->repository->reservations();
    }

    public function stateChanges(): array
    {
        return $this->repository->stateChanges();
    }
}
