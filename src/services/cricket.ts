import { formatDate, t, type Locale } from '../i18n.js';
import { normalizeAssetPath, normalizeBool, store } from '../store.js';
import type {
  GalleryPhotoRow,
  LiveScoreDeliveryRow,
  LiveScoreSessionRow,
  MatchExtraRow,
  MatchFallOfWicketRow,
  MatchPlayerStatRow,
  MatchRow,
  NewsPostRow,
  PlayerRow,
  SponsorRow,
  TeamRow,
} from '../types.js';
import {
  ballsToOversText,
  formatTeamDisplayName,
  oversToBalls,
  parseOversFloat,
  slugify,
} from '../utils.js';

export interface Paginator<T> {
  items: T[];
  currentPage: number;
  lastPage: number;
  perPage: number;
  total: number;
  firstItem: number;
  lastItem: number;
  hasPages: boolean;
  hasMorePages: boolean;
  pageName: string;
  basePath: string;
  query: Record<string, string>;
  url: (page: number) => string;
  previousPageUrl: () => string;
  nextPageUrl: () => string;
}

export function paginate<T>(
  allItems: T[],
  rawPage: unknown,
  perPage: number,
  basePath: string,
  rawQuery: Record<string, unknown> = {},
  pageName = 'page',
): Paginator<T> {
  const total = allItems.length;
  const lastPage = Math.max(1, Math.ceil(total / perPage));
  const parsed = parseInt(String(rawPage ?? '1'), 10);
  const currentPage = Math.min(lastPage, Math.max(1, Number.isFinite(parsed) ? parsed : 1));
  const offset = (currentPage - 1) * perPage;
  const items = allItems.slice(offset, offset + perPage);
  const firstItem = total === 0 ? 0 : offset + 1;
  const lastItem = offset + items.length;

  const query: Record<string, string> = {};
  for (const [k, v] of Object.entries(rawQuery)) {
    if (k === pageName || v == null || typeof v === 'object') continue;
    const s = String(v);
    if (s !== '') query[k] = s;
  }

  const buildUrl = (p: number): string => {
    const params = new URLSearchParams(query);
    params.set(pageName, String(p));
    const qs = params.toString();
    return qs ? `${basePath}?${qs}` : basePath;
  };

  return {
    items,
    currentPage,
    lastPage,
    perPage,
    total,
    firstItem,
    lastItem,
    hasPages: total > perPage,
    hasMorePages: currentPage < lastPage,
    pageName,
    basePath,
    query,
    url: buildUrl,
    previousPageUrl: () => buildUrl(Math.max(1, currentPage - 1)),
    nextPageUrl: () => buildUrl(Math.min(lastPage, currentPage + 1)),
  };
}

function sortMatchesDesc(a: MatchRow, b: MatchRow): number {
  const numDiff = (b.match_number ?? 0) - (a.match_number ?? 0);
  if (numDiff !== 0) return numDiff;
  return String(b.match_date ?? '').localeCompare(String(a.match_date ?? ''));
}

export function getMatchesByStatus(status: string): MatchRow[] {
  const list =
    status === 'completed' || status === 'upcoming' || status === 'live'
      ? store.matches.filter((m) => m.status === status)
      : [...store.matches];
  return list.sort(sortMatchesDesc);
}

// ===== Live Scoring Service =====

function deliveryLabel(d: LiveScoreDeliveryRow): string {
  if (normalizeBool(d.is_wicket)) return 'W';
  switch (d.extra_type) {
    case 'wide':
      return `${d.extra_runs > 1 ? `${d.extra_runs - 1}+` : ''}wd`;
    case 'no_ball':
      return d.batter_runs + d.extra_runs > 1 ? `${d.batter_runs + d.extra_runs - 1}+nb` : 'nb';
    case 'bye':
      return `${d.extra_runs}B`;
    case 'leg_bye':
      return `${d.extra_runs}Lb`;
    default:
      return String(d.batter_runs ?? 0);
  }
}

export interface LiveInningsSummary {
  runs: number;
  wickets: number;
  legal_balls: number;
  overs: string;
  extras: { wide: number; no_ball: number; bye: number; leg_bye: number; total: number };
  batters: Array<{ id: number; runs: number; balls: number; fours: number; sixes: number; out: boolean; dismissal: string }>;
  bowlers: Array<{
    id: number;
    runs: number;
    wickets: number;
    legal_balls: number;
    wides: number;
    no_balls: number;
    maidens: number;
    economy: number;
  }>;
  fall_of_wickets: Array<{ runs: number; wicket: number; over: string; player_id: number | null }>;
  recent: Array<{
    id: number;
    label: string;
    commentary: string | null;
    wicket: boolean;
    legal_ball: boolean;
    over_number: number;
    runs: number;
  }>;
  partnership: { runs: number; balls: number };
  current_over_number: number;
  current_over: Array<{
    id: number;
    label: string;
    commentary: string | null;
    wicket: boolean;
    legal_ball: boolean;
    over_number: number;
    runs: number;
  }>;
  previous_over_bowler_id: number | null;
}

function summarizeDeliveries(
  deliveries: LiveScoreDeliveryRow[],
  playerNamesMap?: Map<number, { id: number; name: string }>,
): LiveInningsSummary {
  let runs = 0;
  let wickets = 0;
  let legal_balls = 0;
  const extras: Record<string, number> = { wide: 0, no_ball: 0, bye: 0, leg_bye: 0, total: 0 };
  const battersMap = new Map<
    number,
    { id: number; runs: number; balls: number; fours: number; sixes: number; out: boolean; dismissal: string }
  >();
  const bowlersMap = new Map<
    number,
    { id: number; runs: number; wickets: number; legal_balls: number; wides: number; no_balls: number; maidens: number; economy: number }
  >();
  const bowlerOvers = new Map<number, Map<number, { runs: number; legal_balls: number }>>();
  const fall_of_wickets: Array<{ runs: number; wicket: number; over: string; player_id: number | null }> = [];
  const timeline: Array<{
    id: number;
    label: string;
    commentary: string | null;
    wicket: boolean;
    legal_ball: boolean;
    over_number: number;
    runs: number;
  }> = [];

  let partnershipRuns = 0;
  let partnershipBalls = 0;

  const orderedDeliveries = [...deliveries].sort(
    (a, b) => (a.sequence ?? a.id) - (b.sequence ?? b.id) || a.id - b.id,
  );

  for (const d of orderedDeliveries) {
    const isLegal = normalizeBool(d.legal_ball);
    const isWicket = normalizeBool(d.is_wicket);
    const overNumber = Math.floor(legal_balls / 6) + 1;
    const batterRuns = Number(d.batter_runs ?? 0);
    const extraRuns = Number(d.extra_runs ?? 0);
    const deliveryRuns = batterRuns + extraRuns;

    runs += deliveryRuns;
    partnershipRuns += deliveryRuns;
    partnershipBalls += isLegal ? 1 : 0;
    extras.total += extraRuns;
    if (d.extra_type && d.extra_type in extras) {
      extras[d.extra_type] += extraRuns;
    }
    if (isLegal) legal_balls++;

    const strikerId = Number(d.striker_id ?? 0);
    if (strikerId) {
      let b = battersMap.get(strikerId);
      if (!b) {
        b = { id: strikerId, runs: 0, balls: 0, fours: 0, sixes: 0, out: false, dismissal: 'not out' };
        battersMap.set(strikerId, b);
      }
      b.runs += batterRuns;
      if (d.extra_type !== 'wide') b.balls++;
      if (batterRuns === 4) b.fours++;
      else if (batterRuns === 6) b.sixes++;
    }

    const bowlerId = Number(d.bowler_id ?? 0);
    if (bowlerId) {
      let bw = bowlersMap.get(bowlerId);
      if (!bw) {
        bw = { id: bowlerId, runs: 0, wickets: 0, legal_balls: 0, wides: 0, no_balls: 0, maidens: 0, economy: 0 };
        bowlersMap.set(bowlerId, bw);
      }
      const concededExtras = d.extra_type === 'wide' || d.extra_type === 'no_ball' ? extraRuns : 0;
      bw.runs += batterRuns + concededExtras;
      bw.legal_balls += isLegal ? 1 : 0;
      bw.wides += d.extra_type === 'wide' ? extraRuns : 0;
      bw.no_balls += d.extra_type === 'no_ball' ? extraRuns : 0;

      let overMap = bowlerOvers.get(bowlerId);
      if (!overMap) {
        overMap = new Map();
        bowlerOvers.set(bowlerId, overMap);
      }
      const ov = overMap.get(overNumber) ?? { runs: 0, legal_balls: 0 };
      ov.runs += batterRuns + concededExtras;
      ov.legal_balls += isLegal ? 1 : 0;
      overMap.set(overNumber, ov);

      if (isWicket && d.dismissal_type !== 'run_out') {
        bw.wickets++;
      }
    }

    timeline.push({
      id: d.id,
      label: deliveryLabel(d),
      commentary: d.commentary ?? null,
      wicket: isWicket,
      legal_ball: isLegal,
      over_number: overNumber,
      runs: deliveryRuns,
    });

    if (isWicket) {
      wickets++;
      partnershipRuns = 0;
      partnershipBalls = 0;
      const dismissalText = formatLiveDismissal(d, playerNamesMap ?? store.playersById);
      if (d.dismissed_player_id) {
        if (battersMap.has(d.dismissed_player_id)) {
          const dismissedBatter = battersMap.get(d.dismissed_player_id)!;
          dismissedBatter.out = true;
          dismissedBatter.dismissal = dismissalText;
        } else {
          battersMap.set(d.dismissed_player_id, {
            id: d.dismissed_player_id,
            runs: 0,
            balls: 0,
            fours: 0,
            sixes: 0,
            out: true,
            dismissal: dismissalText,
          });
        }
      }
      fall_of_wickets.push({
        runs,
        wicket: wickets,
        over: ballsToOversText(legal_balls),
        player_id: d.dismissed_player_id ?? null,
      });
    }
  }

  const current_over_number = Math.floor(legal_balls / 6) + 1;
  const current_over = timeline.filter((item) => item.over_number === current_over_number);
  let previous_over_bowler_id: number | null = null;
  if (current_over_number > 1 && current_over.length === 0) {
    const lastLegal = [...orderedDeliveries].reverse().find((d) => normalizeBool(d.legal_ball));
    previous_over_bowler_id = lastLegal?.bowler_id ?? null;
  }

  for (const [bowlerId, bw] of bowlersMap.entries()) {
    const oversMap = bowlerOvers.get(bowlerId);
    let maidens = 0;
    if (oversMap) {
      for (const ov of oversMap.values()) {
        if (ov.legal_balls === 6 && ov.runs === 0) maidens++;
      }
    }
    bw.maidens = maidens;
    bw.economy = bw.legal_balls > 0 ? Math.round(((bw.runs * 6) / bw.legal_balls) * 100) / 100 : 0;
  }

  return {
    runs,
    wickets,
    legal_balls,
    overs: ballsToOversText(legal_balls),
    extras: {
      wide: extras.wide,
      no_ball: extras.no_ball,
      bye: extras.bye,
      leg_bye: extras.leg_bye,
      total: extras.total,
    },
    batters: [...battersMap.values()],
    bowlers: [...bowlersMap.values()],
    fall_of_wickets,
    recent: timeline.slice(-16),
    partnership: { runs: partnershipRuns, balls: partnershipBalls },
    current_over_number,
    current_over,
    previous_over_bowler_id,
  };
}

function overSummaries(
  deliveries: LiveScoreDeliveryRow[],
  session: LiveScoreSessionRow,
  playerNames: Map<number, string>,
) {
  const overs = new Map<
    string,
    {
      innings_number: number;
      over_number: number;
      legal_balls: number;
      runs: number;
      score: string;
      tokens: string[];
      commentary: string[];
      bowler_id: number | null;
      striker_id: number | null;
    }
  >();
  const inningsTotals = new Map<number, { runs: number; wickets: number }>();
  const legalBalls = new Map<number, number>();

  const orderedDeliveries = [...deliveries].sort(
    (a, b) => a.innings_number - b.innings_number || (a.sequence ?? a.id) - (b.sequence ?? b.id) || a.id - b.id,
  );

  for (const d of orderedDeliveries) {
    const inningsNumber = Number(d.innings_number);
    const prevLegal = legalBalls.get(inningsNumber) ?? 0;
    const overNumber = Math.floor(prevLegal / 6) + 1;
    const key = `${inningsNumber}:${overNumber}`;
    const runs = Number(d.batter_runs ?? 0) + Number(d.extra_runs ?? 0);

    const tot = inningsTotals.get(inningsNumber) ?? { runs: 0, wickets: 0 };
    tot.runs += runs;
    tot.wickets += normalizeBool(d.is_wicket) ? 1 : 0;
    inningsTotals.set(inningsNumber, tot);

    let ov = overs.get(key);
    if (!ov) {
      ov = {
        innings_number: inningsNumber,
        over_number: overNumber,
        legal_balls: 0,
        runs: 0,
        score: '',
        tokens: [],
        commentary: [],
        bowler_id: d.bowler_id,
        striker_id: d.striker_id,
      };
      overs.set(key, ov);
    }

    if (normalizeBool(d.legal_ball)) ov.legal_balls++;
    ov.runs += runs;
    ov.score = `${tot.runs}-${tot.wickets}`;
    ov.tokens.push(deliveryLabel(d));
    if (d.commentary && d.commentary.trim() !== '') {
      ov.commentary.push(d.commentary.trim());
    }
    if (normalizeBool(d.legal_ball)) {
      legalBalls.set(inningsNumber, prevLegal + 1);
    }
  }

  const oppSide = session.first_innings_side === 'rcb' ? 'opponent' : 'rcb';
  return [...overs.values()].map((ov) => {
    const side = ov.innings_number === 1 ? session.first_innings_side : oppSide;
    const bowler = ov.bowler_id ? playerNames.get(ov.bowler_id) ?? '' : '';
    const batter = ov.striker_id ? playerNames.get(ov.striker_id) ?? '' : '';
    const uniqueComm = [...new Set(ov.commentary)];
    return {
      side: side === 'opponent' ? 'opponent' : 'rcb',
      innings_number: ov.innings_number,
      over: ov.legal_balls === 6 ? `${ov.over_number}.0` : `${ov.over_number - 1}.${ov.legal_balls}`,
      score: ov.score,
      runs: ov.tokens.join(' '),
      description:
        uniqueComm.length > 0
          ? uniqueComm.join(' · ')
          : `${bowler}${bowler && batter ? ' to ' : ''}${batter}`.trim(),
    };
  });
}

export interface LiveSnapshot {
  available: boolean;
  status?: string;
  completion_reason?: string | null;
  result_text?: string | null;
  winner_side?: string | null;
  player_of_match_id?: number | null;
  innings_number?: number;
  max_overs?: number;
  batting_side?: string | null;
  first_innings_side?: string | null;
  target?: number | null;
  note?: string | null;
  version?: number;
  toss?: { winner_id: number | null; decision: string | null };
  innings_sides?: Record<number, string | null>;
  current?: { striker_id: number | null; non_striker_id: number | null; bowler_id: number | null };
  innings?: Record<number, LiveInningsSummary>;
  current_innings?: LiveInningsSummary;
  overs?: ReturnType<typeof overSummaries>;
  players?: Record<number, { id: number; name: string; photo: string }>;
}

export function buildLiveSnapshot(match: MatchRow, locale: Locale): LiveSnapshot {
  const session = store.liveSessionByMatch.get(match.id);
  if (!session) return { available: false };

  const deliveries = store.liveDeliveriesByMatch.get(match.id) ?? [];
  const idSet = new Set<number>();
  for (const id of [session.striker_id, session.non_striker_id, session.bowler_id, session.toss_winner_id]) {
    if (id) idSet.add(id);
  }
  for (const d of deliveries) {
    for (const id of [d.striker_id, d.non_striker_id, d.bowler_id, d.dismissed_player_id, d.fielder_id]) {
      if (id) idSet.add(id);
    }
  }

  const playerNames = new Map<number, string>();
  const playerObjectsMap = new Map<number, { id: number; name: string }>();
  const playersObj: Record<number, { id: number; name: string; photo: string }> = {};
  for (const id of idSet) {
    const p = store.playersById.get(id);
    if (p) {
      const displayName = store.getPlayerDisplayName(p, locale);
      playerNames.set(id, displayName);
      playerObjectsMap.set(id, { id, name: displayName });
      playersObj[id] = { id, name: displayName, photo: store.getPlayerPhotoUrl(p) };
    }
  }

  const innings: Record<number, LiveInningsSummary> = {
    1: summarizeDeliveries(deliveries.filter((d) => d.innings_number === 1), playerObjectsMap),
    2: summarizeDeliveries(deliveries.filter((d) => d.innings_number === 2), playerObjectsMap),
  };

  const oppFirst = session.first_innings_side === 'rcb' ? 'opponent' : 'rcb';
  const winner_side =
    match.status === 'completed'
      ? match.won == null
        ? 'tie'
        : normalizeBool(match.won)
          ? 'rcb'
          : 'opponent'
      : null;

  return {
    available: true,
    status: session.status,
    completion_reason: session.completion_reason,
    result_text: match.result_text,
    winner_side,
    player_of_match_id: match.player_of_match_id,
    innings_number: session.innings_number,
    max_overs: session.max_overs,
    batting_side: session.batting_side,
    first_innings_side: session.first_innings_side,
    target: session.target,
    note: session.note,
    version: session.version,
    toss: { winner_id: session.toss_winner_id, decision: session.toss_decision },
    innings_sides: {
      1: session.first_innings_side,
      2: session.innings_number >= 2 && session.first_innings_side ? oppFirst : null,
    },
    current: {
      striker_id: session.striker_id,
      non_striker_id: session.non_striker_id,
      bowler_id: session.bowler_id,
    },
    innings,
    current_innings: innings[session.innings_number] ?? innings[1],
    overs: overSummaries(deliveries, session, playerNames),
    players: playersObj,
  };
}

// ===== Scorecard Builder =====

function parseScorePair(score: string | null | undefined): [number, number] {
  if (!score || score === '-') return [0, 0];
  const [r, w = '0'] = score.split('-', 2);
  return [parseInt(r, 10) || 0, parseInt(w, 10) || 0];
}

function formatDismissal(dismissal: string, row: MatchPlayerStatRow): string {
  const type = dismissal.trim().toLowerCase();
  const bowler = row.bowler_id ? store.playersById.get(row.bowler_id)?.name ?? null : null;
  const fielder = row.fielder_id ? store.playersById.get(row.fielder_id)?.name ?? null : null;

  switch (type) {
    case 'caught':
      if (fielder && bowler && row.fielder_id === row.bowler_id) return `c & b ${bowler}`;
      if (fielder && bowler) return `c ${fielder} b ${bowler}`;
      return fielder ? `c ${fielder}` : bowler ? `c b ${bowler}` : 'caught';
    case 'bowled':
      return bowler ? `b ${bowler}` : 'bowled';
    case 'lbw':
      return bowler ? `lbw b ${bowler}` : 'lbw';
    case 'stumped':
      if (fielder && bowler) return `st ${fielder} b ${bowler}`;
      return fielder ? `st ${fielder}` : 'stumped';
    case 'run out':
      return fielder ? `run out (${fielder})` : 'run out';
    case 'not out':
    case '':
      return 'not out';
    default:
      return type.charAt(0).toUpperCase() + type.slice(1);
  }
}

function formatLiveDismissal(d: LiveScoreDeliveryRow, players: Map<number, { id: number; name: string }>): string {
  const bowler = d.bowler_id ? players.get(d.bowler_id)?.name ?? null : null;
  const fielder = d.fielder_id ? players.get(d.fielder_id)?.name ?? null : null;

  switch (d.dismissal_type) {
    case 'bowled':
      return bowler ? `b ${bowler}` : 'bowled';
    case 'lbw':
      return bowler ? `lbw b ${bowler}` : 'lbw';
    case 'caught':
      if (fielder && bowler) {
        return d.fielder_id === d.bowler_id ? `c & b ${bowler}` : `c ${fielder} b ${bowler}`;
      }
      return fielder ? `c ${fielder}` : bowler ? `c b ${bowler}` : 'caught';
    case 'caught_and_bowled':
      return bowler ? `c & b ${bowler}` : 'caught and bowled';
    case 'stumped':
      return fielder && bowler ? `st ${fielder} b ${bowler}` : fielder ? `st ${fielder}` : 'stumped';
    case 'run_out':
      return fielder ? `run out (${fielder})` : 'run out';
    case 'hit_wicket':
      return bowler ? `hit wicket b ${bowler}` : 'hit wicket';
    default:
      return 'out';
  }
}

export interface ScorecardInnings {
  batting: Array<{
    id: number | null;
    name: string;
    photo: string | null;
    runs: number;
    balls: number;
    fours: number;
    sixes: number;
    sr: string;
    dismissal: string;
  }>;
  did_not_bat: Array<{ id: number | null; name: string }>;
  bowling: Array<{
    id: number | null;
    name: string;
    overs: string | null;
    maidens: number;
    runs: number;
    wickets: number;
    wides: number;
    noballs: number;
    econ: string;
  }>;
  fow: Array<{ id: number | null; name: string; score: string; over: string }>;
  extras: number;
  extras_breakdown: { byes: number; leg_byes: number; wides: number; no_balls: number; total: number };
  total: number;
  wickets: number;
  overs: string | null;
}

function buildInningsFromStats(
  batRows: MatchPlayerStatRow[],
  bowlRows: MatchPlayerStatRow[],
  score: string | null,
  overs: string | null,
  extrasCol: number | null,
  extrasRow: MatchExtraRow | undefined,
  fowRows: MatchFallOfWicketRow[],
  squadPlayers: PlayerRow[],
  currentBattersSet: Set<number> = new Set(),
): ScorecardInnings {
  const [teamRuns, teamWickets] = parseScorePair(score);
  const batting: ScorecardInnings['batting'] = [];
  const didNotBatMap = new Map<string, { id: number | null; name: string }>();

  for (const row of batRows) {
    const p = row.player_id ? store.playersById.get(row.player_id) : undefined;
    const name = p?.name || row.name || '';
    const runs = Number(row.runs ?? 0);
    const balls = Number(row.balls ?? 0);
    const dismissal = String(row.dismissal ?? '').trim() || 'not out';

    if (dismissal.toLowerCase() === 'did not bat') {
      const k = row.player_id ? `p:${row.player_id}` : `n:${name}`;
      didNotBatMap.set(k, { id: row.player_id, name });
      continue;
    }

    const formattedDismissal = formatDismissal(dismissal, row);
    batting.push({
      id: row.player_id,
      name,
      photo: p ? store.getPlayerPhotoUrl(p) : null,
      runs,
      balls,
      fours: Number(row.fours ?? 0),
      sixes: Number(row.sixes ?? 0),
      sr: balls > 0 ? ((runs * 100) / balls).toFixed(2) : '0.00',
      dismissal:
        row.player_id && currentBattersSet.has(row.player_id) && formattedDismissal.toLowerCase() === 'not out'
          ? 'batting'
          : formattedDismissal,
    });
  }

  const battedIds = new Set(batting.map((b) => b.id).filter((id): id is number => id != null));
  for (const sp of squadPlayers) {
    if (battedIds.has(sp.id) || didNotBatMap.has(`p:${sp.id}`)) continue;
    didNotBatMap.set(`p:${sp.id}`, { id: sp.id, name: sp.name });
  }

  const bowling = bowlRows.map((row) => {
    const p = row.player_id ? store.playersById.get(row.player_id) : undefined;
    const oversFloat = parseOversFloat(row.overs);
    const r = Number(row.runs ?? 0);
    return {
      id: row.player_id,
      name: p?.name || row.name || '',
      overs: row.overs,
      maidens: Number(row.maidens ?? 0),
      runs: r,
      wickets: Number(row.wickets ?? 0),
      wides: Number(row.wides ?? 0),
      noballs: Number(row.noballs ?? 0),
      econ: oversFloat > 0 ? (r / oversFloat).toFixed(2) : '0.00',
    };
  });

  const ex = {
    byes: Number(extrasRow?.byes ?? 0),
    leg_byes: Number(extrasRow?.leg_byes ?? 0),
    wides: Number(extrasRow?.wides ?? 0),
    no_balls: Number(extrasRow?.no_balls ?? 0),
    total: 0,
  };
  ex.total =
    Number(extrasRow?.total ?? 0) > 0
      ? Number(extrasRow!.total)
      : ex.byes + ex.leg_byes + ex.wides + ex.no_balls;
  if (ex.total <= 0) ex.total = Number(extrasCol ?? 0);

  const fow = fowRows.map((f) => {
    const p = f.player_id ? store.playersById.get(f.player_id) : undefined;
    const name = p?.name || String(f.name ?? '');
    const scoreTxt = `${String(f.score ?? '').trim()}-${String(f.wicket_no ?? '').trim()}`.replace(/^-+|-+$/g, '');
    return {
      id: f.player_id,
      name,
      score: scoreTxt !== '' ? scoreTxt : '-',
      over: String(f.over ?? ''),
    };
  });

  return {
    batting,
    did_not_bat: [...didNotBatMap.values()],
    bowling,
    fow,
    extras: ex.total,
    extras_breakdown: ex,
    total: teamRuns,
    wickets: teamWickets,
    overs,
  };
}

function buildSquadList(
  entries: Array<{ player: PlayerRow; squad_type: string; position: number }>,
  locale: Locale,
) {
  const ids = new Set(entries.map((e) => e.player.id));
  const batAgg = new Map<
    number,
    { innings: number; runs: number; balls: number; highest: number; hundreds: number; fifties: number }
  >();
  const bowlAgg = new Map<number, { runsConceded: number; ballsBowled: number }>();

  if (ids.size > 0) {
    for (const row of store.matchStats) {
      if (!row.player_id || !ids.has(row.player_id)) continue;
      if (row.stat_type === 'batting') {
        const dismissal = String(row.dismissal ?? '').trim().toLowerCase();
        if (dismissal === 'did not bat') continue;
        const agg = batAgg.get(row.player_id) ?? {
          innings: 0,
          runs: 0,
          balls: 0,
          highest: 0,
          hundreds: 0,
          fifties: 0,
        };
        const r = Number(row.runs ?? 0);
        const b = Number(row.balls ?? 0);
        agg.innings++;
        agg.runs += r;
        agg.balls += b;
        if (r > agg.highest) agg.highest = r;
        if (r >= 100) agg.hundreds++;
        else if (r >= 50) agg.fifties++;
        batAgg.set(row.player_id, agg);
      } else if (row.stat_type === 'bowling') {
        const agg = bowlAgg.get(row.player_id) ?? { runsConceded: 0, ballsBowled: 0 };
        agg.runsConceded += Number(row.runs ?? 0);
        agg.ballsBowled += oversToBalls(row.overs);
        bowlAgg.set(row.player_id, agg);
      }
    }
  }

  return entries.map(({ player: p, squad_type, position }) => {
    const bat = batAgg.get(p.id);
    const bowl = bowlAgg.get(p.id);
    const balls = bat?.balls ?? 0;
    const batRuns = bat?.runs ?? 0;
    const ballsBowled = bowl?.ballsBowled ?? 0;
    const runsConceded = bowl?.runsConceded ?? 0;

    return {
      id: p.id,
      name: store.getPlayerDisplayName(p, locale),
      photo: store.getPlayerPhotoUrl(p),
      squad_type: squad_type || 'playing',
      position,
      matches: p.matches_played,
      innings: bat?.innings ?? 0,
      runs: p.runs,
      avg: p.matches_played > 0 ? Math.round((p.runs / p.matches_played) * 100) / 100 : '-',
      hs: bat ? bat.highest : '-',
      bat_sr: balls > 0 ? ((batRuns * 100) / balls).toFixed(2) : '-',
      fifties: bat ? bat.fifties : '-',
      hundreds: bat ? bat.hundreds : '-',
      wickets: p.wickets,
      economy: ballsBowled > 0 ? (runsConceded / (ballsBowled / 6)).toFixed(2) : '-',
    };
  });
}

export function buildScorecard(match: MatchRow, locale: Locale, liveState: LiveSnapshot) {
  const rcbId = store.rcbTeam?.id;
  const squadRows = store.squadByMatch.get(match.id) ?? [];
  const squadEntries = squadRows
    .map((sr) => {
      const p = store.playersById.get(sr.player_id);
      return p ? { player: p, squad_type: sr.squad_type || 'playing', position: Number(sr.position ?? 0) } : null;
    })
    .filter((x): x is { player: PlayerRow; squad_type: string; position: number } => x !== null);

  const rcbEntries = squadEntries.filter((e) => rcbId && e.player.team_id === rcbId);
  const oppEntries = squadEntries.filter((e) => !rcbId || e.player.team_id !== rcbId);

  const storedStats = store.statsByMatch.get(match.id) ?? [];
  const extrasRows = store.extrasByMatch.get(match.id) ?? [];
  const fowRows = store.fowByMatch.get(match.id) ?? [];

  const isMatchActuallyLive =
    (match.status === 'live' || liveState.status === 'live') && liveState.status !== 'innings_break';
  const currentBattersSet = new Set<number>();
  if (isMatchActuallyLive && liveState.current) {
    if (liveState.current.striker_id) currentBattersSet.add(Number(liveState.current.striker_id));
    if (liveState.current.non_striker_id) currentBattersSet.add(Number(liveState.current.non_striker_id));
  }

  const innings: Record<'rcb' | 'opponent', ScorecardInnings | null> = { rcb: null, opponent: null };
  for (const side of ['rcb', 'opponent'] as const) {
    const sideBat = storedStats.filter((s) => s.side === side && s.stat_type === 'batting');
    const sideBowl = storedStats.filter((s) => s.side === side && s.stat_type === 'bowling');
    if (sideBat.length === 0 && sideBowl.length === 0) {
      innings[side] = null;
      continue;
    }
    innings[side] = buildInningsFromStats(
      sideBat,
      sideBowl,
      side === 'rcb' ? match.rcb_score : match.opponent_score,
      side === 'rcb' ? match.rcb_overs : match.opponent_overs,
      side === 'rcb' ? match.rcb_extras : match.opponent_extras,
      extrasRows.find((e) => e.side === side),
      fowRows.filter((f) => f.side === side),
      (side === 'rcb' ? rcbEntries : oppEntries).map((e) => e.player),
      side === (liveState.batting_side as 'rcb' | 'opponent' | null) ? currentBattersSet : new Set(),
    );
  }

  const squads = {
    rcb: buildSquadList(rcbEntries, locale),
    opponent: buildSquadList(oppEntries, locale),
  };

  const info_squads: Record<'rcb' | 'opponent', { playing: any[]; extra: any[] }> = {
    rcb: { playing: [], extra: [] },
    opponent: { playing: [], extra: [] },
  };
  for (const [side, entries] of [
    ['rcb', rcbEntries],
    ['opponent', oppEntries],
  ] as const) {
    info_squads[side] = {
      playing: entries
        .filter((e) => e.squad_type === 'playing')
        .map((e) => ({
          name: store.getPlayerDisplayName(e.player, locale),
          role: store.getPlayerDisplayRole(e.player, locale),
          photo: store.getPlayerPhotoUrl(e.player),
        })),
      extra: entries
        .filter((e) => e.squad_type === 'extra')
        .map((e) => ({
          name: store.getPlayerDisplayName(e.player, locale),
          role: store.getPlayerDisplayRole(e.player, locale),
          photo: store.getPlayerPhotoUrl(e.player),
          position: e.position || 12,
        })),
    };
  }

  const commentaryRows = store.commentaryByMatch.get(match.id) ?? [];
  const scorecard = {
    rcb: innings.rcb,
    opponent: innings.opponent,
    squads,
    info_squads,
    commentary: commentaryRows.map((c) => ({
      side: c.side === 'opponent' ? 'opponent' : 'rcb',
      over: String(c.over_number ?? ''),
      score: String(c.score_at ?? ''),
      ball: String(c.ball_number ?? ''),
      runs: String(c.ball_per_run ?? ''),
      description: String(c.description ?? ''),
    })),
    flags: {
      info: String(match.match_info ?? '').trim() !== '',
      result:
        match.winner_team_id != null ||
        String(match.result_text ?? '').trim() !== '' ||
        (String(match.rcb_score ?? '').trim() !== '' && String(match.opponent_score ?? '').trim() !== ''),
      scorecard: storedStats.length > 0,
      squad: squadEntries.length > 0,
      commentary: commentaryRows.length > 0,
    },
  };

  if ((match.status === 'live' || match.status === 'completed') && liveState.available) {
    const playersMap = new Map<number, { id: number; name: string; photo?: string | null }>();
    for (const [id, p] of Object.entries(liveState.players ?? {})) {
      playersMap.set(Number(id), p);
    }
    for (const side of ['rcb', 'opponent'] as const) {
      for (const p of scorecard.squads[side]) {
        const cur = playersMap.get(p.id) ?? {};
        playersMap.set(p.id, { ...p, ...cur } as { id: number; name: string; photo?: string | null });
      }
    }
    const deliveries = store.liveDeliveriesByMatch.get(match.id) ?? [];

    for (const num of [1, 2] as const) {
      const side = liveState.innings_sides?.[num] as 'rcb' | 'opponent' | null;
      const summary = liveState.innings?.[num];
      if (!side || (side !== 'rcb' && side !== 'opponent') || scorecard[side] !== null || !summary) continue;
      if (summary.batters.length === 0 && summary.bowlers.length === 0) continue;

      const innDeliv = deliveries.filter((d) => d.innings_number === num);
      const wicketMap = new Map<number, LiveScoreDeliveryRow>();
      for (const d of innDeliv) {
        if (normalizeBool(d.is_wicket) && d.dismissed_player_id) {
          wicketMap.set(d.dismissed_player_id, d);
        }
      }
      const batterById = new Map(summary.batters.map((b) => [b.id, b]));
      const participantIds: number[] = [];
      const seen = new Set<number>();
      for (const d of innDeliv) {
        for (const pid of [d.striker_id, d.non_striker_id]) {
          if (pid && !seen.has(pid)) {
            seen.add(pid);
            participantIds.push(pid);
          }
        }
      }

      // Scorecard tab: only the innings currently in play can have batters shown as
      // "batting". First innings (or innings_break) batters remain "not out".
      const isThisInningsLive =
        isMatchActuallyLive &&
        liveState.innings_number === num &&
        side === (liveState.batting_side as 'rcb' | 'opponent' | null);

      const batting = participantIds.map((pid) => {
        const b = batterById.get(pid);
        const p = playersMap.get(pid);
        const w = wicketMap.get(pid);
        const runs = b?.runs ?? 0;
        const balls = b?.balls ?? 0;
        const isOut = Boolean(b?.out) || w !== undefined;
        let dismissalText: string;
        if (isOut && w) dismissalText = formatLiveDismissal(w, playersMap);
        else if (isOut) dismissalText = 'out';
        else if (isThisInningsLive && currentBattersSet.has(pid)) dismissalText = 'batting';
        else dismissalText = 'not out';
        return {
          id: pid,
          name: p?.name ?? 'Unknown player',
          photo: p?.photo ?? null,
          runs,
          balls,
          fours: b?.fours ?? 0,
          sixes: b?.sixes ?? 0,
          sr: balls > 0 ? ((runs * 100) / balls).toFixed(2) : '0.00',
          dismissal: dismissalText,
        };
      });

      const bowling = summary.bowlers.map((bw) => {
        const p = playersMap.get(bw.id);
        return {
          id: bw.id,
          name: p?.name ?? 'Unknown player',
          overs: ballsToOversText(bw.legal_balls),
          maidens: bw.maidens,
          runs: bw.runs,
          wickets: bw.wickets,
          wides: bw.wides,
          noballs: bw.no_balls,
          econ: bw.legal_balls > 0 ? ((bw.runs * 6) / bw.legal_balls).toFixed(2) : '0.00',
        };
      });

      const didNotBat = scorecard.squads[side]
        .filter((p) => !seen.has(p.id))
        .map((p) => ({ id: p.id, name: p.name }));

      scorecard[side] = {
        batting,
        did_not_bat: didNotBat,
        bowling,
        fow: summary.fall_of_wickets.map((w) => ({
          id: w.player_id,
          name: (w.player_id ? playersMap.get(w.player_id)?.name : undefined) ?? 'Unknown player',
          score: `${w.runs}-${w.wicket}`,
          over: w.over,
        })),
        extras: summary.extras.total,
        extras_breakdown: {
          byes: summary.extras.bye,
          leg_byes: summary.extras.leg_bye,
          wides: summary.extras.wide,
          no_balls: summary.extras.no_ball,
          total: summary.extras.total,
        },
        total: summary.runs,
        wickets: summary.wickets,
        overs: summary.overs,
      };
    }
    // Include live innings in the scorecard flag so the Scorecard tab shows during live matches
    scorecard.flags.scorecard = scorecard.rcb !== null || scorecard.opponent !== null;
  }

  return scorecard;
}

// ===== Player Profile Statistics =====

export function buildPlayerStatistics(player: PlayerRow, locale: Locale) {
  const matchIds = store.matchIdsWithPlayer.get(player.id);
  if (!matchIds || matchIds.size === 0) {
    return { batting: [], bowling: [], fielding: [] };
  }

  const matches = store.matches
    .filter((m) => m.status === 'completed' && matchIds.has(m.id))
    .sort((a, b) => String(a.match_date ?? '').localeCompare(String(b.match_date ?? '')) || a.id - b.id);

  if (matches.length === 0) {
    return { batting: [], bowling: [], fielding: [] };
  }

  const groupByMatch = new Map<number, string>();
  const groups = new Map<
    string,
    {
      label: string;
      matches: number;
      batting: {
        innings: number;
        not_outs: number;
        runs: number;
        balls: number;
        fours: number;
        sixes: number;
        fifties: number;
        hundreds: number;
        ducks: number;
        hs: number;
      };
      bowling: {
        innings: number;
        balls: number;
        maidens: number;
        runs: number;
        wickets: number;
        threes: number;
        fives: number;
        best_wickets: number;
        best_runs: number;
      };
      fielding: { catches: number; stumps: number; run_outs: number };
    }
  >();

  for (const m of matches) {
    const yearStr = m.match_date ? formatDate(m.match_date, 'Y', locale) : 'unknown';
    const key = m.tournament_id ? `t:${m.tournament_id}` : `y:${yearStr}`;
    if (!groups.has(key)) {
      const tourn = m.tournament_id ? store.tournamentsById.get(m.tournament_id) : undefined;
      const tournName = tourn ? (locale === 'bn' && tourn.name_bn ? tourn.name_bn : tourn.name) : null;
      groups.set(key, {
        label: tournName || (m.match_date ? formatDate(m.match_date, 'Y', locale) : '') || m.match_name || 'N/A',
        matches: 0,
        batting: { innings: 0, not_outs: 0, runs: 0, balls: 0, fours: 0, sixes: 0, fifties: 0, hundreds: 0, ducks: 0, hs: 0 },
        bowling: { innings: 0, balls: 0, maidens: 0, runs: 0, wickets: 0, threes: 0, fives: 0, best_wickets: -1, best_runs: 0 },
        fielding: { catches: 0, stumps: 0, run_outs: 0 },
      });
    }
    groups.get(key)!.matches++;
    groupByMatch.set(m.id, key);
  }

  for (const m of matches) {
    const rows = store.statsByMatch.get(m.id) ?? [];
    const key = groupByMatch.get(m.id);
    if (!key) continue;
    const grp = groups.get(key)!;

    for (const row of rows) {
      if (row.player_id !== player.id && row.fielder_id !== player.id && row.bowler_id !== player.id) continue;
      const dismissal = String(row.dismissal ?? '').trim().toLowerCase();

      if (row.stat_type === 'batting' && row.player_id === player.id && dismissal !== 'did not bat') {
        const runs = Number(row.runs ?? 0);
        const balls = Number(row.balls ?? 0);
        if (dismissal !== '' || runs > 0 || balls > 0) {
          const bat = grp.batting;
          bat.innings++;
          if (dismissal === 'not out') bat.not_outs++;
          bat.runs += runs;
          bat.balls += balls;
          bat.fours += Number(row.fours ?? 0);
          bat.sixes += Number(row.sixes ?? 0);
          if (runs >= 50 && runs < 100) bat.fifties++;
          if (runs >= 100) bat.hundreds++;
          const isOut = dismissal !== '' && dismissal !== 'not out' && !dismissal.includes('retired');
          if (runs === 0 && isOut) bat.ducks++;
          if (runs > bat.hs) bat.hs = runs;
        }
      }

      if (row.stat_type === 'bowling' && row.player_id === player.id) {
        const balls = Number(row.balls ?? 0) || oversToBalls(row.overs);
        const wickets = Number(row.wickets ?? 0);
        const runs = Number(row.runs ?? 0);
        const maidens = Number(row.maidens ?? 0);
        if (balls > 0 || runs > 0 || wickets > 0 || maidens > 0) {
          const bowl = grp.bowling;
          bowl.innings++;
          bowl.balls += balls;
          bowl.maidens += maidens;
          bowl.runs += runs;
          bowl.wickets += wickets;
          if (wickets >= 3 && wickets < 5) bowl.threes++;
          if (wickets >= 5) bowl.fives++;
          if (wickets > bowl.best_wickets || (wickets === bowl.best_wickets && runs < bowl.best_runs)) {
            bowl.best_wickets = wickets;
            bowl.best_runs = runs;
          }
        }
      }

      if (row.stat_type === 'batting') {
        const fielderId = Number(row.fielder_id ?? 0);
        const bowlerId = Number(row.bowler_id ?? 0);
        const caughtAndBowled =
          dismissal === 'c&b' ||
          dismissal.startsWith('c & b') ||
          (dismissal === 'caught' && fielderId > 0 && fielderId === bowlerId);

        if (caughtAndBowled && bowlerId === player.id) {
          grp.fielding.catches++;
        } else if (!caughtAndBowled && fielderId > 0 && fielderId === player.id) {
          if (dismissal === 'caught' || dismissal.startsWith('c ')) grp.fielding.catches++;
          else if (dismissal === 'stumped' || dismissal.startsWith('st ')) grp.fielding.stumps++;
          else if (dismissal === 'run out' || dismissal.startsWith('run out')) grp.fielding.run_outs++;
        }
      }
    }
  }

  const batting = [];
  const bowling = [];
  const fielding = [];

  for (const grp of groups.values()) {
    const bat = grp.batting;
    batting.push({
      tournament_name: grp.label,
      matches: grp.matches,
      innings: bat.innings,
      not_outs: bat.not_outs,
      runs: bat.runs,
      balls: bat.balls,
      avg: bat.innings > 0 ? Math.round((bat.runs / bat.innings) * 100) / 100 : 0,
      hs: bat.hs,
      sr: bat.balls > 0 ? Math.round(((bat.runs * 100) / bat.balls) * 100) / 100 : 0,
      fifties: bat.fifties,
      hundreds: bat.hundreds,
      ducks: bat.ducks,
      fours: bat.fours,
      sixes: bat.sixes,
    });

    const bowl = grp.bowling;
    const overs = bowl.balls / 6;
    bowling.push({
      tournament_name: grp.label,
      matches: grp.matches,
      innings: bowl.innings,
      overs: Math.round(overs * 100) / 100,
      balls: bowl.balls,
      maidens: bowl.maidens,
      runs: bowl.runs,
      wickets: bowl.wickets,
      bbi: bowl.best_wickets >= 0 ? `${bowl.best_wickets}-${bowl.best_runs}` : '0',
      average: bowl.wickets > 0 ? Math.round((bowl.runs / bowl.wickets) * 100) / 100 : 0,
      economy: overs > 0 ? Math.round((bowl.runs / overs) * 100) / 100 : 0,
      threes: bowl.threes,
      fives: bowl.fives,
    });

    const field = grp.fielding;
    fielding.push({
      tournament_name: grp.label,
      matches: grp.matches,
      catches: field.catches,
      stumps: field.stumps,
      run_outs: field.run_outs,
    });
  }

  return { batting, bowling, fielding };
}

// ===== Teams, Team Leaders, & Records =====

export interface TeamViewData {
  id?: number;
  slug: string;
  name: string;
  display_name: string;
  short_name: string | null;
  logo: string | null;
  location: string | null;
  is_rcb: boolean;
  played: number;
  won: number;
  lost: number;
}

export function buildTeams(locale: Locale): Record<string, TeamViewData> {
  const teams: Record<string, TeamViewData> = {};
  const activeTeams = store.teams
    .filter((tm) => normalizeBool(tm.status))
    .sort((a, b) => a.sort_order - b.sort_order || a.id - b.id);

  if (activeTeams.length > 0) {
    for (const dbTeam of activeTeams) {
      const isRcb = normalizeBool(dbTeam.is_rcb);
      const matches = isRcb
        ? store.matches
        : store.matches.filter((m) => m.opponent_team_id === dbTeam.id || m.opponent_name === dbTeam.name);
      const done = matches.filter((m) => m.status === 'completed');

      teams[dbTeam.slug] = {
        id: dbTeam.id,
        slug: dbTeam.slug,
        name: store.getTeamDisplayName(dbTeam, locale),
        display_name: store.getTeamDisplayName(dbTeam, locale),
        short_name: dbTeam.short_name,
        logo: dbTeam.logo || (isRcb ? 'images/teams/real-challenger-boys.webp' : null),
        location: dbTeam.location || matches[0]?.venue || null,
        is_rcb: isRcb,
        played: done.length,
        won: isRcb
          ? done.filter((m) => normalizeBool(m.won)).length
          : done.filter((m) => m.won === false || m.won === 0).length,
        lost: isRcb
          ? done.filter((m) => m.won === false || m.won === 0).length
          : done.filter((m) => normalizeBool(m.won)).length,
      };
    }
    return teams;
  }

  return teams;
}

export function buildTeamLeaders(players: PlayerRow[]) {
  const keys = [
    'runs', 'highest', 'batting_average', 'strike_rate', 'hundreds', 'fifties',
    'fours', 'sixes', 'nineties', 'ducks',
    'wickets', 'best_bowling', 'bowling_average', 'economy', 'bowling_strike_rate',
    'five_wickets', 'wides', 'noballs', 'catches', 'run_outs',
  ] as const;

  const empty: Record<string, Array<{ player: PlayerRow; value: string }>> = {};
  for (const k of keys) empty[k] = [];

  if (players.length === 0) return empty;
  const playersById = new Map(players.map((p) => [p.id, p]));

  const completedIds = new Set<number>();
  for (const m of store.matches) {
    if (m.status !== 'completed') continue;
    const squadRows = store.squadByMatch.get(m.id) ?? [];
    const statRows = store.statsByMatch.get(m.id) ?? [];
    if (
      squadRows.some((sr) => playersById.has(sr.player_id)) ||
      statRows.some((st) => st.player_id != null && playersById.has(st.player_id))
    ) {
      completedIds.add(m.id);
    }
  }
  if (completedIds.size === 0) return empty;

  const batting = new Map<
    number,
    {
      runs: number; innings: number; not_outs: number; balls: number;
      fours: number; sixes: number; hundreds: number; fifties: number;
      nineties: number; ducks: number; hs: number; hs_star: boolean;
    }
  >();
  const bowling = new Map<
    number,
    {
      balls: number; runs: number; wickets: number; fives: number;
      best_wickets: number; best_runs: number; wides: number; noballs: number;
    }
  >();
  const catches = new Map<number, number>();
  const runOuts = new Map<number, number>();

  for (const matchId of completedIds) {
    const rows = store.statsByMatch.get(matchId) ?? [];
    for (const row of rows) {
      const pid = Number(row.player_id ?? 0);
      const isTeammate = playersById.has(pid);
      const dismissal = String(row.dismissal ?? '').trim().toLowerCase();

      if (row.stat_type === 'batting' && isTeammate && dismissal !== 'did not bat') {
        const runs = Number(row.runs ?? 0);
        const notOut = dismissal === 'not out' || dismissal === 'retired hurt';
        const bat = batting.get(pid) ?? {
          runs: 0, innings: 0, not_outs: 0, balls: 0,
          fours: 0, sixes: 0, hundreds: 0, fifties: 0,
          nineties: 0, ducks: 0, hs: 0, hs_star: false,
        };
        bat.innings++;
        if (notOut) bat.not_outs++;
        bat.runs += runs;
        bat.balls += Number(row.balls ?? 0);
        bat.fours += Number(row.fours ?? 0);
        bat.sixes += Number(row.sixes ?? 0);
        if (runs >= 100) bat.hundreds++;
        else if (runs >= 50) bat.fifties++;
        if (runs >= 90 && runs < 100) bat.nineties++;
        if (runs === 0 && !notOut) bat.ducks++;
        if (runs > bat.hs || (runs === bat.hs && notOut)) {
          bat.hs = runs;
          bat.hs_star = notOut;
        }
        batting.set(pid, bat);
      }

      if (row.stat_type === 'bowling' && isTeammate) {
        const balls = Number(row.balls ?? 0) || oversToBalls(row.overs);
        const wickets = Number(row.wickets ?? 0);
        const runs = Number(row.runs ?? 0);
        const maidens = Number(row.maidens ?? 0);
        if (balls > 0 || runs > 0 || wickets > 0 || maidens > 0) {
          const bowl = bowling.get(pid) ?? {
            balls: 0, runs: 0, wickets: 0, fives: 0,
            best_wickets: -1, best_runs: 0, wides: 0, noballs: 0,
          };
          bowl.balls += balls;
          bowl.runs += runs;
          bowl.wickets += wickets;
          if (wickets >= 5) bowl.fives++;
          bowl.wides += Number(row.wides ?? 0);
          bowl.noballs += Number(row.noballs ?? 0);
          if (wickets > bowl.best_wickets || (wickets === bowl.best_wickets && runs < bowl.best_runs)) {
            bowl.best_wickets = wickets;
            bowl.best_runs = runs;
          }
          bowling.set(pid, bowl);
        }
      }

      if (row.stat_type === 'batting') {
        const fielderId = Number(row.fielder_id ?? 0);
        const bowlerId = Number(row.bowler_id ?? 0);
        const caughtAndBowled =
          dismissal === 'c&b' ||
          dismissal.startsWith('c & b') ||
          (dismissal === 'caught' && fielderId > 0 && fielderId === bowlerId);

        if (caughtAndBowled) {
          if (playersById.has(bowlerId)) catches.set(bowlerId, (catches.get(bowlerId) ?? 0) + 1);
        } else if (dismissal === 'caught' || dismissal.startsWith('c ')) {
          if (fielderId > 0 && playersById.has(fielderId)) catches.set(fielderId, (catches.get(fielderId) ?? 0) + 1);
        } else if (dismissal === 'run out' || dismissal.startsWith('run out')) {
          if (fielderId > 0 && playersById.has(fielderId)) runOuts.set(fielderId, (runOuts.get(fielderId) ?? 0) + 1);
        }
      }
    }
  }

  const fmt = (num: number) => num.toFixed(2).replace(/\.?0+$/, '');
  const maps: Record<string, Array<{ id: number; sort: number; value: string }>> = {};
  for (const k of keys) maps[k] = [];

  for (const [id, bat] of batting.entries()) {
    const dismissals = bat.innings - bat.not_outs;
    if (bat.runs > 0) maps.runs.push({ id, sort: bat.runs, value: String(bat.runs) });
    if (bat.hs > 0) maps.highest.push({ id, sort: bat.hs, value: `${bat.hs}${bat.hs_star ? '*' : ''}` });
    if (dismissals >= 3) {
      const avg = bat.runs / dismissals;
      maps.batting_average.push({ id, sort: avg, value: fmt(avg) });
    }
    if (bat.balls >= 30) {
      const sr = (bat.runs * 100) / bat.balls;
      maps.strike_rate.push({ id, sort: sr, value: fmt(sr) });
    }
    for (const stat of ['hundreds', 'fifties', 'fours', 'sixes', 'nineties', 'ducks'] as const) {
      if (bat[stat] > 0) maps[stat].push({ id, sort: bat[stat], value: String(bat[stat]) });
    }
  }

  for (const [id, bowl] of bowling.entries()) {
    const overs = bowl.balls / 6;
    if (bowl.wickets > 0) maps.wickets.push({ id, sort: bowl.wickets, value: String(bowl.wickets) });
    if (bowl.best_wickets > 0) {
      maps.best_bowling.push({
        id,
        sort: bowl.best_wickets * 10000 - bowl.best_runs,
        value: `${bowl.best_wickets}-${bowl.best_runs}`,
      });
    }
    if (bowl.wickets >= 3) {
      const avg = bowl.runs / bowl.wickets;
      const sr = bowl.balls / bowl.wickets;
      maps.bowling_average.push({ id, sort: avg, value: fmt(avg) });
      maps.bowling_strike_rate.push({ id, sort: sr, value: fmt(sr) });
    }
    if (overs >= 5) {
      const eco = bowl.runs / overs;
      maps.economy.push({ id, sort: eco, value: fmt(eco) });
    }
    if (bowl.fives > 0) maps.five_wickets.push({ id, sort: bowl.fives, value: String(bowl.fives) });
    if (bowl.wides > 0) maps.wides.push({ id, sort: bowl.wides, value: String(bowl.wides) });
    if (bowl.noballs > 0) maps.noballs.push({ id, sort: bowl.noballs, value: String(bowl.noballs) });
  }

  for (const [id, count] of catches.entries()) {
    if (count > 0) maps.catches.push({ id, sort: count, value: String(count) });
  }
  for (const [id, count] of runOuts.entries()) {
    if (count > 0) maps.run_outs.push({ id, sort: count, value: String(count) });
  }

  const ascending = new Set(['bowling_average', 'economy', 'bowling_strike_rate']);
  const leaders: Record<string, Array<{ player: PlayerRow; value: string }>> = {};

  for (const k of keys) {
    const arr = maps[k].filter((e) => playersById.has(e.id));
    arr.sort((a, b) => (ascending.has(k) ? a.sort - b.sort : b.sort - a.sort));
    leaders[k] = arr.slice(0, 5).map((e) => ({ player: playersById.get(e.id)!, value: e.value }));
  }

  return leaders;
}

function matchTimestamp(m: MatchRow): number {
  const raw = String(m.match_date ?? '').trim();
  if (!raw) return 0;
  const parsed = Date.parse(raw.includes('T') ? raw : raw.replace(' ', 'T'));
  return Number.isFinite(parsed) ? parsed : 0;
}

export function buildRecords(locale: Locale) {
  const completed = [...getMatchesByStatus('completed')].sort((a, b) => {
    const timeDiff = matchTimestamp(b) - matchTimestamp(a);
    if (timeDiff !== 0) return timeDiff;
    const numDiff = (b.match_number ?? 0) - (a.match_number ?? 0);
    if (numDiff !== 0) return numDiff;
    return b.id - a.id;
  });

  const oppIds = [...new Set(completed.map((m) => m.opponent_team_id).filter((id): id is number => id != null))];
  const opponents = oppIds.map((oppId) => {
    const team = store.teamsById.get(oppId);
    const oppMatches = completed.filter((m) => m.opponent_team_id === oppId);
    const played = oppMatches.length;
    const won = oppMatches.filter((m) => normalizeBool(m.won)).length;
    const lost = oppMatches.filter((m) => m.won === false || m.won === 0).length;
    const draw = played - won - lost;

    return {
      id: oppId,
      name: team ? store.getTeamDisplayName(team, locale) : store.getDisplayOpponentName(oppMatches[0], locale),
      logo: team?.logo ?? oppMatches[0]?.opponent_logo ?? null,
      slug: team?.slug ?? null,
      played,
      won,
      lost,
      draw,
      w_l: lost > 0 ? Math.round((won / lost) * 100) / 100 : won > 0 ? won : 0,
      w_percent: played > 0 ? Math.round((won / played) * 1000) / 10 : 0,
      l_percent: played > 0 ? Math.round((lost / played) * 1000) / 10 : 0,
      d_percent: played > 0 ? Math.round((draw / played) * 1000) / 10 : 0,
      matches: oppMatches.slice(0, 5),
    };
  });

  const totalMatches = opponents.reduce((s, o) => s + o.played, 0);
  const totalWins = opponents.reduce((s, o) => s + o.won, 0);
  const totalLosses = opponents.reduce((s, o) => s + o.lost, 0);
  const totalDraws = opponents.reduce((s, o) => s + o.draw, 0);
  const winPercentage = totalMatches > 0 ? Math.round((totalWins / totalMatches) * 1000) / 10 : 0;

  return { opponents, totalMatches, totalWins, totalLosses, totalDraws, winPercentage };
}

// ===== Search =====

export function searchAll(query: string, locale: Locale) {
  const q = query.trim().toLowerCase();
  if (!q) {
    return {
      players: [] as PlayerRow[],
      teams: [] as TeamRow[],
      matches: [] as MatchRow[],
      news: [] as NewsPostRow[],
      gallery: [] as GalleryPhotoRow[],
      sponsors: [] as SponsorRow[],
      pages: [] as Array<{ url: string; title: string }>,
    };
  }

  const contains = (val: string | null | undefined) => String(val ?? '').toLowerCase().includes(q);

  const matchingRoles = new Set(
    ['batsman', 'bowler', 'all_rounder', 'wicketkeeper'].filter(
      (r) => t('en', `site.roles.${r}`).toLowerCase().includes(q) || t('bn', `site.roles.${r}`).toLowerCase().includes(q),
    ),
  );

  const players = store.players
    .filter(
      (p) =>
        normalizeBool(p.frontend_show) &&
        (contains(p.name) ||
          contains(p.name_bn) ||
          contains(p.short_name) ||
          contains(p.role) ||
          (p.role && matchingRoles.has(p.role.toLowerCase().replace(/[-\s]+/g, '_')))),
    )
    .sort(
      (a, b) =>
        Number(normalizeBool(b.is_captain)) - Number(normalizeBool(a.is_captain)) ||
        Number(normalizeBool(b.is_vice_captain)) - Number(normalizeBool(a.is_vice_captain)) ||
        a.name.localeCompare(b.name),
    )
    .slice(0, 24);

  const teams = store.teams
    .filter(
      (tm) =>
        normalizeBool(tm.status) &&
        (contains(tm.name) || contains(tm.name_bn) || contains(tm.short_name) || contains(tm.short_name_bn) || contains(tm.location)),
    )
    .sort((a, b) => a.sort_order - b.sort_order || a.name.localeCompare(b.name))
    .slice(0, 24);

  const matches = store.matches
    .filter((m) => {
      if (
        contains(m.match_name) ||
        contains(m.opponent_name) ||
        contains(m.opponent_name_bn) ||
        contains(m.opponent_short_name) ||
        contains(m.venue) ||
        contains(m.match_info)
      ) {
        return true;
      }
      const tourn = m.tournament_id ? store.tournamentsById.get(m.tournament_id) : undefined;
      if (tourn && (contains(tourn.name) || contains(tourn.name_bn) || contains(tourn.season))) return true;
      if (/^\d+$/.test(query.trim()) && m.match_number === parseInt(query.trim(), 10)) return true;
      return false;
    })
    .sort((a, b) => String(b.match_date ?? '').localeCompare(String(a.match_date ?? '')))
    .slice(0, 24);

  const news = store.newsPosts
    .filter(
      (n) =>
        contains(n.title) ||
        contains(n.title_bn) ||
        contains(n.excerpt) ||
        contains(n.excerpt_bn) ||
        contains(n.content) ||
        contains(n.content_bn),
    )
    .sort((a, b) => String(b.published_at ?? '').localeCompare(String(a.published_at ?? '')))
    .slice(0, 24);

  const gallery = store.galleryPhotos
    .filter((g) => contains(g.title) || contains(g.title_bn))
    .sort((a, b) => String(b.date ?? '').localeCompare(String(a.date ?? '')))
    .slice(0, 24);

  const sponsors = store.sponsors
    .filter((s) => contains(s.name) || contains(s.name_bn))
    .sort((a, b) => a.sort_order - b.sort_order)
    .slice(0, 24);

  const pageDefs = [
    { url: '/', keys: ['site.nav.home'] },
    { url: '/about', keys: ['site.nav.about'] },
    { url: '/gallery', keys: ['site.nav.gallery', 'site.gallery.photo_gallery'] },
    { url: '/gallery/videos', keys: ['site.gallery.video_gallery'] },
    { url: '/news', keys: ['site.nav.news'] },
    { url: '/fixtures', keys: ['site.nav.fixtures'] },
    { url: '/players', keys: ['site.nav.players'] },
    { url: '/teams', keys: ['site.nav.team', 'site.teams_page.title'] },
    { url: '/records', keys: ['site.nav.records'] },
    { url: '/sponsors', keys: ['site.our_sponsors'] },
    { url: '/be-a-player', keys: ['site.be_a_player'] },
    { url: '/contact', keys: ['site.nav.contact'] },
  ];

  const pages: Array<{ url: string; title: string }> = [];
  for (const p of pageDefs) {
    const enLabel = p.keys.map((k) => t('en', k)).find((val, idx) => val !== p.keys[idx]) ?? '';
    const bnLabel = p.keys.map((k) => t('bn', k)).find((val, idx) => val !== p.keys[idx]) ?? '';
    if (enLabel.toLowerCase().includes(q) || bnLabel.toLowerCase().includes(q)) {
      pages.push({ url: p.url, title: locale === 'bn' ? bnLabel || enLabel : enLabel || bnLabel });
    }
    if (pages.length >= 8) break;
  }

  return { players, teams, matches, news, gallery, sponsors, pages };
}
