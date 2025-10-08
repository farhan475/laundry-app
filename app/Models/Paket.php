<?php

namespace App\Models;

use App\LogActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    use HasFactory, LogActivity;

    protected $table = 'tb_paket';

    // PENTING: PASTIKAN BAGIAN INI ADA DAN LENGKAP!
    protected $fillable = [
        'id_outlet',
        'jenis',
        'nama_paket',
        'harga',
    ];

    // Relasi ke tabel Outlet
    public function outlet()
    {
        return $this->belongsTo(Outlet::class, 'id_outlet');
    }

    public string $logSubject = 'Paket';
    public array  $logFields  = ['nama_paket','harga','jenis'];
    public array  $logLabel   = ['nama_paket'=>'Nama','jenis'=>'Jenis'];

    public function logTitle(): string
    {
        return $this->nama_paket ?? '(tanpa nama)';
    }
}