<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $fillable = [ 
        'gelombang',
        'no_daftar',
        'user_id', 
        'instansi_id', 
        'jurusan_id', 
        'tahun_ajaran_id',
        'daftar_ulang',
        'status', 
        'catatan',
    ];

    public function instansi() 
    { 
        return $this->belongsTo(Instansi::class); 
    }

    public function jurusan() 
    { 
        return $this->belongsTo(Jurusan::class); 
    }

    public function user() 
    { 
        return $this->belongsTo(User::class); 
    }

    public function scopeSearch($query, $value)
    {
        $query->where(function ($query) use ($value) {
            $query->where('gelombang', 'like', "%{$value}%")
                    ->orWhere('no_daftar', 'like', "%{$value}%")
                    ->orWhere('catatan', 'like', "%{$value}%")
                    ->orWhereHas('biodata', function ($q) use ($value) {
                        $q->where('biodatas.name', 'like', "%{$value}%"); // Perjelas tabel biodatas
                    });
        });
    }

    public function biodata() 
    { 
        return $this->hasOneThrough(Biodata::class, User::class, 'id', 'user_id', 'user_id', 'id'); 
    }

    public function akademik() 
    { 
        return $this->hasOneThrough(Akademik::class, User::class, 'id', 'user_id', 'user_id', 'id'); 
    }

    public function orangtua() 
    { 
        return $this->hasOneThrough(OrangTua::class, User::class, 'id', 'user_id', 'user_id', 'id'); 
    }
}
