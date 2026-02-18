<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Estudiante = 'estudiante';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Estudiante => 'Estudiante',
        };
    }
}
