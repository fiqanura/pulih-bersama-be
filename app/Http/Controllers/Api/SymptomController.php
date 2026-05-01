<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Symptom;

class SymptomController extends Controller
{
    //
    public function store(Request $request)
    {
    $validated = $request->validate([
        'code' => 'required|string',
        'text' => 'required|string',
        'weight' => 'required|numeric', // Pastikan numeric karena ini bobot
        'category' => 'required|string',
    ]);

    $symptom = Symptom::create($validated);

    return response()->json($symptom, 201);
    }

    public function index()
    {
        $symptoms = Symptom::all();
        return response()->json($symptoms);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'code' => 'required|string',
            'text' => 'required|string',
            'weight' => 'required|numeric',
            'category' => 'required|string',
        ]);

        $symptom = Symptom::findOrFail($id);
        $symptom->update($validated);

        return response()->json([
            'message' => 'Gejala berhasil diperbarui',
            'data' => $symptom
        ]);
    }

    public function destroy($id)
    {
        $symptom = Symptom::findOrFail($id);
        $symptom->delete();

        return response()->json([
            'message' => 'Gejala berhasil dihapus'
        ]);
    }
}
