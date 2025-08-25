<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsulanSupport extends Model
{
    /** @use HasFactory<\Database\Factories\UsulanSupportFactory> */
    use HasFactory;

    public function usulan()
    {
        return $this->belongsTo(Usulan::class);
    }
}
