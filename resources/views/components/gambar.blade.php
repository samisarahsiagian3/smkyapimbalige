@props(['path' => null, 'src' => null, 'alt' => ''])
@php
  $cadangan = 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 360"><rect width="600" height="360" fill="#dbeafe"/><text x="300" y="188" fill="#1e3a8a" font-family="sans-serif" font-size="26" text-anchor="middle">Gambar belum tersedia</text></svg>');
  $url = $src ?: \App\Support\Media::url($path);
@endphp
<img src="{{ $url ?: $cadangan }}" alt="{{ $alt }}" data-cadangan="{{ $cadangan }}" onerror="this.onerror=null;this.src=this.dataset.cadangan" {{ $attributes }}>
