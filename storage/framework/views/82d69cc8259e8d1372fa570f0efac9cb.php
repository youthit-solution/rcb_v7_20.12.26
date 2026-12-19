<section class="sb-live"
         id="scoreboardLiveScore"
         data-state-url="<?php echo e(route('live-score.data', $match->scoreboard_route_key)); ?>"
         data-rcb-name="<?php echo e(__('site.rcb_team_name')); ?>"
         data-opponent-name="<?php echo e($match->display_opponent_name); ?>"
         data-rcb-logo="<?php echo e($match->rcb_logo_url); ?>"
         data-opponent-logo="<?php echo e($match->opponent_logo_url); ?>">
    <div class="lv-hero" aria-live="polite">
        <div class="lv-hero-top">
            <span class="lv-pill lv-pill--live"><span class="lv-pulse"></span><span id="scoreboardLiveStatus"><?php echo e(__('site.live_score.live')); ?></span></span>
        </div>

        <div class="lvs">
            <div class="lvs-team lvs-team--left" id="scoreboardTeamRcb">
                <div class="lvs-head">
                    <img class="lvs-logo" src="<?php echo e($match->rcb_logo_url); ?>" alt="<?php echo e(__('site.rcb_team_name')); ?>">
                    <div class="lvs-info">
                        <a class="lvs-name" href="<?php echo e(route('teams.profile', 'real-challenger-boys')); ?>"><?php echo e(__('site.rcb_team_name')); ?></a>
                        <span class="lvs-tag" id="scoreboardRcbState"><?php echo e(__('site.live_score.yet_to_bat')); ?></span>
                    </div>
                </div>
                <div class="lvs-score">
                    <strong class="lvs-runs" id="scoreboardRcbScore">-</strong>
                    <span class="lvs-ov" id="scoreboardRcbOvers"></span>
                </div>
            </div>

            <?php if (! ($liveState['available'] ?? false)): ?>
                <p class="lv-status lv-status--break"><?php echo e(__('site.live_score.no_live_score_data')); ?></p>
            <?php endif; ?>

            <div class="lvs-vs"><span><?php echo e(__('site.vs')); ?></span></div>

            <div class="lvs-team lvs-team--right" id="scoreboardTeamOpponent">
                <div class="lvs-head">
                    <?php if($match->opponent_logo_url): ?>
                        <img class="lvs-logo" src="<?php echo e($match->opponent_logo_url); ?>" alt="<?php echo e($match->display_opponent_name); ?>">
                    <?php else: ?>
                        <span class="lvs-logo lvs-logo--fallback"><?php echo e(mb_strtoupper(mb_substr($match->display_opponent_name, 0, 2))); ?></span>
                    <?php endif; ?>
                    <div class="lvs-info">
                        <a class="lvs-name" href="<?php echo e(route('teams.profile', \Illuminate\Support\Str::slug($match->opponent_name))); ?>"><?php echo e($match->display_opponent_name); ?></a>
                        <span class="lvs-tag" id="scoreboardOpponentState"><?php echo e(__('site.live_score.yet_to_bat')); ?></span>
                    </div>
                </div>
                <div class="lvs-score">
                    <strong class="lvs-runs" id="scoreboardOpponentScore">-</strong>
                    <span class="lvs-ov" id="scoreboardOpponentOvers"></span>
                </div>
            </div>
        </div>
    </div>

    <div class="lv-body">
        <section class="lv-tbl lv-tbl--bat">
            <div class="lv-th">
                <div class="lv-th-main"><?php echo e(__('site.live_score.batter')); ?> <em id="scoreboardBattingTeam"></em></div>
                <span>R</span><span>B</span><span>4s</span><span>6s</span><span>SR</span>
            </div>
            <div id="scoreboardBattingTable"></div>
        </section>

        <section class="lv-tbl lv-tbl--bowl">
            <div class="lv-th">
                <div class="lv-th-main"><?php echo e(__('site.live_score.bowler')); ?></div>
                <span>O</span><span>M</span><span>R</span><span>W</span><span>WD</span><span>NB</span><span>ECON</span>
            </div>
            <div id="scoreboardBowlingTable"></div>
        </section>

        <section class="lv-over">
            <div class="lv-over-label"><?php echo e(__('site.live_score.this_over')); ?> (<?php echo e(__('site.live_score.over_number')); ?> <span class="lv-over-no"><b id="scoreboardCurrentOverNumber">1</b></span>)</div>
            <div class="lv-over-chips" id="scoreboardCurrentOver"></div>
            <div class="lv-over-total"><small><?php echo e(__('site.live_score.total')); ?></small><b id="scoreboardCurrentOverTotal">0</b></div>
            <div class="lv-over-history">
                <span class="lv-over-history-label"><?php echo e(__('site.live_score.recent_balls')); ?></span>
                <div class="lv-over-chips" id="scoreboardRecentBalls"></div>
            </div>
        </section>

        <section class="lv-stats">
            <div class="lv-stat">
                <span class="lv-stat-label"><?php echo e(__('site.live_score.current_run_rate')); ?></span>
                <strong class="lv-stat-val" id="scoreboardRunRate">0.00</strong>
            </div>
            <div class="lv-stat">
                <span class="lv-stat-label"><?php echo e(__('site.live_score.partnership')); ?></span>
                <strong class="lv-stat-val" id="scoreboardPartnership">0 (0)</strong>
            </div>
        </section>

        <div class="lv-status lv-status--batting" id="scoreboardMatchSituation"></div>
    </div>
</section>

<script>
(() => {
    const root = document.getElementById('scoreboardLiveScore');
    const initial = <?php echo json_encode($liveState, 15, 512) ?>;
    if (!root || !initial?.available) return;

    const strings = {
        live: <?php echo json_encode(__('site.live_score.live'), 15, 512) ?>,
        inningsBreak: <?php echo json_encode(__('site.live_score.innings_break'), 15, 512) ?>,
        completed: <?php echo json_encode(__('site.live_score.completed'), 15, 512) ?>,
        batting: <?php echo json_encode(__('site.live_score.batting'), 15, 512) ?>,
        yetToBat: <?php echo json_encode(__('site.live_score.yet_to_bat'), 15, 512) ?>,
        firstInnings: <?php echo json_encode(__('site.live_score.first_innings'), 15, 512) ?>,
        secondInnings: <?php echo json_encode(__('site.live_score.second_innings'), 15, 512) ?>,
        striker: <?php echo json_encode(__('site.live_score.striker'), 15, 512) ?>,
        bowler: <?php echo json_encode(__('site.live_score.bowler'), 15, 512) ?>,
        previousBowler: <?php echo json_encode(__('site.live_score.previous_bowler'), 15, 512) ?>,
        notSelected: <?php echo json_encode(__('site.live_score.not_selected'), 15, 512) ?>,
        needStatus: <?php echo json_encode(__('site.live_score.need_status'), 15, 512) ?>,
        battingStatus: <?php echo json_encode(__('site.live_score.batting_status'), 15, 512) ?>,
    };

    const setText = (id, value) => {
        const element = document.getElementById(id);
        if (element) element.textContent = value == null ? '' : String(value);
    };

    function activeDot(label) {
        const dot = document.createElement('span');
        dot.className = 'lv-active-dot';
        dot.title = label;
        dot.setAttribute('role', 'img');
        dot.setAttribute('aria-label', label);
        return dot;
    }

    function avatar(player, className) {
        if (player && player.photo) {
            const image = document.createElement('img');
            image.className = className;
            image.src = player.photo;
            image.alt = '';
            image.loading = 'lazy';
            return image;
        }

        const fallback = document.createElement('span');
        fallback.className = className + ' lv-avatar--fallback';
        fallback.textContent = (player?.name || '?').trim().split(/\s+/).slice(0, 2).map(part => part.charAt(0)).join('').toUpperCase();
        return fallback;
    }

    function addNumber(row, value, className) {
        const cell = document.createElement('span');
        cell.className = className || 'lv-n';
        cell.textContent = value == null ? '0' : String(value);
        row.appendChild(cell);
    }

    function addEmptyRow(container, message) {
        const row = document.createElement('div');
        row.className = 'lv-tr lv-tr--empty';
        row.textContent = message;
        container.replaceChildren(row);
    }

    function batterRow(batter, player, isStriker) {
        const row = document.createElement('div');
        row.className = 'lv-tr' + (isStriker ? ' is-strike' : '');

        const playerCell = document.createElement('div');
        playerCell.className = 'lv-player';
        playerCell.appendChild(avatar(player, 'lv-avatar'));

        const info = document.createElement('div');
        info.className = 'lv-pinfo';
        const name = document.createElement('span');
        name.className = 'lv-pname';
        const nameText = document.createElement('span');
        nameText.className = 'lv-player-name-text';
        nameText.textContent = player?.name || strings.notSelected;
        name.appendChild(nameText);
        if (isStriker) name.appendChild(activeDot(strings.striker));
        info.appendChild(name);
        playerCell.appendChild(info);
        row.appendChild(playerCell);

        const runs = Number(batter?.runs || 0);
        const balls = Number(batter?.balls || 0);
        addNumber(row, runs, 'lv-n lv-n--main');
        addNumber(row, balls);
        addNumber(row, batter?.fours || 0);
        addNumber(row, batter?.sixes || 0);
        addNumber(row, balls ? (runs * 100 / balls).toFixed(1) : '0.0', 'lv-n lv-n--sr');

        return row;
    }

    function bowlerRow(bowler, player, running) {
        const row = document.createElement('div');
        row.className = 'lv-tr' + (running ? ' is-running' : ' is-prev');

        const playerCell = document.createElement('div');
        playerCell.className = 'lv-player';
        playerCell.appendChild(avatar(player, 'lv-avatar lv-avatar--bowler'));
        const info = document.createElement('div');
        info.className = 'lv-pinfo';
        const name = document.createElement('span');
        name.className = 'lv-pname';
        const nameText = document.createElement('span');
        nameText.className = 'lv-player-name-text';
        nameText.textContent = player?.name || strings.notSelected;
        name.appendChild(nameText);
        if (running) name.appendChild(activeDot(strings.bowler));
        info.appendChild(name);
        if (!running) {
            const tag = document.createElement('span');
            tag.className = 'lv-ptag';
            tag.textContent = strings.previousBowler;
            info.appendChild(tag);
        }
        playerCell.appendChild(info);
        row.appendChild(playerCell);

        const balls = Number(bowler?.legal_balls || 0);
        addNumber(row, `${Math.floor(balls / 6)}.${balls % 6}`);
        addNumber(row, bowler?.maidens || 0);
        addNumber(row, bowler?.runs || 0);
        addNumber(row, bowler?.wickets || 0);
        addNumber(row, bowler?.wides || 0, 'lv-n lv-n--ex');
        addNumber(row, bowler?.no_balls || 0, 'lv-n lv-n--ex');
        addNumber(row, Number(bowler?.economy || 0).toFixed(2));
        return row;
    }

    function deliveryClass(delivery) {
        const label = String(delivery?.label || '').toLowerCase();
        if (delivery?.wicket || label.includes('wicket')) return 'lv-chip lv-chip--w';
        if (label.includes('wd') || label.includes('wide')) return 'lv-chip lv-chip--wd';
        if (label.includes('nb') || label.includes('no ball')) return 'lv-chip lv-chip--nb';
        if (label.includes('lb')) return 'lv-chip lv-chip--lb';
        if (label.includes('b')) return 'lv-chip lv-chip--b';
        const score = parseInt(label, 10);
        if (score === 4) return 'lv-chip lv-chip--r4';
        if (score === 6) return 'lv-chip lv-chip--r6';
        if ([0, 1, 2, 3, 5].includes(score)) return `lv-chip lv-chip--r${score}`;
        return 'lv-chip';
    }

    function renderDeliveries(container, deliveries) {
        container.replaceChildren();
        (deliveries || []).forEach((delivery) => {
            const chip = document.createElement('span');
            chip.className = deliveryClass(delivery);
            chip.textContent = delivery.label || '0';
            if (delivery.commentary) chip.title = delivery.commentary;
            container.appendChild(chip);
        });
    }

    function render(snapshot) {
        if (!snapshot?.available) return;
        root.dataset.status = snapshot.status || '';
        const innings = snapshot.current_innings || {};
        const battingSide = snapshot.batting_side;
        const battingName = battingSide === 'opponent' ? root.dataset.opponentName : root.dataset.rcbName;

        setText('scoreboardLiveStatus', snapshot.status === 'innings_break'
            ? strings.inningsBreak
            : (snapshot.status === 'completed' ? strings.completed : strings.live));
        setText('scoreboardBattingTeam', battingName);

        ['rcb', 'opponent'].forEach((side) => {
            const isRcb = side === 'rcb';
            const sideName = isRcb ? root.dataset.rcbName : root.dataset.opponentName;
            const sideInningsNo = Object.keys(snapshot.innings_sides || {}).find(number => snapshot.innings_sides[number] === side);
            const sideInnings = sideInningsNo ? snapshot.innings?.[sideInningsNo] : null;
            const hasScore = Boolean(sideInnings && (
                Number(sideInningsNo) < Number(snapshot.innings_number)
                || side === battingSide
                || sideInnings.legal_balls
                || sideInnings.runs
                || sideInnings.wickets
            ));
            const score = hasScore ? `${sideInnings.runs || 0}-${sideInnings.wickets || 0}` : '-';
            const overs = hasScore ? `(${sideInnings.overs || '0.0'} ov)` : '';
            const status = side === battingSide && snapshot.status === 'live'
                ? strings.batting
                : (hasScore ? (Number(sideInningsNo) === 1 ? strings.firstInnings : strings.secondInnings) : strings.yetToBat);

            setText(isRcb ? 'scoreboardRcbScore' : 'scoreboardOpponentScore', score);
            setText(isRcb ? 'scoreboardRcbOvers' : 'scoreboardOpponentOvers', overs);
            setText(isRcb ? 'scoreboardRcbState' : 'scoreboardOpponentState', status);
            const team = document.getElementById(isRcb ? 'scoreboardTeamRcb' : 'scoreboardTeamOpponent');
            if (team) {
                team.classList.toggle('is-batting', side === battingSide);
                const teamState = team.querySelector('.lvs-tag');
                if (teamState) teamState.classList.toggle('is-batting', side === battingSide && snapshot.status === 'live');
            }
        });

        const currentBatters = [
            { id: snapshot.current?.striker_id, striker: true },
            { id: snapshot.current?.non_striker_id, striker: false },
        ].filter(item => item.id);
        const batterStats = innings.batters || [];
        const statsByBatter = Object.fromEntries(batterStats.map(batter => [batter.id, batter]));
        const batters = currentBatters.length
            ? currentBatters.map(item => ({
                stats: statsByBatter[item.id] || { id: item.id },
                striker: item.striker,
            }))
            : batterStats.slice(-2).map(batter => ({ stats: batter, striker: false }));
        const battingTable = document.getElementById('scoreboardBattingTable');
        battingTable.replaceChildren();
        if (batters.length) {
            batters.forEach((item) => {
                battingTable.appendChild(batterRow(
                    item.stats,
                    snapshot.players?.[item.stats.id],
                    item.striker
                ));
            });
        } else {
            addEmptyRow(battingTable, strings.notSelected);
        }

        const bowlers = innings.bowlers || [];
        const currentBowlerId = snapshot.current?.bowler_id;
        const currentBowler = bowlers.find(bowler => Number(bowler.id) === Number(currentBowlerId));
        const previousBowlerId = innings.previous_over_bowler_id
            || bowlers.filter(bowler => Number(bowler.id) !== Number(currentBowlerId)).slice(-1)[0]?.id;
        const rows = [];
        if (currentBowlerId) {
            rows.push({
                stats: currentBowler || { id: currentBowlerId, legal_balls: 0 },
                id: currentBowlerId,
                running: true,
            });
        }
        if (previousBowlerId && Number(previousBowlerId) !== Number(currentBowlerId)) {
            rows.push({
                stats: bowlers.find(bowler => Number(bowler.id) === Number(previousBowlerId)) || { id: previousBowlerId },
                id: previousBowlerId,
                running: false,
            });
        }
        if (!rows.length) {
            bowlers.slice(-2).forEach(bowler => rows.push({ stats: bowler, id: bowler.id, running: false }));
        }
        const bowlingTable = document.getElementById('scoreboardBowlingTable');
        bowlingTable.replaceChildren();
        if (rows.length) {
            rows.forEach(row => bowlingTable.appendChild(bowlerRow(row.stats, snapshot.players?.[row.id], row.running)));
        } else {
            addEmptyRow(bowlingTable, strings.notSelected);
        }

        const currentOver = innings.current_over || [];
        setText('scoreboardCurrentOverNumber', innings.current_over_number || 1);
        setText('scoreboardCurrentOverTotal', currentOver.reduce((total, delivery) => total + Number(delivery.runs || 0), 0));
        renderDeliveries(document.getElementById('scoreboardCurrentOver'), currentOver);
        renderDeliveries(document.getElementById('scoreboardRecentBalls'), innings.recent || []);

        const legalBalls = Number(innings.legal_balls || 0);
        setText('scoreboardRunRate', legalBalls ? ((Number(innings.runs || 0) * 6) / legalBalls).toFixed(2) : '0.00');
        const partnership = innings.partnership || {};
        setText('scoreboardPartnership', `${partnership.runs || 0} (${partnership.balls || 0})`);

        const situation = document.getElementById('scoreboardMatchSituation');
        situation.className = 'lv-status lv-status--batting';
        if (snapshot.target && Number(innings.runs || 0) < Number(snapshot.target)) {
            const runsRequired = Math.max(0, Number(snapshot.target) - Number(innings.runs || 0));
            const ballsRemaining = Math.max(0, Number(snapshot.max_overs || 0) * 6 - legalBalls);
            setText('scoreboardMatchSituation', strings.needStatus
                .replace(':team', battingName)
                .replace(':runs', runsRequired)
                .replace(':balls', ballsRemaining));
            situation.classList.add('lv-status--need');
        } else if (snapshot.status === 'innings_break') {
            setText('scoreboardMatchSituation', strings.inningsBreak);
            situation.classList.add('lv-status--break');
        } else {
            setText('scoreboardMatchSituation', strings.battingStatus.replace(':team', battingName));
        }

        root.dispatchEvent(new CustomEvent('scoreboard:status', { detail: { status: snapshot.status } }));
    }

    render(initial);
    window.setInterval(async () => {
        try {
            const response = await fetch(root.dataset.stateUrl, { headers: { 'Accept': 'application/json' } });
            if (!response.ok) throw new Error(`Live score refresh failed (${response.status}).`);
            render(await response.json());
        } catch (error) {
            console.error('Unable to refresh live score.', error);
        }
    }, 6000);
})();
</script>
<?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\scoreboard\live-tab.blade.php ENDPATH**/ ?>