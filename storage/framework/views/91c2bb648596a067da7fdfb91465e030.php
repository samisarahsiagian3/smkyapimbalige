<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script>tailwind.config={theme:{extend:{fontFamily:{sans:["Inter","sans-serif"]},colors:{brand:{50:"#eff6ff",100:"#dbeafe",600:"#1d4ed8",700:"#1e40af",800:"#1e3a8a",900:"#172554"},gold:{400:"#fbbf24",500:"#f59e0b",600:"#d97706"}}}}}</script>
<title><?php echo $__env->yieldContent('title', 'Panel Admin'); ?> | SMKS Yapim Balige</title>
</head>
<body class="bg-slate-100 text-slate-800 antialiased font-sans">
<div class="flex min-h-screen">
  <aside id="sb" class="w-64 bg-slate-900 text-slate-300 shrink-0 fixed inset-y-0 left-0 z-50 -translate-x-full lg:translate-x-0 lg:static transition-transform flex flex-col">
    <div class="p-5 border-b border-slate-800 flex items-center gap-3">
      <div class="w-9 h-9 rounded-lg bg-gold-500 text-slate-900 flex items-center justify-center"><i class="fa-solid fa-shield-halved"></i></div>
      <div class="leading-tight"><span class="block text-sm font-bold text-white">Panel Admin</span><span class="block text-[11px] text-slate-400">SMKS YAPIM BALIGE</span></div>
    </div>
    <nav class="p-3 space-y-1 flex-1 overflow-y-auto text-sm font-medium">
      <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-brand-700 text-white' : 'hover:bg-slate-800 hover:text-white'); ?>"><i class="fa-solid fa-gauge w-5 text-center"></i> Dashboard</a>
      <?php $__currentLoopData = config('crud'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('admin.index', $k)); ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl <?php echo e(request()->route('r') === $k ? 'bg-brand-700 text-white' : 'hover:bg-slate-800 hover:text-white'); ?>"><i class="fa-solid <?php echo e($m['icon']); ?> w-5 text-center"></i> <?php echo e($m['label']); ?></a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>
    <div class="p-4 border-t border-slate-800 space-y-2">
      <a href="<?php echo e(route('home')); ?>" target="_blank" class="block text-center py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-sm"><i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> Lihat Website</a>
      <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="w-full py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-sm"><i class="fa-solid fa-right-from-bracket mr-1"></i> Logout</button></form>
    </div>
  </aside>
  <div class="flex-1 min-w-0 flex flex-col">
    <header class="bg-white border-b px-4 sm:px-6 py-4 flex items-center justify-between sticky top-0 z-30">
      <div class="flex items-center gap-3">
        <button onclick="document.getElementById('sb').classList.toggle('-translate-x-full')" class="lg:hidden p-2 rounded-lg bg-slate-100"><i class="fa-solid fa-bars"></i></button>
        <h1 class="text-lg sm:text-xl font-bold"><?php echo $__env->yieldContent('heading'); ?></h1>
      </div>
      <span class="hidden sm:inline text-xs text-slate-500">Login sebagai <strong class="text-slate-800"><?php echo e(auth()->user()->name); ?></strong></span>
    </header>
    <main class="p-4 sm:p-6 space-y-4">
      <?php if(session('ok')): ?><div class="p-3 rounded-xl bg-emerald-100 text-emerald-800 text-sm font-medium"><?php echo e(session('ok')); ?></div><?php endif; ?>
      <?php echo $__env->yieldContent('content'); ?>
    </main>
  </div>
</div>
</body></html>
<?php /**PATH C:\xampp\htdocs\TUGAS PA\smkyapimbalige\resources\views/layouts/admin.blade.php ENDPATH**/ ?>