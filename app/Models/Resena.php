<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resena extends Model
{
    protected $table = 'cat_resenas';

    protected $primaryKey = 'id_resena';

    public $timestamps = true;

    const CREATED_AT = 'fecha_registro';
    const UPDATED_AT = 'fecha_actualizacion';

    protected $fillable = [
        'id_restaurante',
        'id_usuario',
        'titulo',
        'comentario',
        'calificacion',
        'estatus',
    ];

    public function restaurante(): BelongsTo
    {
        return $this->belongsTo(Restaurante::class, 'id_restaurante');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }}