<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'nip',
        'jurusan_id',
        'kelas_id',
        'user_id',
        'no_hp',  // <== tambah ini supaya bisa diisi massal
    ];


    /**
     * Relasi ke absensi
     */
    public function absensis()
    {
        return $this->hasMany(Absensi::class, 'guru_id');
    }

    /**
     * Relasi ke kelas (user)
     */
    public function kelas()
    {
        return $this->belongsTo(User::class, 'kelas_id');
    }

    /**
     * Relasi ke user login
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function jumlahPertemuan()
    {
        return $this->hasMany(JumlahPertemuan::class, 'guru_id', 'id');
    }


    public function jurusan()
{
    return $this->belongsTo(Jurusan::class);
}



}
