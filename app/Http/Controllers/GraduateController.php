<?php

namespace App\Http\Controllers;

use App\Models\Graduate;
use Illuminate\Http\Request;

class GraduateController extends Controller
{
    // Mostrar todos los graduados con filtro y paginación
    public function index(Request $request) {
        $search = $request->query('search');
        $query = Graduate::query();

        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        }

        return $query->paginate(10);
    }

    // Crear un nuevo graduado
    public function store(Request $request) {
        return Graduate::create($request->all());
    }

    // Mostrar un graduado por ID
    public function show($id) {
        return Graduate::findOrFail($id);
    }

    // Actualizar un graduado por ID
    public function update(Request $request, $id) {
        $graduate = Graduate::findOrFail($id);
        $graduate->update($request->all());
        return $graduate;
    }

    // Eliminar un graduado por ID
    public function destroy($id) {
        Graduate::destroy($id);
        return response()->json(['message' => 'Eliminado']);
    }
}
