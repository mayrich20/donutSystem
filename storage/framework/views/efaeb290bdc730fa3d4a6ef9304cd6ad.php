<div class="card border-0 shadow-sm h-100 rounded-4 card-hover">
    <div class="card-body d-flex flex-column p-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <span class="badge donut-badge rounded-pill"><?php echo e($product->category->name ?? 'Donut'); ?></span>
            <?php if($product->is_featured): ?>
                <span class="badge bg-warning text-dark rounded-pill">Featured</span>
            <?php endif; ?>
        </div>
        <h5 class="fw-bold"><?php echo e($product->name); ?></h5>
        <p class="text-muted flex-grow-1"><?php echo e($product->description); ?></p>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <span class="badge rounded-pill price-pill text-dark px-3 py-2">₱<?php echo e(number_format($product->price, 2)); ?></span>
            <div class="d-flex gap-2">
                <a href="<?php echo e(route('products.show', $product)); ?>" class="btn btn-outline-dark btn-sm">View</a>
                <form action="<?php echo e(route('cart.add', $product)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-dark btn-sm">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\donutsystem\resources\views/partials/product-card.blade.php ENDPATH**/ ?>