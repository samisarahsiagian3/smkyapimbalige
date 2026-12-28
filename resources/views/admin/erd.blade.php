@extends('layouts.admin')
@section('title', 'ERD')
@section('heading', 'Entity Relationship Diagram')
@section('content')
<div class="bg-white p-4 rounded-2xl border shadow-sm overflow-auto">
  <pre class="mermaid min-w-[900px]">{{ $erd }}</pre>
</div>
<details class="bg-white p-4 rounded-2xl border text-sm">
  <summary class="font-bold cursor-pointer">Kode Mermaid</summary>
  <pre class="mt-3 text-xs overflow-auto">{{ $erd }}</pre>
</details>
<script type="module">
  import mermaid from 'https://cdn.jsdelivr.net/npm/mermaid@11.4.1/dist/mermaid.esm.min.mjs';
  mermaid.initialize({ startOnLoad: true, maxTextSize: 100000 });
</script>
@endsection
