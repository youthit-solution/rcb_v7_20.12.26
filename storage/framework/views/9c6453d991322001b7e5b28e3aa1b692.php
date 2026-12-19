<?php $__env->startSection('title', $user->exists && (int) $user->id === (int) $actorId ? __('site.admin.user_settings') : ($user->exists ? __('site.admin.edit') . ' — ' . $user->name : __('site.admin.add_user'))); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-user apl-title-ico"></i> <?php echo e($user->exists && (int) $user->id === (int) $actorId ? __('site.admin.user_settings') : ($user->exists ? __('site.admin.edit') : __('site.admin.add_user'))); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.users.index')); ?>"><?php echo e(__('site.admin.users')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e($user->exists && (int) $user->id === (int) $actorId ? __('site.admin.user_settings') : ($user->exists ? __('site.admin.edit') : __('site.admin.add_user'))); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.users.index')); ?>" class="apl-tab <?php echo e($user->exists ? 'active' : ''); ?>">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_users')); ?>

        </a>
        <?php if($canCreateUsers): ?>
            <a href="<?php echo e(route('admin.users.create')); ?>" class="apl-tab <?php echo e($user->exists ? '' : 'active'); ?>">
                <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_user')); ?>

            </a>
        <?php endif; ?>
    </div>
</div>

<form method="POST" enctype="multipart/form-data" onreset="setTimeout(refreshPermissionState, 0)"
      action="<?php echo e($user->exists ? route('admin.users.update', $user) : route('admin.users.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($user->exists): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <div class="apf-card">
        <h3 class="apf-heading"><i class="fas fa-id-card apf-heading-ico"></i> <?php echo e(__('site.admin.account_information')); ?></h3>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.avatar')); ?></label>
                <div class="apf-upload">
                    <div class="apf-upload-btn-wrap">
                        <div class="apf-upload-btn">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span><?php echo e(__('site.admin.choose_image')); ?></span>
                        </div>
                        <input type="file" name="avatar" id="avatar" accept="image/*" onchange="previewImage(event)">
                    </div>
                    <div class="apf-preview-wrap">
                        <img id="avatarPreview" src="<?php echo e($user->avatar ? asset($user->avatar) : asset('images/favicon.png')); ?>" alt="Preview" class="apf-preview apf-preview-round">
                    </div>
                </div>
                <div class="apf-file-name" id="avatarFileName"></div>
            </div>

            <div class="apf-group">
                <label><?php echo e(__('site.admin.name')); ?> <span class="apf-required">*</span></label>
                <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" required placeholder="<?php echo e(__('site.admin.enter_full_name')); ?>">
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.email')); ?> <span class="apf-required">*</span></label>
                <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" required placeholder="Enter email address">
            </div>
        </div>

        <div class="apf-row">
            <?php if($user->exists && $user->id == $actorId): ?>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.old_password')); ?></label>
                <div class="apf-pw-wrap">
                    <input type="password" name="old_password" id="oldPassword" placeholder="<?php echo e(__('site.admin.old_password')); ?>" autocomplete="current-password">
                    <button type="button" class="apf-pw-toggle" onclick="togglePassword('oldPassword', this)"><i class="fas fa-eye"></i></button>
                </div>
                <div class="apf-hint"><?php echo e(__('site.admin.old_password_hint')); ?></div>
            </div>
            <?php endif; ?>
            <?php if($user->exists): ?>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.new_password')); ?></label>
                <div class="apf-pw-wrap">
                    <input type="password" name="password" id="newPassword" placeholder="<?php echo e(__('site.admin.new_password')); ?>" autocomplete="new-password">
                    <button type="button" class="apf-pw-toggle" onclick="togglePassword('newPassword', this)"><i class="fas fa-eye"></i></button>
                </div>
                <div class="apf-hint"><?php echo e(__('site.admin.leave_blank')); ?></div>
            </div>
            <?php else: ?>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.password')); ?> <span class="apf-required">*</span></label>
                <div class="apf-pw-wrap">
                    <input type="password" name="password" id="newPassword" placeholder="min 6 characters" required autocomplete="new-password">
                    <button type="button" class="apf-pw-toggle" onclick="togglePassword('newPassword', this)"><i class="fas fa-eye"></i></button>
                </div>
            </div>
            <?php endif; ?>
            <?php if($canManageAccess): ?>
                <div class="apf-group">
                    <label><?php echo e(__('site.admin.role')); ?> <span class="apf-required">*</span></label>
                    <select name="role_id" id="userRole" required>
                        <option value="">-- <?php echo e(__('site.admin.select_role')); ?> --</option>
                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($role->id); ?>" <?php if(old('role_id', $user->role_id) == $role->id): echo 'selected'; endif; ?>><?php echo e($role->display_name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <div class="apf-hint"><?php echo e(__('site.admin.user_permissions_hint')); ?></div>
                </div>
            <?php endif; ?>
            <?php if($canAssignManager): ?>
                <div class="apf-group">
                    <label>Managed by</label>
                    <select name="manager_id" id="userManager">
                        <option value="">No manager</option>
                        <?php $__currentLoopData = $managers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manager): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($manager->id); ?>"
                                    data-level="<?php echo e($manager->hierarchyLevel()); ?>"
                                    <?php if((string) old('manager_id', $user->exists ? $user->manager_id : $actorId) === (string) $manager->id): echo 'selected'; endif; ?>>
                                <?php echo e($manager->name); ?> — <?php echo e($manager->role?->display_name ?? '—'); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            <?php endif; ?>
        </div>

        <?php if($canManageAccess): ?>
            <div class="apf-row">
                <div class="apf-group">
                    <label><?php echo e(__('site.admin.status')); ?></label>
                    <?php echo $__env->make('backend.partials.status-control', [
                        'statusName' => 'is_active',
                        'statusId' => 'userStatus',
                        'statusActive' => (bool) old('is_active', $user->is_active ?? true),
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php if($canManageAccess): ?>
        <div class="apf-card apf-card-spaced">
            <h3 class="apf-heading"><i class="fas fa-user-shield apf-heading-ico"></i> <?php echo e(__('site.admin.user_permissions')); ?></h3>

            <div class="apf-perm-toolbar">
                <span class="apf-perm-counter"><b id="permCount"><?php echo e(count($selectedPermissions)); ?></b> <?php echo e(__('site.admin.selected_count')); ?></span>
                <div class="apf-perm-actions">
                    <button type="button" class="apf-perm-btn" onclick="setAllPermissions(true)">
                        <i class="fas fa-check-double"></i> <?php echo e(__('site.admin.select_all')); ?>

                    </button>
                    <button type="button" class="apf-perm-btn" onclick="setAllPermissions(false)">
                        <i class="fas fa-xmark"></i> <?php echo e(__('site.admin.clear_all')); ?>

                    </button>
                </div>
            </div>

            <p class="apf-perm-empty-msg" id="permEmptyMsg"><?php echo e(__('site.admin.permissions_none')); ?></p>
            <div class="apf-group" style="max-width:520px;margin-bottom:16px;">
                <label>Add permission</label>
                <select id="permissionPicker">
                    <option value="">Select a permission to add</option>
                    <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($permission->id); ?>"><?php echo e($permission->display_name); ?> — <?php echo e($permission->slug); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <?php $__currentLoopData = $permissionGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php ($groupSelected = $group['permissions']->filter(fn ($permission) => in_array($permission->id, old('permissions', $selectedPermissions)))->count()); ?>
                <div class="apf-perm-group" data-perm-group>
                    <div class="apf-perm-group-head">
                        <span class="apf-perm-group-ico"><i class="<?php echo e($group['icon']); ?>"></i></span>
                        <span class="apf-perm-group-title"><?php echo e($group['title']); ?></span>
                        <span class="apf-perm-group-count"><b data-group-count><?php echo e($groupSelected); ?></b>/<?php echo e($group['permissions']->count()); ?></span>
                    </div>
                    <div class="apf-perm-grid">
                        <?php $__currentLoopData = $group['permissions']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php ($isChecked = in_array($permission->id, old('permissions', $selectedPermissions))); ?>
                            <label class="<?php echo \Illuminate\Support\Arr::toCssClasses(['apf-perm-item', 'checked' => $isChecked]); ?>">
                                <input type="checkbox" name="permissions[]" value="<?php echo e($permission->id); ?>" <?php if($isChecked): echo 'checked'; endif; ?>>
                                <span class="apf-perm-name"><?php echo e($permission->display_name); ?></span>
                                <span class="apf-perm-slug"><?php echo e($permission->slug); ?></span>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <div class="apf-card apf-card-spaced">
        <div class="apf-actions">
            <a href="<?php echo e(route('admin.users.index')); ?>" class="apf-cancel">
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

<script>
var rolePermissions = <?php echo json_encode($rolePermissions, 15, 512) ?>;
var roleLevels = <?php echo json_encode($roles->mapWithKeys(fn ($role) => [(string) $role->id => $role->hierarchyLevel()]), 15, 512) ?>;

function refreshManagerOptions() {
    var picker = document.getElementById('userManager');
    var rolePicker = document.getElementById('userRole');
    if (!picker || !rolePicker) return;

    var roleLevel = roleLevels[rolePicker.value] || 0;
    Array.prototype.forEach.call(picker.options, function (option) {
        if (!option.value) return;
        option.hidden = parseInt(option.dataset.level || '0', 10) <= roleLevel;
    });

    var selectedOption = picker.options[picker.selectedIndex];
    if (selectedOption && selectedOption.hidden) picker.value = '';
}

function refreshPermissionState() {
    var boxes = document.querySelectorAll('.apf-perm-item input[type="checkbox"]');
    var checked = 0;

    boxes.forEach(function (cb) {
        cb.closest('.apf-perm-item').classList.toggle('checked', cb.checked);
        if (cb.checked) checked++;
    });

    var counter = document.getElementById('permCount');
    if (counter) counter.textContent = checked;

    var empty = document.getElementById('permEmptyMsg');
    if (empty) empty.style.display = boxes.length && checked === 0 ? 'block' : 'none';

    document.querySelectorAll('[data-perm-group]').forEach(function (group) {
        var badge = group.querySelector('[data-group-count]');
        if (badge) badge.textContent = group.querySelectorAll('input[type="checkbox"]:checked').length;
    });

    var picker = document.getElementById('permissionPicker');
    if (picker) {
        Array.prototype.forEach.call(picker.options, function (option) {
            if (!option.value) return;
            var selected = document.querySelector('.apf-perm-item input[type="checkbox"][value="' + option.value + '"]')?.checked;
            option.hidden = !!selected;
        });
        picker.value = '';
    }
}

document.getElementById('permissionPicker')?.addEventListener('change', function () {
    if (!this.value) return;
    var checkbox = document.querySelector('.apf-perm-item input[type="checkbox"][value="' + this.value + '"]');
    if (checkbox) {
        checkbox.checked = true;
        refreshPermissionState();
    }
});

function setAllPermissions(state) {
    document.querySelectorAll('.apf-perm-item input[type="checkbox"]').forEach(function (cb) {
        cb.checked = state;
    });
    refreshPermissionState();
}

document.getElementById('userRole')?.addEventListener('change', function () {
    var ids = rolePermissions[this.value] || [];
    document.querySelectorAll('.apf-perm-item input[type="checkbox"]').forEach(function (cb) {
        cb.checked = ids.indexOf(parseInt(cb.value, 10)) !== -1 || ids.indexOf(cb.value) !== -1;
    });
    refreshPermissionState();
    refreshManagerOptions();
});

document.addEventListener('change', function (e) {
    if (e.target.matches('.apf-perm-item input[type="checkbox"]')) refreshPermissionState();
});

document.addEventListener('DOMContentLoaded', function () {
    refreshPermissionState();
    refreshManagerOptions();
});

function togglePassword(inputId, btn) {
    var input = document.getElementById(inputId);
    if (!input) return;
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    var icon = btn ? btn.querySelector('i') : null;
    if (icon) icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
}

function previewImage(event) {
    var input = event.target;
    var preview = document.getElementById('avatarPreview');
    var name = document.getElementById('avatarFileName');
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            if (preview) preview.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
        if (name) name.textContent = input.files[0].name;
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\users\form.blade.php ENDPATH**/ ?>