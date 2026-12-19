<form method="POST" action="<?php echo e(route('admin.status.toggle', [$statusResource, $statusId])); ?>" class="admin-status-form" data-status-toggle>
    <?php echo csrf_field(); ?>
    <button
        type="submit"
        class="admin-status-switch is-compact <?php echo e($statusActive ? '' : 'is-inactive'); ?>"
        data-active-label="<?php echo e($statusActiveLabel ?? 'Active'); ?>"
        data-inactive-label="<?php echo e($statusInactiveLabel ?? 'Inactive'); ?>"
        aria-pressed="<?php echo e($statusActive ? 'true' : 'false'); ?>"
        aria-label="<?php echo e($statusActive ? ($statusActiveLabel ?? 'Active') : ($statusInactiveLabel ?? 'Inactive')); ?>"
        title="<?php echo e($statusActive ? ($statusActiveLabel ?? 'Active') : ($statusInactiveLabel ?? 'Inactive')); ?>"
    >
        <span class="admin-status-icon"><i class="fas <?php echo e($statusActive ? 'fa-check' : 'fa-xmark'); ?>"></i></span>
        <span class="admin-status-label"><?php echo e($statusActive ? ($statusActiveLabel ?? 'Active') : ($statusInactiveLabel ?? 'Inactive')); ?></span>
        <span class="admin-status-knob" aria-hidden="true"></span>
    </button>
</form>
<?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\partials\status-switch.blade.php ENDPATH**/ ?>