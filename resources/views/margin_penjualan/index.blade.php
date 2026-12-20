@extends('layouts.app')
@section('content')
@if (session('role') === 'admin')
<div class="modal {{ $edit ? 'open' : '' }}" id="modal" data-edit="{{ $edit ? '1' : '0' }}">
 <div class="modal-box">
  <h3>{{ $edit ? 'Edit' : 'Tambah' }} {{ $title }}</h3>
  <form method="post" action="{{ $edit ? route('margin_penjualan.update', $edit['idmargin_penjualan']) : route('margin_penjualan.store') }}">
   @csrf
   @if ($edit) @method('PUT') @endif
   <label>Persen (%)</label>
   <input type="number" step="0.01" min="0" name="persen" required value="{{ $edit['persen'] ?? '' }}">
   <label>Status</label>
   <select name="status">
    <option value="1" {{ (($edit['status'] ?? 1) == 1) ? 'selected' : '' }}>Aktif (1)</option>
    <option value="0" {{ (($edit['status'] ?? 1) == 0) ? 'selected' : '' }}>Nonaktif (0)</option>
   </select>
   <label>Dibuat oleh</label>
    <input value="{{ session('username') }}" disabled>
   </select>
   <p class="actions"><button class="btn">Simpan</button> <a class="btn gray" href="{{ route('margin_penjualan.index') }}" data-close>Batal</a></p>
  </form>
 </div>
</div>
@endif
<div class="card glass">
 <table><tr><th>ID</th><th>Persen</th><th>Status</th><th>User</th><th>Dibuat</th><th>Diubah</th>@if (session('role') === 'admin')<th>Aksi</th>@endif</tr>
 @foreach ($rows as $r)
  {{-- Non-admin (kasir) hanya melihat margin yang aktif --}}
  @if (session('role') !== 'admin' && !$r['status']) @continue @endif
  <tr><td>{{ $r['idmargin_penjualan'] }}</td><td>{{ $r['persen'] }}%</td>
  <td>{{ $r['status'] ? 'Aktif' : 'Nonaktif' }}</td><td>{{ $r['username'] }}</td>
  <td>{{ $r['created_at'] }}</td><td>{{ $r['updated_at'] }}</td>
  @if (session('role') === 'admin')
  <td>
   <a class="btn sm" href="{{ route('margin_penjualan.index', ['edit' => $r['idmargin_penjualan']]) }}">Edit</a>
   <form class="inline" method="post" action="{{ route('margin_penjualan.destroy', $r['idmargin_penjualan']) }}" onsubmit="return confirm('Hapus margin ini?')">
    @csrf @method('DELETE')
    <button class="btn red sm">Hapus</button></form>
  </td>
  @endif
  </tr>
 @endforeach
 </table>
</div>
@endsection
