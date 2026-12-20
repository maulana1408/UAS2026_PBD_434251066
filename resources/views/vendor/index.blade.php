@extends('layouts.app')
@section('content')
<div class="modal {{ $edit ? 'open' : '' }}" id="modal" data-edit="{{ $edit ? '1' : '0' }}">
 <div class="modal-box">
  <h3>{{ $edit ? 'Edit' : 'Tambah' }} {{ $title }}</h3>
  <form method="post" action="{{ $edit ? route('vendor.update', $edit['idvendor']) : route('vendor.store') }}">
   @csrf
   @if ($edit) @method('PUT') @endif
   <label>Nama Vendor</label>
   <input name="nama_vendor" maxlength="100" required value="{{ $edit['nama_vendor'] ?? '' }}">
   <label>Badan Hukum</label>
   <select name="badan_hukum">
    <option value="Y" {{ (($edit['badan_hukum'] ?? 'Y') === 'Y') ? 'selected' : '' }}>Y - Berbadan hukum</option>
    <option value="N" {{ (($edit['badan_hukum'] ?? 'Y') === 'N') ? 'selected' : '' }}>N - Tidak</option>
   </select>
   <label>Status</label>
   <select name="status">
    <option value="A" {{ (($edit['status'] ?? 'A') === 'A') ? 'selected' : '' }}>A - Aktif</option>
    <option value="N" {{ (($edit['status'] ?? 'A') === 'N') ? 'selected' : '' }}>N - Nonaktif</option>
   </select>
   <p class="actions"><button class="btn">Simpan</button> <a class="btn gray" href="{{ route('vendor.index') }}" data-close>Batal</a></p>
  </form>
 </div>
</div>
<div class="card glass">
 <table><tr><th>ID</th><th>Nama Vendor</th><th>Badan Hukum</th><th>Status</th><th>Aksi</th></tr>
 @foreach ($rows as $r)
  <tr><td>{{ $r['idvendor'] }}</td><td>{{ $r['nama_vendor'] }}</td>
  <td>{{ $r['badan_hukum'] === 'Y' ? 'Ya' : 'Tidak' }}</td>
  <td>{{ $r['status'] === 'A' ? 'Aktif' : 'Nonaktif' }}</td><td>
   <a class="btn sm" href="{{ route('vendor.index', ['edit' => $r['idvendor']]) }}">Edit</a>
   <form class="inline" method="post" action="{{ route('vendor.destroy', $r['idvendor']) }}" onsubmit="return confirm('Hapus vendor ini?')">
    @csrf @method('DELETE')
    <button class="btn red sm">Hapus</button></form>
  </td></tr>
 @endforeach
 </table>
</div>
@endsection
