<?php $__env->startSection('title', __('site.admin.users')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-users apl-title-ico"></i> <?php echo e(__('site.admin.users')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e(__('site.admin.users')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.users.index')); ?>" class="apl-tab active">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_users')); ?>

        </a>
        <?php if($canCreateUsers): ?>
            <a href="<?php echo e(route('admin.users.create')); ?>" class="apl-tab">
                <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_user')); ?>

            </a>
        <?php endif; ?>
    </div>
    <?php if($canCreateUsers): ?>
        <a href="<?php echo e(route('admin.users.create')); ?>" class="apl-addbtn">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_user')); ?>

        </a>
    <?php endif; ?>
</div>

<div class="apl-card">
    <div class="apl-filter-row">
        <div class="apl-filters">
            <label for="usrLimit" class="apl-label"><?php echo e(__('site.admin.show')); ?></label>
            <select id="usrLimit" class="apl-entries-select">
                <?php $__currentLoopData = [10, 25, 50, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($opt); ?>" <?php if($filterLimit == $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <span class="apl-label"><?php echo e(__('site.admin.entries')); ?></span>
            <span class="apl-divider"></span>
            <select id="usrRole" class="apl-filter-select">
                <option value=""><?php echo e(__('site.admin.all_roles')); ?></option>
                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($role->id); ?>" <?php if($filterRole == $role->id): echo 'selected'; endif; ?>><?php echo e($role->display_name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <select id="usrStatus" class="apl-filter-select">
                <option value=""><?php echo e(__('site.admin.all_status')); ?></option>
                <option value="1" <?php if($filterStatus === '1'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.active')); ?></option>
                <option value="0" <?php if($filterStatus === '0'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.inactive')); ?></option>
            </select>
        </div>
        <div class="apl-search-wrap">
            <i class="fas fa-search"></i>
            <input type="search" id="usrSearch" class="apl-search-input" placeholder="<?php echo e(__('site.admin.search_users')); ?>" value="<?php echo e($filterSearch); ?>">
        </div>
    </div>

    <div class="apl-scroll">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th><?php echo e(__('site.admin.avatar')); ?></th>
                    <th><?php echo e(__('site.admin.name')); ?></th>
                    <th><?php echo e(__('site.admin.email')); ?></th>
                    <th><?php echo e(__('site.admin.role')); ?></th>
                    <th><?php echo e(__('site.admin.access')); ?></th>
                    <th><?php echo e(__('site.admin.status')); ?></th>
                    <th><?php echo e(__('site.admin.action')); ?></th>
                </tr>
            </thead>
            <tbody id="usrTableBody">
                <?php if($users->count()): ?>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php ($canEditUser = $actor->canManageUser($user) || $actor->is($user)); ?>
                        <tr>
                            <td><?php echo e($users->firstItem() + $loop->index); ?></td>
                            <td>
                                <div class="apl-avatar-wrap">
                                    <?php if($user->avatar): ?>
                                        <img src="<?php echo e(asset($user->avatar)); ?>" class="apl-avatar usr-avatar-img" alt="<?php echo e($user->name); ?>">
                                    <?php else: ?>
                                        <div class="usr-avatar"><?php echo e(strtoupper(substr($user->name, 0, 1))); ?></div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="apl-pname"><?php echo e($user->name); ?><?php if($user->id == session('admin_user_id')): ?><span class="apl-you-badge" title="<?php echo e(__('site.admin.logged_in_as')); ?>"><span class="you-dot"></span><?php echo e(__('site.admin.you')); ?></span><?php endif; ?></div>
                            </td>
                            <td class="apl-muted"><?php echo e($user->email); ?></td>
                            <td><span class="apl-role-badge role-c<?php echo e(($user->role?->id ?? 0) % 8); ?>"><?php echo e($user->role?->display_name ?? '—'); ?></span></td>
                            <td>
                                <?php if($user->permissions_count): ?>
                                    <span class="apl-perm-count" title="<?php echo e(__('site.admin.direct_permissions')); ?>">
                                        <i class="fas fa-shield-halved"></i> <?php echo e($user->permissions_count); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="apl-perm-count none" title="<?php echo e(__('site.admin.role_defaults')); ?>">
                                        <i class="fas fa-user-shield"></i> <?php echo e(__('site.admin.role_defaults')); ?>

                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($actor->canManageUser($user)): ?>
                                    <?php echo $__env->make('backend.partials.status-switch', [
                                        'statusResource' => 'users',
                                        'statusId' => $user->id,
                                        'statusActive' => (bool) $user->is_active,
                                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                <?php else: ?>
                                    <span class="apl-status-badge <?php echo e($user->is_active ? 'active' : 'inactive'); ?>">
                                        <?php echo e($user->is_active ? __('site.admin.active') : __('site.admin.inactive')); ?>

                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="apl-acts">
                                    <?php if($canEditUser): ?>
                                        <a href="<?php echo e(route('admin.users.edit', $user)); ?>" class="apl-act apl-act-edit" title="<?php echo e(__('site.admin.edit')); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                                        </a>
                                    <?php endif; ?>
                                    <?php if($actor->canManageUser($user)): ?>
                                        <form method="POST" action="<?php echo e(route('admin.users.destroy', $user)); ?>" class="apl-act-form" onsubmit="return confirm('<?php echo e(__('site.admin.delete_confirm')); ?>')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="apl-act apl-act-delete" title="<?php echo e(__('site.admin.delete')); ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="apl-empty">
                            <i class="fas fa-users"></i>
                            <p><?php echo e(__('site.admin.no_users')); ?></p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="apl-foot">
        <div id="usrEntriesInfo">
            <p class="apl-info">
                <?php echo e(__('site.admin.showing')); ?>

                <span><?php echo e($users->firstItem() ?: 0); ?></span>
                <?php echo e(__('site.admin.to')); ?>

                <span><?php echo e($users->lastItem() ?: 0); ?></span>
                <?php echo e(__('site.admin.of')); ?>

                <span><?php echo e($users->total()); ?></span>
                <?php echo e(__('site.admin.entries')); ?>

            </p>
        </div>
        <div id="usrPaginationNav">
            <?php echo $__env->make('backend.partials.pagination', ['paginator' => $users], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
</div>

<script>
adminLiveTable({
    search: 'usrSearch',
    triggers: ['usrRole', 'usrStatus', 'usrLimit'],
    queryParams: [['search', 'usrSearch'], ['role', 'usrRole'], ['status', 'usrStatus']],
    limit: 'usrLimit',
    pairs: [
        ['#usrTableBody', '#usrTableBody'],
        ['#usrPaginationNav', '#usrPaginationNav'],
        ['#usrEntriesInfo', '#usrEntriesInfo']
    ]
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\users\index.blade.php ENDPATH**/ ?>