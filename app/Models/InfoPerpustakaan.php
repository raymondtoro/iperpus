<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InfoPerpustakaan extends Model
{
    protected $table = 'info_perpustakaan';

    protected $fillable = [
        'lokasi',
        'jam_operasional',
    ];
}
