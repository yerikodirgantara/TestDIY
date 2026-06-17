<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $primaryKey = 'id_pegawai';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'gelar',
        'id_jabatan'
    ];

    public function jabatan()
    {
        return $this->belongsTo(
            Jabatan::class,
            'id_jabatan',
            'id_jabatan'
        );
    }

    public function presensi()
    {
        return $this->hasMany(
            Presensi::class,
            'id_pegawai',
            'id_pegawai'
        );
    }
}