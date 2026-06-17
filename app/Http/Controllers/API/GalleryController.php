<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    return response()->json(
        Gallery::latest()->get()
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
    // Validasi input
    $validated = $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'foto_path' => 'required|string',
        'tanggal_kegiatan' => 'required|date',
        'kategori' => 'nullable|string|max:100',
    ]);

    // Simpan data ke database
    $gallery = Gallery::create([
        'judul' => $validated['judul'],
        'deskripsi' => $validated['deskripsi'] ?? null,
        'foto_path' => $validated['foto_path'],
        'tanggal_kegiatan' => $validated['tanggal_kegiatan'],
        'kategori' => $validated['kategori'] ?? null,

        // otomatis mengambil user login
        'user_id' => 1
    ]);

    // Response sukses
    return response()->json([
        'message' => 'Foto gallery berhasil ditambahkan',
        'data' => $gallery
    ], 201);
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
    $gallery = Gallery::findOrFail($id);

    $gallery->update($request->all());

    return response()->json($gallery);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $gallery = Gallery::findOrFail($id);

    $gallery->delete();

    return response()->json([
        'message' => 'Data berhasil dihapus'
    ]);
}
}
