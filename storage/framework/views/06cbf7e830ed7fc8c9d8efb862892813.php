<!DOCTYPE html>
<html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script>tailwind.config={theme:{extend:{fontFamily:{sans:["Inter","sans-serif"]},colors:{brand:{50:"#eff6ff",100:"#dbeafe",600:"#1d4ed8",700:"#1e40af",800:"#1e3a8a",900:"#172554"},gold:{400:"#fbbf24",500:"#f59e0b",600:"#d97706"}}}}}</script>
<title>Login Admin | SMKS Yapim Balige</title></head>
<body class="bg-brand-900 min-h-screen flex items-center justify-center p-4 font-sans">
<form method="POST" action="<?php echo e(route('login.proses')); ?>" class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-sm space-y-4">
  <?php echo csrf_field(); ?>
  <div class="text-center"><div class="w-14 h-14 mx-auto rounded-2xl bg-brand-800 flex items-center justify-center"><i class="fa-solid fa-graduation-cap text-2xl text-gold-400"></i></div>
  <h1 class="text-xl font-extrabold text-brand-900 mt-3">Login Admin</h1><p class="text-sm text-slate-500">SMKS YAPIM BALIGE</p></div>
  <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="p-3 rounded-xl bg-rose-100 text-rose-700 text-sm"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
  <div><label class="block text-xs font-bold uppercase mb-1">Username</label><input name="username" value="<?php echo e(old('username')); ?>" required autofocus class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm"></div>
  <div><label class="block text-xs font-bold uppercase mb-1">Kata Sandi</label><input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm"></div>
  <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> Ingat saya</label>
  <button class="w-full py-3 rounded-xl bg-brand-800 hover:bg-brand-900 text-white font-bold text-sm">Masuk</button>
  <a href="<?php echo e(route('home')); ?>" class="block text-center text-sm text-brand-700 hover:underline">← Kembali ke website</a>
</form></body></html>
<?php /**PATH C:\xampp\htdocs\TUGAS PA\smkyapimbalige\resources\views/auth/login.blade.php ENDPATH**/ ?>
