<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script>tailwind.config={theme:{extend:{fontFamily:{sans:["Inter","sans-serif"]},colors:{brand:{50:"#eff6ff",100:"#dbeafe",600:"#1d4ed8",700:"#1e40af",800:"#1e3a8a",900:"#172554"},gold:{400:"#fbbf24",500:"#f59e0b",600:"#d97706"}}}}}</script>
<title><?php echo $__env->yieldContent('title', 'SMKS YAPIM BALIGE'); ?> | Website Resmi Sekolah</title>
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans">
<?php
  $menu = ['home'=>'Beranda','profil'=>'Profil','fasilitas'=>'Fasilitas','prestasi'=>'Prestasi','ekskul'=>'Ekskul','berita'=>'Berita','pengumuman'=>'Pengumuman','galeri'=>'Galeri','alumni'=>'Alumni','kontak'=>'Kontak'];
?>
<nav class="sticky top-0 z-40 bg-white/95 backdrop-blur shadow-sm border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-4 flex items-center justify-between py-3">
    <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3">
      <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-brand-800 to-brand-600 flex items-center justify-center"><i class="fa-solid fa-graduation-cap text-xl text-gold-400"></i></div>
      <div class="leading-tight"><span class="block font-extrabold text-brand-900">SMKS YAPIM BALIGE</span><span class="block text-[11px] uppercase tracking-wider text-slate-500">Kab. Toba • Sumatera Utara</span></div>
    </a>
    <div class="hidden xl:flex items-center gap-1 text-sm font-medium text-slate-600">
      <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route($r)); ?>" class="px-3 py-2 rounded-lg hover:bg-brand-50 hover:text-brand-700 <?php echo e(request()->routeIs($r.'*') ? 'bg-brand-50 text-brand-700' : ''); ?>"><?php echo e($l); ?></a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="hidden md:flex items-center gap-2">
      <a href="<?php echo e(route('pendaftaran')); ?>" class="px-4 py-2 rounded-xl bg-gold-500 hover:bg-gold-600 text-slate-900 font-semibold text-sm"><i class="fa-solid fa-file-arrow-down mr-1"></i> Pendaftaran</a>
      <?php if(auth()->guard()->check()): ?> <a href="<?php echo e(route('admin.dashboard')); ?>" class="px-4 py-2 rounded-xl bg-brand-800 text-white font-semibold text-sm">Panel Admin</a>
      <?php else: ?> <a href="<?php echo e(route('login')); ?>" class="px-4 py-2 rounded-xl bg-brand-800 hover:bg-brand-900 text-white font-semibold text-sm"><i class="fa-solid fa-right-to-bracket mr-1"></i> Login</a> <?php endif; ?>
    </div>
    <button onclick="document.getElementById('mm').classList.toggle('hidden')" class="xl:hidden p-2.5 rounded-xl bg-slate-100"><i class="fa-solid fa-bars"></i></button>
  </div>
  <div id="mm" class="hidden xl:hidden border-t px-4 pb-4 space-y-1">
    <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route($r)); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium hover:bg-brand-50"><?php echo e($l); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <a href="<?php echo e(route('pendaftaran')); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-semibold bg-gold-500">Pendaftaran Siswa Baru</a>
    <a href="<?php echo e(route('login')); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-semibold bg-brand-800 text-white">Login Admin</a>
  </div>
</nav>

<?php if(session('ok')): ?><div class="max-w-3xl mx-auto mt-4 px-4"><div class="p-3 rounded-xl bg-emerald-100 text-emerald-800 text-sm font-medium"><?php echo e(session('ok')); ?></div></div><?php endif; ?>

<main><?php echo $__env->yieldContent('content'); ?></main>

<footer class="bg-slate-900 text-slate-400 py-8 mt-16 text-sm">
  <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row justify-between gap-3">
    <p>&copy; <?php echo e(date('Y')); ?> <strong class="text-white">SMKS YAPIM BALIGE</strong>. Hak cipta dilindungi.</p>
    <p>Tugas Besar 4231104 – Pengembangan Situs Web (IT Del)</p>
  </div>
</footer>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body></html>
<?php /**PATH C:\xampp\htdocs\TUGAS PA\smkyapimbalige\resources\views/layouts/guest.blade.php ENDPATH**/ ?>