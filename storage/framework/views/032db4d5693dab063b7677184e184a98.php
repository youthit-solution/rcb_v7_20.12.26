<?php $__env->startSection('title', __('site.admin.add_squad')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-users-viewfinder apl-title-ico"></i> <?php echo e(__('site.admin.add_squad')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.squads.index')); ?>"><?php echo e(__('site.admin.squad')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e(__('site.admin.add_squad')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.squads.index')); ?>" class="apl-tab">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_squads')); ?>

        </a>
        <a href="<?php echo e(route('admin.squads.create')); ?>" class="apl-tab active">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_squad')); ?>

        </a>
    </div>
    <a href="<?php echo e(route('admin.squads.create')); ?>" class="apl-addbtn">
        <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_squad')); ?>

    </a>
</div>

<?php
    $sqdMatchesData = $tournaments->mapWithKeys(function ($tournament) {
        return [$tournament->id => $tournament->matches->map(function ($m) {
            $label = ($m->match_number ? str_pad($m->match_number, 4, '0', STR_PAD_LEFT) : '—')
                . ' — ' . ($m->match_name ?: ('RCB vs ' . $m->display_opponent_name))
                . ' (' . $m->match_date->format('d M Y') . ')';
            return [
                'id' => $m->id,
                'label' => $label,
                'opponent_id' => $m->opponent_team_id,
                'opponent_name' => $m->display_opponent_name,
                'squad_team_ids' => $m->squad->pluck('team_id')->filter()->map(fn ($id) => (int) $id)->unique()->values()->all(),
                'edit_url' => route('admin.squads.edit', $m->id),
            ];
        })->values()->all()];
    })->all();
    $sqdTexts = [
        'selectMatch' => __('site.admin.select_match'),
        'selectTeam' => __('site.admin.select_team'),
        'selectTeamFirst' => __('site.admin.select_team_first'),
        'selectTeamToLoad' => __('site.admin.select_team_to_load'),
        'selectPlayers' => __('site.admin.select_players'),
        'noPlayers' => __('site.admin.no_players_for_team'),
        'playersFound' => __('site.admin.players_found'),
    ];
?>

<form method="POST" action="<?php echo e(route('admin.squads.store')); ?>" class="apf-card" id="sqdCreateForm">
    <?php echo csrf_field(); ?>
    <div class="apf-card-title"><?php echo e(__('site.admin.squad_information')); ?></div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.tournament')); ?> <span class="apf-required">*</span></label>
            <select id="sqdTournament" required>
                <option value=""><?php echo e(__('site.admin.select_tournament')); ?></option>
                <?php $__currentLoopData = $tournaments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tournament): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($tournament->id); ?>"><?php echo e($tournament->display_name); ?><?php if($tournament->season): ?> — <?php echo e($tournament->season); ?><?php endif; ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.match')); ?> <span class="apf-required">*</span></label>
            <select id="sqdMatch" disabled>
                <option value=""><?php echo e(__('site.admin.select_match')); ?></option>
            </select>
        </div>
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.team')); ?> <span class="apf-required">*</span></label>
            <select id="sqdTeam" disabled>
                <option value=""><?php echo e(__('site.admin.select_team')); ?></option>
            </select>
            <p class="apf-hint apf-hint-error" id="sqdCompleteHint" style="display:none;">
                Both teams already have squads. <a id="sqdEditLink" href="#">Edit the existing squad</a>.
            </p>
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.players')); ?> <span class="apf-required">*</span></label>
            <div class="apf-ms" id="sqdPlayerMs">
                <div class="apf-ms-control" id="sqdMsControl">
                    <div class="apf-ms-selected" id="sqdMsSelected"></div>
                    <span class="apf-ms-placeholder" id="sqdMsPlaceholder"><?php echo e(__('site.admin.select_team_first')); ?></span>
                    <i class="fas fa-chevron-down apf-ms-arrow"></i>
                </div>
                <div class="apf-ms-dropdown" id="sqdMsDropdown">
                    <input type="text" class="apf-ms-search" id="sqdMsSearch" placeholder="<?php echo e(__('site.admin.search_players')); ?>..." autocomplete="off">
                    <div class="apf-ms-options" id="sqdMsOptions"></div>
                </div>
            </div>
            <div id="sqdMsHidden"></div>
            <p class="apf-hint" id="sqdPlayerCount"><?php echo e(__('site.admin.select_team_to_load')); ?></p>
        </div>
    </div>

    <div class="apf-row" id="sqdExtraRow" style="display:none;">
        <div class="apf-group">
            <label>12th, 13th, 14th Man <span class="apf-optional">(optional)</span></label>
            <div class="apf-ms" id="sqdExtraMs">
                <div class="apf-ms-control" id="sqdExtraControl">
                    <div class="apf-ms-selected" id="sqdExtraSelected"></div>
                    <span class="apf-ms-placeholder" id="sqdExtraPlaceholder">Select extra players</span>
                    <i class="fas fa-chevron-down apf-ms-arrow"></i>
                </div>
                <div class="apf-ms-dropdown" id="sqdExtraDropdown">
                    <input type="text" class="apf-ms-search" id="sqdExtraSearch" placeholder="Search players..." autocomplete="off">
                    <div class="apf-ms-options" id="sqdExtraOptions"></div>
                </div>
            </div>
            <div id="sqdExtraHidden"></div>
            <p class="apf-hint">Maximum 3 extra players</p>
        </div>
    </div>

    <input type="hidden" name="match_id" id="sqdMatchId" value="">

    <div class="apf-actions">
        <a href="<?php echo e(route('admin.squads.index')); ?>" class="apf-cancel">
            <i class="fas fa-arrow-left"></i> <?php echo e(__('site.admin.cancel')); ?>

        </a>
        <button type="submit" class="apf-submit">
            <i class="fas fa-save"></i> <?php echo e(__('site.admin.save_squad')); ?>

        </button>
    </div>
</form>

<script>
    var sqdMatches = <?php echo \Illuminate\Support\Js::from($sqdMatchesData)->toHtml() ?>;
    var sqdPlayersByTeam = <?php echo \Illuminate\Support\Js::from($playersByTeam)->toHtml() ?>;
    var sqdRcbTeam = <?php echo \Illuminate\Support\Js::from($rcbTeam ? ['id' => (string) $rcbTeam->id, 'name' => $rcbTeam->name] : null)->toHtml() ?>;
    var sqdTexts = <?php echo \Illuminate\Support\Js::from($sqdTexts)->toHtml() ?>;
</script>
<script>
(function () {
    var tournamentSelect = document.getElementById('sqdTournament');
    var matchSelect = document.getElementById('sqdMatch');
    var teamSelect = document.getElementById('sqdTeam');
    var msControl = document.getElementById('sqdMsControl');
    var msDropdown = document.getElementById('sqdMsDropdown');
    var msSearch = document.getElementById('sqdMsSearch');
    var msPlaceholder = document.getElementById('sqdMsPlaceholder');
    var playerCount = document.getElementById('sqdPlayerCount');
    var matchIdInput = document.getElementById('sqdMatchId');

    var sqdSelectedPlayers = [];
    var sqdExtraPlayers = [];
    var sqdMsSearchQuery = '';
    var sqdExtraSearchQuery = '';

    function resetTeam() {
        teamSelect.innerHTML = '';
        document.getElementById('sqdCompleteHint').style.display = 'none';
        document.getElementById('sqdEditLink').href = '#';
        var teamPlaceholder = document.createElement('option');
        teamPlaceholder.value = '';
        teamPlaceholder.textContent = sqdTexts.selectTeam;
        teamSelect.appendChild(teamPlaceholder);
        teamSelect.disabled = true;
    }

    function resetPlayers() {
        sqdSelectedPlayers = [];
        sqdExtraPlayers = [];
        sqdMsSearchQuery = '';
        sqdExtraSearchQuery = '';
        if (msSearch) msSearch.value = '';
        document.getElementById('sqdExtraSearch').value = '';
        document.getElementById('sqdMsOptions').innerHTML = '';
        document.getElementById('sqdExtraOptions').innerHTML = '';
        msDropdown.classList.remove('open');
        msPlaceholder.textContent = sqdTexts.selectTeamFirst;
        playerCount.textContent = sqdTexts.selectTeamToLoad;
        playerCount.className = 'apf-hint';
        sqdRenderChips();
        sqdRenderExtras();
        document.getElementById('sqdExtraRow').style.display = 'none';
    }

    function sqdRenderChips() {
        var wrap = document.getElementById('sqdMsSelected');
        var hidden = document.getElementById('sqdMsHidden');
        wrap.innerHTML = '';
        hidden.innerHTML = '';
        sqdSelectedPlayers.forEach(function (p, i) {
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
        msPlaceholder.style.display = sqdSelectedPlayers.length ? 'none' : '';
        sqdApplyVisibility();
        sqdUpdateSquadStages();
    }

    function sqdApplyVisibility() {
        document.querySelectorAll('#sqdMsOptions .apf-ms-option').forEach(function (opt) {
            var val = String(opt.getAttribute('data-value'));
            var isSelected = sqdSelectedPlayers.some(function (p) { return p.id === val; });
            opt.classList.toggle('selected', isSelected);
            var matchesSearch = opt.getAttribute('data-name').toLowerCase().indexOf(sqdMsSearchQuery) >= 0;
            opt.style.display = (isSelected || !matchesSearch) ? 'none' : '';
        });
    }

    function sqdUpdateExtraVisibility() {
        document.querySelectorAll('#sqdExtraOptions .apf-ms-option').forEach(function (opt) {
            var id = String(opt.getAttribute('data-value'));
            var inPlaying = sqdSelectedPlayers.some(function (p) { return p.id === id; });
            var isSelected = sqdExtraPlayers.some(function (p) { return p.id === id; });
            var matchesSearch = opt.getAttribute('data-name').toLowerCase().indexOf(sqdExtraSearchQuery) >= 0;
            opt.style.display = (inPlaying || isSelected || !matchesSearch) ? 'none' : '';
        });
    }

    function sqdUpdateSquadStages() {
        var full = sqdSelectedPlayers.length === 11;
        var playerMs = document.getElementById('sqdPlayerMs');
        var extraRow = document.getElementById('sqdExtraRow');
        var extraDropdown = document.getElementById('sqdExtraDropdown');
        playerMs.classList.toggle('is-full', full);
        document.getElementById('sqdMsControl').setAttribute('aria-disabled', full ? 'true' : 'false');
        var available = document.querySelectorAll('#sqdMsOptions .apf-ms-option').length;
        if (available) {
            playerCount.textContent = full
                ? 'Playing XI complete (11/11). Select extra players below.'
                : available + ' ' + sqdTexts.playersFound + ' — Playing XI: ' + sqdSelectedPlayers.length + '/11';
        }
        extraRow.style.display = full ? '' : 'none';
        if (!full) {
            msDropdown.classList.remove('open');
            extraDropdown.classList.remove('open');
            if (sqdExtraPlayers.length) {
                sqdExtraPlayers = [];
                sqdRenderExtras();
            }
        }
        sqdUpdateExtraVisibility();
    }

    function sqdToggleOption(opt) {
        var id = String(opt.getAttribute('data-value'));
        var name = opt.getAttribute('data-name');
        var idx = sqdSelectedPlayers.findIndex(function (p) { return p.id === id; });
        if (idx >= 0) { sqdSelectedPlayers.splice(idx, 1); }
        else if (sqdSelectedPlayers.length < 11) { sqdSelectedPlayers.push({ id: id, name: name }); }
        else { return; }
        sqdMsSearchQuery = '';
        if (msSearch) msSearch.value = '';
        sqdRenderChips();
        if (sqdSelectedPlayers.length < 11) {
            msDropdown.classList.add('open');
            if (msSearch) msSearch.focus();
        }
    }

    tournamentSelect.addEventListener('change', function () {
        matchSelect.innerHTML = '';
        var placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = sqdTexts.selectMatch;
        matchSelect.appendChild(placeholder);
        matchSelect.disabled = true;
        matchIdInput.value = '';

        resetTeam();
        resetPlayers();

        var matches = sqdMatches[this.value] || [];
        if (!matches.length) return;

        matches.forEach(function (m) {
            var opt = document.createElement('option');
            opt.value = m.id;
            opt.textContent = m.label;
            opt.setAttribute('data-opponent-id', m.opponent_id || '');
            opt.setAttribute('data-opponent-name', m.opponent_name || '');
            opt.setAttribute('data-squad-team-ids', JSON.stringify(m.squad_team_ids || []));
            opt.setAttribute('data-edit-url', m.edit_url || '');
            matchSelect.appendChild(opt);
        });
        matchSelect.disabled = false;
    });

    matchSelect.addEventListener('change', function () {
        resetTeam();
        resetPlayers();
        matchIdInput.value = '';

        var opt = this.options[this.selectedIndex];
        if (!opt || !opt.value) return;

        matchIdInput.value = opt.value;

        var existingSquadTeamIds = JSON.parse(opt.getAttribute('data-squad-team-ids') || '[]').map(String);
        var availableTeamCount = 0;
        if (sqdRcbTeam && existingSquadTeamIds.indexOf(String(sqdRcbTeam.id)) === -1) {
            var rcbOpt = document.createElement('option');
            rcbOpt.value = sqdRcbTeam.id;
            rcbOpt.textContent = sqdRcbTeam.name;
            teamSelect.appendChild(rcbOpt);
            availableTeamCount++;
        }
        var opponentId = opt.getAttribute('data-opponent-id');
        if (opponentId && existingSquadTeamIds.indexOf(String(opponentId)) === -1) {
            var oppOpt = document.createElement('option');
            oppOpt.value = opponentId;
            oppOpt.textContent = opt.getAttribute('data-opponent-name');
            teamSelect.appendChild(oppOpt);
            availableTeamCount++;
        }
        teamSelect.disabled = availableTeamCount === 0;
        var completeHint = document.getElementById('sqdCompleteHint');
        completeHint.style.display = availableTeamCount === 0 ? '' : 'none';
        document.getElementById('sqdEditLink').href = opt.getAttribute('data-edit-url') || '#';
    });

    teamSelect.addEventListener('change', function () {
        var teamId = this.value;
        sqdSelectedPlayers = [];
        sqdExtraPlayers = [];
        sqdMsSearchQuery = '';
        sqdExtraSearchQuery = '';
        if (msSearch) msSearch.value = '';
        document.getElementById('sqdExtraSearch').value = '';
        document.getElementById('sqdMsOptions').innerHTML = '';
        document.getElementById('sqdExtraOptions').innerHTML = '';
        document.getElementById('sqdExtraRow').style.display = 'none';
        msDropdown.classList.remove('open');

        if (!teamId) {
            msPlaceholder.textContent = sqdTexts.selectTeamFirst;
            msPlaceholder.style.display = '';
            playerCount.textContent = sqdTexts.selectTeamToLoad;
            playerCount.className = 'apf-hint';
            sqdRenderChips();
            return;
        }

        var players = sqdPlayersByTeam[teamId] || [];
        msPlaceholder.textContent = sqdTexts.selectPlayers;
        if (!players.length) {
            playerCount.textContent = sqdTexts.noPlayers;
            playerCount.className = 'apf-hint apf-hint-error';
            sqdRenderChips();
            return;
        }
        var optionsBox = document.getElementById('sqdMsOptions');
        players.forEach(function (p) {
            var opt = document.createElement('div');
            opt.className = 'apf-ms-option';
            opt.setAttribute('data-value', p.id);
            opt.setAttribute('data-name', p.name);
            var nameSpan = document.createElement('span');
            nameSpan.className = 'apf-ms-option-name';
            nameSpan.textContent = p.name + (p.role ? ' (' + p.role + ')' : '');
            opt.appendChild(nameSpan);
            optionsBox.appendChild(opt);
        });
        playerCount.textContent = players.length + ' ' + sqdTexts.playersFound + ' — Playing XI: 0/11';
        playerCount.className = 'apf-hint apf-hint-success';
        sqdRenderChips();
        var extraOptions = document.getElementById('sqdExtraOptions');
        extraOptions.innerHTML = '';
        players.forEach(function (p) {
            var opt = document.createElement('div');
            opt.className = 'apf-ms-option';
            opt.setAttribute('data-value', p.id);
            opt.setAttribute('data-name', p.name);
            opt.textContent = p.name + (p.role ? ' (' + p.role + ')' : '');
            extraOptions.appendChild(opt);
        });
        sqdExtraPlayers = [];
        sqdRenderExtras();
    });

    msControl.addEventListener('click', function () {
        if (!teamSelect.value || sqdSelectedPlayers.length >= 11) return;
        msDropdown.classList.toggle('open');
        if (msDropdown.classList.contains('open') && msSearch) { msSearch.focus(); }
    });

    document.addEventListener('click', function (e) {
        var ms = document.getElementById('sqdPlayerMs');
        if (ms && !ms.contains(e.target)) { msDropdown.classList.remove('open'); }
    });

    document.getElementById('sqdMsOptions').addEventListener('click', function (e) {
        var opt = e.target.closest('.apf-ms-option');
        if (opt) sqdToggleOption(opt);
    });

    document.getElementById('sqdMsSelected').addEventListener('click', function (e) {
        var btn = e.target.closest('.apf-ms-remove');
        if (btn) {
            e.stopPropagation();
            sqdSelectedPlayers.splice(parseInt(btn.getAttribute('data-index'), 10), 1);
            sqdRenderChips();
        }
    });

    if (msSearch) {
        msSearch.addEventListener('input', function () {
            sqdMsSearchQuery = this.value.toLowerCase();
            sqdApplyVisibility();
        });
    }

    function sqdRenderExtras() {
        var wrap = document.getElementById('sqdExtraSelected');
        var hidden = document.getElementById('sqdExtraHidden');
        var placeholder = document.getElementById('sqdExtraPlaceholder');
        wrap.innerHTML = '';
        hidden.innerHTML = '';
        sqdExtraPlayers.forEach(function (p, i) {
            var chip = document.createElement('span');
            chip.className = 'apf-ms-chip';
            chip.innerHTML = p.name + ' <button type="button" class="apf-ms-remove" data-extra-index="' + i + '">&times;</button>';
            wrap.appendChild(chip);
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'extra_ids[]';
            input.value = p.id;
            hidden.appendChild(input);
        });
        placeholder.style.display = sqdExtraPlayers.length ? 'none' : '';
        sqdUpdateExtraVisibility();
    }

    var extraControl = document.getElementById('sqdExtraControl');
    var extraDropdown = document.getElementById('sqdExtraDropdown');
    var extraSearch = document.getElementById('sqdExtraSearch');
    extraControl.addEventListener('click', function () {
        if (sqdSelectedPlayers.length !== 11) return;
        extraDropdown.classList.toggle('open');
        if (extraDropdown.classList.contains('open')) extraSearch.focus();
    });
    document.getElementById('sqdExtraOptions').addEventListener('click', function (e) {
        var opt = e.target.closest('.apf-ms-option');
        if (!opt) return;
        var id = String(opt.getAttribute('data-value'));
        var name = opt.getAttribute('data-name');
        var idx = sqdExtraPlayers.findIndex(function (p) { return p.id === id; });
        if (idx >= 0) sqdExtraPlayers.splice(idx, 1);
        else if (sqdSelectedPlayers.length !== 11) return;
        else if (sqdSelectedPlayers.some(function (p) { return p.id === id; })) return;
        else if (sqdExtraPlayers.length >= 3) alert('Maximum 3 extra players are allowed.');
        else sqdExtraPlayers.push({ id: id, name: name });
        sqdExtraSearchQuery = '';
        extraSearch.value = '';
        sqdRenderExtras();
        if (sqdExtraPlayers.length < 3) {
            extraDropdown.classList.add('open');
            extraSearch.focus();
        } else {
            extraDropdown.classList.remove('open');
        }
    });
    document.getElementById('sqdExtraSelected').addEventListener('click', function (e) {
        var btn = e.target.closest('[data-extra-index]');
        if (!btn) return;
        sqdExtraPlayers.splice(parseInt(btn.getAttribute('data-extra-index'), 10), 1);
        sqdRenderExtras();
    });
    extraSearch.addEventListener('input', function () {
        sqdExtraSearchQuery = this.value.toLowerCase();
        sqdUpdateExtraVisibility();
    });
    document.addEventListener('click', function (e) {
        var extraMs = document.getElementById('sqdExtraMs');
        if (extraMs && !extraMs.contains(e.target)) extraDropdown.classList.remove('open');
    });

    document.getElementById('sqdCreateForm').addEventListener('submit', function (e) {
        if (!matchIdInput.value || !teamSelect.value || sqdSelectedPlayers.length === 0) {
            e.preventDefault();
        }
    });
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\squads\create.blade.php ENDPATH**/ ?>