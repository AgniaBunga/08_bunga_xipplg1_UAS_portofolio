<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
     protected $fillable = [
        'user_id',
        'posisi',
        'nama_organisasi',
        'Tanggal_mulai',
        'Tanggal_akhir',
        'status',
        'deskripsi',
        
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}