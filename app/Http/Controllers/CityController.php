<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    // Mostrar todas las ciudades con filtro y paginación
    public function index(Request $request) {
        $search = $request->query('search');
        $query = City::query();

        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        }

        return $query->paginate(10);
    }

    // Crear una nueva ciudad
    public function store(Request $request) {
        return City::create($request->all());
    }

    // Mostrar una ciudad por ID
    public function show($id) {
        return City::findOrFail($id);
    }

    // Actualizar una ciudad por ID
    public function update(Request $request, $id) {
        $city = City::findOrFail($id);
        $city->update($request->all());
        return $city;
    }

    // Eliminar una ciudad por ID
    public function destroy($id) {
        City::destroy($id);
        return response()->json(['message' => 'Eliminado']);
    }
}
