<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeArea;
use Illuminate\Http\Request;

class KnowledgeAreaController extends Controller
{
    // Mostrar todas las áreas de conocimiento con filtro y paginación
    public function index(Request $request) {
        $search = $request->query('search');
        $query = KnowledgeArea::query();

        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        }

        return $query->paginate(10);
    }

    // Crear una nueva área de conocimiento
    public function store(Request $request) {
        return KnowledgeArea::create($request->all());
    }

    // Mostrar un área de conocimiento por ID
    public function show($id) {
        return KnowledgeArea::findOrFail($id);
    }

    // Actualizar un área de conocimiento por ID
    public function update(Request $request, $id) {
        $area = KnowledgeArea::findOrFail($id);
        $area->update($request->all());
        return $area;
    }

    // Eliminar un área de conocimiento por ID
    public function destroy($id) {
        KnowledgeArea::destroy($id);
        return response()->json(['message' => 'Eliminado']);
    }
}
