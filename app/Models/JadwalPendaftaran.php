<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPendaftaran extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pendaftaran';

    protected $fillable = [
        'gelombang',
        'tanggal_mulai',
        'tanggal_selesai',
        'mode',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    /**
     * Scope untuk filter status aktif
     */
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    /**
     * Scope untuk filter status selesai
     */
    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }

    /**
     * Scope untuk filter status belum dibuka
     */
    public function scopeBelumDibuka($query)
    {
        return $query->where('status', 'belum_dibuka');
    }

    /**
     * Cek apakah jadwal sedang berlangsung
     */
    public function getSedangBerlangsungAttribute(): bool
    {
        $today = now()->toDateString();
        return $this->tanggal_mulai->toDateString() <= $today &&
               $this->tanggal_selesai->toDateString() >= $today;
    }
}