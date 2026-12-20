@php
    $role = session('role');

    $pages = [
        'dashboard'        => ['Dashboard',        ['admin']],
        'role'             => ['Role',             ['admin']],
        'user'             => ['User',             ['admin']],
        'satuan'           => ['Satuan',           ['admin']],
        'vendor'           => ['Vendor',           ['admin']],
        'barang'           => ['Barang',           ['kasir', 'gudang']], // kasir & gudang hanya lihat
        'margin_penjualan' => ['Margin Penjualan', ['kasir', 'admin']],
        'penjualan'        => ['Penjualan',        ['kasir']],
        'penerimaan'       => ['Penerimaan',       ['gudang']],
        'kartu_stok'       => ['Kartu Stok',       ['gudang']],
        'pengadaan'        => ['Pengadaan',        ['gudang']],
    ];
    $current = request()->segment(1);

    $hideAdd = (in_array($current, ['barang', 'margin_penjualan']) && $role !== 'admin');
@endphp
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title ?? 'PBD' }}</title>
<link rel="stylesheet" href="{{ asset('css/pbd.css') }}">
</head><body>
<aside class="sidebar glass">
 <div class="brand">Toko Serba Ada<small>Sistem Pengelolaan Toko</small></div>

 @foreach ($pages as $f => [$n, $allowed])
  @if ($role === 'admin' || in_array($role, $allowed))
   <a href="{{ url($f) }}" class="{{ $current === $f ? 'on' : '' }}">{{ $n }}</a>
  @endif
 @endforeach

 <div style="margin-top:auto;padding:12px 10px 0;border-top:1px solid rgba(255,255,255,.09)">
  <div style="font-size:.85rem">{{ session('username') }}</div>
  <div style="font-size:.75rem;opacity:.6;margin-bottom:10px">{{ session('role_name') }}</div>
  <form method="POST" action="{{ route('logout') }}">
   @csrf
   <button type="submit" class="btn gray sm" style="width:100%">Keluar</button>
  </form>
 </div>
</aside>
<main>
<div class="page-head">
 <h2>{{ $title ?? '' }}</h2>
 @if (empty($noAdd) && !$hideAdd)
  <button type="button" class="btn" data-open>{{ $addLabel ?? '+ Tambah' }}</button>
 @endif
</div>
@if (session('ok'))  <div class="ok" id="flash">{{ session('ok') }}</div> @endif
@if (session('err')) <div class="err" id="flash">{{ session('err') }}</div> @endif

@yield('content')
</main>
<script src="{{ asset('js/pbd.js') }}"></script>
@stack('scripts')
</body></html>
