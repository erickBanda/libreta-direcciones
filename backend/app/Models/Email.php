<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Email extends Model
{
    protected $table = 'emails';
    protected $fillable = ['etiqueta','email','contacto_id'];
    public function contacto() { return $this->belongsTo(Contacto::class); }
}

