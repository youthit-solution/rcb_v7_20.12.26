import fs from 'node:fs';
import path from 'node:path';
import { formatDate, t } from './i18n.js';
import { ballsToOversText, formatTeamDisplayName, slugify } from './utils.js';
const seedPath = path.resolve(process.cwd(), 'data', 'seed.json');
const rawSeed = JSON.parse(fs.readFileSync(seedPath, 'utf8'));
function normalizeBool(v) {
    return v === true || v === 1;
}
function normalizeAssetPath(p) {
    if (!p)
        return null;
    if (/^https?:\/\//i.test(p) || p.startsWith('/'))
        return p;
    return `/${p}`;
}
function normalizePlayerRole(role) {
    const normalized = String(role ?? '').trim().toLowerCase().replace(/[\s-]+/g, '');
    if (normalized === 'bowler')
        return 'Bowler';
    if (normalized === 'allrounder')
        return 'All-rounder';
    if (normalized === 'wicketkeeper')
        return 'Wicketkeeper';
    return 'Batsman';
}
export class MemoryStore {
    teams = rawSeed.teams ?? [];
    tournaments = rawSeed.tournaments ?? [];
    tournamentTeams = rawSeed.tournament_teams ?? [];
    roleIcons = rawSeed.role_icons ?? [];
    locations = rawSeed.locations ?? [];
    players = rawSeed.players ?? [];
    matches = rawSeed.matches ?? [];
    matchSquads = rawSeed.match_squad ?? [];
    matchStats = rawSeed.match_player_stats ?? [];
    matchExtras = rawSeed.match_extras ?? [];
    matchFow = rawSeed.match_fall_of_wickets ?? [];
    matchCommentaries = rawSeed.match_commentaries ?? [];
    liveSessions = rawSeed.live_score_sessions ?? [];
    liveDeliveries = rawSeed.live_score_deliveries ?? [];
    newsPosts = rawSeed.news_posts ?? [];
    galleryPhotos = rawSeed.gallery_photos ?? [];
    sliders = rawSeed.sliders ?? [];
    sponsors = rawSeed.sponsors ?? [];
    siteSettings = rawSeed.site_settings ?? [];
    playerApplications = rawSeed.player_applications ?? [];
    faqs = rawSeed.faqs ?? [];
    users = rawSeed.users ?? [];
    roles = rawSeed.roles ?? [];
    permissions = rawSeed.permissions ?? [];
    rolePermissions = rawSeed.role_permission ?? [];
    userPermissions = rawSeed.user_permission ?? [];
    teamsById = new Map();
    teamsBySlug = new Map();
    tournamentsById = new Map();
    teamsByTournament = new Map();
    roleIconsById = new Map();
    locationsById = new Map();
    playersById = new Map();
    matchesById = new Map();
    matchesByNumber = new Map();
    newsBySlug = new Map();
    settingsMap = new Map();
    usersById = new Map();
    rolesById = new Map();
    permissionsById = new Map();
    squadByMatch = new Map();
    statsByMatch = new Map();
    extrasByMatch = new Map();
    fowByMatch = new Map();
    commentaryByMatch = new Map();
    liveSessionByMatch = new Map();
    liveDeliveriesByMatch = new Map();
    matchIdsWithPlayer = new Map();
    rcbTeam;
    constructor() {
        this.rebuildIndexes();
    }
    rebuildIndexes() {
        this.teamsById.clear();
        this.teamsBySlug.clear();
        this.tournamentsById.clear();
        this.teamsByTournament.clear();
        this.roleIconsById.clear();
        this.locationsById.clear();
        this.playersById.clear();
        this.matchesById.clear();
        this.matchesByNumber.clear();
        this.newsBySlug.clear();
        this.settingsMap.clear();
        this.usersById.clear();
        this.rolesById.clear();
        this.permissionsById.clear();
        this.squadByMatch.clear();
        this.statsByMatch.clear();
        this.extrasByMatch.clear();
        this.fowByMatch.clear();
        this.commentaryByMatch.clear();
        this.liveSessionByMatch.clear();
        this.liveDeliveriesByMatch.clear();
        this.matchIdsWithPlayer.clear();
        this.rcbTeam = undefined;
        for (const item of this.teams) {
            this.teamsById.set(item.id, item);
            if (item.slug)
                this.teamsBySlug.set(item.slug, item);
            if (normalizeBool(item.is_rcb))
                this.rcbTeam = item;
        }
        for (const item of this.tournaments)
            this.tournamentsById.set(item.id, item);
        for (const link of this.tournamentTeams) {
            const team = this.teamsById.get(link.team_id);
            if (!team)
                continue;
            const list = this.teamsByTournament.get(link.tournament_id) ?? [];
            if (!list.some((x) => x.id === team.id))
                list.push(team);
            this.teamsByTournament.set(link.tournament_id, list);
        }
        for (const item of this.roleIcons)
            this.roleIconsById.set(item.id, item);
        for (const item of this.locations)
            this.locationsById.set(item.id, item);
        for (const item of this.players)
            this.playersById.set(item.id, item);
        for (const item of this.matches) {
            this.matchesById.set(item.id, item);
            if (item.match_number != null)
                this.matchesByNumber.set(item.match_number, item);
        }
        for (const item of this.newsPosts) {
            if (item.slug)
                this.newsBySlug.set(item.slug, item);
        }
        for (const s of this.siteSettings) {
            if (s.value !== null && s.value !== '')
                this.settingsMap.set(s.key, s.value);
        }
        for (const u of this.users)
            this.usersById.set(u.id, u);
        for (const r of this.roles)
            this.rolesById.set(r.id, r);
        for (const p of this.permissions)
            this.permissionsById.set(p.id, p);
        for (const row of this.matchSquads) {
            const list = this.squadByMatch.get(row.match_id) ?? [];
            list.push(row);
            this.squadByMatch.set(row.match_id, list);
            const pSet = this.matchIdsWithPlayer.get(row.player_id) ?? new Set();
            pSet.add(row.match_id);
            this.matchIdsWithPlayer.set(row.player_id, pSet);
        }
        for (const list of this.squadByMatch.values()) {
            list.sort((a, b) => (a.position ?? 999) - (b.position ?? 999) || a.player_id - b.player_id);
        }
        for (const row of this.matchStats) {
            const list = this.statsByMatch.get(row.match_id) ?? [];
            list.push(row);
            this.statsByMatch.set(row.match_id, list);
            for (const pid of [row.player_id, row.fielder_id, row.bowler_id]) {
                if (pid) {
                    const pSet = this.matchIdsWithPlayer.get(pid) ?? new Set();
                    pSet.add(row.match_id);
                    this.matchIdsWithPlayer.set(pid, pSet);
                }
            }
        }
        for (const list of this.statsByMatch.values()) {
            list.sort((a, b) => (a.sort_order ?? 0) - (b.sort_order ?? 0) || a.id - b.id);
        }
        for (const row of this.matchExtras) {
            const list = this.extrasByMatch.get(row.match_id) ?? [];
            list.push(row);
            this.extrasByMatch.set(row.match_id, list);
        }
        for (const row of this.matchFow) {
            const list = this.fowByMatch.get(row.match_id) ?? [];
            list.push(row);
            this.fowByMatch.set(row.match_id, list);
        }
        for (const list of this.fowByMatch.values()) {
            list.sort((a, b) => (a.sort_order ?? 0) - (b.sort_order ?? 0) || a.id - b.id);
        }
        for (const row of this.matchCommentaries) {
            const list = this.commentaryByMatch.get(row.match_id) ?? [];
            list.push(row);
            this.commentaryByMatch.set(row.match_id, list);
        }
        for (const list of this.commentaryByMatch.values()) {
            list.sort((a, b) => (a.sort_order ?? 0) - (b.sort_order ?? 0) || a.id - b.id);
        }
        for (const sess of this.liveSessions) {
            this.liveSessionByMatch.set(sess.match_id, sess);
        }
        for (const d of this.liveDeliveries) {
            const list = this.liveDeliveriesByMatch.get(d.match_id) ?? [];
            list.push(d);
            this.liveDeliveriesByMatch.set(d.match_id, list);
        }
        for (const list of this.liveDeliveriesByMatch.values()) {
            list.sort((a, b) => a.innings_number - b.innings_number || a.sequence - b.sequence);
        }
    }
    saveSeed() {
        const payload = {
            ...rawSeed,
            teams: this.teams,
            tournaments: this.tournaments,
            tournament_teams: this.tournamentTeams,
            role_icons: this.roleIcons,
            locations: this.locations,
            players: this.players,
            matches: this.matches,
            match_squad: this.matchSquads,
            match_player_stats: this.matchStats,
            match_extras: this.matchExtras,
            match_fall_of_wickets: this.matchFow,
            match_commentaries: this.matchCommentaries,
            live_score_sessions: this.liveSessions,
            live_score_deliveries: this.liveDeliveries,
            news_posts: this.newsPosts,
            gallery_photos: this.galleryPhotos,
            sliders: this.sliders,
            sponsors: this.sponsors,
            site_settings: this.siteSettings,
            player_applications: this.playerApplications,
            faqs: this.faqs,
            users: this.users,
            roles: this.roles,
            permissions: this.permissions,
            role_permission: this.rolePermissions,
            user_permission: this.userPermissions,
        };
        fs.writeFileSync(seedPath, JSON.stringify(payload, null, 2), 'utf8');
    }
    getSetting(key, defaultVal = null) {
        return this.settingsMap.get(key) ?? defaultVal;
    }
    hasSettingKey(key) {
        return this.siteSettings.some((s) => s.key === key);
    }
    getRawSetting(key) {
        const row = this.siteSettings.find((s) => s.key === key);
        return row ? row.value : undefined;
    }
    getSiteConfig(locale = 'en') {
        const pickText = (key, fallback) => {
            const val = this.getSetting(key);
            return val && val.trim() !== '' ? val.trim() : fallback;
        };
        const pickOptional = (key, defaultUrl) => {
            if (this.hasSettingKey(key)) {
                const raw = this.getRawSetting(key);
                return raw ? raw.trim() : '';
            }
            return defaultUrl;
        };
        const siteName = pickText('site_name', t(locale, 'site.brand'));
        const siteShortName = pickText('site_short_name', 'RCB');
        const email = pickText('site_email', this.getSetting('contact_email') ?? 'info@rcb.com.bd');
        const phone = pickText('site_phone', this.getSetting('contact_phone') ?? '01674297522');
        const defaultAddrEn = 'East Shewrapara, Begum Rokeya Sarani, Mirpur, Dhaka - 1216, Bangladesh';
        const addressEn = pickText('site_address', this.getSetting('contact_location') ?? defaultAddrEn);
        const addressBn = pickText('site_address_bn', this.getSetting('contact_location_bn') ??
            'পূর্ব শেওড়াপাড়া, বেগম রোকেয়া সরণি, মিরপুর, ঢাকা - ১২১৬, বাংলাদেশ');
        const address = locale === 'bn' ? addressBn : addressEn;
        const logo = pickText('site_logo', 'images/logo.png');
        const favicon = pickText('site_favicon', 'images/favicon.png');
        return {
            siteName,
            siteShortName,
            email,
            phone,
            address,
            addressEn,
            addressBn,
            logo,
            favicon,
            facebook: pickOptional('social_facebook', 'https://www.facebook.com/realchallengerboys'),
            twitter: pickOptional('social_twitter', 'https://x.com/rcb_2004'),
            youtube: pickOptional('social_youtube', 'https://www.youtube.com/@realchallengerboys'),
            instagram: pickOptional('social_instagram', 'https://www.instagram.com/rcb.com.bd'),
            linkedin: pickOptional('social_linkedin', ''),
            whatsapp: pickOptional('contact_whatsapp', 'https://wa.link/c1y139'),
        };
    }
    getCustomSettings(excludedKeys) {
        return this.siteSettings
            .filter((s) => !excludedKeys.has(s.key))
            .map((s) => ({ ...s }));
    }
    // ===== Team helpers =====
    getTeamDisplayName(team, locale) {
        if (locale === 'bn') {
            if (team.name_bn)
                return team.name_bn;
            if (normalizeBool(team.is_rcb))
                return t(locale, 'site.rcb_team_name');
        }
        return formatTeamDisplayName(team.name);
    }
    getTeamLogoUrl(team) {
        if (!team)
            return null;
        if (team.logo)
            return normalizeAssetPath(team.logo);
        return normalizeBool(team.is_rcb) ? '/images/teams/real-challenger-boys.webp' : null;
    }
    getRcbLogoUrl() {
        const logo = this.rcbTeam?.logo;
        return logo ? normalizeAssetPath(logo) : '/images/teams/real-challenger-boys.webp';
    }
    // ===== Player helpers =====
    getPlayerSlug(player) {
        const s = slugify(player.name);
        return s !== '' ? s : String(player.name || player.id);
    }
    resolvePlayer(param) {
        if (/^\d+$/.test(param)) {
            return this.playersById.get(Number(param));
        }
        const lower = param.toLowerCase();
        return this.players.find((p) => this.getPlayerSlug(p).toLowerCase() === lower);
    }
    getPlayerDisplayName(player, locale) {
        return locale === 'bn' && player.name_bn ? player.name_bn : player.name;
    }
    getPlayerDisplayRole(player, locale) {
        if (!player.role)
            return '';
        const key = `site.roles.${player.role.toLowerCase().replace(/[-\s]+/g, '_')}`;
        const translated = t(locale, key);
        return translated === key ? player.role : translated;
    }
    getPlayerDisplayBio(player, locale) {
        return locale === 'bn' && player.bio_bn ? player.bio_bn : player.bio;
    }
    getPlayerPhotoUrl(player) {
        return normalizeAssetPath(player.photo) ?? '/images/user_profile.png';
    }
    getPlayerRoleIconPath(player) {
        if (player.role_icon_id) {
            const icon = this.roleIconsById.get(player.role_icon_id);
            if (icon && /\.(webp|png|jpe?g|gif|svg)$/i.test(icon.icon)) {
                return normalizeAssetPath(icon.icon);
            }
        }
        const map = {
            batsman: '/images/role-icons/batsman.webp',
            batting: '/images/role-icons/batsman.webp',
            bowler: '/images/role-icons/bowler.webp',
            bowling: '/images/role-icons/bowler.webp',
            'all-rounder': '/images/role-icons/allrounder.webp',
            allrounder: '/images/role-icons/allrounder.webp',
            alrounder: '/images/role-icons/allrounder.webp',
            wicketkeeper: '/images/role-icons/wicket-keeper.webp',
            'wicket-keeper': '/images/role-icons/wicket-keeper.webp',
            'wicket keeper': '/images/role-icons/wicket-keeper.webp',
        };
        const key = String(player.role ?? '').trim().toLowerCase();
        return map[key] ?? null;
    }
    getPlayerBadge(player) {
        if (normalizeBool(player.is_captain))
            return 'c';
        if (normalizeBool(player.is_vice_captain))
            return 'vc';
        return '';
    }
    getPlayerInitials(player) {
        const parts = player.name.trim().split(/\s+/).slice(0, 2);
        const init = parts.map((p) => p.charAt(0).toUpperCase()).join('');
        return init || 'RCB';
    }
    // ===== Match helpers =====
    getMatchOpponentTeam(match) {
        return match.opponent_team_id ? this.teamsById.get(match.opponent_team_id) : undefined;
    }
    getMatchTournament(match) {
        return match.tournament_id ? this.tournamentsById.get(match.tournament_id) : undefined;
    }
    getMatchTossWinner(match) {
        return match.toss_winner_id ? this.teamsById.get(match.toss_winner_id) : undefined;
    }
    getMatchPlayerOfMatch(match) {
        return match.player_of_match_id ? this.playersById.get(match.player_of_match_id) : undefined;
    }
    getDisplayOpponentName(match, locale) {
        const oppTeam = this.getMatchOpponentTeam(match);
        if (oppTeam)
            return this.getTeamDisplayName(oppTeam, locale);
        if (locale === 'bn' && match.opponent_name_bn)
            return match.opponent_name_bn;
        return formatTeamDisplayName(String(match.opponent_name ?? ''));
    }
    getDisplayMatchName(match, locale) {
        const oppDisplay = this.getDisplayOpponentName(match, locale);
        let name = match.match_name || `${t(locale, 'site.rcb_team_name')} ${t(locale, 'site.vs')} ${oppDisplay}`;
        if (locale !== 'bn' || !match.match_name)
            return name;
        name = name.replace(/Real Challenger Boys/gi, t(locale, 'site.rcb_team_name'));
        name = name.replace(/\bRCB\b/gi, 'আরসিবি');
        name = name.replace(/\s+vs\s+/gi, ` ${t(locale, 'site.vs')} `);
        if (match.opponent_name && oppDisplay !== match.opponent_name) {
            const escaped = match.opponent_name.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            name = name.replace(new RegExp(escaped, 'gi'), oppDisplay);
        }
        if (match.match_date) {
            const enMonth = formatDate(match.match_date, 'F', 'en');
            const bnMonth = formatDate(match.match_date, 'F', 'bn');
            if (enMonth && bnMonth) {
                name = name.replace(new RegExp(`\\b${enMonth}\\b`, 'gi'), bnMonth);
            }
        }
        return name;
    }
    getFullMatchName(match, locale = 'en') {
        const name = match.match_name || `Match ${match.match_number}: RCB vs ${this.getDisplayOpponentName(match, locale)}`;
        const month = match.match_date ? formatDate(match.match_date, 'F-Y', 'en') : '';
        return `${name}${month ? `; ${month}` : ''}`.replace(/^[;\s]+|[;\s]+$/g, '');
    }
    getScoreboardRouteKey(match) {
        return `${match.match_number || match.id}-${slugify(this.getFullMatchName(match, 'en'), '-')}`;
    }
    resolveMatch(param) {
        const dashIdx = param.indexOf('-');
        const numStr = dashIdx === -1 ? param : param.slice(0, dashIdx);
        const slug = dashIdx === -1 ? '' : param.slice(dashIdx + 1);
        const num = parseInt(numStr, 10) || 0;
        const byNumber = this.matchesByNumber.get(num);
        const byId = this.matchesById.get(num);
        if (slug === '')
            return byId ?? byNumber;
        if (byNumber && slug === slugify(this.getFullMatchName(byNumber, 'en'), '-'))
            return byNumber;
        if (byId && slug === slugify(this.getFullMatchName(byId, 'en'), '-'))
            return byId;
        return byNumber ?? byId;
    }
    getDisplayResultText(match, locale) {
        const result = String(match.result_text ?? '').trim();
        if (!result)
            return '';
        const mWonBy = /\bwon\s+by\s+(\d+)\s+(runs?|wickets?)\b/i.exec(result);
        if (mWonBy && match.won !== null && match.won !== undefined) {
            const winner = normalizeBool(match.won) ? t(locale, 'site.rcb_team_name') : this.getDisplayOpponentName(match, locale);
            const isRun = mWonBy[2].toLowerCase().startsWith('run');
            const key = isRun ? 'site.match_result.won_by_runs' : 'site.match_result.won_by_wickets';
            const countKey = isRun ? 'runs' : 'wickets';
            return t(locale, key, { team: winner, [countKey]: mWonBy[1] });
        }
        if (/\b(?:match\s+)?tied\b/i.test(result)) {
            return t(locale, 'site.match_result.tied');
        }
        if (/\bwon\b/i.test(result) && match.won !== null && match.won !== undefined) {
            const winner = normalizeBool(match.won) ? t(locale, 'site.rcb_team_name') : this.getDisplayOpponentName(match, locale);
            return t(locale, 'site.match_result.won', { team: winner });
        }
        return result;
    }
    getResultLabel(match, locale) {
        if (match.status === 'completed') {
            return this.getDisplayResultText(match, locale) || t(locale, 'site.match_result.pending');
        }
        return t(locale, `site.match_status.${match.status}`);
    }
    getOpponentLogoUrl(match) {
        const oppTeam = this.getMatchOpponentTeam(match);
        const teamLogo = this.getTeamLogoUrl(oppTeam);
        if (teamLogo)
            return teamLogo;
        return normalizeAssetPath(match.opponent_logo);
    }
    hasStartedLiveInningsFor(match, side) {
        const session = this.liveSessionByMatch.get(match.id);
        if (!session || !session.first_innings_side)
            return true;
        if (session.first_innings_side === side)
            return true;
        const second = session.first_innings_side === 'rcb' ? 'opponent' : 'rcb';
        return session.innings_number >= 2 && side === second;
    }
    // ===== News / Gallery / Slider / Sponsor helpers =====
    getNewsDetails(post) {
        let raw = post.details;
        if (typeof raw === 'string') {
            try {
                raw = JSON.parse(raw);
            }
            catch {
                raw = [];
            }
        }
        if (!Array.isArray(raw))
            return [];
        return raw
            .filter((r) => String(r?.label ?? '').trim() !== '' && String(r?.value ?? '').trim() !== '')
            .map((r) => ({ label: String(r.label), value: String(r.value) }));
    }
    getGalleryThumbnailUrl(g) {
        return normalizeAssetPath(g.thumbnail) ?? normalizeAssetPath(g.image) ?? '/images/logo.png';
    }
    getFirstBattingSide(match) {
        if (match.first_team_side === 'opponent' || match.first_team_side === 'rcb') {
            return match.first_team_side;
        }
        const sess = this.liveSessionByMatch.get(match.id);
        if (sess?.first_innings_side === 'opponent' || sess?.first_innings_side === 'rcb') {
            return sess.first_innings_side;
        }
        if (match.toss_winner_id && match.toss_elected) {
            const rcbId = this.rcbTeam?.id ?? 1;
            const rcbWonToss = match.toss_winner_id === rcbId;
            const elected = String(match.toss_elected).toLowerCase();
            if ((rcbWonToss && elected === 'bowl') || (!rcbWonToss && elected === 'bat')) {
                return 'opponent';
            }
        }
        return 'rcb';
    }
    getTournamentTeams(tournamentId) {
        return this.teamsByTournament.get(tournamentId) ?? [];
    }
    createTournament(input) {
        const now = new Date().toISOString().slice(0, 19).replace('T', ' ');
        const maxId = this.tournaments.reduce((m, t) => Math.max(m, t.id), 0);
        const baseSlug = slugify(input.name) || `tournament-${maxId + 1}`;
        let uniqueSlug = baseSlug;
        let suffix = 2;
        while (this.tournaments.some((t) => t.slug === uniqueSlug)) {
            uniqueSlug = `${baseSlug}-${suffix++}`;
        }
        const created = {
            id: maxId + 1,
            name: input.name.trim(),
            name_bn: input.name_bn?.trim() || null,
            slug: uniqueSlug,
            season: input.season?.trim() || null,
            description: input.description?.trim() || null,
            is_active: input.is_active === false ? 0 : 1,
            sort_order: Number.isFinite(input.sort_order) ? Number(input.sort_order) : 0,
            created_at: now,
            updated_at: now,
        };
        this.tournaments.push(created);
        this.rebuildIndexes();
        this.saveSeed();
        return created;
    }
    updateTournament(id, input) {
        const item = this.tournamentsById.get(id);
        if (!item)
            return undefined;
        if (input.name !== undefined && input.name.trim() !== '')
            item.name = input.name.trim();
        if (input.name_bn !== undefined)
            item.name_bn = input.name_bn?.trim() || null;
        if (input.season !== undefined)
            item.season = input.season?.trim() || null;
        if (input.description !== undefined)
            item.description = input.description?.trim() || null;
        if (input.sort_order !== undefined && Number.isFinite(input.sort_order))
            item.sort_order = Number(input.sort_order);
        if (input.is_active !== undefined)
            item.is_active = input.is_active ? 1 : 0;
        item.updated_at = new Date().toISOString().slice(0, 19).replace('T', ' ');
        this.rebuildIndexes();
        this.saveSeed();
        return item;
    }
    syncTournamentTeams(tournamentId, teamIds) {
        if (!this.tournamentsById.has(tournamentId))
            return;
        const now = new Date().toISOString().slice(0, 19).replace('T', ' ');
        this.tournamentTeams = this.tournamentTeams.filter((tt) => tt.tournament_id !== tournamentId);
        let maxId = this.tournamentTeams.reduce((m, tt) => Math.max(m, tt.id), 0);
        const seen = new Set();
        for (const tid of teamIds) {
            if (!tid || seen.has(tid) || !this.teamsById.has(tid))
                continue;
            seen.add(tid);
            this.tournamentTeams.push({
                id: ++maxId,
                tournament_id: tournamentId,
                team_id: tid,
                created_at: now,
                updated_at: now,
            });
        }
        this.rebuildIndexes();
        this.saveSeed();
    }
    deleteTournament(id) {
        const idx = this.tournaments.findIndex((t) => t.id === id);
        if (idx === -1)
            return false;
        this.tournaments.splice(idx, 1);
        this.tournamentTeams = this.tournamentTeams.filter((tt) => tt.tournament_id !== id);
        this.rebuildIndexes();
        this.saveSeed();
        return true;
    }
    addTournamentTeam(tournamentId, teamId) {
        if (!this.tournamentsById.has(tournamentId) || !this.teamsById.has(teamId))
            return false;
        const exists = this.tournamentTeams.some((tt) => tt.tournament_id === tournamentId && tt.team_id === teamId);
        if (exists)
            return true;
        const now = new Date().toISOString().slice(0, 19).replace('T', ' ');
        const maxId = this.tournamentTeams.reduce((m, tt) => Math.max(m, tt.id), 0);
        this.tournamentTeams.push({
            id: maxId + 1,
            tournament_id: tournamentId,
            team_id: teamId,
            created_at: now,
            updated_at: now,
        });
        this.rebuildIndexes();
        this.saveSeed();
        return true;
    }
    removeTournamentTeam(tournamentId, teamId) {
        const before = this.tournamentTeams.length;
        this.tournamentTeams = this.tournamentTeams.filter((tt) => !(tt.tournament_id === tournamentId && tt.team_id === teamId));
        if (this.tournamentTeams.length === before)
            return false;
        this.rebuildIndexes();
        this.saveSeed();
        return true;
    }
    createMatch(input) {
        const now = new Date().toISOString().slice(0, 19).replace('T', ' ');
        const maxId = this.matches.reduce((m, x) => Math.max(m, x.id), 0);
        const maxNum = this.matches.reduce((m, x) => Math.max(m, x.match_number ?? 0), 0);
        const rcbId = this.rcbTeam?.id ?? 1;
        const team1 = this.teamsById.get(input.team_1_id);
        const team2 = this.teamsById.get(input.team_2_id);
        const firstIsRcb = input.team_1_id === rcbId || Boolean(team1 && normalizeBool(team1.is_rcb));
        const oppTeam = firstIsRcb ? team2 : team1;
        const first_team_side = firstIsRcb ? 'rcb' : 'opponent';
        const dateStr = input.match_time
            ? `${input.match_date} ${input.match_time.length === 5 ? input.match_time + ':00' : input.match_time}`
            : `${input.match_date} 08:00:00`;
        const created = {
            id: maxId + 1,
            match_number: input.match_number ?? maxNum + 1,
            match_name: input.match_name?.trim() ||
                `${team1?.name ?? 'Team 1'} vs ${team2?.name ?? 'Team 2'}`,
            match_time: input.match_time?.trim() || '08:00',
            match_info: input.match_info?.trim() || null,
            tournament_id: input.tournament_id || null,
            opponent_team_id: oppTeam?.id ?? null,
            first_team_side,
            opponent_name: oppTeam?.name ?? 'Opponent',
            opponent_name_bn: oppTeam?.name_bn ?? null,
            opponent_short_name: oppTeam?.short_name ?? null,
            opponent_logo: oppTeam?.logo ?? null,
            venue: input.venue?.trim() || null,
            match_date: dateStr,
            status: input.status || 'upcoming',
            format: input.format?.trim() || 'T15',
            rcb_score: null,
            rcb_overs: null,
            rcb_extras: null,
            opponent_score: null,
            opponent_overs: null,
            opponent_extras: null,
            result_text: null,
            won: null,
            toss_winner_id: null,
            toss_elected: null,
            winner_team_id: null,
            player_of_match_id: null,
            created_at: now,
            updated_at: now,
        };
        this.matches.push(created);
        this.rebuildIndexes();
        this.saveSeed();
        return created;
    }
    updateMatch(id, input) {
        const match = this.matchesById.get(id);
        if (!match)
            return undefined;
        const rcbId = this.rcbTeam?.id ?? 1;
        const team1 = this.teamsById.get(input.team_1_id);
        const team2 = this.teamsById.get(input.team_2_id);
        const firstIsRcb = input.team_1_id === rcbId || Boolean(team1 && normalizeBool(team1.is_rcb));
        const oppTeam = firstIsRcb ? team2 : team1;
        const dateStr = input.match_time
            ? `${input.match_date} ${input.match_time.length === 5 ? input.match_time + ':00' : input.match_time}`
            : `${input.match_date} 08:00:00`;
        match.tournament_id = input.tournament_id || null;
        match.match_name = input.match_name?.trim() || `${team1?.name ?? 'Team 1'} vs ${team2?.name ?? 'Team 2'}`;
        match.match_date = dateStr;
        match.match_time = input.match_time?.trim() || match.match_time || '08:00';
        match.venue = input.venue?.trim() || null;
        match.first_team_side = firstIsRcb ? 'rcb' : 'opponent';
        if (oppTeam) {
            match.opponent_team_id = oppTeam.id;
            match.opponent_name = oppTeam.name;
            match.opponent_name_bn = oppTeam.name_bn ?? null;
            match.opponent_short_name = oppTeam.short_name ?? null;
            match.opponent_logo = oppTeam.logo ?? null;
        }
        if (input.format)
            match.format = input.format.trim();
        if (input.status)
            match.status = input.status;
        if (input.match_info !== undefined)
            match.match_info = input.match_info?.trim() || null;
        match.updated_at = new Date().toISOString().slice(0, 19).replace('T', ' ');
        this.rebuildIndexes();
        this.saveSeed();
        return match;
    }
    deleteMatch(id) {
        const idx = this.matches.findIndex((m) => m.id === id);
        if (idx === -1)
            return false;
        this.matches.splice(idx, 1);
        this.matchSquads = this.matchSquads.filter((s) => s.match_id !== id);
        this.matchStats = this.matchStats.filter((s) => s.match_id !== id);
        this.matchExtras = this.matchExtras.filter((e) => e.match_id !== id);
        this.matchFow = this.matchFow.filter((f) => f.match_id !== id);
        this.matchCommentaries = this.matchCommentaries.filter((c) => c.match_id !== id);
        this.liveSessions = this.liveSessions.filter((s) => s.match_id !== id);
        this.liveDeliveries = this.liveDeliveries.filter((d) => d.match_id !== id);
        this.rebuildIndexes();
        this.saveSeed();
        return true;
    }
    deleteMatchSquad(matchId) {
        const before = this.matchSquads.length;
        this.matchSquads = this.matchSquads.filter((s) => s.match_id !== matchId);
        if (this.matchSquads.length === before)
            return false;
        this.rebuildIndexes();
        this.saveSeed();
        return true;
    }
    toggleStatus(resource, id) {
        if (resource === 'tournaments') {
            const item = this.tournamentsById.get(id);
            if (!item)
                return { success: false, message: 'Not found.' };
            const next = !normalizeBool(item.is_active);
            item.is_active = next ? 1 : 0;
            item.updated_at = new Date().toISOString().slice(0, 19).replace('T', ' ');
            this.rebuildIndexes();
            this.saveSeed();
            return { success: true, active: next, message: 'Saved successfully.' };
        }
        if (resource === 'players') {
            const item = this.playersById.get(id);
            if (!item)
                return { success: false, message: 'Not found.' };
            const next = !normalizeBool(item.status);
            item.status = next ? 1 : 0;
            item.updated_at = new Date().toISOString().slice(0, 19).replace('T', ' ');
            this.rebuildIndexes();
            this.saveSeed();
            return { success: true, active: next, message: 'Saved successfully.' };
        }
        if (resource === 'player-frontend') {
            const item = this.playersById.get(id);
            if (!item)
                return { success: false, message: 'Not found.' };
            const next = !normalizeBool(item.frontend_show);
            item.frontend_show = next ? 1 : 0;
            item.updated_at = new Date().toISOString().slice(0, 19).replace('T', ' ');
            this.rebuildIndexes();
            this.saveSeed();
            return { success: true, active: next, message: 'Saved successfully.' };
        }
        if (resource === 'teams') {
            const item = this.teamsById.get(id);
            if (!item)
                return { success: false, message: 'Not found.' };
            const next = !normalizeBool(item.status);
            item.status = next ? 1 : 0;
            this.rebuildIndexes();
            this.saveSeed();
            return { success: true, active: next, message: 'Saved successfully.' };
        }
        if (resource === 'locations') {
            const item = this.locationsById.get(id);
            if (!item)
                return { success: false, message: 'Not found.' };
            const next = !normalizeBool(item.status);
            item.status = next ? 1 : 0;
            this.rebuildIndexes();
            this.saveSeed();
            return { success: true, active: next, message: 'Saved successfully.' };
        }
        if (resource === 'sliders') {
            const item = this.sliders.find((s) => s.id === id);
            if (!item)
                return { success: false, message: 'Not found.' };
            const next = !normalizeBool(item.is_active);
            item.is_active = next ? 1 : 0;
            this.saveSeed();
            return { success: true, active: next, message: 'Saved successfully.' };
        }
        if (resource === 'users') {
            const item = this.usersById.get(id);
            if (!item)
                return { success: false, message: 'Not found.' };
            const next = !normalizeBool(item.is_active);
            item.is_active = next ? 1 : 0;
            item.updated_at = new Date().toISOString().slice(0, 19).replace('T', ' ');
            this.rebuildIndexes();
            this.saveSeed();
            return { success: true, active: next, message: 'Saved successfully.' };
        }
        return { success: false, message: 'Unsupported resource.' };
    }
    setSetting(key, value, skipSave = false) {
        const existing = this.siteSettings.find((s) => s.key === key);
        if (existing) {
            existing.value = value;
        }
        else {
            const maxId = this.siteSettings.reduce((m, s) => Math.max(m, s.id), 0);
            this.siteSettings.push({ id: maxId + 1, key, value });
        }
        this.rebuildIndexes();
        if (!skipSave)
            this.saveSeed();
    }
    deleteSetting(key, skipSave = false) {
        const idx = this.siteSettings.findIndex((s) => s.key === key);
        if (idx === -1)
            return false;
        this.siteSettings.splice(idx, 1);
        this.rebuildIndexes();
        if (!skipSave)
            this.saveSeed();
        return true;
    }
    saveTeam(id, input) {
        const now = new Date().toISOString().slice(0, 19).replace('T', ' ');
        let team;
        if (id && this.teamsById.has(id)) {
            team = this.teamsById.get(id);
            team.name = input.name.trim();
            team.name_bn = input.name_bn?.trim() || null;
            team.short_name = input.short_name?.trim() || null;
            team.short_name_bn = input.short_name_bn?.trim() || null;
            team.location = input.location?.trim() || null;
            if (input.status !== undefined)
                team.status = input.status ? 1 : 0;
            team.updated_at = now;
        }
        else {
            const maxId = this.teams.reduce((m, t) => Math.max(m, t.id), 0);
            const baseSlug = slugify(input.name) || `team-${maxId + 1}`;
            let uniqueSlug = baseSlug;
            let suffix = 2;
            while (this.teams.some((t) => t.slug === uniqueSlug))
                uniqueSlug = `${baseSlug}-${suffix++}`;
            team = {
                id: maxId + 1,
                name: input.name.trim(),
                name_bn: input.name_bn?.trim() || null,
                slug: uniqueSlug,
                short_name: input.short_name?.trim() || null,
                short_name_bn: input.short_name_bn?.trim() || null,
                logo: null,
                location: input.location?.trim() || null,
                is_rcb: 0,
                status: input.status === false ? 0 : 1,
                sort_order: 0,
                created_at: now,
                updated_at: now,
            };
            this.teams.push(team);
        }
        if (Array.isArray(input.player_ids)) {
            const pidSet = new Set(input.player_ids.map(Number));
            for (const p of this.players) {
                if (pidSet.has(p.id)) {
                    p.team_id = team.id;
                }
                else if (input.sync_players && p.team_id === team.id) {
                    p.team_id = null;
                }
            }
        }
        this.rebuildIndexes();
        this.saveSeed();
        return team;
    }
    deleteTeam(id) {
        const team = this.teamsById.get(id);
        if (!team || normalizeBool(team.is_rcb))
            return false;
        const idx = this.teams.findIndex((t) => t.id === id);
        if (idx === -1)
            return false;
        this.teams.splice(idx, 1);
        this.tournamentTeams = this.tournamentTeams.filter((tt) => tt.team_id !== id);
        this.rebuildIndexes();
        this.saveSeed();
        return true;
    }
    savePlayer(id, input) {
        const now = new Date().toISOString().slice(0, 19).replace('T', ' ');
        let player;
        if (id && this.playersById.has(id)) {
            player = this.playersById.get(id);
            Object.assign(player, input, { updated_at: now });
        }
        else {
            const maxId = this.players.reduce((m, p) => Math.max(m, p.id), 0);
            player = {
                id: maxId + 1,
                team_id: input.team_id !== undefined ? input.team_id : null,
                name: input.name.trim(),
                phone: input.phone ?? null,
                email: input.email ?? null,
                short_name: input.short_name ?? null,
                role: input.role ?? 'Batsman',
                date_of_birth: input.date_of_birth ?? null,
                role_icon_id: input.role_icon_id ?? null,
                district_id: input.district_id ?? null,
                thana_id: input.thana_id ?? null,
                village: input.village ?? null,
                post_office: input.post_office ?? null,
                religion: input.religion ?? null,
                blood_group: input.blood_group ?? null,
                nationality: input.nationality ?? 'Bangladesh',
                debut: input.debut ?? null,
                player_tag: input.player_tag ?? null,
                status: input.status ?? 1,
                frontend_show: input.frontend_show ?? 1,
                jersey_number: input.jersey_number ?? null,
                jersey_size: input.jersey_size ?? null,
                height: input.height ?? null,
                facebook_id: input.facebook_id ?? null,
                photo: input.photo ?? null,
                is_captain: input.is_captain ?? 0,
                is_vice_captain: input.is_vice_captain ?? 0,
                matches_played: Number(input.matches_played ?? 0),
                runs: Number(input.runs ?? 0),
                wickets: Number(input.wickets ?? 0),
                batting_style: input.batting_style ?? null,
                bowling_style: input.bowling_style ?? null,
                bio: input.bio ?? null,
                name_bn: input.name_bn ?? null,
                bio_bn: input.bio_bn ?? null,
                created_at: now,
                updated_at: now,
            };
            this.players.push(player);
        }
        this.rebuildIndexes();
        this.saveSeed();
        return player;
    }
    deletePlayer(id) {
        const idx = this.players.findIndex((p) => p.id === id);
        if (idx === -1)
            return false;
        this.players.splice(idx, 1);
        this.matchSquads = this.matchSquads.filter((s) => s.player_id !== id);
        for (const application of this.playerApplications) {
            if (application.added_player_id === id)
                application.added_player_id = null;
        }
        this.rebuildIndexes();
        this.saveSeed();
        return true;
    }
    saveNewsPost(id, input) {
        const now = new Date().toISOString().slice(0, 19).replace('T', ' ');
        let post;
        if (id && this.newsPosts.some((n) => n.id === id)) {
            post = this.newsPosts.find((n) => n.id === id);
            post.title = input.title.trim();
            post.title_bn = input.title_bn?.trim() || null;
            post.excerpt = input.excerpt?.trim() || null;
            post.excerpt_bn = input.excerpt_bn?.trim() || null;
            post.content = input.content || null;
            post.content_bn = input.content_bn || null;
            if (input.image !== undefined)
                post.image = input.image;
            if (input.published_at)
                post.published_at = input.published_at;
            if (input.details !== undefined)
                post.details = input.details;
            post.updated_at = now;
        }
        else {
            const maxId = this.newsPosts.reduce((m, n) => Math.max(m, n.id), 0);
            const baseSlug = slugify(input.title) || `news-${maxId + 1}`;
            let uniqueSlug = baseSlug;
            let suffix = 2;
            while (this.newsPosts.some((n) => n.slug === uniqueSlug))
                uniqueSlug = `${baseSlug}-${suffix++}`;
            post = {
                id: maxId + 1,
                title: input.title.trim(),
                title_bn: input.title_bn?.trim() || null,
                slug: uniqueSlug,
                excerpt: input.excerpt?.trim() || null,
                excerpt_bn: input.excerpt_bn?.trim() || null,
                content: input.content || null,
                content_bn: input.content_bn || null,
                image: input.image ?? null,
                published_at: input.published_at || now,
                details: input.details ?? [],
                created_at: now,
                updated_at: now,
            };
            this.newsPosts.push(post);
        }
        this.rebuildIndexes();
        this.saveSeed();
        return post;
    }
    deleteNewsPost(id) {
        const idx = this.newsPosts.findIndex((n) => n.id === id);
        if (idx === -1)
            return false;
        this.newsPosts.splice(idx, 1);
        this.rebuildIndexes();
        this.saveSeed();
        return true;
    }
    saveGalleryItem(id, input) {
        let item;
        if (id && this.galleryPhotos.some((g) => g.id === id)) {
            item = this.galleryPhotos.find((g) => g.id === id);
            Object.assign(item, input);
        }
        else {
            const maxId = this.galleryPhotos.reduce((m, g) => Math.max(m, g.id), 0);
            item = {
                id: maxId + 1,
                title: input.title ?? null,
                title_bn: input.title_bn ?? null,
                image: input.image ?? null,
                sort_order: Number(input.sort_order ?? 0),
                type: input.type ?? 'photo',
                video_code: input.video_code ?? null,
                thumbnail: input.thumbnail ?? null,
                date: input.date ?? new Date().toISOString().slice(0, 10),
            };
            this.galleryPhotos.push(item);
        }
        this.saveSeed();
        return item;
    }
    deleteGalleryItem(id) {
        const idx = this.galleryPhotos.findIndex((g) => g.id === id);
        if (idx === -1)
            return false;
        this.galleryPhotos.splice(idx, 1);
        this.saveSeed();
        return true;
    }
    saveSponsor(id, input) {
        let item;
        if (id && this.sponsors.some((s) => s.id === id)) {
            item = this.sponsors.find((s) => s.id === id);
            Object.assign(item, input);
        }
        else {
            const maxId = this.sponsors.reduce((m, s) => Math.max(m, s.id), 0);
            item = {
                id: maxId + 1,
                name: input.name.trim(),
                name_bn: input.name_bn ?? null,
                logo: input.logo ?? null,
                website: input.website ?? null,
                sort_order: Number(input.sort_order ?? 0),
            };
            this.sponsors.push(item);
        }
        this.saveSeed();
        return item;
    }
    deleteSponsor(id) {
        const idx = this.sponsors.findIndex((s) => s.id === id);
        if (idx === -1)
            return false;
        this.sponsors.splice(idx, 1);
        this.saveSeed();
        return true;
    }
    saveFaq(id, input) {
        let item;
        if (id && this.faqs.some((f) => f.id === id)) {
            item = this.faqs.find((f) => f.id === id);
            item.question = input.question;
            item.answer = input.answer;
        }
        else {
            const maxId = this.faqs.reduce((m, f) => Math.max(m, f.id), 0);
            item = { id: maxId + 1, question: input.question, answer: input.answer };
            this.faqs.push(item);
        }
        this.saveSeed();
        return item;
    }
    deleteFaq(id) {
        const idx = this.faqs.findIndex((f) => f.id === id);
        if (idx === -1)
            return false;
        this.faqs.splice(idx, 1);
        this.saveSeed();
        return true;
    }
    saveLocation(id, input) {
        let item;
        if (id && this.locationsById.has(id)) {
            item = this.locationsById.get(id);
            Object.assign(item, input);
        }
        else {
            const maxId = this.locations.reduce((m, l) => Math.max(m, l.id), 0);
            item = {
                id: maxId + 1,
                name: input.name.trim(),
                name_bn: input.name_bn ?? null,
                type: input.type ?? 'district',
                parent_id: input.parent_id ?? null,
                sort_order: Number(input.sort_order ?? 0),
                status: input.status ?? 1,
            };
            this.locations.push(item);
        }
        this.rebuildIndexes();
        this.saveSeed();
        return item;
    }
    deleteLocation(id) {
        const idx = this.locations.findIndex((l) => l.id === id);
        if (idx === -1)
            return false;
        this.locations.splice(idx, 1);
        this.rebuildIndexes();
        this.saveSeed();
        return true;
    }
    saveSlider(id, input) {
        let item;
        if (id && this.sliders.some((s) => s.id === id)) {
            item = this.sliders.find((s) => s.id === id);
            Object.assign(item, input);
        }
        else {
            const maxId = this.sliders.reduce((m, s) => Math.max(m, s.id), 0);
            item = {
                id: maxId + 1,
                title: input.title ?? null,
                title_bn: input.title_bn ?? null,
                image: input.image ?? '/images/logo.png',
                sort_order: Number(input.sort_order ?? 0),
                is_active: input.is_active ?? 1,
            };
            this.sliders.push(item);
        }
        this.saveSeed();
        return item;
    }
    deleteSlider(id) {
        const idx = this.sliders.findIndex((s) => s.id === id);
        if (idx === -1)
            return false;
        this.sliders.splice(idx, 1);
        this.saveSeed();
        return true;
    }
    saveRoleIcon(id, input) {
        let item;
        if (id && this.roleIconsById.has(id)) {
            item = this.roleIconsById.get(id);
            Object.assign(item, input);
        }
        else {
            const maxId = this.roleIcons.reduce((m, r) => Math.max(m, r.id), 0);
            item = {
                id: maxId + 1,
                name: input.name.trim(),
                name_bn: input.name_bn ?? null,
                icon: input.icon ?? '/images/role-icons/batsman.webp',
                sort_order: Number(input.sort_order ?? 0),
            };
            this.roleIcons.push(item);
        }
        this.rebuildIndexes();
        this.saveSeed();
        return item;
    }
    deleteRoleIcon(id) {
        const idx = this.roleIcons.findIndex((r) => r.id === id);
        if (idx === -1)
            return false;
        this.roleIcons.splice(idx, 1);
        this.rebuildIndexes();
        this.saveSeed();
        return true;
    }
    deleteApplication(id) {
        const idx = this.playerApplications.findIndex((a) => a.id === id);
        if (idx === -1)
            return false;
        this.playerApplications.splice(idx, 1);
        this.saveSeed();
        return true;
    }
    updatePlayerApplication(id, input) {
        const application = this.playerApplications.find((item) => item.id === id);
        if (!application)
            return undefined;
        Object.assign(application, input, {
            updated_at: new Date().toISOString(),
        });
        if (application.added_player_id && this.playersById.has(application.added_player_id)) {
            const roleIcon = this.roleIcons.find((icon) => icon.name.toLowerCase().includes(application.preferred_role?.toLowerCase().includes('bowler') ? 'bowler'
                : application.preferred_role?.toLowerCase().includes('wicket') ? 'wicket'
                    : application.preferred_role?.toLowerCase().includes('all') ? 'all'
                        : 'batsman'));
            this.savePlayer(application.added_player_id, {
                name: application.name,
                phone: application.phone,
                email: application.email,
                role: normalizePlayerRole(application.preferred_role),
                role_icon_id: roleIcon?.id ?? null,
                date_of_birth: application.dob,
                district_id: application.present_district_id ?? application.permanent_district_id ?? null,
                thana_id: application.present_thana_id ?? application.permanent_thana_id ?? null,
                village: application.present_village || application.permanent_village || null,
                post_office: application.present_post_office || application.permanent_post_office || null,
                religion: application.religion,
                blood_group: application.blood_group,
                nationality: application.nationality,
                jersey_size: application.jersey_size,
                batting_style: application.batting_style,
                bowling_style: application.bowling_style || (normalizePlayerRole(application.preferred_role) === 'Bowler' ? 'Right Arm Medium' : null),
                height: application.height,
                facebook_id: application.facebook_id,
                photo: application.photo,
                bio: application.message,
            });
        }
        else {
            this.saveSeed();
        }
        return application;
    }
    getMatchSquadSplit(matchId) {
        const match = this.matchesById.get(matchId);
        const rows = this.squadByMatch.get(matchId) ?? [];
        const rcbId = this.rcbTeam?.id ?? 1;
        const oppId = match?.opponent_team_id ?? null;
        const rcb = [];
        const opponent = [];
        for (const row of rows) {
            const player = this.playersById.get(row.player_id);
            if (!player)
                continue;
            if (oppId && player.team_id === oppId) {
                opponent.push({ ...row, player });
            }
            else if (player.team_id === rcbId || player.team_id === null) {
                rcb.push({ ...row, player });
            }
            else {
                opponent.push({ ...row, player });
            }
        }
        rcb.sort((a, b) => (a.position ?? 999) - (b.position ?? 999) || a.id - b.id);
        opponent.sort((a, b) => (a.position ?? 999) - (b.position ?? 999) || a.id - b.id);
        return { rcb, opponent };
    }
    saveMatchSquad(matchId, rcbEntries, oppEntries) {
        const now = new Date().toISOString().slice(0, 19).replace('T', ' ');
        let maxId = this.matchSquads.reduce((m, s) => Math.max(m, s.id), 0);
        this.matchSquads = this.matchSquads.filter((s) => s.match_id !== matchId);
        const appendEntries = (entries) => {
            const seen = new Set();
            let pos = 1;
            for (const e of entries) {
                if (!e.player_id || seen.has(e.player_id) || !this.playersById.has(e.player_id))
                    continue;
                seen.add(e.player_id);
                this.matchSquads.push({
                    id: ++maxId,
                    match_id: matchId,
                    player_id: e.player_id,
                    squad_type: e.squad_type === 'extra' ? 'extra' : 'playing',
                    position: pos++,
                });
            }
        };
        appendEntries(rcbEntries);
        appendEntries(oppEntries);
        const match = this.matchesById.get(matchId);
        if (match) {
            match.updated_at = now;
            if (match.status === 'upcoming') {
                this.liveSessions = this.liveSessions.filter((s) => s.match_id !== matchId);
                this.liveDeliveries = this.liveDeliveries.filter((d) => d.match_id !== matchId);
                match.rcb_score = null;
                match.rcb_overs = null;
                match.rcb_extras = null;
                match.opponent_score = null;
                match.opponent_overs = null;
                match.opponent_extras = null;
                match.result_text = null;
                match.won = null;
                match.toss_winner_id = null;
                match.toss_elected = null;
                match.winner_team_id = null;
                match.player_of_match_id = null;
            }
        }
        this.rebuildIndexes();
        this.saveSeed();
    }
    quickAddPlayer(input) {
        const now = new Date().toISOString().slice(0, 19).replace('T', ' ');
        const maxId = this.players.reduce((m, p) => Math.max(m, p.id), 0);
        const created = {
            id: maxId + 1,
            team_id: input.team_id,
            name: input.name.trim(),
            short_name: null,
            role: input.role || 'Batsman',
            date_of_birth: null,
            role_icon_id: null,
            district_id: null,
            thana_id: null,
            village: null,
            post_office: null,
            religion: null,
            blood_group: null,
            nationality: 'Bangladesh',
            debut: null,
            player_tag: null,
            status: 1,
            frontend_show: input.team_id === (this.rcbTeam?.id ?? 1) ? 1 : 0,
            jersey_number: null,
            photo: null,
            is_captain: 0,
            is_vice_captain: 0,
            matches_played: 0,
            runs: 0,
            wickets: 0,
            batting_style: null,
            bowling_style: null,
            bio: null,
            name_bn: input.name_bn?.trim() || null,
            bio_bn: null,
            created_at: now,
            updated_at: now,
        };
        this.players.push(created);
        this.rebuildIndexes();
        this.saveSeed();
        return created;
    }
    toggleMatchBattingOrder(matchId) {
        const match = this.matchesById.get(matchId);
        if (!match)
            return undefined;
        const current = this.getFirstBattingSide(match);
        match.first_team_side = current === 'opponent' ? 'rcb' : 'opponent';
        match.updated_at = new Date().toISOString().slice(0, 19).replace('T', ' ');
        this.rebuildIndexes();
        this.saveSeed();
        return match;
    }
    addPlayerApplication(app) {
        const maxId = this.playerApplications.reduce((m, a) => Math.max(m, a.id), 0);
        const created = {
            ...app,
            id: maxId + 1,
            added_player_id: null,
            created_at: new Date().toISOString(),
        };
        this.playerApplications.push(created);
        this.saveSeed();
        return created;
    }
    addPlayerFromApplication(applicationId) {
        const app = this.playerApplications.find((a) => a.id === applicationId);
        if (!app) {
            return { ok: false, message: 'Registration not found.' };
        }
        if (app.added_player_id && this.playersById.has(app.added_player_id)) {
            return { ok: true, alreadyAdded: true, player: this.playersById.get(app.added_player_id) };
        }
        const role = normalizePlayerRole(app.preferred_role);
        const roleIcon = this.roleIcons.find((icon) => icon.name.toLowerCase().includes(role === 'Bowler' ? 'bowler'
            : role === 'Wicketkeeper' ? 'wicket'
                : role === 'All-rounder' ? 'all'
                    : 'batsman'));
        const player = this.savePlayer(null, {
            team_id: this.rcbTeam?.id ?? null,
            name: app.name,
            phone: app.phone,
            email: app.email,
            role,
            role_icon_id: roleIcon?.id ?? null,
            jersey_size: app.jersey_size,
            batting_style: app.batting_style,
            bowling_style: app.bowling_style || (role === 'Bowler' ? 'Right Arm Medium' : null),
            date_of_birth: app.dob || null,
            district_id: app.present_district_id ?? app.permanent_district_id ?? null,
            thana_id: app.present_thana_id ?? app.permanent_thana_id ?? null,
            village: app.present_village || app.permanent_village || null,
            post_office: app.present_post_office || app.permanent_post_office || null,
            religion: app.religion || null,
            blood_group: app.blood_group || null,
            nationality: app.nationality || 'Bangladesh',
            height: app.height,
            facebook_id: app.facebook_id,
            photo: app.photo || null,
            bio: app.message || null,
            status: 1,
            frontend_show: 0,
        });
        app.added_player_id = player.id;
        this.saveSeed();
        return { ok: true, player };
    }
    removePlayerFromApplication(applicationId) {
        const application = this.playerApplications.find((item) => item.id === applicationId);
        if (!application) {
            return { ok: false, message: 'Registration not found.' };
        }
        if (application.added_player_id) {
            this.deletePlayer(application.added_player_id);
            application.added_player_id = null;
            this.saveSeed();
        }
        return { ok: true };
    }
    getUserRole(user) {
        return user.role_id ? this.rolesById.get(user.role_id) : undefined;
    }
    getUserAvatarUrl(user) {
        return user.avatar ? normalizeAssetPath(user.avatar) : null;
    }
    getUserPermissionIds(userId) {
        const direct = this.userPermissions.filter((up) => up.user_id === userId).map((up) => up.permission_id);
        if (direct.length > 0)
            return direct;
        const u = this.usersById.get(userId);
        if (!u || !u.role_id)
            return [];
        return this.rolePermissions.filter((rp) => rp.role_id === u.role_id).map((rp) => rp.permission_id);
    }
    saveUser(id, data) {
        const now = new Date().toISOString().slice(0, 19).replace('T', ' ');
        let row;
        if (id) {
            row = this.usersById.get(id);
            if (row) {
                row.name = data.name.trim();
                row.email = data.email.trim();
                row.role_id = data.role_id;
                row.is_active = data.is_active ? 1 : 0;
                if (data.avatar !== undefined)
                    row.avatar = data.avatar;
                if (data.password !== undefined)
                    row.password = data.password;
                row.updated_at = now;
            }
        }
        if (!row) {
            const maxId = this.users.reduce((m, u) => Math.max(m, u.id), 0);
            row = {
                id: maxId + 1,
                name: data.name.trim(),
                email: data.email.trim(),
                password: data.password ?? null,
                role_id: data.role_id,
                manager_id: null,
                is_active: data.is_active ? 1 : 0,
                avatar: data.avatar ?? null,
                created_at: now,
                updated_at: now,
            };
            this.users.push(row);
        }
        if (Array.isArray(data.permission_ids)) {
            let maxUpId = this.userPermissions.reduce((m, up) => Math.max(m, up.id), 0);
            this.userPermissions = this.userPermissions.filter((up) => up.user_id !== row.id);
            for (const pid of data.permission_ids) {
                if (!this.permissionsById.has(pid))
                    continue;
                this.userPermissions.push({ id: ++maxUpId, user_id: row.id, permission_id: pid, created_at: now, updated_at: now });
            }
        }
        this.rebuildIndexes();
        this.saveSeed();
        return row;
    }
    deleteUser(id) {
        if (id === 1)
            return false; // Protect primary super admin
        const idx = this.users.findIndex((u) => u.id === id);
        if (idx === -1)
            return false;
        this.users.splice(idx, 1);
        this.userPermissions = this.userPermissions.filter((up) => up.user_id !== id);
        this.rebuildIndexes();
        this.saveSeed();
        return true;
    }
    // ===== Live Scoring Console Mutations =====
    getMatchSidePlayers(matchId, side, squadOnly = false) {
        const match = this.matchesById.get(matchId);
        const split = this.getMatchSquadSplit(matchId);
        const squadPlayers = (side === 'rcb' ? split.rcb : split.opponent).map((s) => s.player);
        if (squadPlayers.length > 0 || squadOnly)
            return squadPlayers;
        const rcbId = this.rcbTeam?.id ?? 1;
        const targetTeamId = side === 'rcb' ? rcbId : (match?.opponent_team_id ?? null);
        if (!targetTeamId)
            return [];
        return [...this.players]
            .filter((p) => p.team_id === targetTeamId && normalizeBool(p.status))
            .sort((a, b) => a.id - b.id);
    }
    computeLiveInningsTotals(matchId, inningsNumber) {
        const dels = this.liveDeliveries.filter((d) => d.match_id === matchId && d.innings_number === inningsNumber);
        let runs = 0;
        let wickets = 0;
        let legalBalls = 0;
        let extras = 0;
        let previousOverBowlerId = null;
        for (const d of dels) {
            runs += Number(d.batter_runs ?? 0) + Number(d.extra_runs ?? 0);
            extras += Number(d.extra_runs ?? 0);
            if (normalizeBool(d.is_wicket))
                wickets++;
            if (normalizeBool(d.legal_ball))
                legalBalls++;
        }
        const currentOverNumber = Math.floor(legalBalls / 6) + 1;
        const currentOverBalls = legalBalls % 6;
        if (currentOverNumber > 1 && currentOverBalls === 0) {
            const lastLegal = [...dels].reverse().find((d) => normalizeBool(d.legal_ball));
            previousOverBowlerId = lastLegal?.bowler_id ?? null;
        }
        return {
            runs,
            wickets,
            legalBalls,
            overs: ballsToOversText(legalBalls),
            extras,
            count: dels.length,
            previousOverBowlerId,
        };
    }
    syncMatchScoresFromLive(matchId) {
        const match = this.matchesById.get(matchId);
        const session = this.liveSessions.find((s) => s.match_id === matchId);
        if (!match || !session || !session.first_innings_side)
            return;
        const firstSide = session.first_innings_side === 'opponent' ? 'opponent' : 'rcb';
        const secondSide = firstSide === 'rcb' ? 'opponent' : 'rcb';
        const inn1 = this.computeLiveInningsTotals(matchId, 1);
        const inn2 = this.computeLiveInningsTotals(matchId, 2);
        const setSideScore = (side, score, overs, extras) => {
            if (side === 'rcb') {
                match.rcb_score = score;
                match.rcb_overs = overs;
                match.rcb_extras = extras;
            }
            else {
                match.opponent_score = score;
                match.opponent_overs = overs;
                match.opponent_extras = extras;
            }
        };
        setSideScore(firstSide, `${inn1.runs}-${inn1.wickets}`, inn1.overs, inn1.extras);
        if (session.innings_number >= 2 || inn2.count > 0) {
            setSideScore(secondSide, `${inn2.runs}-${inn2.wickets}`, inn2.overs, inn2.extras);
        }
        match.updated_at = new Date().toISOString().slice(0, 19).replace('T', ' ');
    }
    setupLiveSession(matchId, input) {
        const match = this.matchesById.get(matchId);
        if (!match)
            throw new Error('Match not found');
        const now = new Date().toISOString().slice(0, 19).replace('T', ' ');
        const maxOvers = Math.max(1, Math.min(99, Number(input.max_overs) || 15));
        const firstSide = input.first_innings_side === 'opponent' ? 'opponent' : 'rcb';
        let session = this.liveSessions.find((s) => s.match_id === matchId);
        const startingFresh = !session || match.status === 'upcoming';
        if (startingFresh) {
            this.liveDeliveries = this.liveDeliveries.filter((d) => d.match_id !== matchId);
            match.rcb_score = null;
            match.rcb_overs = null;
            match.rcb_extras = null;
            match.opponent_score = null;
            match.opponent_overs = null;
            match.opponent_extras = null;
            match.result_text = null;
            match.won = null;
            match.winner_team_id = null;
            match.player_of_match_id = null;
        }
        if (!session) {
            const maxId = this.liveSessions.reduce((m, s) => Math.max(m, s.id), 0);
            session = {
                id: maxId + 1,
                match_id: matchId,
                status: 'live',
                completion_reason: null,
                innings_number: 1,
                max_overs: maxOvers,
                batting_side: firstSide,
                first_innings_side: firstSide,
                target: null,
                striker_id: null,
                non_striker_id: null,
                bowler_id: null,
                toss_winner_id: input.toss_winner_id ?? null,
                toss_decision: input.toss_decision || null,
                note: null,
                version: 1,
                started_at: now,
                completed_at: null,
            };
            this.liveSessions.push(session);
        }
        else {
            session.status = 'live';
            session.completion_reason = null;
            session.innings_number = 1;
            session.max_overs = maxOvers;
            session.batting_side = firstSide;
            session.first_innings_side = firstSide;
            session.target = null;
            if (startingFresh) {
                session.striker_id = null;
                session.non_striker_id = null;
                session.bowler_id = null;
                session.note = null;
                session.started_at = now;
            }
            else {
                session.started_at = session.started_at || now;
            }
            session.toss_winner_id = input.toss_winner_id ?? null;
            session.toss_decision = input.toss_decision || null;
            session.completed_at = null;
            session.version = (session.version ?? 0) + 1;
        }
        match.status = 'live';
        match.first_team_side = firstSide;
        match.toss_winner_id = input.toss_winner_id ?? null;
        match.toss_elected = input.toss_decision || null;
        this.syncMatchScoresFromLive(matchId);
        this.rebuildIndexes();
        this.saveSeed();
        return session;
    }
    revertMatchToUpcoming(matchId) {
        const match = this.matchesById.get(matchId);
        if (!match)
            return false;
        this.liveSessions = this.liveSessions.filter((s) => s.match_id !== matchId);
        this.liveDeliveries = this.liveDeliveries.filter((d) => d.match_id !== matchId);
        this.matchStats = this.matchStats.filter((s) => s.match_id !== matchId);
        this.matchExtras = this.matchExtras.filter((e) => e.match_id !== matchId);
        this.matchFow = this.matchFow.filter((f) => f.match_id !== matchId);
        this.matchCommentaries = this.matchCommentaries.filter((c) => c.match_id !== matchId);
        match.status = 'upcoming';
        match.rcb_score = null;
        match.rcb_overs = null;
        match.rcb_extras = null;
        match.opponent_score = null;
        match.opponent_overs = null;
        match.opponent_extras = null;
        match.result_text = null;
        match.won = null;
        match.toss_winner_id = null;
        match.toss_elected = null;
        match.winner_team_id = null;
        match.player_of_match_id = null;
        match.updated_at = new Date().toISOString().slice(0, 19).replace('T', ' ');
        this.rebuildIndexes();
        this.saveSeed();
        return true;
    }
    updateLivePlayers(matchId, input) {
        const session = this.liveSessions.find((s) => s.match_id === matchId);
        if (!session)
            return { ok: false, message: 'Live session not found.' };
        const striker = input.striker_id ? Number(input.striker_id) : null;
        const nonStriker = input.non_striker_id ? Number(input.non_striker_id) : null;
        const bowler = input.bowler_id ? Number(input.bowler_id) : null;
        const battingSide = session.batting_side === 'opponent' ? 'opponent' : 'rcb';
        const bowlingSide = battingSide === 'rcb' ? 'opponent' : 'rcb';
        const battingSquad = this.getMatchSidePlayers(matchId, battingSide, true);
        const bowlingSquad = this.getMatchSidePlayers(matchId, bowlingSide, true);
        const battingSquadIds = new Set(battingSquad.map((p) => p.id));
        const bowlingSquadIds = new Set(bowlingSquad.map((p) => p.id));
        if ((striker || nonStriker) && battingSquad.length === 0) {
            return { ok: false, message: 'No squad is selected for the batting team. Please select the squad first.' };
        }
        if (bowler && bowlingSquad.length === 0) {
            return { ok: false, message: 'No squad is selected for the bowling team. Please select the squad first.' };
        }
        if ((striker && !battingSquadIds.has(striker)) || (nonStriker && !battingSquadIds.has(nonStriker))) {
            return { ok: false, message: 'Selected batters must belong to the match squad.' };
        }
        if (bowler && !bowlingSquadIds.has(bowler)) {
            return { ok: false, message: 'Selected bowler must belong to the match squad.' };
        }
        if (striker && nonStriker && striker === nonStriker) {
            return { ok: false, message: 'Striker and non-striker must be different players.' };
        }
        const totals = this.computeLiveInningsTotals(matchId, session.innings_number);
        if (bowler && totals.previousOverBowlerId && bowler === totals.previousOverBowlerId) {
            return { ok: false, message: 'The same bowler cannot bowl consecutive overs.' };
        }
        session.striker_id = striker;
        session.non_striker_id = nonStriker;
        session.bowler_id = bowler;
        session.version = (session.version ?? 0) + 1;
        this.rebuildIndexes();
        this.saveSeed();
        return { ok: true };
    }
    swapLiveStrike(matchId) {
        const session = this.liveSessions.find((s) => s.match_id === matchId);
        if (!session)
            return { ok: false, message: 'Live session not found.' };
        const tmp = session.striker_id;
        session.striker_id = session.non_striker_id;
        session.non_striker_id = tmp;
        session.version = (session.version ?? 0) + 1;
        this.rebuildIndexes();
        this.saveSeed();
        return { ok: true };
    }
    recordLiveDelivery(matchId, input) {
        const session = this.liveSessions.find((s) => s.match_id === matchId);
        if (!session)
            return { ok: false, message: 'Live session not found.' };
        if (session.status !== 'live') {
            return { ok: false, message: 'The current innings is not active.' };
        }
        if (!session.striker_id || !session.non_striker_id || !session.bowler_id) {
            return { ok: false, message: 'Select both batters and a bowler before recording a delivery.' };
        }
        if (session.striker_id === session.non_striker_id) {
            return { ok: false, message: 'Striker and non-striker must be different players.' };
        }
        const preTotals = this.computeLiveInningsTotals(matchId, session.innings_number);
        if (preTotals.previousOverBowlerId && session.bowler_id === preTotals.previousOverBowlerId) {
            return { ok: false, message: 'Select the next bowler for the new over.' };
        }
        const rawRuns = Math.max(0, Math.min(20, Number(input.runs) || 0));
        const extraType = ['wide', 'no_ball', 'bye', 'leg_bye'].includes(String(input.extra_type || ''))
            ? String(input.extra_type)
            : null;
        let batterRuns = 0;
        let extraRuns = 0;
        let legalBall = 1;
        if (extraType === 'wide') {
            extraRuns = 1 + rawRuns;
            legalBall = 0;
        }
        else if (extraType === 'no_ball') {
            extraRuns = 1;
            batterRuns = rawRuns;
            legalBall = 0;
        }
        else if (extraType === 'bye' || extraType === 'leg_bye') {
            extraRuns = rawRuns;
            legalBall = 1;
        }
        else {
            batterRuns = rawRuns;
            legalBall = 1;
        }
        const isWicket = Boolean(input.is_wicket);
        const validDismissals = ['bowled', 'caught', 'lbw', 'run_out', 'stumped', 'caught_and_bowled', 'hit_wicket'];
        let dismissalType = isWicket && validDismissals.includes(String(input.dismissal_type || ''))
            ? String(input.dismissal_type)
            : null;
        if (isWicket && !dismissalType) {
            dismissalType = 'bowled';
        }
        let fielderId = input.fielder_id ? Number(input.fielder_id) : null;
        if (isWicket && dismissalType === 'caught_and_bowled') {
            fielderId = session.bowler_id;
        }
        if (isWicket && ['caught', 'run_out', 'stumped'].includes(dismissalType || '') && !fielderId) {
            return { ok: false, message: 'Select the fielder for this dismissal.' };
        }
        let dismissedPlayerId = null;
        if (isWicket) {
            const requestedDismissed = input.dismissed_player_id ? Number(input.dismissed_player_id) : session.striker_id;
            dismissedPlayerId =
                dismissalType === 'run_out' &&
                    (requestedDismissed === session.striker_id || requestedDismissed === session.non_striker_id)
                    ? requestedDismissed
                    : session.striker_id;
        }
        const maxId = this.liveDeliveries.reduce((m, d) => Math.max(m, d.id), 0);
        const innDels = this.liveDeliveries.filter((d) => d.match_id === matchId && d.innings_number === session.innings_number);
        const nextSeq = innDels.reduce((m, d) => Math.max(m, d.sequence), 0) + 1;
        const delivery = {
            id: maxId + 1,
            match_id: matchId,
            innings_number: session.innings_number,
            sequence: nextSeq,
            batting_side: session.batting_side === 'opponent' ? 'opponent' : 'rcb',
            striker_id: session.striker_id,
            non_striker_id: session.non_striker_id,
            bowler_id: session.bowler_id,
            batter_runs: batterRuns,
            extra_type: extraType,
            extra_runs: extraRuns,
            is_wicket: isWicket ? 1 : 0,
            dismissal_type: dismissalType,
            dismissed_player_id: dismissedPlayerId,
            fielder_id: fielderId,
            legal_ball: legalBall,
            commentary: input.commentary ? String(input.commentary).trim() || null : null,
        };
        this.liveDeliveries.push(delivery);
        // Strike rotation for odd ran runs
        const ranRuns = extraType === 'wide'
            ? Math.max(0, extraRuns - 1)
            : extraType === 'bye' || extraType === 'leg_bye'
                ? extraRuns
                : batterRuns;
        let strikerId = session.striker_id;
        let nonStrikerId = session.non_striker_id;
        let bowlerId = session.bowler_id;
        if (ranRuns % 2 === 1) {
            const tmp = strikerId;
            strikerId = nonStrikerId;
            nonStrikerId = tmp;
        }
        if (isWicket && dismissedPlayerId) {
            if (dismissedPlayerId === strikerId)
                strikerId = null;
            else if (dismissedPlayerId === nonStrikerId)
                nonStrikerId = null;
        }
        const postTotals = this.computeLiveInningsTotals(matchId, session.innings_number);
        // End of over swaps crease and clears bowler
        if (legalBall === 1 && postTotals.legalBalls > 0 && postTotals.legalBalls % 6 === 0) {
            const tmp = strikerId;
            strikerId = nonStrikerId;
            nonStrikerId = tmp;
            bowlerId = null;
        }
        session.striker_id = strikerId;
        session.non_striker_id = nonStrikerId;
        session.bowler_id = bowlerId;
        const allOut = postTotals.wickets >= 10;
        const oversDone = postTotals.legalBalls >= session.max_overs * 6;
        const targetChased = session.innings_number === 2 && session.target != null && postTotals.runs >= session.target;
        if (session.innings_number === 1 && (allOut || oversDone)) {
            session.status = 'innings_break';
            session.completion_reason = allOut ? 'all_out' : 'overs';
            session.striker_id = null;
            session.non_striker_id = null;
            session.bowler_id = null;
        }
        else if (session.innings_number === 2 && (targetChased || allOut || oversDone)) {
            session.status = 'innings_break';
            session.completion_reason = targetChased ? 'target' : allOut ? 'all_out' : 'overs';
        }
        session.version = (session.version ?? 0) + 1;
        this.syncMatchScoresFromLive(matchId);
        this.rebuildIndexes();
        this.saveSeed();
        return { ok: true };
    }
    undoLiveDelivery(matchId) {
        const session = this.liveSessions.find((s) => s.match_id === matchId);
        if (!session)
            return { ok: false, message: 'Live session not found.' };
        const innDels = this.liveDeliveries
            .filter((d) => d.match_id === matchId && d.innings_number === session.innings_number)
            .sort((a, b) => a.sequence - b.sequence || a.id - b.id);
        const last = innDels[innDels.length - 1];
        if (!last) {
            return { ok: false, message: 'No deliveries to undo in this innings.' };
        }
        this.liveDeliveries = this.liveDeliveries.filter((d) => d.id !== last.id);
        session.status = 'live';
        session.completion_reason = null;
        session.completed_at = null;
        session.striker_id = last.striker_id;
        session.non_striker_id = last.non_striker_id;
        session.bowler_id = last.bowler_id;
        session.version = (session.version ?? 0) + 1;
        const match = this.matchesById.get(matchId);
        if (match && match.status === 'completed') {
            match.status = 'live';
        }
        this.syncMatchScoresFromLive(matchId);
        this.rebuildIndexes();
        this.saveSeed();
        return { ok: true };
    }
    startSecondInnings(matchId, input) {
        const session = this.liveSessions.find((s) => s.match_id === matchId);
        if (!session)
            return { ok: false, message: 'Live session not found.' };
        const inn1 = this.computeLiveInningsTotals(matchId, 1);
        const secondSide = session.first_innings_side === 'opponent' ? 'rcb' : 'opponent';
        if (input?.max_overs && Number(input.max_overs) > 0) {
            session.max_overs = Math.max(1, Math.min(99, Number(input.max_overs)));
        }
        session.innings_number = 2;
        session.batting_side = secondSide;
        session.target = inn1.runs + 1;
        session.status = 'live';
        session.completion_reason = null;
        session.striker_id = null;
        session.non_striker_id = null;
        session.bowler_id = null;
        session.version = (session.version ?? 0) + 1;
        this.syncMatchScoresFromLive(matchId);
        this.rebuildIndexes();
        this.saveSeed();
        return { ok: true };
    }
    updateLiveToss(matchId, input) {
        const match = this.matchesById.get(matchId);
        const session = this.liveSessions.find((s) => s.match_id === matchId);
        if (!match || !session)
            return { ok: false, message: 'Live session not found.' };
        session.toss_winner_id = input.toss_winner_id ?? null;
        session.toss_decision = input.toss_decision || null;
        if (input.max_overs && Number(input.max_overs) > 0) {
            session.max_overs = Math.max(1, Math.min(99, Number(input.max_overs)));
        }
        const deliveries = this.liveDeliveries.filter((d) => d.match_id === matchId);
        if (deliveries.length === 0 &&
            session.innings_number === 1 &&
            session.toss_winner_id &&
            (session.toss_decision === 'bat' || session.toss_decision === 'bowl')) {
            const rcbId = this.rcbTeam?.id ?? 1;
            const rcbWon = session.toss_winner_id === rcbId;
            const nextFirstSide = session.toss_decision === 'bat' ? (rcbWon ? 'rcb' : 'opponent') : rcbWon ? 'opponent' : 'rcb';
            if (session.first_innings_side !== nextFirstSide) {
                session.first_innings_side = nextFirstSide;
                session.batting_side = nextFirstSide;
                session.striker_id = null;
                session.non_striker_id = null;
                session.bowler_id = null;
            }
            match.first_team_side = nextFirstSide;
        }
        session.version = (session.version ?? 0) + 1;
        match.toss_winner_id = session.toss_winner_id;
        match.toss_elected = session.toss_decision;
        match.updated_at = new Date().toISOString().slice(0, 19).replace('T', ' ');
        this.rebuildIndexes();
        this.saveSeed();
        return { ok: true };
    }
    saveLiveNote(matchId, note) {
        const session = this.liveSessions.find((s) => s.match_id === matchId);
        if (!session)
            return { ok: false, message: 'Live session not found.' };
        session.note = note ? String(note).trim() || null : null;
        session.version = (session.version ?? 0) + 1;
        this.rebuildIndexes();
        this.saveSeed();
        return { ok: true };
    }
    finishLiveMatch(matchId, input) {
        const match = this.matchesById.get(matchId);
        const session = this.liveSessions.find((s) => s.match_id === matchId);
        if (!match || !session)
            return { ok: false, message: 'Live session not found.' };
        const now = new Date().toISOString().slice(0, 19).replace('T', ' ');
        const rcbId = this.rcbTeam?.id ?? 1;
        const oppId = match.opponent_team_id ?? null;
        const pomId = input.player_of_match_id ? Number(input.player_of_match_id) : null;
        if (pomId && (input.winner_side === 'rcb' || input.winner_side === 'opponent')) {
            const pomPlayer = this.playersById.get(pomId);
            const winningTeamId = input.winner_side === 'rcb' ? rcbId : oppId;
            if (pomPlayer && winningTeamId && pomPlayer.team_id !== winningTeamId) {
                return { ok: false, message: 'Player of the match must belong to the winning team.' };
            }
        }
        session.status = 'completed';
        session.completion_reason = session.completion_reason || 'manual';
        session.completed_at = now;
        session.version = (session.version ?? 0) + 1;
        match.status = 'completed';
        match.won = input.winner_side === 'rcb' ? 1 : input.winner_side === 'opponent' ? 0 : null;
        match.winner_team_id = input.winner_side === 'rcb' ? rcbId : input.winner_side === 'opponent' ? oppId : null;
        match.player_of_match_id = pomId;
        match.result_text = input.result_text ? String(input.result_text).trim() || null : match.result_text;
        this.syncMatchScoresFromLive(matchId);
        this.rebuildIndexes();
        this.saveSeed();
        return { ok: true };
    }
    // ===== Full Scoreboard Admin Persistence =====
    saveScoreboardSide(matchId, side, input) {
        const match = this.matchesById.get(matchId);
        if (!match)
            return undefined;
        const totalExtras = input.byes + input.leg_byes + input.wides + input.no_balls;
        const scoreStr = `${input.runs}-${input.wickets}`;
        const oversStr = input.overs ? input.overs.trim() : null;
        if (side === 'rcb') {
            match.rcb_score = scoreStr;
            match.rcb_overs = oversStr;
            match.rcb_extras = totalExtras;
        }
        else {
            match.opponent_score = scoreStr;
            match.opponent_overs = oversStr;
            match.opponent_extras = totalExtras;
        }
        match.updated_at = new Date().toISOString().slice(0, 19).replace('T', ' ');
        // Replace batting + bowling stats for this side
        this.matchStats = this.matchStats.filter((s) => !(s.match_id === matchId && s.side === side));
        let maxStatId = this.matchStats.reduce((m, s) => Math.max(m, s.id), 0);
        input.batting.forEach((b, idx) => {
            if (!b.player_id)
                return;
            const p = this.playersById.get(b.player_id);
            this.matchStats.push({
                id: ++maxStatId,
                match_id: matchId,
                player_id: b.player_id,
                fielder_id: b.fielder_id || null,
                bowler_id: b.bowler_id || null,
                side,
                stat_type: 'batting',
                name: p?.name ?? '',
                sort_order: idx + 1,
                runs: b.runs,
                balls: b.balls,
                fours: b.fours,
                sixes: b.sixes,
                dismissal: b.dismissal || 'not out',
                overs: null,
                maidens: null,
                wickets: null,
                wides: null,
                noballs: null,
            });
        });
        input.bowling.forEach((bw, idx) => {
            if (!bw.player_id)
                return;
            const p = this.playersById.get(bw.player_id);
            this.matchStats.push({
                id: ++maxStatId,
                match_id: matchId,
                player_id: bw.player_id,
                fielder_id: null,
                bowler_id: null,
                side,
                stat_type: 'bowling',
                name: p?.name ?? '',
                sort_order: idx + 1,
                runs: bw.runs,
                balls: null,
                fours: null,
                sixes: null,
                dismissal: null,
                overs: bw.overs || '0',
                maidens: bw.maidens,
                wickets: bw.wickets,
                wides: bw.wides,
                noballs: bw.noballs,
            });
        });
        // Replace extras for this side
        this.matchExtras = this.matchExtras.filter((e) => !(e.match_id === matchId && e.side === side));
        const maxExId = this.matchExtras.reduce((m, e) => Math.max(m, e.id), 0);
        this.matchExtras.push({
            id: maxExId + 1,
            match_id: matchId,
            side,
            byes: input.byes,
            leg_byes: input.leg_byes,
            wides: input.wides,
            no_balls: input.no_balls,
            total: totalExtras,
        });
        // Replace FOW for this side
        this.matchFow = this.matchFow.filter((f) => !(f.match_id === matchId && f.side === side));
        let maxFowId = this.matchFow.reduce((m, f) => Math.max(m, f.id), 0);
        input.fow.forEach((f, idx) => {
            if (!f.player_id && !f.score && !f.over)
                return;
            const p = f.player_id ? this.playersById.get(f.player_id) : undefined;
            this.matchFow.push({
                id: ++maxFowId,
                match_id: matchId,
                side,
                player_id: f.player_id || null,
                name: p?.name ?? '',
                score: f.score || '0',
                wicket_no: f.wicket_no || String(idx + 1),
                over: f.over || '0.0',
                sort_order: idx + 1,
            });
        });
        // Replace Commentary for this side
        this.matchCommentaries = this.matchCommentaries.filter((c) => !(c.match_id === matchId && c.side === side));
        let maxCommId = this.matchCommentaries.reduce((m, c) => Math.max(m, c.id), 0);
        input.commentary.forEach((c, idx) => {
            if (!c.over_number && !c.score_at && !c.ball_per_run && !c.description)
                return;
            this.matchCommentaries.push({
                id: ++maxCommId,
                match_id: matchId,
                side,
                over_number: c.over_number || '',
                score_at: c.score_at || '',
                ball_number: c.ball_number || '',
                ball_per_run: c.ball_per_run || '',
                description: c.description || '',
                sort_order: idx + 1,
            });
        });
        this.rebuildIndexes();
        this.saveSeed();
        return match;
    }
    saveScoreboardSummary(matchId, input) {
        const match = this.matchesById.get(matchId);
        if (!match)
            return undefined;
        const rcbId = this.rcbTeam?.id ?? 1;
        match.toss_winner_id = input.toss_winner_id ?? null;
        match.toss_elected = input.toss_elected || null;
        match.winner_team_id = input.winner_team_id ?? null;
        if (input.winner_team_id) {
            match.won = input.winner_team_id === rcbId ? 1 : 0;
        }
        else {
            match.won = null;
        }
        match.player_of_match_id = input.player_of_match_id ?? null;
        if (input.status)
            match.status = input.status;
        match.result_text = input.result_text ? input.result_text.trim() || null : null;
        if (input.first_team_side === 'opponent' || input.first_team_side === 'rcb') {
            match.first_team_side = input.first_team_side;
        }
        match.updated_at = new Date().toISOString().slice(0, 19).replace('T', ' ');
        this.rebuildIndexes();
        this.saveSeed();
        return match;
    }
}
export const store = new MemoryStore();
export { normalizeAssetPath, normalizeBool };
