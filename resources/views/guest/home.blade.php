@extends('layouts.guest')
@section('title', 'Beranda')
@section('content')
<section class="bg-brand-900 text-white relative overflow-hidden pt-12 pb-24 lg:pt-20 lg:pb-32" style="background-image:radial-gradient(rgba(255,255,255,.08) 1px,transparent 1px);background-size:24px 24px">
  <div class="max-w-7xl mx-auto px-4 grid lg:grid-cols-12 gap-10 items-center">
    <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
      <span class="inline-block px-3.5 py-1.5 rounded-full bg-white/10 border border-white/20 text-gold-400 text-xs font-semibold"><i class="fa-solid fa-certificate mr-1"></i> Selamat Datang di Website Resmi</span>
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">Mencetak Lulusan Unggul &amp; Kompeten di <span class="text-gold-400">{{ $profil->nama_sekolah ?? 'SMKS YAPIM BALIGE' }}</span></h1>
      <p class="text-slate-200 max-w-2xl mx-auto lg:mx-0">Pusat informasi resmi sekolah: profil, berita, pengumuman, prestasi, dan pendaftaran siswa baru dalam satu tempat.</p>
      <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
        <a href="{{ route('pendaftaran') }}" class="px-6 py-3.5 rounded-xl bg-gold-500 hover:bg-gold-600 text-slate-900 font-bold text-sm"><i class="fa-solid fa-file-arrow-down mr-1"></i> Formulir Pendaftaran</a>
        <a href="{{ route('profil') }}" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 font-semibold text-sm">Jelajahi Profil</a>
      </div>
    </div>
    @if($stat)
    <div class="lg:col-span-5 bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-6">
      <div class="flex justify-between items-center mb-4"><div><h3 class="font-bold text-lg">Komposisi Peserta Didik</h3><p class="text-xs text-blue-200">Data {{ $stat->periode }}</p></div>
        <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-bold">Total: {{ $stat->jumlah_laki_laki + $stat->jumlah_perempuan }} Siswa</span></div>
      <div class="relative h-56"><canvas id="chart"></canvas></div>
    </div>
    @endif
  </div>
</section>

@if($stat)
<section class="max-w-7xl mx-auto px-4 -mt-10 relative z-20 grid grid-cols-2 lg:grid-cols-4 gap-4">
  @foreach([['fa-users','Total Siswa',$stat->jumlah_laki_laki+$stat->jumlah_perempuan,'bg-blue-100 text-brand-700'],['fa-chalkboard-user','Guru',$stat->jumlah_guru,'bg-amber-100 text-amber-600'],['fa-school','Rombongan Belajar',$stat->jumlah_rombel,'bg-emerald-100 text-emerald-600'],['fa-venus-mars','L / P',$stat->jumlah_laki_laki.' / '.$stat->jumlah_perempuan,'bg-purple-100 text-purple-600']] as [$i,$l,$v,$c])
  <div class="bg-white rounded-2xl p-5 shadow-md border flex items-center gap-4"><div class="w-12 h-12 rounded-xl {{ $c }} flex items-center justify-center text-xl"><i class="fa-solid {{ $i }}"></i></div><div><p class="text-2xl font-extrabold">{{ $v }}</p><p class="text-xs text-slate-500">{{ $l }}</p></div></div>
  @endforeach
</section>
@endif

@php
 $blok = fn($t,$r) => '<div class="flex justify-between items-end mb-6"><h2 class="text-2xl font-extrabold">'.$t.'</h2><a href="'.route($r).'" class="text-sm font-bold text-brand-700 hover:underline">Lihat semua →</a></div>';
@endphp

<section class="max-w-7xl mx-auto px-4 mt-16">
  {!! $blok('Berita Terbaru','berita') !!}
  <div class="grid md:grid-cols-3 gap-6">
    @forelse($berita as $b)
    <a href="{{ route('berita.show',$b) }}" class="bg-white rounded-2xl overflow-hidden border shadow-sm hover:shadow-md transition block">
      <img src="{{ Storage::url($b->gambar) }}" onerror="this.src='https://placehold.co/600x360/1e3a8a/ffffff?text=SMKS+YAPIM'" class="w-full h-44 object-cover" alt="">
      <div class="p-5"><span class="text-xs font-semibold text-brand-600">{{ $b->tanggal->translatedFormat('d F Y') }}</span><h3 class="font-bold mt-1 line-clamp-2">{{ $b->judul }}</h3></div>
    </a>
    @empty <p class="text-slate-500 text-sm">Belum ada berita.</p> @endforelse
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 mt-16 grid lg:grid-cols-2 gap-10">
  <div>{!! $blok('Pengumuman','pengumuman') !!}
    <div class="space-y-3">@forelse($pengumuman as $p)<div class="bg-white rounded-xl border p-4"><span class="text-xs text-slate-500">{{ $p->tanggal->translatedFormat('d F Y') }}</span><h3 class="font-bold">{{ $p->judul }}</h3></div>@empty <p class="text-sm text-slate-500">Belum ada pengumuman.</p>@endforelse</div></div>
  <div>{!! $blok('Prestasi','prestasi') !!}
    <div class="space-y-3">@forelse($prestasi as $p)<div class="bg-white rounded-xl border p-4 flex gap-3 items-center"><i class="fa-solid fa-trophy text-gold-500 text-xl"></i><div><h3 class="font-bold text-sm">{{ $p->judul }}</h3><span class="text-xs text-slate-500">{{ $p->tingkat }} • {{ $p->tahun }}</span></div></div>@empty <p class="text-sm text-slate-500">Belum ada prestasi.</p>@endforelse</div></div>
</section>

<section class="max-w-7xl mx-auto px-4 mt-16">
  {!! $blok('Ekstrakurikuler','ekskul') !!}
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">@foreach($ekskul as $e)<div class="bg-white rounded-2xl border p-5 text-center"><div class="w-12 h-12 mx-auto rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center text-xl mb-2"><i class="fa-solid {{ $e->icon }}"></i></div><h3 class="font-bold text-sm">{{ $e->nama }}</h3><p class="text-xs text-slate-500">{{ $e->jadwal }}</p></div>@endforeach</div>
</section>
@endsection

@if($stat)
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chart'),{type:'doughnut',data:{labels:['Laki-laki ({{ $stat->jumlah_laki_laki }})','Perempuan ({{ $stat->jumlah_perempuan }})'],datasets:[{data:[{{ $stat->jumlah_laki_laki }},{{ $stat->jumlah_perempuan }}],backgroundColor:['#60a5fa','#fbbf24'],borderColor:'#1e3a8a',borderWidth:3}]},options:{responsive:true,maintainAspectRatio:false,cutout:'62%',plugins:{legend:{position:'bottom',labels:{color:'#e2e8f0'}}}}});
</script>
@endpush
@endif
