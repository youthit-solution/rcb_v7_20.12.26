<?php $__env->startSection('title', $faq->exists ? __('site.admin.edit') . ' — ' . $faq->display_question : __('site.admin.add_faq')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-circle-question apl-title-ico"></i> <?php echo e($faq->exists ? __('site.admin.edit') : __('site.admin.add_faq')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.faqs.index')); ?>"><?php echo e(__('site.admin.faq')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e($faq->exists ? __('site.admin.edit') : __('site.admin.add')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.faqs.index')); ?>" class="apl-tab <?php echo e($faq->exists ? 'active' : ''); ?>">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_faqs')); ?>

        </a>
        <a href="<?php echo e(route('admin.faqs.create')); ?>" class="apl-tab <?php echo e($faq->exists ? '' : 'active'); ?>">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_faq')); ?>

        </a>
    </div>
</div>

<form method="POST" class="apf-card"
      action="<?php echo e($faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($faq->exists): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <h3 class="apf-heading"><i class="fas fa-info-circle apf-heading-ico"></i> <?php echo e(__('site.admin.faq_information')); ?></h3>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.question')); ?> <span class="apf-required">*</span></label>
            <input type="text" name="question" value="<?php echo e(old('question', $faq->question)); ?>" required placeholder="<?php echo e(__('site.admin.question')); ?>">
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.question_bn')); ?></label>
            <input type="text" name="question_bn" value="<?php echo e(old('question_bn', $faq->question_bn)); ?>" placeholder="<?php echo e(__('site.admin.question_bn')); ?>">
        </div>
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.answer')); ?> <span class="apf-required">*</span></label>
            <textarea name="answer" rows="5" required placeholder="<?php echo e(__('site.admin.answer')); ?>"><?php echo e(old('answer', $faq->answer)); ?></textarea>
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.answer_bn')); ?></label>
            <textarea name="answer_bn" rows="5" placeholder="<?php echo e(__('site.admin.answer_bn')); ?>"><?php echo e(old('answer_bn', $faq->answer_bn)); ?></textarea>
        </div>
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.sort_order')); ?></label>
            <input type="number" name="sort_order" value="<?php echo e(old('sort_order', $faq->sort_order ?? 0)); ?>">
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.status')); ?></label>
            <?php echo $__env->make('backend.partials.status-control', [
                'statusName' => 'is_active',
                'statusId' => 'faqStatus',
                'statusActive' => (bool) old('is_active', $faq->is_active ?? true),
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

    <div class="apf-actions">
        <a href="<?php echo e(route('admin.faqs.index')); ?>" class="apf-cancel">
            <i class="fas fa-arrow-left"></i> <?php echo e(__('site.admin.cancel')); ?>

        </a>
        <button type="reset" class="apf-reset">
            <i class="fas fa-undo-alt"></i> <?php echo e(__('site.admin.reset')); ?>

        </button>
        <button type="submit" class="apf-submit">
            <i class="fas fa-save"></i> <?php echo e(__('site.admin.save')); ?>

        </button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\faqs\form.blade.php ENDPATH**/ ?>