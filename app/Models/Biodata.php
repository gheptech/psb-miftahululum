<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Biodata extends Model
{
    use HasFactory;

    protected $fillable = [ 
        'user_id',
        'name',
        'email',
        'phone',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'nik',
        'alamat',
        'kode_pos',
        'province_id',
        'regency_id',
        'district_id',
        'village_id',
        'rt',
        'rw',
        'keadaan_calonsantri',
        'anak_ke',
        'kandung',
        'tiri',
    ];

    public function user() 
    { 
        return $this->belongsTo(User::class); 
    }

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
