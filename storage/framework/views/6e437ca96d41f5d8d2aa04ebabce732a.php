<?php $__env->startSection('title', __('site.admin.squad')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-users-viewfinder apl-title-ico"></i> <?php echo e(__('site.admin.squad')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e(__('site.admin.squad')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.squads.index')); ?>" class="apl-tab active">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_squads')); ?>

        </a>
        <a href="<?php echo e(route('admin.squads.create')); ?>" class="apl-tab">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_squad')); ?>

        </a>
    </div>
    <a href="<?php echo e(route('admin.squads.create')); ?>" class="apl-addbtn">
        <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_squad')); ?>

    </a>
</div>

<div class="apl-card">
    <div class="apl-filter-row">
        <div class="apl-filters">
            <label for="sqdLimit" class="apl-label"><?php echo e(__('site.admin.show')); ?></label>
            <select id="sqdLimit" class="apl-entries-select">
                <?php $__currentLoopData = [10, 25, 50, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($opt); ?>" <?php if($filterLimit == $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <span class="apl-label"><?php echo e(__('site.admin.entries')); ?></span>
            <span class="apl-divider"></span>
            <select id="sqdStatus" class="apl-filter-select">
                <option value=""><?php echo e(__('site.admin.all_status')); ?></option>
                <option value="upcoming" <?php if($filterStatus === 'upcoming'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.upcoming')); ?></option>
                <option value="completed" <?php if($filterStatus === 'completed'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.completed')); ?></option>
            </select>
        </div>
        <div class="apl-search-wrap">
            <i class="fas fa-search"></i>
            <input type="search" id="sqdSearch" class="apl-search-input" placeholder="<?php echo e(__('site.admin.search_by_name')); ?>" value="<?php echo e($filterSearch); ?>">
        </div>
    </div>

    <div class="apl-scroll">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th><?php echo e(__('site.admin.match_no')); ?></th>
                    <th><?php echo e(__('site.admin.tournament')); ?></th>
                    <th><?php echo e(__('site.admin.match_name')); ?></th>
                    <th><?php echo e(__('site.admin.teams')); ?></th>
                    <th><?php echo e(__('site.admin.status')); ?></th>
                    <th><?php echo e(__('site.admin.action')); ?></th>
                </tr>
            </thead>
            <tbody id="sqdTableBody">
                <?php if($matches->count()): ?>
                    <?php $__currentLoopData = $matches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($matches->firstItem() + $loop->index); ?></td>
                            <td><span class="apl-match-no"><?php echo e($match->match_number ? str_pad($match->match_number, 4, '0', STR_PAD_LEFT) : '—'); ?></span></td>
                            <td class="apl-muted"><?php echo e($match->tournament?->name ?? '—'); ?></td>
                            <td>
                                <div class="apl-match-name"><?php echo e($match->match_name ?: ('RCB vs ' . $match->display_opponent_name)); ?></div>
                            </td>
                            <td>
                                <div class="apl-team-col">
                                    <span class="apl-team-name">RCB <span class="apl-vs-badge">VS</span></span>
                                    <?php if($match->opponent_team_id): ?>
                                        <a href="<?php echo e(route('teams.profile', $match->opponentTeam->slug)); ?>" target="_blank" class="apl-team-name apl-team-link" title="<?php echo e($match->display_opponent_name); ?>"><?php echo e($match->display_opponent_name); ?></a>
                                    <?php else: ?>
                                        <span class="apl-team-name"><?php echo e($match->display_opponent_name); ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <span class="apl-status-badge <?php echo e($match->status); ?>">
                                    <span class="status-dot <?php echo e($match->status); ?>"></span><?php echo e(ucfirst($match->status)); ?>

                                </span>
                            </td>
                            <td>
                                <div class="apl-acts">
                                    <a href="<?php echo e(route('admin.squads.edit', $match)); ?>" class="apl-act apl-act-edit" title="<?php echo e(__('site.admin.edit_squad')); ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                                    </a>
                                    <form method="POST" action="<?php echo e(route('admin.squads.destroy', $match)); ?>" class="apl-act-form" onsubmit="return confirm('<?php echo e(__('site.admin.squad_delete_confirm')); ?>')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="apl-act apl-act-delete" title="<?php echo e(__('site.admin.delete')); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="apl-empty">
                            <i class="fas fa-users-viewfinder"></i>
                            <p><?php echo e(__('site.admin.no_data')); ?></p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="apl-foot">
        <div id="sqdEntriesInfo">
            <p class="apl-info">
                <?php echo e(__('site.admin.showing')); ?>

                <span><?php echo e($matches->firstItem() ?: 0); ?></span>
                <?php echo e(__('site.admin.to')); ?>

                <span><?php echo e($matches->lastItem() ?: 0); ?></span>
                <?php echo e(__('site.admin.of')); ?>

                <span><?php echo e($matches->total()); ?></span>
                <?php echo e(__('site.admin.entries')); ?>

            </p>
        </div>
        <div id="sqdPaginationNav">
            <?php echo $__env->make('backend.partials.pagination', ['paginator' => $matches], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
</div>

<script>
adminLiveTable({
    search: 'sqdSearch',
    triggers: ['sqdStatus', 'sqdLimit'],
    queryParams: [['search', 'sqdSearch'], ['status', 'sqdStatus']],
    limit: 'sqdLimit',
    pairs: [
        ['#sqdTableBody', '#sqdTableBody'],
        ['#sqdPaginationNav', '#sqdPaginationNav'],
        ['#sqdEntriesInfo', '#sqdEntriesInfo']
    ]
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\squads\index.blade.php ENDPATH**/ ?>