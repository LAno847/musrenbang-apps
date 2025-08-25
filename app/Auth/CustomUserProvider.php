<?php

namespace App\Auth;

use App\Models\User;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Hash;

class CustomUserProvider extends EloquentUserProvider
{
    public function validateCredentials(Authenticatable $user, array $credentials)
    {
        // Jika login menggunakan NIK (tanpa password)
        if (isset($credentials['nik']) && !isset($credentials['password'])) {
            return $user->nik === $credentials['nik'];
        }
        
        // Jika login menggunakan email dan password (untuk admin)
        if (isset($credentials['email']) && isset($credentials['password'])) {
            // Pastikan user memiliki role admin
            if (!$user->hasRole('admin')) {
                return false;
            }
            
            return Hash::check($credentials['password'], $user->password);
        }
        
        return false;
    }
    
    public function retrieveByCredentials(array $credentials)
    {
        // Jika login menggunakan NIK
        if (isset($credentials['nik']) && !isset($credentials['password'])) {
            return $this->createModel()->newQuery()
                ->where('nik', $credentials['nik'])
                ->first();
        }
        
        // Jika login menggunakan email dan password
        if (isset($credentials['email']) && isset($credentials['password'])) {
            return $this->createModel()->newQuery()
                ->where('email', $credentials['email'])
                ->whereHas('roles', function($query) {
                    $query->where('name', 'admin');
                })
                ->first();
        }
        
        return null;
    }
}