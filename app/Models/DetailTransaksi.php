<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    use HasFactory;

    protected $table = 'tb_detail_transaksi';

    protected $fillable = [
        'id_transaksi',
        'id_paket',
        'qty',
        'keterangan',
    ];

    // Relasi many-to-one ke tabel Transaksi

    public function member() {
        return $this->belongsTo(Member::class);
    }
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id');
    }

    // Relasi many-to-one ke tabel Paket
    public function paket()
    {
        return $this->belongsTo(Paket:: class, 'id_paket');
    }

    public string $logSubject = 'Detail Transaksi';
    public array  $logFields  = ['qty', 'harga', 'subtotal'];
    public array  $logLabel   = ['qty' => 'Qty'];



    public function logTitle(): string
    {
        $nama = optional($this->paket)->nama_paket ?? '(paket)';
        $qty  = $this->qty ?? 1;
        return "{$nama} x{$qty}";
    }

    // kalau ingin detail yang lebih spesifik, override di sini
    public function logPairs(string $action): array
    {
        $fmt = fn($n) => 'Rp' . number_format((float)$n, 0, ',', '.');

        if ($action === 'create') {
            return [
                'Harga'    => $fmt($this->harga ?? 0),
                'Subtotal' => $fmt($this->subtotal ?? 0),
            ];
        }

        if ($action === 'update') {
            $out = [];
            if ($this->isDirty('qty')) {
                $out['Qty'] = ($this->getOriginal('qty') ?? '-') . ' → ' . ($this->qty ?? '-');
            }
            if ($this->isDirty('harga')) {
                $out['Harga'] = $fmt($this->getOriginal('harga')) . ' → ' . $fmt($this->harga);
            }
            if ($this->isDirty('subtotal')) {
                $out['Subtotal'] = $fmt($this->getOriginal('subtotal')) . ' → ' . $fmt($this->subtotal);
            }
            return $out;
        }

        return [];
    }
}
