@extends('layouts.guest')
@section('title', $b->judul)
@section('content')
<article class="max-w-3xl mx-auto px-4 py-12">
  <a href="{{ route('berita') }}" class="text-sm text-brand-700 hover:underline">← Semua berita</a>
  <h1 class="text-3xl font-extrabold mt-3">{{ $b->judul }}</h1>
  <p class="text-sm text-slate-500 mt-1"><i class="fa-regular fa-calendar mr-1"></i>{{ $b->tanggal->translatedFormat('d F Y') }}</p>
  <img src="{{ Storage::url($b->gambar) }}" onerror="this.src='https://placehold.co/900x500/1e3a8a/ffffff?text=SMKS+YAPIM'" class="w-full rounded-2xl my-6 object-cover max-h-[420px]" alt="{{ $b->judul }}">
  <div class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $b->isi }}</div>
  @if($lain->count())<h2 class="font-bold text-lg mt-12 mb-3">Berita Lainnya</h2>
  <ul class="space-y-2">@foreach($lain as $l)<li><a class="text-brand-700 hover:underline" href="{{ route('berita.show',$l) }}">{{ $l->judul }}</a></li>@endforeach</ul>@endif
</article>
@endsection
