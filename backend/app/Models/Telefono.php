<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Telefono extends Model
{
    protected $table = 'telefonos';
    protected $fillable = ['etiqueta','numero','contacto_id'];
    public function contacto() { return $this->belongsTo(Contacto::class); }
}
