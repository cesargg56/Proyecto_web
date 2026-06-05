<?php

declare(strict_types=1);

class UsuarioValidator
{
    public function validate(array $data, bool $isUpdate = false): array
    {
        $errors = [];

        if (empty(trim((string) ($data['nombre'] ?? '')))) {
            $errors['nombre'] = 'El nombre es obligatorio';
        }

        if (empty(trim((string) ($data['apellido'] ?? '')))) {
            $errors['apellido'] = 'El apellido es obligatorio';
        }

        $email = trim((string) ($data['email'] ?? ''));
        if ($email === '') {
            $errors['email'] = 'El email es obligatorio';
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'El email no tiene un formato valido';
        }

        if (!$isUpdate && empty($data['contrasena'])) {
            $errors['contrasena'] = 'La contrasena es obligatoria';
        }

        $rolId = $data['id_rol'] ?? $data['rol_id'] ?? null;
        if ($rolId === null || $rolId === '') {
            $errors['id_rol'] = 'El rol es obligatorio';
        } elseif (filter_var($rolId, FILTER_VALIDATE_INT) === false || (int)$rolId <= 0) {
            $errors['id_rol'] = 'El rol debe ser un entero valido';
        }

        return $errors;
    }
}
