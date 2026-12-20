@extends('layouts.app')
@section('content')
@php
  $statusLabel = ['1' => 'Aktif', 'A' => 'Aktif', '0' => 'Nonaktif', 'N' => 'Nonaktif'];
  $rp = fn($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
  $role = session('role');
  $lihatJual = in_array($role, ['admin', 'kasir']);
  $lihatGudang = in_array($role, ['admin', 'gudang']);
@endphp

<div class="stat-grid">
 <div class="card glass stat"><span>Total Stok</span><strong>{{ number_format($stat['total_stok'], 0, ',', '.') }}</strong></div>
 <div class="card glass stat"><span>Jenis Barang Aktif</span><strong>{{ $stat['jenis_barang'] }}</strong></div>
 @if ($lihatJual)
  <div class="card glass stat"><span>Transaksi Penjualan</span><strong>{{ $stat['trx_penjualan'] }}</strong></div>
  <div class="card glass stat"><span>Total Pendapatan</span><strong>{{ $rp($stat['pendapatan']) }}</strong></div>
  <div class="card glass stat"><span>Pendapatan Hari Ini</span><strong>{{ $rp($stat['pendapatan_hari']) }}</strong></div>
 @endif
 @if ($lihatGudang)
  <div class="card glass stat"><span>Vendor Aktif</span><strong>{{ $stat['vendor'] }}</strong></div>
  <div class="card glass stat"><span>Pengadaan</span><strong>{{ $stat['pengadaan'] }}</strong></div>
  <div class="card glass stat"><span>Penerimaan</span><strong>{{ $stat['penerimaan'] }}</strong></div>
 @endif
</div>

<div class="dash-cols">
 <div class="card glass">
  <div class="view-head"><h3>Stok Menipis</h3></div>
  <table>
   <tr><th>Barang</th><th>Stok</th></tr>
   @forelse ($stokMenipis as $r)
    <tr><td>{{ $r['nama'] }}</td><td>{{ $r['stock'] }}</td></tr>
   @empty
    <tr><td colspan="2">Aman, tidak ada stok menipis.</td></tr>
   @endforelse
  </table>
 </div>

 @if ($lihatJual)
 <div class="card glass">
  <div class="view-head"><h3>Barang Terlaris</h3></div>
  <table>
   <tr><th>Barang</th><th>Terjual</th><th>Omzet</th></tr>
   @forelse ($terlaris as $r)
    <tr><td>{{ $r['nama'] }}</td><td>{{ $r['terjual'] }}</td><td>{{ $rp($r['omzet']) }}</td></tr>
   @empty
    <tr><td colspan="3">Belum ada penjualan.</td></tr>
   @endforelse
  </table>
 </div>
 @endif
</div>

@if ($lihatJual)
<div class="card glass">
 <div class="view-head"><h3>Penjualan Terakhir</h3></div>
 <table>
  <tr><th>ID</th><th>Waktu</th><th>Kasir</th><th>Total</th></tr>
  @forelse ($penjualanTerakhir as $r)
   <tr><td>{{ $r['idpenjualan'] }}</td><td>{{ $r['created_at'] }}</td><td>{{ $r['username'] ?? '-' }}</td><td>{{ $rp($r['total_nilai']) }}</td></tr>
  @empty
   <tr><td colspan="4">Belum ada transaksi.</td></tr>
  @endforelse
 </table>
</div>
@endif

@if ($isAdmin)
 @if (!count($views))
  <div class="card glass"><p class="note" style="margin:0">Belum ada view di database ini. Jalankan <code>sql/views.sql</code> di MySQL Workbench, lalu refresh halaman.</p></div>
 @endif

 @foreach ($views as $v)
 <div class="card glass">
  <div class="view-head">
   <h3>{{ $v['nama'] }}</h3>
   <span class="badge {{ $v['updatable'] === 'YES' ? 'yes' : 'no' }}">{{ $v['updatable'] === 'YES' ? 'Updatable (DML)' : 'Read-only' }}</span>
  </div>
  @if (count($v['data']))
  <table>
   <tr>@foreach (array_keys($v['data'][0]) as $col)<th>{{ $col }}</th>@endforeach</tr>
   @foreach ($v['data'] as $row)
    <tr>@foreach ($row as $col => $val)<td>@if ($val === null)-@elseif ($col === 'status'){{ $statusLabel[(string) $val] ?? $val }}@else{{ $val }}@endif</td>@endforeach</tr>
   @endforeach
  </table>
  @else
   <p class="note" style="margin:0">View ini belum menghasilkan baris.</p>
  @endif
 </div>
 @endforeach
@endif
@endsection
