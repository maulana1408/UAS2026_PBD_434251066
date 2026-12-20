@extends('layouts.app')
@section('content')
@php
 $fmtMenunggu = [
    'idpengadaan' => fn ($v) => '<a class="btn sm" href="' . e(route('penerimaan.index', ['idpengadaan' => $v])) . '#form">Terima #' . e($v) . '</a>',
    'total_nilai' => fn ($v) => \App\Support\Fmt::rupiah($v),
 ];
@endphp

<div class="card glass">
 <h3 class="sec">Pengadaan yang menunggu penerimaan</h3>
 @include('partials.tabel', ['rows' => $menunggu, 'fmt' => $fmtMenunggu])
</div>

@if ($idp && count($item))
<div class="card glass" id="form">
 <h3 class="sec">Terima barang dari pengadaan #{{ $idp }}</h3>
 <form method="post" action="{{ route('penerimaan.store') }}">
  @csrf
  <input type="hidden" name="idpengadaan" value="{{ $idp }}">
  <table><tr><th>Barang</th><th>Dipesan</th><th>Harga satuan</th><th>Stok sekarang</th><th style="width:140px">Jumlah diterima</th></tr>
  @foreach ($item as $d)
   <tr><td>{{ $d['nama'] }}</td><td>{{ $d['jumlah'] }}</td><td>{{ \App\Support\Fmt::rupiah($d['harga_satuan']) }}</td><td>{{ $d['stok_sekarang'] }}</td>
   <td><input type="number" name="terima[{{ $d['iddetail_pengadaan'] }}]" min="0" max="{{ $d['jumlah'] }}" value="{{ $d['jumlah'] }}"></td></tr>
  @endforeach
  </table>
  <label>Diterima oleh</label>
  <select name="iduser">
   @foreach ($users as $u)<option value="{{ $u['iduser'] }}">{{ $u['username'] }}</option>@endforeach
  </select>
  <p class="actions"><button class="btn">Simpan penerimaan</button></p>
 </form>
</div>
@elseif ($idp)
 <div class="err">Pengadaan #{{ $idp }} tidak punya detail barang.</div>
@endif

<div class="card glass">
 <h3 class="sec">Riwayat penerimaan</h3>
 @include('partials.tabel', ['rows' => $riwayat, 'fmt' => ['nilai' => fn ($v) => \App\Support\Fmt::rupiah($v)]])
</div>
@endsection
