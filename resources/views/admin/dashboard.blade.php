@extends('layouts.admin')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
  @foreach($stat as $l => [$n, $i, $c])
  <div class="bg-white p-5 rounded-2xl border shadow-sm"><div class="flex items-center justify-between"><p class="text-xs font-semibold text-slate-500">{{ $l }}</p><i class="fa-solid {{ $i }} {{ $c }}"></i></div><p class="text-3xl font-extrabold {{ $c }} mt-1">{{ $n }}</p></div>
  @endforeach
</div>
<div class="bg-white p-6 rounded-2xl border shadow-sm">
  <h3 class="font-bold">Selamat datang, {{ auth()->user()->name }}</h3>
  <p class="text-sm text-slate-600 mt-1">Gunakan menu di samping untuk mengelola konten website sekolah. Hanya data yang sudah Anda simpan di sini yang tampil kepada pengunjung.</p>
</div>
@endsection
