<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use App\Http\Requests\StoreKecamatanRequest;
use App\Http\Requests\UpdateKecamatanRequest;
use Illuminate\Http\Request;

class KecamatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->getAjaxData($request);
        }

        return view('pages.dashboard.kecamatan.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.dashboard.kecamatan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreKecamatanRequest $request)
    {
        // Validasi input: hanya butuh "name"
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:kecamatans,name',
        ]);

        // Simpan data (hindari mass-assignment)
        $kecamatan = new Kecamatan();
        $kecamatan->name = $validated['name'];
        $kecamatan->save();

        return redirect()
            ->route('kecamatan.index')
            ->with('success', 'Kecamatan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kecamatan $kecamatan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kecamatan $kecamatan)
    {
        return view('pages.dashboard.kecamatan.edit', compact('kecamatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateKecamatanRequest $request, Kecamatan $kecamatan)
    {
        // Validasi input: hanya butuh "name"
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:kecamatans,name,' . $kecamatan->id,
        ]);

        $kecamatan->name = $validated['name'];
        $kecamatan->save();

        return redirect()
            ->route('kecamatan.index')
            ->with('success', 'Kecamatan berhasil diperbarui!');
    }

    /**
     * Get data for AJAX datatable request
     */
    private function getAjaxData(Request $request)
    {
        $query = Kecamatan::withCount('kelurahans');

        // Searching
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        // Sorting
        $sortColumn = $request->get('sort', 'name');
        $sortDirection = strtolower($request->get('direction', 'asc')) === 'desc' ? 'desc' : 'asc';

        if (in_array($sortColumn, ['name', 'kelurahans_count', 'created_at'])) {
            if ($sortColumn === 'name') {
                $dir = strtoupper($sortDirection);
                $query->orderByRaw("
                    CASE
                        WHEN name IS NULL OR TRIM(name) = '' THEN 1
                        ELSE 0
                    END,
                    TRIM(name) {$dir}
                ");
            } else {
                $query->orderBy($sortColumn, $sortDirection);
            }
        } else {
            // fallback aman
            $query->orderByRaw("
                CASE
                    WHEN name IS NULL OR TRIM(name) = '' THEN 1
                    ELSE 0
                END,
                TRIM(name) ASC
            ");
        }

        // Total sebelum pagination
        $totalRecords = (clone $query)->count();

        // Pagination
        $perPage = max(1, (int) $request->get('per_page', 10));
        $page = max(1, (int) $request->get('page', 1));

        $items = $query->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        return response()->json([
            'data' => $items->map(function ($k) {
                return [
                    'id' => $k->id,
                    'name' => $k->name,
                    'kelurahans_count' => (int) ($k->kelurahans_count ?? 0),
                    'created_at' => optional($k->created_at)->format('d/m/Y H:i'),
                ];
            }),
            'pagination' => [
                'current_page' => (int) $page,
                'per_page' => (int) $perPage,
                'total' => (int) $totalRecords,
                'last_page' => (int) ceil($totalRecords / $perPage),
                'from' => $totalRecords > 0 ? (($page - 1) * $perPage) + 1 : 0,
                'to' => min($page * $perPage, $totalRecords),
            ],
            'sort' => [
                'column' => $sortColumn,
                'direction' => $sortDirection,
            ],
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Kecamatan $kecamatan)
    {
        // Cegah hapus jika masih memiliki kelurahan
        if ($kecamatan->kelurahans()->exists()) {
            return redirect()
                ->route('kecamatan.index')
                ->with('error', 'Kecamatan tidak dapat dihapus karena masih memiliki kelurahan.');
        }

        $kecamatan->delete();

        return redirect()->route('kecamatan.index')
            ->with('success', 'Kecamatan berhasil dihapus!');
    }
}
