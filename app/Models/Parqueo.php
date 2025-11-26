<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parqueo extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'placa',
        'marca',
        'modelo',
        'color',
        'numero_piso',
        'numero_espacio',
        'fecha_entrada',
        'fecha_salida',
        'estado',
    ];

    protected $casts = [
        'fecha_entrada' => 'datetime',
        'fecha_salida' => 'datetime',
    ];

    /**
     * Relationship: Un parqueo pertenece a un usuario
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Obtener parqueos activos
     */
    public static function activos()
    {
        return static::where('estado', 'activo')->get();
    }

    /**
     * Obtener parqueos inactivos
     */
    public static function inactivos()
    {
        return static::where('estado', 'inactivo')->get();
    }
}
