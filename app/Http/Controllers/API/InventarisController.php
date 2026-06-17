<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Inventaris;

class InventarisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $inventaris = Inventaris::latest()->get();

    return response()->json($inventaris);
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
    $inventaris = Inventaris::create($request->all());

    return response()->json($inventaris, 201);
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
    $inventaris = Inventaris::findOrFail($id);

    $inventaris->update($request->all());

    return response()->json($inventaris);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $inventaris = Inventaris::findOrFail($id);

    $inventaris->delete();

    return response()->json([
        'message' => 'Data berhasil dihapus'
    ]);
}
}
