<?php $__env->startSection('title', 'Pendaftaran'); ?>
<?php $__env->startSection('content'); ?>
<section class="max-w-3xl mx-auto px-4 py-12">
  <h1 class="text-3xl font-extrabold text-center">Pendaftaran Siswa Baru</h1>
  <div class="bg-brand-900 text-white rounded-2xl p-8 mt-8 text-center">
    <i class="fa-solid fa-file-pdf text-5xl text-gold-400"></i>
    <?php if($f): ?>
      <h2 class="text-xl font-bold mt-3"><?php echo e($f->judul); ?></h2>
      <a href="<?php echo e($url); ?>" download class="inline-block mt-5 px-6 py-3 rounded-xl bg-gold-500 hover:bg-gold-600 text-slate-900 font-bold"><i class="fa-solid fa-download mr-1"></i> Unduh Formulir (PDF)</a>
      <p class="text-xs text-blue-200 mt-3">Terakhir diperbarui <?php echo e($f->updated_at->translatedFormat('d F Y')); ?></p>
    <?php else: ?> <p class="mt-3">Formulir belum tersedia. Silakan hubungi sekolah.</p> <?php endif; ?>
  </div>
  <div class="bg-white border rounded-2xl p-6 mt-6">
    <h3 class="font-bold mb-3"><i class="fa-solid fa-list-check text-brand-600 mr-2"></i>Petunjuk</h3>
    <ol class="list-decimal ml-5 text-sm space-y-1.5 text-slate-700">
      <li>Unduh formulir pendaftaran dalam format PDF.</li>
      <li><strong>Isi formulir secara manual</strong> (tulis tangan) dengan data yang benar.</li>
      <li><strong>Cetak</strong> formulir yang telah diisi.</li>
      <li>Serahkan formulir cetak kepada pihak sekolah sesuai prosedur sekolah.</li>
    </ol>
    <?php if($f && $f->petunjuk): ?><p class="mt-4 pt-4 border-t text-sm text-slate-600 whitespace-pre-line"><?php echo e($f->petunjuk); ?></p><?php endif; ?>
    <p class="mt-4 text-xs text-slate-500">Catatan: data yang Anda tulis pada formulir tidak dikirim atau disimpan otomatis oleh website ini.</p>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\TUGAS PA\smkyapimbalige\resources\views/guest/pendaftaran.blade.php ENDPATH**/ ?>