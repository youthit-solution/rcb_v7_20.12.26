<?php $__env->startSection('title', __('site.admin.contact_page')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-envelope apl-title-ico"></i> <?php echo e(__('site.admin.contact_page')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e(__('site.admin.contact_page')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.pages.contact.edit')); ?>" class="apl-tab active">
            <i class="fas fa-pen-to-square"></i> <?php echo e(__('site.admin.edit')); ?>

        </a>
    </div>
    <div class="apl-tabs-actions">
        <a href="<?php echo e(route('pages.contact')); ?>" target="_blank" class="apl-exportbtn">
            <i class="fas fa-arrow-up-right-from-square"></i> <?php echo e(__('site.admin.view_page')); ?>

        </a>
    </div>
</div>

<form method="POST" action="<?php echo e(route('admin.pages.contact.update')); ?>">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <div class="apf-card">
        <h3 class="apf-heading"><i class="fas fa-location-dot apf-heading-ico"></i> <?php echo e(__('site.contact.location')); ?></h3>
        <div class="apf-hint" style="margin:-12px 0 16px;"><?php echo e(__('site.admin.site_settings_note')); ?> <?php echo e(__('site.admin.page_content_hint')); ?></div>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.contact.location')); ?> (EN)</label>
                <textarea name="contact_location" rows="2"><?php echo e(old('contact_location', $location)); ?></textarea>
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.contact.location')); ?> (BN)</label>
                <textarea name="contact_location_bn" rows="2"><?php echo e(old('contact_location_bn', $locationBn)); ?></textarea>
            </div>
        </div>
    </div>

    <div class="apf-card apf-card-spaced">
        <h3 class="apf-heading"><i class="fas fa-address-book apf-heading-ico"></i> <?php echo e(__('site.admin.contact_details')); ?></h3>

        <div class="apf-row apf-row-3">
            <div class="apf-group">
                <label><?php echo e(__('site.contact.phone')); ?></label>
                <input type="text" name="contact_phone" value="<?php echo e(old('contact_phone', $phone)); ?>">
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.contact.email')); ?></label>
                <input type="email" name="contact_email" value="<?php echo e(old('contact_email', $email)); ?>">
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.contact.whatsapp')); ?></label>
                <input type="url" name="contact_whatsapp" value="<?php echo e(old('contact_whatsapp', $whatsapp)); ?>">
            </div>
        </div>

        <div class="apf-actions">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="apf-cancel">
                <i class="fas fa-arrow-left"></i> <?php echo e(__('site.admin.cancel')); ?>

            </a>
            <button type="reset" class="apf-reset">
                <i class="fas fa-undo-alt"></i> <?php echo e(__('site.admin.reset')); ?>

            </button>
            <button type="submit" class="apf-submit">
                <i class="fas fa-save"></i> <?php echo e(__('site.admin.save')); ?>

            </button>
        </div>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\pages\contact.blade.php ENDPATH**/ ?>