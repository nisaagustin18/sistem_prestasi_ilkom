<?php

namespace App\Http\Controllers;

use App\Models\Tingkat;

class TingkatController extends KategoriController
{
    protected string $model = Tingkat::class;
    protected string $nama = 'Tingkat';
    protected string $rute = 'admin.tingkat';
}