<?php $__env->startSection('title', 'Beranda'); ?>
<?php $__env->startSection('content'); ?>
<section class="bg-brand-900 text-white relative overflow-hidden pt-12 pb-24 lg:pt-20 lg:pb-32" style="background-image:radial-gradient(rgba(255,255,255,.08) 1px,transparent 1px);background-size:24px 24px">
  <div class="max-w-7xl mx-auto px-4 grid lg:grid-cols-12 gap-10 items-center">
    <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
      <span class="inline-block px-3.5 py-1.5 rounded-full bg-white/10 border border-white/20 text-gold-400 text-xs font-semibold"><i class="fa-solid fa-certificate mr-1"></i> Selamat Datang di Website Resmi</span>
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">Mencetak Lulusan Unggul &amp; Kompeten di <span class="text-gold-400"><?php echo e($profil->nama_sekolah ?? 'SMKS YAPIM BALIGE'); ?></span></h1>
      <p class="text-slate-200 max-w-2xl mx-auto lg:mx-0">Pusat informasi resmi sekolah: profil, berita, pengumuman, prestasi, dan pendaftaran siswa baru dalam satu tempat.</p>
      <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
        <a href="<?php echo e(route('pendaftaran')); ?>" class="px-6 py-3.5 rounded-xl bg-gold-500 hover:bg-gold-600 text-slate-900 font-bold text-sm"><i class="fa-solid fa-file-arrow-down mr-1"></i> Formulir Pendaftaran</a>
        <a href="<?php echo e(route('profil')); ?>" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 font-semibold text-sm">Jelajahi Profil</a>
      </div>
    </div>
    <?php if($stat): ?>
    <div class="lg:col-span-5 bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-6">
      <div class="flex justify-between items-center mb-4"><div><h3 class="font-bold text-lg">Komposisi Peserta Didik</h3><p class="text-xs text-blue-200">Data <?php echo e($stat->periode); ?></p></div>
        <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-bold">Total: <?php echo e($stat->jumlah_laki_laki + $stat->jumlah_perempuan); ?> Siswa</span></div>
      <div class="relative h-56"><canvas id="chart"></canvas></div>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php if($stat): ?>
<section class="max-w-7xl mx-auto px-4 -mt-10 relative z-20 grid grid-cols-2 lg:grid-cols-4 gap-4">
  <?php $__currentLoopData = [['fa-users','Total Siswa',$stat->jumlah_laki_laki+$stat->jumlah_perempuan,'bg-blue-100 text-brand-700'],['fa-chalkboard-user','Guru',$stat->jumlah_guru,'bg-amber-100 text-amber-600'],['fa-school','Rombongan Belajar',$stat->jumlah_rombel,'bg-emerald-100 text-emerald-600'],['fa-venus-mars','L / P',$stat->jumlah_laki_laki.' / '.$stat->jumlah_perempuan,'bg-purple-100 text-purple-600']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$i,$l,$v,$c]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="bg-white rounded-2xl p-5 shadow-md border flex items-center gap-4"><div class="w-12 h-12 rounded-xl <?php echo e($c); ?> flex items-center justify-center text-xl"><i class="fa-solid <?php echo e($i); ?>"></i></div><div><p class="text-2xl font-extrabold"><?php echo e($v); ?></p><p class="text-xs text-slate-500"><?php echo e($l); ?></p></div></div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</section>
<?php endif; ?>

<?php
 $blok = fn($t,$r) => '<div class="flex justify-between items-end mb-6"><h2 class="text-2xl font-extrabold">'.$t.'</h2><a href="'.route($r).'" class="text-sm font-bold text-brand-700 hover:underline">Lihat semua →</a></div>';
?>

<section class="max-w-7xl mx-auto px-4 mt-16">
  <?php echo $blok('Berita Terbaru','berita'); ?>

  <div class="grid md:grid-cols-3 gap-6">
    <?php $__empty_1 = true; $__currentLoopData = $berita; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <a href="<?php echo e(route('berita.show',$b)); ?>" class="bg-white rounded-2xl overflow-hidden border shadow-sm hover:shadow-md transition block">
      <img src="<?php echo e(Storage::url($b->gambar)); ?>" onerror="this.src='https://placehold.co/600x360/1e3a8a/ffffff?text=SMKS+YAPIM'" class="w-full h-44 object-cover" alt="">
      <div class="p-5"><span class="text-xs font-semibold text-brand-600"><?php echo e($b->tanggal->translatedFormat('d F Y')); ?></span><h3 class="font-bold mt-1 line-clamp-2"><?php echo e($b->judul); ?></h3></div>
    </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="text-slate-500 text-sm">Belum ada berita.</p> <?php endif; ?>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 mt-16 grid lg:grid-cols-2 gap-10">
  <div><?php echo $blok('Pengumuman','pengumuman'); ?>

    <div class="space-y-3"><?php $__empty_1 = true; $__currentLoopData = $pengumuman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="bg-white rounded-xl border p-4"><span class="text-xs text-slate-500"><?php echo e($p->tanggal->translatedFormat('d F Y')); ?></span><h3 class="font-bold"><?php echo e($p->judul); ?></h3></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="text-sm text-slate-500">Belum ada pengumuman.</p><?php endif; ?></div></div>
  <div><?php echo $blok('Prestasi','prestasi'); ?>

    <div class="space-y-3"><?php $__empty_1 = true; $__currentLoopData = $prestasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="bg-white rounded-xl border p-4 flex gap-3 items-center"><i class="fa-solid fa-trophy text-gold-500 text-xl"></i><div><h3 class="font-bold text-sm"><?php echo e($p->judul); ?></h3><span class="text-xs text-slate-500"><?php echo e($p->tingkat); ?> • <?php echo e($p->tahun); ?></span></div></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="text-sm text-slate-500">Belum ada prestasi.</p><?php endif; ?></div></div>
</section>

<section class="max-w-7xl mx-auto px-4 mt-16">
  <?php echo $blok('Ekstrakurikuler','ekskul'); ?>

  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4"><?php $__currentLoopData = $ekskul; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="bg-white rounded-2xl border p-5 text-center"><div class="w-12 h-12 mx-auto rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center text-xl mb-2"><i class="fa-solid <?php echo e($e->icon); ?>"></i></div><h3 class="font-bold text-sm"><?php echo e($e->nama); ?></h3><p class="text-xs text-slate-500"><?php echo e($e->jadwal); ?></p></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
</section>
<?php $__env->stopSection(); ?>

<?php if($stat): ?>
<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chart'),{type:'doughnut',data:{labels:['Laki-laki (<?php echo e($stat->jumlah_laki_laki); ?>)','Perempuan (<?php echo e($stat->jumlah_perempuan); ?>)'],datasets:[{data:[<?php echo e($stat->jumlah_laki_laki); ?>,<?php echo e($stat->jumlah_perempuan); ?>],backgroundColor:['#60a5fa','#fbbf24'],borderColor:'#1e3a8a',borderWidth:3}]},options:{responsive:true,maintainAspectRatio:false,cutout:'62%',plugins:{legend:{position:'bottom',labels:{color:'#e2e8f0'}}}}});
</script>
<?php $__env->stopPush(); ?>
<?php endif; ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\TUGAS PA\smkyapimbalige\resources\views/guest/home.blade.php ENDPATH**/ ?>