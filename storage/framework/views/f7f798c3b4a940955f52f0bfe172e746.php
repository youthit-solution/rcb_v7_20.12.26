<?php
    $pid = $row?->player_id ?? (is_array($row) ? ($row['player_id'] ?? '') : '');
    $nm = $row?->name ?? (is_array($row) ? ($row['name'] ?? '') : '');
    $sc = $row?->score ?? (is_array($row) ? ($row['score'] ?? '') : '');
    $wn = $row?->wicket_no ?? (is_array($row) ? ($row['wicket_no'] ?? '') : '');
    $ov = $row?->over ?? (is_array($row) ? ($row['over'] ?? '') : '');
    $outSelect = $players->isNotEmpty() && ((string) $pid === '' || $players->contains('id', (int) $pid));
?>
<tr>
    <td><input type="number" name="fow[<?php echo e($side); ?>][<?php echo e($i); ?>][score]" value="<?php echo e($sc); ?>" min="0" placeholder="0"></td>
    <td><input type="number" name="fow[<?php echo e($side); ?>][<?php echo e($i); ?>][wicket_no]" value="<?php echo e($wn); ?>" min="1" placeholder="1"></td>
    <td class="apf-st-player">
        <?php if($outSelect): ?>
            <select name="fow[<?php echo e($side); ?>][<?php echo e($i); ?>][player_id]">
                <option value="">-- <?php echo e(__('site.admin.select_one')); ?> --</option>
                <?php $__currentLoopData = $players; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($pl->id); ?>" <?php if($pid == $pl->id): echo 'selected'; endif; ?>><?php echo e($pl->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        <?php else: ?>
            <input type="text" name="fow[<?php echo e($side); ?>][<?php echo e($i); ?>][name]" value="<?php echo e($nm); ?>" placeholder="<?php echo e(__('site.admin.player_out')); ?>">
        <?php endif; ?>
    </td>
    <td><input type="text" name="fow[<?php echo e($side); ?>][<?php echo e($i); ?>][over]" value="<?php echo e($ov); ?>" placeholder="12.3"></td>
    <td><button type="button" class="apf-stat-del" onclick="removeStatRow(this)"><i class="fas fa-times"></i></button></td>
</tr>
<?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\scoreboards\partials\fow-row.blade.php ENDPATH**/ ?>