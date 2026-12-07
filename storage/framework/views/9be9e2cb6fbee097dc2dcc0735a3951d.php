<nav class="pc-nav" x-data="{open:false}">
<div class="pc-wrap"><div class="pc-nav-inner">
<a class="pc-logo" href="<?php echo e(route('dashboard')); ?>">🐾 Pet<span>Care</span></a>
<div class="pc-links">
<a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard')?'active':''); ?>">Главная</a>
<a href="<?php echo e(route('pets.index')); ?>" class="<?php echo e(request()->routeIs('pets.*')?'active':''); ?>">Мои питомцы</a>
<a href="<?php echo e(route('breeds.index')); ?>" class="<?php echo e(request()->routeIs('breeds.*')?'active':''); ?>">Породы</a>
<a href="<?php echo e(route('articles.index')); ?>" class="<?php echo e(request()->routeIs('articles.*')?'active':''); ?>">Статьи</a>
<?php if(auth()->guard()->check()): ?><a href="<?php echo e(route('tickets.index')); ?>" class="<?php echo e(request()->routeIs('tickets.*')?'active':''); ?>">Поддержка</a>
<?php if(auth()->user()->role === 'admin'): ?><a href="<?php echo e(route('admin.dashboard')); ?>">Админка</a><?php endif; ?>
<a href="<?php echo e(route('profile.edit')); ?>" class="pc-outline"><?php echo e(Auth::user()->name); ?></a>
<form action="<?php echo e(route('logout')); ?>" method="POST"><?php echo csrf_field(); ?> <button type="submit">Выйти</button></form>
<?php else: ?><a href="<?php echo e(route('login')); ?>">Войти</a><a href="<?php echo e(route('register')); ?>" class="pc-button">Регистрация</a><?php endif; ?>
</div></div></div>
</nav>
<?php /**PATH C:\xampp\htdocs\PetCare\resources\views/layouts/navigation.blade.php ENDPATH**/ ?>