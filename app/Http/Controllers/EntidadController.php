<?php

namespace App\Http\Controllers;

use App\Models\Entidad;
use Illuminate\Http\Request;

class EntidadController extends Controller
{
    
    //Listar todas las entidades.

    public function index()
    {
        return response()->json(Entidad::all());
    }


    //Crear una nueva entidad.

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nit'       => 'required|string|max:10|unique:entidades,nit',
            'nombre'    => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'telefono'  => 'required|string|max:100',
        ]);

        $entidad = Entidad::create($validated);

        return response()->json([
            'message'  => 'Entidad creada correctamente.',
            'entidad'  => $entidad,
        ], 201);
    }


    //Mostrar una entidad específica.

    public function show($id)
    {
        return response()->json(Entidad::findOrFail($id));
    }

    //Actualizar una entidad existente.

    public function update(Request $request, $id)
    {
        $entidad = Entidad::findOrFail($id);

        $validated = $request->validate([
            'nit'       => 'required|string|max:10|unique:entidades,nit,' . $entidad->id,
            'nombre'    => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'telefono'  => 'required|string|max:100',
        ]);

        $entidad->update($validated);

        return response()->json([
            'message'  => 'Entidad actualizada correctamente.',
            'entidad'  => $entidad,
        ]);
    }


    //Eliminar una entidad.

    public function destroy($id)
    {
        $entidad = Entidad::findOrFail($id);
        $entidad->delete();

        return response()->json([
            'message' => 'Entidad eliminada correctamente.',
        ]);
    }
}
