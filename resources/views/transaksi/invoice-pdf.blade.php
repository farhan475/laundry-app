@php
  $fmt = fn($n) => 'Rp'.number_format((float)$n, 0, ',', '.');
  $inv = $trx->kode_invoice ?? ("INV-".$trx->id);
@endphp
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>{{ $inv }}</title>
<style>
  *{font-family: DejaVu Sans, Arial, sans-serif; font-size:12px;}
  .row{display:flex;justify-content:space-between;align-items:flex-start}
  .brand{font-weight:700;font-size:16px}
  .muted{color:#555}
  .mt8{margin-top:8px}.mb8{margin-bottom:8px}.mb4{margin-bottom:4px}
  .table{width:100%;border-collapse:collapse;margin-top:8px}
  .table th,.table td{border:1px solid #ddd;padding:6px}
  .table th{background:#f5f5f5;text-align:left}
  .right{text-align:right}
  .total-row td{font-weight:bold;background:#fafafa}
</style>
</head>
<body>
  <div class="row mb8">
    <div>
      <div class="brand">{{ config('app.name','Laundry') }}</div>
      <div class="muted" style="font-size:11px">{{ config('app.url') }}</div>
    </div>
    <div class="right">
      <div class="mb4"><strong>Invoice:</strong> {{ $inv }}</div>
      <div class="muted" style="font-size:11px">Tanggal: {{ $trx->created_at?->format('d-m-Y H:i') }}</div>
      <div class="muted" style="font-size:11px">Status: {{ strtoupper($trx->status ?? '-') }}</div>
      <div class="muted" style="font-size:11px">Pembayaran: {{ strtoupper($trx->dibayar ?? '-') }}</div>
    </div>
  </div>

  <div class="mb8">
  <strong>Pelanggan</strong><br>
  {{ $trx->member?->nama ?? '-' }}<br>
  Telp: {{ $trx->member?->telepon ?? $trx->member?->tlp ?? '-' }}<br>
  {{ $trx->member?->alamat ?? '' }}
</div>


  <table class="table">
    <thead>
      <tr>
        <th>Paket</th>
        <th class="right">Qty</th>
        <th class="right">Harga</th>
        <th class="right">Subtotal</th>
      </tr>
    </thead>
    <tbody>
  @foreach($trx->detailTransaksi as $d)
  @php
    // Ambil harga dari paket, jika tidak ada paket atau harga, anggap 0
    $harga = $d->paket?->harga ?? 0;
    // Hitung subtotal di sini
    $subtotal = $d->qty * $harga;
  @endphp
    <tr>
      <td>{{ $d->paket?->nama_paket ?? '-' }}{{ $d->paket?->satuan ? ' / '.$d->paket->satuan : '' }}</td>
      <td class="right">{{ $d->qty }}</td>
      <td class="right">{{ $fmt($harga) }}</td>
      <td class="right">{{ $fmt($subtotal) }}</td>
    </tr>
  @endforeach
  <tr class="total-row">
    <td colspan="3" class="right">Total</td>
    <td class="right">{{ $fmt($trx->total ?? $trx->detailTransaksi->sum(fn($item) => $item->qty * ($item->paket?->harga ?? 0))) }}</td> 
  </tr>
</tbody>
  </table>

  <p class="muted mt8" style="font-size:11px">Terima kasih.</p>
</body>
</html>
