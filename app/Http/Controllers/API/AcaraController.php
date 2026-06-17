<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Acara;
use Illuminate\Http\Request;

class AcaraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    return response()->json(
        Acara::latest()->get()
    );
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'nama_acara' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'tanggal_waktu' => 'required|date',
        'lokasi' => 'required|string|max:255',
        'penanggung_jawab' => 'nullable|string|max:255',
        'status' => 'required|string',
    ]);

    $acara = Acara::create($validated);

    return response()->json([
        'message' => 'Acara berhasil ditambahkan',
        'data' => $acara
    ], 201);
}


    /**
     * Display the specified resource.
     */
     public function show(string $id)
    {
        $acara = Acara::findOrFail($id);

        return response()->json($acara);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $acara = Acara::findOrFail($id);

    $validated = $request->validate([
        'nama_acara' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'tanggal_waktu' => 'required|date',
        'lokasi' => 'required|string|max:255',
        'penanggung_jawab' => 'nullable|string|max:255',
        'status' => 'required|string',
    ]);

    $acara->update($validated);

    return response()->json([
        'message' => 'Acara berhasil diupdate',
        'data' => $acara
    ]);
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $acara = Acara::findOrFail($id);

        $acara->delete();

        return response()->json([
            'message' => 'Acara berhasil dihapus'
        ]);
    }
}

