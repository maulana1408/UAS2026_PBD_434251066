@extends('layouts.app')
@section('content')
<div class="modal" id="modal" data-edit="0"><div class="modal-box" style="width:min(720px,100%)">
 <h3>Pengadaan Baru</h3>
 <form method="post" action="{{ route('pengadaan.store') }}">
  @csrf
  <div class="row2" style="grid-template-columns:1fr 1fr">
   <div><label>Vendor (hanya yang aktif)</label>
    <select name="idvendor" id="pilih-vendor" required>
     <option value="">- pilih vendor -</option>
     @foreach ($vendor as $v)<option value="{{ $v['idvendor'] }}">{{ $v['nama_vendor'] }}</option>@endforeach
    </select></div>
   <div><label>Dicatat oleh</label>
    <input value="{{ session('username') }}" disabled></div>
  </div>

  <label>Item pengadaan (hanya barang milik vendor terpilih; isi minimal satu baris)</label>
  <div id="baris-item"></div>
  <p style="margin:6px 0 12px"><button type="button" class="btn gray sm" id="tambah-baris">+ Tambah baris</button></p>

  <label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="paksa_gagal" value="1" style="width:auto"> Paksa gagal di tengah (untuk demo ROLLBACK)</label>
  <p class="actions"><button class="btn">Simpan transaksi</button> <a class="btn gray" href="{{ route('pengadaan.index') }}" data-close>Batal</a></p>
 </form>
</div></div>

@php
 $fmtDaftar = [
    'idpengadaan'    => fn ($v) => '<a class="btn gray sm" href="' . e(route('pengadaan.index', ['id' => $v])) . '#detail">#' . e($v) . '</a>',
    'subtotal_nilai' => fn ($v) => \App\Support\Fmt::rupiah($v),
    'ppn'            => fn ($v) => \App\Support\Fmt::rupiah($v),
    'total_nilai'    => fn ($v) => \App\Support\Fmt::rupiah($v),
 ];
 $fmtDetail = [
    'harga_satuan' => fn ($v) => \App\Support\Fmt::rupiah($v),
    'sub_total'    => fn ($v) => \App\Support\Fmt::rupiah($v),
 ];
@endphp

<div class="card glass">
 <h3 class="sec">Daftar pengadaan</h3>
 @include('partials.tabel', ['rows' => $rows, 'fmt' => $fmtDaftar])
</div>
@if ($sel)
<div class="card glass" id="detail">
 <h3 class="sec">Detail pengadaan #{{ $sel }}</h3>
 @include('partials.tabel', ['rows' => $detail, 'fmt' => $fmtDetail])
</div>
@endif
@endsection

@push('scripts')
<script>
var BARANG = @json($barang);
var pilihVendor = document.getElementById('pilih-vendor');
var wadah = document.getElementById('baris-item');

// isi opsi barang pada satu dropdown sesuai vendor terpilih
function isiOpsi(sel) {
  var vid = pilihVendor.value;
  sel.innerHTML = '';
  sel.add(new Option(vid ? '- barang -' : '- pilih vendor dulu -', ''));
  BARANG.filter(function (b) { return String(b.idvendor) === String(vid); })
        .forEach(function (b) {
    var o = new Option(b.nama, b.idbarang);
    o.dataset.harga = b.harga;
    sel.add(o);
  });
}

// buat satu baris item baru
function tambahBaris() {
  var row = document.createElement('div');
  row.className = 'row2 item-row';
  row.style.cssText = 'margin-bottom:8px;grid-template-columns:2fr 1fr 1fr auto;align-items:center';
  row.innerHTML =
    '<select name="barang[]" class="pilih-barang"></select>' +
    '<input type="number" name="jumlah[]" min="1" placeholder="Jumlah">' +
    '<input type="number" name="harga[]" min="0" placeholder="Harga satuan">' +
    '<button type="button" class="btn gray sm hapus-baris" title="Hapus baris">&times;</button>';
  wadah.appendChild(row);
  isiOpsi(row.querySelector('.pilih-barang'));
}

// vendor berubah: isi ulang semua dropdown barang, kosongkan harga
pilihVendor.addEventListener('change', function () {
  wadah.querySelectorAll('.item-row').forEach(function (row) {
    isiOpsi(row.querySelector('.pilih-barang'));
    row.querySelector('input[name="harga[]"]').value = '';
  });
});

// pilih barang: harga terisi otomatis
wadah.addEventListener('change', function (e) {
  if (!e.target.classList.contains('pilih-barang')) return;
  var h = e.target.options[e.target.selectedIndex].dataset.harga;
  if (h) e.target.closest('.item-row').querySelector('input[name="harga[]"]').value = h;
});

// hapus baris (sisakan minimal satu)
wadah.addEventListener('click', function (e) {
  var btn = e.target.closest('.hapus-baris');
  if (!btn) return;
  if (wadah.querySelectorAll('.item-row').length > 1) btn.closest('.item-row').remove();
});

document.getElementById('tambah-baris').addEventListener('click', tambahBaris);
tambahBaris(); // baris awal
</script>
@endpush
