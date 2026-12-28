<?php $__env->startSection('title', $c['label']); ?>
<?php $__env->startSection('heading', 'Kelola ' . $c['label']); ?>
<?php $__env->startSection('content'); ?>
<div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
  <div class="p-5 border-b flex items-center justify-between">
    <h3 class="font-bold">Daftar <?php echo e($c['label']); ?> <span class="text-xs font-normal text-slate-400">(<?php echo e($c['kf']); ?>)</span></h3>
    <?php if(empty($c['readonly'])): ?><a href="<?php echo e(route('admin.create', $r)); ?>" class="px-4 py-2 rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold"><i class="fa-solid fa-plus mr-1"></i> Tambah</a><?php endif; ?>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-sm">
      <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b"><tr>
        <th class="px-4 py-3">#</th>
        <?php $__currentLoopData = $c['columns']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th class="px-4 py-3"><?php echo e(str_replace('_', ' ', $col)); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <th class="px-4 py-3 text-right">Aksi</th></tr></thead>
      <tbody class="divide-y">
        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr class="hover:bg-slate-50 align-top">
          <td class="px-4 py-3"><?php echo e($items->firstItem() + $loop->index); ?></td>
          <?php $__currentLoopData = $c['columns']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $v = $it->$col; ?>
            <td class="px-4 py-3 max-w-xs"><?php echo e($v instanceof \Carbon\Carbon ? $v->format('d M Y') : ($col === 'disetujui' ? ($v ? 'Ya' : 'Belum') : \Illuminate\Support\Str::limit((string) $v, 160))); ?></td>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <td class="px-4 py-3 text-right whitespace-nowrap">
            <?php if(empty($c['readonly'])): ?><a href="<?php echo e(route('admin.edit', [$r, $it->id])); ?>" class="px-3 py-1.5 rounded-lg bg-amber-100 text-amber-800 text-xs font-semibold">Edit</a><?php endif; ?>
            <form method="POST" action="<?php echo e(route('admin.destroy', [$r, $it->id])); ?>" class="inline" onsubmit="return confirm('Hapus data ini?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="px-3 py-1.5 rounded-lg bg-rose-100 text-rose-700 text-xs font-semibold">Hapus</button></form>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="<?php echo e(count($c['columns']) + 2); ?>" class="px-4 py-8 text-center text-slate-500">Belum ada data.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="p-4"><?php echo e($items->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\TUGAS PA\smkyapimbalige\resources\views/admin/crud/index.blade.php ENDPATH**/ ?>