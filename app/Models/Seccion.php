<?php

namespace App\Models;

use App\Models\Concerns\HasActiveStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seccion extends Model
{
    use HasActiveStatus, HasFactory;

    protected $table = 'cat_secciones';
    protected $primaryKey = 'id_seccion';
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

    public function restaurantes(): HasMany
    {
        return $this->hasMany(Restaurante::class, 'id_seccion', 'id_seccion');
    }

    public function contenidos(): HasMany
    {
        return $this->hasMany(Contenido::class, 'id_seccion', 'id_seccion');
    }
}
