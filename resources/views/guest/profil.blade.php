@extends('layouts.guest')
@section('title', 'Profil')
@section('content')
<section class="max-w-5xl mx-auto px-4 py-12 space-y-6">
  <h1 class="text-3xl font-extrabold text-center mb-8">Profil &amp; Sejarah Sekolah</h1>
  @if($profil)
  <div class="bg-white rounded-2xl border p-6"><h2 class="font-bold text-brand-900 text-lg mb-3"><i class="fa-solid fa-building-columns text-brand-600 mr-2"></i>Identitas</h2>
    <p class="text-sm"><span class="text-slate-500">Nama:</span> <strong>{{ $profil->nama_sekolah }}</strong></p>
    <p class="text-sm"><span class="text-slate-500">NPSN:</span> <strong>{{ $profil->npsn }}</strong></p>
    @if($kontak)<p class="text-sm"><span class="text-slate-500">Alamat:</span> <strong>{{ $kontak->alamat }}</strong></p>@endif</div>
  @foreach(['visi'=>['Visi','fa-eye'],'misi'=>['Misi','fa-bullseye'],'sejarah'=>['Sejarah','fa-clock-rotate-left'],'struktur_organisasi'=>['Struktur Organisasi','fa-sitemap']] as $k => [$t,$i])
    @if($profil->$k)<div class="bg-white rounded-2xl border p-6"><h2 class="font-bold text-brand-900 text-lg mb-3"><i class="fa-solid {{ $i }} text-gold-500 mr-2"></i>{{ $t }}</h2><p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $profil->$k }}</p></div>@endif
  @endforeach
  @else <p class="text-center text-slate-500">Profil belum diisi.</p> @endif
</section>
@endsection
