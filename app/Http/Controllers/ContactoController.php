<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\Entidad;
use Illuminate\Http\Request;

class ContactoController extends Controller
{

    //Obtener todos los contactos.

    public function index()
    {
        $contactos = Contacto::with('entidad')->get();
        return response()->json($contactos);
    }


    //Crear un nuevo contacto

    public function store(Request $request)
    {
        $validated = $request->validate([
            'entidad_id'       => 'required|exists:entidades,id',
            'identificacion'   => 'required|string|max:50|unique:contactos,identificacion',
            'nombre'           => 'required|string|max:255',
            'email'            => 'nullable|email|max:255',
            'telefono'         => 'nullable|string|max:100',
            'direccion'        => 'nullable|string|max:255',
            'notas'            => 'nullable|string',
            'fecha_nacimiento' => 'nullable|date',
        ]);

        // Validación: evitar duplicados (nombre + email)
        if (!empty($validated['email'])) {
            $duplicado = Contacto::where('nombre', $validated['nombre'])
                ->where('email', $validated['email'])
                ->exists();

            if ($duplicado) {
                return response()->json([
                    'error' => 'Ya existe un contacto con el mismo nombre y correo electrónico.',
                ], 422);
            }
        }

        $contacto = Contacto::create($validated);

        return response()->json([
            'message'  => 'Contacto creado correctamente.',
            'contacto' => $contacto,
        ], 201);
    }


    //Mostrar un contacto específico

    public function show($id)
    {
        $contacto = Contacto::with('entidad')->findOrFail($id);
        return response()->json($contacto);
    }


    //Actualizar un contacto existente

    public function update(Request $request, $id)
    {
        $contacto = Contacto::findOrFail($id);

        $validated = $request->validate([
            'entidad_id'       => 'required|exists:entidades,id',
            'identificacion'   => 'required|string|max:50|unique:contactos,identificacion,' . $contacto->id,
            'nombre'           => 'required|string|max:255',
            'email'            => 'nullable|email|max:255',
            'telefono'         => 'nullable|string|max:100',
            'direccion'        => 'nullable|string|max:255',
            'notas'            => 'nullable|string',
            'fecha_nacimiento' => 'nullable|date',
        ]);

        // Validación para evitar duplicados en otros contactos
        if (!empty($validated['email'])) {
            $duplicado = Contacto::where('nombre', $validated['nombre'])
                ->where('email', $validated['email'])
                ->where('id', '!=', $contacto->id)
                ->exists();

            if ($duplicado) {
                return response()->json([
                    'error' => 'Ya existe otro contacto con el mismo nombre y correo electrónico.',
                ], 422);
            }
        }

        $contacto->update($validated);

        return response()->json([
            'message'  => 'Contacto actualizado correctamente.',
            'contacto' => $contacto,
        ]);
    }


    //Eliminar un contacto

    public function destroy($id)
    {
        $contacto = Contacto::findOrFail($id);
        $contacto->delete();

        return response()->json([
            'message' => 'Contacto eliminado correctamente.',
        ]);
    }
}
