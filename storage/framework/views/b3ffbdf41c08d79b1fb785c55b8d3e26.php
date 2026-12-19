<?php $__env->startSection('title', __('site.records.title')); ?>

<?php $__env->startSection('content'); ?>
    <div class="rec-wrap">
        <div class="rec-stats">
            <div class="rec-stat purple">
                <p class="rec-stat-label"><?php echo e(__('site.records.total_matches')); ?></p>
                <p class="rec-stat-num"><?php echo e($totalMatches); ?></p>
                <p class="rec-stat-hint"><?php echo e(__('site.records.all_opponents')); ?></p>
            </div>
            <div class="rec-stat green">
                <p class="rec-stat-label"><?php echo e(__('site.records.total_wins')); ?></p>
                <p class="rec-stat-num"><?php echo e($totalWins); ?></p>
                <p class="rec-stat-hint"><?php echo e(__('site.records.across_formats')); ?></p>
            </div>
            <div class="rec-stat red">
                <p class="rec-stat-label"><?php echo e(__('site.records.total_losses')); ?></p>
                <p class="rec-stat-num"><?php echo e($totalLosses); ?></p>
                <p class="rec-stat-hint"><?php echo e($totalDraws); ?> <?php echo e(__('site.records.no_result')); ?></p>
            </div>
            <div class="rec-stat blue">
                <p class="rec-stat-label"><?php echo e(__('site.records.win_percentage')); ?></p>
                <p class="rec-stat-num"><?php echo e($winPercentage); ?>%</p>
                <p class="rec-stat-hint"><?php echo e($totalWins); ?> <?php echo e(__('site.records.wins_in')); ?> <?php echo e($totalMatches); ?> <?php echo e(__('site.records.matches')); ?></p>
            </div>
        </div>

        <div class="rec-panel">
            <div class="rec-panel-head">
                <h2>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"/><path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"/></svg>
                    <?php echo e(__('site.records.results_summary')); ?>

                </h2>
                <span class="rec-updated"><?php echo e(__('site.records.last_updated')); ?>: <?php echo e(now()->translatedFormat('d M Y')); ?></span>
            </div>

            <div class="rec-table-scroll">
                <table class="rec-table">
                    <thead>
                        <tr>
                            <th><?php echo e(__('site.records.opponent')); ?></th>
                            <th class="c"><?php echo e(__('site.records.mat')); ?></th>
                            <th class="c"><?php echo e(__('site.records.won')); ?></th>
                            <th class="c"><?php echo e(__('site.records.lost')); ?></th>
                            <th class="c"><?php echo e(__('site.records.nr')); ?></th>
                            <th class="c"><?php echo e(__('site.records.w_l')); ?></th>
                            <th class="c"><?php echo e(__('site.records.wins')); ?>%</th>
                            <th class="c"><?php echo e(__('site.records.losses')); ?>%</th>
                            <th class="c"><?php echo e(__('site.records.nr')); ?>%</th>
                            <th class="c"><?php echo e(__('site.records.details')); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $opponents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $op): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php ($i = $loop->index); ?>
                            <tr class="rec-row" onclick="toggleRow(<?php echo e($i); ?>)">
                                <td>
                                    <div class="rec-opp">
                                        <?php if($op['logo']): ?>
                                            <img loading="lazy" src="<?php echo e(asset($op['logo'])); ?>" alt="<?php echo e($op['name']); ?>">
                                        <?php else: ?>
                                            <span class="rec-opp-fallback"><?php echo e(mb_strtoupper(mb_substr($op['name'], 0, 2))); ?></span>
                                        <?php endif; ?>
                                        <?php if($op['slug']): ?>
                                            <a href="<?php echo e(route('teams.profile', \Illuminate\Support\Str::slug($op['name']))); ?>" onclick="event.stopPropagation()"><?php echo e($op['name']); ?></a>
                                        <?php else: ?>
                                            <span><?php echo e($op['name']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="c strong"><?php echo e($op['played']); ?></td>
                                <td class="c win"><?php echo e($op['won']); ?></td>
                                <td class="c loss"><?php echo e($op['lost']); ?></td>
                                <td class="c muted"><?php echo e($op['draw']); ?></td>
                                <td class="c mono"><?php echo e($op['w_l']); ?></td>
                                <td><div class="rec-bar"><span class="mono"><?php echo e($op['w_percent']); ?>%</span><div class="rec-bar-track"><div class="rec-bar-fill green" style="width: <?php echo e($op['w_percent']); ?>%"></div></div></div></td>
                                <td><div class="rec-bar"><span class="mono"><?php echo e($op['l_percent']); ?>%</span><div class="rec-bar-track"><div class="rec-bar-fill red" style="width: <?php echo e($op['l_percent']); ?>%"></div></div></div></td>
                                <td><div class="rec-bar"><span class="mono"><?php echo e($op['d_percent']); ?>%</span><div class="rec-bar-track"><div class="rec-bar-fill yellow" style="width: <?php echo e($op['d_percent']); ?>%"></div></div></div></td>
                                <td class="c">
                                    <button type="button" class="rec-toggle" onclick="event.stopPropagation(); toggleRow(<?php echo e($i); ?>)" aria-label="<?php echo e(__('site.records.details')); ?>">
                                        <svg id="arrow-<?php echo e($i); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                </td>
                            </tr>
                            <tr id="row-<?php echo e($i); ?>" class="rec-expanded hidden">
                                <td colspan="10">
                                    <div class="rec-h2h">
                                        <div class="rec-h2h-head">
                                            <h3><span class="dot"></span><?php echo e(__('site.records.head_to_head')); ?> <em><?php echo e($op['name']); ?></em></h3>
                                        </div>
                                        <?php if($op['matches']->count()): ?>
                                            <table class="rec-h2h-table">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th><?php echo e(__('site.records.scorecard')); ?></th>
                                                        <th><?php echo e(__('site.records.result')); ?></th>
                                                        <th><?php echo e(__('site.records.date')); ?></th>
                                                        <th class="c"><?php echo e(__('site.records.scoreboard')); ?></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $__currentLoopData = $op['matches']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <tr>
                                                            <td class="mono"><?php echo e($m->id); ?></td>
                                                            <td>
                                                                <div class="rec-score-lines">
                                                                    <span>RCB: <?php echo e($m->rcb_score ?? '-'); ?><?php echo e($m->rcb_overs ? ' (' . $m->rcb_overs . ' ov)' : ''); ?></span>
                                                                    <span><?php echo e($m->display_opponent_name); ?>: <?php echo e($m->opponent_score ?? '-'); ?><?php echo e($m->opponent_overs ? ' (' . $m->opponent_overs . ' ov)' : ''); ?></span>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="rec-result <?php echo e($m->won ? 'win' : 'loss'); ?>"><?php echo e($m->display_result_text ?: ($m->won ? __('site.records.won') : __('site.records.lost'))); ?></span>
                                                            </td>
                                                            <td class="muted"><?php echo e($m->match_date?->translatedFormat('d M Y')); ?></td>
                                                            <td class="c">
                                                                <a href="<?php echo e(route('scoreboard.show', $m->scoreboard_route_key)); ?>" class="rec-view" onclick="event.stopPropagation()">
                                                                    <?php echo e(__('site.records.view')); ?>

                                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tbody>
                                            </table>
                                        <?php else: ?>
                                            <p class="rec-h2h-empty"><?php echo e(__('site.records.no_match_details')); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="10" class="rec-none">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <p class="rec-none-title"><?php echo e(__('site.records.no_opponents')); ?></p>
                                    <p class="rec-none-sub"><?php echo e(__('site.records.no_match_records')); ?></p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php echo $__env->make('frontend.partials.pagination', ['paginator' => $opponents], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        function toggleRow(index) {
            var row = document.getElementById('row-' + index);
            var arrow = document.getElementById('arrow-' + index);

            if (row.classList.contains('hidden')) {
                row.classList.remove('hidden');
                if (arrow) arrow.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7" />';
            } else {
                row.classList.add('hidden');
                if (arrow) arrow.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />';
            }
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('tr[id^="row-"]').forEach(function (row) {
                    if (!row.classList.contains('hidden')) toggleRow(parseInt(row.id.replace('row-', ''), 10));
                });
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\pages\records.blade.php ENDPATH**/ ?>