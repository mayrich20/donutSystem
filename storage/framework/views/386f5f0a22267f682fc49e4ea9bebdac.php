<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo e(route('home')); ?>">🍩 Donut Delight</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('home')); ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('products.index')); ?>">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('cart.index')); ?>">Cart</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('about')); ?>">About</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('account.index')); ?>">Account</a></li>
                <li class="nav-item"><a class="btn btn-dark btn-sm" href="<?php echo e(route('admin.products.index')); ?>">Admin</a></li>
            </ul>
        </div>
    </div>
</nav>
<?php /**PATH C:\laragon\www\donutsystem\resources\views/partials/navbar.blade.php ENDPATH**/ ?>