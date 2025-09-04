<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JumlahPertemuan extends Model
{
    protected $table = 'jumlah_pertemuan';

    protected $fillable = [
        'kelas_id',
        'guru_id',
        'jml_minggu',
        'jml_pertemuan_per_minggu',
    ];

    public function absensis()
{
    return $this->hasMany(Absensi::class, 'jumlah_pertemuan_id');
}


    // Tambahkan relasi ke model Kelas
    public function kelas()
    {
        return $this->belongsTo(User::class, 'kelas_id');
    }

    // Tambahkan relasi ke model Guru
    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

}
