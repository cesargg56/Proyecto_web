<?php

class EspacioValidator
{
    public static function save(array $data, bool $partial = false): array
    {
        $required = ['id_piso', 'id_tipo', 'nombre', 'capacidad'];
        if (!$partial) {
            foreach ($required as $field) {
                if (!isset($data[$field]) || $data[$field] === '') {
                    throw new InvalidArgumentException("El campo {$field} es obligatorio.");
                }
            }
        }

        if (isset($data['capacidad']) && (int) $data['capacidad'] <= 0) {
            throw new InvalidArgumentException('La capacidad debe ser mayor a cero.');
        }

        return $data;
    }
}
