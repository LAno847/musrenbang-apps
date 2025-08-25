<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usulan extends Model
{
    /** @use HasFactory<\Database\Factories\UsulanFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kecamatan_id',
        'kelurahan_id',
        'judul',
        'fullname',
        'phone',
        'rt',
        'rw',
        'description',
        'status',
        'type',
        'file',
    ];

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class);
    }

    public function kelurahan()
    {
        return $this->belongsTo(Kelurahan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function usulanSupports()
    {
        return $this->hasMany(UsulanSupport::class);
    }
}
