<?php $__env->startSection('title', __('site.admin.matches')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-calendar-alt apl-title-ico"></i> <?php echo e(__('site.admin.matches')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e(__('site.admin.matches')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.matches.index')); ?>" class="apl-tab active">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_matches')); ?>

        </a>
        <a href="<?php echo e(route('admin.matches.create')); ?>" class="apl-tab">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_match')); ?>

        </a>
    </div>
    <div class="apl-tabs-actions">
        <a href="<?php echo e(route('admin.matches.export', request()->only(['search', 'status', 'tournament']))); ?>" class="apl-exportbtn" id="mtcExport">
            <i class="fas fa-download"></i> <?php echo e(__('site.admin.export_excel')); ?>

        </a>
        <a href="<?php echo e(route('admin.matches.create')); ?>" class="apl-addbtn">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_match')); ?>

        </a>
    </div>
</div>

<div class="apl-card apl-matches-card">
    <div class="apl-filter-row">
        <div class="apl-filters">
            <label for="mtcLimit" class="apl-label"><?php echo e(__('site.admin.show')); ?></label>
            <select id="mtcLimit" class="apl-entries-select">
                <?php $__currentLoopData = [10, 25, 50, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($opt); ?>" <?php if($filterLimit == $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <span class="apl-label"><?php echo e(__('site.admin.entries')); ?></span>
            <span class="apl-divider"></span>
            <select id="mtcStatus" class="apl-filter-select">
                <option value=""><?php echo e(__('site.admin.all_status')); ?></option>
                <option value="upcoming" <?php if($filterStatus === 'upcoming'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.upcoming')); ?></option>
                <option value="completed" <?php if($filterStatus === 'completed'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.completed')); ?></option>
            </select>
            <select id="mtcTournament" class="apl-filter-select">
                <option value=""><?php echo e(__('site.admin.all_tournaments')); ?></option>
                <?php $__currentLoopData = $tournaments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tournament): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($tournament->id); ?>" <?php if($filterTournament === (int) $tournament->id): echo 'selected'; endif; ?>><?php echo e($tournament->display_name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="apl-search-wrap">
            <i class="fas fa-search"></i>
            <input type="search" id="mtcSearch" class="apl-search-input" placeholder="<?php echo e(__('site.admin.search_by_name')); ?>" value="<?php echo e($filterSearch); ?>">
        </div>
    </div>

    <div class="apl-scroll apl-matches-scroll">
        <table class="apl-matches-table">
            <thead>
                <tr>
                    <th><?php echo e(__('site.admin.sn')); ?></th>
                    <th><?php echo e(__('site.admin.match_no')); ?></th>
                    <th><?php echo e(__('site.admin.match_name')); ?></th>
                    <th><?php echo e(__('site.admin.venue')); ?></th>
                    <th><?php echo e(__('site.admin.team')); ?></th>
                    <th><?php echo e(__('site.admin.date_time')); ?></th>
                    <th><?php echo e(__('site.admin.status')); ?></th>
                    <th><?php echo e(__('site.admin.action')); ?></th>
                </tr>
            </thead>
            <tbody id="mtcTableBody">
                <?php if($matches->count()): ?>
                    <?php $__currentLoopData = $matches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($matches->firstItem() + $loop->index); ?></td>
                            <td><?php echo e($match->match_number ?: '—'); ?></td>
                            <td>
                                <div class="apl-match-name"><?php echo e($match->match_name ?: ('RCB vs ' . $match->display_opponent_name)); ?></div>
                                <?php if($match->status === 'completed' && $match->result_text): ?>
                                    <div class="apl-result-text"><?php echo e($match->result_text); ?></div>
                                <?php endif; ?>
                            </td>
                            <td><span class="apl-venue-text"><?php echo collect(mb_str_split($match->venue ?: 'TBD', 25))->map(fn ($c) => e($c))->implode('<br>'); ?></span></td>
                            <td>
                                <div class="apl-team-row">
                                    <span class="apl-team-name">RCB</span>
                                    <span class="apl-vs-badge">VS</span>
                                    <?php if($match->opponentTeam?->slug): ?>
                                        <a href="<?php echo e(route('teams.profile', $match->opponentTeam->slug)); ?>" target="_blank" class="apl-team-name apl-team-link" title="<?php echo e($match->display_opponent_name); ?>"><?php echo e($match->display_opponent_name); ?></a>
                                    <?php else: ?>
                                        <span class="apl-team-name"><?php echo e($match->display_opponent_name); ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="apl-date-text"><?php echo e($match->match_date->format('d M Y')); ?></div>
                                <div class="apl-time-text"><?php echo e($match->match_date->format('h:i A')); ?></div>
                            </td>
                            <td>
                                <span class="apl-status-badge <?php echo e($match->status); ?>">
                                    <span class="status-dot <?php echo e($match->status); ?>"></span><?php echo e(ucfirst($match->status)); ?>

                                </span>
                            </td>
                            <td>
                                <details class="apl-action-dropdown">
                                    <summary class="apl-action-trigger" aria-label="<?php echo e(__('site.admin.action')); ?>" title="<?php echo e(__('site.admin.action')); ?>">
                                        <i class="fas fa-ellipsis-vertical" aria-hidden="true"></i>
                                    </summary>
                                    <div class="apl-action-menu-panel">
                                        <a href="<?php echo e(route('scoreboard.show', $match->scoreboard_route_key)); ?>" target="_blank" rel="noopener" class="apl-action-item">
                                            <i class="fas fa-eye" aria-hidden="true"></i>
                                            <span><?php echo e(__('site.admin.view')); ?></span>
                                        </a>
                                        <a href="<?php echo e(route('admin.matches.edit', $match)); ?>" class="apl-action-item">
                                            <i class="fas fa-pen-to-square" aria-hidden="true"></i>
                                            <span><?php echo e(__('site.admin.edit')); ?></span>
                                        </a>
                                        <form method="POST" action="<?php echo e(route('admin.matches.destroy', $match)); ?>" class="apl-action-menu-form" onsubmit="return confirm('<?php echo e(__('site.admin.delete_confirm')); ?>')">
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
                        <td colspan="8" class="apl-empty">
                            <i class="fas fa-calendar-alt"></i>
                            <p><?php echo e(__('site.admin.no_data')); ?></p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="apl-foot">
        <div id="mtcPaginationNav">
            <?php echo $__env->make('backend.partials.pagination', ['paginator' => $matches], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
</div>

<script>
adminLiveTable({
    search: 'mtcSearch',
    triggers: ['mtcStatus', 'mtcTournament', 'mtcLimit'],
    queryParams: [['search', 'mtcSearch'], ['status', 'mtcStatus'], ['tournament', 'mtcTournament']],
    limit: 'mtcLimit',
    pairs: [
        ['#mtcTableBody', '#mtcTableBody'],
        ['#mtcPaginationNav', '#mtcPaginationNav']
    ],
    exportBtn: 'mtcExport',
    exportUrl: '<?php echo e(route('admin.matches.export')); ?>'
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\matches\index.blade.php ENDPATH**/ ?>