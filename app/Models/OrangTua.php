<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrangTua extends Model
{
    use HasFactory;

    protected $fillable = [ 
        'user_id', 
        'nomor_kk', 
        'nama_ayah', 
        'nik_ayah',
        'nama_ibu', 
        'nik_ibu', 
        'pendidikan_ayah',
        'pendidikan_ibu',
        'pekerjaan_ayah',
        'pekerjaan_ibu',
        'phone_ayah',
        'phone_ibu',
        'alamat',
        'kode_pos',
        'province_id',
        'regency_id',
        'district_id',
        'village_id',
        'rt',
        'rw',
        'penghasilan',
        'kks',
        'pkh',
        'kip',
    ];

    public function province() 
    { 
        return $this->belongsTo(Province::class, 'province_id', 'id'); 
    }

    public function regency() 
    { 
        return $this->belongsTo(Regency::class, 'regency_id', 'id'); 
    } 
    
    public function district() 
    { 
        return $this->belongsTo(District::class, 'district_id', 'id'); 
    } 
    
    public function village() 
    { 
        return $this->belongsTo(Village::class, 'village_id', 'id');
    }
}
