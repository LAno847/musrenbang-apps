<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelurahan extends Model
{
    /** @use HasFactory<\Database\Factories\KelurahanFactory> */
    use HasFactory;

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class);
    }
}
