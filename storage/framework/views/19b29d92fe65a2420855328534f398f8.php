
<?php $__env->startSection('title', 'Histori & Umpan Balik'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-head">
    <div>
        <h1>Histori &amp; Umpan Balik</h1>
        <p>Riwayat seluruh aspirasi</p>
    </div>
</div>

<div class="panel" style="min-height:0">
    <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="feedback-row" style="display:flex;gap:16px;align-items:flex-start">
            <?php if($a->foto): ?>
                <div><?php echo $__env->make('partials.foto', ['foto' => $a->foto], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
            <?php endif; ?>
            <div style="flex:1;min-width:0">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <strong><?php echo e($a->judul); ?></strong>
                    <span class="badge <?php echo e($a->status); ?>"><?php echo e(ucfirst($a->status)); ?></span>
                </div>
                <span><?php echo e($a->nama_siswa); ?> · <?php echo e($a->lokasi); ?> · <?php echo e($a->created_at->format('d M Y')); ?></span><br>
                <span><?php echo e($a->umpan_balik ? '💬 ' . $a->umpan_balik : 'Belum ada umpan balik'); ?></span>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p style="color:var(--muted)">Belum ada histori.</p>
    <?php endif; ?>

    <?php echo e($data->links('partials.paginasi')); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\sapras\relog\relog\resources\views/admin/histori.blade.php ENDPATH**/ ?>