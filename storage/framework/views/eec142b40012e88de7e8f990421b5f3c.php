<?php $__env->startSection('title', 'Profil'); ?>
<?php $__env->startSection('content'); ?>
<section class="max-w-5xl mx-auto px-4 py-12 space-y-6">
  <h1 class="text-3xl font-extrabold text-center mb-8">Profil &amp; Sejarah Sekolah</h1>
  <?php if($profil): ?>
  <div class="bg-white rounded-2xl border p-6"><h2 class="font-bold text-brand-900 text-lg mb-3"><i class="fa-solid fa-building-columns text-brand-600 mr-2"></i>Identitas</h2>
    <p class="text-sm"><span class="text-slate-500">Nama:</span> <strong><?php echo e($profil->nama_sekolah); ?></strong></p>
    <p class="text-sm"><span class="text-slate-500">NPSN:</span> <strong><?php echo e($profil->npsn); ?></strong></p>
    <?php if($kontak): ?><p class="text-sm"><span class="text-slate-500">Alamat:</span> <strong><?php echo e($kontak->alamat); ?></strong></p><?php endif; ?></div>
  <?php $__currentLoopData = ['visi'=>['Visi','fa-eye'],'misi'=>['Misi','fa-bullseye'],'sejarah'=>['Sejarah','fa-clock-rotate-left'],'struktur_organisasi'=>['Struktur Organisasi','fa-sitemap']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [$t,$i]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if($profil->$k): ?><div class="bg-white rounded-2xl border p-6"><h2 class="font-bold text-brand-900 text-lg mb-3"><i class="fa-solid <?php echo e($i); ?> text-gold-500 mr-2"></i><?php echo e($t); ?></h2><p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line"><?php echo e($profil->$k); ?></p></div><?php endif; ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  <?php else: ?> <p class="text-center text-slate-500">Profil belum diisi.</p> <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\TUGAS PA\smkyapimbalige\resources\views/guest/profil.blade.php ENDPATH**/ ?>