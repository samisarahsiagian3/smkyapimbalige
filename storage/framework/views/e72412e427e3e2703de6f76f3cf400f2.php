<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>
<section class="max-w-7xl mx-auto px-4 py-12">
  <div class="text-center max-w-2xl mx-auto mb-8"><h1 class="text-3xl font-extrabold"><?php echo e($title); ?></h1><p class="text-slate-600 mt-2 text-sm"><?php echo e($subtitle); ?></p></div>
  <?php if(!empty($search)): ?>
  <form method="GET" class="max-w-xl mx-auto mb-8 flex gap-2">
    <input name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari berita berdasarkan judul..." class="flex-1 px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
    <button class="px-5 rounded-xl bg-brand-800 text-white text-sm font-semibold"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
  </form>
  <?php endif; ?>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php $__empty_1 = true; $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <article class="bg-white rounded-2xl border shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
      <?php if(!empty($c['image'])): ?><img src="<?php echo e($c['image']); ?>" onerror="this.src='https://placehold.co/600x360/1e3a8a/ffffff?text=SMKS+YAPIM'" alt="<?php echo e($c['title']); ?>" class="w-full h-44 object-cover"><?php endif; ?>
      <div class="p-5 flex-1 flex flex-col">
        <?php if(!empty($c['icon']) && empty($c['image'])): ?><div class="w-11 h-11 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center text-lg mb-3"><i class="fa-solid <?php echo e($c['icon']); ?>"></i></div><?php endif; ?>
        <?php if(!empty($c['badge'])): ?><span class="self-start px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold mb-2"><?php echo e($c['badge']); ?></span><?php endif; ?>
        <?php if(!empty($c['meta'])): ?><span class="text-xs font-semibold text-brand-600"><?php echo e($c['meta']); ?></span><?php endif; ?>
        <h3 class="font-bold leading-snug"><?php echo e($c['title']); ?></h3>
        <?php if(!empty($c['text'])): ?><p class="text-sm text-slate-600 mt-2 flex-1 whitespace-pre-line"><?php echo e($c['text']); ?></p><?php endif; ?>
        <?php if(!empty($c['url'])): ?><a href="<?php echo e($c['url']); ?>" class="mt-4 text-sm font-bold text-brand-700 hover:text-brand-900"><?php echo e($c['link'] ?? 'Lihat'); ?> →</a><?php endif; ?>
      </div>
    </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p class="col-span-full text-center text-slate-500">Belum ada data untuk ditampilkan.</p>
    <?php endif; ?>
  </div>
  <?php if(!empty($paginate)): ?><div class="mt-8"><?php echo e($cards->links()); ?></div><?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\TUGAS PA\smkyapimbalige\resources\views/guest/cards.blade.php ENDPATH**/ ?>