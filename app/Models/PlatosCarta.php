<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Categoria;

class PlatosCarta extends Model{
    public $timestamps = false;
    protected $table = 'platos_carta';
    protected $primaryKey = 'id_plato';
    protected $guarded = ['id_plato'];

    protected $fillable = [
        'id_plato',
        'nombre',
        'descripcion',
        'precio',
        'categoria_id',
        'imagen',
        
    ];

    /**
     * Get the category that owns the dish.
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}