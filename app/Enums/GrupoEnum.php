<?php

namespace App\Enums;

enum GrupoEnum: int
{
    case PACIENTE = 1;
    case CONTROL = 2;
    case PADRE_MADRE = 3;
    case HERMANO_HERMANA = 4;
    case OTRO = 5;
    case NA = -7777;
    case MISSING = -8888;

    /**
     * Obtener la etiqueta legible del grupo
     */
    public function label(): string
    {
        return match($this) {
            self::PACIENTE => 'Paciente',
            self::CONTROL => 'Control',
            self::PADRE_MADRE => 'Padre/Madre',
            self::HERMANO_HERMANA => 'Hermano/Hermana',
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
