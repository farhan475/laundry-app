<?php

namespace App\Models;

use App\LogActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory, LogActivity;

    protected $table = 'tb_member';

    protected $fillable = [
        'nama',
        'alamat',
        'jenis_kelamin',
        'tlp',
    ];
    protected $appends = ['telepon'];
    public function getTeleponAttribute()
    {
        return $this->attributes['tlp'] ?? null;
    }

    // Relasi one-to-many ke tabel Transaksi
    // Satu Member bisa memiliki banyak Transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_member');
    }
    public string $logSubject = 'member';
    public array  $logFields  = ['nama', 'tlp', 'alamat'];
    public array  $logLabel   = ['tlp' => 'Telp'];

    public function logTitle(): string
    {
        return $this->nama ?? $this->name ?? '(tanpa nama)';
    }
}
