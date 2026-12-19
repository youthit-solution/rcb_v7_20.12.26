<?php
    $battingSide = $match->liveScoreSession?->batting_side;
    $rcbBatting = $battingSide === 'rcb';
    $opponentBatting = $battingSide === 'opponent';
    $rcbHasLiveInnings = $match->hasStartedLiveInningsFor('rcb');
    $opponentHasLiveInnings = $match->hasStartedLiveInningsFor('opponent');
    $tossSummary = $match->tossWinner && $match->toss_elected
        ? __('site.match_info.toss_line', [
            'team' => $match->tossWinner->display_name,
            'opted' => $match->toss_elected === 'bowl' ? __('site.match_info.bowl') : __('site.match_info.bat'),
        ])
        : null;
?>

<a class="match-card live-match-card home-live-card"
   href="<?php echo e(route('scoreboard.show', $match->scoreboard_route_key)); ?>"
   <?php if($match->liveScoreSession && $match->liveScoreSession->status !== 'setup'): ?>
       data-state-url="<?php echo e(route('live-score.data', $match->scoreboard_route_key)); ?>"
   <?php endif; ?>>
    <span class="badge badge-matchno"><?php echo e(__('site.match')); ?> <?php echo e($match->match_number); ?></span>
    <span class="badge badge-live"><?php echo e(__('site.live_score.live')); ?></span>
    <div class="match-date-pill"><?php echo e($match->match_date->translatedFormat('d M Y')); ?></div>
    <div class="home-live-teams">
        <div class="home-live-team<?php echo e($rcbBatting ? ' batting' : ''); ?>" data-live-side="rcb">
            <img loading="lazy" src="<?php echo e($match->rcb_logo_url); ?>" alt="<?php echo e(__('site.rcb_team_name')); ?>" class="team-logo">
            <span class="home-live-name"><?php echo e(__('site.rcb_team_name')); ?><small data-live-state="rcb"><?php echo e($rcbBatting ? __('site.live_score.batting') : __('site.live_score.yet_to_bat')); ?></small></span>
            <strong><span data-live-score="rcb"><?php echo e($rcbHasLiveInnings ? ($match->rcb_score ?: ($rcbBatting ? '0-0' : '-')) : '-'); ?></span><small data-live-overs="rcb"><?php echo e($rcbHasLiveInnings ? '(' . ($match->rcb_overs ?: '0.0') . ' ov)' : ''); ?></small></strong>
        </div>
        <div class="home-live-team<?php echo e($opponentBatting ? ' batting' : ''); ?>" data-live-side="opponent">
            <?php if($match->opponent_logo_url): ?>
                <img loading="lazy" src="<?php echo e($match->opponent_logo_url); ?>" alt="<?php echo e($match->display_opponent_name); ?>" class="team-logo opponent">
            <?php else: ?>
                <span class="team-logo opponent"><?php echo e(mb_strtoupper(mb_substr($match->display_opponent_name, 0, 2))); ?></span>
            <?php endif; ?>
            <span class="home-live-name"><?php echo e($match->display_opponent_name); ?><small data-live-state="opponent"><?php echo e($opponentBatting ? __('site.live_score.batting') : __('site.live_score.yet_to_bat')); ?></small></span>
            <strong><span data-live-score="opponent"><?php echo e($opponentHasLiveInnings ? ($match->opponent_score ?: ($opponentBatting ? '0-0' : '-')) : '-'); ?></span><small data-live-overs="opponent"><?php echo e($opponentHasLiveInnings ? '(' . ($match->opponent_overs ?: '0.0') . ' ov)' : ''); ?></small></strong>
        </div>
    </div>
    <span class="match-footer home-live-footer">
        <span class="home-live-footer-text">
            <?php if($tossSummary): ?>
                <?php echo e($tossSummary); ?>

            <?php elseif($rcbHasLiveInnings || $opponentHasLiveInnings): ?>
                <?php echo e(__('site.live_score.batting_status', ['team' => $opponentBatting ? $match->display_opponent_name : __('site.rcb_team_name')])); ?>

            <?php else: ?>
                <?php echo e(__('site.live_score.match_about_to_begin')); ?>

            <?php endif; ?>
        </span>
    </span>
</a>

<?php if (! $__env->hasRenderedOnce('a92cd7aa-a7cd-4ac7-b8b6-7f986b569858')): $__env->markAsRenderedOnce('a92cd7aa-a7cd-4ac7-b8b6-7f986b569858'); ?>
    <?php $__env->startPush('scripts'); ?>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            var cards = Array.prototype.slice.call(document.querySelectorAll('.live-match-card[data-state-url]'));

            async function refreshCard(card) {
                try {
                    var response = await fetch(card.dataset.stateUrl, { headers: { 'Accept': 'application/json' } });
                    if (!response.ok) throw new Error('Live match refresh failed (' + response.status + ').');
                    var snapshot = await response.json();
                    if (!snapshot.available) return;

                    ['rcb', 'opponent'].forEach(function (side) {
                        var inningsNumber = Object.keys(snapshot.innings_sides || {}).find(function (number) {
                            return snapshot.innings_sides[number] === side;
                        });
                        var innings = inningsNumber ? snapshot.innings && snapshot.innings[inningsNumber] : null;
                        var hasScore = innings && (
                            Number(inningsNumber) < Number(snapshot.innings_number)
                            || side === snapshot.batting_side
                            || innings.legal_balls
                            || innings.runs
                            || innings.wickets
                        );
                        var score = card.querySelector('[data-live-score="' + side + '"]');
                        var overs = card.querySelector('[data-live-overs="' + side + '"]');
                        var state = card.querySelector('[data-live-state="' + side + '"]');
                        var team = card.querySelector('[data-live-side="' + side + '"]');

                        if (score) score.textContent = hasScore ? (innings.runs || 0) + '-' + (innings.wickets || 0) : '-';
                        if (overs) overs.textContent = hasScore ? '(' + (innings.overs || '0.0') + ' ov)' : '';
                        if (state) state.textContent = side === snapshot.batting_side && snapshot.status === 'live'
                            ? <?php echo json_encode(__('site.live_score.batting'), 15, 512) ?>
                            : (hasScore ? (Number(inningsNumber) === 1
                                ? <?php echo json_encode(__('site.live_score.first_innings'), 15, 512) ?>
                                : <?php echo json_encode(__('site.live_score.second_innings'), 15, 512) ?>
                            ) : <?php echo json_encode(__('site.live_score.yet_to_bat'), 15, 512) ?>);
                        if (team) team.classList.toggle('batting', side === snapshot.batting_side);
                    });
                } catch (error) {
                    console.error('Unable to refresh live match card.', error);
                }
            }

            cards.forEach(function (card) {
                refreshCard(card);
                window.setInterval(function () { refreshCard(card); }, 6000);
            });
        });
        </script>
    <?php $__env->stopPush(); ?>
<?php endif; ?>
<?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\partials\live-match-card.blade.php ENDPATH**/ ?>