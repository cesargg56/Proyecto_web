<?php

declare(strict_types=1);

class TipoEspacioController
{
    public function __construct(private TipoEspacioService $tipoEspacioService)
    {
    }

    public function index(Request $request): void
    {
        Response::json(['success' => true, 'message' => 'Lista de tipos de espacio obtenida correctamente', 'data' => $this->tipoEspacioService->all()]);
    }

    public function store(Request $request): void
    {
        try {
            Response::json(['success' => true, 'message' => 'Tipo de espacio creado correctamente', 'data' => $this->tipoEspacioService->create($request->getBody())], 201);
        } catch (Throwable $exception) {
            Response::json(['success' => false, 'message' => $exception->getMessage()], 400);
        }
    }
}
