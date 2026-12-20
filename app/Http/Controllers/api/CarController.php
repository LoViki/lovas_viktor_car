<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// lásd: https://szit.hu/doku.php?id=oktatas:web:laravel:laravel_adatbazis_kezeles#sql_utasitasok_futtatasa
use Illuminate\Support\Facades\DB;

class CarController extends Controller
{
    // lásd pl.: https://szit.hu/doku.php?id=oktatas:web:laravel:laravel_adatbazis_kezeles#query_builder
    
    // GET /api/cars
    // Minden autó minden adatának lekérdezése
    public function index()
    {
        // Az összes autó lekérdezése Query Builderrel
        $cars = DB::table('cars')->get();

        // HTTP-válasz JSON-formátumban
        return response()->json($cars, 200); //"200 OK" -> lásd feladatsor 8. pont: Minden választ szabályos response formátumban adjon vissza.
    }  
    

    // GET /api/cars/{name}
    // Autók lekérdezése név alapján
    public function show(string $name)
    {
        $cars = DB::table('cars')
            ->where('name', $name)
            ->get();

        return response()->json($cars, 200);
    }

    // POST /api/cars
    // Új autó hozzáadása
    public function create(Request $request)
    {
        $id = DB::table('cars')->insertGetId([
            'name' => $request->input('name'),
            'amount' => $request->input('amount'),
            'type_id' => $request->input('type_id'),
            'color_id' => $request->input('color_id'),
        ]);

        return response()->json([
            'message' => 'Autó sikeresen létrehozva.',
            'id' => $id
        ], 201);
    }

    // PUT /api/cars/{id}
    // Autó adatainak módosítása
    public function update(Request $request, int $id)
    {
        $affected = DB::table('cars')
            ->where('id', $id)
            ->update([
                'name' => $request->input('name'),
                'amount' => $request->input('amount'),
                'type_id' => $request->input('type_id'),
                'color_id' => $request->input('color_id'),
            ]);

        if ($affected === 0) {
            return response()->json([
                'message' => 'Nem található módosítható autó, vagy nem változtak az adatok.'
            ], 404);
        }

        return response()->json([
            'message' => 'Autó sikeresen módosítva.'
        ], 200);
    }

    // DELETE /api/cars/{id}
    // Autó törlése
    public function destroy(int $id)
    {
        $deleted = DB::table('cars')
            ->where('id', $id)
            ->delete();

        if ($deleted === 0) {
            return response()->json([
                'message' => 'Az autó nem található.'
            ], 404);
        }

        return response()->json([
            'message' => 'Autó sikeresen törölve.'
        ], 200);
    }


    // POST /api/types
    public function storeType(Request $request)
    {
        $id = DB::table('types')->insertGetId([
            'name' => $request->input('name'),
        ]);

        return response()->json([
            'message' => 'Típus sikeresen létrehozva.',
            'id' => $id,
        ], 201);
    }

    // POST /api/colors
    public function storeColor(Request $request)
    {
        $id = DB::table('colors')->insertGetId([
            'name' => $request->input('name'),
        ]);

        return response()->json([
            'message' => 'Szín sikeresen létrehozva.',
            'id' => $id,
        ], 201);
    }

    
}
