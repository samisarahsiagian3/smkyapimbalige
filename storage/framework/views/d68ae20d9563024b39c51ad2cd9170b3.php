<?php $__env->startSection('title', $b->judul); ?>
<?php $__env->startSection('content'); ?>
<article class="max-w-3xl mx-auto px-4 py-12">
  <a href="<?php echo e(route('berita')); ?>" class="text-sm text-brand-700 hover:underline">← Semua berita</a>
  <h1 class="text-3xl font-extrabold mt-3"><?php echo e($b->judul); ?></h1>
  <p class="text-sm text-slate-500 mt-1"><i class="fa-regular fa-calendar mr-1"></i><?php echo e($b->tanggal->translatedFormat('d F Y')); ?></p>
  <img src="<?php echo e(Storage::url($b->gambar)); ?>" onerror="this.src='https://placehold.co/900x500/1e3a8a/ffffff?text=SMKS+YAPIM'" class="w-full rounded-2xl my-6 object-cover max-h-[420px]" alt="<?php echo e($b->judul); ?>">
  <div class="text-slate-700 leading-relaxed whitespace-pre-line"><?php echo e($b->isi); ?></div>
  <?php if($lain->count()): ?><h2 class="font-bold text-lg mt-12 mb-3">Berita Lainnya</h2>
  <ul class="space-y-2"><?php $__currentLoopData = $lain; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><a class="text-brand-700 hover:underline" href="<?php echo e(route('berita.show',$l)); ?>"><?php echo e($l->judul); ?></a></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul><?php endif; ?>
</article>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\TUGAS PA\smkyapimbalige\resources\views/guest/berita-show.blade.php ENDPATH**/ ?>