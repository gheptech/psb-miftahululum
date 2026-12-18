<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PaymentUpload extends Model
{
    protected $fillable = [ 
        'payment_id', 
        'user_id', 
        'instansi_id',
        'file_path', 
        'tahun_ajaran_id',
    ];

    public function payment() 
    { 
        return $this->belongsTo(Payment::class); 
    }

    public function user() 
    { 
        return $this->belongsTo(User::class); 
    }
}
