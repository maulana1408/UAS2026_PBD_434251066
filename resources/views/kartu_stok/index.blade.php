@extends('layouts.app')
@section('content')
@php
 $fmtStok = [
    'idbarang' => fn ($v) => '<a class="btn gray sm" href="' . e(route('kartu_stok.index', ['barang' => $v])) . '#log">#' . e($v) . '</a>',
 ];
 $fmtLog = [
    'transaksi' => fn ($v) => $v === 'P' ? '<span class="badge p">P · Penerimaan</span>'
                           : ($v === 'J' ? '<span class="badge j">J · Penjualan</span>' : e($v)),
 ];
@endphp

<div class="card glass">
 <h3 class="sec">Stok terkini</h3>
 @include('partials.tabel', ['rows' => $barang, 'fmt' => $fmtStok])
</div>

<div class="card glass" id="log">
 <div class="view-head"><h3 class="sec" style="margin:0">Riwayat kartu stok{{ $f ? ' (barang #' . $f . ')' : '' }}</h3>
  @if ($f)<a class="btn gray sm" href="{{ route('kartu_stok.index') }}">Tampilkan semua</a>@endif</div>
 @include('partials.tabel', ['rows' => $log, 'fmt' => $fmtLog])
</div>
@endsection
