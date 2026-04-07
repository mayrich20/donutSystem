<?php $__env->startSection('title', 'Home | Donut Delight'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <section class="hero-gradient text-white rounded-5 p-4 p-md-5 mb-5 shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-light text-dark rounded-pill mb-3">Responsive Laravel Donut Ordering Website</span>
                <h1 class="display-5 fw-bold">Fresh donuts, easy ordering, better user experience.</h1>
                <p class="lead">This system follows your PDF guidelines: clean design, responsiveness, organized pages, working cart, checkout, and admin product management.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-light btn-lg">Shop Now</a>
                    <a href="<?php echo e(route('admin.products.index')); ?>" class="btn btn-outline-light btn-lg">Manage Products</a>
                </div>
            </div>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fw-bold mb-0">Featured Donuts</h2>
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-dark">Browse All</a>
        </div>
        <div class="row g-4">
            <?php $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-6 col-lg-4">
                    <?php echo $__env->make('partials.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    <section class="mb-5">
        <h2 class="fw-bold mb-3">Shop by Category</h2>
        <div class="row g-3">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-sm-6 col-lg-3">
                    <a href="<?php echo e(route('products.category', $category)); ?>" class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 h-100 card-hover">
                            <div class="card-body p-4">
                                <h5 class="fw-bold text-dark"><?php echo e($category->name); ?></h5>
                                <p class="text-muted mb-0"><?php echo e($category->products_count); ?> products available</p>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\donutsystem\resources\views/home.blade.php ENDPATH**/ ?>