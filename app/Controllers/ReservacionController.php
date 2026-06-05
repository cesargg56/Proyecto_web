<?php

declare(strict_types=1);

class ReservacionController
{
    public function __construct(
        private ReservacionService $reservacionService,
        private ReservacionValidator $reservacionValidator
    ) {
    }

    public function index(Request $request): void
    {
        Response::json(['success' => true, 'message' => 'Lista de reservaciones obtenida correctamente', 'data' => $this->reservacionService->all()]);
    }

    public function show(Request $request): void
    {
        try {
            Response::json(['success' => true, 'message' => 'Reservacion obtenida correctamente', 'data' => $this->reservacionService->find((int) $request->getParam('id'))]);
        } catch (InvalidArgumentException $exception) {
            Response::json(['success' => false, 'message' => $exception->getMessage()], 404);
        }
    }

    public function store(Request $request): void
    {
        try {
            Response::json(['success' => true, 'message' => 'Reservacion creada correctamente', 'data' => $this->reservacionService->create($request->getBody())], 201);
        } catch (Throwable $exception) {
            Response::json(['success' => false, 'message' => $exception->getMessage()], 400);
        }
    }

    public function update(Request $request): void
    {
        try {
            Response::json(['success' => true, 'message' => 'Reservacion actualizada correctamente', 'data' => $this->reservacionService->update((int) $request->getParam('id'), $request->getBody())]);
        } catch (InvalidArgumentException $exception) {
            Response::json(['success' => false, 'message' => $exception->getMessage()], 404);
        } catch (Throwable $exception) {
            Response::json(['success' => false, 'message' => $exception->getMessage()], 400);
        }
    }

    public function destroy(Request $request): void
    {
        try {
            Response::json(['success' => true, 'message' => 'Reservacion cancelada correctamente', 'data' => $this->reservacionService->cancel((int) $request->getParam('id'))]);
        } catch (InvalidArgumentException $exception) {
            Response::json(['success' => false, 'message' => $exception->getMessage()], 404);
        }
    }
}
