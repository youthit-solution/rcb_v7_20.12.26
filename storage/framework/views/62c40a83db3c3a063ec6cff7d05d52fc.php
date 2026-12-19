<?php $__env->startSection('title', __('site.admin.scoreboard')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-chart-line apl-title-ico"></i> <?php echo e(__('site.admin.scoreboard')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e(__('site.admin.scoreboard')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.scoreboards.index')); ?>" class="apl-tab active">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_scoreboards')); ?>

        </a>
        <a href="<?php echo e(route('admin.scoreboards.create')); ?>" class="apl-tab">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_scoreboard')); ?>

        </a>
    </div>
    <a href="<?php echo e(route('admin.scoreboards.create')); ?>" class="apl-addbtn">
        <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_scoreboard')); ?>

    </a>
</div>

<div class="apl-card">
    <div class="apl-filter-row">
        <div class="apl-filters">
            <label for="scbLimit" class="apl-label"><?php echo e(__('site.admin.show')); ?></label>
            <select id="scbLimit" class="apl-entries-select">
                <?php $__currentLoopData = [10, 25, 50, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($opt); ?>" <?php if($filterLimit == $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <span class="apl-label"><?php echo e(__('site.admin.entries')); ?></span>
            <span class="apl-divider"></span>
            <select id="scbStatus" class="apl-filter-select">
                <option value=""><?php echo e(__('site.admin.all_status')); ?></option>
                <option value="upcoming" <?php if($filterStatus === 'upcoming'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.upcoming')); ?></option>
                <option value="completed" <?php if($filterStatus === 'completed'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.completed')); ?></option>
            </select>
        </div>
        <div class="apl-search-wrap">
            <i class="fas fa-search"></i>
            <input type="search" id="scbSearch" class="apl-search-input" placeholder="<?php echo e(__('site.admin.search_by_name')); ?>" value="<?php echo e($filterSearch); ?>">
        </div>
    </div>

    <div class="apl-scroll">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th><?php echo e(__('site.admin.match_no')); ?></th>
                    <th><?php echo e(__('site.admin.match_name')); ?></th>
                    <th><?php echo e(__('site.admin.venue')); ?></th>
                    <th><?php echo e(__('site.admin.date_time')); ?></th>
                    <th><?php echo e(__('site.admin.action')); ?></th>
                </tr>
            </thead>
            <tbody id="scbTableBody">
                <?php if($matches->count()): ?>
                    <?php $__currentLoopData = $matches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($matches->firstItem() + $loop->index); ?></td>
                            <td><span class="apl-match-no"><?php echo e($match->match_number ?: '—'); ?></span></td>
                            <td><span class="apl-venue-text"><?php echo collect(mb_str_split($match->match_name ?: ('RCB vs ' . $match->display_opponent_name), 25))->map(fn ($c) => e($c))->implode('<br>'); ?></span></td>
                            <td><span class="apl-venue-text"><?php echo collect(mb_str_split($match->venue ?: 'TBD', 25))->map(fn ($c) => e($c))->implode('<br>'); ?></span></td>
                            <td>
                                <div class="apl-date-text"><?php echo e($match->match_date->format('d M Y')); ?></div>
                                <div class="apl-time-text"><?php echo e($match->match_date->format('h:i A')); ?></div>
                            </td>
                            <td>
                                <div class="apl-team-row">
                                    <a href="<?php echo e(route('admin.scoreboards.edit', $match)); ?>?team=rcb" class="scb-team-pill rcb" title="RCB <?php echo e(__('site.admin.edit_score')); ?>"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg><span>RCB</span></a>
                                    <span class="apl-vs-badge">VS</span>
                                    <a href="<?php echo e(route('admin.scoreboards.edit', $match)); ?>?team=opponent" class="scb-team-pill opp" title="<?php echo e($match->display_opponent_name); ?> <?php echo e(__('site.admin.edit_score')); ?>"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg><span><?php echo e($match->display_opponent_name); ?></span></a>
                                    <a href="<?php echo e(route('admin.scoreboards.edit', $match)); ?>?team=summary" class="scb-team-pill result" title="<?php echo e(__('site.admin.match_result')); ?>"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg><span><?php echo e(__('site.admin.match_result')); ?></span></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="apl-empty">
                            <i class="fas fa-chart-line"></i>
                            <p><?php echo e(__('site.admin.no_data')); ?></p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="apl-foot">
        <div id="scbEntriesInfo">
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
        <div id="scbPaginationNav">
            <?php echo $__env->make('backend.partials.pagination', ['paginator' => $matches], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
</div>

<script>
adminLiveTable({
    search: 'scbSearch',
    triggers: ['scbStatus', 'scbLimit'],
    queryParams: [['search', 'scbSearch'], ['status', 'scbStatus']],
    limit: 'scbLimit',
    pairs: [
        ['#scbTableBody', '#scbTableBody'],
        ['#scbPaginationNav', '#scbPaginationNav'],
        ['#scbEntriesInfo', '#scbEntriesInfo']
    ]
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\scoreboards\index.blade.php ENDPATH**/ ?>