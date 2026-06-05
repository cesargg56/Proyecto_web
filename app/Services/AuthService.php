<?php

declare(strict_types=1);

class AuthService
{
    public function __construct(private UsuarioRepository $usuarioRepository)
    {
    }

    public function login(array $data): array|false
    {
        $email = trim((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');
        $user = $this->usuarioRepository->findByEmail($email);

        if ($user === false || (int) $user['activo'] !== 1) {
            return false;
        }

        if (!password_verify($password, (string) $user['contrasena_hash'])) {
            return false;
        }

        unset($user['contrasena_hash']);

        return $user;
    }

    public function resetPassword(array $data): array|false
    {
        $email = trim((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');
        $user = $this->usuarioRepository->findByEmail($email);

        if ($user === false || (int) $user['activo'] !== 1) {
            return false;
        }

        $id = (int) $user['id'];
        $updateData = $user;
        $updateData['contrasena'] = $password;

        $updated = $this->usuarioRepository->update($id, $updateData);

        if (!$updated) {
            return false;
        }

        return $this->usuarioRepository->findById($id);
    }
}
