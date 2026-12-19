<?php
    $pid = $row?->player_id ?? (is_array($row) ? ($row['player_id'] ?? '') : '');
    $nm = $row?->name ?? (is_array($row) ? ($row['name'] ?? '') : '');
    $rn = $row?->runs ?? (is_array($row) ? ($row['runs'] ?? '') : '');
    $bl = $row?->balls ?? (is_array($row) ? ($row['balls'] ?? '') : '');
    $fr = $row?->fours ?? (is_array($row) ? ($row['fours'] ?? '') : '');
    $sx = $row?->sixes ?? (is_array($row) ? ($row['sixes'] ?? '') : '');
    $ds = $row?->dismissal ?? (is_array($row) ? ($row['dismissal'] ?? '') : '');
    $flId = $row?->fielder_id ?? (is_array($row) ? ($row['fielder_id'] ?? '') : '');
    $bwId = $row?->bowler_id ?? (is_array($row) ? ($row['bowler_id'] ?? '') : '');
    $dsLower = mb_strtolower(trim((string) $ds));
    if ($dsLower === 'not out') {
        $dsKey = 'notout';
    } elseif ($dsLower === 'c&b' || str_starts_with($dsLower, 'c & b')) {
        $dsKey = 'c&b';
    } elseif ($dsLower === 'lbw' || str_starts_with($dsLower, 'lbw')) {
        $dsKey = 'lbw';
    } elseif ($dsLower === 'run out' || str_starts_with($dsLower, 'run out')) {
        $dsKey = 'runout';
    } elseif ($dsLower === 'stumped' || str_starts_with($dsLower, 'st ')) {
        $dsKey = 'stumped';
    } elseif (str_starts_with($dsLower, 'hit wicket')) {
        $dsKey = 'hitwicket';
    } elseif ($dsLower === 'did not bat' || str_starts_with($dsLower, 'did not bat')) {
        $dsKey = 'didnotbat';
    } elseif ($dsLower === 'bowled' || str_starts_with($dsLower, 'b ')) {
        $dsKey = 'bowled';
    } elseif ($dsLower === 'caught' || str_starts_with($dsLower, 'c ')) {
        $dsKey = 'caught';
    } else {
        $dsKey = '';
    }
    $batterSelect = $players->isNotEmpty() && ((string) $pid === '' || $players->contains('id', (int) $pid));
    $fieldSelect = $fieldPlayers->isNotEmpty() && ((string) $flId === '' || $fieldPlayers->contains('id', (int) $flId));
    $bowlerSelect = $fieldPlayers->isNotEmpty() && ((string) $bwId === '' || $fieldPlayers->contains('id', (int) $bwId));
?>
<tr>
    <td class="apf-st-player">
        <?php if($batterSelect): ?>
            <select name="stats[<?php echo e($side); ?>][batting][<?php echo e($i); ?>][player_id]" class="scb-bat-select">
                <option value="">-- <?php echo e(__('site.admin.select_batter')); ?> --</option>
                <?php $__currentLoopData = $players; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($pl->id); ?>" <?php if($pid == $pl->id): echo 'selected'; endif; ?>><?php echo e($pl->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        <?php else: ?>
            <input type="text" name="stats[<?php echo e($side); ?>][batting][<?php echo e($i); ?>][name]" value="<?php echo e($nm); ?>" placeholder="<?php echo e(__('site.admin.player_name')); ?>">
        <?php endif; ?>
    </td>
    <td><input type="number" name="stats[<?php echo e($side); ?>][batting][<?php echo e($i); ?>][runs]" value="<?php echo e($rn); ?>" min="0" placeholder="0"></td>
    <td><input type="number" name="stats[<?php echo e($side); ?>][batting][<?php echo e($i); ?>][balls]" value="<?php echo e($bl); ?>" min="0" placeholder="0"></td>
    <td><input type="number" name="stats[<?php echo e($side); ?>][batting][<?php echo e($i); ?>][fours]" value="<?php echo e($fr); ?>" min="0" placeholder="0"></td>
    <td><input type="number" name="stats[<?php echo e($side); ?>][batting][<?php echo e($i); ?>][sixes]" value="<?php echo e($sx); ?>" min="0" placeholder="0"></td>
    <td>
        <select name="stats[<?php echo e($side); ?>][batting][<?php echo e($i); ?>][dismissal]" class="scb-dismissal-select" onchange="updateDismissalFields(this)">
            <option value="">-- <?php echo e(__('site.admin.select_one')); ?> --</option>
            <option value="notout" <?php if($dsKey === 'notout'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.d_not_out')); ?></option>
            <option value="bowled" <?php if($dsKey === 'bowled'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.d_bowled')); ?></option>
            <option value="caught" <?php if($dsKey === 'caught'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.d_caught')); ?></option>
            <option value="lbw" <?php if($dsKey === 'lbw'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.d_lbw')); ?></option>
            <option value="runout" <?php if($dsKey === 'runout'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.d_run_out')); ?></option>
            <option value="stumped" <?php if($dsKey === 'stumped'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.d_stumped')); ?></option>
            <option value="c&b" <?php if($dsKey === 'c&b'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.d_caught_bowled')); ?></option>
            <option value="hitwicket" <?php if($dsKey === 'hitwicket'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.d_hit_wicket')); ?></option>
            <option value="didnotbat" <?php if($dsKey === 'didnotbat'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.d_did_not_bat')); ?></option>
        </select>
    </td>
    <td class="apf-st-player scb-td-fielder">
        <?php if($fieldSelect): ?>
            <select name="stats[<?php echo e($side); ?>][batting][<?php echo e($i); ?>][fielder_id]">
                <option value="">-- <?php echo e(__('site.admin.select_one')); ?> --</option>
                <?php $__currentLoopData = $fieldPlayers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($pl->id); ?>" <?php if($flId == $pl->id): echo 'selected'; endif; ?>><?php echo e($pl->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        <?php else: ?>
            <input type="text" name="stats[<?php echo e($side); ?>][batting][<?php echo e($i); ?>][fielder_name]" value="" placeholder="<?php echo e(__('site.admin.fielder')); ?>">
        <?php endif; ?>
    </td>
    <td class="apf-st-player scb-td-bowler">
        <?php if($bowlerSelect): ?>
            <select name="stats[<?php echo e($side); ?>][batting][<?php echo e($i); ?>][bowler_id]">
                <option value="">-- <?php echo e(__('site.admin.select_one')); ?> --</option>
                <?php $__currentLoopData = $fieldPlayers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($pl->id); ?>" <?php if($bwId == $pl->id): echo 'selected'; endif; ?>><?php echo e($pl->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        <?php else: ?>
            <input type="text" name="stats[<?php echo e($side); ?>][batting][<?php echo e($i); ?>][bowler_name]" value="" placeholder="<?php echo e(__('site.admin.bowler')); ?>">
        <?php endif; ?>
    </td>
    <td><button type="button" class="apf-stat-del" onclick="removeStatRow(this)"><i class="fas fa-times"></i></button></td>
</tr>
<?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\scoreboards\partials\batting-row.blade.php ENDPATH**/ ?>