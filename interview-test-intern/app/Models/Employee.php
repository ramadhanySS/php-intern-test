<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'nomor',
        'nama', 
        'jabatan',
        'tgl_lahir',
        'photo_upload_path',
        'created_by',
        'updated_by'
    ];
    public $timestamps = true;
}
