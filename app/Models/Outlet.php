<?php

namespace App\Models;

use App\LogActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Outlet extends Model
{
    use HasFactory, LogActivity;

    // Menentukan nama tabel secara eksplisit
    protected $table = 'tb_outlet';

    // Mendefinisikan kolom yang boleh diisi secara massal (mass assignment)
    protected $fillable = [
        'nama',
        'alamat',
        'tlp',
    ];

    // --- DEFINISI RELASI ---

    // Relasi one-to-many ke tabel User
    // Satu Outlet bisa memiliki banyak User
    public function users()
    {
        return $this->hasMany(User::class, 'id_outlet');
    }

    // Relasi one-to-many ke tabel Paket
    // Satu Outlet bisa memiliki banyak Paket
    public function pakets()
    {
        return $this->hasMany(Paket::class, 'id_outlet');
    }

    // Relasi one-to-many ke tabel Transaksi
    // Satu Outlet bisa memiliki banyak Transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_outlet');
    }
}