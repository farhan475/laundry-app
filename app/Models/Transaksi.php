<?php

namespace App\Models;

use App\LogActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory, LogActivity;

    protected $table = 'tb_transaksi';

public function getRouteKeyName(): string
    {
        return 'kode_invoice';
    }
    protected $fillable = [
        'id_outlet',
        'kode_invoice',
        'id_member',
        'tgl',
        'batas_waktu',
        'tgl_bayar',
        'biaya_tambahan',
        'diskon',
        'pajak',
        'status',
        'dibayar',
        'id_user',
    ];

    // Relasi many-to-one ke tabel Outlet
    public function outlet()
    {
        return $this->belongsTo(Outlet::class, 'id_outlet');
    }

    // Relasi many-to-one ke tabel Member
    public function member()
    {
        return $this->belongsTo(Member::class, 'id_member');
    }

    // Relasi many-to-one ke tabel User
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    // Relasi one-to-many ke tabel Detail Transaksi
    // Satu transaksi bisa memiliki banyak item/detail paket
    public function detailTransaksi ()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi',' id');
    }

    public string $logSubject = 'Transaksi';
    public array  $logFields  = ['status','total','metode_bayar'];
    public array  $logLabel   = ['metode_bayar'=>'Metode'];
    public function logTitle(): string
    {
        $nota = $this->no_nota ?? $this->kode ?? '#'.$this->getKey();
        $nama = optional($this->member)->nama;
        return $nama ? "{$nota} untuk {$nama}" : (string) $nota;
    }
}