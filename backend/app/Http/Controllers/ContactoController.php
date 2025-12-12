<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use Illuminate\Http\Request;


class ContactoController extends Controller
{
    
    public function index() // listamos los contactos
    {        
        return Contacto::with(['telefonos','emails','direcciones'])->get(); // Obtenemos todos los contactos junto con teléfonos, emails y direcciones
    }

    //crear contacto
    public function store(Request $request)
    {        
        $contacto = Contacto::create($request->only([
            'nombre','fecha_nacimiento','empresa','pagina_web','notas'
        ]));
        
        // cuando tiene teléfono 
        if ($request->has('telefonos')) {
            foreach ($request->telefonos as $tel) {
                $contacto->telefonos()->create($tel);
            }
        }

        // con correo
        if ($request->has('emails')) {
            foreach ($request->emails as $email) {
                $contacto->emails()->create($email);
            }
        }

        // con direcciones
        if ($request->has('direcciones')) {
            foreach ($request->direcciones as $dir) {
                $contacto->direcciones()->create($dir);
            }
        }
        return $contacto->load(['telefonos','emails','direcciones']);
    }
    
    public function show($id) //Buscar concatacto por su id
    {
        return Contacto::with(['telefonos','emails','direcciones'])->findOrFail($id);
    }

    // para actualizar
    public function update(Request $request, $id)
    {
        $contacto = Contacto::findOrFail($id);
        $contacto->update($request->only([
            'nombre','fecha_nacimiento','empresa','pagina_web','notas'
        ]));
        return $contacto->load(['telefonos','emails','direcciones']);
    }

    // eliminar
    public function destroy($id)
    {
        Contacto::findOrFail($id)->delete();
        return response()->json(['mensaje' => 'Contacto eliminado correctamente']);
    }
}