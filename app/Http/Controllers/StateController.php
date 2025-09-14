<?php

namespace App\Http\Controllers;

use App\Models\State;
use Illuminate\Http\Request;

class StateController extends Controller
{
    // Mostrar todos los estados con filtro y paginación
    public function index(Request $request) {
        $search = $request->query('search');
        $query = State::query();

        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        }

        return $query->paginate(10);
    }

    // Crear un nuevo estado
    public function store(Request $request) {
        return State::create($request->all());
    }

    // Mostrar un estado por ID
    public function show($id) {
        return State::findOrFail($id);
    }

    // Actualizar un estado por ID
    public function update(Request $request, $id) {
        $state = State::findOrFail($id);
        $state->update($request->all());
        return $state;
    }

    // Eliminar un estado por ID
    public function destroy($id) {
        State::destroy($id);
        return response()->json(['message' => 'Eliminado']);
    }
}
