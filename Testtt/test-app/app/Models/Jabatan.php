<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = 'jabatan';

    protected $primaryKey = 'id_jabatan';

    public $timestamps = false;

    protected $fillable = [
        'nama_jabatan',
        'gaji_pokok'
    ];

    public function pegawai()
    {
        return $this->hasMany(
            Pegawai::class,
            'id_jabatan',
            'id_jabatan'
        );
    }
}