<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Verifikasi extends Model
{
    protected $table = 'verifikasi';
    protected $guarded = ['id'];

    public function prestasi() { return $this->belongsTo(Prestasi::class); }
    public function dosen() { return $this->belongsTo(Dosen::class); }
}