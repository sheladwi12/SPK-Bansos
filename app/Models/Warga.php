<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warga extends Model
{
    protected $table = 'warga';

    protected $fillable = [
        'nik',
        'nama',
        'alamat',
        'pekerjaan',
        'penghasilan',
        'tanggungan'
    ];

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }
}