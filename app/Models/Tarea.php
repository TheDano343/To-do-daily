<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    /** @use HasFactory<\Database\Factories\TareaFactory> */
    use HasFactory;

    protected $primaryKey = 'idTarea';

    protected $fillable = [
        'nombre_tarea',
        'categorias_id',
        'estados_id',
        'users_id'
    ];

    public function Categoria()
    {
        return $this->belongsTo(Categoria::class, 'categorias_id','idCategoria');
    }

    public function Estado()
    {
        return $this->belongsTo(Estado::class, 'estados_id','idEstado');
    }

    public function User()
    {
        return $this->belongsTo(User::class, 'users_id','id');
    }
}
