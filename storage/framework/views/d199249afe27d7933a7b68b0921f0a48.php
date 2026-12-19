<?php
    $pid = $row?->player_id ?? (is_array($row) ? ($row['player_id'] ?? '') : '');
    $nm = $row?->name ?? (is_array($row) ? ($row['name'] ?? '') : '');
    $ov = $row?->overs ?? (is_array($row) ? ($row['overs'] ?? '') : '');
    $bl = $row?->balls ?? (is_array($row) ? ($row['balls'] ?? '') : '');
    $md = $row?->maidens ?? (is_array($row) ? ($row['maidens'] ?? '') : '');
    $rn = $row?->runs ?? (is_array($row) ? ($row['runs'] ?? '') : '');
    $wk = $row?->wickets ?? (is_array($row) ? ($row['wickets'] ?? '') : '');
    $wd = $row?->wides ?? (is_array($row) ? ($row['wides'] ?? '') : '');
    $nb = $row?->noballs ?? (is_array($row) ? ($row['noballs'] ?? '') : '');
    $bowlerSelect = $fieldPlayers->isNotEmpty() && ((string) $pid === '' || $fieldPlayers->contains('id', (int) $pid));
?>
<tr>
    <td class="apf-st-player">
        <?php if($bowlerSelect): ?>
            <select name="stats[<?php echo e($side); ?>][bowling][<?php echo e($i); ?>][player_id]" class="scb-bowl-select">
                <option value="">-- <?php echo e(__('site.admin.select_bowler')); ?> --</option>
                <?php $__currentLoopData = $fieldPlayers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($pl->id); ?>" <?php if($pid == $pl->id): echo 'selected'; endif; ?>><?php echo e($pl->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        <?php else: ?>
            <input type="text" name="stats[<?php echo e($side); ?>][bowling][<?php echo e($i); ?>][name]" value="<?php echo e($nm); ?>" placeholder="<?php echo e(__('site.admin.player_name')); ?>">
        <?php endif; ?>
    </td>
    <td><input type="text" name="stats[<?php echo e($side); ?>][bowling][<?php echo e($i); ?>][overs]" value="<?php echo e($ov); ?>" placeholder="3.2"></td>
    <td><input type="number" name="stats[<?php echo e($side); ?>][bowling][<?php echo e($i); ?>][balls]" value="<?php echo e($bl); ?>" min="0" placeholder="0"></td>
    <td><input type="number" name="stats[<?php echo e($side); ?>][bowling][<?php echo e($i); ?>][maidens]" value="<?php echo e($md); ?>" min="0" placeholder="0"></td>
    <td><input type="number" name="stats[<?php echo e($side); ?>][bowling][<?php echo e($i); ?>][runs]" value="<?php echo e($rn); ?>" min="0" placeholder="0"></td>
    <td><input type="number" name="stats[<?php echo e($side); ?>][bowling][<?php echo e($i); ?>][wickets]" value="<?php echo e($wk); ?>" min="0" placeholder="0"></td>
    <td><input type="number" name="stats[<?php echo e($side); ?>][bowling][<?php echo e($i); ?>][wides]" value="<?php echo e($wd); ?>" min="0" placeholder="0"></td>
    <td><input type="number" name="stats[<?php echo e($side); ?>][bowling][<?php echo e($i); ?>][noballs]" value="<?php echo e($nb); ?>" min="0" placeholder="0"></td>
    <td><button type="button" class="apf-stat-del" onclick="removeStatRow(this)"><i class="fas fa-times"></i></button></td>
</tr>
<?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\scoreboards\partials\bowling-row.blade.php ENDPATH**/ ?>