<?php $__env->startSection('title', __('site.admin.tournaments')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-trophy apl-title-ico"></i> <?php echo e(__('site.admin.tournaments')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e(__('site.admin.tournaments')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.tournaments.index')); ?>" class="apl-tab active">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_tournaments')); ?>

        </a>
        <a href="<?php echo e(route('admin.tournaments.create')); ?>" class="apl-tab">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_tournament')); ?>

        </a>
    </div>
    <a href="<?php echo e(route('admin.tournaments.create')); ?>" class="apl-addbtn">
        <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_tournament')); ?>

    </a>
</div>

<div class="apl-card">
    <div class="apl-filter-row">
        <div class="apl-filters">
            <label for="trnLimit" class="apl-label"><?php echo e(__('site.admin.show')); ?></label>
            <select id="trnLimit" class="apl-entries-select">
                <?php $__currentLoopData = [10, 25, 50, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($opt); ?>" <?php if($filterLimit == $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <span class="apl-label"><?php echo e(__('site.admin.entries')); ?></span>
            <span class="apl-divider"></span>
            <select id="trnStatus" class="apl-filter-select">
                <option value=""><?php echo e(__('site.admin.all_status')); ?></option>
                <option value="1" <?php if($filterStatus === '1'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.active')); ?></option>
                <option value="0" <?php if($filterStatus === '0'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.inactive')); ?></option>
            </select>
        </div>
        <div class="apl-search-wrap">
            <i class="fas fa-search"></i>
            <input type="search" id="trnSearch" class="apl-search-input" placeholder="<?php echo e(__('site.admin.search_by_name')); ?>" value="<?php echo e($filterSearch); ?>">
        </div>
    </div>

    <div class="apl-scroll">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th><?php echo e(__('site.admin.name_en')); ?></th>
                    <th><?php echo e(__('site.admin.name_bn')); ?></th>
                    <th><?php echo e(__('site.admin.sort_order')); ?></th>
                    <th><?php echo e(__('site.admin.status')); ?></th>
                    <th><?php echo e(__('site.admin.action')); ?></th>
                </tr>
            </thead>
            <tbody id="trnTableBody">
                <?php if($tournaments->count()): ?>
                    <?php $__currentLoopData = $tournaments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tournament): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($tournaments->firstItem() + $loop->index); ?></td>
                            <td>
                                <div class="apl-pname"><?php echo e($tournament->name); ?></div>
                            </td>
                            <td class="apl-muted"><?php echo e($tournament->name_bn ?: '—'); ?></td>
                            <td class="apl-muted"><?php echo e($tournament->sort_order); ?></td>
                            <td>
                                <?php echo $__env->make('backend.partials.status-switch', [
                                    'statusResource' => 'tournaments',
                                    'statusId' => $tournament->id,
                                    'statusActive' => (bool) $tournament->is_active,
                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            </td>
                            <td>
                                <div class="apl-acts">
                                    <a href="<?php echo e(route('admin.tournaments.edit', $tournament)); ?>" class="apl-act apl-act-edit" title="<?php echo e(__('site.admin.edit')); ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                                    </a>
                                    <form method="POST" action="<?php echo e(route('admin.tournaments.destroy', $tournament)); ?>" class="apl-act-form" onsubmit="return confirm('<?php echo e(__('site.admin.delete_confirm')); ?>')">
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
                        <td colspan="6" class="apl-empty">
                            <i class="fas fa-trophy"></i>
                            <p><?php echo e(__('site.admin.no_data')); ?></p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="apl-foot">
        <div id="trnEntriesInfo">
            <p class="apl-info">
                <?php echo e(__('site.admin.showing')); ?>

                <span><?php echo e($tournaments->firstItem() ?: 0); ?></span>
                <?php echo e(__('site.admin.to')); ?>

                <span><?php echo e($tournaments->lastItem() ?: 0); ?></span>
                <?php echo e(__('site.admin.of')); ?>

                <span><?php echo e($tournaments->total()); ?></span>
                <?php echo e(__('site.admin.entries')); ?>

            </p>
        </div>
        <div id="trnPaginationNav">
            <?php echo $__env->make('backend.partials.pagination', ['paginator' => $tournaments], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
</div>

<script>
adminLiveTable({
    search: 'trnSearch',
    triggers: ['trnStatus', 'trnLimit'],
    queryParams: [['search', 'trnSearch'], ['status', 'trnStatus']],
    limit: 'trnLimit',
    pairs: [
        ['#trnTableBody', '#trnTableBody'],
        ['#trnPaginationNav', '#trnPaginationNav'],
        ['#trnEntriesInfo', '#trnEntriesInfo']
    ]
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\tournaments\index.blade.php ENDPATH**/ ?>