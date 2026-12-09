<?php $__env->startSection('content'); ?>
    <h1 class="mb-1 text-xl font-semibold">Área Reservada</h1>
    <p class="mb-5 text-sm text-slate-500">Entre com o email e a palavra-passe fornecidos pelo clube.</p>
    <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-4">
        <?php echo csrf_field(); ?>
        <div><label class="label" for="email">Email</label><input class="input" id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required autofocus autocomplete="username"></div>
        <div><label class="label" for="password">Palavra-passe</label><input class="input" id="password" name="password" type="password" required autocomplete="current-password"></div>
        <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" class="rounded"> Manter sessão iniciada</label>
        <button class="btn-primary w-full">Entrar</button>
    </form>
    <a href="<?php echo e(route('password.request')); ?>" class="mt-4 block text-center text-sm text-brand-600 hover:underline">Esqueci-me da palavra-passe</a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', ['title' => 'Entrar'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/auth/login.blade.php ENDPATH**/ ?>