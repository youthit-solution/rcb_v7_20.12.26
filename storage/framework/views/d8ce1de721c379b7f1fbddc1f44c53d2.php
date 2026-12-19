<?php $__env->startSection('title', ($player->display_name ?? $player->name ?? __('site.players')) . ' — ' . __('site.player_page.profile')); ?>
<?php $__env->startSection('meta_description', __('site.meta.player_profile', ['name' => $player->display_name ?? $player->name])); ?>

<?php $__env->startSection('content'); ?>
<?php
    $tr = function (string $key, string $default) {
        $val = __($key);
        return ($val === $key) ? $default : $val;
    };

    $displayName = $player->display_name ?? $player->name ?? 'Player';
    $displayRole = $player->display_role ?? $player->playing_role ?? $player->role ?? '';
    $displayBio  = $player->display_bio ?? $player->description ?? '';

    $dobRaw   = $player->date_of_birth ?? $player->dob ?? null;
    $debutRaw = $player->debut ?? null;
    $dobText  = $dobRaw ? \Carbon\Carbon::parse($dobRaw)->format('d M Y') : 'N/A';
    $debutText = $debutRaw ? \Carbon\Carbon::parse($debutRaw)->format('d M Y') : 'N/A';

    $locationParts = array_filter([
        $player->district_name ?? $player->district->name ?? null,
        $player->thana_name ?? $player->thana->name ?? null,
        $player->nationality ?? 'Bangladesh',
    ]);
    $locationText = implode(', ', $locationParts);

    // ===== Batting Stats Normalization =====
    $battingCollection = collect($stats['batting'] ?? []);
    $totalMatchesBat  = 0;
    $totalInningsBat  = 0;
    $totalNotOutsBat  = 0;
    $totalRunsBat     = 0;
    $totalBallsBat    = 0;
    $highestScoreBat  = 0;
    $totalFiftiesBat  = 0;
    $totalHundredsBat = 0;
    $totalFoursBat    = 0;
    $totalSixesBat    = 0;
    $totalDucksBat    = 0;

    $battingRows = $battingCollection->map(function ($stat) use (
        &$totalMatchesBat, &$totalInningsBat, &$totalNotOutsBat, &$totalRunsBat,
        &$totalBallsBat, &$highestScoreBat, &$totalFiftiesBat, &$totalHundredsBat,
        &$totalFoursBat, &$totalSixesBat, &$totalDucksBat
    ) {
        $label    = data_get($stat, 'tournament_name') ?? data_get($stat, 'year') ?? 'N/A';
        $matches  = (int) (data_get($stat, 'matches') ?? 0);
        $innings  = (int) (data_get($stat, 'innings') ?? data_get($stat, 'inns') ?? 0);
        $notOuts  = (int) (data_get($stat, 'not_outs') ?? data_get($stat, 'not_out') ?? 0);
        $runs     = (int) (data_get($stat, 'runs') ?? 0);
        $hs       = (int) (data_get($stat, 'highest_score') ?? data_get($stat, 'hs') ?? 0);
        $avgRaw   = data_get($stat, 'average') ?? data_get($stat, 'avg');
        $srRaw    = data_get($stat, 'strike_rate') ?? data_get($stat, 'sr');
        $balls    = (int) (data_get($stat, 'balls') ?? 0);
        $fifties  = (int) (data_get($stat, 'fifties') ?? data_get($stat, '50s') ?? 0);
        $hundreds = (int) (data_get($stat, 'hundreds') ?? data_get($stat, '100s') ?? 0);
        $fours    = (int) (data_get($stat, 'fours') ?? data_get($stat, '4s') ?? 0);
        $sixes    = (int) (data_get($stat, 'sixes') ?? data_get($stat, '6s') ?? 0);
        $ducks    = (int) (data_get($stat, 'ducks') ?? 0);

        $avg = $avgRaw !== null ? (float) $avgRaw : ($innings > 0 ? round($runs / $innings, 2) : 0);
        $sr  = $srRaw !== null ? (float) $srRaw : ($balls > 0 ? round(($runs / $balls) * 100, 2) : 0);

        if ($balls === 0 && $runs > 0 && $sr > 0) {
            $balls = (int) round(($runs * 100) / $sr);
        }

        $totalMatchesBat  += $matches;
        $totalInningsBat  += $innings;
        $totalNotOutsBat  += $notOuts;
        $totalRunsBat     += $runs;
        $totalBallsBat    += $balls;
        $totalFiftiesBat  += $fifties;
        $totalHundredsBat += $hundreds;
        $totalFoursBat    += $fours;
        $totalSixesBat    += $sixes;
        $totalDucksBat    += $ducks;
        if ($hs > $highestScoreBat) {
            $highestScoreBat = $hs;
        }

        return [
            'label'    => $label,
            'matches'  => $matches,
            'innings'  => $innings,
            'not_outs' => $notOuts,
            'runs'     => $runs,
            'avg'      => number_format($avg, 2),
            'hs'       => $hs,
            'sr'       => number_format($sr, 2),
            'fifties'  => $fifties,
            'hundreds' => $hundreds,
            'ducks'    => $ducks,
            'fours'    => $fours,
            'sixes'    => $sixes,
        ];
    });

    $overallBatAvg = $totalInningsBat > 0 ? number_format(round($totalRunsBat / $totalInningsBat, 2), 2) : '0.00';
    $overallBatSR  = $totalBallsBat > 0 ? number_format(round(($totalRunsBat / $totalBallsBat) * 100, 2), 2) : '0.00';

    // ===== Bowling Stats Normalization =====
    $bowlingCollection = collect($stats['bowling'] ?? []);
    $totalMatchesBow = 0;
    $totalInningsBow = 0;
    $totalOversBow   = 0.0;
    $totalBallsBow   = 0;
    $totalMaidensBow = 0;
    $totalRunsBow    = 0;
    $totalWicketsBow = 0;
    $totalThreesBow  = 0;
    $totalFivesBow   = 0;
    $bestBBI         = '0';
    $bestBBIW        = -1;
    $bestBBIR        = PHP_INT_MAX;

    $bowlingRows = $bowlingCollection->map(function ($stat) use (
        &$totalMatchesBow, &$totalInningsBow, &$totalOversBow, &$totalBallsBow,
        &$totalMaidensBow, &$totalRunsBow, &$totalWicketsBow, &$totalThreesBow,
        &$totalFivesBow, &$bestBBI, &$bestBBIW, &$bestBBIR
    ) {
        $label   = data_get($stat, 'tournament_name') ?? data_get($stat, 'year') ?? 'N/A';
        $matches = (int) (data_get($stat, 'matches') ?? 0);
        $innings = (int) (data_get($stat, 'innings') ?? data_get($stat, 'inns') ?? 0);
        $overs   = (float) (data_get($stat, 'overs') ?? 0);
        $balls   = (int) (data_get($stat, 'balls') ?? 0);
        $maidens = (int) (data_get($stat, 'maidens') ?? data_get($stat, 'mdns') ?? 0);
        $runs    = (int) (data_get($stat, 'runs') ?? 0);
        $wickets = (int) (data_get($stat, 'wickets') ?? data_get($stat, 'wkts') ?? 0);
        $bbi     = (string) (data_get($stat, 'bbi') ?? '0');
        $avgRaw  = data_get($stat, 'average') ?? data_get($stat, 'avg');
        $ecoRaw  = data_get($stat, 'economy') ?? data_get($stat, 'econ');
        $threes  = (int) (data_get($stat, 'threes') ?? data_get($stat, 'three_wickets') ?? data_get($stat, '3w') ?? 0);
        $fives   = (int) (data_get($stat, 'fives') ?? data_get($stat, 'five_wickets') ?? data_get($stat, '5w') ?? 0);

        $avg = $avgRaw !== null ? (float) $avgRaw : ($wickets > 0 ? round($runs / $wickets, 2) : 0);
        $eco = $ecoRaw !== null ? (float) $ecoRaw : ($overs > 0 ? round($runs / $overs, 2) : 0);

        $totalMatchesBow += $matches;
        $totalInningsBow += $innings;
        $totalOversBow   += $overs;
        $totalBallsBow   += $balls;
        $totalMaidensBow += $maidens;
        $totalRunsBow    += $runs;
        $totalWicketsBow += $wickets;
        $totalThreesBow  += $threes;
        $totalFivesBow   += $fives;

        if (preg_match('/^(\d+)\s*[-\/]\s*(\d+)$/', $bbi, $m)) {
            $bw = (int) $m[1];
            $br = (int) $m[2];
            if ($bw > $bestBBIW || ($bw === $bestBBIW && $br < $bestBBIR)) {
                $bestBBIW = $bw;
                $bestBBIR = $br;
                $bestBBI  = $bbi;
            }
        } elseif ($bbi !== '0' && $bbi !== '' && $bestBBI === '0') {
            $bestBBI = $bbi;
        }

        return [
            'label'   => $label,
            'matches' => $matches,
            'innings' => $innings,
            'overs'   => number_format($overs, 2),
            'balls'   => $balls,
            'maidens' => $maidens,
            'runs'    => $runs,
            'wickets' => $wickets,
            'bbi'     => $bbi,
            'avg'     => number_format($avg, 2),
            'eco'     => number_format($eco, 2),
            'threes'  => $threes,
            'fives'   => $fives,
        ];
    });

    $overallBowAvg = $totalWicketsBow > 0 ? number_format(round($totalRunsBow / $totalWicketsBow, 2), 2) : '0.00';
    $overallBowEco = $totalOversBow > 0 ? number_format(round($totalRunsBow / $totalOversBow, 2), 2) : '0.00';

    // ===== Fielding Stats Normalization =====
    $fieldingCollection = collect($stats['fielding'] ?? []);
    $totalMatchesField = 0;
    $totalCatchesField = 0;
    $totalStumpsField  = 0;
    $totalRunOutsField = 0;

    $fieldingRows = $fieldingCollection->map(function ($stat) use (
        &$totalMatchesField, &$totalCatchesField, &$totalStumpsField, &$totalRunOutsField
    ) {
        $label   = data_get($stat, 'tournament_name') ?? data_get($stat, 'year') ?? 'N/A';
        $matches = (int) (data_get($stat, 'matches') ?? 0);
        $catches = (int) (data_get($stat, 'catches') ?? 0);
        $stumps  = (int) (data_get($stat, 'stumps') ?? data_get($stat, 'stumpings') ?? 0);
        $runOuts = (int) (data_get($stat, 'run_outs') ?? 0);

        $totalMatchesField += $matches;
        $totalCatchesField += $catches;
        $totalStumpsField  += $stumps;
        $totalRunOutsField += $runOuts;

        return [
            'label'    => $label,
            'matches'  => $matches,
            'catches'  => $catches,
            'stumps'   => $stumps,
            'run_outs' => $runOuts,
        ];
    });

    $heroMatches = $totalMatchesBat ?: ($player->matches_played ?? 0);
    $heroRuns    = $totalRunsBat ?: ($player->runs ?? 0);
    $heroWickets = $totalWicketsBow ?: ($player->wickets ?? 0);
?>

<div class="profile-page-wrap">
    <div class="profile-container">

        <!-- ===== TOP SECTION ===== -->
        <div class="profile-top">
            <div class="bg-decoration"></div>

            <div class="profile-grid">

                <!-- Player Image -->
                <div class="player-image-wrap">
                    <div class="glow"></div>
                    <div class="image-box">
                        <img src="<?php echo e($player->photo_url); ?>" alt="<?php echo e($displayName); ?>">
                    </div>
                </div>

                <!-- Player Info -->
                <div class="player-info-wrap">

                    <!-- Name -->
                    <div class="player-name-wrap">
                        <h1><?php echo e($displayName); ?></h1>
                        <div class="underline"></div>
                    </div>

                    <!-- Role Badge -->
                    <?php if(!empty($displayRole)): ?>
                        <div class="player-role-badge">
                            <span><?php echo e($displayRole); ?> <?php if(!empty($player->badge)): ?> (<?php echo e(strtoupper($player->badge)); ?>) <?php endif; ?></span>
                        </div>
                    <?php endif; ?>

                    <!-- Style Badges -->
                    <?php if(!empty($player->batting_style) || !empty($player->bowling_style) || !empty($player->jersey_number)): ?>
                        <div class="style-badges">
                            <?php if(!empty($player->batting_style)): ?>
                                <span class="badge batting"><?php echo e($player->batting_style); ?></span>
                            <?php endif; ?>
                            <?php if(!empty($player->bowling_style)): ?>
                                <span class="badge bowling"><?php echo e($player->bowling_style); ?></span>
                            <?php endif; ?>
                            <?php if(!empty($player->jersey_number)): ?>
                                <span class="badge bowling">#<?php echo e($player->jersey_number); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Location -->
                    <p class="player-location">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                        </svg>
                        <?php echo e($locationText); ?>

                    </p>

                    <!-- Details Grid -->
                    <div class="details-grid">
                        <div class="detail-card">
                            <div class="label"><?php echo e($tr('site.player_page.full_name', 'Full Name')); ?></div>
                            <div class="value"><?php echo e($displayName); ?></div>
                        </div>
                        <div class="detail-card">
                            <div class="label"><?php echo e($tr('site.dob', 'Date of Birth')); ?></div>
                            <div class="value"><?php echo e($dobText); ?></div>
                        </div>
                        <div class="detail-card">
                            <div class="label"><?php echo e($tr('site.debut', 'Debut')); ?></div>
                            <div class="value"><?php echo e($debutText); ?></div>
                        </div>
                    </div>

                    <!-- Stats Cards -->
                    <div class="stats-grid-cards">
                        <div class="stat-card-item">
                            <div class="hover-bg rose"></div>
                            <div class="content">
                                <div class="icon-wrap">
                                    <div class="icon-box teal">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="stat-number teal"><?php echo e($heroMatches); ?></div>
                                <div class="stat-label rose"><?php echo e($tr('site.matches', 'Matches')); ?></div>
                            </div>
                        </div>

                        <div class="stat-card-item">
                            <div class="hover-bg sky"></div>
                            <div class="content">
                                <div class="icon-wrap">
                                    <div class="icon-box red">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="stat-number red"><?php echo e($heroRuns); ?></div>
                                <div class="stat-label sky"><?php echo e($tr('site.runs', 'Runs')); ?></div>
                            </div>
                        </div>

                        <div class="stat-card-item">
                            <div class="hover-bg amber"></div>
                            <div class="content">
                                <div class="icon-wrap">
                                    <div class="icon-box amber">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="stat-number amber"><?php echo e($heroWickets); ?></div>
                                <div class="stat-label amber"><?php echo e($tr('site.wickets', 'Wickets')); ?></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- ===== ABOUT SECTION ===== -->
        <?php if(!empty($displayBio)): ?>
            <div class="about-section">
                <div class="heading">
                    <h2><?php echo e($tr('site.about_player', 'About Player')); ?> <span></span></h2>
                </div>
                <div class="content">
                    <div class="bio-text" id="playerBioText"><?php echo nl2br(e($displayBio)); ?></div>
                    <button type="button" class="bio-toggle" id="playerBioToggle" aria-expanded="false" aria-controls="playerBioText" hidden>
                        <span class="bio-more"><?php echo e($tr('site.see_more', 'See more')); ?></span>
                        <span class="bio-less" hidden><?php echo e($tr('site.see_less', 'See less')); ?></span>
                    </button>
                </div>
            </div>
        <?php endif; ?>

        <!-- ===== STATISTICS ===== -->
        <div class="stats-header">
            <div class="wrapper">
                <h2><?php echo e($tr('site.statistics', 'Statistics')); ?> <span></span></h2>
            </div>
        </div>

        <!-- ===== TABS & TABLES ===== -->
        <div class="tabs-wrapper" id="playerProfileTabs">

            <!-- Tab Buttons -->
            <div class="tab-buttons">
                <button type="button" class="tab-btn active" data-tab="batting"><?php echo e($tr('site.batting', 'Batting')); ?></button>
                <button type="button" class="tab-btn" data-tab="bowling"><?php echo e($tr('site.bowling', 'Bowling')); ?></button>
                <button type="button" class="tab-btn" data-tab="fielding"><?php echo e($tr('site.fielding', 'Fielding')); ?></button>
            </div>

            <!-- ===== BATTING TAB ===== -->
            <div class="tab-panel active" data-panel="batting">
                <div class="table-wrap">
                    <div class="summary-cards">
                        <div class="summary-card teal">
                            <span class="label"><?php echo e($tr('site.matches', 'Matches')); ?></span>
                            <span class="number"><?php echo e($totalMatchesBat); ?></span>
                        </div>
                        <div class="summary-card amber">
                            <span class="label"><?php echo e($tr('site.runs', 'Runs')); ?></span>
                            <span class="number"><?php echo e($totalRunsBat); ?></span>
                        </div>
                        <div class="summary-card purple">
                            <span class="label"><?php echo e($tr('site.highest_score', 'Highest Score')); ?></span>
                            <span class="number"><?php echo e($highestScoreBat); ?></span>
                        </div>
                        <div class="summary-card indigo">
                            <span class="label"><?php echo e($tr('site.average', 'Average')); ?></span>
                            <span class="number"><?php echo e($overallBatAvg); ?></span>
                        </div>
                    </div>

                    <?php if($battingRows->isNotEmpty()): ?>
                        <table class="stats-table">
                            <thead>
                                <tr>
                                    <th><?php echo e($tr('site.year', 'Year')); ?></th>
                                    <th class="center"><?php echo e($tr('site.m', 'M')); ?></th>
                                    <th class="center"><?php echo e($tr('site.innings', 'Inns')); ?></th>
                                    <th class="center"><?php echo e($tr('site.not_out', 'NO')); ?></th>
                                    <th class="center"><?php echo e($tr('site.runs', 'Runs')); ?></th>
                                    <th class="center"><?php echo e($tr('site.avg', 'Avg')); ?></th>
                                    <th class="center"><?php echo e($tr('site.hs', 'HS')); ?></th>
                                    <th class="center"><?php echo e($tr('site.sr', 'S/R')); ?></th>
                                    <th class="center"><?php echo e($tr('site.fifties', '50s')); ?></th>
                                    <th class="center"><?php echo e($tr('site.hundreds', '100s')); ?></th>
                                    <th class="center"><?php echo e($tr('site.ducks', 'Duck')); ?></th>
                                    <th class="center"><?php echo e($tr('site.fours', '4s')); ?></th>
                                    <th class="center"><?php echo e($tr('site.sixes', '6s')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $battingRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($row['label']); ?></td>
                                        <td class="center"><?php echo e($row['matches']); ?></td>
                                        <td class="center"><?php echo e($row['innings']); ?></td>
                                        <td class="center"><?php echo e($row['not_outs']); ?></td>
                                        <td class="center highlight"><?php echo e($row['runs']); ?></td>
                                        <td class="center"><?php echo e($row['avg']); ?></td>
                                        <td class="center"><span class="hs-badge"><?php echo e($row['hs']); ?></span></td>
                                        <td class="center"><?php echo e($row['sr']); ?></td>
                                        <td class="center"><?php echo e($row['fifties']); ?></td>
                                        <td class="center"><?php echo e($row['hundreds']); ?></td>
                                        <td class="center"><?php echo e($row['ducks']); ?></td>
                                        <td class="center"><?php echo e($row['fours']); ?></td>
                                        <td class="center"><?php echo e($row['sixes']); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <tr class="overall-row">
                                    <td><strong><?php echo e($tr('site.overall', 'Overall')); ?></strong></td>
                                    <td class="center"><?php echo e($totalMatchesBat); ?></td>
                                    <td class="center"><?php echo e($totalInningsBat); ?></td>
                                    <td class="center"><?php echo e($totalNotOutsBat); ?></td>
                                    <td class="center highlight"><?php echo e($totalRunsBat); ?></td>
                                    <td class="center"><?php echo e($overallBatAvg); ?></td>
                                    <td class="center"><?php echo e($highestScoreBat); ?></td>
                                    <td class="center"><?php echo e($overallBatSR); ?></td>
                                    <td class="center"><?php echo e($totalFiftiesBat); ?></td>
                                    <td class="center"><?php echo e($totalHundredsBat); ?></td>
                                    <td class="center"><?php echo e($totalDucksBat); ?></td>
                                    <td class="center"><?php echo e($totalFoursBat); ?></td>
                                    <td class="center"><?php echo e($totalSixesBat); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="no-data"><?php echo e($tr('site.no_batting_stats', 'No batting statistics available.')); ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ===== BOWLING TAB ===== -->
            <div class="tab-panel" data-panel="bowling">
                <div class="table-wrap">
                    <div class="summary-cards">
                        <div class="summary-card indigo">
                            <span class="label"><?php echo e($tr('site.wickets', 'Wickets')); ?></span>
                            <span class="number"><?php echo e($totalWicketsBow); ?></span>
                        </div>
                        <div class="summary-card purple">
                            <span class="label"><?php echo e($tr('site.best_bowling', 'Best Bowling')); ?></span>
                            <span class="number"><?php echo e($bestBBI); ?></span>
                        </div>
                        <div class="summary-card pink">
                            <span class="label"><?php echo e($tr('site.economy', 'Economy')); ?></span>
                            <span class="number"><?php echo e($overallBowEco); ?></span>
                        </div>
                        <div class="summary-card rose">
                            <span class="label"><?php echo e($tr('site.five_wickets', '5 Wickets')); ?></span>
                            <span class="number"><?php echo e($totalFivesBow); ?></span>
                        </div>
                    </div>

                    <?php if($bowlingRows->isNotEmpty()): ?>
                        <table class="stats-table">
                            <thead>
                                <tr>
                                    <th><?php echo e($tr('site.year', 'Year')); ?></th>
                                    <th class="center"><?php echo e($tr('site.m', 'M')); ?></th>
                                    <th class="center"><?php echo e($tr('site.innings', 'Inns')); ?></th>
                                    <th class="center"><?php echo e($tr('site.overs', 'Overs')); ?></th>
                                    <th class="center"><?php echo e($tr('site.balls', 'Balls')); ?></th>
                                    <th class="center"><?php echo e($tr('site.maidens', 'Mdns')); ?></th>
                                    <th class="center"><?php echo e($tr('site.runs', 'Runs')); ?></th>
                                    <th class="center"><?php echo e($tr('site.wickets', 'Wkts')); ?></th>
                                    <th class="center"><?php echo e($tr('site.bbi', 'BBI')); ?></th>
                                    <th class="center"><?php echo e($tr('site.avg', 'Avg')); ?></th>
                                    <th class="center"><?php echo e($tr('site.economy', 'Economy')); ?></th>
                                    <th class="center"><?php echo e($tr('site.three_wickets', '3w')); ?></th>
                                    <th class="center"><?php echo e($tr('site.five_wickets_short', '5w')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $bowlingRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($row['label']); ?></td>
                                        <td class="center"><?php echo e($row['matches']); ?></td>
                                        <td class="center"><?php echo e($row['innings']); ?></td>
                                        <td class="center"><?php echo e($row['overs']); ?></td>
                                        <td class="center"><?php echo e($row['balls']); ?></td>
                                        <td class="center"><?php echo e($row['maidens']); ?></td>
                                        <td class="center"><?php echo e($row['runs']); ?></td>
                                        <td class="center highlight-indigo"><?php echo e($row['wickets']); ?></td>
                                        <td class="center"><span class="bbi-badge"><?php echo e($row['bbi']); ?></span></td>
                                        <td class="center"><?php echo e($row['avg']); ?></td>
                                        <td class="center"><?php echo e($row['eco']); ?></td>
                                        <td class="center"><?php echo e($row['threes']); ?></td>
                                        <td class="center"><?php echo e($row['fives']); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <tr class="overall-row">
                                    <td><strong><?php echo e($tr('site.overall', 'Overall')); ?></strong></td>
                                    <td class="center"><?php echo e($totalMatchesBow); ?></td>
                                    <td class="center"><?php echo e($totalInningsBow); ?></td>
                                    <td class="center"><?php echo e(number_format($totalOversBow, 2)); ?></td>
                                    <td class="center"><?php echo e($totalBallsBow); ?></td>
                                    <td class="center"><?php echo e($totalMaidensBow); ?></td>
                                    <td class="center"><?php echo e($totalRunsBow); ?></td>
                                    <td class="center highlight-indigo"><?php echo e($totalWicketsBow); ?></td>
                                    <td class="center"><span class="bbi-badge"><?php echo e($bestBBI); ?></span></td>
                                    <td class="center"><?php echo e($overallBowAvg); ?></td>
                                    <td class="center"><?php echo e($overallBowEco); ?></td>
                                    <td class="center"><?php echo e($totalThreesBow); ?></td>
                                    <td class="center"><?php echo e($totalFivesBow); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="no-data"><?php echo e($tr('site.no_bowling_stats', 'No bowling statistics available.')); ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ===== FIELDING TAB ===== -->
            <div class="tab-panel" data-panel="fielding">
                <div class="table-wrap">
                    <div class="summary-cards">
                        <div class="summary-card emerald">
                            <span class="label"><?php echo e($tr('site.catches', 'Catches')); ?></span>
                            <span class="number"><?php echo e($totalCatchesField); ?></span>
                        </div>
                        <div class="summary-card green">
                            <span class="label"><?php echo e($tr('site.stumps', 'Stumps')); ?></span>
                            <span class="number"><?php echo e($totalStumpsField); ?></span>
                        </div>
                        <div class="summary-card teal">
                            <span class="label"><?php echo e($tr('site.run_out', 'Run Outs')); ?></span>
                            <span class="number"><?php echo e($totalRunOutsField); ?></span>
                        </div>
                    </div>

                    <?php if($fieldingRows->isNotEmpty()): ?>
                        <table class="stats-table">
                            <thead>
                                <tr>
                                    <th><?php echo e($tr('site.year', 'Year')); ?></th>
                                    <th class="center"><?php echo e($tr('site.m', 'M')); ?></th>
                                    <th class="center"><?php echo e($tr('site.catches', 'Catches')); ?></th>
                                    <th class="center"><?php echo e($tr('site.stumps', 'Stumps')); ?></th>
                                    <th class="center"><?php echo e($tr('site.run_out', 'Run Outs')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $fieldingRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($row['label']); ?></td>
                                        <td class="center"><?php echo e($row['matches']); ?></td>
                                        <td class="center highlight-emerald"><?php echo e($row['catches']); ?></td>
                                        <td class="center"><?php echo e($row['stumps']); ?></td>
                                        <td class="center"><?php echo e($row['run_outs']); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <tr class="overall-row">
                                    <td><strong><?php echo e($tr('site.overall', 'Overall')); ?></strong></td>
                                    <td class="center"><?php echo e($totalMatchesField); ?></td>
                                    <td class="center highlight-emerald"><?php echo e($totalCatchesField); ?></td>
                                    <td class="center"><?php echo e($totalStumpsField); ?></td>
                                    <td class="center"><?php echo e($totalRunOutsField); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="no-data"><?php echo e($tr('site.no_fielding_stats', 'No fielding statistics available.')); ?></div>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <p style="margin-top: 2rem; text-align: center;">
            <a href="<?php echo e(route('players.index')); ?>" class="btn btn-outline"><?php echo e($tr('site.back_to_players', 'Back to Players')); ?></a>
        </p>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const root = document.getElementById('playerProfileTabs');
    if (!root) return;
    const buttons = root.querySelectorAll('.tab-btn[data-tab]');
    const panels  = root.querySelectorAll('.tab-panel[data-panel]');

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = btn.getAttribute('data-tab');
            buttons.forEach(function (b) {
                b.classList.toggle('active', b === btn);
            });
            panels.forEach(function (p) {
                p.classList.toggle('active', p.getAttribute('data-panel') === target);
            });
        });
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\players\profile.blade.php ENDPATH**/ ?>