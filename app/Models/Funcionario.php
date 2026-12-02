<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Funcionario extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'tipo_documento',
        'num_documento',
        'num_afiliacion',
        'genero',
        'email',
        'direccion',
        'profesion',
        'grupo_etnico',
        'discapacidad',
        'name_anexo',
        'key_anexo',
        'fecha_nacimiento',
        'telefono',
    ];

    public function juntas()
    {
        return $this->hasMany(Junta::class);
    }

    public function asociaciones()
    {
        return $this->hasMany(Asociacion::class);
    }

    /**
     * Obtiene solo los funcionarios actualmente seleccionados (o en old()) para los combos de dignatarios.
     */
    public static function seleccionadosParaFormulario(?object $modelo = null): \Illuminate\Support\Collection
    {
        $campos = ['presidente_id', 'vicepresidente_id', 'secretario_id', 'tesorero_id', 'fiscal_id'];
        $ids = collect($campos)
            ->map(fn ($campo) => old($campo, $modelo?->{$campo}))
            ->filter()
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return collect();
        }

        return static::whereIn('id', $ids)
            ->select(['id', 'num_documento', 'nombre'])
            ->get()
            ->keyBy('id');
    }
}
