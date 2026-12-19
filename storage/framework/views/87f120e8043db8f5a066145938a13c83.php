<?php $__env->startSection('title', __('site.admin.add_scoreboard')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-chart-line apl-title-ico"></i> <?php echo e(__('site.admin.add_scoreboard')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.scoreboards.index')); ?>"><?php echo e(__('site.admin.scoreboard')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e(__('site.admin.add_scoreboard')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.scoreboards.index')); ?>" class="apl-tab">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_scoreboards')); ?>

        </a>
        <a href="<?php echo e(route('admin.scoreboards.create')); ?>" class="apl-tab active">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_scoreboard')); ?>

        </a>
    </div>
    <a href="<?php echo e(route('admin.scoreboards.create')); ?>" class="apl-addbtn">
        <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_scoreboard')); ?>

    </a>
</div>

<div class="apf-card">
    <div class="apf-heading"><?php echo e(__('site.admin.scoreboard_information')); ?></div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.match')); ?> <span class="apf-required">*</span></label>
            <select id="scbMatch" required>
                <option value=""><?php echo e(__('site.admin.select_match')); ?></option>
                <?php $__currentLoopData = $matches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($match['id']); ?>"><?php echo e($match['label']); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <p class="apf-hint"><?php echo e(__('site.admin.scoreboard_continue_hint')); ?></p>
        </div>
    </div>

    <div class="apf-actions">
        <a href="<?php echo e(route('admin.scoreboards.index')); ?>" class="apf-cancel">
            <i class="fas fa-arrow-left"></i> <?php echo e(__('site.admin.cancel')); ?>

        </a>
        <button type="button" class="apf-submit" id="scbContinue">
            <i class="fas fa-arrow-right"></i> <?php echo e(__('site.admin.squad_continue')); ?>

        </button>
    </div>
</div>

<script>
(function () {
    var select = document.getElementById('scbMatch');
    var btn = document.getElementById('scbContinue');

    btn?.addEventListener('click', function () {
        if (!select.value) {
            select.focus();
            return;
        }
        window.location.href = '<?php echo e(url('admin/scoreboards')); ?>/' + select.value + '/edit';
    });

    select?.addEventListener('change', function () {
        if (select.value) {
            window.location.href = '<?php echo e(url('admin/scoreboards')); ?>/' + select.value + '/edit';
        }
    });
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\scoreboards\create.blade.php ENDPATH**/ ?>