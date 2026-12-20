{{-- Pakai: @include('partials.tabel', ['rows' => $rows, 'fmt' => ['kolom' => fn($v, $r) => 'html']]) --}}
@php
    $fmt  = $fmt ?? [];
    $rows = array_map(fn ($r) => (array) $r, $rows);
@endphp
@if (!count($rows))
 <p class="note">Tidak ada data.</p>
@else
 <table>
  <tr>@foreach (array_keys($rows[0]) as $k)<th>{{ $k }}</th>@endforeach</tr>
  @foreach ($rows as $r)
   <tr>
    @foreach ($r as $k => $v)
     <td>@if (isset($fmt[$k])){!! $fmt[$k]($v, $r) !!}@else{{ $v === null ? '-' : $v }}@endif</td>
    @endforeach
   </tr>
  @endforeach
 </table>
@endif
