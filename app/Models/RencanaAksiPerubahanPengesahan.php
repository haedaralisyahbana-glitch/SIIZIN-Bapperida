<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RencanaAksiPerubahanPengesahan extends Model
{
    use HasFactory;

    protected $table = 'rencana_aksi_perubahan_pengesahan';

    protected $fillable = [
        'tahun',
        'judul_dokumen',
        'instansi',
        'tempat',
        'tanggal',
        'jabatan',
        'nama',
        'nip',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'tanggal' => 'date',
    ];
}
