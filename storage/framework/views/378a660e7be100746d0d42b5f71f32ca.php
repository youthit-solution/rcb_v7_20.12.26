<?php
    $eb = $innings['extras_breakdown'] ?? null;
    if ($eb) {
        $exB = (int) ($eb['byes'] ?? 0);
        $exLb = (int) ($eb['leg_byes'] ?? 0);
        $exW = (int) ($eb['wides'] ?? 0);
        $exNb = (int) ($eb['no_balls'] ?? 0);
    } else {
        $exB = $innings['extras'] > 4 ? 2 : 0;
        $exLb = $innings['extras'] > 6 ? 2 : 0;
        $exW = max(0, $innings['extras'] - $exB - $exLb);
        $exNb = 0;
    }
    $inningsOvers = $innings['overs'] ?: '0.0';
?>

<div class="bat-card">
    <div class="bat-head">
        <a class="bat-team" href="<?php echo e($teamSlug ? route('teams.profile', $teamSlug) : '#'); ?>"><?php echo e($teamName); ?></a>
        <span class="bat-score"><?php echo e($innings['total']); ?>-<?php echo e($innings['wickets']); ?> <span>(<?php echo e($inningsOvers); ?> overs)</span></span>
    </div>

    <div class="bat-scroll">
        <div class="bat-cols">
            <div><?php echo e(__('site.scorecard.batter')); ?></div><div><?php echo e(__('site.scorecard.r')); ?></div><div><?php echo e(__('site.scorecard.b')); ?></div><div><?php echo e(__('site.scorecard.fours')); ?></div><div><?php echo e(__('site.scorecard.sixes')); ?></div><div><?php echo e(__('site.scorecard.sr')); ?></div>
        </div>

        <?php $__currentLoopData = $innings['batting']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bat-row">
                <div class="bat-player">
                    <?php if($bat['photo']): ?>
                        <img src="<?php echo e($bat['photo']); ?>" alt="<?php echo e($bat['name']); ?>" class="bat-photo">
                    <?php else: ?>
                        <span class="bat-photo bat-photo-fallback"><?php echo e(mb_strtoupper(mb_substr($bat['name'], 0, 1))); ?></span>
                    <?php endif; ?>
                    <div class="player-name-cell">
                        <?php if($bat['id']): ?>
                            <a href="<?php echo e(route('players.profile', \Illuminate\Support\Str::slug($bat['name']))); ?>" class="player-name-link"><?php echo e($bat['name']); ?></a>
                        <?php else: ?>
                            <span class="player-name-link"><?php echo e($bat['name']); ?></span>
                        <?php endif; ?>
                        <div class="dismissal-text"><?php echo e($bat['dismissal']); ?></div>
                    </div>
                </div>
                <div class="bat-runs"><?php echo e($bat['runs']); ?></div>
                <div><?php echo e($bat['balls']); ?></div>
                <div><?php echo e($bat['fours']); ?></div>
                <div><?php echo e($bat['sixes']); ?></div>
                <div><?php echo e($bat['sr']); ?></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div class="bat-totalrow">
            <span class="t-bold"><?php echo e(__('site.scorecard.extras')); ?></span>
            <span class="t-muted"><strong><?php echo e($innings['extras']); ?></strong> (b <?php echo e($exB); ?>, lb <?php echo e($exLb); ?>, w <?php echo e($exW); ?>, nb <?php echo e($exNb); ?>)</span>
        </div>

        <div class="bat-totalrow">
            <span class="t-bold"><?php echo e(__('site.scorecard.total')); ?></span>
            <span class="t-muted"><strong><?php echo e($innings['total']); ?></strong> (<?php echo e($innings['wickets']); ?> <?php echo e(__('site.scorecard.wickets')); ?>, <?php echo e($inningsOvers); ?> <?php echo e(__('site.scorecard.overs_short')); ?>)</span>
        </div>

        <?php if(!empty($innings['did_not_bat'])): ?>
            <div class="bat-dnb">
                <span class="bat-dnb-label"><?php echo e(__('site.scorecard.did_not_bat')); ?>:</span>
                <span class="bat-dnb-list">
                    <?php $__currentLoopData = $innings['did_not_bat']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dnb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($dnb['id']): ?>
                            <a href="<?php echo e(route('players.profile', \Illuminate\Support\Str::slug($dnb['name']))); ?>" class="player-name-link"><?php echo e($dnb['name']); ?></a><?php if(! $loop->last): ?>, <?php endif; ?>
                        <?php else: ?>
                            <span class="player-name-link"><?php echo e($dnb['name']); ?></span><?php if(! $loop->last): ?>, <?php endif; ?>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </span>
            </div>
        <?php endif; ?>
    </div>

    <?php if(count($innings['fow'])): ?>
        <div class="fow">
            <div class="fow-cols"><div><?php echo e(__('site.scorecard.fall_of_wickets')); ?></div><div><?php echo e(__('site.scorecard.score')); ?></div><div><?php echo e(__('site.scorecard.overs')); ?></div></div>
            <?php $__currentLoopData = $innings['fow']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="fow-row">
                    <div>
                        <?php if($f['id']): ?>
                            <a href="<?php echo e(route('players.profile', \Illuminate\Support\Str::slug($f['name']))); ?>" class="player-name-link"><?php echo e($f['name']); ?></a>
                        <?php else: ?>
                            <span class="player-name-link"><?php echo e($f['name']); ?></span>
                        <?php endif; ?>
                    </div>
                    <div><?php echo e($f['score']); ?></div>
                    <div><?php echo e($f['over']); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <div class="bowl-block">
        <div class="bowl-scroll">
            <table class="bowl-table">
                <thead>
                    <tr>
                        <th><?php echo e(__('site.scorecard.bowler')); ?></th>
                        <th><?php echo e(__('site.scorecard.overs')); ?></th>
                        <th><?php echo e(__('site.scorecard.maidens')); ?></th>
                        <th><?php echo e(__('site.runs')); ?></th>
                        <th><?php echo e(__('site.scorecard.wickets')); ?></th>
                        <th><?php echo e(__('site.scorecard.wides')); ?></th>
                        <th><?php echo e(__('site.scorecard.no_balls')); ?></th>
                        <th><?php echo e(__('site.scorecard.economy')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $innings['bowling']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bowl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <div class="bowler-name-cell">
                                    <?php if($bowl['id']): ?>
                                        <a href="<?php echo e(route('players.profile', \Illuminate\Support\Str::slug($bowl['name']))); ?>" class="player-name-link"><?php echo e($bowl['name']); ?></a>
                                    <?php else: ?>
                                        <span class="player-name-link"><?php echo e($bowl['name']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><?php echo e($bowl['overs']); ?></td>
                            <td><?php echo e($bowl['maidens']); ?></td>
                            <td><?php echo e($bowl['runs']); ?></td>
                            <td class="t-teal"><?php echo e($bowl['wickets']); ?></td>
                            <td><?php echo e($bowl['wides']); ?></td>
                            <td><?php echo e($bowl['noballs']); ?></td>
                            <td><?php echo e($bowl['econ']); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\scoreboard\innings.blade.php ENDPATH**/ ?>