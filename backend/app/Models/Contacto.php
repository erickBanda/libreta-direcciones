<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contacto extends Model
{
    protected $table = 'contactos';
    protected $fillable = ['nombre','fecha_nacimiento','empresa','pagina_web','notas'];
    protected $casts = ['fecha_nacimiento' => 'date'];

    public function telefonos() { return $this->hasMany(Telefono::class); }
    public function emails() { return $this->hasMany(Email::class); }
    public function direcciones() { return $this->hasMany(Direccion::class); }
}

