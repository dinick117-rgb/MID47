<?php

namespace App\Models;

use App\Models\Concerns\HasActiveStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contenido extends Model
{
    use HasActiveStatus;

    protected $table = 'cat_contenido';
    protected $primaryKey = 'id_contenido';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_pagina',
        'titulo',
        'contenido',
        'estatus',
        'fecha_registro',
    ];

    public const CREATED_AT = 'fecha_registro';

    protected function casts(): array
    {
        return [
            'id_pagina' => 'integer',
            'estatus' => 'boolean',
            'fecha_registro' => 'datetime',
        ];
    }

    public function pagina(): BelongsTo
    {
        return $this->belongsTo(CatPagina::class, 'id_pagina', 'id_pagina');
    }
}
