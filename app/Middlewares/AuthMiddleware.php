<?php

declare(strict_types=1);

class AuthMiddleware implements Middleware
{
    public function handle(Request $request): void
    {
        // MVP academico: aqui se puede validar JWT cuando agreguen autenticacion real.
    }
}
