@extends('layouts.app')
@section('content')
<div class="modal {{ $edit ? 'open' : '' }}" id="modal" data-edit="{{ $edit ? '1' : '0' }}">
 <div class="modal-box">
  <h3>{{ $edit ? 'Edit' : 'Tambah' }} {{ $title }}</h3>
  <form method="post" action="{{ $edit ? route('role.update', $edit['idrole']) : route('role.store') }}">
   @csrf
   @if ($edit) @method('PUT') @endif
   <label>Nama Role</label>
   <input name="nama_role" maxlength="100" required value="{{ old('nama_role', $edit['nama_role'] ?? '') }}">
   <p class="actions"><button class="btn">Simpan</button> <a class="btn gray" href="{{ route('role.index') }}" data-close>Batal</a></p>
  </form>
 </div>
</div>
<div class="card glass">
 <table><tr><th>ID</th><th>Nama Role</th><th>Aksi</th></tr>
 @foreach ($rows as $r)
  <tr><td>{{ $r['idrole'] }}</td><td>{{ $r['nama_role'] }}</td><td>
   <a class="btn sm" href="{{ route('role.index', ['edit' => $r['idrole']]) }}">Edit</a>
   <form class="inline" method="post" action="{{ route('role.destroy', $r['idrole']) }}" onsubmit="return confirm('Hapus role ini?')">
    @csrf @method('DELETE')
    <button class="btn red sm">Hapus</button></form>
  </td></tr>
 @endforeach
 </table>
</div>
@endsection
