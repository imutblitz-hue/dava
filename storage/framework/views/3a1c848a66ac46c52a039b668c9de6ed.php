
<?php $__env->startSection('title', 'Kategori'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-head">
    <div>
        <h1>Kategori</h1>
        <p>Kelola kategori aspirasi</p>
    </div>
</div>

<div class="panel" style="max-width:560px;min-height:0;margin-bottom:22px">
    <form method="POST" action="<?php echo e(route('admin.kategori.store')); ?>" style="display:flex;gap:10px">
        <?php echo csrf_field(); ?>
        <input class="inp" name="nama" required placeholder="Nama kategori baru">
        <button class="btn-sm" style="padding:0 20px">Tambah</button>
    </form>
    <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="err"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="panel" style="max-width:560px;min-height:0">
    <?php $__empty_1 = true; $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="list-row">
            <span>🏷️ <?php echo e($k->nama); ?> <small style="color:var(--muted)">(<?php echo e($k->aspirasis_count); ?> aspirasi)</small></span>
            <form method="POST" action="<?php echo e(route('admin.kategori.destroy', $k)); ?>" onsubmit="return confirm('Hapus kategori ini?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button class="btn-sm btn-red">Hapus</button>
            </form>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p style="color:var(--muted)">Belum ada kategori.</p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\sapras\relog\relog\resources\views/admin/kategori.blade.php ENDPATH**/ ?>