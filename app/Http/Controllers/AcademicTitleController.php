<?php

namespace App\Http\Controllers;

use App\Models\AcademicTitle;
use Illuminate\Http\Request;

class AcademicTitleController extends Controller
{
    // Mostrar títulos académicos con filtro y paginación
    public function index(Request $request) {
        $search = $request->query('search');
        $query = AcademicTitle::query();

        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        }

        return $query->paginate(10);
    }

    // Guardar un nuevo título académico
    public function store(Request $request) {
        return AcademicTitle::create($request->all());
    }

    // Mostrar un título académico por ID
    public function show($id) {
        return AcademicTitle::findOrFail($id);
    }

    // Actualizar un título académico por ID
    public function update(Request $request, $id) {
        $title = AcademicTitle::findOrFail($id);
        $title->update($request->all());
        return $title;
    }

    // Eliminar un título académico por ID
    public function destroy($id) {
        AcademicTitle::destroy($id);
        return response()->json(['message' => 'Eliminado']);
    }
}
