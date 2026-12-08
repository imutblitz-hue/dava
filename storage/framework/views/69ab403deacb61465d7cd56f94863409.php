<?php if($foto): ?>
    <a href="<?php echo e(asset('storage/' . $foto)); ?>" target="_blank">
        <img class="thumb" src="<?php echo e(asset('storage/' . $foto)); ?>" alt="Foto aspirasi">
    </a>
<?php else: ?>
    <span style="color:var(--muted)">-</span>
<?php endif; ?><?php /**PATH C:\sapras\relog\relog\resources\views/partials/foto.blade.php ENDPATH**/ ?>