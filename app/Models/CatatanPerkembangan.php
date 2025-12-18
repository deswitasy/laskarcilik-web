<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatatanPerkembangan extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'catatan_perkembangan';
    
    // Primary key
    protected $primaryKey = 'id_catatan';
    
    // Kolom yang boleh diisi (mass assignment)
    protected $fillable = [
        'id_user',
        'id_siswa',
        'tanggal_catat',
        'semester',
        'tahun_ajaran'
    ];

    // Casting tipe data
    protected $casts = [
        'tanggal_catat' => 'date',
        'semester' => 'integer',
    ];

    // Relationship: CatatanPerkembangan belongsTo User (1 catatan dibuat oleh 1 guru)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
    
    // Relationship: CatatanPerkembangan belongsTo Siswa (1 catatan untuk 1 siswa)
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }
    
    // Relationship: CatatanPerkembangan hasMany DetailCatatan (1 catatan punya banyak detail nilai)
    public function detailCatatan()
    {
        return $this->hasMany(DetailCatatan::class, 'id_catatan', 'id_catatan');
    }
    
    // Relationship: CatatanPerkembangan hasMany Folio (1 catatan bisa punya banyak file/foto)
    public function folio()
    {
        return $this->hasMany(Foto::class, 'id_catatan', 'id_catatan');
    }
}