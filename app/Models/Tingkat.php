<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tingkat extends Model
{
    protected $table = 'tingkat';
    protected $guarded = ['id'];

    public function prestasi() { return $this->hasMany(Prestasi::class); }
}