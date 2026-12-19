<?php $__env->startSection('title', $match->exists ? __('site.admin.edit') . ' — ' . ($match->match_name ?: 'Match ' . $match->match_number) : __('site.admin.add_match')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-calendar-alt apl-title-ico"></i> <?php echo e($match->exists ? __('site.admin.edit') : __('site.admin.add_match')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.matches.index')); ?>"><?php echo e(__('site.admin.matches')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e($match->exists ? __('site.admin.edit') : __('site.admin.add_match')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.matches.index')); ?>" class="apl-tab">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_matches')); ?>

        </a>
        <a href="<?php echo e(route('admin.matches.create')); ?>" class="apl-tab <?php echo e(!$match->exists ? 'active' : ''); ?>">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_match')); ?>

        </a>
        <?php if($match->exists): ?>
            <a href="<?php echo e(route('admin.matches.edit', $match->id)); ?>" class="apl-tab active">
                <i class="fas fa-pen"></i> <?php echo e(__('site.admin.edit_match')); ?>

            </a>
        <?php endif; ?>
    </div>
    <a href="<?php echo e(route('admin.matches.create')); ?>" class="apl-addbtn">
        <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_match')); ?>

    </a>
</div>

<form method="POST" id="matchForm"
      action="<?php echo e($match->exists ? route('admin.matches.update', $match) : route('admin.matches.store')); ?>"
      class="apf-card">
    <?php echo csrf_field(); ?>
    <?php if($match->exists): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <h3 class="apf-card-title"><i class="fas fa-info-circle apf-title-ico"></i> <?php echo e(__('site.admin.match_information')); ?></h3>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.tournament')); ?></label>
            <select name="tournament_id" id="tournament_id">
                <option value=""><?php echo e(__('site.admin.select_tournament')); ?></option>
                <?php $__currentLoopData = $tournaments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tournament): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($tournament->id); ?>" <?php if(old('tournament_id', $match->tournament_id) == $tournament->id): echo 'selected'; endif; ?>><?php echo e($tournament->display_name); ?><?php if($tournament->season): ?> (<?php echo e($tournament->season); ?>)<?php endif; ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.match_name')); ?> <span class="apf-required">*</span></label>
            <input type="text" name="match_name" id="match_name" value="<?php echo e(old('match_name', $match->match_name)); ?>" placeholder="e.g: RCB Champions Trophy - Final" required>
        </div>
    </div>

    <div class="apf-row apf-row-3">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.date')); ?> <span class="apf-required">*</span></label>
            <input type="date" name="match_date" id="match_date" value="<?php echo e(old('match_date', $match->match_date?->format('Y-m-d'))); ?>" required>
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.time')); ?> <span class="apf-required">*</span></label>
            <input type="time" name="match_time" id="match_time" value="<?php echo e(old('match_time', $match->match_time ?: $match->match_date?->format('H:i'))); ?>" required>
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.venue')); ?> <span class="apf-required">*</span></label>
            <input type="text" name="venue" id="venue" value="<?php echo e(old('venue', $match->venue)); ?>" placeholder="e.g: Shyamoli Shishu Park Maath, Shamoli, Dhaka" required>
        </div>
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.teams')); ?> <span class="apf-required">*</span></label>
            <div class="apf-team-select">
                <select name="team_a_id" id="team_a_id" disabled>
                    <?php if($rcbTeam): ?>
                        <option value="<?php echo e($rcbTeam->id); ?>" selected><?php echo e($rcbTeam->name); ?></option>
                    <?php endif; ?>
                </select>
                <span class="apf-vs-divider">VS</span>
                <select name="opponent_team_id" id="team_b_id" required disabled>
                    <option value=""><?php echo e(__('site.admin.select_team_2')); ?></option>
                </select>
            </div>
            <p class="apf-hint"><?php echo e(__('site.admin.match_teams_hint')); ?></p>
        </div>
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.match_info')); ?> / <?php echo e(__('site.admin.description')); ?></label>
            <div class="apf-match-table-tools">
                <label for="matchTableRows">
                    <?php echo e(__('site.admin.table_rows')); ?>

                    <input type="number" id="matchTableRows" min="1" max="50" value="3">
                </label>
                <label for="matchTableColumns">
                    <?php echo e(__('site.admin.table_columns')); ?>

                    <input type="number" id="matchTableColumns" min="1" max="20" value="3">
                </label>
                <label for="matchTableWidth">
                    <?php echo e(__('site.admin.table_width')); ?>

                    <input type="number" id="matchTableWidth" min="10" max="100" value="100">
                </label>
                <label class="apf-match-table-header" for="matchTableHeader">
                    <input type="checkbox" id="matchTableHeader" checked>
                    <?php echo e(__('site.admin.table_header_row')); ?>

                </label>
                <button type="button" class="apf-match-table-insert" id="matchInsertTable">
                    <i class="fas fa-table" aria-hidden="true"></i> <?php echo e(__('site.admin.insert_table')); ?>

                </button>
                <button type="button" class="apf-match-table-source" id="matchSourceToggle" aria-pressed="false" title="Code View">
                    &lt;/&gt;
                </button>
                <span id="matchTableActionStatus" class="apf-match-table-status" role="status" aria-live="polite"></span>
            </div>
            <div class="apf-quill-container">
                <div id="matchTableContextActions" class="apf-match-table-context" role="toolbar" aria-label="Table actions" style="display:none;">
                    <button type="button" class="apf-match-table-action" id="matchAddTableRow" title="<?php echo e(__('site.admin.add_table_row')); ?>">
                        <i class="fas fa-plus" aria-hidden="true"></i> <?php echo e(__('site.admin.add_table_row')); ?>

                    </button>
                    <button type="button" class="apf-match-table-action" id="matchAddTableColumn" title="<?php echo e(__('site.admin.add_table_column')); ?>">
                        <i class="fas fa-plus" aria-hidden="true"></i> <?php echo e(__('site.admin.add_table_column')); ?>

                    </button>
                    <button type="button" class="apf-match-table-action" id="matchDeleteTableRow" title="<?php echo e(__('site.admin.delete_table_row')); ?>">
                        <i class="fas fa-minus" aria-hidden="true"></i> <?php echo e(__('site.admin.delete_table_row')); ?>

                    </button>
                    <button type="button" class="apf-match-table-action" id="matchDeleteTableColumn" title="<?php echo e(__('site.admin.delete_table_column')); ?>">
                        <i class="fas fa-minus" aria-hidden="true"></i> <?php echo e(__('site.admin.delete_table_column')); ?>

                    </button>
                    <button type="button" class="apf-match-table-action is-danger" id="matchDeleteTable" title="<?php echo e(__('site.admin.delete_table')); ?>">
                        <i class="fas fa-trash" aria-hidden="true"></i> <?php echo e(__('site.admin.delete_table')); ?>

                    </button>
                </div>
                <div id="quillEditor"></div>
                <div id="matchInfoHtmlEditor" class="apf-html-editor" contenteditable="true" role="textbox" aria-multiline="true" style="display:none;"></div>
                <textarea id="quillSource" class="apf-quill-source" style="display:none;" spellcheck="false"></textarea>
            </div>
            <p class="apf-match-info-hint"><?php echo e(__('site.admin.match_info_table_hint')); ?></p>
            <textarea name="match_info" id="match_info" style="display:none;"><?php echo e(\App\Support\MatchInfoSanitizer::sanitize(old('match_info', $match->match_info))); ?></textarea>
        </div>
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.status')); ?></label>
            <div class="apf-radios">
                <label class="apf-status-radio">
                    <input type="radio" name="status" value="upcoming" <?php echo e(old('status', $match->status ?: 'upcoming') === 'upcoming' ? 'checked' : ''); ?>>
                    <span>⚡ <?php echo e(__('site.admin.upcoming')); ?></span>
                </label>
                <label class="apf-status-radio">
                    <input type="radio" name="status" value="live" <?php echo e(old('status', $match->status) === 'live' ? 'checked' : ''); ?>>
                    <span>🔥 <?php echo e(__('site.admin.live')); ?></span>
                </label>
                <label class="apf-status-radio">
                    <input type="radio" name="status" value="completed" <?php echo e(old('status', $match->status) === 'completed' ? 'checked' : ''); ?>>
                    <span>🏆 <?php echo e(__('site.admin.completed')); ?></span>
                </label>
            </div>
        </div>
    </div>

    <div class="apf-actions">
        <a href="<?php echo e(route('admin.matches.index')); ?>" class="apf-cancel">
            <i class="fas fa-arrow-left"></i> <?php echo e(__('site.admin.cancel')); ?>

        </a>
        <button type="reset" class="apf-reset" onclick="return resetMatchForm()">
            <i class="fas fa-undo-alt"></i> <?php echo e(__('site.admin.reset')); ?>

        </button>
        <button type="submit" class="apf-submit">
            <i class="fas fa-save"></i> <?php echo e(__('site.admin.save_match')); ?>

        </button>
    </div>
</form>

<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.min.js"></script>
<script>
var quill;
var quillSourceMode = false;
var quillSourceBox = null;
var quillRawBackup = null;
var quillDirty = false;
var sourceToggleButton = null;
var matchInfoHtmlEditor = null;
var matchTableContextActions = null;
var nativeEditorMode = false;
var savedNativeRange = null;

<?php
    $matchTeamsData = $tournamentTeams;
    $rcbData = $rcbTeam ? ['id' => $rcbTeam->id, 'name' => $rcbTeam->name] : null;
?>

var tournamentTeams = <?php echo \Illuminate\Support\Js::from($matchTeamsData)->toHtml() ?>;
var rcbTeam = <?php echo \Illuminate\Support\Js::from($rcbData)->toHtml() ?>;
var allTeams = <?php echo \Illuminate\Support\Js::from($allTeams)->toHtml() ?>;
var matchIsEdit = <?php echo e($match->exists ? 'true' : 'false'); ?>;
var savedOpponent = <?php echo \Illuminate\Support\Js::from($match->opponent_team_id ? ['id' => $match->opponent_team_id, 'name' => $match->display_opponent_name] : null)->toHtml() ?>;

function sanitizeMatchInfoPreview(html) {
    var parsed = new DOMParser().parseFromString(html, 'text/html');
    var allowedTags = 'a b blockquote br caption code col colgroup del div em font h1 h2 h3 h4 h5 h6 hr i img li ol p pre s span strong sub sup table tbody td tfoot th thead tr u ul'.split(' ');
    var droppedTags = 'button embed form iframe input math object script select style svg template textarea'.split(' ');
    var allowedAttributes = 'alt align bgcolor border bordercolor cellpadding cellspacing class colspan color dir face height href lang rel rowspan scope size span src start style target title type valign width'.split(' ');
    var allowedStyles = 'background-color border border-bottom border-collapse border-color border-left border-radius border-right border-spacing border-style border-top border-width color font-family font-size font-style font-weight height letter-spacing line-height margin margin-bottom margin-left margin-right margin-top max-width min-width padding padding-bottom padding-left padding-right padding-top table-layout text-align text-decoration text-indent text-transform vertical-align white-space width word-break'.split(' ');

    function safeColor(value) {
        return /^(#[0-9a-f]{3,8}|[a-z]{3,20}|(rgb|rgba|hsl|hsla)\([\d\s.,%+\/-]+\))$/i.test(value.trim());
    }

    function safeStyle(style) {
        var result = [];
        style.split(';').forEach(function (declaration) {
            var parts = declaration.split(':');
            if (parts.length < 2) return;
            var property = parts.shift().trim().toLowerCase();
            var value = parts.join(':').trim();
            if (property === 'background') {
                if (!safeColor(value)) return;
                property = 'background-color';
            }
            if (allowedStyles.indexOf(property) === -1
                || /(?:url|expression|javascript|vbscript|@import|behavior|[<>\\\\])/i.test(value)
                || !/^[#\w\s.,%()+\-\/'"]+$/i.test(value)) return;
            result.push(property + ': ' + value);
        });
        return result.join('; ');
    }

    function clean(parent) {
        Array.prototype.slice.call(parent.childNodes).forEach(function (node) {
            if (node.nodeType === 8) {
                node.parentNode.removeChild(node);
                return;
            }
            if (node.nodeType !== 1) return;

            var tag = node.tagName.toLowerCase();
            if (droppedTags.indexOf(tag) !== -1) {
                node.parentNode.removeChild(node);
                return;
            }

            clean(node);
            if (allowedTags.indexOf(tag) === -1) {
                var parentNode = node.parentNode;
                while (node.firstChild) parentNode.insertBefore(node.firstChild, node);
                parentNode.removeChild(node);
                return;
            }

            Array.prototype.slice.call(node.attributes).forEach(function (attribute) {
                var name = attribute.name.toLowerCase();
                var value = attribute.value.trim();
                if (allowedAttributes.indexOf(name) === -1) {
                    node.removeAttribute(name);
                } else if (name === 'style') {
                    var style = safeStyle(value);
                    if (style) node.setAttribute(name, style);
                    else node.removeAttribute(name);
                } else if (name === 'href' || name === 'src') {
                    var safeUrl = /^(https?:\/\/|mailto:|tel:|\/|\.\/|\.\.\/)/i.test(value)
                        || (name === 'href' && value.charAt(0) === '#');
                    if (!safeUrl) node.removeAttribute(name);
                } else if (name === 'class') {
                    node.setAttribute(name, value.replace(/[^a-zA-Z0-9 _-]/g, ''));
                } else if (name === 'target' && value !== '_blank' && value !== '_self') {
                    node.removeAttribute(name);
                } else if (['align', 'valign'].indexOf(name) !== -1
                    && ['left', 'center', 'right', 'justify', 'top', 'middle', 'bottom'].indexOf(value.toLowerCase()) === -1) {
                    node.removeAttribute(name);
                } else if (['bgcolor', 'bordercolor', 'color'].indexOf(name) !== -1 && !safeColor(value)) {
                    node.removeAttribute(name);
                }
            });

            if (tag === 'a' && node.getAttribute('target') === '_blank') {
                node.setAttribute('rel', 'noopener noreferrer');
            }
        });
    }

    clean(parsed.body);
    return parsed.body.innerHTML;
}

function apfPopulateTeams(tournamentId) {
    var selectB = document.getElementById('team_b_id');
    var teams = matchIsEdit ? allTeams : [];

    if (tournamentId && tournamentTeams[tournamentId] && tournamentTeams[tournamentId].length) {
        teams = tournamentTeams[tournamentId];
    }

    selectB.innerHTML = '';

    var placeholderB = document.createElement('option');
    placeholderB.value = '';
    placeholderB.textContent = <?php echo \Illuminate\Support\Js::from(__('site.admin.select_team_2'))->toHtml() ?>;
    selectB.appendChild(placeholderB);

    teams.forEach(function (team) {
        if (rcbTeam && String(team.id) === String(rcbTeam.id)) return;
        var opt = document.createElement('option');
        opt.value = team.id;
        opt.textContent = team.name;
        selectB.appendChild(opt);
    });

    selectB.disabled = (!tournamentId && !matchIsEdit) || !teams.length;
}

function apfRestoreSavedOpponent() {
    if (!savedOpponent) return;
    var selectB = document.getElementById('team_b_id');
    var exists = Array.prototype.some.call(selectB.options, function (o) {
        return String(o.value) === String(savedOpponent.id);
    });
    if (!exists) {
        var opt = document.createElement('option');
        opt.value = savedOpponent.id;
        opt.textContent = savedOpponent.name;
        selectB.appendChild(opt);
    }
    selectB.value = savedOpponent.id;
}

document.getElementById('tournament_id').addEventListener('change', function () {
    apfPopulateTeams(this.value);
});

document.addEventListener('DOMContentLoaded', function () {
    var initialTournament = document.getElementById('tournament_id').value;
    apfPopulateTeams(initialTournament);
    apfRestoreSavedOpponent();

    var infoInput = document.getElementById('match_info');
    quill = new Quill('#quillEditor', {
        theme: 'snow',
        placeholder: 'Enter match details, team news, pitch report, weather forecast, player statistics, etc...',
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline', 'strike'],
                ['blockquote', 'code-block'],
                [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                [{ 'indent': '-1' }, { 'indent': '+1' }],
                [{ 'align': [] }],
                ['link', 'image', 'video'],
                [{ 'color': [] }, { 'background': [] }],
                ['clean']
            ]
        }
    });

    quillRawBackup = infoInput ? infoInput.value : '';
    quillSourceBox = document.getElementById('quillSource');
    matchInfoHtmlEditor = document.getElementById('matchInfoHtmlEditor');
    matchTableContextActions = document.getElementById('matchTableContextActions');
    sourceToggleButton = document.getElementById('matchSourceToggle');
    var toolbarEl = document.querySelector('.apf-quill-container .ql-toolbar');
    var formatSelect = null;
    var savedSelection = null;
    var formatOptions = {
        normal: { format: 'header', value: false },
        small: { format: 'size', value: 'small' },
        large: { format: 'size', value: 'large' },
        huge: { format: 'size', value: 'huge' },
        h1: { format: 'header', value: 1 },
        h2: { format: 'header', value: 2 },
        h3: { format: 'header', value: 3 },
        h4: { format: 'header', value: 4 },
        h5: { format: 'header', value: 5 },
        h6: { format: 'header', value: 6 }
    };

    function updateFormatSelect(range) {
        if (!formatSelect || !range) return;
        var formats = quill.getFormat(range);
        if (formats.header) {
            formatSelect.value = 'h' + formats.header;
        } else if (formats.size) {
            formatSelect.value = formats.size;
        } else {
            formatSelect.value = 'normal';
        }
    }

    function activateNativeEditor(html) {
        matchInfoHtmlEditor.innerHTML = sanitizeMatchInfoPreview(html || '');
        matchInfoHtmlEditor.style.display = 'block';
        quill.container.style.display = 'none';
        if (toolbarEl) toolbarEl.style.display = '';
        matchTableContextActions.style.display = 'none';
        quill.enable(false);
        nativeEditorMode = true;
        quillRawBackup = html;
        quillDirty = false;
        savedNativeRange = null;
    }

    function activateQuillEditor(html) {
        matchInfoHtmlEditor.style.display = 'none';
        matchTableContextActions.style.display = 'none';
        quill.root.innerHTML = sanitizeMatchInfoPreview(html || '');
        quill.container.style.display = '';
        if (toolbarEl) toolbarEl.style.display = '';
        quill.enable(true);
        nativeEditorMode = false;
        quillRawBackup = html;
        quillDirty = false;
    }

    quill.on('text-change', function () {
        quillDirty = true;
        quillRawBackup = null;
    });

    quill.on('selection-change', function (range) {
        if (!range) return;
        savedSelection = range;
        updateFormatSelect(range);
    });

    if (toolbarEl && quillSourceBox) {
        var fmt = document.createElement('span');
        fmt.className = 'ql-formats';
        formatSelect = document.createElement('select');
        formatSelect.className = 'ql-custom-format';
        formatSelect.setAttribute('aria-label', 'Text format');
        [
            ['normal', 'Normal'],
            ['small', 'Small'],
            ['large', 'Large'],
            ['huge', 'Huge'],
            ['h1', 'Heading 1'],
            ['h2', 'Heading 2'],
            ['h3', 'Heading 3'],
            ['h4', 'Heading 4'],
            ['h5', 'Heading 5'],
            ['h6', 'Heading 6']
        ].forEach(function (optionData) {
            var option = document.createElement('option');
            option.value = optionData[0];
            option.textContent = optionData[1];
            formatSelect.appendChild(option);
        });
        formatSelect.value = 'normal';
        formatSelect.addEventListener('mousedown', function () {
            savedSelection = quill.getSelection() || savedSelection;
        });
        formatSelect.addEventListener('focus', function () {
            savedSelection = quill.getSelection() || savedSelection;
        });
        formatSelect.addEventListener('change', function () {
            if (nativeEditorMode) {
                applyNativeFormat(formatSelect.value);
                return;
            }
            var selection = savedSelection || quill.getSelection();
            if (!selection) return;
            var selected = formatOptions[formatSelect.value];
            if (!selected) return;
            quill.setSelection(selection, 'silent');
            if (selected.format === 'header') {
                quill.format('size', false, 'user');
                quill.format('header', selected.value, 'user');
            } else {
                quill.format('header', false, 'user');
                quill.format('size', selected.value, 'user');
            }
        });
        fmt.appendChild(formatSelect);
        toolbarEl.appendChild(fmt);
    }

    sourceToggleButton.addEventListener('click', function () {
        quillSourceMode = !quillSourceMode;
        sourceToggleButton.setAttribute('aria-pressed', quillSourceMode ? 'true' : 'false');
        sourceToggleButton.classList.toggle('is-active', quillSourceMode);

        if (quillSourceMode) {
            var currentHtml = nativeEditorMode
                ? matchInfoHtmlEditor.innerHTML
                : (quillDirty || quillRawBackup === null ? quill.root.innerHTML : quillRawBackup);
            quillSourceBox.value = currentHtml || '';
            matchInfoHtmlEditor.style.display = 'none';
            matchTableContextActions.style.display = 'none';
            quill.container.style.display = 'none';
            if (toolbarEl) toolbarEl.style.display = 'none';
            quillSourceBox.style.display = 'block';
            quillSourceBox.focus();
            quillSourceBox.setSelectionRange(currentHtml.length, currentHtml.length);
            return;
        }

        var rawVal = quillSourceBox.value;
        quillSourceBox.style.display = 'none';
        if (/<table\b/i.test(rawVal)) {
            activateNativeEditor(rawVal);
        } else {
            activateQuillEditor(rawVal);
        }
    });

    if (/<table\b/i.test(quillRawBackup || '')) {
        activateNativeEditor(quillRawBackup);
    } else if (quillRawBackup) {
        quill.root.innerHTML = sanitizeMatchInfoPreview(quillRawBackup);
    }

    matchInfoHtmlEditor.addEventListener('input', function () {
        quillDirty = true;
        quillRawBackup = null;
    });

    document.addEventListener('selectionchange', function () {
        var selection = window.getSelection();
        if (selection && selection.rangeCount && matchInfoHtmlEditor.contains(selection.anchorNode)) {
            savedNativeRange = selection.getRangeAt(0).cloneRange();
            setTableActionStatus('');
        }
        updateTableContextActions();
    });

    matchInfoHtmlEditor.addEventListener('paste', function (event) {
        var html = event.clipboardData && event.clipboardData.getData('text/html');
        if (!html) return;
        event.preventDefault();
        var safeHtml = sanitizeMatchInfoPreview(html);
        var selection = window.getSelection();
        if (!selection || !selection.rangeCount || !matchInfoHtmlEditor.contains(selection.anchorNode)) return;
        var range = selection.getRangeAt(0);
        range.deleteContents();
        var fragment = range.createContextualFragment(safeHtml);
        var lastNode = fragment.lastChild;
        range.insertNode(fragment);
        if (lastNode) {
            range.setStartAfter(lastNode);
            range.collapse(true);
            selection.removeAllRanges();
            selection.addRange(range);
        }
    });

    var tableMessages = {
        selectCell: <?php echo \Illuminate\Support\Js::from(__('site.admin.table_select_cell_hint'))->toHtml() ?>,
        keepRow: <?php echo \Illuminate\Support\Js::from(__('site.admin.table_keep_one_row'))->toHtml() ?>,
        keepColumn: <?php echo \Illuminate\Support\Js::from(__('site.admin.table_keep_one_column'))->toHtml() ?>,
        invalidUrl: <?php echo \Illuminate\Support\Js::from(__('site.admin.match_info_url_error'))->toHtml() ?>
    };

    function setTableActionStatus(message) {
        document.getElementById('matchTableActionStatus').textContent = message;
    }

    function getNativeSelectionRange() {
        var selection = window.getSelection();
        if (selection && selection.rangeCount && matchInfoHtmlEditor.contains(selection.anchorNode)) {
            savedNativeRange = selection.getRangeAt(0).cloneRange();
            return selection.getRangeAt(0);
        }

        if (savedNativeRange && matchInfoHtmlEditor.contains(savedNativeRange.commonAncestorContainer)) {
            matchInfoHtmlEditor.focus();
            selection = window.getSelection();
            selection.removeAllRanges();
            selection.addRange(savedNativeRange);
            return savedNativeRange;
        }

        return null;
    }

    function getCellForRange(range) {
        var node = range ? range.startContainer : null;
        var element = node && node.nodeType === 1 ? node : node ? node.parentElement : null;
        var cell = element && element.closest ? element.closest('td, th') : null;
        return cell && matchInfoHtmlEditor.contains(cell) ? cell : null;
    }

    function saveNativeSelection() {
        var selection = window.getSelection();
        if (selection && selection.rangeCount && matchInfoHtmlEditor.contains(selection.anchorNode)) {
            savedNativeRange = selection.getRangeAt(0).cloneRange();
        }
    }

    function applyNativeFormat(value) {
        if (!getNativeSelectionRange()) return;
        if (/^h[1-6]$/.test(value)) {
            document.execCommand('formatBlock', false, value.toUpperCase());
        } else if (value === 'normal') {
            document.execCommand('formatBlock', false, 'P');
        } else {
            var sizes = { small: '2', large: '5', huge: '7' };
            if (sizes[value]) document.execCommand('fontSize', false, sizes[value]);
        }
        saveNativeSelection();
    }

    function applyNativeAlignment(alignment) {
        var range = getNativeSelectionRange();
        if (!range) return;
        var cell = getCellForRange(range);
        if (cell) {
            cell.style.textAlign = alignment;
        } else {
            var commands = { left: 'justifyLeft', center: 'justifyCenter', right: 'justifyRight', justify: 'justifyFull' };
            document.execCommand(commands[alignment], false, null);
        }
        saveNativeSelection();
    }

    function applyNativeColor(color, isBackground) {
        var range = getNativeSelectionRange();
        if (!range) return;
        var cell = getCellForRange(range);
        if (range.collapsed && cell) {
            if (isBackground) cell.style.backgroundColor = color;
            else cell.style.color = color;
        } else if (isBackground) {
            if (!document.execCommand('hiliteColor', false, color)) {
                document.execCommand('backColor', false, color);
            }
        } else {
            document.execCommand('foreColor', false, color);
        }
        saveNativeSelection();
    }

    if (toolbarEl) {
        toolbarEl.addEventListener('mousedown', function () {
            if (nativeEditorMode) saveNativeSelection();
        }, true);

        toolbarEl.addEventListener('click', function (event) {
            if (!nativeEditorMode) return;
            var button = event.target.closest ? event.target.closest('button') : null;
            if (!button || !toolbarEl.contains(button)) return;

            var command = null;
            var value = null;
            if (button.classList.contains('ql-bold')) command = 'bold';
            else if (button.classList.contains('ql-italic')) command = 'italic';
            else if (button.classList.contains('ql-underline')) command = 'underline';
            else if (button.classList.contains('ql-strike')) command = 'strikeThrough';
            else if (button.classList.contains('ql-blockquote')) {
                command = 'formatBlock';
                value = 'BLOCKQUOTE';
            } else if (button.classList.contains('ql-code-block')) {
                command = 'formatBlock';
                value = 'PRE';
            } else if (button.classList.contains('ql-list')) {
                command = button.value === 'ordered' ? 'insertOrderedList' : 'insertUnorderedList';
            } else if (button.classList.contains('ql-indent')) {
                command = button.value === '+1' ? 'indent' : 'outdent';
            } else if (button.classList.contains('ql-clean')) {
                command = 'removeFormat';
            } else if (button.classList.contains('ql-link') || button.classList.contains('ql-image') || button.classList.contains('ql-video')) {
                var buttonType = button.classList.contains('ql-image') ? 'image' : button.classList.contains('ql-video') ? 'video' : 'link';
                var promptText = buttonType === 'image' ? 'Image URL' : buttonType === 'video' ? 'Video URL' : 'Link URL';
                var url = window.prompt(promptText);
                if (!url) {
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    return;
                }
                if (!/^(https?:\/\/|\/|\.\/|\.\.\/)/i.test(url)) {
                    setTableActionStatus(tableMessages.invalidUrl);
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    return;
                }
                var selectionRange = getNativeSelectionRange();
                if (buttonType === 'image') {
                    document.execCommand('insertImage', false, url);
                } else if (buttonType === 'link' && selectionRange && !selectionRange.collapsed) {
                    document.execCommand('createLink', false, url);
                } else {
                    var link = document.createElement('a');
                    link.href = url;
                    link.target = '_blank';
                    link.rel = 'noopener noreferrer';
                    link.textContent = buttonType === 'video' ? 'Watch video' : url;
                    if (selectionRange) {
                        selectionRange.deleteContents();
                        selectionRange.insertNode(link);
                    }
                }
                saveNativeSelection();
                event.preventDefault();
                event.stopImmediatePropagation();
                return;
            }

            if (!command || !getNativeSelectionRange()) return;
            var cell = getCellForRange(getNativeSelectionRange());
            if (button.dataset.align && cell) {
                cell.style.textAlign = button.dataset.align;
            } else {
                document.execCommand(command, false, value);
            }
            saveNativeSelection();
            event.preventDefault();
            event.stopImmediatePropagation();
        }, true);

        toolbarEl.addEventListener('change', function (event) {
            if (!nativeEditorMode) return;
            var select = event.target;
            if (select === formatSelect) return;
            if (select.classList.contains('ql-align')) {
                applyNativeAlignment(select.value || 'left');
            } else if (select.classList.contains('ql-color') || select.classList.contains('ql-background')) {
                var isBackground = select.classList.contains('ql-background');
                var range = getNativeSelectionRange();
                var cell = getCellForRange(range);
                if (!select.value && range && range.collapsed && cell) {
                    cell.style.removeProperty(isBackground ? 'background-color' : 'color');
                } else if (select.value) {
                    applyNativeColor(select.value, isBackground);
                }
            } else {
                return;
            }
            event.preventDefault();
            event.stopImmediatePropagation();
        }, true);
    }

    function updateTableContextActions() {
        var selection = window.getSelection();
        var range = selection && selection.rangeCount && matchInfoHtmlEditor.contains(selection.anchorNode)
            ? selection.getRangeAt(0)
            : savedNativeRange;
        var cell = range && matchInfoHtmlEditor.contains(range.commonAncestorContainer) ? getCellForRange(range) : null;
        matchTableContextActions.style.display = nativeEditorMode && !quillSourceMode && cell ? 'flex' : 'none';
    }

    function getSelectedTableCell() {
        var range = getNativeSelectionRange();
        var cell = getCellForRange(range);
        if (!cell) {
            setTableActionStatus(tableMessages.selectCell);
            return null;
        }

        setTableActionStatus('');
        return cell;
    }

    function focusTableCell(cell) {
        matchInfoHtmlEditor.focus();
        var range = document.createRange();
        range.selectNodeContents(cell);
        range.collapse(true);
        var selection = window.getSelection();
        selection.removeAllRanges();
        selection.addRange(range);
        savedNativeRange = range.cloneRange();
        updateTableContextActions();
    }

    matchTableContextActions.addEventListener('mousedown', function (event) {
        if (event.target.closest && event.target.closest('button')) event.preventDefault();
    });

    function activateNativeEditorForTable() {
        if (quillSourceMode) {
            var sourceHtml = quillSourceBox.value;
            quillSourceMode = false;
            sourceToggleButton.setAttribute('aria-pressed', 'false');
            sourceToggleButton.classList.remove('is-active');
            quillSourceBox.style.display = 'none';
            activateNativeEditor(sourceHtml);
        } else if (!nativeEditorMode) {
            var currentHtml = quillDirty || quillRawBackup === null
                ? quill.root.innerHTML
                : quillRawBackup;
            activateNativeEditor(currentHtml);
        }
    }

    document.getElementById('matchInsertTable').addEventListener('click', function () {
        var rowsInput = document.getElementById('matchTableRows');
        var columnsInput = document.getElementById('matchTableColumns');
        var widthInput = document.getElementById('matchTableWidth');

        if (!rowsInput.checkValidity()) {
            rowsInput.reportValidity();
            return;
        }
        if (!columnsInput.checkValidity()) {
            columnsInput.reportValidity();
            return;
        }
        if (!widthInput.checkValidity()) {
            widthInput.reportValidity();
            return;
        }

        activateNativeEditorForTable();

        var rows = parseInt(rowsInput.value, 10);
        var columns = parseInt(columnsInput.value, 10);
        var width = parseInt(widthInput.value, 10);
        var includeHeader = document.getElementById('matchTableHeader').checked;
        var table = document.createElement('table');
        var tbody = document.createElement('tbody');
        table.setAttribute('border', '1');
        table.style.width = width + '%';
        table.style.borderCollapse = 'collapse';

        for (var rowIndex = 0; rowIndex < rows; rowIndex++) {
            var row = document.createElement('tr');
            for (var columnIndex = 0; columnIndex < columns; columnIndex++) {
                var cell = document.createElement(includeHeader && rowIndex === 0 ? 'th' : 'td');
                cell.style.border = '1px solid #d1d5db';
                cell.style.padding = '8px 12px';
                if (cell.tagName === 'TH') cell.setAttribute('scope', 'col');
                cell.innerHTML = '<br>';
                row.appendChild(cell);
            }
            tbody.appendChild(row);
        }

        table.appendChild(tbody);
        var lastChild = matchInfoHtmlEditor.lastElementChild;
        if (lastChild && lastChild.tagName === 'P' && !lastChild.textContent.trim() && !lastChild.querySelector('table')) {
            matchInfoHtmlEditor.insertBefore(table, lastChild);
        } else {
            matchInfoHtmlEditor.appendChild(table);
            matchInfoHtmlEditor.appendChild(document.createElement('p')).innerHTML = '<br>';
        }

        focusTableCell(table.rows[0].cells[0]);
        setTableActionStatus('');
    });

    document.getElementById('matchAddTableRow').addEventListener('click', function () {
        var cell = getSelectedTableCell();
        if (!cell) return;

        var row = cell.closest('tr');
        var table = cell.closest('table');
        var newRow = row.cloneNode(false);
        Array.prototype.forEach.call(row.cells, function (currentCell) {
            var newCell = currentCell.cloneNode(false);
            newCell.innerHTML = '<br>';
            newRow.appendChild(newCell);
        });

        if (row.parentElement.tagName === 'THEAD') {
            var body = table.tBodies[0] || table.createTBody();
            body.insertBefore(newRow, body.firstChild);
        } else {
            row.parentNode.insertBefore(newRow, row.nextSibling);
        }
        focusTableCell(newRow.cells[0]);
    });

    document.getElementById('matchAddTableColumn').addEventListener('click', function () {
        var cell = getSelectedTableCell();
        if (!cell) return;

        var table = cell.closest('table');
        var insertAt = cell.cellIndex + 1;
        var focusRow = cell.closest('tr');
        Array.prototype.forEach.call(table.rows, function (row) {
            var sourceCell = row.cells[Math.min(cell.cellIndex, row.cells.length - 1)];
            if (!sourceCell) return;
            var newCell = sourceCell.cloneNode(false);
            newCell.innerHTML = '<br>';
            row.insertBefore(newCell, row.cells[insertAt] || null);
        });
        focusTableCell(focusRow.cells[insertAt] || focusRow.cells[focusRow.cells.length - 1]);
    });

    document.getElementById('matchDeleteTableRow').addEventListener('click', function () {
        var cell = getSelectedTableCell();
        if (!cell) return;
        var table = cell.closest('table');
        if (table.rows.length <= 1) {
            setTableActionStatus(tableMessages.keepRow);
            return;
        }
        var nextRow = cell.closest('tr').nextElementSibling || cell.closest('tr').previousElementSibling;
        cell.closest('tr').remove();
        if (nextRow && nextRow.cells.length) focusTableCell(nextRow.cells[0]);
    });

    document.getElementById('matchDeleteTableColumn').addEventListener('click', function () {
        var cell = getSelectedTableCell();
        if (!cell) return;
        var table = cell.closest('table');
        if (table.rows[0].cells.length <= 1) {
            setTableActionStatus(tableMessages.keepColumn);
            return;
        }
        var columnIndex = cell.cellIndex;
        Array.prototype.forEach.call(table.rows, function (row) {
            if (row.cells[columnIndex]) row.deleteCell(columnIndex);
        });
        focusTableCell(table.rows[0].cells[Math.min(columnIndex, table.rows[0].cells.length - 1)]);
    });

    document.getElementById('matchDeleteTable').addEventListener('click', function () {
        var cell = getSelectedTableCell();
        if (!cell) return;
        var table = cell.closest('table');
        table.remove();
        if (!matchInfoHtmlEditor.innerHTML.trim()) {
            matchInfoHtmlEditor.innerHTML = '<p><br></p>';
        }
        matchInfoHtmlEditor.focus();
        setTableActionStatus('');
    });

    document.getElementById('matchForm').addEventListener('submit', function () {
        if (quillSourceMode && quillSourceBox) {
            infoInput.value = quillSourceBox.value;
        } else if (nativeEditorMode) {
            infoInput.value = matchInfoHtmlEditor.innerHTML;
        } else if (quillRawBackup !== null && !quillDirty) {
            infoInput.value = quillRawBackup;
        } else {
            infoInput.value = quill.root.innerHTML;
        }
    });
});

function resetMatchForm() {
    if (!confirm('Are you sure you want to reset all fields?')) return false;
    var time = document.getElementById('match_time');
    if (time) time.value = '07:00';
    var upcoming = document.querySelector('input[name="status"][value="upcoming"]');
    if (upcoming) upcoming.checked = true;
    if (quill) {
        if (quillSourceMode) {
            quillSourceMode = false;
            if (sourceToggleButton) {
                sourceToggleButton.setAttribute('aria-pressed', 'false');
                sourceToggleButton.classList.remove('is-active');
            }
        }
        nativeEditorMode = false;
        if (matchInfoHtmlEditor) {
            matchInfoHtmlEditor.innerHTML = '';
            matchInfoHtmlEditor.style.display = 'none';
        }
        if (matchTableContextActions) matchTableContextActions.style.display = 'none';
        var toolbar = document.querySelector('.apf-quill-container .ql-toolbar');
        if (toolbar) toolbar.style.display = '';
        quill.container.style.display = '';
        quill.enable(true);
        if (quillSourceBox) quillSourceBox.style.display = 'none';
        quill.deleteText(0, quill.getLength());
    }
    if (quillSourceBox) quillSourceBox.value = '';
    var status = document.getElementById('matchTableActionStatus');
    if (status) status.textContent = '';
    quillRawBackup = null;
    quillDirty = false;
    return true;
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\matches\form.blade.php ENDPATH**/ ?>