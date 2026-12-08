<?php if($paginator->hasPages()): ?>
<nav class="pager">
    <?php if($paginator->onFirstPage()): ?>
        <span class="pg off">‹</span>
    <?php else: ?>
        <a class="pg" href="<?php echo e($paginator->previousPageUrl()); ?>">‹</a>
    <?php endif; ?>

    <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(is_string($element)): ?>
            <span class="pg off"><?php echo e($element); ?></span>
        <?php endif; ?>

        <?php if(is_array($element)): ?>
            <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($page == $paginator->currentPage()): ?>
                    <span class="pg on"><?php echo e($page); ?></span>
                <?php else: ?>
                    <a class="pg" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php if($paginator->hasMorePages()): ?>
        <a class="pg" href="<?php echo e($paginator->nextPageUrl()); ?>">›</a>
    <?php else: ?>
        <span class="pg off">›</span>
    <?php endif; ?>
</nav>
<?php endif; ?><?php /**PATH C:\sapras\relog\relog\resources\views/partials/paginasi.blade.php ENDPATH**/ ?>