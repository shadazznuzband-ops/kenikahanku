<aside id="sidebar-wrapper">
    <div class="sidebar-brand">
        
        <a href="<?php echo e(url('#')); ?>">Kenikahanku</a>
    </div>
    <div class="sidebar-brand sidebar-brand-sm">
        <a href="<?php echo e(url('#')); ?>" class="small-sidebar-text">
            <img class="navbar-brand-full" src="<?php echo e(asset('image/logo.png')); ?>" width="45px" alt="" />
        </a>
    </div>
    <ul class="sidebar-menu">
        <?php echo $__env->make('layouts.menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </ul>
</aside>
<?php /**PATH C:\wamp64\www\kenikahanku\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>