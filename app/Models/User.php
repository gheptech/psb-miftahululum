<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'type',
        'instansi_id',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function scopeSearch($query, $value)
    {
        $query->where('name','like',"%{$value}%")->orWhere('email','like',"%{$value}%");
    }

    public function biodata() 
    { 
        return $this->hasOne(Biodata::class); 
    } 

    public function instansi() 
    { 
        return $this->belongsTo(Instansi::class); 
    }

    public function pendaftaran() 
    { 
        return $this->hasMany(Pendaftaran::class); 
    }

    public function province() 
    { 
        return $this->hasOneThrough(Province::class, Biodata::class, 'user_id', 'id', 'id', 'province_id'); 
    } 
    
    public function regency() 
    { 
        return $this->hasOneThrough(Regency::class, Biodata::class, 'user_id', 'id', 'id', 'regency_id'); 
    } 
    
    public function district() 
    { 
        return $this->hasOneThrough(District::class, Biodata::class, 'user_id', 'id', 'id', 'district_id'); 
    } 
    
    public function village() 
    { 
        return $this->hasOneThrough(Village::class, Biodata::class, 'user_id', 'id', 'id', 'village_id'); 
    }

    public function orangTua()
    {
        return $this->hasOne(OrangTua::class, 'user_id', 'id');
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new \App\Notifications\ResetPasswordNotification($token));
    }

}
