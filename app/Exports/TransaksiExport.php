<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize; // <-- [BARU] Untuk lebar kolom otomatis
use Maatwebsite\Excel\Concerns\WithStyles;     // <-- [BARU] Untuk styling (bold, warna, dll)
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransaksiExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $tanggal_awal;
    protected $tanggal_akhir;

    public function __construct($tanggal_awal, $tanggal_akhir)
    {
        $this->tanggal_awal = $tanggal_awal;
        $this->tanggal_akhir = $tanggal_akhir;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Transaksi::whereBetween('tgl', [$this->tanggal_awal, $this->tanggal_akhir])
                        ->with('member')
                        ->orderBy('tgl', 'asc')
                        ->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        // Mendefinisikan judul kolom (tidak berubah)
        return [
            'Kode Invoice',
            'Nama Pelanggan',
            'Tanggal Transaksi',
            'Status Cucian',
            'Status Pembayaran',
        ];
    }

    /**
     * @var Transaksi $transaksi
     * @return array
     */
    public function map($transaksi): array
    {
        // Memetakan data yang akan ditampilkan di setiap baris (tidak berubah)
        return [
            $transaksi->kode_invoice,
            $transaksi->member->nama,
            \Carbon\Carbon::parse($transaksi->tgl)->format('d-m-Y H:i'),
            strtoupper($transaksi->status),
            strtoupper($transaksi->dibayar),
        ];
    }

    /**
     * [BARU] Menambahkan styling ke worksheet.
     *
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Menerapkan style pada baris pertama (header)
            1    => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType'   => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFEAE3D2'], // Warna brand-cream-dark
                ],
            ],
        ];
    }
}