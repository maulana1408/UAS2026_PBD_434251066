@extends('layouts.app')
@section('content')
<div class="modal {{ $edit ? 'open' : '' }}" id="modal" data-edit="{{ $edit ? '1' : '0' }}">
 <div class="modal-box">
  <h3>{{ $edit ? 'Edit' : 'Tambah' }} {{ $title }}</h3>
  <form method="post" action="{{ $edit ? route('user.update', $edit['iduser']) : route('user.store') }}">
   @csrf
   @if ($edit) @method('PUT') @endif
   <label>Username</label>
   <input name="username" maxlength="45" required value="{{ $edit['username'] ?? '' }}">
   <label>Password {{ $edit ? '(kosongkan jika tidak diubah)' : '' }}</label>
   <input type="password" name="password" maxlength="100" {{ (!$edit) ? 'required' : '' }}>
   <label>Role</label>
   <select name="idrole" required>
    @foreach ($roles as $r)
     <option value="{{ $r['idrole'] }}" {{ (($edit['idrole'] ?? '') == $r['idrole']) ? 'selected' : '' }}>{{ $r['nama_role'] }}</option>
    @endforeach
   </select>
   <p class="actions"><button class="btn">Simpan</button> <a class="btn gray" href="{{ route('user.index') }}" data-close>Batal</a></p>
  </form>
 </div>
</div>
<div class="card glass">
 <table><tr><th>ID</th><th>Username</th><th>Role</th><th>Aksi</th></tr>
 @foreach ($rows as $r)
  <tr><td>{{ $r['iduser'] }}</td><td>{{ $r['username'] }}</td><td>{{ $r['nama_role'] }}</td><td>
   <a class="btn sm" href="{{ route('user.index', ['edit' => $r['iduser']]) }}">Edit</a>
   <form class="inline" method="post" action="{{ route('user.destroy', $r['iduser']) }}" onsubmit="return confirm('Hapus user ini?')">
    @csrf @method('DELETE')
    <button class="btn red sm">Hapus</button></form>
  </td></tr>
 @endforeach
 </table>
</div>
@endsection
