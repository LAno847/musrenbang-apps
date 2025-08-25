<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->getAjaxData($request);
        }

        return view('pages.dashboard.users.index');
    }

    /**
     * Get data for AJAX datatable request
     */
    private function getAjaxData(Request $request)
    {
        $query = User::with('roles');

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }
        $sortColumn = $request->get('sort', 'name');
        $sortDirection = strtolower($request->get('direction', 'asc')) === 'desc' ? 'desc' : 'asc';
    
        if (in_array($sortColumn, ['name', 'email', 'nik', 'created_at'])) {
            if (in_array($sortColumn, ['name', 'email', 'nik'])) {
                $dir = strtoupper($sortDirection);
                $col = $sortColumn;
                $query->orderByRaw("
                    CASE
                        WHEN {$col} IS NULL OR TRIM({$col}) = '' THEN 1
                        ELSE 0
                    END,
                    TRIM({$col}) {$dir}
                ");
            } else {
                $query->orderBy($sortColumn, $sortDirection);
            }
        } else {
            // fallback aman: sort by TRIM(name) ASC, NULL/empty di bawah
            $query->orderByRaw("
                CASE
                    WHEN name IS NULL OR TRIM(name) = '' THEN 1
                    ELSE 0
                END,
                TRIM(name) ASC
            ");
        }

        // Count total sebelum pagination
        $totalRecords = $query->count();

        // Pagination
        $perPage = (int) $request->get('per_page', 10);
        $page = (int) $request->get('page', 1);
        $perPage = $perPage > 0 ? $perPage : 10;
        $page = $page > 0 ? $page : 1;

        $users = $query->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        return response()->json([
            'data' => $users->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'nik' => $user->nik,
                    'roles' => method_exists($user, 'getRoleNames') ? ($user->getRoleNames()->join(', ') ?: '-') : '-',
                    'created_at' => optional($user->created_at)->format('d/m/Y H:i'),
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
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.dashboard.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $userType = $request->input('user_type', 'admin');
        
        // Validate based on user type
        if ($userType === 'admin') {
            $validated = $request->validate([
                'user_type' => 'required|in:admin,user',
                'name' => 'required|string|max:255',
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email')
                ],
                'password' => 'required|string|min:8',
            ], [
                'name.required' => 'Nama harus diisi.',
                'email.required' => 'Email harus diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah digunakan.',
                'password.required' => 'Kata sandi harus diisi.',
                'password.min' => 'Kata sandi minimal 8 karakter.',
            ]);
            
            // Create admin user
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);
            
            // Assign admin role
            $user->assignRole('admin');
            
            return redirect()->route('users.index')
                ->with('success', 'Admin berhasil ditambahkan!');
                
        } else { // user type
            $validated = $request->validate([
                'user_type' => 'required|in:admin,user',
                'nik' => [
                    'required',
                    'string',
                    'size:16',
                    'regex:/^[0-9]{16}$/',
                    Rule::unique('users', 'nik')
                ],
                'name' => 'required|string|max:255',
            ], [
                'nik.required' => 'NIK harus diisi.',
                'nik.size' => 'NIK harus 16 digit.',
                'nik.regex' => 'NIK harus berupa 16 digit angka.',
                'nik.unique' => 'NIK sudah terdaftar.',
                'name.required' => 'Nama harus diisi.',
            ]);
            
            // Create user
            $user = User::create([
                'name' => $validated['name'],
                'nik' => $validated['nik'],
            ]);
            
            // Assign user role
            $user->assignRole('user');
            
            return redirect()->route('users.index')
                ->with('success', 'User berhasil ditambahkan!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // Kunci tipe user berdasarkan role yang dimiliki
        $userType = $user->hasRole('admin') ? 'admin' : 'user';
        return view('pages.dashboard.users.edit', compact('user', 'userType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
       
        $userType = $user->hasRole('admin') ? 'admin' : 'user';
        $request->merge(['user_type' => $userType]);

        if ($userType === 'admin') {
            $validated = $request->validate([
                'user_type' => 'required|in:admin,user',
                'name' => 'required|string|max:255',
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email')->ignore($user->id),
                ],
                'password' => 'nullable|string|min:8',
            ], [
                'name.required' => 'Nama harus diisi.',
                'email.required' => 'Email harus diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah digunakan.',
                'password.min' => 'Kata sandi minimal 8 karakter.',
            ]);
            // Simpan perubahan
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            if (!empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }
            // dd($user, $validated); // dihapus
            $user->save();

            // Pastikan role admin tetap ada
            if (!$user->hasRole('admin')) {
                $user->assignRole('admin');
            }

            return redirect()->route('users.index')->with('success', 'Admin berhasil diperbarui!');
        }

        // userType === 'user'
        $validated = $request->validate([
            'user_type' => 'required|in:admin,user',
            'nik' => [
                'required',
                'string',
                'size:16',
                'regex:/^[0-9]{16}$/',
                Rule::unique('users', 'nik')->ignore($user->id),
            ],
            'name' => 'required|string|max:255',
        ], [
            'nik.required' => 'NIK harus diisi.',
            'nik.size' => 'NIK harus 16 digit.',
            'nik.regex' => 'NIK harus berupa 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'name.required' => 'Nama harus diisi.',
        ]);

        $user->name = $validated['name'];
        $user->nik = $validated['nik'];
        $user->save();

        // Pastikan role user tetap ada
        if (!$user->hasRole('user')) {
            $user->assignRole('user');
        }

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui!');
    }
 
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')
            ->with('success', 'User berhasil dihapus!');
    }
}
