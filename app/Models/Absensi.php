<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kelas_id',
        'guru_id',
        'tanggal',
        'keterangan',
        'alasan',

    ];


    /**
     * Relasi ke guru
     */
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    /**
     * Relasi ke kelas (User)
     */
    public function kelas()
    {
        return $this->belongsTo(User::class, 'kelas_id');
    }

    public function jumlahPertemuan()
{
    return $this->belongsTo(JumlahPertemuan::class, 'jumlah_pertemuan_id');
}

public function jurusan()
{
    return $this->belongsTo(Jurusan::class, 'jurusan_id');
}
}

