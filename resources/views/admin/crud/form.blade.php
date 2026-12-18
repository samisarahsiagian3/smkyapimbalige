@php
  $single = !empty($c['single']);
  $action = $item && !$single ? route('admin.update', [$r, $item->id]) : route('admin.store', $r);
@endphp
@extends('layouts.admin')
@section('title', $c['label'])
@section('heading', ($single ? 'Edit ' : ($item ? 'Ubah ' : 'Tambah ')) . $c['label'])
@section('content')
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="bg-white p-6 rounded-2xl border shadow-sm space-y-4 max-w-3xl">
  @csrf
  @if($item && !$single) @method('PUT') @endif
  @if($errors->any())<div class="p-3 rounded-xl bg-rose-100 text-rose-700 text-sm">Periksa kembali isian Anda:<ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

  @foreach($c['fields'] as $f)
    @php $val = old($f['n'], $item->{$f['n']} ?? ($f['d'] ?? '')); $cls = 'w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm'; @endphp
    <div>
      <label class="block text-xs font-bold text-slate-600 uppercase mb-1">{{ $f['l'] }}</label>
      @switch($f['t'])
        @case('textarea') <textarea name="{{ $f['n'] }}" rows="5" class="{{ $cls }}">{{ $val }}</textarea> @break
        @case('select')
          <select name="{{ $f['n'] }}" class="{{ $cls }}">@foreach($f['o'] as $k => $l)<option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $l }}</option>@endforeach</select> @break
        @case('ekskul')
          <select name="{{ $f['n'] }}" class="{{ $cls }}"><option value="">— Bukan berita ekskul —</option>@foreach(\App\Models\Ekstrakurikuler::pluck('nama', 'id') as $k => $l)<option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $l }}</option>@endforeach</select> @break
        @case('image')
        @case('file')
          @if($item && $item->{$f['n']})<p class="text-xs text-slate-500 mb-1">File saat ini: <a class="text-brand-700 underline" target="_blank" href="{{ Storage::url($item->{$f['n']}) }}">lihat</a> (unggah baru untuk mengganti)</p>@endif
          <input type="file" name="{{ $f['n'] }}" @if($f['t']==='image') accept="image/*" @endif class="{{ $cls }}"> @break
        @case('date') <input type="date" name="{{ $f['n'] }}" value="{{ $val instanceof \Carbon\Carbon ? $val->format('Y-m-d') : $val }}" class="{{ $cls }}"> @break
        @default <input type="{{ $f['t'] }}" name="{{ $f['n'] }}" value="{{ $val }}" class="{{ $cls }}">
      @endswitch
    </div>
  @endforeach

  <div class="flex gap-2 pt-2">
    <button class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">Simpan</button>
    @unless($single)<a href="{{ route('admin.index', $r) }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold">Batal</a>@endunless
  </div>
</form>
@endsection
