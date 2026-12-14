<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuktiPrestasi extends Model
{
    protected $table = 'bukti_prestasi';
    protected $guarded = ['id'];

    public function prestasi() { return $this->belongsTo(Prestasi::class); }
}