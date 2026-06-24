<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hasil extends Model
{
    protected $table = 'hasil';

    protected $fillable = [
        'warga_id',
        'nilai_preferensi',
        'ranking',
        'status',
        'status_persetujuan',
        'disetujui_oleh',
        'tanggal_acc'
    ];

    public function warga()
    {
        return $this->belongsTo(Warga::class);
    }
}