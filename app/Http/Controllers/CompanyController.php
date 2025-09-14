<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    // Mostrar todas las compañías con filtro y paginación
    public function index(Request $request) {
        $search = $request->query('search');
        $query = Company::query();

        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        }

        return $query->paginate(10);
    }

    // Crear una nueva compañía
    public function store(Request $request) {
        return Company::create($request->all());
    }

    // Mostrar una compañía por ID
    public function show($id) {
        return Company::findOrFail($id);
    }

    // Actualizar una compañía por ID
    public function update(Request $request, $id) {
        $company = Company::findOrFail($id);
        $company->update($request->all());
        return $company;
    }

    // Eliminar una compañía por ID
    public function destroy($id) {
        Company::destroy($id);
        return response()->json(['message' => 'Eliminado']);
    }
}
