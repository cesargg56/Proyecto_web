<?php

declare(strict_types=1);

class EdificioController
{
    public function __construct(private EdificioService $edificioService)
    {
    }

    public function index(Request $request): void
    {
        Response::json(['success' => true, 'message' => 'Lista de edificios obtenida correctamente', 'data' => $this->edificioService->all()]);
    }

    public function store(Request $request): void
    {
        try {
            Response::json(['success' => true, 'message' => 'Edificio creado correctamente', 'data' => $this->edificioService->create($request->getBody())], 201);
        } catch (Throwable $exception) {
            Response::json(['success' => false, 'message' => $exception->getMessage()], 400);
        }
    }
}
