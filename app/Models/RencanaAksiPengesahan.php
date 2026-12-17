<?php

namespace App\Models;

use Database\Factories\RencanaAksiPengesahanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RencanaAksiPengesahan extends Model
{
    /** @use HasFactory<RencanaAksiPengesahanFactory> */
    use HasFactory;

    protected $table = 'rencana_aksi_pengesahan';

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
