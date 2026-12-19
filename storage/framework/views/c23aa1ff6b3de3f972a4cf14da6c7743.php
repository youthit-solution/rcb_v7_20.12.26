<?php $__env->startSection('title', $team->exists ? __('site.admin.edit') . ' — ' . $team->name : __('site.admin.add_team')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-plus-circle apl-title-ico"></i> <?php echo e($team->exists ? __('site.admin.edit') : __('site.admin.add_team')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.teams.index')); ?>"><?php echo e(__('site.admin.total_teams')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e($team->exists ? __('site.admin.edit') : __('site.admin.add_team')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.teams.index')); ?>" class="apl-tab">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_teams')); ?>

        </a>
        <a href="<?php echo e(route('admin.teams.create')); ?>" class="apl-tab <?php echo e(!$team->exists ? 'active' : ''); ?>">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_team')); ?>

        </a>
    </div>
    <a href="<?php echo e(route('admin.teams.create')); ?>" class="apf-add-btn">
        <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_team')); ?>

    </a>
</div>

<form method="POST" enctype="multipart/form-data" id="teamForm"
      action="<?php echo e($team->exists ? route('admin.teams.update', $team) : route('admin.teams.store')); ?>"
      class="apf-card">
    <?php echo csrf_field(); ?>
    <?php if($team->exists): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <h3 class="apf-card-title"><i class="fas fa-info-circle apf-title-ico"></i> <?php echo e(__('site.admin.team_information')); ?></h3>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.name_en')); ?> <span class="apf-required">*</span></label>
            <input type="text" name="name" id="name" value="<?php echo e(old('name', $team->name)); ?>" placeholder="e.g., Dhaka Tigers" required>
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.name_bn')); ?> <span class="apf-required">*</span></label>
            <input type="text" name="name_bn" id="name_bn" value="<?php echo e(old('name_bn', $team->name_bn)); ?>" placeholder="ঢাকা টাইগার্স" required>
        </div>
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.short_name')); ?> <span class="apf-optional">(<?php echo e(__('site.admin.optional')); ?>)</span></label>
            <input type="text" name="short_name" maxlength="20" value="<?php echo e(old('short_name', $team->short_name)); ?>" placeholder="e.g., RCB">
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.short_name_bn')); ?> <span class="apf-optional">(<?php echo e(__('site.admin.optional')); ?>)</span></label>
            <input type="text" name="short_name_bn" maxlength="20" value="<?php echo e(old('short_name_bn', $team->short_name_bn)); ?>" placeholder="আরসিবি">
        </div>
		
        <div class="apf-group">
            <label><?php echo e(__('site.admin.location')); ?> <span class="apf-optional">(<?php echo e(__('site.admin.optional')); ?>)</span></label>
            <input type="text" name="location" maxlength="30" value="<?php echo e(old('location', $team->location)); ?>" placeholder="Mirpur, Dhaka">
        </div>		
		
		
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.players')); ?> <span class="apf-required">*</span></label>
            <div class="apf-ms" id="playerMultiSelect">
                <div class="apf-ms-control" id="apfMsControl">
                    <div class="apf-ms-selected" id="apfMsSelected"></div>
                    <span class="apf-ms-placeholder" data-placeholder="<?php echo e(__('site.admin.select_players')); ?>"><?php echo e(__('site.admin.select_players')); ?></span>
                    <i class="fas fa-chevron-down apf-ms-arrow"></i>
                </div>
                <div class="apf-ms-dropdown" id="apfMsDropdown">
                    <input type="text" class="apf-ms-search" id="apfMsSearch" placeholder="<?php echo e(__('site.admin.search_players')); ?>..." autocomplete="off">
                    <div class="apf-ms-options" id="apfMsOptions">
                        <?php $__currentLoopData = $players; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $player): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="apf-ms-option <?php echo e($player->team_id === $team->id ? 'selected' : ''); ?>" data-value="<?php echo e($player->id); ?>" data-name="<?php echo e($player->name); ?>" <?php if($player->team && $player->team_id !== $team->id): ?> data-team="<?php echo e($player->team->name); ?>" <?php endif; ?>>
                                <span class="apf-ms-option-name"><?php echo e($player->name); ?></span>
                                <?php if($player->role): ?>
                                    <span class="apf-ms-option-role">(<?php echo e($player->role); ?>)</span>
                                <?php endif; ?>
                                <?php if($player->team && $player->team_id !== $team->id): ?>
                                    <span class="apf-ms-option-team"><?php echo e($player->team->name); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
            <input type="hidden" name="player_ids_present" value="1">
            <div id="apfMsHidden"></div>
            <p class="apf-hint"><?php echo e(__('site.admin.select_players_hint')); ?></p>
        </div>
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.team_logo')); ?></label>
            <div class="apf-upload">
                <div class="apf-upload-btn-wrap">
                    <div class="apf-upload-btn">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span><?php echo e(__('site.admin.choose_image')); ?></span>
                    </div>
                    <input type="file" name="logo" id="logo" accept="image/*" onchange="previewLogo(event)">
                </div>
                <div class="apf-preview-wrap">
                    <?php if($team->logo_url): ?>
                        <img id="logoPreview" src="<?php echo e($team->logo_url); ?>" alt="Preview" class="apf-preview">
                    <?php else: ?>
                        <img id="logoPreview" src="<?php echo e(asset('images/user_profile.webp')); ?>" alt="Preview" class="apf-preview">
                    <?php endif; ?>
                </div>
            </div>
            <div class="apf-file-name" id="logoFileName"></div>
            <p class="apf-hint">200x200px — JPG, PNG, WEBP, SVG, GIF</p>
        </div>
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.status')); ?></label>
            <div class="apf-radios">
                <label class="apf-status-radio">
                    <input type="radio" name="status" value="1" <?php echo e(old('status', $team->exists ? (string) (int) $team->status : '1') !== '0' ? 'checked' : ''); ?>>
                    <span><?php echo e(__('site.admin.active')); ?></span>
                </label>
                <label class="apf-status-radio">
                    <input type="radio" name="status" value="0" <?php echo e(old('status') === '0' ? 'checked' : ''); ?>>
                    <span><?php echo e(__('site.admin.inactive')); ?></span>
                </label>
            </div>
        </div>
    </div>

    <div class="apf-actions">
        <a href="<?php echo e(route('admin.teams.index')); ?>" class="apf-cancel">
            <i class="fas fa-arrow-left"></i> <?php echo e(__('site.admin.cancel')); ?>

        </a>
        <button type="reset" class="apf-reset" onclick="return resetTeamForm()">
            <i class="fas fa-undo-alt"></i> <?php echo e(__('site.admin.reset')); ?>

        </button>
        <button type="submit" class="apf-submit">
            <i class="fas fa-save"></i> <?php echo e(__('site.admin.save_team')); ?>

        </button>
    </div>
</form>

<script>
var apfSelectedPlayers = [];
var apfMsSearchQuery = '';

<?php if($team->exists): ?>
    <?php $__currentLoopData = $players->where('team_id', $team->id); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $player): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        apfSelectedPlayers.push({ id: '<?php echo e($player->id); ?>', name: <?php echo \Illuminate\Support\Js::from($player->name)->toHtml() ?> });
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>

function apfRenderChips() {
    var wrap = document.getElementById('apfMsSelected');
    var hidden = document.getElementById('apfMsHidden');
    var placeholder = document.querySelector('#apfMsControl .apf-ms-placeholder');
    wrap.innerHTML = '';
    hidden.innerHTML = '';
    apfSelectedPlayers.forEach(function (p, i) {
        var chip = document.createElement('span');
        chip.className = 'apf-ms-chip';
        chip.innerHTML = p.name + ' <button type="button" class="apf-ms-remove" data-index="' + i + '">&times;</button>';
        wrap.appendChild(chip);
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'player_ids[]';
        input.value = p.id;
        hidden.appendChild(input);
    });
    if (placeholder) placeholder.style.display = apfSelectedPlayers.length ? 'none' : '';
    apfApplyOptionVisibility();
}

function apfApplyOptionVisibility() {
    document.querySelectorAll('.apf-ms-option').forEach(function (opt) {
        var val = String(opt.getAttribute('data-value'));
        var isSelected = apfSelectedPlayers.some(function (p) { return p.id === val; });
        opt.classList.toggle('selected', isSelected);
        var matchesSearch = opt.getAttribute('data-name').toLowerCase().indexOf(apfMsSearchQuery) >= 0;
        opt.style.display = (isSelected || !matchesSearch) ? 'none' : '';
    });
}

function apfToggleOption(opt) {
    var id = String(opt.getAttribute('data-value'));
    var name = opt.getAttribute('data-name');
    var idx = apfSelectedPlayers.findIndex(function (p) { return p.id === id; });
    if (idx >= 0) { apfSelectedPlayers.splice(idx, 1); }
    else { apfSelectedPlayers.push({ id: id, name: name }); }
    apfRenderChips();
}

document.addEventListener('DOMContentLoaded', function () {
    apfRenderChips();

    var control = document.getElementById('apfMsControl');
    var dropdown = document.getElementById('apfMsDropdown');
    var search = document.getElementById('apfMsSearch');

    control.addEventListener('click', function () {
        dropdown.classList.toggle('open');
        if (dropdown.classList.contains('open') && search) { search.focus(); }
    });

    document.addEventListener('click', function (e) {
        var ms = document.getElementById('playerMultiSelect');
        if (ms && !ms.contains(e.target)) { dropdown.classList.remove('open'); }
    });

    document.getElementById('apfMsOptions').addEventListener('click', function (e) {
        var opt = e.target.closest('.apf-ms-option');
        if (opt) apfToggleOption(opt);
    });

    document.getElementById('apfMsSelected').addEventListener('click', function (e) {
        var btn = e.target.closest('.apf-ms-remove');
        if (btn) {
            e.stopPropagation();
            apfSelectedPlayers.splice(parseInt(btn.getAttribute('data-index'), 10), 1);
            apfRenderChips();
        }
    });

    if (search) {
        search.addEventListener('input', function () {
            apfMsSearchQuery = this.value.toLowerCase();
            apfApplyOptionVisibility();
        });
    }
});

function previewLogo(event) {
    var input = event.target;
    var preview = document.getElementById('logoPreview');
    var name = document.getElementById('logoFileName');
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            if (preview) preview.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
        if (name) name.textContent = 'Selected: ' + input.files[0].name + ' (' + (input.files[0].size / 1024).toFixed(1) + ' KB)';
    } else {
        if (preview) preview.src = '<?php echo e(asset('images/user_profile.webp')); ?>';
        if (name) name.textContent = '';
    }
}

function resetTeamForm() {
    if (!confirm('Are you sure you want to reset all fields?')) return false;
    apfSelectedPlayers = [];
    apfRenderChips();
    var preview = document.getElementById('logoPreview');
    if (preview) preview.src = '<?php echo e(asset('images/user_profile.webp')); ?>';
    var name = document.getElementById('logoFileName');
    if (name) name.textContent = '';
    var active = document.querySelector('input[name="status"][value="1"]');
    if (active) active.checked = true;
    return true;
}

document.getElementById('teamForm').addEventListener('submit', function (e) {
    var name = document.getElementById('name').value.trim();
    var nameBn = document.getElementById('name_bn').value.trim();
    if (!name || !nameBn) {
        alert('Please enter both English and Bangla team names.');
        e.preventDefault();
        return;
    }
    if (apfSelectedPlayers.length === 0) {
        alert('Please select at least one player for this team.');
        e.preventDefault();
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\teams\form.blade.php ENDPATH**/ ?>