<div class="admin-status-field">
    <input
        type="checkbox"
        name="<?php echo e($statusName); ?>"
        value="1"
        id="<?php echo e($statusId); ?>"
        class="admin-status-field-input"
        role="switch"
        aria-checked="<?php echo e($statusActive ? 'true' : 'false'); ?>"
        <?php if($statusActive): echo 'checked'; endif; ?>
        data-active-label="Active"
        data-inactive-label="Inactive"
    >
    <label for="<?php echo e($statusId); ?>" class="admin-status-switch <?php echo e($statusActive ? '' : 'is-inactive'); ?>">
        <span class="admin-status-icon" data-status-icon>
            <i class="fas <?php echo e($statusActive ? 'fa-check' : 'fa-xmark'); ?>"></i>
        </span>
        <span class="admin-status-label" data-status-label><?php echo e($statusActive ? 'Active' : 'Inactive'); ?></span>
        <span class="admin-status-knob" aria-hidden="true"></span>
    </label>
</div>
<?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\partials\status-control.blade.php ENDPATH**/ ?>