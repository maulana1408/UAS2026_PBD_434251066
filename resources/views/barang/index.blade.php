@extends('layouts.app')
@section('content')
@if (session('role') === 'admin')
<div class="modal {{ $edit ? 'open' : '' }}" id="modal" data-edit="{{ $edit ? '1' : '0' }}">
 <div class="modal-box">
  <h3>{{ $edit ? 'Edit' : 'Tambah' }} {{ $title }}</h3>
  <form method="post" action="{{ $edit ? route('barang.update', $edit['idbarang']) : route('barang.store') }}">
   @csrf
   @if ($edit) @method('PUT') @endif
   <label>Nama Barang</label>
   <input name="nama" maxlength="45" required value="{{ $edit['nama'] ?? '' }}">
   <label>Jenis</label>
   <select name="jenis">
    <option value="M" {{ (($edit['jenis'] ?? 'M') === 'M') ? 'selected' : '' }}>M - Makanan/Minuman</option>
    <option value="N" {{ (($edit['jenis'] ?? 'M') === 'N') ? 'selected' : '' }}>N - Non-makanan</option>
   </select>
   <label>Satuan</label>
   <select name="idsatuan" required>
    @foreach ($satuan as $s)
     <option value="{{ $s['idsatuan'] }}" {{ (($edit['idsatuan'] ?? '') == $s['idsatuan']) ? 'selected' : '' }}>{{ $s['nama_satuan'] }}</option>
    @endforeach
   </select>

   @if ($edit)
    @php $vendorEdit = collect($vendor)->firstWhere('idvendor', $edit['idvendor']); @endphp
    <label>Vendor</label>
    <input value="{{ $vendorEdit['nama_vendor'] ?? '-' }}" disabled>
   @else
    <label>Vendor (penjual barang ini)</label>
    <select name="idvendor" required>
     @foreach ($vendor as $v)
      <option value="{{ $v['idvendor'] }}">{{ $v['nama_vendor'] }}{{ $v['status'] === 'A' ? '' : ' (nonaktif)' }}</option>
     @endforeach
    </select>
   @endif

   <label>Harga</label>
   <input type="number" name="harga" min="0" required value="{{ $edit['harga'] ?? '' }}">
   <label>Status</label>
   <select name="status">
    <option value="1" {{ (($edit['status'] ?? 1) == 1) ? 'selected' : '' }}>Aktif</option>
    <option value="0" {{ (($edit['status'] ?? 1) == 0) ? 'selected' : '' }}>Nonaktif</option>
   </select>
   <p class="actions"><button class="btn">Simpan</button> <a class="btn gray" href="{{ route('barang.index') }}" data-close>Batal</a></p>
  </form>
 </div>
</div>
@endif
<div class="card glass">
 <table><tr><th>ID</th><th>Jenis</th><th>Nama</th><th>Satuan</th><th>Vendor</th><th>Harga</th><th>Status</th>@if (session('role') === 'admin')<th>Aksi</th>@endif</tr>
 @foreach ($rows as $r)
  <tr><td>{{ $r['idbarang'] }}</td><td>{{ $r['jenis'] }}</td><td>{{ $r['nama'] }}</td>
  <td>{{ $r['nama_satuan'] }}</td><td>{{ $r['nama_vendor'] }}</td><td>{{ \App\Support\Fmt::rupiah($r['harga']) }}</td>
  <td>{{ $r['status'] ? 'Aktif' : 'Nonaktif' }}</td>
  @if (session('role') === 'admin')
  <td>
   <a class="btn sm" href="{{ route('barang.index', ['edit' => $r['idbarang']]) }}">Edit</a>
   <form class="inline" method="post" action="{{ route('barang.destroy', $r['idbarang']) }}" onsubmit="return confirm('Hapus barang ini?')">
    @csrf @method('DELETE')
    <button class="btn red sm">Hapus</button></form>
  </td>
  @endif
  </tr>
 @endforeach
 </table>
</div>
@endsection
