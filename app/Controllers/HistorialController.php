<?php

declare(strict_types=1);

class HistorialController
{
    public function __construct(private HistorialService $historialService)
    {
    }

    public function index(Request $request): void
    {
        Response::json(['success' => true, 'message' => 'Historial obtenido correctamente', 'data' => $this->historialService->reservations()]);
    }

    public function estados(Request $request): void
    {
        Response::json(['success' => true, 'message' => 'Historial de estados obtenido correctamente', 'data' => $this->historialService->stateChanges()]);
    }
}
