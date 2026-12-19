<?php
    $on = $row?->over_number ?? (is_array($row) ? ($row['over_number'] ?? '') : '');
    $sa = $row?->score_at ?? (is_array($row) ? ($row['score_at'] ?? '') : '');
    $bn = $row?->ball_number ?? (is_array($row) ? ($row['ball_number'] ?? '') : '');
    $br = $row?->ball_per_run ?? (is_array($row) ? ($row['ball_per_run'] ?? '') : '');
    $ds = $row?->description ?? (is_array($row) ? ($row['description'] ?? '') : '');
?>
<tr>
    <td><input type="text" name="commentary[<?php echo e($side); ?>][<?php echo e($i); ?>][over_number]" value="<?php echo e($on); ?>" placeholder="12.3"></td>
    <td><input type="text" name="commentary[<?php echo e($side); ?>][<?php echo e($i); ?>][score_at]" value="<?php echo e($sa); ?>" placeholder="120/3"></td>
    <td><input type="text" name="commentary[<?php echo e($side); ?>][<?php echo e($i); ?>][ball_number]" value="<?php echo e($bn); ?>" placeholder="12.3"></td>
    <td><input type="text" name="commentary[<?php echo e($side); ?>][<?php echo e($i); ?>][ball_per_run]" value="<?php echo e($br); ?>" placeholder="0, 1, 4, 6"></td>
    <td class="apf-st-wide"><textarea name="commentary[<?php echo e($side); ?>][<?php echo e($i); ?>][description]" rows="2" placeholder="..."><?php echo e($ds); ?></textarea></td>
    <td><button type="button" class="apf-stat-del" onclick="removeStatRow(this)"><i class="fas fa-times"></i></button></td>
</tr>
<?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\scoreboards\partials\commentary-row.blade.php ENDPATH**/ ?>