<?php $__env->startSection('title', $tournament->exists ? __('site.admin.edit') . ' — ' . $tournament->name : __('site.admin.add_tournament')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-trophy apl-title-ico"></i> <?php echo e($tournament->exists ? __('site.admin.edit') : __('site.admin.add_tournament')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.tournaments.index')); ?>"><?php echo e(__('site.admin.tournaments')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e($tournament->exists ? __('site.admin.edit') : __('site.admin.add_tournament')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.tournaments.index')); ?>" class="apl-tab">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_tournaments')); ?>

        </a>
        <a href="<?php echo e(route('admin.tournaments.create')); ?>" class="apl-tab <?php echo e(!$tournament->exists ? 'active' : ''); ?>">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_tournament')); ?>

        </a>
    </div>
</div>

<form method="POST"
      action="<?php echo e($tournament->exists ? route('admin.tournaments.update', $tournament) : route('admin.tournaments.store')); ?>"
      class="apf-card">
    <?php echo csrf_field(); ?>
    <?php if($tournament->exists): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.name_en')); ?> <span class="apf-required">*</span></label>
            <input type="text" name="name" value="<?php echo e(old('name', $tournament->name)); ?>" required placeholder="Enter tournament name in English">
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.name_bn')); ?></label>
            <input type="text" name="name_bn" value="<?php echo e(old('name_bn', $tournament->name_bn)); ?>" placeholder="বাংলায় নাম লিখুন">
        </div>
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.sort_order')); ?></label>
            <input type="number" name="sort_order" value="<?php echo e(old('sort_order', $tournament->sort_order)); ?>">
        </div>
    </div>

    <div class="apf-group" style="margin-bottom:18px;">
        <label><?php echo e(__('site.admin.teams')); ?></label>
        <div class="apf-ms" id="trnMultiSelect">
            <div class="apf-ms-control" id="trnMsControl">
                <div class="apf-ms-selected" id="trnMsSelected"></div>
                <span class="apf-ms-placeholder" data-placeholder="<?php echo e(__('site.admin.select_teams')); ?>"><?php echo e(__('site.admin.select_teams')); ?></span>
                <i class="fas fa-chevron-down apf-ms-arrow"></i>
            </div>
            <div class="apf-ms-dropdown" id="trnMsDropdown">
                <input type="text" class="apf-ms-search" id="trnMsSearch" placeholder="<?php echo e(__('site.admin.search_players')); ?>..." autocomplete="off">
                <div class="apf-ms-options" id="trnMsOptions">
                    <?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="apf-ms-option" data-value="<?php echo e($team->id); ?>" data-name="<?php echo e($team->name); ?>">
                            <span class="apf-ms-option-name"><?php echo e($team->name); ?></span>
                            <?php if($team->is_rcb): ?>
                                <span class="apf-ms-option-team">RCB</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
        <div id="trnMsHidden"></div>
        <p class="apf-hint"><?php echo e(__('site.admin.tournament_teams_hint')); ?></p>
    </div>

    <div class="apf-group" style="margin-bottom:18px;">
        <label><?php echo e(__('site.admin.status')); ?></label>
        <?php echo $__env->make('backend.partials.status-control', [
            'statusName' => 'is_active',
            'statusId' => 'tournamentStatus',
            'statusActive' => (bool) old('is_active', $tournament->is_active ?? true),
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    <div class="apf-actions">
        <a href="<?php echo e(route('admin.tournaments.index')); ?>" class="apf-cancel">
            <i class="fas fa-arrow-left"></i> <?php echo e(__('site.admin.cancel')); ?>

        </a>
        <button type="reset" class="apf-reset">
            <i class="fas fa-undo-alt"></i> <?php echo e(__('site.admin.reset')); ?>

        </button>
        <button type="submit" class="apf-submit">
            <i class="fas fa-save"></i> <?php echo e(__('site.admin.save')); ?>

        </button>
    </div>
</form>

<script>
var trnSelectedTeams = [];
var trnMsSearchQuery = '';

<?php
    $trnPresetTeams = $teams->whereIn('id', old('team_ids', $selectedTeamIds));
?>
<?php $__currentLoopData = $trnPresetTeams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    trnSelectedTeams.push({ id: '<?php echo e($team->id); ?>', name: <?php echo \Illuminate\Support\Js::from($team->name)->toHtml() ?> });
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

function trnRenderChips() {
    var wrap = document.getElementById('trnMsSelected');
    var hidden = document.getElementById('trnMsHidden');
    var placeholder = document.querySelector('#trnMsControl .apf-ms-placeholder');
    wrap.innerHTML = '';
    hidden.innerHTML = '';
    trnSelectedTeams.forEach(function (t, i) {
        var chip = document.createElement('span');
        chip.className = 'apf-ms-chip';
        chip.innerHTML = t.name + ' <button type="button" class="apf-ms-remove" data-index="' + i + '">&times;</button>';
        wrap.appendChild(chip);
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'team_ids[]';
        input.value = t.id;
        hidden.appendChild(input);
    });
    if (placeholder) placeholder.style.display = trnSelectedTeams.length ? 'none' : '';
    trnApplyOptionVisibility();
}

function trnApplyOptionVisibility() {
    document.querySelectorAll('#trnMsOptions .apf-ms-option').forEach(function (opt) {
        var val = String(opt.getAttribute('data-value'));
        var isSelected = trnSelectedTeams.some(function (t) { return t.id === val; });
        opt.classList.toggle('selected', isSelected);
        var matchesSearch = opt.getAttribute('data-name').toLowerCase().indexOf(trnMsSearchQuery) >= 0;
        opt.style.display = (isSelected || !matchesSearch) ? 'none' : '';
    });
}

function trnToggleOption(opt) {
    var id = String(opt.getAttribute('data-value'));
    var name = opt.getAttribute('data-name');
    var idx = trnSelectedTeams.findIndex(function (t) { return t.id === id; });
    if (idx >= 0) { trnSelectedTeams.splice(idx, 1); }
    else { trnSelectedTeams.push({ id: id, name: name }); }
    trnRenderChips();
}

document.addEventListener('DOMContentLoaded', function () {
    trnRenderChips();

    var control = document.getElementById('trnMsControl');
    var dropdown = document.getElementById('trnMsDropdown');
    var search = document.getElementById('trnMsSearch');

    control.addEventListener('click', function () {
        dropdown.classList.toggle('open');
        if (dropdown.classList.contains('open') && search) { search.focus(); }
    });

    document.addEventListener('click', function (e) {
        var ms = document.getElementById('trnMultiSelect');
        if (ms && !ms.contains(e.target)) { dropdown.classList.remove('open'); }
    });

    document.getElementById('trnMsOptions').addEventListener('click', function (e) {
        var opt = e.target.closest('.apf-ms-option');
        if (opt) trnToggleOption(opt);
    });

    document.getElementById('trnMsSelected').addEventListener('click', function (e) {
        var btn = e.target.closest('.apf-ms-remove');
        if (btn) {
            e.stopPropagation();
            trnSelectedTeams.splice(parseInt(btn.getAttribute('data-index'), 10), 1);
            trnRenderChips();
        }
    });

    if (search) {
        search.addEventListener('input', function () {
            trnMsSearchQuery = this.value.toLowerCase();
            trnApplyOptionVisibility();
        });
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\tournaments\form.blade.php ENDPATH**/ ?>