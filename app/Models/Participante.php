<?php

namespace App\Models;

use App\Enums\CentroEnum;
use App\Enums\GrupoEnum;
use App\Enums\SexoEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Participante extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'participantes';

    protected $fillable = [
        'codigo_unico',
        'sexo',
        'fecha_nacimiento',
        'externo',
        'adoptado',
        'excluido',
        'motivo_exclusion',
        'grupo',
        'centro',
    ];

    protected function casts(): array
    {
        return [
            'sexo' => SexoEnum::class,
            'fecha_nacimiento' => 'date',
            'externo' => 'boolean',
            'adoptado' => 'boolean',
            'excluido' => 'boolean',
            'grupo' => GrupoEnum::class,
            'centro' => CentroEnum::class,
        ];
    }

    /**
    * Boot del modelo para validaciones automáticas
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($participante) {
            // Validar formato del código único
            if (!preg_match('/^G\d{2}_[A-Z]\d{4}$/', $participante->codigo_unico)) {
                throw new \InvalidArgumentException(
                    'El código único debe tener el formato G##_L#### (ej: G01_A0001)'
                );
            }
        });
    }


    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'codigo_unico',
                'sexo',
                'fecha_nacimiento',
                'externo',
                'adoptado',
                'excluido',
                'motivo_exclusion',
                'grupo',
                'centro',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('participantes');
    }



    // Scopes
    public function scopeNoExcluidos($query)
    {
        return $query->where('excluido', false);
    }

    public function scopePorGrupo($query, GrupoEnum $grupo)
    {
        return $query->where('grupo', $grupo->value);
    }

    public function scopePorCentro($query, CentroEnum $centro)
    {
        return $query->where('centro', $centro->value);
    }

    // Métodos útiles
    public function isFechaNacimientoMissing(): bool
    {
        return $this->fecha_nacimiento &&
            $this->fecha_nacimiento->format('Y-m-d') === '1900-01-01';
    }

    public function getEdad(): ?int
    {
        if (!$this->fecha_nacimiento || $this->isFechaNacimientoMissing()) {
            return null;
        }
        return $this->fecha_nacimiento->age;
    }

    // Relaciones (comentadas, para cuando se creen las otras entidades)
    // public function investigaciones()
    // {
    //     return $this->belongsToMany(Investigacion::class, 'investigacion_participante')
    //                 ->withTimestamps();
    // }

    // public function visitas()
    // {
    //     return $this->hasMany(Visita::class);
    // }
}
