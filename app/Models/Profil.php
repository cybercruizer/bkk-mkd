<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Profil extends Model
{
    use HasFactory;

    protected $table = 'profil_industri';

    protected $fillable = [
        'user_id',
        'nama_perusahaan',
        'alamat',
        'no_telp',
        'website',
        'logo',
        'deskripsi',
        'is_active'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
