@extends('layouts.guest')
@section('title', 'Kontak')
@section('content')
<section class="max-w-6xl mx-auto px-4 py-12">
  <h1 class="text-3xl font-extrabold text-center mb-8">Kontak &amp; Pesan</h1>
  <div class="grid lg:grid-cols-2 gap-8">
    <div class="bg-white border rounded-2xl p-6 space-y-4">
      @if($kontak)
      @foreach([['fa-location-dot','Alamat',$kontak->alamat],['fa-phone','Telepon',$kontak->telepon],['fa-envelope','Email',$kontak->email],['fa-globe','Website',$kontak->website]] as [$i,$l,$v])
        @if($v)<div class="flex gap-4"><div class="w-11 h-11 rounded-xl bg-blue-100 text-brand-700 flex items-center justify-center shrink-0"><i class="fa-solid {{ $i }}"></i></div><div><h4 class="font-bold text-sm">{{ $l }}</h4><p class="text-sm text-slate-600">{{ $v }}</p></div></div>@endif
      @endforeach
      @endif
      <iframe title="Peta" class="w-full h-64 rounded-xl border-0" loading="lazy" src="https://www.openstreetmap.org/export/embed.html?bbox=99.1000%2C2.3400%2C99.1240%2C2.3610&amp;layer=mapnik&amp;marker=2.3507%2C99.1119"></iframe>
    </div>
    <form method="POST" action="{{ route('kontak.kirim') }}" class="bg-white border rounded-2xl p-6 space-y-4">
      @csrf
      <h2 class="font-bold text-lg">Kirim Pesan</h2>
      @if(session('ok'))<div class="p-3 rounded-xl bg-emerald-100 text-emerald-800 text-sm">{{ session('ok') }}</div>@endif
      @foreach(['nama'=>'Nama *','email'=>'Email','subjek'=>'Subjek *'] as $n => $l)
        <div><label class="block text-xs font-bold uppercase mb-1">{{ $l }}</label><input name="{{ $n }}" value="{{ old($n) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">@error($n)<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror</div>
      @endforeach
      <div><label class="block text-xs font-bold uppercase mb-1">Pesan *</label><textarea name="isi" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('isi') }}</textarea>@error('isi')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror</div>
      <button class="w-full py-3 rounded-xl bg-brand-800 hover:bg-brand-900 text-white font-bold text-sm"><i class="fa-solid fa-paper-plane mr-1"></i> Kirim</button>
    </form>
  </div>
</section>
@endsection
