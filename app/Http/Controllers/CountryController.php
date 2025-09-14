<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    // Mostrar todos los países con filtro y paginación
    public function index(Request $request) {
        $search = $request->query('search');
        $query = Country::query();

        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        }

        return $query->paginate(10);
    }

    // Crear un nuevo país
    public function store(Request $request) {
        return Country::create($request->all());
    }

    // Mostrar un país por ID
    public function show($id) {
        return Country::findOrFail($id);
    }

    // Actualizar un país por ID
    public function update(Request $request, $id) {
        $country = Country::findOrFail($id);
        $country->update($request->all());
        return $country;
    }

    // Eliminar un país por ID
    public function destroy($id) {
        Country::destroy($id);
        return response()->json(['message' => 'Eliminado']);
    }
}
