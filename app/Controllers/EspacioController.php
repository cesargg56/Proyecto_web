<?php

declare(strict_types=1);

class EspacioController
{
    public function __construct(
        private EspacioService $espacioService,
        private EspacioValidator $espacioValidator
    ) {
    }

    public function index(Request $request): void
    {
        Response::json(['success' => true, 'message' => 'Lista de espacios obtenida correctamente', 'data' => $this->espacioService->all()]);
    }

    public function disponibles(Request $request): void
    {
        Response::json(['success' => true, 'message' => 'Espacios disponibles obtenidos correctamente', 'data' => $this->espacioService->available($request->getQueryParams())]);
    }

    public function show(Request $request): void
    {
        try {
            Response::json(['success' => true, 'message' => 'Espacio obtenido correctamente', 'data' => $this->espacioService->find((int) $request->getParam('id'))]);
        } catch (InvalidArgumentException $exception) {
            Response::json(['success' => false, 'message' => $exception->getMessage()], 404);
        }
    }

    public function store(Request $request): void
    {
        try {
            Response::json(['success' => true, 'message' => 'Espacio creado correctamente', 'data' => $this->espacioService->create($request->getBody())], 201);
        } catch (Throwable $exception) {
            Response::json(['success' => false, 'message' => $exception->getMessage()], 400);
        }
    }

    public function update(Request $request): void
    {
        try {
            Response::json(['success' => true, 'message' => 'Espacio actualizado correctamente', 'data' => $this->espacioService->update((int) $request->getParam('id'), $request->getBody())]);
        } catch (InvalidArgumentException $exception) {
            Response::json(['success' => false, 'message' => $exception->getMessage()], 404);
        } catch (Throwable $exception) {
            Response::json(['success' => false, 'message' => $exception->getMessage()], 400);
        }
    }

    public function destroy(Request $request): void
    {
        try {
            $this->espacioService->delete((int) $request->getParam('id'));
            Response::json(['success' => true, 'message' => 'Espacio desactivado correctamente']);
        } catch (InvalidArgumentException $exception) {
            Response::json(['success' => false, 'message' => $exception->getMessage()], 404);
        }
    }
}
