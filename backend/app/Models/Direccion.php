<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Direccion extends Model
{
    protected $table = 'direcciones';
    protected $fillable = ['etiqueta','calle','ciudad','estado','codigo_postal','pais','contacto_id'];
    public function contacto() { return $this->belongsTo(Contacto::class); }
}
