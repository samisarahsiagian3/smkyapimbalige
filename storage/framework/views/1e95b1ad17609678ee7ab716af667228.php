<?php
  $single = !empty($c['single']);
  $action = $item && !$single ? route('admin.update', [$r, $item->id]) : route('admin.store', $r);
?>

<?php $__env->startSection('title', $c['label']); ?>
<?php $__env->startSection('heading', ($single ? 'Edit ' : ($item ? 'Ubah ' : 'Tambah ')) . $c['label']); ?>
<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e($action); ?>" enctype="multipart/form-data" class="bg-white p-6 rounded-2xl border shadow-sm space-y-4 max-w-3xl">
  <?php echo csrf_field(); ?>
  <?php if($item && !$single): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
  <?php if($errors->any()): ?><div class="p-3 rounded-xl bg-rose-100 text-rose-700 text-sm">Periksa kembali isian Anda:<ul class="list-disc ml-5"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>

  <?php $__currentLoopData = $c['fields']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php $val = old($f['n'], $item->{$f['n']} ?? ($f['d'] ?? '')); $cls = 'w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm'; ?>
    <div>
      <label class="block text-xs font-bold text-slate-600 uppercase mb-1"><?php echo e($f['l']); ?></label>
      <?php switch($f['t']):
        case ('textarea'): ?> <textarea name="<?php echo e($f['n']); ?>" rows="5" class="<?php echo e($cls); ?>"><?php echo e($val); ?></textarea> <?php break; ?>
        <?php case ('select'): ?>
          <select name="<?php echo e($f['n']); ?>" class="<?php echo e($cls); ?>"><?php $__currentLoopData = $f['o']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if((string) $val === (string) $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select> <?php break; ?>
        <?php case ('ekskul'): ?>
          <select name="<?php echo e($f['n']); ?>" class="<?php echo e($cls); ?>"><option value="">— Bukan berita ekskul —</option><?php $__currentLoopData = \App\Models\Ekstrakurikuler::pluck('nama', 'id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if((string) $val === (string) $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select> <?php break; ?>
        <?php case ('image'): ?>
        <?php case ('file'): ?>
          <?php if($item && $item->{$f['n']}): ?><p class="text-xs text-slate-500 mb-1">File saat ini: <a class="text-brand-700 underline" target="_blank" href="<?php echo e(Storage::url($item->{$f['n']})); ?>">lihat</a> (unggah baru untuk mengganti)</p><?php endif; ?>
          <input type="file" name="<?php echo e($f['n']); ?>" <?php if($f['t']==='image'): ?> accept="image/*" <?php endif; ?> class="<?php echo e($cls); ?>"> <?php break; ?>
        <?php case ('date'): ?> <input type="date" name="<?php echo e($f['n']); ?>" value="<?php echo e($val instanceof \Carbon\Carbon ? $val->format('Y-m-d') : $val); ?>" class="<?php echo e($cls); ?>"> <?php break; ?>
        <?php default: ?> <input type="<?php echo e($f['t']); ?>" name="<?php echo e($f['n']); ?>" value="<?php echo e($val); ?>" class="<?php echo e($cls); ?>">
      <?php endswitch; ?>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

  <div class="flex gap-2 pt-2">
    <button class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">Simpan</button>
    <?php if (! ($single)): ?><a href="<?php echo e(route('admin.index', $r)); ?>" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold">Batal</a><?php endif; ?>
  </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\TUGAS PA\smkyapimbalige\resources\views/admin/crud/form.blade.php ENDPATH**/ ?>
