<?php

namespace App\Http\Controllers;

use App\Models\Usulan;
use App\Http\Requests\StoreUsulanRequest;
use App\Http\Requests\UpdateUsulanRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UsulanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->getAjaxData($request);
        }

        return view('pages.dashboard.usulan.index');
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
    public function store(StoreUsulanRequest $request)
    {
        $data = $request->validated();

        $data['status'] = 'Diajukan';

        $data['user_id'] = $request->user()->id;

        $userUsulan = Usulan::where('user_id', $request->user()->id)->count();

        if ($userUsulan == 5) {
            return back()->with('error', 'Anda sudah mengajukan usulan 5 kali.');
        }

        // Simpan file ke disk publik
        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('usulan', 'public');
        }

        Usulan::create($data);

        // Kembali ke halaman sebelumnya dengan flash success
        return back()->with('success', 'Usulan berhasil dikirim.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Usulan $usulan)
    {
        $usulan->load(['kecamatan', 'kelurahan'])
            ->loadCount('usulanSupports');

        return view('pages.dashboard.usulan.show', compact('usulan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Usulan $usulan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUsulanRequest $request, Usulan $usulan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Usulan $usulan)
    {
        $usulan->usulanSupports()->delete();

        // Hapus file dari disk publik
        if ($usulan->file) {
            Storage::disk('public')->delete($usulan->file);
        }

        $usulan->delete();

        if (request()->ajax()) {
            return response()->json([
                'message' => 'Usulan berhasil dihapus.',
            ]);
        }

        return back()->with('success', 'Usulan berhasil dihapus.');
    }

    /**
     * Get data for AJAX datatable request
     */
    private function getAjaxData(Request $request)
    {
        $query = Usulan::query()
            ->with(['kecamatan:id,name', 'kelurahan:id,name'])
            ->withCount('usulanSupports');

        // Search
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('fullname', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('kecamatan', function ($qq) use ($search) {
                        $qq->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('kelurahan', function ($qq) use ($search) {
                        $qq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Sorting
        $sortColumn = $request->get('sort', 'fullname');
        $sortDirection = strtolower($request->get('direction', 'asc')) === 'desc' ? 'desc' : 'asc';
        $dir = strtoupper($sortDirection);

        switch ($sortColumn) {
            case 'kecamatan':
                $query->leftJoin('kecamatans as k', 'k.id', '=', 'usulans.kecamatan_id')
                    ->select('usulans.*')
                    ->orderByRaw("
                        CASE
                            WHEN k.name IS NULL OR TRIM(k.name) = '' THEN 1
                            ELSE 0
                        END,
                        TRIM(k.name) {$dir}
                      ");
                break;

            case 'kelurahan':
                $query->leftJoin('kelurahans as l', 'l.id', '=', 'usulans.kelurahan_id')
                    ->select('usulans.*')
                    ->orderByRaw("
                        CASE
                            WHEN l.name IS NULL OR TRIM(l.name) = '' THEN 1
                            ELSE 0
                        END,
                        TRIM(l.name) {$dir}
                      ");
                break;

            case 'votes':
                // usulan_supports_count dihasilkan oleh withCount
                $query->orderBy('usulan_supports_count', $sortDirection);
                break;

            case 'status':
            case 'fullname':
            case 'phone':
            case 'type':
                $col = $sortColumn;
                $query->orderByRaw("
                    CASE
                        WHEN {$col} IS NULL OR TRIM({$col}) = '' THEN 1
                        ELSE 0
                    END,
                    TRIM({$col}) {$dir}
                ");
                break;

            case 'rt':
            case 'rw':
                // Jika rt/rw numeric tersimpan sebagai string, ini tetap aman
                $query->orderBy($sortColumn, $sortDirection);
                break;

            default:
                $query->orderByRaw("
                    CASE
                        WHEN fullname IS NULL OR TRIM(fullname) = '' THEN 1
                        ELSE 0
                    END,
                    TRIM(fullname) ASC
                ");
                break;
        }

        // Count total sebelum pagination (gunakan clone untuk menjaga builder utama)
        $totalRecords = (clone $query)->count('usulans.id');

        // Pagination
        $perPage = max(1, (int) $request->get('per_page', 10));
        $page = max(1, (int) $request->get('page', 1));

        $usulans = $query->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        return response()->json([
            'data' => $usulans->map(function ($u) {
                return [
                    'id' => $u->id,
                    'rt' => $u->rt,
                    'rw' => $u->rw,
                    'status' => $u->status,
                    'fullname' => $u->fullname,
                    'phone' => $u->phone,
                    'type' => $u->type,
                    'description' => $u->description,
                    'usulan_supports_count' => $u->usulan_supports_count ?? 0,
                    'kecamatan' => [
                        'name' => optional($u->kecamatan)->name,
                    ],
                    'kelurahan' => [
                        'name' => optional($u->kelurahan)->name,
                    ],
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
     * Update status usulan (RESTful subresource: PATCH /usulan/{usulan}/status)
     */
    public function updateStatus(Request $request, Usulan $usulan)
    {
        $request->validate([
            'status' => 'required|string|in:Disetujui Desa / Kelurahan,Disetujui Kecamatan,Disetujui Kota,Ditolak',
        ]);

        $current = $usulan->status;
        $to = $request->string('status')->toString();

        // Aturan transisi status yang diperbolehkan
        $transitions = [
            'Diajukan' => ['Disetujui Desa / Kelurahan', 'Ditolak'],
            'Disetujui Desa / Kelurahan' => ['Disetujui Kecamatan', 'Ditolak'],
            'Disetujui Kecamatan' => ['Disetujui Kota', 'Ditolak'],
            'Disetujui Kota' => [],
            'Ditolak' => [],
        ];

        if (!array_key_exists($current, $transitions)) {
            return response()->json([
                'message' => 'Status saat ini tidak dikenali.',
            ], 422);
        }

        if (!in_array($to, $transitions[$current], true)) {
            return response()->json([
                'message' => "Transisi status dari '{$current}' ke '{$to}' tidak diizinkan.",
            ], 422);
        }

        $usulan->status = $to;
        $usulan->save();

        return response()->json([
            'message' => 'Status usulan berhasil diperbarui.',
            'data' => [
                'id' => $usulan->id,
                'status' => $usulan->status,
            ],
        ]);
    }
}
