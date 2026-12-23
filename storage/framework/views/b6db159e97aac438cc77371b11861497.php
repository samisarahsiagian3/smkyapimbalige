<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('heading', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
  <?php $__currentLoopData = $stat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l => [$n, $i, $c]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="bg-white p-5 rounded-2xl border shadow-sm"><div class="flex items-center justify-between"><p class="text-xs font-semibold text-slate-500"><?php echo e($l); ?></p><i class="fa-solid <?php echo e($i); ?> <?php echo e($c); ?>"></i></div><p class="text-3xl font-extrabold <?php echo e($c); ?> mt-1"><?php echo e($n); ?></p></div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="bg-white p-6 rounded-2xl border shadow-sm">
  <h3 class="font-bold">Selamat datang, <?php echo e(auth()->user()->name); ?></h3>
  <p class="text-sm text-slate-600 mt-1">Gunakan menu di samping untuk mengelola konten website sekolah. Hanya data yang sudah Anda simpan di sini yang tampil kepada pengunjung.</p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\TUGAS PA\smkyapimbalige\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>