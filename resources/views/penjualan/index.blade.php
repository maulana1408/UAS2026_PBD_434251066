@extends('layouts.app')
@section('content')
<div class="modal" id="modal" data-edit="0"><div class="modal-box">
 <h3>Penjualan Baru</h3>
 <form method="post" action="{{ route('penjualan.store') }}">
  @csrf
  <label>Kasir</label>
  <input value="{{ session('username') }}" disabled>
  <p class="actions"><button class="btn">Buat</button> <a class="btn gray" href="{{ route('penjualan.index') }}" data-close>Batal</a></p>
 </form>
</div></div>

@php
 $fmtDaftar = [
    'idpenjualan'    => fn ($v) => '<a class="btn gray sm" href="' . e(route('penjualan.index', ['id' => $v])) . '#detail">#' . e($v) . '</a>',
    'margin_persen'  => fn ($v) => e($v) . '%',
    'subtotal_nilai' => fn ($v) => \App\Support\Fmt::rupiah($v),
    'ppn'            => fn ($v) => \App\Support\Fmt::rupiah($v),
    'total_nilai'    => fn ($v) => \App\Support\Fmt::rupiah($v),
 ];
 $fmtDetail = [
    'harga_satuan' => fn ($v) => \App\Support\Fmt::rupiah($v),
    'subtotal'     => fn ($v) => \App\Support\Fmt::rupiah($v),
 ];
@endphp

<div class="card glass">
 <h3 class="sec">Daftar penjualan</h3>
 @include('partials.tabel', ['rows' => $rows, 'fmt' => $fmtDaftar])
</div>

@if ($sel)
<div class="card glass" id="detail">
 <h3 class="sec">Detail penjualan #{{ $sel }}</h3>
 @include('partials.tabel', ['rows' => $detail, 'fmt' => $fmtDetail])
 <h3 class="sec" style="margin-top:18px">Tambah item</h3>
 <form method="post" action="{{ route('penjualan.item') }}">
  @csrf
  <input type="hidden" name="idpenjualan" value="{{ $sel }}">
  <div class="row2">
   <div><label>Barang (stok, harga jual)</label>
    <select name="idbarang" required>
     @foreach ($barang as $b)
      <option value="{{ $b['idbarang'] }}">{{ $b['nama'] }} | stok {{ $b['stok'] }} | {{ \App\Support\Fmt::rupiah($b['harga_jual']) }}</option>
     @endforeach
    </select></div>
   <div><label>Jumlah</label><input type="number" name="jumlah" min="1" value="1" required></div>
   <div style="align-self:end"><button class="btn">Tambah item</button></div>
  </div>
 </form>
</div>
@endif
@endsection
