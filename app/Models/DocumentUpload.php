<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DocumentUpload extends Model
{
    protected $fillable = [ 
        'document_id', 
        'user_id', 
        'instansi_id',
        'file_path', 
        'tahun_ajaran_id',
    ];

    public function document() 
    { 
        return $this->belongsTo(Document::class); 
    }

    public function user() 
    { 
        return $this->belongsTo(User::class); 
    }
}
