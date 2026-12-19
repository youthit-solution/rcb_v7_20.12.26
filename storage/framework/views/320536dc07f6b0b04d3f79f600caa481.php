<?php $__env->startSection('title', __('site.admin.settings')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-gear apl-title-ico"></i> <?php echo e(__('site.admin.settings')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e(__('site.admin.settings')); ?></li>
        </ol>
    </nav>
</div>

<div class="apf-card">
    <h3 class="apf-heading"><i class="fas fa-database apf-heading-ico"></i> <?php echo e(__('site.admin.database_backup')); ?></h3>
    <div class="apf-hint" style="margin:-12px 0 16px;"><?php echo e(__('site.admin.database_backup_hint')); ?> <?php echo e(__('site.admin.storage_note')); ?></div>
    <div class="apl-tabs-actions">
        <a href="<?php echo e(route('admin.database.export', ['format' => 'sql'])); ?>" class="apl-addbtn">
            <i class="fas fa-download"></i> <?php echo e(__('site.admin.download_sql')); ?>

        </a>
        <a href="<?php echo e(route('admin.database.export', ['format' => 'sqlite'])); ?>" class="apl-exportbtn">
            <i class="fas fa-download"></i> <?php echo e(__('site.admin.download_sqlite')); ?>

        </a>
        <a href="<?php echo e(route('admin.database.export', ['format' => 'zip'])); ?>" class="apl-exportbtn">
            <i class="fas fa-file-archive"></i> Download Full Backup (Database + Files)
        </a>
    </div>

    <hr style="margin:24px 0;border:0;border-top:1px solid #e5e7eb;">
    <h3 class="apf-heading"><i class="fas fa-upload apf-heading-ico"></i> Database Import</h3>
    <form method="POST" action="<?php echo e(route('admin.database.import')); ?>" enctype="multipart/form-data" class="apf-row">
        <?php echo csrf_field(); ?>
        <div class="apf-group">
            <input type="file" name="database_file" accept=".sql,.sqlite,.db,.zip" required>
            <?php $__errorArgs = ['database_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="apf-hint apf-hint-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <button type="submit" class="apl-addbtn"><i class="fas fa-upload"></i> Import Database</button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\settings\form.blade.php ENDPATH**/ ?>