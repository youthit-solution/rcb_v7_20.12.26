<?php $__env->startSection('title', __('site.match') . '-' . $match->match_number . ': ' . $match->display_match_name); ?>
<?php $__env->startSection('meta_description', __('site.meta.match', ['number' => $match->match_number, 'name' => $match->display_match_name])); ?>

<?php
    $sbSplitScore = function (?string $score): array {
        if (!$score || $score === '-') {
            return [null, null];
        }

        $parts = explode('-', $score, 2);

        return [$parts[0], $parts[1] ?? null];
    };

    $sbBallChips = function (?string $seq): string {
        $seq = trim((string) $seq);

        if ($seq === '') {
            return '';
        }

        $out = [];

        foreach (preg_split('/\s+/', $seq) as $token) {
            $spans = [];

            foreach (explode('+', $token) as $chunk) {
                $c = strtolower($chunk);

                if (str_contains($c, 'wd')) {
                    $cls = 'bb-wd';
                } elseif ($c === 'n' || str_contains($c, 'nb')) {
                    $cls = 'bb-nb';
                } elseif (str_contains($c, 'lb')) {
                    $cls = 'bb-lb';
                } elseif ($c === 'l' || str_ends_with($c, 'l')) {
                    $cls = 'bb-lb';
                } elseif ($c === 'b' || str_ends_with($c, 'b')) {
                    $cls = 'bb-b';
                } elseif (str_contains($c, 'w')) {
                    $cls = 'bb-w';
                } elseif ($c === '0') {
                    $cls = 'bb-dot';
                } elseif (in_array($c, ['1', '2', '3', '4', '5', '6'], true)) {
                    $cls = 'bb-r' . $c;
                } else {
                    $cls = 'bb-r';
                }

                $spans[] = '<span class="bb-chip ' . $cls . '">' . e($chunk) . '</span>';
            }

            $out[] = implode('', $spans);
        }

        return implode('', $out);
    };

    [$rcbRuns, $rcbWickets] = $sbSplitScore($match->rcb_score);
    [$oppRuns, $oppWickets] = $sbSplitScore($match->opponent_score);

    $flags = $scorecard['flags'];
    $hasLiveScore = $match->status === 'live';
    $liveOvers = $liveState['overs'] ?? [];
    $rcbTeamName = __('site.rcb_team_name');

    $matchFull = __('site.match') . '-' . $match->match_number . ': ' . $match->display_match_name;

    $rcbInnings = !empty($scorecard['rcb']) ? $scorecard['rcb'] : null;
    $oppInnings = !empty($scorecard['opponent']) ? $scorecard['opponent'] : null;
    $hasSummaryCards = $rcbInnings !== null && $oppInnings !== null;
    $hasScorecard = $rcbInnings !== null || $oppInnings !== null;
    $hasOvers = $flags['commentary'] || !empty($liveOvers);

    $tabDefs = [
        ['matchinfo', '&#8505;&#65039;', __('site.tabs.info'), true],
        ['live', '&#128225;', __('site.tabs.live'), $hasLiveScore],
        ['summary', '&#128202;', __('site.tabs.summary'), $flags['result'] || $match->status === 'completed'],
        ['scorecard', '&#128203;', __('site.tabs.scorecard'), $hasScorecard],
        ['squad', '&#128101;', __('site.tabs.squad'), $flags['squad']],
        ['commentary', '&#127951;', __('site.tabs.overs'), $hasOvers],
    ];

    $tabs = array_values(array_filter($tabDefs, fn ($t) => $t[3]));
    $activeTab = $match->status === 'live'
        ? 'live'
        : ($match->status === 'completed'
            ? 'summary'
            : ($match->status === 'upcoming'
                ? (!empty($flags['squad']) ? 'squad' : 'matchinfo')
                : ($flags['result'] ? 'summary' : ($hasScorecard ? 'scorecard' : ($hasOvers ? 'commentary' : 'matchinfo')))));

    $rcbTeamSlug = 'real-challenger-boys';
    $oppTeamSlug = \Illuminate\Support\Str::slug($match->opponent_name);

    $summaryCards = [];
    if ($hasSummaryCards) {
        $summaryTeams = [
            ['key' => 'rcb', 'name' => $rcbTeamName],
            ['key' => 'opponent', 'name' => $match->display_opponent_name],
        ];

        foreach ($summaryTeams as $t) {
            $inn = $scorecard[$t['key']];

            $topBat = collect($inn['batting'])
                ->sortByDesc('runs')
                ->take(3)
                ->values()
                ->map(fn ($b) => $b + ['notOut' => str_starts_with(strtolower($b['dismissal']), 'not out')]);

            $topBowl = collect($inn['bowling'])
                ->sort(fn ($a, $b) => [$b['wickets'], $a['runs']] <=> [$a['wickets'], $b['runs']])
                ->take(3)
                ->values();

            $summaryCards[] = [
                'name' => $t['name'],
                'slug' => $t['key'] === 'rcb' ? $rcbTeamSlug : $oppTeamSlug,
                'score' => $inn['total'],
                'wickets' => $inn['wickets'],
                'overs' => $inn['overs'],
                'batting' => $topBat,
                'bowling' => $topBowl,
            ];
        }
    }
?>

<?php $__env->startPush('head'); ?>
    <?php
        $eventStatus = match ($match->status) {
            'live' => 'https://schema.org/EventInProgress',
            'upcoming' => 'https://schema.org/EventScheduled',
            'completed' => 'https://schema.org/EventCompleted',
            'abandoned' => 'https://schema.org/EventCancelled',
            default => null,
        };
        $eventData = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'SportsEvent',
            'name' => $matchFull,
            'description' => __('site.meta.match', ['number' => $match->match_number, 'name' => $matchFull]),
            'url' => route('scoreboard.show', $match->scoreboard_route_key),
            'startDate' => $match->match_date?->toAtomString(),
            'eventStatus' => $eventStatus,
            'sport' => 'Cricket',
            'homeTeam' => ['@type' => 'SportsTeam', 'name' => $rcbTeamName],
            'awayTeam' => ['@type' => 'SportsTeam', 'name' => $match->display_opponent_name],
            'location' => $match->venue ? ['@type' => 'Place', 'name' => $match->venue] : null,
            'organizer' => ['@type' => 'Organization', 'name' => __('site.brand'), 'url' => url('/')],
        ], static fn ($value) => $value !== null);
    ?>
    <script type="application/ld+json">
        <?php echo json_encode($eventData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>

    </script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="sb-card<?php echo e($activeTab === 'live' ? ' sb-card-live-hidden' : ''); ?>" id="sbMatchCard">
            <?php if($match->status === 'live' && $match->liveScoreSession && $match->liveScoreSession->status !== 'setup'): ?>
                <div class="sb-live-cta">
                    <a href="<?php echo e(route('live-score.show', $match->scoreboard_route_key)); ?>"><i class="fas fa-broadcast-tower"></i> <?php echo e(__('site.live_score.public_view')); ?></a>
                </div>
            <?php endif; ?>
            <div class="sb-topline"><span class="sb-matchname"><?php echo e($matchFull); ?></span></div>
            <div class="sb-topline"><span class="sb-date"><?php echo e($match->match_date->translatedFormat('M d, Y')); ?> &bull; <?php echo e($match->match_date->translatedFormat('h:i A')); ?></span></div>
            <div class="sb-topline"><span class="sb-venue"><?php echo e($match->venue ?: __('site.match_info.venue_not_set')); ?></span></div>
            <?php if($match->status === 'completed' && $match->toss_winner_id): ?>
                <div class="sb-topline"><span class="sb-toss"><?php echo e(__('site.match_info.toss_line', ['team' => $match->tossWinner?->display_name ?? '-', 'opted' => $match->toss_elected === 'bowl' ? __('site.match_info.bowl') : __('site.match_info.bat')])); ?></span></div>
            <?php endif; ?>

            <div class="sb-names">
                <a href="<?php echo e(route('teams.profile', $rcbTeamSlug)); ?>" class="sb-name sb-name-right"><?php echo e($rcbTeamName); ?></a>
                <div class="sb-vs"><span><?php echo e(__('site.vs')); ?></span></div>
                <a href="<?php echo e(route('teams.profile', $oppTeamSlug)); ?>" class="sb-name sb-name-left"><?php echo e($match->display_opponent_name); ?></a>
            </div>

            <div class="sb-columns">
                <div class="sb-team">
                    <div class="sb-logo-row">
                        <img src="<?php echo e($match->rcb_logo_url); ?>" alt="<?php echo e($rcbTeamName); ?>" class="sb-logo">
                    </div>
                    <a class="sb-teamname" href="<?php echo e(route('teams.profile', $rcbTeamSlug)); ?>"><?php echo e($rcbTeamName); ?></a>
                    <div class="sb-score">
                        <?php if($rcbRuns !== null): ?>
                            <?php echo e($rcbRuns); ?><?php if($rcbWickets !== null): ?><span class="sb-score-w">-<?php echo e($rcbWickets); ?></span><?php endif; ?>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </div>
                    <?php if(filled($match->rcb_score) && filled($match->rcb_overs)): ?>
                        <div class="sb-overs"><?php echo e($match->rcb_overs); ?> <?php echo e(__('site.scorecard.overs_short')); ?></div>
                    <?php endif; ?>
                </div>

                <div class="sb-result">
                    <div class="sb-result-label"><?php echo e(__('site.match_info.result')); ?></div>
                    <?php if($match->status === 'completed' && $match->display_result_text): ?>
                        <div class="sb-result-text <?php echo e($match->won ? '' : 'sb-result-lost'); ?>"><?php echo e($match->display_result_text); ?></div>
                    <?php else: ?>
                        <div class="sb-result-text sb-result-pending">-</div>
                    <?php endif; ?>
                    <div class="sb-divider"></div>
                    <?php if($match->status === 'completed' && $match->playerOfMatch): ?>
                        <div class="sb-pom">
                            <span class="sb-pom-label">&#127942; <?php echo e(__('site.match_info.player_of_match')); ?></span>
                            <a href="<?php echo e(route('players.profile', $match->playerOfMatch)); ?>" class="sb-pom-link"><?php echo e($match->playerOfMatch->display_name); ?></a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="sb-team">
                    <div class="sb-logo-row">
                        <?php if($match->opponent_logo_url): ?>
                            <img src="<?php echo e($match->opponent_logo_url); ?>" alt="<?php echo e($match->display_opponent_name); ?>" class="sb-logo">
                        <?php else: ?>
                            <div class="sb-logo-fallback"><?php echo e(strtoupper(substr($match->opponent_short_name ?: $match->opponent_name, 0, 2))); ?></div>
                        <?php endif; ?>
                    </div>
                    <a class="sb-teamname" href="<?php echo e(route('teams.profile', $oppTeamSlug)); ?>"><?php echo e($match->display_opponent_name); ?></a>
                    <div class="sb-score">
                        <?php if($oppRuns !== null): ?>
                            <?php echo e($oppRuns); ?><?php if($oppWickets !== null): ?><span class="sb-score-w">-<?php echo e($oppWickets); ?></span><?php endif; ?>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </div>
                    <?php if(filled($match->opponent_score) && filled($match->opponent_overs)): ?>
                        <div class="sb-overs"><?php echo e($match->opponent_overs); ?> <?php echo e(__('site.scorecard.overs_short')); ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="sb-tabs-card">
            <div class="sb-tabs">
                <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button class="sb-tab-btn<?php echo e($tab[0] === $activeTab ? ' active' : ''); ?>" data-tab="<?php echo e($tab[0]); ?>" aria-controls="sb-tab-<?php echo e($tab[0]); ?>" aria-selected="<?php echo e($tab[0] === $activeTab ? 'true' : 'false'); ?>"><?php echo $tab[1]; ?> <?php echo e($tab[2]); ?></button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="sb-content-card">
            <?php if($tabDefs[1][3]): ?>
            <div class="sb-tab-content<?php echo e($activeTab === 'live' ? ' active' : ''); ?>" id="sb-tab-live">
                <?php echo $__env->make('frontend.scoreboard.live-tab', ['liveState' => $liveState], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <?php endif; ?>

            <?php if($tabDefs[2][3]): ?>
            <div class="sb-tab-content<?php echo e($activeTab === 'summary' ? ' active' : ''); ?>" id="sb-tab-summary">
                <?php if($hasSummaryCards): ?>
                    <?php $__currentLoopData = $summaryCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="sum-card">
                            <div class="sum-head">
                                <a class="sum-team" href="<?php echo e(route('teams.profile', $card['slug'])); ?>"><?php echo e($card['name']); ?></a>
                                <span class="sum-score"><?php echo e($card['score']); ?>-<?php echo e($card['wickets']); ?> <small>(<?php echo e($card['overs']); ?> <?php echo e(__('site.scorecard.overs_short')); ?>)</small></span>
                            </div>
                            <div class="sum-body">
                                <div>
                                    <?php $__currentLoopData = $card['batting']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="sum-row">
                                            <?php if($b['id'] ?? null): ?>
                                                <a href="<?php echo e(route('players.profile', \Illuminate\Support\Str::slug($b['name']))); ?>" class="sum-name"><?php echo e($b['name']); ?></a>
                                            <?php else: ?>
                                                <span class="sum-name"><?php echo e($b['name']); ?></span>
                                            <?php endif; ?>
                                            <span class="sum-fig"><?php echo e($b['runs']); ?><?php echo e($b['notOut'] ? '*' : ''); ?> <small>(<?php echo e($b['balls']); ?>)</small></span>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <div>
                                    <?php $__currentLoopData = $card['bowling']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="sum-row">
                                            <?php if($bo['id']): ?>
                                                <a href="<?php echo e(route('players.profile', \Illuminate\Support\Str::slug($bo['name']))); ?>" class="sum-name sum-bowler-name"><?php echo e($bo['name']); ?></a>
                                            <?php else: ?>
                                                <span class="sum-name sum-bowler-name"><?php echo e($bo['name']); ?></span>
                                            <?php endif; ?>
                                            <span class="sum-fig"><?php echo e($bo['wickets']); ?>-<?php echo e($bo['runs']); ?></span>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <div class="sb-summary">
                        <div class="sb-sum-block">
                            <div class="sb-sum-head">
                                <span><?php echo e($rcbTeamName); ?></span>
                                <span class="sb-sum-score"><?php echo e($match->rcb_score ?? '-'); ?><?php echo e($match->rcb_overs ? ' (' . $match->rcb_overs . ')' : ''); ?></span>
                            </div>
                            <div class="sb-sum-row"><span><?php echo e(__('site.scorecard.overs')); ?></span><span><?php echo e($match->rcb_overs ?? '-'); ?></span></div>
                            <div class="sb-sum-row"><span><?php echo e(__('site.match_info.match')); ?></span><span><?php echo e($match->format); ?></span></div>
                            <?php if($match->tournament): ?>
                                <div class="sb-sum-row"><span><?php echo e(__('site.match_info.tournament')); ?></span><span><?php echo e($match->tournament->display_name); ?></span></div>
                            <?php endif; ?>
                        </div>
                        <div class="sb-sum-block">
                            <div class="sb-sum-head">
                                <span><?php echo e($match->display_opponent_name); ?></span>
                                <span class="sb-sum-score"><?php echo e($match->opponent_score ?? '-'); ?><?php echo e($match->opponent_overs ? ' (' . $match->opponent_overs . ')' : ''); ?></span>
                            </div>
                            <div class="sb-sum-row"><span><?php echo e(__('site.scorecard.overs')); ?></span><span><?php echo e($match->opponent_overs ?? '-'); ?></span></div>
                            <div class="sb-sum-row"><span><?php echo e(__('site.match_info.result')); ?></span><span><?php echo e($match->display_result_text ?: __('site.match_status.' . $match->status)); ?></span></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if($tabDefs[3][3]): ?>
            <div class="sb-tab-content<?php echo e($activeTab === 'scorecard' ? ' active' : ''); ?>" id="sb-tab-scorecard">
                <?php if($rcbInnings || $oppInnings): ?>
                    <?php if($rcbInnings && $oppInnings): ?>
                    <div class="score-subtabs">
                        <div class="subtab-pair">
                            <button class="score-subtab-btn active" data-innings="rcb"><?php echo e($rcbTeamName); ?></button>
                            <button class="score-subtab-btn" data-innings="opp"><?php echo e($match->display_opponent_name); ?></button>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($rcbInnings): ?>
                    <div class="scorecard-innings active" id="innings-rcb">
                        <?php echo $__env->make('frontend.scoreboard.innings', [
                            'innings' => $rcbInnings,
                            'teamName' => $rcbTeamName,
                            'teamSlug' => $rcbTeamSlug,
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                    <?php endif; ?>

                    <?php if($oppInnings): ?>
                    <div class="scorecard-innings<?php echo e($rcbInnings ? '' : ' active'); ?>" id="innings-opp">
                        <?php echo $__env->make('frontend.scoreboard.innings', [
                            'innings' => $oppInnings,
                            'teamName' => $match->display_opponent_name,
                            'teamSlug' => $oppTeamSlug,
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if($tabDefs[4][3]): ?>
            <div class="sb-tab-content<?php echo e($activeTab === 'squad' ? ' active' : ''); ?>" id="sb-tab-squad">
                <?php
                    $rcbSquad = $scorecard['squads']['rcb'] ?? [];
                    $oppSquad = $scorecard['squads']['opponent'] ?? [];
                ?>
                <?php if($rcbSquad || $oppSquad): ?>
                    <?php if($rcbSquad && $oppSquad): ?>
                    <div class="squad-subtabs">
                        <div class="subtab-pair">
                            <button class="squad-subtab-btn active" data-squad="rcb"><?php echo e($rcbTeamName); ?></button>
                            <button class="squad-subtab-btn" data-squad="opp"><?php echo e($match->display_opponent_name); ?></button>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($rcbSquad): ?>
                    <div class="squad-content active" id="squad-rcb">
                        <div class="table-scroll">
                            <table class="squad-table">
                                <thead>
                                    <tr>
                                        <th><?php echo e(__('site.squad.player')); ?></th>
                                        <th><?php echo e(__('site.matches')); ?></th>
                                        <th><?php echo e(__('site.squad.innings')); ?></th>
                                        <th><?php echo e(__('site.runs')); ?></th>
                                        <th><?php echo e(__('site.squad.average')); ?></th>
                                        <th><?php echo e(__('site.squad.highest_score')); ?></th>
                                        <th><?php echo e(__('site.squad.sr')); ?></th>
                                        <th><?php echo e(__('site.squad.fifties')); ?></th>
                                        <th><?php echo e(__('site.squad.hundreds')); ?></th>
                                        <th><?php echo e(__('site.scorecard.wickets')); ?></th>
                                        <th><?php echo e(__('site.squad.economy')); ?>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $scorecard['squads']['rcb']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <div class="squad-player-cell">
                                                    <?php if($p['photo']): ?>
                                                        <img src="<?php echo e($p['photo']); ?>" alt="<?php echo e($p['name']); ?>" class="squad-photo">
                                                    <?php else: ?>
                                                        <span class="squad-photo squad-photo-fallback"><?php echo e(mb_strtoupper(mb_substr($p['name'], 0, 1))); ?></span>
                                                    <?php endif; ?>
                                                    <?php if($p['id']): ?>
                                                        <a href="<?php echo e(route('players.profile', \Illuminate\Support\Str::slug($p['name']))); ?>" class="player-name-link"><?php echo e($p['name']); ?></a>
                                                    <?php else: ?>
                                                        <span class="player-name-link"><?php echo e($p['name']); ?></span>
                                                    <?php endif; ?>
                                                    <?php if(($p['squad_type'] ?? 'playing') === 'extra'): ?>
                                                        <span class="squad-extra-tag"><?php echo e(($p['position'] === 12 ? '12th' : ($p['position'] === 13 ? '13th' : '14th'))); ?> Man</span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td><?php echo e($p['matches']); ?></td>
                                            <td><?php echo e($p['innings']); ?></td>
                                            <td class="t-bold"><?php echo e($p['runs']); ?></td>
                                            <td><?php echo e($p['avg']); ?></td>
                                            <td><?php echo e($p['hs']); ?></td>
                                            <td><?php echo e($p['bat_sr']); ?></td>
                                            <td><?php echo e($p['fifties']); ?></td>
                                            <td><?php echo e($p['hundreds']); ?></td>
                                            <td class="t-teal"><?php echo e($p['wickets']); ?></td>
                                            <td><?php echo e($p['economy']); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($oppSquad): ?>
                    <div class="squad-content<?php echo e($rcbSquad ? '' : ' active'); ?>" id="squad-opp">
                        <div class="table-scroll">
                            <table class="squad-table">
                                <thead>
                                    <tr>
                                        <th><?php echo e(__('site.squad.player')); ?></th>
                                        <th><?php echo e(__('site.matches')); ?></th>
                                        <th><?php echo e(__('site.squad.innings')); ?></th>
                                        <th><?php echo e(__('site.runs')); ?></th>
                                        <th><?php echo e(__('site.squad.average')); ?></th>
                                        <th><?php echo e(__('site.squad.highest_score')); ?></th>
                                        <th><?php echo e(__('site.squad.sr')); ?></th>
                                        <th><?php echo e(__('site.squad.fifties')); ?></th>
                                        <th><?php echo e(__('site.squad.hundreds')); ?></th>
                                        <th><?php echo e(__('site.scorecard.wickets')); ?></th>
                                        <th><?php echo e(__('site.squad.economy')); ?>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $oppSquad; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <div class="squad-player-cell">
                                                    <?php if($p['photo']): ?>
                                                        <img src="<?php echo e($p['photo']); ?>" alt="<?php echo e($p['name']); ?>" class="squad-photo">
                                                    <?php else: ?>
                                                        <span class="squad-photo squad-photo-fallback"><?php echo e(mb_strtoupper(mb_substr($p['name'], 0, 1))); ?></span>
                                                    <?php endif; ?>
                                                    <?php if($p['id']): ?>
                                                        <a href="<?php echo e(route('players.profile', \Illuminate\Support\Str::slug($p['name']))); ?>" class="player-name-link"><?php echo e($p['name']); ?></a>
                                                    <?php else: ?>
                                                        <span class="player-name-link"><?php echo e($p['name']); ?></span>
                                                    <?php endif; ?>
                                                    <?php if(($p['squad_type'] ?? 'playing') === 'extra'): ?>
                                                        <span class="squad-extra-tag"><?php echo e(($p['position'] === 12 ? '12th' : ($p['position'] === 13 ? '13th' : '14th'))); ?> Man</span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td><?php echo e($p['matches']); ?></td>
                                            <td><?php echo e($p['innings']); ?></td>
                                            <td class="t-bold"><?php echo e($p['runs']); ?></td>
                                            <td><?php echo e($p['avg']); ?></td>
                                            <td><?php echo e($p['hs']); ?></td>
                                            <td><?php echo e($p['bat_sr']); ?></td>
                                            <td><?php echo e($p['fifties']); ?></td>
                                            <td><?php echo e($p['hundreds']); ?></td>
                                            <td class="t-teal"><?php echo e($p['wickets']); ?></td>
                                            <td><?php echo e($p['economy']); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if($tabDefs[0][3]): ?>
            <div class="sb-tab-content<?php echo e($activeTab === 'matchinfo' ? ' active' : ''); ?>" id="sb-tab-matchinfo">
                <?php
                    $infoSquads = $scorecard['info_squads'] ?? [];
                    $infoStatus = match ($match->status) {
                        'live' => __('site.live_score.live'),
                        'completed' => __('site.live_score.completed'),
                        'upcoming' => __('site.upcoming'),
                        default => __('site.match_status.' . $match->status),
                    };
                    $tossInfo = $match->tossWinner && $match->toss_elected
                        ? __('site.match_info.toss_line', [
                            'team' => $match->tossWinner->display_name,
                            'opted' => $match->toss_elected === 'bowl' ? __('site.match_info.bowl') : __('site.match_info.bat'),
                        ])
                        : null;
                    $infoFacts = [
                        [__('site.match_info.match'), $matchFull],
                        [__('site.match_info.tournament'), $match->tournament?->display_name ?: $match->format],
                        [__('site.match_info.date'), $match->match_date->translatedFormat('F j, Y')],
                        [__('site.live_score.time'), $match->match_date->translatedFormat('g:i A')],
                        [__('site.match_info.venue'), $match->venue ?: __('site.match_info.venue_not_set')],
                        [__('site.match_info.status'), $infoStatus],
                        [__('site.match_info.toss'), $tossInfo],
                    ];
                    $infoTeams = [
                        ['key' => 'rcb', 'name' => $rcbTeamName, 'logo' => $match->rcb_logo_url],
                        ['key' => 'opponent', 'name' => $match->display_opponent_name, 'logo' => $match->opponent_logo_url],
                    ];
                ?>

                <div class="sb-info-page">
                    <section class="sb-info-overview">
                        <div class="sb-info-title">
                            <span class="sb-info-title-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" focusable="false">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 11v5m0-8h.01"></path>
                                </svg>
                            </span>
                            <div>
                                <h2><?php echo e(__('site.live_score.match_information')); ?></h2>
                                <p><?php echo e($matchFull); ?></p>
                            </div>
                        </div>
                        <div class="sb-info-facts">
                            <?php $__currentLoopData = $infoFacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(filled($value)): ?>
                                    <div class="sb-info-fact">
                                        <span><?php echo e($label); ?></span>
                                        <span class="sb-info-colon" aria-hidden="true">:</span>
                                        <strong><?php echo e($value); ?></strong>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </section>

                    <?php if(filled($match->match_info)): ?>
                        <section class="sb-info-description">
                            <h3><i class="fas fa-circle-info" aria-hidden="true"></i> <?php echo e(__('site.live_score.match_information')); ?></h3>
                            <div class="sb-match-info-text"><?php echo \App\Support\MatchInfoSanitizer::sanitize($match->match_info); ?></div>
                        </section>
                    <?php endif; ?>

                    <?php if(!empty($infoSquads['rcb']) || !empty($infoSquads['opponent'])): ?>
                        <div class="sb-info-squads">
                            <?php $__currentLoopData = $infoTeams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $teamSquad = $infoSquads[$team['key']] ?? ['playing' => [], 'extra' => []];
                                ?>
                                <?php if($teamSquad['playing'] || $teamSquad['extra']): ?>
                                    <section class="sb-info-squad">
                                        <header class="sb-info-squad-head">
                                            <?php if($team['logo']): ?>
                                                <img src="<?php echo e($team['logo']); ?>" alt="<?php echo e($team['name']); ?>" loading="lazy">
                                            <?php else: ?>
                                                <span class="sb-info-logo-fallback"><?php echo e(mb_strtoupper(mb_substr($team['name'], 0, 2))); ?></span>
                                            <?php endif; ?>
                                            <div>
                                                <h3><?php echo e($team['name']); ?></h3>
                                                <span><?php echo e(__('site.live_score.playing_xi')); ?></span>
                                            </div>
                                        </header>
                                        <?php if($teamSquad['playing']): ?>
                                            <ol class="sb-info-player-list">
                                                <?php $__currentLoopData = $teamSquad['playing']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $player): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li>
                                                        <span class="sb-info-player-number"><?php echo e(sprintf('%02d', $loop->iteration)); ?></span>
                                                        <img src="<?php echo e($player['photo']); ?>" alt="" loading="lazy">
                                                        <span class="sb-info-player-name"><?php echo e($player['name']); ?><?php if($player['role']): ?><small><?php echo e($player['role']); ?></small><?php endif; ?></span>
                                                    </li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </ol>
                                        <?php else: ?>
                                            <p class="sb-info-empty"><?php echo e(__('site.live_score.no_squad')); ?></p>
                                        <?php endif; ?>

                                        <?php if($teamSquad['extra']): ?>
                                            <div class="sb-info-reserves-title"><?php echo e(__('site.live_score.reserves')); ?></div>
                                            <div class="sb-info-reserves">
                                                <?php $__currentLoopData = $teamSquad['extra']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $player): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <div class="sb-info-reserve">
                                                        <span><?php echo e($player['position']); ?>th Man</span>
                                                        <strong><?php echo e($player['name']); ?></strong>
                                                        <?php if($player['role']): ?><small><?php echo e($player['role']); ?></small><?php endif; ?>
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        <?php endif; ?>
                                    </section>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if($tabDefs[5][3]): ?>
            <div class="sb-tab-content<?php echo e($activeTab === 'commentary' ? ' active' : ''); ?>" id="sb-tab-commentary">
                <?php
                    $oversRows = !empty($liveOvers) ? $liveOvers : $scorecard['commentary'];
                    $cmRcb = array_values(array_filter($oversRows, fn ($c) => $c['side'] === 'rcb'));
                    $cmOpp = array_values(array_filter($oversRows, fn ($c) => $c['side'] === 'opponent'));
                ?>
                <?php if($cmRcb && $cmOpp): ?>
                    <div class="score-subtabs">
                        <div class="subtab-pair">
                            <button class="overs-subtab-btn active" data-over="rcb"><?php echo e($rcbTeamName); ?></button>
                            <button class="overs-subtab-btn" data-over="opp"><?php echo e($match->display_opponent_name); ?></button>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if($cmRcb): ?>
                    <div class="overs-content active" id="overs-rcb">
                        <div class="table-scroll">
                            <table class="bowl-table">
                                <thead>
                                    <tr>
                                        <th><?php echo e(__('site.live_score.over')); ?></th>
                                        <th><?php echo e(__('site.admin.score_at')); ?></th>
                                        <th><?php echo e(__('site.admin.ball_per_run')); ?></th>
                                        <th><?php echo e(__('site.admin.description')); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $cmRcb; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($cm['over']); ?></td>
                                            <td><?php echo e($cm['score']); ?></td>
                                            <td class="overs-runs-cell"><?php echo $sbBallChips($cm['runs']); ?></td>
                                            <td><?php echo e($cm['description']); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if($cmOpp): ?>
                    <div class="overs-content<?php echo e($cmRcb ? '' : ' active'); ?>" id="overs-opp">
                        <div class="table-scroll">
                            <table class="bowl-table">
                                <thead>
                                    <tr>
                                        <th><?php echo e(__('site.live_score.over')); ?></th>
                                        <th><?php echo e(__('site.admin.score_at')); ?></th>
                                        <th><?php echo e(__('site.admin.ball_per_run')); ?></th>
                                        <th><?php echo e(__('site.admin.description')); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $cmOpp; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($cm['over']); ?></td>
                                            <td><?php echo e($cm['score']); ?></td>
                                            <td class="overs-runs-cell"><?php echo $sbBallChips($cm['runs']); ?></td>
                                            <td><?php echo e($cm['description']); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <p style="margin-top: 2rem; text-align: center;">
            <a href="<?php echo e(route('fixtures.index')); ?>" class="btn btn-outline"><?php echo e(__('site.back_to_matches')); ?></a>
        </p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var tabButtons = Array.prototype.slice.call(document.querySelectorAll('.sb-tab-btn[data-tab]'));
        var liveScore = document.getElementById('scoreboardLiveScore');

        function activateTab(tabName) {
            var button = tabButtons.find(function (item) {
                return item.getAttribute('data-tab') === tabName;
            });
            var target = document.getElementById('sb-tab-' + tabName);
            if (!button || !target) return;

            tabButtons.forEach(function (item) {
                var active = item === button;
                item.classList.toggle('active', active);
                item.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            document.querySelectorAll('.sb-tab-content').forEach(function (panel) {
                panel.classList.toggle('active', panel === target);
            });
            var matchCard = document.getElementById('sbMatchCard');
            if (matchCard) matchCard.classList.toggle('sb-card-live-hidden', tabName === 'live');
        }

        tabButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                activateTab(btn.getAttribute('data-tab'));
            });
        });

        if (liveScore) {
            liveScore.addEventListener('scoreboard:status', function (event) {
                if (event.detail?.status === 'completed') activateTab('summary');
            });
            if (liveScore.dataset.status === 'completed') activateTab('summary');
        }

        function bindSubtabs(buttonSelector, dataAttr, panelClass, idPrefix) {
            var buttons = Array.prototype.slice.call(document.querySelectorAll(buttonSelector));
            var panels = Array.prototype.slice.call(document.querySelectorAll(panelClass));

            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var key = btn.getAttribute(dataAttr);

                    buttons.forEach(function (b) {
                        b.classList.toggle('active', b === btn);
                    });

                    panels.forEach(function (panel) {
                        panel.classList.toggle('active', panel.id === idPrefix + key);
                    });
                });
            });
        }

        bindSubtabs('.score-subtab-btn[data-innings]', 'data-innings', '.scorecard-innings', 'innings-');
        bindSubtabs('.squad-subtab-btn[data-squad]', 'data-squad', '.squad-content', 'squad-');
        bindSubtabs('.overs-subtab-btn[data-over]', 'data-over', '.overs-content', 'overs-');
    });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\scoreboard\show.blade.php ENDPATH**/ ?>