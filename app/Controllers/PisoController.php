<?php

declare(strict_types=1);

class PisoController
{
    public function __construct(private PisoService $pisoService)
    {
    }

    public function index(Request $request): void
    {
        Response::json(['success' => true, 'message' => 'Lista de pisos obtenida correctamente', 'data' => $this->pisoService->all()]);
    }

    public function store(Request $request): void
    {
        try {
            Response::json(['success' => true, 'message' => 'Piso creado correctamente', 'data' => $this->pisoService->create($request->getBody())], 201);
        } catch (Throwable $exception) {
            Response::json(['success' => false, 'message' => $exception->getMessage()], 400);
        }
    }
}
