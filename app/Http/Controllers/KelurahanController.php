<?php

namespace App\Http\Controllers;

use App\Models\Kelurahan;
use App\Http\Requests\StoreKelurahanRequest;
use App\Http\Requests\UpdateKelurahanRequest;
use Illuminate\Http\Request;

class KelurahanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(StoreKelurahanRequest $request)
    {
        // Ambil data tervalidasi dari Form Request
        $validated = $request->validated();

        $kelurahan = Kelurahan::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'message' => 'Kelurahan berhasil ditambahkan.',
                'data' => $kelurahan,
            ]);
        }

        return back()->with('success', 'Kelurahan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kelurahan $kelurahan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kelurahan $kelurahan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateKelurahanRequest $request, Kelurahan $kelurahan)
    {
        // Ambil data tervalidasi dari Form Request
        $validated = $request->validated();

        $kelurahan->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'message' => 'Kelurahan berhasil diperbarui.',
                'data' => $kelurahan->fresh(),
            ]);
        }

        return back()->with('success', 'Kelurahan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Kelurahan $kelurahan)
    {
        $kelurahan->delete();

        if ($request->ajax()) {
            return response()->json([
                'message' => 'Kelurahan berhasil dihapus.'
            ]);
        }

        return back()->with('success', 'Kelurahan berhasil dihapus.');
    }
}
