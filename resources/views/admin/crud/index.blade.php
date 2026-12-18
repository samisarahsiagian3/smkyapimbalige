@extends('layouts.admin')
@section('title', $c['label'])
@section('heading', 'Kelola ' . $c['label'])
@section('content')
<div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
  <div class="p-5 border-b flex items-center justify-between">
    <h3 class="font-bold">Daftar {{ $c['label'] }} <span class="text-xs font-normal text-slate-400">({{ $c['kf'] }})</span></h3>
    @empty($c['readonly'])<a href="{{ route('admin.create', $r) }}" class="px-4 py-2 rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold"><i class="fa-solid fa-plus mr-1"></i> Tambah</a>@endempty
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-sm">
      <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b"><tr>
        <th class="px-4 py-3">#</th>
        @foreach($c['columns'] as $col)<th class="px-4 py-3">{{ str_replace('_', ' ', $col) }}</th>@endforeach
        <th class="px-4 py-3 text-right">Aksi</th></tr></thead>
      <tbody class="divide-y">
        @forelse($items as $it)
        <tr class="hover:bg-slate-50 align-top">
          <td class="px-4 py-3">{{ $items->firstItem() + $loop->index }}</td>
          @foreach($c['columns'] as $col)
            @php $v = $it->$col; @endphp
            <td class="px-4 py-3 max-w-xs">{{ $v instanceof \Carbon\Carbon ? $v->format('d M Y') : ($col === 'disetujui' ? ($v ? 'Ya' : 'Belum') : \Illuminate\Support\Str::limit((string) $v, 160)) }}</td>
          @endforeach
          <td class="px-4 py-3 text-right whitespace-nowrap">
            @empty($c['readonly'])<a href="{{ route('admin.edit', [$r, $it->id]) }}" class="px-3 py-1.5 rounded-lg bg-amber-100 text-amber-800 text-xs font-semibold">Edit</a>@endempty
            <form method="POST" action="{{ route('admin.destroy', [$r, $it->id]) }}" class="inline" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="px-3 py-1.5 rounded-lg bg-rose-100 text-rose-700 text-xs font-semibold">Hapus</button></form>
          </td>
        </tr>
        @empty
        <tr><td colspan="{{ count($c['columns']) + 2 }}" class="px-4 py-8 text-center text-slate-500">Belum ada data.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="p-4">{{ $items->links() }}</div>
</div>
@endsection
