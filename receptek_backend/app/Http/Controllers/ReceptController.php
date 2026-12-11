<?php

namespace App\Http\Controllers;

use App\Models\Recept;
use App\Http\Requests\StoreReceptRequest;
use App\Http\Requests\UpdateReceptRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReceptController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Recept::with('kategoria:id,nev')->orderBy('id');

        if ($request->filled('kat_id')) {
            $query->where('kat_id', $request->integer('kat_id'));
        }

        $receptek = $query->get()->map(function ($recept) {
            return [
                'id' => $recept->id,
                'nev' => $recept->nev,
                'kat_id' => $recept->kat_id,
                'kategoria_nev' => $recept->kategoria?->nev,
                'kep_eleresi_ut' => $recept->kep_eleresi_ut,
                'leiras' => $recept->leiras,
                'datum' => $recept->datum ?? $recept->created_at?->toDateString(),
            ];
        });

        return response()->json($receptek);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function szuresKategoriaSzerint(int $kat_id): JsonResponse
    {
        $receptek = Recept::with('kategoria:id,nev')
            ->where('kat_id', $kat_id)
            ->orderBy('id')
            ->get();

        return response()->json($receptek);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nev' => ['required', 'string', 'max:255'],
            'kat_id' => ['required', 'integer', 'exists:kategoriak,id'],
            'kep_eleresi_ut' => ['nullable', 'string', 'max:255'],
            'leiras' => ['required', 'string'],
            'datum' => ['nullable', 'date'],
        ]);

        $validated['datum'] = $validated['datum'] ?? now()->toDateString();

        $recept = Recept::create($validated);
        $recept->load('kategoria:id,nev');

        return response()->json($recept, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Recept $recept)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Recept $recept)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReceptRequest $request, Recept $recept)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $recept = Recept::findOrFail($id);
        $recept->delete();

        return response()->json(['message' => 'Recept sikeresen törölve.']);
    }
}
