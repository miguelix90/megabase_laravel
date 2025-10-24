<?php

namespace App\Enums;

enum CentroEnum: int
{
    case HGUGM = 1;
    case CLINIC_BARCELONA = 2;

    public function label(): string
    {
        return match($this) {
            self::HGUGM => 'HGUGM',
            self::CLINIC_BARCELONA => 'Clinic Barcelona',
        };
    }

    public static function options(): array
    {
        return [
            self::HGUGM->value => self::HGUGM->label(),
            self::CLINIC_BARCELONA->value => self::CLINIC_BARCELONA->label(),
        ];
    }
}
