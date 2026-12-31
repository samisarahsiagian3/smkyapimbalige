@extends('layouts.guest')

@section('title', 'Beranda')

@section('content')
<section class="hero bg-brand-900 text-white pt-12 pb-24 lg:pt-20 lg:pb-32">
    <div class="max-w-7xl mx-auto px-4 grid lg:grid-cols-12 gap-10 items-center">

        <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
            <span class="inline-block px-3 py-2 rounded-full bg-white/10 text-gold-400 text-xs font-semibold">
                Selamat Datang di Website Resmi
            </span>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">
                Mencetak Lulusan Unggul dan Kompeten di
                <span class="text-gold-400">
                    {{ $profil->nama_sekolah ?? 'SMKS YAPIM BALIGE' }}
                </span>
            </h1>

            <p class="text-slate-200 max-w-2xl mx-auto lg:mx-0">
                Website resmi SMKS YAPIM BALIGE sebagai pusat informasi sekolah,
                profil, kegiatan pendidikan, dan pendaftaran siswa baru.
            </p>

            <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                <a href="{{ route('pendaftaran') }}"
                   class="px-6 py-3 rounded-xl bg-gold-500 text-slate-900 font-bold text-sm">
                    Formulir Pendaftaran
                </a>

                <a href="{{ route('profil') }}"
                   class="px-6 py-3 rounded-xl bg-white/10 border border-white/25 font-semibold text-sm">
                    Jelajahi Profil
                </a>
            </div>
        </div>

        @if($stat)
        <div class="lg:col-span-5 bg-white/10 border border-white/20 rounded-2xl p-6">
            <h3 class="font-bold text-lg mb-2">Komposisi Peserta Didik</h3>
            <p class="text-xs text-blue-200 mb-4">Data {{ $stat->periode }}</p>

            <div class="text-center mb-4">
                <p class="text-3xl font-extrabold">
                    {{ $stat->jumlah_laki_laki + $stat->jumlah_perempuan }}
                </p>
                <p class="text-sm text-slate-200">Total Siswa</p>
            </div>

            <div class="relative h-56">
                <canvas id="chart"></canvas>
            </div>
        </div>
        @endif

    </div>
</section>

@if($stat)
<section class="max-w-7xl mx-auto px-4 -mt-10 relative z-20 grid grid-cols-2 lg:grid-cols-4 gap-4">

    <div class="bg-white rounded-2xl p-5 shadow-md border">
        <p class="text-2xl font-extrabold">{{ $stat->jumlah_laki_laki + $stat->jumlah_perempuan }}</p>
        <p class="text-xs text-slate-500">Total Siswa</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-md border">
        <p class="text-2xl font-extrabold">{{ $stat->jumlah_guru }}</p>
        <p class="text-xs text-slate-500">Guru</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-md border">
        <p class="text-2xl font-extrabold">{{ $stat->jumlah_rombel }}</p>
        <p class="text-xs text-slate-500">Rombongan Belajar</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-md border">
        <p class="text-2xl font-extrabold">
            {{ $stat->jumlah_laki_laki }} / {{ $stat->jumlah_perempuan }}
        </p>
        <p class="text-xs text-slate-500">Laki-laki / Perempuan</p>
    </div>

</section>
@endif
@endsection

@if($stat)
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chart'), {
    type: 'doughnut',
    data: {
        labels: ['Laki-laki', 'Perempuan'],
        datasets: [{
            data: [
                {{ $stat->jumlah_laki_laki }},
                {{ $stat->jumlah_perempuan }}
            ],
            backgroundColor: ['#60a5fa', '#fbbf24'],
            borderColor: '#1e3a8a',
            borderWidth: 3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '62%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: { color: '#e2e8f0' }
            }
        }
    }
});
</script>
@endpush
@endif