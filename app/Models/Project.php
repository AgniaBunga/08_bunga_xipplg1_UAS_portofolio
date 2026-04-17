<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'user_id',
        'project_title',
        'project_type',
        'Tanggal_mulai',
        'Tanggal_akhir',
        'deskripsi',
        
    ];

    public function skill()
    {
        return $this->belongsTo(Skill::class);
    }
    
}