<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jurusan extends Model
{
    use HasFactory;

    protected $fillable = ['nama']; // tambahkan nama jurusan agar bisa diisi via create/update

    /**
     * Relasi ke model Guru
     * Satu jurusan bisa punya banyak guru
     */
    public function gurus()
    {
        return $this->hasMany(Guru::class);
    }

public function users()
{
    return $this->hasMany(User::class);
}

}
