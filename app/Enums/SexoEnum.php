<?php

namespace App\Enums;

enum SexoEnum: int
{
    case HOMBRE = 1;
    case MUJER = 2;
    case OTRO = 3;
    case NA = -7777;
    case MISSING = -8888;

    /**
     * Obtener la etiqueta legible del sexo
     */
    public function label(): string
    {
        return match($this) {
            self::HOMBRE => 'Hombre',
            self::MUJER => 'Mujer',
            self::OTRO => 'Otro',
            self::NA => 'No Aplica',
            self::MISSING => 'Missing Value',
        };
    }

    /**
     * Obtener todos los valores como array para selects
     */
    public static function toArray(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Obtener todos los casos con sus labels
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }
        return $options;
    }
}
