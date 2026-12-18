<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Akademik extends Model
{
    use HasFactory;

    protected $fillable = [ 
        'nisn',
        'user_id',
        'sekolah_asal',
        'nama_sekolah_asal',
        'alamat_sekolah_asal',
        'skhun',
        'tahun_lulus',
        'cabang_lomba',
        'peringkat_lomba',
        'tahun_lomba',
    ];

    public function user() 
    { 
        return $this->belongsTo(User::class); 
    }
}
