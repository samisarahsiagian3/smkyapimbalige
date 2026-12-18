@extends('layouts.guest')
@section('title', $title)
@section('content')
<section class="max-w-7xl mx-auto px-4 py-12">
  <div class="text-center max-w-2xl mx-auto mb-8"><h1 class="text-3xl font-extrabold">{{ $title }}</h1><p class="text-slate-600 mt-2 text-sm">{{ $subtitle }}</p></div>
  @if(!empty($search))
  <form method="GET" class="max-w-xl mx-auto mb-8 flex gap-2">
    <input name="q" value="{{ request('q') }}" placeholder="Cari berita berdasarkan judul..." class="flex-1 px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
    <button class="px-5 rounded-xl bg-brand-800 text-white text-sm font-semibold"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
  </form>
  @endif
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($cards as $c)
    <article class="bg-white rounded-2xl border shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
      @if(!empty($c['image']))<img src="{{ $c['image'] }}" onerror="this.src='https://placehold.co/600x360/1e3a8a/ffffff?text=SMKS+YAPIM'" alt="{{ $c['title'] }}" class="w-full h-44 object-cover">@endif
      <div class="p-5 flex-1 flex flex-col">
        @if(!empty($c['icon']) && empty($c['image']))<div class="w-11 h-11 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center text-lg mb-3"><i class="fa-solid {{ $c['icon'] }}"></i></div>@endif
        @if(!empty($c['badge']))<span class="self-start px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold mb-2">{{ $c['badge'] }}</span>@endif
        @if(!empty($c['meta']))<span class="text-xs font-semibold text-brand-600">{{ $c['meta'] }}</span>@endif
        <h3 class="font-bold leading-snug">{{ $c['title'] }}</h3>
        @if(!empty($c['text']))<p class="text-sm text-slate-600 mt-2 flex-1 whitespace-pre-line">{{ $c['text'] }}</p>@endif
        @if(!empty($c['url']))<a href="{{ $c['url'] }}" class="mt-4 text-sm font-bold text-brand-700 hover:text-brand-900">{{ $c['link'] ?? 'Lihat' }} →</a>@endif
      </div>
    </article>
    @empty
    <p class="col-span-full text-center text-slate-500">Belum ada data untuk ditampilkan.</p>
    @endforelse
  </div>
  @if(!empty($paginate))<div class="mt-8">{{ $cards->links() }}</div>@endif
</section>
@endsection
