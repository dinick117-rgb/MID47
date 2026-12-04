<?php

namespace App\Models;

use App\Models\Concerns\HasActiveStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CatPagina extends Model
{
    use HasActiveStatus;

    protected $table = 'cat_paginas';
    protected $primaryKey = 'id_pagina';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nombre',
        'slug',
        'estatus',
        'fecha_registro',
    ];

    public const CREATED_AT = 'fecha_registro';

    protected function casts(): array
    {
        return [
            'estatus' => 'boolean',
            'fecha_registro' => 'datetime',
        ];
    }

    public function contenidos(): HasMany
    {
        return $this->hasMany(
            Contenido::class,
            'id_pagina',
            'id_pagina'
        );
    }

    public function imagenes(): HasMany
    {
        return $this->hasMany(
            Imagen::class,
            'id_pagina',
            'id_pagina'
        );
    }
}
