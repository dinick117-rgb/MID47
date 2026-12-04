<?php

namespace App\Models;

use App\Models\Concerns\HasActiveStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Imagen extends Model
{
    use HasActiveStatus;

    public const USO_RESTAURANTE = 'restaurante';
    public const USO_PRINCIPAL = 'principal';

    protected $table = 'cat_imagenes';
    protected $primaryKey = 'id_imagen';

    protected $fillable = [
        'id_restaurante',
        'id_pagina',
        'ruta',
        'texto_alternativo',
        'uso',
        'estatus',
        'fecha_registro',
    ];

    public const CREATED_AT = 'fecha_registro';

    protected function casts(): array
    {
        return [
            'id_restaurante' => 'integer',
            'id_pagina' => 'integer',
            'estatus' => 'boolean',
            'fecha_registro' => 'datetime',
        ];
    }

    public function restaurante(): BelongsTo
    {
        return $this->belongsTo(
            Restaurante::class,
            'id_restaurante',
            'id_restaurante'
        );
    }

    public function pagina(): BelongsTo
    {
        return $this->belongsTo(
            CatPagina::class,
            'id_pagina',
            'id_pagina'
        );
    }

    public function getUrlAttribute(): string
    {
        return asset($this->ruta);
    }
}
