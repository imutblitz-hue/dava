
<?php $__env->startSection('title', 'Dashboard Siswa'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-head">
    <div>
        <h1>Dashboard Saya</h1>
        <p>Pantau aspirasi yang sudah kamu ajukan</p>
    </div>
    <a href="<?php echo e(route('siswa.buat')); ?>" class="btn-primary">+ Buat Aspirasi Baru</a>
</div>

<div class="stats">
    <div class="stat menunggu">
        <div><div class="num"><?php echo e($stat['menunggu']); ?></div><div class="lbl">Menunggu</div></div>
        <div class="ico">⏳</div>
    </div>
    <div class="stat proses">
        <div><div class="num"><?php echo e($stat['proses']); ?></div><div class="lbl">Proses</div></div>
        <div class="ico">🔧</div>
    </div>
    <div class="stat selesai">
        <div><div class="num"><?php echo e($stat['selesai']); ?></div><div class="lbl">Selesai</div></div>
        <div class="ico">✅</div>
    </div>
</div>

<div class="panels">
    <div class="panel">
        <h3>Aspirasi yang Pernah Diajukan</h3>
        <?php $__empty_1 = true; $__currentLoopData = $aspirasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="list-row">
                <span><?php echo e($a->judul); ?></span>
                <span class="badge <?php echo e($a->status); ?>"><?php echo e(ucfirst($a->status)); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p style="color:var(--muted)">Belum ada aspirasi.</p>
        <?php endif; ?>
    </div>

    <div class="panel">
        <h3>Umpan Balik Terbaru</h3>
        <?php $__empty_1 = true; $__currentLoopData = $umpanBalik; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="feedback-row">
                <strong><?php echo e($u->judul); ?></strong>
                <span><?php echo e($u->umpan_balik); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p style="color:var(--muted)">Belum ada umpan balik.</p>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\sapras\relog\relog\resources\views/siswa/dashboard.blade.php ENDPATH**/ ?>