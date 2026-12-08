
<?php $__env->startSection('title', 'Buat Aspirasi Baru'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-head">
    <div>
        <h1>Buat Aspirasi Baru</h1>
        <p>Laporkan kerusakan atau kebutuhan sarana sekolah</p>
    </div>
</div>

<div class="panel" style="max-width:700px;min-height:0">
    <form method="POST" action="<?php echo e(route('siswa.store')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

        <div class="fg">
            <div>
                <label>Lokasi</label>
                <input class="inp" name="lokasi" value="<?php echo e(old('lokasi')); ?>" required placeholder="Contoh: Ruang Kelas XII RPL 1">
                <?php $__errorArgs = ['lokasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="err"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div>
                <label>Kategori</label>
                <select class="inp" name="kategori_id" required>
                    <?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($k->id); ?>" <?php if(old('kategori_id') == $k->id): echo 'selected'; endif; ?>><?php echo e($k->nama); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['kategori_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="err"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        <label>Judul aspirasi</label>
        <input class="inp" name="judul" value="<?php echo e(old('judul')); ?>" required placeholder="Contoh: Proyektor tidak menyala">
        <?php $__errorArgs = ['judul'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="err"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Deskripsi</label>
        <textarea class="inp" name="deskripsi" rows="4" placeholder="Jelaskan kondisi sarana..."><?php echo e(old('deskripsi')); ?></textarea>

        <label>Foto yang diadukan</label>
        <input class="inp" type="file" name="foto" id="foto" accept="image/*" required>
        <div class="hint">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
        <img id="preview" class="preview" alt="Pratinjau foto">
        <?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="err"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <button class="btn-primary" style="margin-top:20px">Kirim aspirasi</button>
    </form>
</div>

<script>
    document.getElementById('foto').addEventListener('change', function () {
        const img = document.getElementById('preview');
        const file = this.files[0];
        if (file) {
            img.src = URL.createObjectURL(file);
            img.style.display = 'block';
        } else {
            img.style.display = 'none';
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\sapras\relog\relog\resources\views/siswa/buat.blade.php ENDPATH**/ ?>