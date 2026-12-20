@extends('layouts.app')
@section('content')
<div class="modal {{ $edit ? 'open' : '' }}" id="modal" data-edit="{{ $edit ? '1' : '0' }}">
 <div class="modal-box">
  <h3>{{ $edit ? 'Edit' : 'Tambah' }} {{ $title }}</h3>
  <form method="post" action="{{ $edit ? route('satuan.update', $edit['idsatuan']) : route('satuan.store') }}">
   @csrf
   @if ($edit) @method('PUT') @endif
   <label>Nama Satuan</label>
   <input name="nama_satuan" maxlength="45" required value="{{ $edit['nama_satuan'] ?? '' }}">
   <label>Status</label>
   <select name="status">
    <option value="1" {{ (($edit['status'] ?? 1) == 1) ? 'selected' : '' }}>Aktif (1)</option>
    <option value="0" {{ (($edit['status'] ?? 1) == 0) ? 'selected' : '' }}>Nonaktif (0)</option>
   </select>
   <p class="actions"><button class="btn">Simpan</button> <a class="btn gray" href="{{ route('satuan.index') }}" data-close>Batal</a></p>
  </form>
 </div>
</div>
<div class="card glass">
 <table><tr><th>ID</th><th>Nama Satuan</th><th>Status</th><th>Aksi</th></tr>
 @foreach ($rows as $r)
  <tr><td>{{ $r['idsatuan'] }}</td><td>{{ $r['nama_satuan'] }}</td>
  <td>{{ $r['status'] ? 'Aktif' : 'Nonaktif' }}</td><td>
   <a class="btn sm" href="{{ route('satuan.index', ['edit' => $r['idsatuan']]) }}">Edit</a>
   <form class="inline" method="post" action="{{ route('satuan.destroy', $r['idsatuan']) }}" onsubmit="return confirm('Hapus satuan ini?')">
    @csrf @method('DELETE')
    <button class="btn red sm">Hapus</button></form>
  </td></tr>
 @endforeach
 </table>
</div>
@endsection
