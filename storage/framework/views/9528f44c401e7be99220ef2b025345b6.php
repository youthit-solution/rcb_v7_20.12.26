<?php $__env->startSection('title', __('site.admin.edit_scoreboard')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-edit apl-title-ico"></i> <?php echo e(__('site.admin.edit_scoreboard')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.scoreboards.index')); ?>"><?php echo e(__('site.admin.scoreboard')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e(__('site.admin.edit')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.scoreboards.index')); ?>" class="apl-tab">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_scoreboards')); ?>

        </a>
        <a href="<?php echo e(route('admin.scoreboards.create')); ?>" class="apl-tab">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_scoreboard')); ?>

        </a>
        <span class="apl-tab active">
            <i class="fas fa-edit"></i> <?php echo e(__('site.admin.edit_scoreboard')); ?>

        </span>
    </div>
</div>

<form method="POST" action="<?php echo e(route('admin.scoreboards.update', $match)); ?>" class="apf-card">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
    <input type="hidden" name="stats_side" value="<?php echo e($side === 'summary' ? '' : $side); ?>">
    <?php if($side === 'summary'): ?>
        <input type="hidden" name="save_summary" value="1">
        <?php
            $rcbScoreParts = array_pad(explode('-', (string) old('team_a_score', $match->rcb_score)), 2, '');
            $oppScoreParts = array_pad(explode('-', (string) old('team_b_score', $match->opponent_score)), 2, '');
            $rcbRuns = $rcbScoreParts[0] !== '' ? $rcbScoreParts[0] : '0';
            $rcbWkts = $rcbScoreParts[1] !== '' ? $rcbScoreParts[1] : '0';
            $oppRuns = $oppScoreParts[0] !== '' ? $oppScoreParts[0] : '0';
            $oppWkts = $oppScoreParts[1] !== '' ? $oppScoreParts[1] : '0';
            $teamAName = $rcbTeam?->display_name ?? 'Real Challenger Boys';
            $teamBName = $match->display_opponent_name;
        ?>

        <div class="apf-heading"><i class="fas fa-info-circle"></i> <?php echo e(__('site.admin.match_result_details')); ?></div>

        <div class="scb-info-box">
            <i class="fas fa-users"></i>
            <span class="scb-info-text">
                <strong><?php echo e($match->match_name ?: ('RCB vs ' . $teamBName)); ?></strong> &bull;
                <?php echo e($teamAName); ?> vs <?php echo e($teamBName); ?>

                &bull; <strong><?php echo e(__('site.admin.venue')); ?>:</strong> <?php echo e($match->venue); ?>

            </span>
        </div>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.toss_won_by')); ?> <span class="apf-required">*</span></label>
                <select name="toss_winner_id" required>
                    <option value=""><?php echo e(__('site.admin.select_team')); ?></option>
                    <?php if($rcbTeam): ?>
                        <option value="<?php echo e($rcbTeam->id); ?>" <?php if((string) old('toss_winner_id', $match->toss_winner_id) === (string) $rcbTeam->id): echo 'selected'; endif; ?>><?php echo e($teamAName); ?></option>
                    <?php endif; ?>
                    <?php if($opponentTeam): ?>
                        <option value="<?php echo e($opponentTeam->id); ?>" <?php if((string) old('toss_winner_id', $match->toss_winner_id) === (string) $opponentTeam->id): echo 'selected'; endif; ?>><?php echo e($teamBName); ?></option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.elected_to')); ?> <span class="apf-required">*</span></label>
                <select name="toss_elected" required>
                    <option value=""><?php echo e(__('site.admin.select_one')); ?></option>
                    <option value="bat" <?php if(old('toss_elected', $match->toss_elected) === 'bat'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.bat')); ?></option>
                    <option value="bowl" <?php if(old('toss_elected', $match->toss_elected) === 'bowl'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.bowl')); ?></option>
                </select>
            </div>
        </div>

        <div class="apf-row apf-row-3">
            <div class="apf-group">
                <label><?php echo e($teamAName); ?> <?php echo e(__('site.admin.score')); ?> <span class="apf-required">*</span></label>
                <input type="number" name="team_a_score" id="team_a_score" min="0" max="999" required placeholder="<?php echo e(__('site.admin.score')); ?>" value="<?php echo e($rcbRuns); ?>" oninput="validateScore(this, 'scoreErrorA')" onkeydown="preventInvalidInput(this, event)">
                <span class="scb-error-text" id="scoreErrorA"><?php echo e(__('site.admin.score_error')); ?></span>
                <span class="scb-field-hint"><?php echo e(__('site.admin.score_hint')); ?></span>
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.wickets')); ?> <span class="apf-required">*</span></label>
                <input type="number" name="team_a_wickets" id="team_a_wickets" min="0" max="10" required placeholder="<?php echo e(__('site.admin.wickets')); ?>" value="<?php echo e($rcbWkts); ?>" oninput="validateWickets(this, 'wicketsErrorA')" onkeydown="preventInvalidInput(this, event)">
                <span class="scb-error-text" id="wicketsErrorA"><?php echo e(__('site.admin.wickets_error')); ?></span>
                <span class="scb-field-hint"><?php echo e(__('site.admin.wickets_hint')); ?></span>
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.overs')); ?> <span class="apf-required">*</span></label>
                <input type="text" name="team_a_overs" id="team_a_overs" required placeholder="e.g., 10.2" value="<?php echo e(old('team_a_overs', $match->rcb_overs ?: '0.0')); ?>" oninput="validateOvers(this, 'oversErrorA')" onkeydown="preventOversInput(this, event)" maxlength="4">
                <span class="scb-error-text" id="oversErrorA"><?php echo e(__('site.admin.overs_error')); ?></span>
                <span class="scb-field-hint"><?php echo e(__('site.admin.overs_hint')); ?></span>
            </div>
        </div>

        <div class="apf-row apf-row-3">
            <div class="apf-group">
                <label><?php echo e($teamBName); ?> <?php echo e(__('site.admin.score')); ?> <span class="apf-required">*</span></label>
                <input type="number" name="team_b_score" id="team_b_score" min="0" max="999" required placeholder="<?php echo e(__('site.admin.score')); ?>" value="<?php echo e($oppRuns); ?>" oninput="validateScore(this, 'scoreErrorB')" onkeydown="preventInvalidInput(this, event)">
                <span class="scb-error-text" id="scoreErrorB"><?php echo e(__('site.admin.score_error')); ?></span>
                <span class="scb-field-hint"><?php echo e(__('site.admin.score_hint')); ?></span>
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.wickets')); ?> <span class="apf-required">*</span></label>
                <input type="number" name="team_b_wickets" id="team_b_wickets" min="0" max="10" required placeholder="<?php echo e(__('site.admin.wickets')); ?>" value="<?php echo e($oppWkts); ?>" oninput="validateWickets(this, 'wicketsErrorB')" onkeydown="preventInvalidInput(this, event)">
                <span class="scb-error-text" id="wicketsErrorB"><?php echo e(__('site.admin.wickets_error')); ?></span>
                <span class="scb-field-hint"><?php echo e(__('site.admin.wickets_hint')); ?></span>
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.overs')); ?> <span class="apf-required">*</span></label>
                <input type="text" name="team_b_overs" id="team_b_overs" required placeholder="e.g., 10.2" value="<?php echo e(old('team_b_overs', $match->opponent_overs ?: '0.0')); ?>" oninput="validateOvers(this, 'oversErrorB')" onkeydown="preventOversInput(this, event)" maxlength="4">
                <span class="scb-error-text" id="oversErrorB"><?php echo e(__('site.admin.overs_error')); ?></span>
                <span class="scb-field-hint"><?php echo e(__('site.admin.overs_hint')); ?></span>
            </div>
        </div>

        <div class="apf-row apf-row-3">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.result_text')); ?></label>
                <input type="text" name="result_text" value="<?php echo e(old('result_text', $match->result_text)); ?>" placeholder="<?php echo e(__('site.admin.result_placeholder')); ?>">
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.winner')); ?> <span class="apf-required" id="winnerRequired">*</span></label>
                <select name="winner_team_id" id="winner_team_id" required>
                    <option value=""><?php echo e(__('site.admin.select_winner')); ?></option>
                    <?php if($rcbTeam): ?>
                        <option value="<?php echo e($rcbTeam->id); ?>" <?php if((string) old('winner_team_id', $match->winner_team_id) === (string) $rcbTeam->id): echo 'selected'; endif; ?>><?php echo e($teamAName); ?></option>
                    <?php endif; ?>
                    <?php if($opponentTeam): ?>
                        <option value="<?php echo e($opponentTeam->id); ?>" <?php if((string) old('winner_team_id', $match->winner_team_id) === (string) $opponentTeam->id): echo 'selected'; endif; ?>><?php echo e($teamBName); ?></option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.player_of_match')); ?></label>
                <select name="player_of_match_id" id="player_of_match_id">
                    <option value=""><?php echo e(__('site.admin.select_player')); ?></option>
                    <?php $__currentLoopData = $squadPlayers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($sp->id); ?>" data-team-id="<?php echo e($sp->team_id); ?>" <?php if((string) old('player_of_match_id', $match->player_of_match_id) === (string) $sp->id): echo 'selected'; endif; ?>><?php echo e($sp->display_name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <span class="scb-field-hint"><?php echo e(__('site.admin.only_squad_players_hint')); ?></span>
            </div>
        </div>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.status')); ?> <span class="apf-required">*</span></label>
                <select name="status" id="matchStatus" required onchange="toggleWinnerRequired(this.value)">
                    <option value="upcoming" <?php if(old('status', $match->status) === 'upcoming'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.upcoming')); ?></option>
                    <option value="live" <?php if(old('status', $match->status) === 'live'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.live')); ?></option>
                    <option value="completed" <?php if(old('status', $match->status) === 'completed'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.completed')); ?></option>
                    <option value="abandoned" <?php if(old('status', $match->status) === 'abandoned'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.abandoned')); ?></option>
                </select>
            </div>
        </div>

    <?php else: ?>
        <div class="apf-heading"><i class="fas fa-chart-bar"></i> <?php echo e(__('site.admin.score_information')); ?></div>

        <div class="scb-score-tabs">
            <button type="button" class="scb-score-tab active" data-tab="batting"><i class="fas fa-baseball-ball"></i> <?php echo e(__('site.admin.batting_stats')); ?></button>
            <button type="button" class="scb-score-tab" data-tab="bowling"><i class="fas fa-bowling-ball"></i> <?php echo e(__('site.admin.bowling_stats')); ?></button>
            <button type="button" class="scb-score-tab" data-tab="extras"><i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.extras')); ?></button>
            <button type="button" class="scb-score-tab" data-tab="fow"><i class="fas fa-chart-line"></i> <?php echo e(__('site.admin.fall_of_wickets')); ?></button>
            <button type="button" class="scb-score-tab" data-tab="commentary"><i class="fas fa-comment"></i> <?php echo e(__('site.admin.commentary')); ?></button>
        </div>

        <div id="scb-tab-batting" class="scb-tab-panel active">
            <div class="apf-stat-wrap">
                <table class="apf-stat-table">
                    <thead>
                        <tr>
                            <th class="apf-st-player"><?php echo e(__('site.admin.batter')); ?></th>
                            <th><?php echo e(__('site.admin.runs_short')); ?></th>
                            <th><?php echo e(__('site.admin.balls_short')); ?></th>
                            <th><?php echo e(__('site.admin.fours_short')); ?></th>
                            <th><?php echo e(__('site.admin.sixes_short')); ?></th>
                            <th><?php echo e(__('site.admin.dismissal')); ?></th>
                            <th class="apf-st-player"><?php echo e(__('site.admin.fielder')); ?></th>
                            <th class="apf-st-player"><?php echo e(__('site.admin.bowler')); ?></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="bat-<?php echo e($side); ?>-body" data-side="<?php echo e($side); ?>">
                        <?php $__currentLoopData = old("stats.{$side}.batting", $statRows['batting']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $__env->make('backend.scoreboards.partials.batting-row', ['side' => $side, 'i' => $i, 'row' => $row], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
                <button type="button" class="apf-stat-add" onclick="addStatRow('bat', '<?php echo e($side); ?>')">
                    <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_batter')); ?>

                </button>
            </div>
        </div>

        <div id="scb-tab-bowling" class="scb-tab-panel">
            <div class="apf-stat-wrap">
                <table class="apf-stat-table">
                    <thead>
                        <tr>
                            <th class="apf-st-player"><?php echo e(__('site.admin.bowler')); ?></th>
                            <th><?php echo e(__('site.admin.overs_col')); ?></th>
                            <th><?php echo e(__('site.admin.balls_short')); ?></th>
                            <th><?php echo e(__('site.admin.maidens_col')); ?></th>
                            <th><?php echo e(__('site.admin.runs_short')); ?></th>
                            <th><?php echo e(__('site.admin.wickets_col')); ?></th>
                            <th><?php echo e(__('site.admin.wides_col')); ?></th>
                            <th><?php echo e(__('site.admin.noballs_col')); ?></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="bowl-<?php echo e($side); ?>-body" data-side="<?php echo e($side); ?>">
                        <?php $__currentLoopData = old("stats.{$side}.bowling", $statRows['bowling']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $__env->make('backend.scoreboards.partials.bowling-row', ['side' => $side, 'i' => $i, 'row' => $row], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
                <button type="button" class="apf-stat-add" onclick="addStatRow('bowl', '<?php echo e($side); ?>')">
                    <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_bowler')); ?>

                </button>
            </div>
        </div>

        <div id="scb-tab-extras" class="scb-tab-panel">
            <div class="scb-extras-grid">
                <div class="apf-group">
                    <label><?php echo e(__('site.admin.byes')); ?></label>
                    <input type="number" id="scbByes" name="extras[byes]" min="0" placeholder="0" value="<?php echo e(old('extras.byes', $extrasRow->byes ?? 0)); ?>" oninput="calculateExtras()">
                </div>
                <div class="apf-group">
                    <label><?php echo e(__('site.admin.leg_byes')); ?></label>
                    <input type="number" id="scbLegByes" name="extras[leg_byes]" min="0" placeholder="0" value="<?php echo e(old('extras.leg_byes', $extrasRow->leg_byes ?? 0)); ?>" oninput="calculateExtras()">
                </div>
                <div class="apf-group">
                    <label><?php echo e(__('site.admin.wides_col')); ?></label>
                    <input type="number" id="scbWides" name="extras[wides]" min="0" placeholder="0" value="<?php echo e(old('extras.wides', $extrasRow->wides ?? 0)); ?>" oninput="calculateExtras()">
                </div>
                <div class="apf-group">
                    <label><?php echo e(__('site.admin.noballs_col')); ?></label>
                    <input type="number" id="scbNoBalls" name="extras[no_balls]" min="0" placeholder="0" value="<?php echo e(old('extras.no_balls', $extrasRow->no_balls ?? 0)); ?>" oninput="calculateExtras()">
                </div>
            </div>

            <div class="scb-extras-total">
                <label><?php echo e(__('site.admin.total_extras')); ?></label>
                <span class="scb-extras-total-value" id="scbTotalExtras">0</span>
                <input type="hidden" name="extras[total]" id="scbTotalExtrasInput" value="<?php echo e(old('extras.total', $extrasRow->total ?? ($side === 'rcb' ? $match->rcb_extras : $match->opponent_extras))); ?>">
            </div>
        </div>

        <div id="scb-tab-fow" class="scb-tab-panel">
            <div class="apf-stat-wrap">
                <table class="apf-stat-table">
                    <thead>
                        <tr>
                            <th><?php echo e(__('site.admin.score')); ?></th>
                            <th><?php echo e(__('site.admin.wicket_no')); ?></th>
                            <th class="apf-st-player"><?php echo e(__('site.admin.player_out')); ?></th>
                            <th><?php echo e(__('site.admin.over')); ?></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="fow-<?php echo e($side); ?>-body" data-side="<?php echo e($side); ?>">
                        <?php $__currentLoopData = old("fow.{$side}", $fowRows); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $__env->make('backend.scoreboards.partials.fow-row', ['side' => $side, 'i' => $i, 'row' => $row], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
                <button type="button" class="apf-stat-add" onclick="addStatRow('fow', '<?php echo e($side); ?>')">
                    <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_wicket')); ?>

                </button>
            </div>
        </div>

        <div id="scb-tab-commentary" class="scb-tab-panel">
            <div class="apf-stat-wrap">
                <table class="apf-stat-table">
                    <thead>
                        <tr>
                            <th><?php echo e(__('site.admin.end_of_over')); ?></th>
                            <th><?php echo e(__('site.admin.score_at')); ?></th>
                            <th><?php echo e(__('site.admin.ball_number')); ?></th>
                            <th><?php echo e(__('site.admin.ball_per_run')); ?></th>
                            <th class="apf-st-wide"><?php echo e(__('site.admin.description')); ?></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="commentary-<?php echo e($side); ?>-body" data-side="<?php echo e($side); ?>">
                        <?php $__currentLoopData = old("commentary.{$side}", $commentaryRows); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $__env->make('backend.scoreboards.partials.commentary-row', ['side' => $side, 'i' => $i, 'row' => $row], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
                <button type="button" class="apf-stat-add" onclick="addStatRow('commentary', '<?php echo e($side); ?>')">
                    <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_commentary')); ?>

                </button>
            </div>
        </div>
    <?php endif; ?>

    <div class="apf-actions">
        <a href="<?php echo e(route('admin.scoreboards.index')); ?>" class="apf-cancel">
            <i class="fas fa-arrow-left"></i> <?php echo e(__('site.admin.cancel')); ?>

        </a>
        <?php if($side !== 'summary'): ?>
            <button type="reset" class="apf-reset">
                <i class="fas fa-undo-alt"></i> <?php echo e(__('site.admin.reset')); ?>

            </button>
        <?php endif; ?>
        <button type="submit" class="apf-submit">
            <i class="fas fa-save"></i> <?php echo e($side === 'summary' ? __('site.admin.update_result') : __('site.admin.save')); ?>

        </button>
    </div>
</form>

<template id="tpl-bat-rcb"><?php echo $__env->make('backend.scoreboards.partials.batting-row', ['side' => 'rcb', 'i' => '__IDX__', 'row' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></template>
<template id="tpl-bat-opponent"><?php echo $__env->make('backend.scoreboards.partials.batting-row', ['side' => 'opponent', 'i' => '__IDX__', 'row' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></template>
<template id="tpl-bowl-rcb"><?php echo $__env->make('backend.scoreboards.partials.bowling-row', ['side' => 'rcb', 'i' => '__IDX__', 'row' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></template>
<template id="tpl-bowl-opponent"><?php echo $__env->make('backend.scoreboards.partials.bowling-row', ['side' => 'opponent', 'i' => '__IDX__', 'row' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></template>
<template id="tpl-fow-rcb"><?php echo $__env->make('backend.scoreboards.partials.fow-row', ['side' => 'rcb', 'i' => '__IDX__', 'row' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></template>
<template id="tpl-fow-opponent"><?php echo $__env->make('backend.scoreboards.partials.fow-row', ['side' => 'opponent', 'i' => '__IDX__', 'row' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></template>
<template id="tpl-commentary-rcb"><?php echo $__env->make('backend.scoreboards.partials.commentary-row', ['side' => 'rcb', 'i' => '__IDX__', 'row' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></template>
<template id="tpl-commentary-opponent"><?php echo $__env->make('backend.scoreboards.partials.commentary-row', ['side' => 'opponent', 'i' => '__IDX__', 'row' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></template>

<script>
var SCB_SHOW_FIELDER = ['caught', 'runout', 'stumped', 'c&b', 'hitwicket'];
var SCB_SHOW_BOWLER = ['bowled', 'caught', 'lbw', 'stumped', 'c&b', 'hitwicket'];
function toggleWon(yes) {
    var y = document.getElementById('wonYesLabel');
    var n = document.getElementById('wonNoLabel');
    if (y) y.classList.toggle('active', yes);
    if (n) n.classList.toggle('active', !yes);
}

function switchScoreSide(side) {
    if (!side) return;
    var base = '<?php echo e(url('admin/scoreboards')); ?>/<?php echo e($match->id); ?>/edit';
    window.location.href = base + '?team=' + side;
}

function preventInvalidInput(input, event) {
    var key = event.key;
    var allowedKeys = ['Backspace', 'Delete', 'Tab', 'Escape', 'Enter', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'];
    if (allowedKeys.indexOf(key) !== -1) return true;
    if (/^[0-9]$/.test(key)) {
        if (input.id === 'team_a_score' || input.id === 'team_b_score') {
            if (input.value.replace(/[^0-9]/g, '').length >= 3) { event.preventDefault(); return false; }
        }
        if (input.id === 'team_a_wickets' || input.id === 'team_b_wickets') {
            if (input.value.replace(/[^0-9]/g, '').length >= 2) { event.preventDefault(); return false; }
        }
        return true;
    }
    event.preventDefault();
    return false;
}

function preventOversInput(input, event) {
    var key = event.key;
    var allowedKeys = ['Backspace', 'Delete', 'Tab', 'Escape', 'Enter', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'];
    if (allowedKeys.indexOf(key) !== -1) return true;
    if (/^[0-9.]$/.test(key)) {
        if (key === '.' && input.value.indexOf('.') !== -1) { event.preventDefault(); return false; }
        if (input.value.replace(/[^0-9.]/g, '').length >= 4) { event.preventDefault(); return false; }
        return true;
    }
    event.preventDefault();
    return false;
}

function validateScore(input, errorId) {
    var errorEl = document.getElementById(errorId);
    var value = parseInt(input.value, 10);
    if (input.value === '' || isNaN(value)) {
        if (errorEl) errorEl.classList.remove('show');
        input.classList.remove('is-invalid');
        return true;
    }
    if (value < 0 || value > 999) {
        if (errorEl) errorEl.classList.add('show');
        input.classList.add('is-invalid');
        return false;
    }
    if (errorEl) errorEl.classList.remove('show');
    input.classList.remove('is-invalid');
    return true;
}

function validateWickets(input, errorId) {
    var errorEl = document.getElementById(errorId);
    var value = parseInt(input.value, 10);
    if (input.value === '' || isNaN(value)) {
        if (errorEl) errorEl.classList.remove('show');
        input.classList.remove('is-invalid');
        return true;
    }
    if (value < 0 || value > 10) {
        if (errorEl) errorEl.classList.add('show');
        input.classList.add('is-invalid');
        return false;
    }
    if (errorEl) errorEl.classList.remove('show');
    input.classList.remove('is-invalid');
    return true;
}

function validateOvers(input, errorId) {
    var errorEl = document.getElementById(errorId);
    var value = input.value;
    if (value === '') {
        if (errorEl) errorEl.classList.remove('show');
        input.classList.remove('is-invalid');
        return true;
    }
    var fullPattern = /^\d{1,2}\.\d{1}$/;
    if (!fullPattern.test(value) || parseFloat(value) < 1.0 || parseFloat(value) > 99.0) {
        if (errorEl) errorEl.classList.add('show');
        input.classList.add('is-invalid');
        return false;
    }
    if (errorEl) errorEl.classList.remove('show');
    input.classList.remove('is-invalid');
    return true;
}

function calculateExtras() {
    var ids = ['scbByes', 'scbLegByes', 'scbWides', 'scbNoBalls'];
    var total = 0;
    ids.forEach(function (id) {
        var el = document.getElementById(id);
        var v = parseInt(el && el.value, 10);
        if (!isNaN(v) && v > 0) total += v;
    });
    var span = document.getElementById('scbTotalExtras');
    var input = document.getElementById('scbTotalExtrasInput');
    if (span) span.textContent = String(total);
    if (input) input.value = String(total);
}

(function () {
    if (document.getElementById('scbTotalExtras')) calculateExtras();
})();

function toggleWinnerRequired(status) {
    var req = document.getElementById('winnerRequired');
    var sel = document.getElementById('winner_team_id');
    if (!req || !sel) return;
    var completed = status === 'completed';
    req.style.display = completed ? '' : 'none';
    if (completed) {
        sel.setAttribute('required', 'required');
    } else {
        sel.removeAttribute('required');
    }
}

(function () {
    var statusSel = document.getElementById('matchStatus');
    if (statusSel) toggleWinnerRequired(statusSel.value);
    refreshAllPlayerSelects();
    updateAllDismissalFields();
})();

(function () {
    var winnerSelect = document.getElementById('winner_team_id');
    var playerSelect = document.getElementById('player_of_match_id');
    if (!winnerSelect || !playerSelect) return;

    var placeholder = playerSelect.querySelector('option[value=""]').cloneNode(true);
    var playerOptions = Array.prototype.slice.call(playerSelect.options)
        .filter(function (option) { return option.value !== ''; })
        .map(function (option) { return option.cloneNode(true); });

    function filterPlayerOfMatchOptions() {
        var winnerId = winnerSelect.value;
        var selectedId = playerSelect.value;
        playerSelect.replaceChildren(placeholder.cloneNode(true));
        playerOptions.forEach(function (option) {
            if (option.dataset.teamId === winnerId) playerSelect.appendChild(option.cloneNode(true));
        });
        if (playerSelect.querySelector('option[value="' + selectedId + '"]')) {
            playerSelect.value = selectedId;
        }
    }

    winnerSelect.addEventListener('change', filterPlayerOfMatchOptions);
    filterPlayerOfMatchOptions();
})();

(function () {
    function setZeroStyle(input) {
        var isZero = input.value === '0' || input.value === '0.0';
        if (isZero) {
            input.dataset.scbZeroDefault = input.value;
        } else if (input.value !== '') {
            delete input.dataset.scbZeroDefault;
        }
        input.classList.toggle('scb-zero-value', isZero);
    }

    var zeroValueInputs = '.apf-card input[type="number"], .apf-card input[type="text"]';
    document.querySelectorAll(zeroValueInputs).forEach(setZeroStyle);
    document.addEventListener('focusin', function (event) {
        var input = event.target;
        if (!input.matches(zeroValueInputs)) return;
        if (input.classList.contains('scb-zero-value')) {
            input.value = '';
            input.classList.remove('scb-zero-value');
        }
    });
    document.addEventListener('focusout', function (event) {
        var input = event.target;
        if (!input.matches(zeroValueInputs)) return;
        if (input.value === '' && input.dataset.scbZeroDefault) {
            input.value = input.dataset.scbZeroDefault;
        }
        setZeroStyle(input);
    });
    document.addEventListener('input', function (event) {
        if (event.target.matches(zeroValueInputs)) setZeroStyle(event.target);
    });
})();

function addStatRow(kind, side) {
    var tpl = document.getElementById('tpl-' + kind + '-' + side);
    var body = document.getElementById(kind + '-' + side + '-body');
    if (!tpl || !body) return;

    var next = body.querySelectorAll('tr').length;
    var html = tpl.innerHTML.replaceAll('__IDX__', String(next));
    var holder = document.createElement('tbody');
    holder.innerHTML = html;
    var tr = holder.firstElementChild;
    if (tr) body.appendChild(tr);
    refreshAllPlayerSelects();
    updateAllDismissalFields();
}

function removeStatRow(btn) {
    var tr = btn.closest('tr');
    if (tr) tr.remove();
    refreshAllPlayerSelects();
}

function refreshSelectGroup(cls) {
    var selects = Array.prototype.slice.call(document.querySelectorAll('select.' + cls));
    var chosen = {};
    selects.forEach(function (s) { if (s.value) chosen[s.value] = true; });
    selects.forEach(function (s) {
        Array.prototype.forEach.call(s.options, function (opt) {
            if (!opt.value) return;
            opt.style.display = (chosen[opt.value] && s.value !== opt.value) ? 'none' : '';
        });
    });
}

function refreshAllPlayerSelects() {
    refreshSelectGroup('scb-bat-select');
    refreshSelectGroup('scb-bowl-select');
}

function applyDismissalCell(td, show) {
    if (!td) return;
    td.classList.toggle('scb-cell-off', !show);
    Array.prototype.forEach.call(td.querySelectorAll('select, input'), function (el) {
        el.disabled = !show;
        if (!show && el.tagName === 'SELECT') el.value = '';
    });
}

function updateDismissalFields(sel) {
    var tr = sel.closest('tr');
    if (!tr) return;
    var v = sel.value;
    applyDismissalCell(tr.querySelector('.scb-td-fielder'), SCB_SHOW_FIELDER.indexOf(v) !== -1);
    applyDismissalCell(tr.querySelector('.scb-td-bowler'), SCB_SHOW_BOWLER.indexOf(v) !== -1);
}

function updateAllDismissalFields() {
    Array.prototype.forEach.call(document.querySelectorAll('select.scb-dismissal-select'), updateDismissalFields);
}

document.addEventListener('change', function (e) {
    var t = e.target;
    if (!t || !t.classList) return;
    if (t.classList.contains('scb-bat-select')) refreshSelectGroup('scb-bat-select');
    if (t.classList.contains('scb-bowl-select')) refreshSelectGroup('scb-bowl-select');
});

(function () {
    var tabBtns = document.querySelectorAll('.scb-score-tab');
    tabBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            tabBtns.forEach(function (b) { b.classList.remove('active'); });
            document.querySelectorAll('.scb-tab-panel').forEach(function (p) { p.classList.remove('active'); });
            btn.classList.add('active');
            var panel = document.getElementById('scb-tab-' + btn.dataset.tab);
            if (panel) panel.classList.add('active');
        });
    });

    var params = new URLSearchParams(window.location.search);
    var team = params.get('team');
    if (team === 'summary' || !team) return;
    var body = document.getElementById('bat-' + team + '-body');
    if (!body) return;
    var wrap = body.closest('.apf-stat-wrap');
    if (!wrap) return;
    wrap.classList.add('scb-side-focus');
    setTimeout(function () {
        wrap.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 200);
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\scoreboards\form.blade.php ENDPATH**/ ?>