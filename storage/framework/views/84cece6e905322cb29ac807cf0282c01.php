<?php $__env->startSection('title', __('site.admin.edit_squad') . ' — Match ' . $match->match_number); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-users-viewfinder apl-title-ico"></i> <?php echo e(__('site.admin.edit_squad')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.squads.index')); ?>"><?php echo e(__('site.admin.squad')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e(__('site.admin.edit_squad')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.squads.index')); ?>" class="apl-tab">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_squads')); ?>

        </a>
        <a href="<?php echo e(route('admin.squads.edit', $match)); ?>" class="apl-tab active">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.edit_squad')); ?>

        </a>
    </div>
</div>

<?php $firstPanelKey = $teamPanels[0]['key'] ?? null; ?>

<form method="POST" action="<?php echo e(route('admin.squads.update', $match)); ?>" class="apf-card" id="sqdEditForm">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <div class="apf-heading">RCB vs <?php echo e($match->display_opponent_name); ?> — <?php echo e($match->match_date->format('d M Y')); ?></div>

    <div class="scb-info-box">
        <i class="fas fa-info-circle"></i>
        <span class="scb-info-text">Editing squads for <strong><?php echo e($match->match_name ?: ('Match ' . $match->match_number)); ?></strong> — click a team tab below to edit that team's squad separately.</span>
    </div>

    <?php if(count($teamPanels) > 1): ?>
        <div class="sqd-team-tabs" id="sqdTeamTabs">
            <?php $__currentLoopData = $teamPanels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $panel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button type="button" class="sqd-team-tab<?php echo e($panel['key'] === $firstPanelKey ? ' active' : ''); ?>" data-sqd-tab="<?php echo e($panel['key']); ?>">
                    <i class="fas fa-users"></i> <?php echo e($panel['name']); ?>

                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <?php $__currentLoopData = $teamPanels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $panel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $initialPlayingIds = old('squad.' . $panel['key'], $panel['selected']);
            $initialExtraIds = old('extras.' . $panel['key'], $panel['extras']);
        ?>
        <div class="sqd-tab-panel<?php echo e($panel['key'] === $firstPanelKey ? ' active' : ''); ?>" id="sqdTeam-<?php echo e($panel['key']); ?>">
            <div class="sqd-select-grid">
                <div class="apf-group">
                    <label><?php echo e(__('site.admin.tournament')); ?></label>
                    <select disabled>
                        <option><?php echo e($match->tournament?->name ?? 'N/A'); ?></option>
                    </select>
                </div>
                <div class="apf-group">
                    <label><?php echo e(__('site.admin.match')); ?></label>
                    <select disabled>
                        <option><?php echo e($match->match_name ?: ('Match ' . $match->match_number)); ?></option>
                    </select>
                </div>
                <div class="apf-group">
                    <label><?php echo e(__('site.admin.team')); ?></label>
                    <select disabled>
                        <option><?php echo e($panel['name']); ?></option>
                    </select>
                </div>
            </div>

            <div class="apf-group" style="margin-top: 1rem;">
                <label><?php echo e(__('site.admin.players')); ?> <span class="apf-required">*</span></label>
                <div class="apf-ms" data-ms="<?php echo e($panel['key']); ?>" data-selected="<?php echo e(implode(',', $initialPlayingIds)); ?>">
                    <div class="apf-ms-control" data-ms-control="<?php echo e($panel['key']); ?>">
                        <div class="apf-ms-selected" data-ms-selected="<?php echo e($panel['key']); ?>"></div>
                        <span class="apf-ms-placeholder" data-ms-placeholder="<?php echo e($panel['key']); ?>" data-ph-text="<?php echo e(__('site.admin.select_players')); ?>"><?php echo e(__('site.admin.select_players')); ?></span>
                        <i class="fas fa-chevron-down apf-ms-arrow"></i>
                    </div>
                    <div class="apf-ms-dropdown" data-ms-dropdown="<?php echo e($panel['key']); ?>">
                        <input type="text" class="apf-ms-search" data-ms-search="<?php echo e($panel['key']); ?>" placeholder="<?php echo e(__('site.admin.search_players')); ?>..." autocomplete="off">
                        <div class="apf-ms-options" data-ms-options="<?php echo e($panel['key']); ?>">
                            <?php $__currentLoopData = $panel['players']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="apf-ms-option" data-value="<?php echo e($pl['id']); ?>" data-name="<?php echo e($pl['name']); ?>">
                                    <span class="apf-ms-option-name"><?php echo e($pl['name']); ?></span>
                                    <?php if($pl['role']): ?>
                                        <span class="apf-ms-option-role">(<?php echo e($pl['role']); ?>)</span>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <div class="apf-ms-hidden" data-ms-hidden="<?php echo e($panel['key']); ?>"></div>
                </div>
                <div class="sqd-count-hint">
                    <span>Total players: <strong><?php echo e(count($panel['players'])); ?></strong></span>
                    <span>Selected: <strong data-ms-count="<?php echo e($panel['key']); ?>"><?php echo e(count($panel['selected'])); ?></strong></span>
                </div>
            </div>
            <div class="apf-group sqd-extra-group" data-extra-group="<?php echo e($panel['key']); ?>"
                 style="margin-top:1rem;<?php echo e(count($initialPlayingIds) === 11 ? '' : 'display:none;'); ?>">
                <label>12th, 13th, 14th Man <span class="apf-optional">(maximum 3)</span></label>
                <div class="apf-ms" data-extra-ms="<?php echo e($panel['key']); ?>" data-selected="<?php echo e(implode(',', $initialExtraIds)); ?>">
                    <div class="apf-ms-control" data-extra-control="<?php echo e($panel['key']); ?>">
                        <div class="apf-ms-selected" data-extra-selected="<?php echo e($panel['key']); ?>"></div>
                        <span class="apf-ms-placeholder" data-extra-placeholder="<?php echo e($panel['key']); ?>" data-ph-text="Select extra players">Select extra players</span>
                        <i class="fas fa-chevron-down apf-ms-arrow"></i>
                    </div>
                    <div class="apf-ms-dropdown" data-extra-dropdown="<?php echo e($panel['key']); ?>">
                        <input type="text" class="apf-ms-search" data-extra-search="<?php echo e($panel['key']); ?>" placeholder="Search players..." autocomplete="off">
                        <div class="apf-ms-options" data-extra-options="<?php echo e($panel['key']); ?>">
                            <?php $__currentLoopData = $panel['players']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="apf-ms-option" data-value="<?php echo e($pl['id']); ?>" data-name="<?php echo e($pl['name']); ?>">
                                    <span class="apf-ms-option-name"><?php echo e($pl['name']); ?></span>
                                    <?php if($pl['role']): ?>
                                        <span class="apf-ms-option-role">(<?php echo e($pl['role']); ?>)</span>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <div class="apf-ms-hidden" data-extra-hidden="<?php echo e($panel['key']); ?>"></div>
                </div>
                <div class="sqd-count-hint">
                    <span>Selected extra players: <strong data-extra-count="<?php echo e($panel['key']); ?>"><?php echo e(count($initialExtraIds)); ?></strong>/3</span>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div class="apf-actions">
        <a href="<?php echo e(route('admin.squads.index')); ?>" class="apf-cancel">
            <i class="fas fa-arrow-left"></i> <?php echo e(__('site.admin.cancel')); ?>

        </a>
        <button type="submit" class="apf-submit">
            <i class="fas fa-save"></i> <?php echo e(__('site.admin.save')); ?>

        </button>
    </div>
</form>

<script>
window.__sqdState = {};
window.__sqdExtras = {};

function sqdRenderChips(state) {
    var wrap = state.el.querySelector('[data-ms-selected]');
    var hidden = state.el.querySelector('[data-ms-hidden]');
    var placeholder = state.el.querySelector('.apf-ms-placeholder');
    wrap.innerHTML = '';
    hidden.innerHTML = '';
    state.selected.forEach(function (p, i) {
        var chip = document.createElement('span');
        chip.className = 'apf-ms-chip';
        chip.innerHTML = p.name + ' <button type="button" class="apf-ms-remove" data-index="' + i + '">&times;</button>';
        wrap.appendChild(chip);
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'squad[' + state.key + '][]';
        input.value = p.id;
        hidden.appendChild(input);
    });
    placeholder.style.display = state.selected.length ? 'none' : '';
    placeholder.textContent = placeholder.getAttribute('data-ph-text') || '';
    var counter = document.querySelector('[data-ms-count="' + state.key + '"]');
    if (counter) counter.textContent = state.selected.length;
    sqdApplyVisibility(state);
    sqdUpdateStages(state.key);
}

function sqdApplyVisibility(state) {
    state.el.querySelectorAll('.apf-ms-option').forEach(function (opt) {
        var val = String(opt.getAttribute('data-value'));
        var isSelected = state.selected.some(function (p) { return p.id === val; });
        opt.classList.toggle('selected', isSelected);
        var matchesSearch = opt.getAttribute('data-name').toLowerCase().indexOf(state.search) >= 0;
        opt.style.display = (isSelected || !matchesSearch) ? 'none' : '';
    });
}

function sqdToggleOption(state, opt) {
    var id = String(opt.getAttribute('data-value'));
    var name = opt.getAttribute('data-name');
    var idx = state.selected.findIndex(function (p) { return p.id === id; });
    if (idx >= 0) { state.selected.splice(idx, 1); }
    else if (state.selected.length >= 11) return;
    else { state.selected.push({ id: id, name: name }); }
    state.search = '';
    var search = state.el.querySelector('.apf-ms-search');
    if (search) search.value = '';
    sqdRenderChips(state);
    if (state.selected.length < 11) {
        state.el.querySelector('[data-ms-dropdown]').classList.add('open');
        if (search) search.focus();
    }
}

function sqdApplyExtraVisibility(state) {
    var playing = window.__sqdState[state.key]?.selected || [];
    state.el.querySelectorAll('.apf-ms-option').forEach(function (opt) {
        var id = String(opt.getAttribute('data-value'));
        var inPlaying = playing.some(function (p) { return p.id === id; });
        var isSelected = state.selected.some(function (p) { return p.id === id; });
        var matchesSearch = opt.getAttribute('data-name').toLowerCase().indexOf(state.search) >= 0;
        opt.style.display = (inPlaying || isSelected || !matchesSearch) ? 'none' : '';
    });
}

function sqdRenderExtras(state) {
    var wrap = state.el.querySelector('[data-extra-selected]');
    var hidden = state.el.querySelector('[data-extra-hidden]');
    var placeholder = state.el.querySelector('.apf-ms-placeholder');
    wrap.innerHTML = '';
    hidden.innerHTML = '';
    state.selected.forEach(function (player, index) {
        var chip = document.createElement('span');
        chip.className = 'apf-ms-chip';
        chip.innerHTML = player.name + ' <button type="button" class="apf-ms-remove" data-extra-index="' + index + '">&times;</button>';
        wrap.appendChild(chip);
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'extras[' + state.key + '][]';
        input.value = player.id;
        hidden.appendChild(input);
    });
    placeholder.style.display = state.selected.length ? 'none' : '';
    var counter = document.querySelector('[data-extra-count="' + state.key + '"]');
    if (counter) counter.textContent = state.selected.length;
    sqdApplyExtraVisibility(state);
}

function sqdUpdateStages(key) {
    var main = window.__sqdState[key];
    var extra = window.__sqdExtras[key];
    var complete = main.selected.length === 11;
    var extraGroup = document.querySelector('[data-extra-group="' + key + '"]');
    var mainDropdown = main.el.querySelector('[data-ms-dropdown]');
    var extraDropdown = extra.el.querySelector('[data-extra-dropdown]');

    extraGroup.style.display = complete ? '' : 'none';
    main.el.classList.toggle('is-full', complete);
    main.el.querySelector('[data-ms-control]').setAttribute('aria-disabled', complete ? 'true' : 'false');

    if (!complete) {
        mainDropdown.classList.remove('open');
        extraDropdown.classList.remove('open');
        if (extra.selected.length) {
            extra.selected = [];
            extra.search = '';
            var search = extra.el.querySelector('.apf-ms-search');
            if (search) search.value = '';
            sqdRenderExtras(extra);
        }
    }
    sqdApplyExtraVisibility(extra);
}

function sqdToggleExtra(state, opt) {
    var id = String(opt.getAttribute('data-value'));
    var name = opt.getAttribute('data-name');
    var idx = state.selected.findIndex(function (p) { return p.id === id; });
    if (idx >= 0) state.selected.splice(idx, 1);
    else if (state.selected.length < 3) state.selected.push({ id: id, name: name });
    else return;

    state.search = '';
    var search = state.el.querySelector('.apf-ms-search');
    if (search) search.value = '';
    sqdRenderExtras(state);
    var dropdown = state.el.querySelector('[data-extra-dropdown]');
    if (state.selected.length < 3) {
        dropdown.classList.add('open');
        if (search) search.focus();
    } else {
        dropdown.classList.remove('open');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.apf-ms[data-ms]').forEach(function (ms) {
        var key = ms.getAttribute('data-ms');
        var state = {
            key: key,
            el: ms,
            search: '',
            selected: []
        };

        (ms.getAttribute('data-selected') || '').split(',').forEach(function (id) {
            id = id.trim();
            if (!id) return;
            var opt = ms.querySelector('.apf-ms-option[data-value="' + id + '"]');
            state.selected.push({ id: id, name: opt ? opt.getAttribute('data-name') : id });
        });

        window.__sqdState[key] = state;

        var extraEl = document.querySelector('[data-extra-ms="' + key + '"]');
        var extraState = {
            key: key,
            el: extraEl,
            search: '',
            selected: []
        };
        (extraEl.getAttribute('data-selected') || '').split(',').forEach(function (id) {
            id = id.trim();
            if (!id) return;
            var opt = extraEl.querySelector('.apf-ms-option[data-value="' + id + '"]');
            extraState.selected.push({ id: id, name: opt ? opt.getAttribute('data-name') : id });
        });
        window.__sqdExtras[key] = extraState;

        sqdRenderChips(state);
        sqdRenderExtras(extraState);

        var control = ms.querySelector('[data-ms-control]');
        var dropdown = ms.querySelector('[data-ms-dropdown]');
        var search = ms.querySelector('.apf-ms-search');

        control.addEventListener('click', function () {
            if (state.selected.length >= 11) return;
            dropdown.classList.toggle('open');
            if (dropdown.classList.contains('open') && search) { search.focus(); }
        });

        document.addEventListener('click', function (e) {
            if (!ms.contains(e.target)) { dropdown.classList.remove('open'); }
        });

        ms.querySelector('[data-ms-options]').addEventListener('click', function (e) {
            var opt = e.target.closest('.apf-ms-option');
            if (opt) sqdToggleOption(state, opt);
        });

        ms.querySelector('[data-ms-selected]').addEventListener('click', function (e) {
            var btn = e.target.closest('.apf-ms-remove');
            if (btn) {
                e.stopPropagation();
                state.selected.splice(parseInt(btn.getAttribute('data-index'), 10), 1);
                sqdRenderChips(state);
                if (state.selected.length < 11) {
                    dropdown.classList.add('open');
                    if (search) search.focus();
                }
            }
        });

        if (search) {
            search.addEventListener('input', function () {
                state.search = this.value.toLowerCase();
                sqdApplyVisibility(state);
            });
        }

        var extraControl = extraEl.querySelector('[data-extra-control]');
        var extraDropdown = extraEl.querySelector('[data-extra-dropdown]');
        var extraSearch = extraEl.querySelector('.apf-ms-search');
        extraControl.addEventListener('click', function () {
            if (state.selected.length !== 11) return;
            extraDropdown.classList.toggle('open');
            if (extraDropdown.classList.contains('open') && extraSearch) extraSearch.focus();
        });
        extraEl.querySelector('[data-extra-options]').addEventListener('click', function (e) {
            var opt = e.target.closest('.apf-ms-option');
            if (opt) sqdToggleExtra(extraState, opt);
        });
        extraEl.querySelector('[data-extra-selected]').addEventListener('click', function (e) {
            var btn = e.target.closest('[data-extra-index]');
            if (!btn) return;
            e.stopPropagation();
            extraState.selected.splice(parseInt(btn.getAttribute('data-extra-index'), 10), 1);
            sqdRenderExtras(extraState);
            extraDropdown.classList.add('open');
            if (extraSearch) extraSearch.focus();
        });
        extraSearch.addEventListener('input', function () {
            extraState.search = this.value.toLowerCase();
            sqdApplyExtraVisibility(extraState);
        });
        document.addEventListener('click', function (e) {
            if (!extraEl.contains(e.target)) extraDropdown.classList.remove('open');
        });
    });

    document.querySelectorAll('.sqd-team-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.sqd-team-tab').forEach(function (t) { t.classList.remove('active'); });
            tab.classList.add('active');
            document.querySelectorAll('.sqd-tab-panel').forEach(function (p) { p.classList.remove('active'); });
            var panel = document.getElementById('sqdTeam-' + tab.getAttribute('data-sqd-tab'));
            if (panel) panel.classList.add('active');
        });
    });

    var form = document.getElementById('sqdEditForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            var extraValid = true;
            Object.keys(window.__sqdExtras).forEach(function (key) {
                var extras = window.__sqdExtras[key].selected;
                var playing = window.__sqdState[key].selected;
                if (extras.length > 3 || (extras.length && playing.length !== 11)) extraValid = false;
                if (extras.some(function (p) {
                    return playing.some(function (mainPlayer) { return mainPlayer.id === p.id; });
                })) extraValid = false;
            });
            if (!extraValid) {
                e.preventDefault();
                alert('Maximum 3 extra players are allowed.');
                return;
            }
            var total = 0;
            Object.keys(window.__sqdState).forEach(function (k) {
                total += window.__sqdState[k].selected.length;
            });
            if (total === 0) {
                e.preventDefault();
                alert('Please select at least one Player!');
            }
        });
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\squads\form.blade.php ENDPATH**/ ?>