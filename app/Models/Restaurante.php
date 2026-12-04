<?php
namespace App\Models;

use App\Models\Concerns\HasActiveStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Restaurante extends Model
{
    use HasActiveStatus, HasFactory;

    protected $table = 'cat_restaurante';

    protected $primaryKey = 'id_restaurante';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
    'id_usuario',
    'id_seccion',
    'nombre',
    'descripcion',
    'direccion',
    'rango_precios',
    'ubicacion_url',
    'telefono',
    'instagram',
    'facebook',
    'tiktok',
    'latitud',
    'longitud',
    'estatus',
    'solicitud',
    'fecha_registro',
    ];

    public const CREATED_AT = 'fecha_registro';

    protected function casts(): array
    {
        return [
            'id_usuario' => 'integer',
            'id_seccion' => 'integer',
            'estatus' => 'boolean',
            'latitud' => 'decimal:7',
            'longitud' => 'decimal:7',
            'fecha_registro' => 'datetime',
        ];
    }

    // Usuario que publicó el restaurante
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }

    // Categoría del restaurante
    public function seccion(): BelongsTo
    {
        return $this->belongsTo(Seccion::class, 'id_seccion', 'id_seccion');
    }

    // Fotografías del restaurante
    public function imagenes(): HasMany
    {
        return $this->hasMany(Imagen::class, 'id_restaurante', 'id_restaurante')
            ->where('uso', Imagen::USO_RESTAURANTE)
            ->orderBy('id_imagen');
    }

    // Horarios de atención del restaurante
    public function horarios(): HasMany
    {
        return $this->hasMany(
        Horario::class,
        'id_restaurante',
        'id_restaurante'
        );
    }

    // Reseñas del restaurante
    public function resenas()
    {
    return $this->hasMany(Resena::class, 'id_restaurante');
    }
}
