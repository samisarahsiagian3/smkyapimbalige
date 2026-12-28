<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script>tailwind.config={theme:{extend:{fontFamily:{sans:["Inter","sans-serif"]},colors:{brand:{50:"#eff6ff",100:"#dbeafe",600:"#1d4ed8",700:"#1e40af",800:"#1e3a8a",900:"#172554"},gold:{400:"#fbbf24",500:"#f59e0b",600:"#d97706"}}}}}</script>
<title>@yield('title', 'SMKS YAPIM BALIGE') | Website Resmi Sekolah</title>
<link rel="stylesheet" href="{{ asset('css/aset.css') }}">
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans">
@php
  $menu = ['home'=>'Beranda','profil'=>'Profil','fasilitas'=>'Fasilitas','prestasi'=>'Prestasi','ekskul'=>'Ekskul','berita'=>'Berita','pengumuman'=>'Pengumuman','galeri'=>'Galeri','alumni'=>'Alumni','kontak'=>'Kontak'];
@endphp
<div id="progres"></div>
<nav id="hdr" class="sticky top-0 z-40 bg-white/95 backdrop-blur shadow-sm border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-4 flex items-center justify-between baris">
    <a href="{{ route('home') }}" class="flex items-center gap-3">
      <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-brand-800 to-brand-600 flex items-center justify-center"><i class="fa-solid fa-graduation-cap text-xl text-gold-400"></i></div>
      <div class="leading-tight"><span class="block font-extrabold text-brand-900">SMKS YAPIM BALIGE</span><span class="block text-[11px] uppercase tracking-wider text-slate-500">Kab. Toba • Sumatera Utara</span></div>
    </a>
    @php $grup = ['Tentang'=>['profil','fasilitas','alumni'],'Kesiswaan'=>['prestasi','ekskul','galeri'],'Informasi'=>['berita','pengumuman']]; @endphp
    <div class="hidden xl:flex items-center gap-1 text-sm text-slate-600">
      <a href="{{ route('home') }}" class="tautan {{ request()->routeIs('home') ? 'aktif' : '' }}">Beranda</a>
      @foreach($grup as $judul => $isi)
      <div class="drop">
        <button type="button" aria-expanded="false" class="tautan {{ request()->routeIs(...array_map(fn($r) => $r.'*', $isi)) ? 'aktif' : '' }}">{{ $judul }} <i class="fa-solid fa-chevron-down text-[10px]"></i></button>
        <div class="drop-isi">@foreach($isi as $r)<a href="{{ route($r) }}">{{ $menu[$r] }}</a>@endforeach</div>
      </div>
      @endforeach
      <a href="{{ route('kontak') }}" class="tautan {{ request()->routeIs('kontak') ? 'aktif' : '' }}">Kontak</a>
    </div>
    <div class="hidden md:flex items-center gap-2">
      <a href="{{ route('pendaftaran') }}" class="px-4 py-2 rounded-xl bg-gold-500 hover:bg-gold-600 text-slate-900 font-semibold text-sm"><i class="fa-solid fa-file-arrow-down mr-1"></i> Pendaftaran</a>
      @guest <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-brand-800 hover:bg-brand-900 text-white font-semibold text-sm"><i class="fa-solid fa-right-to-bracket mr-1"></i> Login</a> @endguest
    </div>
    <button onclick="document.getElementById('mm').classList.toggle('hidden')" class="xl:hidden p-2.5 rounded-xl bg-slate-100"><i class="fa-solid fa-bars"></i></button>
  </div>
  <div id="mm" class="hidden xl:hidden border-t px-4 pb-4 space-y-1">
    @foreach($menu as $r => $l)<a href="{{ route($r) }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium hover:bg-brand-50">{{ $l }}</a>@endforeach
    <a href="{{ route('pendaftaran') }}" class="block px-3 py-2.5 rounded-lg text-sm font-semibold bg-gold-500">Pendaftaran Siswa Baru</a>
    @guest <a href="{{ route('login') }}" class="block px-3 py-2.5 rounded-lg text-sm font-semibold bg-brand-800 text-white">Login Admin</a> @endguest
  </div>
</nav>

@if(session('ok'))<div class="max-w-3xl mx-auto mt-4 px-4"><div class="p-3 rounded-xl bg-emerald-100 text-emerald-800 text-sm font-medium">{{ session('ok') }}</div></div>@endif

<main>@yield('content')</main>

<footer class="bg-slate-900 text-slate-400 py-8 mt-16 text-sm">
  <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row justify-between gap-3">
    <p>&copy; {{ date('Y') }} <strong class="text-white">SMKS YAPIM BALIGE</strong>. Hak cipta dilindungi.</p>
    <p>Tugas Besar  – Pengembangan Situs Web (IT Del)</p>
  </div>
  @auth
  <div class="text-center mt-6">
    <a href="{{ route('admin.dashboard') }}" class="inline-block px-4 py-2 rounded-xl bg-brand-800 hover:bg-brand-700 text-white font-semibold">Panel Admin</a>
  </div>
  @endauth
</footer>
<button id="naik" type="button" aria-label="Kembali ke atas"><i class="fa-solid fa-arrow-up"></i></button>
<script src="{{ asset('js/efek.js') }}"></script>
@stack('scripts')
</body></html>