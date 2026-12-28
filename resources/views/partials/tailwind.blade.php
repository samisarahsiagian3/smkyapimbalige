@if(file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json')))
  @vite(['resources/css/app.css', 'resources/js/app.js'])
@else
  {{-- Cadangan untuk pengembangan bila aset belum di-build. --}}
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config={theme:{extend:{fontFamily:{sans:["Inter","sans-serif"]},colors:{brand:{50:"#eff6ff",100:"#dbeafe",600:"#1d4ed8",700:"#1e40af",800:"#1e3a8a",900:"#172554"},gold:{400:"#fbbf24",500:"#f59e0b",600:"#d97706"}}}}}</script>
@endif
