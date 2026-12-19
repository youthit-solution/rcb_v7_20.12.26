<?php $__env->startSection('title', __('site.admin.players')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-users apl-title-ico"></i> <?php echo e(__('site.admin.players')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e(__('site.admin.players')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.players.index')); ?>" class="apl-tab active">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_players')); ?>

        </a>
        <a href="<?php echo e(route('admin.players.create')); ?>" class="apl-tab">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_player')); ?>

        </a>
    </div>
    <div class="apl-tabs-actions">
        <a href="<?php echo e(route('admin.players.export', request()->only(['search', 'role', 'status', 'team']))); ?>" class="apl-exportbtn" id="aplExport">
            <i class="fas fa-download"></i> <?php echo e(__('site.admin.export_excel')); ?>

        </a>
        <a href="<?php echo e(route('admin.players.create')); ?>" class="apl-addbtn">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_player')); ?>

        </a>
    </div>
</div>

<div class="apl-card">
    <div class="apl-filter-row">
        <div class="apl-filters">
            <label for="aplLimit" class="apl-label"><?php echo e(__('site.admin.show')); ?></label>
            <select id="aplLimit" class="apl-entries-select">
                <?php $__currentLoopData = [10, 25, 50, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($opt); ?>" <?php if($filterLimit == $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <span class="apl-label"><?php echo e(__('site.admin.entries')); ?></span>
            <span class="apl-divider"></span>
            <select id="aplRole" class="apl-filter-select">
                <option value=""><?php echo e(__('site.admin.all_roles')); ?></option>
                <?php $__currentLoopData = ['Batsman', 'Bowler', 'All-rounder', 'Wicketkeeper', 'Captain', 'Vice Captain']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($opt); ?>" <?php if($filterRole === $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <select id="aplTeam" class="apl-filter-select">
                <option value=""><?php echo e(__('site.admin.all_teams')); ?></option>
                <?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($team->id); ?>" <?php if($filterTeam === (int) $team->id): echo 'selected'; endif; ?>><?php echo e($team->display_name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <select id="aplStatus" class="apl-filter-select">
                <option value=""><?php echo e(__('site.admin.all_status')); ?></option>
                <option value="1" <?php if($filterStatus === '1'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.active')); ?></option>
                <option value="0" <?php if($filterStatus === '0'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.inactive')); ?></option>
            </select>
        </div>
        <div class="apl-search-wrap">
            <i class="fas fa-search"></i>
            <input type="search" id="aplSearch" class="apl-search-input" placeholder="<?php echo e(__('site.admin.search_by_name')); ?>" value="<?php echo e($filterSearch); ?>">
        </div>
    </div>

    <div class="apl-scroll">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th><?php echo e(__('site.admin.image')); ?></th>
                    <th><?php echo e(__('site.admin.name_en')); ?></th>
                    <th><?php echo e(__('site.admin.name_bn')); ?></th>
                    <th class="apl-player-middle-col"><?php echo e(__('site.admin.dob')); ?></th>
                    <th class="apl-player-middle-col"><?php echo e(__('site.admin.playing_role')); ?></th>
                    <th class="apl-player-toggle-col"><?php echo e(__('site.admin.status')); ?></th>
                    <th class="apl-player-toggle-col">Frontend Show</th>
                    <th><?php echo e(__('site.admin.action')); ?></th>
                </tr>
            </thead>
            <tbody id="aplTableBody">
                <?php if($players->count()): ?>
                    <?php $__currentLoopData = $players; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $player): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($players->firstItem() + $loop->index); ?></td>
                            <td>
                                <div class="apl-avatar-wrap">
                                    <?php if($player->photo): ?>
                                        <img src="<?php echo e(asset($player->photo)); ?>" class="apl-avatar" alt="<?php echo e($player->name); ?>">
                                    <?php else: ?>
                                        <div class="apl-avatar-placeholder"><i class="fas fa-user"></i></div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="apl-pname"><?php echo e($player->name); ?></div>
                                <?php if($player->player_tag): ?>
                                    <div class="apl-psub"><?php echo e($player->player_tag); ?></div>
                                <?php elseif($player->jersey_number): ?>
                                    <div class="apl-psub">#<?php echo e($player->jersey_number); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="apl-muted"><?php echo e($player->name_bn ?: '—'); ?></td>
                            <td class="apl-muted apl-player-middle-col"><?php echo e($player->date_of_birth?->format('d M Y') ?: '—'); ?></td>
                            <td class="apl-player-middle-col"><span class="apl-role-badge"><?php echo e($player->role); ?></span></td>
                            <td class="apl-player-toggle-col">
                                <?php echo $__env->make('backend.partials.status-switch', [
                                    'statusResource' => 'players',
                                    'statusId' => $player->id,
                                    'statusActive' => (bool) $player->status,
                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            </td>
                            <td class="apl-player-toggle-col">
                                <?php echo $__env->make('backend.partials.status-switch', [
                                    'statusResource' => 'player-frontend',
                                    'statusId' => $player->id,
                                    'statusActive' => (bool) $player->frontend_show,
                                    'statusActiveLabel' => 'Show',
                                    'statusInactiveLabel' => 'Not Show',
                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            </td>
                            <td>
                                <details class="apl-action-dropdown">
                                    <summary class="apl-action-trigger" aria-label="<?php echo e(__('site.admin.action')); ?>" title="<?php echo e(__('site.admin.action')); ?>">
                                        <i class="fas fa-ellipsis-vertical" aria-hidden="true"></i>
                                    </summary>
                                    <div class="apl-action-menu-panel">
                                        <a href="<?php echo e(route('players.profile', $player)); ?>" target="_blank" rel="noopener" class="apl-action-item">
                                            <i class="fas fa-eye" aria-hidden="true"></i>
                                            <span><?php echo e(__('site.admin.view')); ?></span>
                                        </a>
                                        <a href="<?php echo e(route('admin.players.edit', $player)); ?>" class="apl-action-item">
                                            <i class="fas fa-pen-to-square" aria-hidden="true"></i>
                                            <span><?php echo e(__('site.admin.edit')); ?></span>
                                        </a>
                                        <form method="POST" action="<?php echo e(route('admin.players.destroy', $player)); ?>" class="apl-action-menu-form" onsubmit="return confirm('<?php echo e(__('site.admin.delete_confirm')); ?>')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="apl-action-item is-danger">
                                                <i class="fas fa-trash" aria-hidden="true"></i>
                                                <span><?php echo e(__('site.admin.delete')); ?></span>
                                            </button>
                                        </form>
                                    </div>
                                </details>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="apl-empty">
                            <i class="fas fa-users"></i>
                            <p><?php echo e(__('site.admin.no_players')); ?></p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="apl-foot">
        <div id="aplEntriesInfo">
            <p class="apl-info">
                <?php echo e(__('site.admin.showing')); ?>

                <span><?php echo e($players->firstItem() ?: 0); ?></span>
                <?php echo e(__('site.admin.to')); ?>

                <span><?php echo e($players->lastItem() ?: 0); ?></span>
                <?php echo e(__('site.admin.of')); ?>

                <span><?php echo e($players->total()); ?></span>
                <?php echo e(__('site.admin.entries')); ?>

            </p>
        </div>
        <div id="aplPaginationNav">
            <?php echo $__env->make('backend.partials.pagination', ['paginator' => $players], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
</div>

<script>
adminLiveTable({
    search: 'aplSearch',
    triggers: ['aplRole', 'aplStatus', 'aplTeam', 'aplLimit'],
    queryParams: [['search', 'aplSearch'], ['role', 'aplRole'], ['status', 'aplStatus'], ['team', 'aplTeam']],
    limit: 'aplLimit',
    pairs: [
        ['#aplTableBody', '#aplTableBody'],
        ['#aplPaginationNav', '#aplPaginationNav'],
        ['#aplEntriesInfo', '#aplEntriesInfo']
    ],
    exportBtn: 'aplExport',
    exportUrl: '<?php echo e(route('admin.players.export')); ?>'
});

document.addEventListener('click', function (event) {
    document.querySelectorAll('.apl-action-dropdown[open]').forEach(function (menu) {
        if (!menu.contains(event.target)) menu.open = false;
    });
});

document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;

    document.querySelectorAll('.apl-action-dropdown[open]').forEach(function (menu) {
        menu.open = false;
        menu.querySelector('summary').focus();
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\players\index.blade.php ENDPATH**/ ?>