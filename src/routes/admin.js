import fs from 'node:fs';
import path from 'node:path';
import crypto from 'node:crypto';
import { Router } from 'express';
import multer from 'multer';
import { normalizeAssetPath, normalizeBool, store } from '../store.js';
import { buildLiveSnapshot, paginate } from '../services/cricket.js';
import { buildUpdatedSqlDump, writeUpdatedSqlFile } from '../sqlExport.js';
import { calcAge, t } from '../i18n.js';
import { getVisitorCounts } from '../visitor-tracker.js';
import { getSession, hashPassword, requireAuth, SESSION_COOKIE_NAME } from '../auth.js';
function makeImageUpload(subdir, defaultPrefix, maxMb = 5) {
    const targetDir = path.resolve(process.cwd(), 'public', 'images', subdir);
    return multer({
        storage: multer.diskStorage({
            destination: (_req, _file, cb) => {
                try {
                    fs.mkdirSync(targetDir, { recursive: true });
                    cb(null, targetDir);
                }
                catch (err) {
                    cb(err, targetDir);
                }
            },
            filename: (_req, file, cb) => {
                const ext = path.extname(file.originalname || '').toLowerCase() || '.png';
                const prefix = file.fieldname === 'favIcon' ? 'favicon' : defaultPrefix;
                const rand = crypto.randomBytes(3).toString('hex');
                cb(null, `${prefix}-${Date.now()}-${rand}${ext}`);
            },
        }),
        limits: { fileSize: maxMb * 1024 * 1024 },
        fileFilter: (_req, file, cb) => {
            if (/^image\//i.test(file.mimetype))
                cb(null, true);
            else
                cb(new Error('Only image files are allowed.'));
        },
    });
}
const settingsUpload = makeImageUpload('settings', 'logo', 4);
const aboutUpload = makeImageUpload('about', 'about', 5);
const newsUpload = makeImageUpload('news', 'news', 5);
const playerUpload = makeImageUpload('players', 'player', 5);
const avatarUpload = makeImageUpload('avatars', 'user-profile', 4);
const applicationUploadDir = path.resolve(process.cwd(), 'public', 'uploads', 'applications');
const applicationUpload = multer({
    storage: multer.diskStorage({
        destination: (_req, _file, cb) => {
            try {
                fs.mkdirSync(applicationUploadDir, { recursive: true });
                cb(null, applicationUploadDir);
            }
            catch (err) {
                cb(err, applicationUploadDir);
            }
        },
        filename: (_req, file, cb) => {
            const ext = path.extname(file.originalname || '').toLowerCase() || '.jpg';
            cb(null, `application_${Date.now()}_${crypto.randomBytes(3).toString('hex')}${ext}`);
        },
    }),
    limits: { fileSize: 4 * 1024 * 1024 },
    fileFilter: (_req, file, cb) => {
        if (/^image\//i.test(file.mimetype))
            cb(null, true);
        else
            cb(new Error('Only image files are allowed.'));
    },
});
const RESERVED_SITE_SETTING_KEYS = new Set([
    'site_name',
    'site_email',
    'site_logo',
    'site_favicon',
    'site_address',
    'site_address_bn',
    'site_phone',
    'social_facebook',
    'social_twitter',
    'social_youtube',
    'social_instagram',
    'social_linkedin',
    'contact_location',
    'contact_location_bn',
    'contact_phone',
    'contact_email',
    'contact_whatsapp',
    'about_who_text',
    'about_who_text_bn',
    'about_believe_text',
    'about_believe_text_bn',
    'about_mission_text',
    'about_mission_text_bn',
    'about_vision_text',
    'about_vision_text_bn',
    'about_home_text',
    'about_home_text_bn',
    'about_since',
    'about_image',
    'about_custom_sections',
]);
const router = Router();
function readAdminFlash(req, res) {
    const raw = req.cookies?.rcb_admin_flash;
    if (!raw)
        return {};
    res.clearCookie('rcb_admin_flash');
    try {
        return JSON.parse(String(raw));
    }
    catch {
        return {};
    }
}
function setAdminFlash(res, flash) {
    res.cookie('rcb_admin_flash', JSON.stringify(flash), {
        httpOnly: true,
        sameSite: 'lax',
        maxAge: 60_000,
    });
}
function parseIdArray(raw) {
    if (!raw)
        return [];
    const arr = Array.isArray(raw) ? raw : [raw];
    return arr.map((v) => Number(v)).filter((n) => Number.isFinite(n) && n > 0);
}
function parseLimit(raw, fallback = 10) {
    const n = Number(raw);
    return [10, 25, 50, 100].includes(n) ? n : fallback;
}
function sortTournamentsNewestFirst(a, b) {
    const ca = String(a.created_at ?? '');
    const cb = String(b.created_at ?? '');
    if (ca !== cb)
        return cb.localeCompare(ca);
    return b.id - a.id;
}
function csvEscape(v) {
    const s = String(v ?? '');
    if (/[",\n\r]/.test(s))
        return `"${s.replace(/"/g, '""')}"`;
    return s;
}
function buildPlayerFormData(req) {
    const body = req.body ?? {};
    const name = String(body.name ?? '').trim();
    return {
        name,
        phone: normalizeBangladeshPhone(body.phone),
        email: body.email ? String(body.email).trim() : null,
        name_bn: body.name_bn ? String(body.name_bn).trim() : null,
        team_id: body.team_id ? Number(body.team_id) : null,
        role_icon_id: body.role_icon_id ? Number(body.role_icon_id) : null,
        role: body.role ? String(body.role) : 'Batsman',
        jersey_number: body.jersey_number ? Number(body.jersey_number) : null,
        jersey_size: body.jersey_size ? String(body.jersey_size) : null,
        batting_style: body.batting_style ? String(body.batting_style) : null,
        bowling_style: body.bowling_style ? String(body.bowling_style) : null,
        date_of_birth: body.date_of_birth ? String(body.date_of_birth) : null,
        nationality: body.nationality ? String(body.nationality).trim() : 'Bangladesh',
        debut: body.debut ? String(body.debut) : null,
        player_tag: body.player_tag ? String(body.player_tag).trim() : null,
        district_id: body.district_id ? Number(body.district_id) : null,
        thana_id: body.thana_id ? Number(body.thana_id) : null,
        village: body.village ? String(body.village).trim() : null,
        post_office: body.post_office ? String(body.post_office).trim() : null,
        religion: body.religion ? String(body.religion) : null,
        blood_group: body.blood_group ? String(body.blood_group) : null,
        height: body.height ? String(body.height).trim() : null,
        facebook_id: body.facebook_id ? String(body.facebook_id).trim() : null,
        bio: body.bio ? String(body.bio) : null,
        bio_bn: body.bio_bn ? String(body.bio_bn) : null,
        status: body.status === '1' || body.status === 'on' ? 1 : 0,
        frontend_show: body.frontend_show === '1' || body.frontend_show === 'on' ? 1 : 0,
    };
}
function normalizeBangladeshPhone(raw) {
    let digits = String(raw ?? '').replace(/\D+/g, '');
    if (digits.startsWith('88') && digits.length === 13)
        digits = digits.slice(2);
    return digits ? `+88${digits}` : null;
}
function buildApplicationFormData(req) {
    const body = req.body ?? {};
    const sameAsPresent = body.same_as_present === '1' || body.same_as_present === 'on';
    const presentDistrictId = Number(body.present_district_id || 0) || null;
    const presentThanaId = Number(body.present_thana_id || 0) || null;
    const permanentDistrictId = Number(body.permanent_district_id || 0) || null;
    const permanentThanaId = Number(body.permanent_thana_id || 0) || null;
    const dob = String(body.dob ?? '').trim();
    return {
        name: String(body.name ?? '').trim(),
        phone: String(body.phone ?? '').trim(),
        email: body.email ? String(body.email).trim() : null,
        age: dob ? calcAge(dob) : null,
        dob: dob || null,
        preferred_role: body.preferred_role ? normalizePlayerRole(String(body.preferred_role)) : null,
        jersey_size: body.jersey_size ? String(body.jersey_size) : null,
        batting_style: body.batting_style ? String(body.batting_style) : null,
        bowling_style: body.bowling_style ? String(body.bowling_style) : null,
        message: body.message ? String(body.message).trim() : null,
        present_village: body.present_village ? String(body.present_village).trim() : null,
        present_district_id: presentDistrictId,
        present_thana_id: presentThanaId,
        present_post_office: body.present_post_office ? String(body.present_post_office).trim() : null,
        permanent_village: sameAsPresent
            ? (body.present_village ? String(body.present_village).trim() : null)
            : (body.permanent_village ? String(body.permanent_village).trim() : null),
        permanent_district_id: sameAsPresent ? presentDistrictId : permanentDistrictId,
        permanent_thana_id: sameAsPresent ? presentThanaId : permanentThanaId,
        permanent_post_office: sameAsPresent
            ? (body.present_post_office ? String(body.present_post_office).trim() : null)
            : (body.permanent_post_office ? String(body.permanent_post_office).trim() : null),
        nationality: body.nationality ? String(body.nationality) : null,
        religion: body.religion ? String(body.religion) : null,
        blood_group: body.blood_group ? String(body.blood_group) : null,
        height: body.height ? String(body.height).trim() : null,
        facebook_id: body.facebook_id ? String(body.facebook_id).trim() : null,
    };
}
function normalizePlayerRole(role) {
    const normalized = role.trim().toLowerCase().replace(/\s+/g, '-');
    if (normalized === 'all-rounder')
        return 'All-rounder';
    if (normalized === 'wicketkeeper' || normalized === 'wicket-keeper')
        return 'Wicketkeeper';
    if (normalized === 'bowler')
        return 'Bowler';
    return 'Batsman';
}
// Shared admin template locals
router.use((req, res, next) => {
    const sessionId = req.cookies?.[SESSION_COOKIE_NAME];
    const session = sessionId ? getSession(sessionId) : null;
    const sessionUser = session ? store.usersById.get(session.userId) : undefined;
    const primaryUser = sessionUser ?? store.users.find((u) => u.id === 1) ?? store.users[0];
    const primaryRole = primaryUser ? store.getUserRole(primaryUser) : undefined;
    res.locals.adminUser = primaryUser
        ? {
            name: primaryUser.name,
            role: primaryRole?.name ?? 'Super Admin',
            avatar: store.getUserAvatarUrl(primaryUser),
            isSuperAdmin: primaryUser.role_id === 1 || (primaryRole?.name ?? '').toLowerCase() === 'super admin',
        }
        : {
            name: 'Super Admin',
            role: 'Super Admin',
            avatar: null,
            isSuperAdmin: true,
        };
    const visitorCounts = getVisitorCounts();
    res.locals.visitorsToday = visitorCounts.today;
    res.locals.visitorsTotal = visitorCounts.total;
    res.locals.hasLiveMatch = store.matches.some((m) => m.status === 'live');
    res.locals.applicationsCount = store.playerApplications.length;
    res.locals.flash = req.method === 'GET' ? readAdminFlash(req, res) : {};
    next();
});
// ========================
// AUTH & DASHBOARD
// Login/logout/session routes are handled by routes/admin-auth.ts
// (mounted before this router in server.ts). Everything below requires login.
// ========================
router.use(requireAuth);
router.get(['/', '/dashboard'], (_req, res) => {
    const stats = {
        completed: store.matches.filter((m) => m.status === 'completed').length,
        upcoming: store.matches.filter((m) => m.status === 'upcoming').length,
        live: store.matches.filter((m) => m.status === 'live').length,
        abandoned: store.matches.filter((m) => m.status === 'abandoned').length,
        total: store.matches.length,
    };
    const recentMatches = [...store.matches]
        .sort((a, b) => String(b.match_date ?? '').localeCompare(String(a.match_date ?? '')) || b.id - a.id)
        .slice(0, 6)
        .map((match) => {
        const oppTeam = store.getMatchOpponentTeam(match);
        return {
            match,
            oppName: store.getDisplayOpponentName(match, 'en'),
            oppLogo: store.getOpponentLogoUrl(match),
            oppSlug: oppTeam?.slug || null,
        };
    });
    const recentNews = [...store.newsPosts]
        .sort((a, b) => String(b.published_at ?? '').localeCompare(String(a.published_at ?? '')) || b.id - a.id)
        .slice(0, 4);
    const recentPlayers = [...store.players]
        .sort((a, b) => String(b.created_at ?? '').localeCompare(String(a.created_at ?? '')) || b.id - a.id)
        .slice(0, 4);
    res.render('backend/dashboard', {
        playersCount: store.players.length,
        teamsCount: store.teams.length,
        matchesCount: store.matches.length,
        newsCount: store.newsPosts.length,
        stats,
        recentMatches,
        recentNews,
        recentPlayers,
    });
});
// ========================
// STATUS TOGGLE (JSON AJAX)
// ========================
router.post('/status/:resource/:id', (req, res) => {
    const resource = String(req.params.resource || '');
    const id = Number(req.params.id);
    const result = store.toggleStatus(resource, id);
    if (!result.success) {
        res.status(404).json({ success: false, message: result.message });
        return;
    }
    res.json(result);
});
// ========================
// TOURNAMENTS (newest created first, 10 per page default)
// ========================
router.get('/tournaments', (req, res) => {
    const filterSearch = String(req.query.search ?? req.query.q ?? '').trim();
    const filterStatus = String(req.query.status ?? '').trim();
    const filterLimit = parseLimit(req.query.limit, 10);
    const qLower = filterSearch.toLowerCase();
    const sorted = [...store.tournaments]
        .filter((tr) => {
        if (filterStatus === '1' && !normalizeBool(tr.is_active))
            return false;
        if (filterStatus === '0' && normalizeBool(tr.is_active))
            return false;
        if (!qLower)
            return true;
        return (tr.name.toLowerCase().includes(qLower) ||
            String(tr.name_bn ?? '').toLowerCase().includes(qLower) ||
            String(tr.season ?? '').toLowerCase().includes(qLower));
    })
        .sort(sortTournamentsNewestFirst);
    const tournaments = paginate(sorted, req.query.page, filterLimit, '/admin/tournaments', req.query);
    res.render('backend/tournaments/index', {
        tournaments,
        filterLimit,
        filterStatus,
        filterSearch,
    });
});
router.get('/tournaments/create', (_req, res) => {
    const teams = [...store.teams].sort((a, b) => a.name.localeCompare(b.name));
    res.render('backend/tournaments/form', {
        tournament: null,
        teams,
        presetTeams: [],
    });
});
router.post('/tournaments', (req, res) => {
    const name = String(req.body?.name ?? '').trim();
    const phoneDigits = String(req.body?.phone ?? '').replace(/\D+/g, '').replace(/^88(?=\d{11}$)/, '');
    if (phoneDigits && !/^01\d{9}$/.test(phoneDigits)) {
        setAdminFlash(res, { error: 'Enter a valid 11-digit Bangladesh mobile number.' });
        res.redirect(303, '/admin/players/create');
        return;
    }
    if (!name) {
        setAdminFlash(res, { error: 'Tournament name is required.' });
        res.redirect(303, '/admin/tournaments/create');
        return;
    }
    const created = store.createTournament({
        name,
        name_bn: req.body?.name_bn ? String(req.body.name_bn) : null,
        sort_order: Number(req.body?.sort_order ?? 0),
        is_active: req.body?.is_active === '1' || req.body?.is_active === 'on' || req.body?.is_active === true,
    });
    const teamIds = parseIdArray(req.body?.team_ids ?? req.body?.['team_ids[]']);
    store.syncTournamentTeams(created.id, teamIds);
    setAdminFlash(res, { success: `Tournament "${created.name}" created.` });
    res.redirect(303, '/admin/tournaments');
});
router.get('/tournaments/:id/edit', (req, res) => {
    const tournament = store.tournamentsById.get(Number(req.params.id));
    if (!tournament) {
        setAdminFlash(res, { error: 'Tournament not found.' });
        res.redirect('/admin/tournaments');
        return;
    }
    const teams = [...store.teams].sort((a, b) => a.name.localeCompare(b.name));
    const presetTeams = store.getTournamentTeams(tournament.id);
    res.render('backend/tournaments/form', {
        tournament,
        teams,
        presetTeams,
    });
});
router.post('/tournaments/:id', (req, res) => {
    const id = Number(req.params.id);
    const updated = store.updateTournament(id, {
        name: req.body?.name ? String(req.body.name) : undefined,
        name_bn: req.body?.name_bn !== undefined ? String(req.body.name_bn) : undefined,
        sort_order: req.body?.sort_order !== undefined ? Number(req.body.sort_order) : undefined,
        is_active: req.body?.is_active === '1' || req.body?.is_active === 'on',
    });
    if (!updated) {
        setAdminFlash(res, { error: 'Tournament not found.' });
        res.redirect(303, '/admin/tournaments');
        return;
    }
    const teamIds = parseIdArray(req.body?.team_ids ?? req.body?.['team_ids[]']);
    store.syncTournamentTeams(id, teamIds);
    setAdminFlash(res, { success: `Tournament "${updated.name}" updated.` });
    res.redirect(303, '/admin/tournaments');
});
router.post('/tournaments/:id/delete', (req, res) => {
    const ok = store.deleteTournament(Number(req.params.id));
    setAdminFlash(res, ok ? { success: 'Tournament deleted.' } : { error: 'Tournament not found.' });
    res.redirect(303, '/admin/tournaments');
});
// ========================
// MATCHES
// ========================
function filterMatchesList(query) {
    const filterSearch = String(query.search ?? query.q ?? '').trim();
    const filterStatus = String(query.status ?? '').trim();
    const filterTournament = String(query.tournament ?? '').trim();
    const qLower = filterSearch.toLowerCase();
    return [...store.matches]
        .sort((a, b) => (b.match_number ?? 0) - (a.match_number ?? 0) || b.id - a.id)
        .filter((m) => {
        if (filterStatus && m.status !== filterStatus)
            return false;
        if (filterTournament && String(m.tournament_id ?? '') !== filterTournament)
            return false;
        if (!qLower)
            return true;
        return (String(m.match_name ?? '').toLowerCase().includes(qLower) ||
            String(m.opponent_name ?? '').toLowerCase().includes(qLower) ||
            String(m.venue ?? '').toLowerCase().includes(qLower) ||
            String(m.match_number ?? '').includes(qLower));
    });
}
router.get('/matches', (req, res) => {
    const filterSearch = String(req.query.search ?? req.query.q ?? '').trim();
    const filterStatus = String(req.query.status ?? '').trim();
    const filterTournament = String(req.query.tournament ?? '').trim();
    const filterLimit = parseLimit(req.query.limit, 10);
    const list = filterMatchesList(req.query).map((match) => {
        const oppTeam = store.getMatchOpponentTeam(match);
        return {
            match,
            oppName: store.getDisplayOpponentName(match, 'en'),
            oppSlug: oppTeam?.slug || null,
            firstSide: store.getFirstBattingSide(match),
        };
    });
    const matches = paginate(list, req.query.page, filterLimit, '/admin/matches', req.query);
    const tournaments = [...store.tournaments].sort(sortTournamentsNewestFirst);
    const exp = new URLSearchParams();
    if (filterSearch)
        exp.set('search', filterSearch);
    if (filterStatus)
        exp.set('status', filterStatus);
    if (filterTournament)
        exp.set('tournament', filterTournament);
    res.render('backend/matches/index', {
        matches,
        tournaments,
        filterLimit,
        filterStatus,
        filterTournament,
        filterSearch,
        exportQuery: exp.toString(),
    });
});
router.get('/matches/export', (req, res) => {
    const rows = filterMatchesList(req.query);
    const lines = [
        ['Match No', 'Match Name', 'Opponent', 'Venue', 'Date', 'Status', 'Result'].join(','),
        ...rows.map((m) => [m.match_number ?? '', m.match_name ?? '', m.opponent_name, m.venue ?? '', m.match_date ?? '', m.status, m.result_text ?? '']
            .map(csvEscape)
            .join(',')),
    ];
    res.setHeader('Content-Type', 'text/csv; charset=UTF-8');
    res.setHeader('Content-Disposition', 'attachment; filename="matches.csv"');
    res.send(lines.join('\n'));
});
function buildMatchFormLocals(match) {
    const rcbTeam = store.rcbTeam ?? store.teams[0] ?? null;
    const allTeams = [...store.teams]
        .sort((a, b) => a.name.localeCompare(b.name))
        .map((tm) => ({ id: tm.id, name: tm.name }));
    const tournaments = [...store.tournaments].sort(sortTournamentsNewestFirst);
    const tournamentTeams = {};
    for (const tr of tournaments) {
        tournamentTeams[String(tr.id)] = store.getTournamentTeams(tr.id).map((tm) => ({ id: tm.id, name: tm.name }));
    }
    let matchDateInput = new Date().toISOString().slice(0, 10);
    let matchTimeInput = '07:00';
    if (match?.match_date) {
        const mDate = String(match.match_date);
        matchDateInput = mDate.slice(0, 10);
        if (match.match_time) {
            matchTimeInput = String(match.match_time).slice(0, 5);
        }
        else if (mDate.length >= 16) {
            matchTimeInput = mDate.slice(11, 16);
        }
    }
    return {
        match,
        rcbTeam,
        allTeams,
        tournaments,
        tournamentTeams,
        matchDateInput,
        matchTimeInput,
    };
}
router.get('/matches/create', (_req, res) => {
    res.render('backend/matches/form', buildMatchFormLocals(null));
});
router.post('/matches', (req, res) => {
    const rcbId = store.rcbTeam?.id ?? 1;
    const tournamentId = Number(req.body?.tournament_id || 0);
    const team1Id = Number(req.body?.team_a_id || 0);
    const team2Id = Number(req.body?.team_b_id || 0);
    const matchDate = String(req.body?.match_date ?? '').trim();
    if (!tournamentId || !store.tournamentsById.has(tournamentId)) {
        setAdminFlash(res, { error: 'Please select a tournament first.' });
        res.redirect(303, '/admin/matches/create');
        return;
    }
    if (!team1Id || !team2Id || team1Id === team2Id) {
        setAdminFlash(res, { error: 'Please select two distinct teams for Team 1 and Team 2.' });
        res.redirect(303, '/admin/matches/create');
        return;
    }
    if (team1Id !== rcbId && team2Id !== rcbId) {
        setAdminFlash(res, { error: 'One of the two selected teams must be Real Challenger Boys.' });
        res.redirect(303, '/admin/matches/create');
        return;
    }
    if (!matchDate) {
        setAdminFlash(res, { error: 'Match date is required.' });
        res.redirect(303, '/admin/matches/create');
        return;
    }
    const created = store.createMatch({
        team_1_id: team1Id,
        team_2_id: team2Id,
        tournament_id: tournamentId,
        match_name: req.body?.match_name ? String(req.body.match_name) : null,
        venue: req.body?.venue ? String(req.body.venue) : null,
        match_date: matchDate,
        match_time: req.body?.match_time ? String(req.body.match_time) : null,
        status: req.body?.status ? String(req.body.status) : 'upcoming',
        match_info: req.body?.match_info ? String(req.body.match_info) : null,
    });
    setAdminFlash(res, {
        success: `Match #${created.match_number} created.`,
    });
    res.redirect(303, '/admin/matches');
});
router.get('/matches/:id/edit', (req, res) => {
    const match = store.matchesById.get(Number(req.params.id));
    if (!match) {
        setAdminFlash(res, { error: 'Match not found.' });
        res.redirect('/admin/matches');
        return;
    }
    res.render('backend/matches/form', buildMatchFormLocals(match));
});
router.post('/matches/:id', (req, res) => {
    const id = Number(req.params.id);
    const rcbId = store.rcbTeam?.id ?? 1;
    const tournamentId = Number(req.body?.tournament_id || 0);
    const team1Id = Number(req.body?.team_a_id || 0);
    const team2Id = Number(req.body?.team_b_id || 0);
    const matchDate = String(req.body?.match_date ?? '').trim();
    if (!tournamentId || !store.tournamentsById.has(tournamentId)) {
        setAdminFlash(res, { error: 'Please select a tournament first.' });
        res.redirect(303, `/admin/matches/${id}/edit`);
        return;
    }
    if (!team1Id || !team2Id || team1Id === team2Id || (team1Id !== rcbId && team2Id !== rcbId)) {
        setAdminFlash(res, { error: 'Please select Real Challenger Boys and a distinct opponent team.' });
        res.redirect(303, `/admin/matches/${id}/edit`);
        return;
    }
    const updated = store.updateMatch(id, {
        team_1_id: team1Id,
        team_2_id: team2Id,
        tournament_id: tournamentId,
        match_name: req.body?.match_name ? String(req.body.match_name) : null,
        venue: req.body?.venue ? String(req.body.venue) : null,
        match_date: matchDate,
        match_time: req.body?.match_time ? String(req.body.match_time) : null,
        status: req.body?.status ? String(req.body.status) : 'upcoming',
        match_info: req.body?.match_info ? String(req.body.match_info) : null,
    });
    if (!updated) {
        setAdminFlash(res, { error: 'Match not found.' });
    }
    else {
        setAdminFlash(res, { success: `Match #${updated.match_number ?? updated.id} updated.` });
    }
    res.redirect(303, '/admin/matches');
});
router.post('/matches/:id/delete', (req, res) => {
    const ok = store.deleteMatch(Number(req.params.id));
    setAdminFlash(res, ok ? { success: 'Match deleted.' } : { error: 'Match not found.' });
    res.redirect(303, '/admin/matches');
});
// ========================
// SQUADS
// ========================
router.get('/squads', (req, res) => {
    const filterSearch = String(req.query.search ?? req.query.q ?? '').trim();
    const filterStatus = String(req.query.status ?? '').trim();
    const filterLimit = parseLimit(req.query.limit, 10);
    const qLower = filterSearch.toLowerCase();
    const list = [...store.matches]
        .sort((a, b) => (b.match_number ?? 0) - (a.match_number ?? 0) || b.id - a.id)
        .filter((m) => {
        if (filterStatus && m.status !== filterStatus)
            return false;
        if (!qLower)
            return true;
        return (String(m.match_name ?? '').toLowerCase().includes(qLower) ||
            String(m.opponent_name ?? '').toLowerCase().includes(qLower) ||
            String(m.match_number ?? '').includes(qLower));
    })
        .map((match) => {
        const split = store.getMatchSquadSplit(match.id);
        const tr = match.tournament_id ? store.tournamentsById.get(match.tournament_id) : undefined;
        return {
            match,
            tournamentName: tr?.name || null,
            oppName: store.getDisplayOpponentName(match, 'en'),
            rcbCount: split.rcb.length,
            oppCount: split.opponent.length,
        };
    });
    const matches = paginate(list, req.query.page, filterLimit, '/admin/squads', req.query);
    res.render('backend/squads/index', {
        matches,
        filterLimit,
        filterStatus,
        filterSearch,
    });
});
router.get('/squads/create', (_req, res) => {
    const tournaments = [...store.tournaments].sort(sortTournamentsNewestFirst);
    const rcbTeam = store.rcbTeam ?? store.teams[0] ?? null;
    const rcbId = rcbTeam?.id ?? 1;
    const tournamentMatches = {};
    const sortedMatches = [...store.matches].sort((a, b) => String(b.created_at ?? '').localeCompare(String(a.created_at ?? '')) ||
        (b.match_number ?? 0) - (a.match_number ?? 0) ||
        b.id - a.id);
    for (const m of sortedMatches) {
        const key = String(m.tournament_id || '0');
        if (!tournamentMatches[key])
            tournamentMatches[key] = [];
        const split = store.getMatchSquadSplit(m.id);
        const squadTeamIds = [];
        if (split.rcb.length > 0)
            squadTeamIds.push(rcbId);
        if (split.opponent.length > 0 && m.opponent_team_id)
            squadTeamIds.push(m.opponent_team_id);
        tournamentMatches[key].push({
            id: m.id,
            match_number: m.match_number,
            name: m.match_name || `RCB vs ${store.getDisplayOpponentName(m, 'en')}`,
            opponent_team_id: m.opponent_team_id,
            opponent_name: store.getDisplayOpponentName(m, 'en'),
            squad_team_ids: squadTeamIds,
        });
    }
    const playersByTeam = {};
    for (const p of store.players) {
        const tid = String(p.team_id || rcbId);
        if (!playersByTeam[tid])
            playersByTeam[tid] = [];
        playersByTeam[tid].push({ id: p.id, name: p.name, role: p.role });
    }
    for (const tid of Object.keys(playersByTeam)) {
        playersByTeam[tid].sort((a, b) => a.id - b.id);
    }
    res.render('backend/squads/create', {
        tournaments,
        tournamentMatches,
        playersByTeam,
        rcbTeam,
    });
});
router.post('/squads', (req, res) => {
    const matchId = Number(req.body?.match_id || 0);
    const match = store.matchesById.get(matchId);
    if (!match) {
        setAdminFlash(res, { error: 'Please select a valid match.' });
        res.redirect(303, '/admin/squads/create');
        return;
    }
    const playerIds = parseIdArray(req.body?.player_ids ?? req.body?.['player_ids[]']);
    const playingSet = new Set(playerIds);
    const extraPlayerIds = parseIdArray(req.body?.extra_player_ids ?? req.body?.['extra_player_ids[]'])
        .filter((pid) => !playingSet.has(pid))
        .slice(0, 3);
    const split = store.getMatchSquadSplit(matchId);
    const rcbId = store.rcbTeam?.id ?? 1;
    const firstId = playerIds[0] ?? extraPlayerIds[0];
    const firstPlayer = firstId ? store.playersById.get(firstId) : undefined;
    const isRcb = !firstPlayer || firstPlayer.team_id === rcbId || firstPlayer.team_id === null;
    const newEntries = [
        ...playerIds.map((pid) => ({ player_id: pid, squad_type: 'playing' })),
        ...extraPlayerIds.map((pid) => ({ player_id: pid, squad_type: 'extra' })),
    ];
    const existingRcb = split.rcb.map((s) => ({
        player_id: s.player_id,
        squad_type: (s.squad_type === 'extra' ? 'extra' : 'playing'),
    }));
    const existingOpp = split.opponent.map((s) => ({
        player_id: s.player_id,
        squad_type: (s.squad_type === 'extra' ? 'extra' : 'playing'),
    }));
    store.saveMatchSquad(matchId, isRcb ? newEntries : existingRcb, isRcb ? existingOpp : newEntries);
    setAdminFlash(res, { success: `Squad saved for Match #${match.match_number ?? match.id}.` });
    res.redirect(303, `/admin/squads/${matchId}/edit?team=${isRcb ? 'rcb' : 'opponent'}`);
});
router.get('/squads/:id/edit', (req, res) => {
    const match = store.matchesById.get(Number(req.params.id));
    if (!match) {
        setAdminFlash(res, { error: 'Match not found.' });
        res.redirect('/admin/squads');
        return;
    }
    const rcbId = store.rcbTeam?.id ?? 1;
    const rcbName = store.rcbTeam?.name || 'Real Challenger Boys';
    const oppId = match.opponent_team_id ?? store.teams.find((tm) => tm.name === match.opponent_name)?.id ?? null;
    const oppName = store.getDisplayOpponentName(match, 'en');
    const tournament = match.tournament_id ? store.tournamentsById.get(match.tournament_id) : undefined;
    const split = store.getMatchSquadSplit(match.id);
    const byIdUnique = (list) => {
        const seen = new Set();
        return list.filter((p) => {
            if (seen.has(p.id))
                return false;
            seen.add(p.id);
            return true;
        });
    };
    const rcbPool = byIdUnique([
        ...split.rcb.map((s) => s.player),
        ...store.players.filter((p) => p.team_id === rcbId || p.team_id === null),
    ]).sort((a, b) => a.id - b.id);
    let oppPool = byIdUnique([
        ...split.opponent.map((s) => s.player),
        ...(oppId ? store.players.filter((p) => p.team_id === oppId) : []),
    ]);
    if (oppPool.length === 0) {
        oppPool = store.players.filter((p) => p.team_id !== rcbId);
    }
    oppPool.sort((a, b) => a.id - b.id);
    const rcbLogo = store.getRcbLogoUrl();
    const oppLogo = store.getOpponentLogoUrl(match);
    const oppTeam = oppId ? store.teamsById.get(oppId) : undefined;
    const teamPanels = [
        {
            key: 'rcb',
            name: rcbName,
            shortName: store.rcbTeam?.short_name || 'RCB',
            logo: rcbLogo,
            players: rcbPool,
            selected: split.rcb.filter((s) => s.squad_type !== 'extra').map((s) => s.player_id),
            extras: split.rcb.filter((s) => s.squad_type === 'extra').map((s) => s.player_id),
        },
        {
            key: 'opponent',
            name: oppName,
            shortName: oppTeam?.short_name || match.opponent_short_name || oppName.slice(0, 2).toUpperCase(),
            logo: oppLogo,
            players: oppPool,
            selected: split.opponent.filter((s) => s.squad_type !== 'extra').map((s) => s.player_id),
            extras: split.opponent.filter((s) => s.squad_type === 'extra').map((s) => s.player_id),
        },
    ];
    const requestedTeam = String(req.query.team ?? req.query.tab ?? 'rcb');
    const firstPanelKey = requestedTeam === 'opponent' ? 'opponent' : 'rcb';
    res.render('backend/squads/form', {
        match,
        oppName,
        tournamentName: tournament?.name ?? null,
        firstPanelKey,
        teamPanels,
    });
});
router.post('/squads/:id', (req, res) => {
    const matchId = Number(req.params.id);
    const match = store.matchesById.get(matchId);
    if (!match) {
        setAdminFlash(res, { error: 'Match not found.' });
        res.redirect('/admin/squads');
        return;
    }
    const rcbSelected = parseIdArray(req.body?.squad?.rcb ?? req.body?.['squad[rcb][]']);
    const rcbExtras = parseIdArray(req.body?.extras?.rcb ?? req.body?.['extras[rcb][]']);
    const oppSelected = parseIdArray(req.body?.squad?.opponent ?? req.body?.['squad[opponent][]']);
    const oppExtras = parseIdArray(req.body?.extras?.opponent ?? req.body?.['extras[opponent][]']);
    const rcbEntries = [
        ...rcbSelected.map((id) => ({ player_id: id, squad_type: 'playing' })),
        ...rcbExtras.map((id) => ({ player_id: id, squad_type: 'extra' })),
    ];
    const oppEntries = [
        ...oppSelected.map((id) => ({ player_id: id, squad_type: 'playing' })),
        ...oppExtras.map((id) => ({ player_id: id, squad_type: 'extra' })),
    ];
    store.saveMatchSquad(matchId, rcbEntries, oppEntries);
    const activeTab = req.body?.active_team_tab === 'opponent' ? 'opponent' : 'rcb';
    setAdminFlash(res, {
        success: `Saved squad for Match #${match.match_number ?? match.id} (${rcbEntries.length} Real Challenger Boys, ${oppEntries.length} ${store.getDisplayOpponentName(match, 'en')}).`,
    });
    res.redirect(303, `/admin/squads/${matchId}/edit?team=${activeTab}`);
});
router.post('/squads/:id/delete', (req, res) => {
    const ok = store.deleteMatchSquad(Number(req.params.id));
    setAdminFlash(res, ok ? { success: 'Squad cleared.' } : { error: 'No squad records found.' });
    res.redirect(303, '/admin/squads');
});
// ========================
// PLAYERS
// ========================
function filterPlayersList(query) {
    const search = String(query.search ?? '').trim().toLowerCase();
    const role = String(query.role ?? '').trim();
    const team = String(query.team ?? '').trim();
    const status = String(query.status ?? '').trim();
    return [...store.players]
        .sort((a, b) => b.id - a.id)
        .filter((p) => {
        if (role && p.role !== role)
            return false;
        if (team && String(p.team_id ?? '') !== team)
            return false;
        if (status === '1' && !normalizeBool(p.status))
            return false;
        if (status === '0' && normalizeBool(p.status))
            return false;
        if (!search)
            return true;
        return (p.name.toLowerCase().includes(search) ||
            String(p.name_bn ?? '').toLowerCase().includes(search) ||
            String(p.player_tag ?? '').toLowerCase().includes(search));
    });
}
router.get('/players', (req, res) => {
    const filterSearch = String(req.query.search ?? '').trim();
    const filterRole = String(req.query.role ?? '').trim();
    const filterTeam = String(req.query.team ?? '').trim();
    const filterStatus = String(req.query.status ?? '').trim();
    const filterLimit = parseLimit(req.query.limit, 10);
    const players = paginate(filterPlayersList(req.query), req.query.page, filterLimit, '/admin/players', req.query);
    const teams = [...store.teams].sort((a, b) => a.name.localeCompare(b.name));
    const exp = new URLSearchParams();
    if (filterSearch)
        exp.set('search', filterSearch);
    if (filterRole)
        exp.set('role', filterRole);
    if (filterTeam)
        exp.set('team', filterTeam);
    if (filterStatus)
        exp.set('status', filterStatus);
    res.render('backend/players/index', {
        players,
        teams,
        filterLimit,
        filterRole,
        filterTeam,
        filterStatus,
        filterSearch,
        exportQuery: exp.toString(),
    });
});
router.get('/players/export', (req, res) => {
    const rows = filterPlayersList(req.query);
    const lines = [
        ['ID', 'Name', 'Name BN', 'Role', 'Jersey', 'Matches', 'Runs', 'Wickets'].join(','),
        ...rows.map((p) => [p.id, p.name, p.name_bn ?? '', p.role ?? '', p.jersey_number ?? '', p.matches_played, p.runs, p.wickets]
            .map(csvEscape)
            .join(',')),
    ];
    res.setHeader('Content-Type', 'text/csv; charset=UTF-8');
    res.setHeader('Content-Disposition', 'attachment; filename="players.csv"');
    res.send(lines.join('\n'));
});
router.get('/players/create', (_req, res) => {
    const teams = [...store.teams].sort((a, b) => a.name.localeCompare(b.name));
    const roleIcons = [...store.roleIcons].sort((a, b) => (a.sort_order ?? 0) - (b.sort_order ?? 0) || a.id - b.id);
    const districts = store.locations.filter((location) => location.type === 'district' && normalizeBool(location.status));
    const thanas = store.locations.filter((location) => location.type === 'thana' && normalizeBool(location.status));
    res.render('backend/players/form', { player: null, teams, roleIcons, districts, thanas, rcbId: store.rcbTeam?.id ?? 1 });
});
router.post('/players', (req, res) => {
    playerUpload.single('photo')(req, res, (uploadErr) => {
        if (uploadErr) {
            setAdminFlash(res, { error: uploadErr.message || 'Invalid player image.' });
            res.redirect(303, '/admin/players/create');
            return;
        }
        const name = String(req.body?.name ?? '').trim();
        if (!name) {
            setAdminFlash(res, { error: 'Player name is required.' });
            res.redirect(303, '/admin/players/create');
            return;
        }
        const created = store.savePlayer(null, {
            ...buildPlayerFormData(req),
            team_id: store.rcbTeam?.id ?? null,
            photo: req.file ? `images/players/${req.file.filename}` : null,
        });
        setAdminFlash(res, { success: `Player "${created.name}" created.` });
        res.redirect(303, '/admin/players');
    });
});
router.get('/players/:id/edit', (req, res) => {
    const player = store.playersById.get(Number(req.params.id));
    if (!player) {
        res.redirect('/admin/players');
        return;
    }
    const teams = [...store.teams].sort((a, b) => a.name.localeCompare(b.name));
    const roleIcons = [...store.roleIcons].sort((a, b) => (a.sort_order ?? 0) - (b.sort_order ?? 0) || a.id - b.id);
    const districts = store.locations.filter((location) => location.type === 'district' && normalizeBool(location.status));
    const thanas = store.locations.filter((location) => location.type === 'thana' && normalizeBool(location.status));
    res.render('backend/players/form', { player, teams, roleIcons, districts, thanas, rcbId: store.rcbTeam?.id ?? 1 });
});
router.post('/players/:id', (req, res) => {
    playerUpload.single('photo')(req, res, (uploadErr) => {
        if (uploadErr) {
            setAdminFlash(res, { error: uploadErr.message || 'Invalid player image.' });
            res.redirect(303, `/admin/players/${req.params.id}/edit`);
            return;
        }
        const id = Number(req.params.id);
        const player = store.playersById.get(id);
        const name = String(req.body?.name ?? '').trim();
        const phoneDigits = String(req.body?.phone ?? '').replace(/\D+/g, '').replace(/^88(?=\d{11}$)/, '');
        if (phoneDigits && !/^01\d{9}$/.test(phoneDigits)) {
            setAdminFlash(res, { error: 'Enter a valid 11-digit Bangladesh mobile number.' });
            res.redirect(303, `/admin/players/${req.params.id}/edit`);
            return;
        }
        if (!name || !player) {
            res.redirect(303, '/admin/players');
            return;
        }
        store.savePlayer(id, {
            ...buildPlayerFormData(req),
            photo: req.file ? `images/players/${req.file.filename}` : player.photo,
        });
        setAdminFlash(res, { success: 'Player updated.' });
        res.redirect(303, '/admin/players');
    });
});
router.post('/players/:id/delete', (req, res) => {
    store.deletePlayer(Number(req.params.id));
    setAdminFlash(res, { success: 'Player deleted.' });
    res.redirect(303, '/admin/players');
});
// ========================
// TEAMS
// ========================
router.get('/teams', (req, res) => {
    const filterSearch = String(req.query.search ?? '').trim();
    const filterLimit = parseLimit(req.query.limit, 10);
    const qLower = filterSearch.toLowerCase();
    const sorted = [...store.teams]
        .filter((tm) => !qLower || tm.name.toLowerCase().includes(qLower) || String(tm.name_bn ?? '').toLowerCase().includes(qLower))
        .sort((a, b) => (normalizeBool(b.is_rcb) ? 1 : 0) - (normalizeBool(a.is_rcb) ? 1 : 0) || a.name.localeCompare(b.name));
    const teams = paginate(sorted, req.query.page, filterLimit, '/admin/teams', req.query);
    res.render('backend/teams/index', { teams, filterLimit, filterSearch });
});
function getTeamFormPlayers(teamId) {
    const orderedPlayers = [...store.players]
        .sort((a, b) => a.id - b.id)
        .map((p) => {
        const tm = p.team_id ? store.teamsById.get(p.team_id) : undefined;
        return {
            id: p.id,
            name: p.name,
            role: p.role || '',
            team_id: p.team_id,
            team_name: tm ? (tm.short_name || tm.name) : null,
        };
    });
    const presetPlayers = teamId
        ? orderedPlayers.filter((p) => p.team_id === teamId)
        : [];
    return { players: orderedPlayers, presetPlayers };
}
router.get('/teams/create', (_req, res) => {
    const { players, presetPlayers } = getTeamFormPlayers(null);
    res.render('backend/teams/form', { team: null, players, presetPlayers });
});
router.post('/teams', (req, res) => {
    const name = String(req.body?.name ?? '').trim();
    if (!name) {
        res.redirect(303, '/admin/teams/create');
        return;
    }
    const playerIds = parseIdArray(req.body?.player_ids ?? req.body?.['player_ids[]']);
    store.saveTeam(null, {
        name,
        name_bn: req.body?.name_bn ? String(req.body.name_bn) : null,
        short_name: req.body?.short_name ? String(req.body.short_name) : null,
        short_name_bn: req.body?.short_name_bn ? String(req.body.short_name_bn) : null,
        location: req.body?.location ? String(req.body.location) : null,
        status: req.body?.status === '1' || req.body?.status === 'on',
        player_ids: playerIds,
        sync_players: false,
    });
    setAdminFlash(res, { success: 'Team saved.' });
    res.redirect(303, '/admin/teams');
});
router.get('/teams/:id/edit', (req, res) => {
    const team = store.teamsById.get(Number(req.params.id));
    if (!team) {
        res.redirect('/admin/teams');
        return;
    }
    const { players, presetPlayers } = getTeamFormPlayers(team.id);
    res.render('backend/teams/form', { team, players, presetPlayers });
});
router.post('/teams/:id', (req, res) => {
    const id = Number(req.params.id);
    const name = String(req.body?.name ?? '').trim();
    if (!name || !store.teamsById.has(id)) {
        res.redirect(303, '/admin/teams');
        return;
    }
    const playerIds = parseIdArray(req.body?.player_ids ?? req.body?.['player_ids[]']);
    store.saveTeam(id, {
        name,
        name_bn: req.body?.name_bn ? String(req.body.name_bn) : null,
        short_name: req.body?.short_name ? String(req.body.short_name) : null,
        short_name_bn: req.body?.short_name_bn ? String(req.body.short_name_bn) : null,
        location: req.body?.location ? String(req.body.location) : null,
        status: req.body?.status === '1' || req.body?.status === 'on',
        player_ids: playerIds,
        sync_players: req.body?.sync_players === '1',
    });
    setAdminFlash(res, { success: 'Team updated.' });
    res.redirect(303, '/admin/teams');
});
router.post('/teams/:id/delete', (req, res) => {
    const ok = store.deleteTeam(Number(req.params.id));
    setAdminFlash(res, ok ? { success: 'Team deleted.' } : { error: 'Cannot delete this team.' });
    res.redirect(303, '/admin/teams');
});
// ========================
// SCOREBOARDS & LIVE SCORING
// ========================
router.get('/scoreboard', (_req, res) => {
    res.redirect(302, '/admin/scoreboards');
});
router.get('/scoreboards', (req, res) => {
    const filterSearch = String(req.query.search ?? '').trim();
    const filterStatus = String(req.query.status ?? '').trim();
    const filterLimit = parseLimit(req.query.limit, 10);
    const list = filterMatchesList(req.query).map((match) => ({
        match,
        oppName: store.getDisplayOpponentName(match, 'en'),
    }));
    const matches = paginate(list, req.query.page, filterLimit, '/admin/scoreboards', req.query);
    res.render('backend/scoreboards/index', { matches, filterLimit, filterStatus, filterSearch });
});
router.get('/scoreboards/create', (_req, res) => {
    const matches = [...store.matches]
        .sort((a, b) => (b.match_number ?? 0) - (a.match_number ?? 0) || b.id - a.id)
        .map((m) => ({
        id: m.id,
        label: `#${m.match_number ?? m.id} — ${m.match_name || ('RCB vs ' + store.getDisplayOpponentName(m, 'en'))}`,
    }));
    res.render('backend/scoreboards/create', { matches });
});
router.get('/scoreboards/:id/edit', (req, res) => {
    const match = store.matchesById.get(Number(req.params.id));
    if (!match) {
        res.redirect('/admin/scoreboards');
        return;
    }
    const rawTeam = String(req.query.team ?? 'rcb').toLowerCase();
    const side = rawTeam === 'opponent' ? 'opponent' : rawTeam === 'summary' ? 'summary' : 'rcb';
    const split = store.getMatchSquadSplit(match.id);
    const rcbSquadPlayers = split.rcb.length
        ? split.rcb.map((s) => s.player)
        : store.getMatchSidePlayers(match.id, 'rcb');
    const oppSquadPlayers = split.opponent.length
        ? split.opponent.map((s) => s.player)
        : store.getMatchSidePlayers(match.id, 'opponent');
    const battingPlayers = side === 'opponent' ? oppSquadPlayers : rcbSquadPlayers;
    const bowlingPlayers = side === 'opponent' ? rcbSquadPlayers : oppSquadPlayers;
    const sideStats = (store.statsByMatch.get(match.id) ?? []).filter((s) => s.side === side);
    const battingRows = sideStats.filter((s) => s.stat_type === 'batting');
    const bowlingRows = sideStats.filter((s) => s.stat_type === 'bowling');
    const extrasRow = (store.extrasByMatch.get(match.id) ?? []).find((e) => e.side === side) ?? null;
    const fowRows = (store.fowByMatch.get(match.id) ?? []).filter((f) => f.side === side);
    const commentaryRows = (store.commentaryByMatch.get(match.id) ?? []).filter((c) => c.side === side);
    const rawScore = side === 'opponent' ? match.opponent_score : match.rcb_score;
    const [runsPart, wicketsPart] = String(rawScore ?? '').split('-');
    const teamRuns = rawScore ? Number(runsPart ?? 0) : 0;
    const teamWickets = rawScore ? Number(wicketsPart ?? 0) : 0;
    const teamOvers = (side === 'opponent' ? match.opponent_overs : match.rcb_overs) ?? '';
    const allSquadPlayersMap = new Map();
    for (const p of [...rcbSquadPlayers, ...oppSquadPlayers]) {
        allSquadPlayersMap.set(p.id, p);
    }
    const summaryPlayers = [...allSquadPlayersMap.values()];
    res.render('backend/scoreboards/form', {
        match,
        side,
        oppName: store.getDisplayOpponentName(match, 'en'),
        rcbTeam: store.rcbTeam ?? null,
        oppTeam: store.getMatchOpponentTeam(match) ?? null,
        battingPlayers,
        bowlingPlayers,
        summaryPlayers,
        battingRows,
        bowlingRows,
        extrasRow,
        fowRows,
        commentaryRows,
        teamRuns: Number.isFinite(teamRuns) ? teamRuns : 0,
        teamWickets: Number.isFinite(teamWickets) ? teamWickets : 0,
        teamOvers,
    });
});
function parseRepeaterArray(raw) {
    if (!raw)
        return [];
    if (Array.isArray(raw))
        return raw.filter((item) => Boolean(item && typeof item === 'object'));
    if (typeof raw === 'object') {
        return Object.keys(raw)
            .sort((a, b) => Number(a) - Number(b))
            .map((k) => raw[k])
            .filter((item) => Boolean(item && typeof item === 'object'));
    }
    return [];
}
router.post('/scoreboards/:id', (req, res) => {
    const id = Number(req.params.id);
    const match = store.matchesById.get(id);
    if (!match) {
        res.redirect(303, '/admin/scoreboards');
        return;
    }
    const sideRaw = String(req.body?.side ?? 'summary').toLowerCase();
    const side = sideRaw === 'rcb' ? 'rcb' : sideRaw === 'opponent' ? 'opponent' : 'summary';
    if (side === 'summary') {
        store.saveScoreboardSummary(id, {
            toss_winner_id: req.body?.toss_winner_id ? Number(req.body.toss_winner_id) : null,
            toss_elected: req.body?.toss_elected ? String(req.body.toss_elected) : null,
            winner_team_id: req.body?.winner_team_id ? Number(req.body.winner_team_id) : null,
            player_of_match_id: req.body?.player_of_match_id ? Number(req.body.player_of_match_id) : null,
            status: req.body?.status ? String(req.body.status) : match.status,
            result_text: req.body?.result_text ? String(req.body.result_text) : null,
            first_team_side: req.body?.first_team_side === 'opponent' || req.body?.first_team_side === 'rcb'
                ? req.body.first_team_side
                : undefined,
        });
        setAdminFlash(res, { success: 'Match result updated.' });
        res.redirect(303, `/admin/scoreboards/${id}/edit?team=summary`);
        return;
    }
    const batting = parseRepeaterArray(req.body?.batting).map((row) => ({
        player_id: Number(row.player_id || 0),
        dismissal: String(row.dismissal || 'not out'),
        fielder_id: row.fielder_id ? Number(row.fielder_id) : null,
        bowler_id: row.bowler_id ? Number(row.bowler_id) : null,
        runs: Math.max(0, Number(row.runs || 0)),
        balls: Math.max(0, Number(row.balls || 0)),
        fours: Math.max(0, Number(row.fours || 0)),
        sixes: Math.max(0, Number(row.sixes || 0)),
    }));
    const bowling = parseRepeaterArray(req.body?.bowling).map((row) => ({
        player_id: Number(row.player_id || 0),
        overs: String(row.overs || '0'),
        maidens: Math.max(0, Number(row.maidens || 0)),
        runs: Math.max(0, Number(row.runs || 0)),
        wickets: Math.max(0, Number(row.wickets || 0)),
        wides: Math.max(0, Number(row.wides || 0)),
        noballs: Math.max(0, Number(row.noballs || 0)),
    }));
    const fow = parseRepeaterArray(req.body?.fow).map((row) => ({
        wicket_no: String(row.wicket_no || ''),
        player_id: Number(row.player_id || 0),
        over: String(row.over || ''),
        score: String(row.score || ''),
    }));
    const commentary = parseRepeaterArray(req.body?.commentary).map((row) => ({
        over_number: String(row.over_number || ''),
        score_at: String(row.score_at || ''),
        ball_number: String(row.ball_number || ''),
        ball_per_run: String(row.ball_per_run || ''),
        description: String(row.description || ''),
    }));
    store.saveScoreboardSide(id, side, {
        runs: Math.max(0, Math.min(999, Number(req.body?.runs || 0))),
        wickets: Math.max(0, Math.min(10, Number(req.body?.wickets || 0))),
        overs: req.body?.overs ? String(req.body.overs) : null,
        byes: Math.max(0, Number(req.body?.byes || 0)),
        leg_byes: Math.max(0, Number(req.body?.leg_byes || 0)),
        wides: Math.max(0, Number(req.body?.wides || 0)),
        no_balls: Math.max(0, Number(req.body?.no_balls || 0)),
        batting,
        bowling,
        fow,
        commentary,
    });
    setAdminFlash(res, { success: 'Scoreboard updated.' });
    res.redirect(303, `/admin/scoreboards/${id}/edit?team=${side}`);
});
router.get('/live-scoring', (req, res) => {
    const activeMatches = store.matches.filter((m) => m.status === 'live' || m.status === 'upcoming');
    const liveCount = activeMatches.filter((m) => m.status === 'live').length;
    const upcomingCount = activeMatches.filter((m) => m.status === 'upcoming').length;
    const list = [...activeMatches]
        .sort((a, b) => (a.status === 'live' ? 0 : 1) - (b.status === 'live' ? 0 : 1) ||
        String(b.match_date ?? '').localeCompare(String(a.match_date ?? '')) ||
        (b.match_number ?? b.id) - (a.match_number ?? a.id))
        .map((match) => {
        const oppTeam = store.getMatchOpponentTeam(match);
        return {
            match,
            oppName: store.getDisplayOpponentName(match, 'en'),
            oppShortName: oppTeam?.short_name || match.opponent_short_name || null,
            oppLogo: store.getOpponentLogoUrl(match),
            tournamentName: match.tournament_id ? store.tournamentsById.get(match.tournament_id)?.name || null : null,
            firstSide: store.getFirstBattingSide(match),
        };
    });
    const matches = paginate(list, req.query.page, 12, '/admin/live-scoring', req.query);
    res.render('backend/live-scores/index', {
        matches,
        liveCount,
        upcomingCount,
        rcbLogo: store.getRcbLogoUrl(),
        rcbShortName: store.rcbTeam?.short_name || 'RCB',
        rcbFullName: store.rcbTeam?.name || 'Real Challenger Boys',
    });
});
function buildLiveConsolePayload(matchId) {
    const match = store.matchesById.get(matchId);
    if (!match)
        return null;
    const rcbPlayers = store.getMatchSidePlayers(matchId, 'rcb', true).map((p) => ({
        id: p.id,
        name: p.name,
        role: p.role || '',
        photo: store.getPlayerPhotoUrl(p),
        team_id: p.team_id,
    }));
    const opponentPlayers = store.getMatchSidePlayers(matchId, 'opponent', true).map((p) => ({
        id: p.id,
        name: p.name,
        role: p.role || '',
        photo: store.getPlayerPhotoUrl(p),
        team_id: p.team_id,
    }));
    return {
        match,
        snapshot: buildLiveSnapshot(match, 'en'),
        rcbPlayers,
        opponentPlayers,
        oppName: store.getDisplayOpponentName(match, 'en'),
        rcbName: store.rcbTeam?.name || 'Real Challenger Boys',
        rcbTeam: store.rcbTeam ?? null,
        oppTeam: store.getMatchOpponentTeam(match) ?? null,
        routeKey: store.getScoreboardRouteKey(match),
    };
}
router.get('/live-scoring/:id', (req, res) => {
    const data = buildLiveConsolePayload(Number(req.params.id));
    if (!data) {
        setAdminFlash(res, { error: 'Match not found.' });
        res.redirect('/admin/live-scoring');
        return;
    }
    res.render('backend/live-scores/show', data);
});
router.post('/live-scoring/:id/setup', (req, res) => {
    const id = Number(req.params.id);
    const match = store.matchesById.get(id);
    if (!match) {
        res.status(404).json({ ok: false, message: 'Match not found.' });
        return;
    }
    const rcbId = store.rcbTeam?.id ?? 1;
    const rawTossWinner = req.body?.toss_winner_id;
    const maxOvers = Number(req.body?.max_overs || 15);
    const tossWinnerId = rawTossWinner && rawTossWinner !== 'opponent' && Number.isFinite(Number(rawTossWinner)) && Number(rawTossWinner) > 0
        ? Number(rawTossWinner)
        : null;
    const tossDecision = req.body?.toss_decision ? String(req.body.toss_decision) : null;
    let firstSide = req.body?.first_innings_side === 'opponent' ? 'opponent' : 'rcb';
    if ((rawTossWinner === 'opponent' || tossWinnerId) && (tossDecision === 'bat' || tossDecision === 'bowl')) {
        const rcbWon = rawTossWinner !== 'opponent' && tossWinnerId === rcbId;
        firstSide = tossDecision === 'bat' ? (rcbWon ? 'rcb' : 'opponent') : rcbWon ? 'opponent' : 'rcb';
    }
    store.setupLiveSession(id, {
        first_innings_side: firstSide,
        max_overs: maxOvers,
        toss_winner_id: tossWinnerId,
        toss_decision: tossDecision,
    });
    res.json({ ok: true, ...buildLiveConsolePayload(id) });
});
router.post('/live-scoring/:id/players', (req, res) => {
    const id = Number(req.params.id);
    const result = store.updateLivePlayers(id, {
        striker_id: req.body?.striker_id ? Number(req.body.striker_id) : null,
        non_striker_id: req.body?.non_striker_id ? Number(req.body.non_striker_id) : null,
        bowler_id: req.body?.bowler_id ? Number(req.body.bowler_id) : null,
    });
    if (!result.ok) {
        res.status(422).json(result);
        return;
    }
    res.json({ ok: true, ...buildLiveConsolePayload(id) });
});
router.post('/live-scoring/:id/swap-strike', (req, res) => {
    const id = Number(req.params.id);
    const result = store.swapLiveStrike(id);
    if (!result.ok) {
        res.status(422).json(result);
        return;
    }
    res.json({ ok: true, ...buildLiveConsolePayload(id) });
});
router.post('/live-scoring/:id/deliveries', (req, res) => {
    const id = Number(req.params.id);
    const result = store.recordLiveDelivery(id, {
        runs: Number(req.body?.runs ?? 0),
        extra_type: req.body?.extra_type ? String(req.body.extra_type) : null,
        is_wicket: Boolean(req.body?.is_wicket),
        dismissal_type: req.body?.dismissal_type ? String(req.body.dismissal_type) : null,
        dismissed_player_id: req.body?.dismissed_player_id ? Number(req.body.dismissed_player_id) : null,
        fielder_id: req.body?.fielder_id ? Number(req.body.fielder_id) : null,
        commentary: req.body?.commentary ? String(req.body.commentary) : null,
    });
    if (!result.ok) {
        res.status(422).json(result);
        return;
    }
    res.json({ ok: true, ...buildLiveConsolePayload(id) });
});
router.post('/live-scoring/:id/undo', (req, res) => {
    const id = Number(req.params.id);
    const result = store.undoLiveDelivery(id);
    if (!result.ok) {
        res.status(422).json(result);
        return;
    }
    res.json({ ok: true, ...buildLiveConsolePayload(id) });
});
router.post('/live-scoring/:id/second-innings', (req, res) => {
    const id = Number(req.params.id);
    const result = store.startSecondInnings(id, {
        max_overs: req.body?.max_overs ? Number(req.body.max_overs) : undefined,
    });
    if (!result.ok) {
        res.status(422).json(result);
        return;
    }
    res.json({ ok: true, ...buildLiveConsolePayload(id) });
});
router.post('/live-scoring/:id/toss', (req, res) => {
    const id = Number(req.params.id);
    const result = store.updateLiveToss(id, {
        toss_winner_id: req.body?.toss_winner_id ? Number(req.body.toss_winner_id) : null,
        toss_decision: req.body?.toss_decision ? String(req.body.toss_decision) : null,
        max_overs: req.body?.max_overs ? Number(req.body.max_overs) : undefined,
    });
    if (!result.ok) {
        res.status(422).json(result);
        return;
    }
    res.json({ ok: true, ...buildLiveConsolePayload(id) });
});
router.post('/live-scoring/:id/note', (req, res) => {
    const id = Number(req.params.id);
    const result = store.saveLiveNote(id, req.body?.note !== undefined ? String(req.body.note) : null);
    if (!result.ok) {
        res.status(422).json(result);
        return;
    }
    res.json({ ok: true, ...buildLiveConsolePayload(id) });
});
router.post('/live-scoring/:id/finish', (req, res) => {
    const id = Number(req.params.id);
    const winnerSide = req.body?.winner_side === 'opponent'
        ? 'opponent'
        : req.body?.winner_side === 'tie'
            ? 'tie'
            : 'rcb';
    const result = store.finishLiveMatch(id, {
        winner_side: winnerSide,
        player_of_match_id: req.body?.player_of_match_id ? Number(req.body.player_of_match_id) : null,
        result_text: req.body?.result_text ? String(req.body.result_text) : null,
    });
    if (!result.ok) {
        res.status(422).json(result);
        return;
    }
    res.json({ ok: true, ...buildLiveConsolePayload(id) });
});
router.post('/live-scoring/:id/revert-upcoming', (req, res) => {
    const id = Number(req.params.id);
    const ok = store.revertMatchToUpcoming(id);
    if (!ok) {
        if (req.headers.accept?.includes('application/json') || req.xhr) {
            res.status(404).json({ ok: false, message: 'Match not found.' });
            return;
        }
        setAdminFlash(res, { error: 'Match not found.' });
        res.redirect(303, '/admin/live-scoring');
        return;
    }
    if (req.headers.accept?.includes('application/json') || req.xhr) {
        res.json({ ok: true, redirect: '/admin/live-scoring' });
        return;
    }
    setAdminFlash(res, { success: 'Match moved back to upcoming.' });
    res.redirect(303, '/admin/live-scoring');
});
router.post('/live-scoring/:id/delete', (req, res) => {
    const id = Number(req.params.id);
    const ok = store.deleteMatch(id);
    if (!ok) {
        if (req.headers.accept?.includes('application/json') || req.xhr) {
            res.status(404).json({ ok: false, message: 'Match not found.' });
            return;
        }
        setAdminFlash(res, { error: 'Match not found.' });
        res.redirect(303, '/admin/live-scoring');
        return;
    }
    if (req.headers.accept?.includes('application/json') || req.xhr) {
        res.json({ ok: true, redirect: '/admin/live-scoring' });
        return;
    }
    setAdminFlash(res, { success: 'Match deleted.' });
    res.redirect(303, '/admin/live-scoring');
});
// ========================
// NEWS / GALLERY / SPONSORS / FAQS / SLIDERS / ROLE ICONS / LOCATIONS / APPLICATIONS / PAGES
// ========================
router.get('/news', (req, res) => {
    const filterSearch = String(req.query.search ?? '').trim();
    const filterLimit = parseLimit(req.query.limit, 10);
    const q = filterSearch.toLowerCase();
    const sorted = [...store.newsPosts]
        .filter((n) => !q || n.title.toLowerCase().includes(q) || String(n.title_bn ?? '').toLowerCase().includes(q))
        .sort((a, b) => String(b.published_at ?? '').localeCompare(String(a.published_at ?? '')) || b.id - a.id);
    const posts = paginate(sorted, req.query.page, filterLimit, '/admin/news', req.query);
    res.render('backend/news/index', { posts, filterLimit, filterSearch });
});
router.get('/news/create', (_req, res) => {
    res.render('backend/news/form', { post: null, todayDate: new Date().toISOString().slice(0, 10) });
});
router.post('/news', (req, res) => {
    newsUpload.single('image')(req, res, (uploadErr) => {
        if (uploadErr) {
            setAdminFlash(res, { error: uploadErr.message || 'Invalid image upload.' });
            res.redirect(303, '/admin/news/create');
            return;
        }
        const body = (req.body ?? {});
        const title = String(body.title ?? '').trim();
        if (!title) {
            res.redirect(303, '/admin/news/create');
            return;
        }
        const labels = Array.isArray(body['detail_labels[]'] ?? body.detail_labels)
            ? (body['detail_labels[]'] ?? body.detail_labels)
            : body.detail_labels
                ? [body.detail_labels]
                : [];
        const values = Array.isArray(body['detail_values[]'] ?? body.detail_values)
            ? (body['detail_values[]'] ?? body.detail_values)
            : body.detail_values
                ? [body.detail_values]
                : [];
        const details = labels
            .map((lbl, idx) => ({ label: String(lbl ?? '').trim(), value: String(values[idx] ?? '').trim() }))
            .filter((r) => r.label !== '' && r.value !== '');
        const image = req.file ? `images/news/${req.file.filename}` : null;
        store.saveNewsPost(null, {
            title,
            title_bn: body.title_bn ? String(body.title_bn) : null,
            excerpt: body.excerpt ? String(body.excerpt) : null,
            excerpt_bn: body.excerpt_bn ? String(body.excerpt_bn) : null,
            content: body.content ? String(body.content) : null,
            content_bn: body.content_bn ? String(body.content_bn) : null,
            image,
            published_at: body.published_at ? String(body.published_at) : null,
            details,
        });
        setAdminFlash(res, { success: 'News saved.' });
        res.redirect(303, '/admin/news');
    });
});
router.get('/news/:id/edit', (req, res) => {
    const post = store.newsPosts.find((n) => n.id === Number(req.params.id)) || null;
    if (!post) {
        res.redirect('/admin/news');
        return;
    }
    res.render('backend/news/form', { post, todayDate: new Date().toISOString().slice(0, 10) });
});
router.post('/news/:id', (req, res) => {
    newsUpload.single('image')(req, res, (uploadErr) => {
        const id = Number(req.params.id);
        if (uploadErr) {
            setAdminFlash(res, { error: uploadErr.message || 'Invalid image upload.' });
            res.redirect(303, `/admin/news/${id}/edit`);
            return;
        }
        const body = (req.body ?? {});
        const title = String(body.title ?? '').trim();
        if (title) {
            const labels = Array.isArray(body['detail_labels[]'] ?? body.detail_labels)
                ? (body['detail_labels[]'] ?? body.detail_labels)
                : body.detail_labels
                    ? [body.detail_labels]
                    : [];
            const values = Array.isArray(body['detail_values[]'] ?? body.detail_values)
                ? (body['detail_values[]'] ?? body.detail_values)
                : body.detail_values
                    ? [body.detail_values]
                    : [];
            const details = labels
                .map((lbl, idx) => ({ label: String(lbl ?? '').trim(), value: String(values[idx] ?? '').trim() }))
                .filter((r) => r.label !== '' && r.value !== '');
            const updateInput = {
                title,
                title_bn: body.title_bn ? String(body.title_bn) : null,
                excerpt: body.excerpt ? String(body.excerpt) : null,
                excerpt_bn: body.excerpt_bn ? String(body.excerpt_bn) : null,
                content: body.content ? String(body.content) : null,
                content_bn: body.content_bn ? String(body.content_bn) : null,
                published_at: body.published_at ? String(body.published_at) : null,
                details,
            };
            if (req.file) {
                updateInput.image = `images/news/${req.file.filename}`;
            }
            store.saveNewsPost(id, updateInput);
            setAdminFlash(res, { success: 'News updated.' });
        }
        res.redirect(303, '/admin/news');
    });
});
router.post('/news/:id/delete', (req, res) => {
    store.deleteNewsPost(Number(req.params.id));
    setAdminFlash(res, { success: 'News deleted.' });
    res.redirect(303, '/admin/news');
});
router.get('/gallery', (req, res) => {
    const filterSearch = String(req.query.search ?? '').trim();
    const filterType = String(req.query.type ?? '').trim();
    const filterLimit = parseLimit(req.query.limit, 10);
    const q = filterSearch.toLowerCase();
    const sorted = [...store.galleryPhotos]
        .filter((g) => (!filterType || g.type === filterType) && (!q || String(g.title ?? '').toLowerCase().includes(q)))
        .sort((a, b) => (a.sort_order ?? 0) - (b.sort_order ?? 0) || b.id - a.id);
    const photos = paginate(sorted, req.query.page, filterLimit, '/admin/gallery', req.query);
    res.render('backend/gallery/index', { photos, filterLimit, filterType, filterSearch });
});
router.get('/gallery/create', (_req, res) => {
    res.render('backend/gallery/form', { photo: null, todayDate: new Date().toISOString().slice(0, 10) });
});
router.post('/gallery', (req, res) => {
    store.saveGalleryItem(null, {
        type: String(req.body?.type || 'photo'),
        title: req.body?.title ? String(req.body.title) : null,
        title_bn: req.body?.title_bn ? String(req.body.title_bn) : null,
        video_code: req.body?.video_code ? String(req.body.video_code) : null,
        image: req.body?.image ? String(req.body.image) : null,
        date: req.body?.date ? String(req.body.date) : null,
        sort_order: Number(req.body?.sort_order ?? 0),
    });
    setAdminFlash(res, { success: 'Gallery item saved.' });
    res.redirect(303, '/admin/gallery');
});
router.get('/gallery/:id/edit', (req, res) => {
    const photo = store.galleryPhotos.find((g) => g.id === Number(req.params.id)) || null;
    if (!photo) {
        res.redirect('/admin/gallery');
        return;
    }
    res.render('backend/gallery/form', { photo, todayDate: new Date().toISOString().slice(0, 10) });
});
router.post('/gallery/:id', (req, res) => {
    store.saveGalleryItem(Number(req.params.id), {
        type: String(req.body?.type || 'photo'),
        title: req.body?.title ? String(req.body.title) : null,
        title_bn: req.body?.title_bn ? String(req.body.title_bn) : null,
        video_code: req.body?.video_code ? String(req.body.video_code) : null,
        image: req.body?.image ? String(req.body.image) : null,
        date: req.body?.date ? String(req.body.date) : null,
        sort_order: Number(req.body?.sort_order ?? 0),
    });
    setAdminFlash(res, { success: 'Gallery item updated.' });
    res.redirect(303, '/admin/gallery');
});
router.post('/gallery/:id/delete', (req, res) => {
    store.deleteGalleryItem(Number(req.params.id));
    setAdminFlash(res, { success: 'Deleted.' });
    res.redirect(303, '/admin/gallery');
});
router.get('/sponsors', (req, res) => {
    const filterSearch = String(req.query.search ?? '').trim();
    const filterLimit = parseLimit(req.query.limit, 10);
    const q = filterSearch.toLowerCase();
    const sorted = [...store.sponsors]
        .filter((s) => !q || s.name.toLowerCase().includes(q))
        .sort((a, b) => (a.sort_order ?? 0) - (b.sort_order ?? 0) || a.id - b.id);
    const sponsors = paginate(sorted, req.query.page, filterLimit, '/admin/sponsors', req.query);
    res.render('backend/sponsors/index', { sponsors, filterLimit, filterSearch });
});
router.get('/sponsors/create', (_req, res) => {
    res.render('backend/sponsors/form', { sponsor: null });
});
router.post('/sponsors', (req, res) => {
    const name = String(req.body?.name ?? '').trim();
    if (name) {
        store.saveSponsor(null, {
            name,
            name_bn: req.body?.name_bn ? String(req.body.name_bn) : null,
            website: req.body?.website ? String(req.body.website) : null,
            sort_order: Number(req.body?.sort_order ?? 0),
        });
        setAdminFlash(res, { success: 'Sponsor saved.' });
    }
    res.redirect(303, '/admin/sponsors');
});
router.get('/sponsors/:id/edit', (req, res) => {
    const sponsor = store.sponsors.find((s) => s.id === Number(req.params.id)) || null;
    if (!sponsor) {
        res.redirect('/admin/sponsors');
        return;
    }
    res.render('backend/sponsors/form', { sponsor });
});
router.post('/sponsors/:id', (req, res) => {
    const name = String(req.body?.name ?? '').trim();
    if (name) {
        store.saveSponsor(Number(req.params.id), {
            name,
            name_bn: req.body?.name_bn ? String(req.body.name_bn) : null,
            website: req.body?.website ? String(req.body.website) : null,
            sort_order: Number(req.body?.sort_order ?? 0),
        });
        setAdminFlash(res, { success: 'Sponsor updated.' });
    }
    res.redirect(303, '/admin/sponsors');
});
router.post('/sponsors/:id/delete', (req, res) => {
    store.deleteSponsor(Number(req.params.id));
    setAdminFlash(res, { success: 'Deleted.' });
    res.redirect(303, '/admin/sponsors');
});
router.get('/faqs', (req, res) => {
    const faqs = paginate([...store.faqs].sort((a, b) => a.id - b.id), req.query.page, 10, '/admin/faqs', req.query);
    res.render('backend/faqs/index', { faqs });
});
router.get('/faqs/create', (_req, res) => {
    res.render('backend/faqs/form', { faq: null });
});
router.post('/faqs', (req, res) => {
    const question = String(req.body?.question ?? '').trim();
    const answer = String(req.body?.answer ?? '').trim();
    if (question && answer)
        store.saveFaq(null, { question, answer });
    setAdminFlash(res, { success: 'FAQ saved.' });
    res.redirect(303, '/admin/faqs');
});
router.get('/faqs/:id/edit', (req, res) => {
    const faq = store.faqs.find((f) => f.id === Number(req.params.id)) || null;
    if (!faq) {
        res.redirect('/admin/faqs');
        return;
    }
    res.render('backend/faqs/form', { faq });
});
router.post('/faqs/:id', (req, res) => {
    const question = String(req.body?.question ?? '').trim();
    const answer = String(req.body?.answer ?? '').trim();
    if (question && answer)
        store.saveFaq(Number(req.params.id), { question, answer });
    setAdminFlash(res, { success: 'FAQ updated.' });
    res.redirect(303, '/admin/faqs');
});
router.post('/faqs/:id/delete', (req, res) => {
    store.deleteFaq(Number(req.params.id));
    res.redirect(303, '/admin/faqs');
});
router.get('/locations', (req, res) => {
    const tab = req.query.tab === 'thana' ? 'thana' : 'district';
    const filterSearch = String(req.query.search ?? '').trim();
    const filterLimit = parseLimit(req.query.limit, 10);
    const q = filterSearch.toLowerCase();
    const list = [...store.locations]
        .filter((l) => l.type === tab && (!q || l.name.toLowerCase().includes(q) || String(l.name_bn ?? '').toLowerCase().includes(q)))
        .sort((a, b) => (a.sort_order ?? 0) - (b.sort_order ?? 0) || a.name.localeCompare(b.name));
    const locations = paginate(list, req.query.page, filterLimit, '/admin/locations', req.query);
    res.render('backend/locations/index', { locations, tab, filterLimit, filterSearch });
});
router.get('/locations/create', (req, res) => {
    const parents = store.locations.filter((l) => l.type === 'district');
    res.render('backend/locations/form', {
        locationItem: null,
        parents,
        defaultType: req.query.type === 'thana' ? 'thana' : 'district',
    });
});
router.post('/locations', (req, res) => {
    const name = String(req.body?.name ?? '').trim();
    if (name) {
        store.saveLocation(null, {
            name,
            name_bn: req.body?.name_bn ? String(req.body.name_bn) : null,
            type: req.body?.type === 'thana' ? 'thana' : 'district',
            parent_id: req.body?.parent_id ? Number(req.body.parent_id) : null,
            sort_order: Number(req.body?.sort_order ?? 0),
        });
        setAdminFlash(res, { success: 'Location saved.' });
    }
    res.redirect(303, `/admin/locations?tab=${req.body?.type === 'thana' ? 'thana' : 'district'}`);
});
router.get('/locations/:id/edit', (req, res) => {
    const locationItem = store.locationsById.get(Number(req.params.id)) || null;
    if (!locationItem) {
        res.redirect('/admin/locations');
        return;
    }
    const parents = store.locations.filter((l) => l.type === 'district');
    res.render('backend/locations/form', { locationItem, parents, defaultType: locationItem.type });
});
router.post('/locations/:id', (req, res) => {
    const name = String(req.body?.name ?? '').trim();
    if (name) {
        store.saveLocation(Number(req.params.id), {
            name,
            name_bn: req.body?.name_bn ? String(req.body.name_bn) : null,
            type: req.body?.type === 'thana' ? 'thana' : 'district',
            parent_id: req.body?.parent_id ? Number(req.body.parent_id) : null,
            sort_order: Number(req.body?.sort_order ?? 0),
        });
        setAdminFlash(res, { success: 'Location updated.' });
    }
    res.redirect(303, `/admin/locations?tab=${req.body?.type === 'thana' ? 'thana' : 'district'}`);
});
router.post('/locations/:id/delete', (req, res) => {
    store.deleteLocation(Number(req.params.id));
    res.redirect(303, '/admin/locations');
});
router.get('/sliders', (req, res) => {
    const list = [...store.sliders].sort((a, b) => (a.sort_order ?? 0) - (b.sort_order ?? 0) || a.id - b.id);
    const sliders = paginate(list, req.query.page, 10, '/admin/sliders', req.query);
    res.render('backend/sliders/index', { sliders });
});
router.get('/sliders/create', (_req, res) => {
    res.render('backend/sliders/form', { slider: null });
});
router.post('/sliders', (req, res) => {
    store.saveSlider(null, {
        title: req.body?.title ? String(req.body.title) : null,
        title_bn: req.body?.title_bn ? String(req.body.title_bn) : null,
        image: req.body?.image ? String(req.body.image) : '/images/logo.png',
        sort_order: Number(req.body?.sort_order ?? 0),
        is_active: req.body?.is_active === '1' || req.body?.is_active === 'on' ? 1 : 0,
    });
    setAdminFlash(res, { success: 'Slider saved.' });
    res.redirect(303, '/admin/sliders');
});
router.get('/sliders/:id/edit', (req, res) => {
    const slider = store.sliders.find((s) => s.id === Number(req.params.id)) || null;
    if (!slider) {
        res.redirect('/admin/sliders');
        return;
    }
    res.render('backend/sliders/form', { slider });
});
router.post('/sliders/:id', (req, res) => {
    store.saveSlider(Number(req.params.id), {
        title: req.body?.title ? String(req.body.title) : null,
        title_bn: req.body?.title_bn ? String(req.body.title_bn) : null,
        image: req.body?.image ? String(req.body.image) : '/images/logo.png',
        sort_order: Number(req.body?.sort_order ?? 0),
        is_active: req.body?.is_active === '1' || req.body?.is_active === 'on' ? 1 : 0,
    });
    setAdminFlash(res, { success: 'Slider updated.' });
    res.redirect(303, '/admin/sliders');
});
router.post('/sliders/:id/delete', (req, res) => {
    store.deleteSlider(Number(req.params.id));
    res.redirect(303, '/admin/sliders');
});
router.get('/role-icons', (req, res) => {
    const list = [...store.roleIcons].sort((a, b) => (a.sort_order ?? 0) - (b.sort_order ?? 0) || a.id - b.id);
    const icons = paginate(list, req.query.page, 10, '/admin/role-icons', req.query);
    res.render('backend/role_icons/index', { icons });
});
router.get('/role-icons/create', (_req, res) => {
    res.render('backend/role_icons/form', { icon: null });
});
router.post('/role-icons', (req, res) => {
    const name = String(req.body?.name ?? '').trim();
    if (name) {
        store.saveRoleIcon(null, {
            name,
            name_bn: req.body?.name_bn ? String(req.body.name_bn) : null,
            icon: req.body?.icon ? String(req.body.icon) : 'fas fa-trophy',
            sort_order: Number(req.body?.sort_order ?? 0),
        });
    }
    res.redirect(303, '/admin/role-icons');
});
router.get('/role-icons/:id/edit', (req, res) => {
    const icon = store.roleIconsById.get(Number(req.params.id)) || null;
    if (!icon) {
        res.redirect('/admin/role-icons');
        return;
    }
    res.render('backend/role_icons/form', { icon });
});
router.post('/role-icons/:id', (req, res) => {
    const name = String(req.body?.name ?? '').trim();
    if (name) {
        store.saveRoleIcon(Number(req.params.id), {
            name,
            name_bn: req.body?.name_bn ? String(req.body.name_bn) : null,
            icon: req.body?.icon ? String(req.body.icon) : 'fas fa-trophy',
            sort_order: Number(req.body?.sort_order ?? 0),
        });
    }
    res.redirect(303, '/admin/role-icons');
});
router.post('/role-icons/:id/delete', (req, res) => {
    store.deleteRoleIcon(Number(req.params.id));
    res.redirect(303, '/admin/role-icons');
});
router.get('/applications', (req, res) => {
    const filterSearch = String(req.query.search ?? '').trim();
    const filterLimit = parseLimit(req.query.limit, 10);
    const q = filterSearch.toLowerCase();
    const list = [...store.playerApplications]
        .filter((a) => !q || a.name.toLowerCase().includes(q) || a.phone.toLowerCase().includes(q) || String(a.email ?? '').toLowerCase().includes(q))
        .sort((a, b) => b.id - a.id)
        .map((app) => {
        const presDistrict = app.present_district_id ? store.locationsById.get(app.present_district_id)?.name : null;
        const presThana = app.present_thana_id ? store.locationsById.get(app.present_thana_id)?.name : null;
        const permDistrict = app.permanent_district_id ? store.locationsById.get(app.permanent_district_id)?.name : null;
        const permThana = app.permanent_thana_id ? store.locationsById.get(app.permanent_thana_id)?.name : null;
        const presentAddress = [app.present_village, app.present_post_office, presThana, presDistrict]
            .filter((x) => x && String(x).trim() !== '')
            .join(', ');
        const permanentAddress = [app.permanent_village, app.permanent_post_office, permThana, permDistrict]
            .filter((x) => x && String(x).trim() !== '')
            .join(', ');
        return {
            ...app,
            photoUrl: app.photo ? normalizeAssetPath(app.photo) : null,
            presentAddress: presentAddress || '—',
            permanentAddress: permanentAddress || '—',
            addedPlayerId: app.added_player_id && store.playersById.has(app.added_player_id) ? app.added_player_id : null,
        };
    });
    const applications = paginate(list, req.query.page, filterLimit, '/admin/applications', req.query);
    res.render('backend/applications/index', { applications, filterLimit, filterSearch });
});
router.get('/applications/export', (_req, res) => {
    const lines = [
        ['ID', 'Name', 'Phone', 'Email', 'Role', 'Date'].join(','),
        ...store.playerApplications.map((a) => [a.id, a.name, a.phone, a.email ?? '', a.preferred_role ?? '', a.created_at ?? ''].map(csvEscape).join(',')),
    ];
    res.setHeader('Content-Type', 'text/csv; charset=UTF-8');
    res.setHeader('Content-Disposition', 'attachment; filename="applications.csv"');
    res.send(lines.join('\n'));
});
router.get('/applications/:id/edit', (req, res) => {
    const application = store.playerApplications.find((item) => item.id === Number(req.params.id));
    if (!application) {
        res.redirect('/admin/applications');
        return;
    }
    const districts = store.locations.filter((location) => location.type === 'district' && normalizeBool(location.status));
    const thanas = store.locations.filter((location) => location.type === 'thana' && normalizeBool(location.status));
    res.render('backend/applications/form', { application, districts, thanas });
});
router.post('/applications/:id', (req, res) => {
    applicationUpload.single('photo')(req, res, (uploadErr) => {
        if (uploadErr) {
            setAdminFlash(res, { error: uploadErr.message || 'Invalid application image.' });
            res.redirect(303, `/admin/applications/${req.params.id}/edit`);
            return;
        }
        const application = store.playerApplications.find((item) => item.id === Number(req.params.id));
        if (!application) {
            res.redirect(303, '/admin/applications');
            return;
        }
        let phoneDigits = String(req.body?.phone ?? '').replace(/\D+/g, '');
        if (phoneDigits.startsWith('88') && phoneDigits.length === 13)
            phoneDigits = phoneDigits.slice(2);
        const name = String(req.body?.name ?? '').trim();
        if (!name) {
            setAdminFlash(res, { error: 'Applicant name is required.' });
            res.redirect(303, `/admin/applications/${req.params.id}/edit`);
            return;
        }
        if (!/^01\d{9}$/.test(phoneDigits)) {
            setAdminFlash(res, { error: 'Enter a valid 11-digit Bangladesh mobile number.' });
            res.redirect(303, `/admin/applications/${req.params.id}/edit`);
            return;
        }
        const input = buildApplicationFormData(req);
        input.phone = `+88${phoneDigits}`;
        if (req.file)
            input.photo = `uploads/applications/${req.file.filename}`;
        store.updatePlayerApplication(application.id, input);
        setAdminFlash(res, { success: 'Registration updated.' });
        res.redirect(303, '/admin/applications');
    });
});
router.post('/applications/:id/add-to-players', (req, res) => {
    const result = store.addPlayerFromApplication(Number(req.params.id));
    if (!result.ok) {
        setAdminFlash(res, { error: result.message || 'Registration not found.' });
    }
    else if (result.alreadyAdded && result.player) {
        setAdminFlash(res, { success: `"${result.player.name}" is already in the Players list.` });
    }
    else if (result.player) {
        setAdminFlash(res, { success: `Player "${result.player.name}" added to Players list.` });
    }
    res.redirect(303, '/admin/applications');
});
router.post('/applications/:id/remove-from-players', (req, res) => {
    const result = store.removePlayerFromApplication(Number(req.params.id));
    if (!result.ok) {
        setAdminFlash(res, { error: result.message || 'Registration not found.' });
    }
    else {
        setAdminFlash(res, { success: 'Player returned to registrations.' });
    }
    res.redirect(303, '/admin/applications');
});
router.post('/applications/:id/delete', (req, res) => {
    store.deleteApplication(Number(req.params.id));
    setAdminFlash(res, { success: 'Application deleted.' });
    res.redirect(303, '/admin/applications');
});
router.get('/pages/about', (_req, res) => {
    const sections = [
        { key: 'about_who_text', label: t('en', 'site.about.who_we_are'), rows: 6 },
        { key: 'about_believe_text', label: t('en', 'site.about.believe'), rows: 3 },
        { key: 'about_mission_text', label: t('en', 'site.about.mission'), rows: 3 },
        { key: 'about_vision_text', label: t('en', 'site.about.vision'), rows: 3 },
        { key: 'about_home_text', label: t('en', 'site.about.home_ground'), rows: 3 },
    ].map((s) => {
        const shortKey = s.key.replace(/^about_/, '');
        return {
            ...s,
            en: store.getSetting(s.key) ?? t('en', `site.about.${shortKey}`),
            bn: store.getSetting(`${s.key}_bn`) ?? t('bn', `site.about.${shortKey}`),
        };
    });
    let customSections = [];
    try {
        const parsed = JSON.parse(store.getSetting('about_custom_sections', '[]') ?? '[]');
        if (Array.isArray(parsed)) {
            customSections = parsed.map((sec) => ({
                title: String(sec.title ?? ''),
                title_bn: String(sec.title_bn ?? ''),
                body: String(sec.body ?? ''),
                body_bn: String(sec.body_bn ?? ''),
            }));
        }
    }
    catch {
        customSections = [];
    }
    const defaultAboutImage = 'images/about/about-1760654278-9326.webp';
    const currentAboutImage = store.getSetting('about_image', defaultAboutImage) || defaultAboutImage;
    res.render('backend/pages/about', {
        sections,
        since: store.getSetting('about_since') ?? '2004',
        aboutImage: currentAboutImage,
        defaultAboutImage,
        customSections,
    });
});
router.post('/pages/about', (req, res) => {
    aboutUpload.single('about_image')(req, res, (uploadErr) => {
        if (uploadErr) {
            setAdminFlash(res, { error: uploadErr.message || 'Invalid image upload.' });
            res.redirect(303, '/admin/pages/about');
            return;
        }
        const body = (req.body ?? {});
        store.setSetting('about_since', body.about_since ? String(body.about_since) : null, true);
        for (const key of ['about_who_text', 'about_believe_text', 'about_mission_text', 'about_vision_text', 'about_home_text']) {
            if (body[key] !== undefined)
                store.setSetting(key, String(body[key]), true);
            if (body[`${key}_bn`] !== undefined)
                store.setSetting(`${key}_bn`, String(body[`${key}_bn`]), true);
        }
        if (body.reset_about_image === '1' || body.reset_about_image === 'on') {
            store.deleteSetting('about_image', true);
        }
        else if (req.file) {
            store.setSetting('about_image', `images/about/${req.file.filename}`, true);
        }
        const rawSections = parseRepeaterArray(body.custom_sections);
        const cleanedSections = rawSections
            .map((sec) => ({
            title: String(sec.title ?? '').trim(),
            title_bn: String(sec.title_bn ?? '').trim(),
            body: String(sec.body ?? '').trim(),
            body_bn: String(sec.body_bn ?? '').trim(),
        }))
            .filter((sec) => sec.title !== '' || sec.body !== '' || sec.title_bn !== '' || sec.body_bn !== '');
        store.setSetting('about_custom_sections', JSON.stringify(cleanedSections), true);
        store.saveSeed();
        setAdminFlash(res, { success: 'About page updated.' });
        res.redirect(303, '/admin/pages/about');
    });
});
router.get('/pages/contact', (_req, res) => {
    res.render('backend/pages/contact', {
        location: store.getSetting('contact_location') ?? 'East Shewrapara, Begum Rokeya Sarani, Mirpur, Dhaka - 1216, Bangladesh',
        locationBn: store.getSetting('contact_location_bn') ?? 'পূর্ব শেওড়াপাড়া, বেগম রোকেয়া সরণি, মিরপুর, ঢাকা - ১২১৬, বাংলাদেশ',
        phone: store.getSetting('contact_phone') ?? '01674297522',
        email: store.getSetting('contact_email') ?? 'info@rcb.com.bd',
        whatsapp: store.getSetting('contact_whatsapp') ?? 'https://wa.link/c1y139',
    });
});
router.post('/pages/contact', (req, res) => {
    for (const key of ['contact_location', 'contact_location_bn', 'contact_phone', 'contact_email', 'contact_whatsapp']) {
        if (req.body?.[key] !== undefined)
            store.setSetting(key, String(req.body[key]), true);
    }
    if (req.body?.contact_location !== undefined)
        store.setSetting('site_address', String(req.body.contact_location), true);
    if (req.body?.contact_location_bn !== undefined)
        store.setSetting('site_address_bn', String(req.body.contact_location_bn), true);
    if (req.body?.contact_phone !== undefined)
        store.setSetting('site_phone', String(req.body.contact_phone), true);
    if (req.body?.contact_email !== undefined)
        store.setSetting('site_email', String(req.body.contact_email), true);
    store.saveSeed();
    setAdminFlash(res, { success: 'Contact page updated.' });
    res.redirect(303, '/admin/pages/contact');
});
router.get('/users', (_req, res) => {
    const users = [...store.users]
        .sort((a, b) => a.id - b.id)
        .map((u) => {
        const role = store.getUserRole(u);
        return {
            ...u,
            role: role?.name ?? 'User',
            roleId: u.role_id,
            avatarUrl: store.getUserAvatarUrl(u),
            permissionCount: store.getUserPermissionIds(u.id).length,
        };
    });
    res.render('backend/users/index', { users });
});
router.get('/users/create', (_req, res) => {
    res.render('backend/users/form', {
        user: null,
        roles: [...store.roles].sort((a, b) => a.sort_order - b.sort_order),
        permissions: [...store.permissions].sort((a, b) => a.sort_order - b.sort_order),
        assignedPermissionIds: [],
    });
});
router.post('/users', (req, res) => {
    avatarUpload.single('avatarFile')(req, res, (uploadErr) => {
        if (uploadErr) {
            setAdminFlash(res, { error: uploadErr.message || 'Image upload failed.' });
            res.redirect(303, '/admin/users/create');
            return;
        }
        const name = String(req.body?.name ?? '').trim();
        const email = String(req.body?.email ?? '').trim();
        const password = String(req.body?.password ?? '');
        if (!name || !email) {
            setAdminFlash(res, { error: 'Name and Email are required.' });
            res.redirect(303, '/admin/users/create');
            return;
        }
        if (password.length < 8) {
            setAdminFlash(res, { error: 'Password must be at least 8 characters.' });
            res.redirect(303, '/admin/users/create');
            return;
        }
        const permIds = parseIdArray(req.body?.permissions ?? req.body?.['permissions[]']);
        const avatarPath = req.file ? `images/avatars/${req.file.filename}` : null;
        store.saveUser(null, {
            name,
            email,
            role_id: req.body?.role_id ? Number(req.body.role_id) : 4,
            is_active: req.body?.is_active === '1' || req.body?.is_active === 'on' || req.body?.is_active === undefined,
            avatar: avatarPath,
            password: hashPassword(password),
            permission_ids: permIds,
        });
        setAdminFlash(res, { success: `User "${name}" created.` });
        res.redirect(303, '/admin/users');
    });
});
router.get('/users/:id/edit', (req, res) => {
    const u = store.usersById.get(Number(req.params.id));
    if (!u) {
        setAdminFlash(res, { error: 'User not found.' });
        res.redirect('/admin/users');
        return;
    }
    res.render('backend/users/form', {
        user: u,
        roles: [...store.roles].sort((a, b) => a.sort_order - b.sort_order),
        permissions: [...store.permissions].sort((a, b) => a.sort_order - b.sort_order),
        assignedPermissionIds: store.getUserPermissionIds(u.id),
    });
});
router.post('/users/:id', (req, res) => {
    const id = Number(req.params.id);
    const existing = store.usersById.get(id);
    if (!existing) {
        setAdminFlash(res, { error: 'User not found.' });
        res.redirect(303, '/admin/users');
        return;
    }
    avatarUpload.single('avatarFile')(req, res, (uploadErr) => {
        if (uploadErr) {
            setAdminFlash(res, { error: uploadErr.message || 'Image upload failed.' });
            res.redirect(303, `/admin/users/${id}/edit`);
            return;
        }
        const name = String(req.body?.name ?? existing.name).trim();
        const email = String(req.body?.email ?? existing.email).trim();
        const password = String(req.body?.password ?? '');
        if (password && password.length < 8) {
            setAdminFlash(res, { error: 'Password must be at least 8 characters.' });
            res.redirect(303, `/admin/users/${id}/edit`);
            return;
        }
        const permIds = parseIdArray(req.body?.permissions ?? req.body?.['permissions[]']);
        const avatarPath = req.file ? `images/avatars/${req.file.filename}` : existing.avatar;
        store.saveUser(id, {
            name,
            email,
            role_id: req.body?.role_id ? Number(req.body.role_id) : existing.role_id,
            is_active: req.body?.is_active === '1' || req.body?.is_active === 'on',
            avatar: avatarPath,
            password: password ? hashPassword(password) : undefined,
            permission_ids: permIds,
        });
        setAdminFlash(res, { success: `User "${name}" updated.` });
        res.redirect(303, '/admin/users');
    });
});
router.post('/users/:id/delete', (req, res) => {
    const ok = store.deleteUser(Number(req.params.id));
    setAdminFlash(res, ok ? { success: 'User deleted.' } : { error: 'Cannot delete primary Super Admin user.' });
    res.redirect(303, '/admin/users');
});
router.get('/roles', (_req, res) => {
    const roles = [...store.roles]
        .sort((a, b) => a.sort_order - b.sort_order)
        .map((r) => ({
        ...r,
        userCount: store.users.filter((u) => u.role_id === r.id).length,
        permissionCount: store.rolePermissions.filter((rp) => rp.role_id === r.id).length,
    }));
    res.render('backend/roles/index', { roles });
});
router.get('/permissions', (_req, res) => {
    const permissions = [...store.permissions].sort((a, b) => a.sort_order - b.sort_order);
    res.render('backend/permissions/index', { permissions });
});
// ========================
// SETTINGS & DATABASE EXPORT
// ========================
router.get('/setting', (_req, res) => {
    res.redirect('/admin/settings');
});
router.get('/settings', (_req, res) => {
    const cfg = store.getSiteConfig('en');
    const customSettings = store.getCustomSettings(RESERVED_SITE_SETTING_KEYS);
    res.render('backend/settings/form', {
        settings: cfg,
        hasCustomLogo: Boolean(store.getSetting('site_logo')),
        hasCustomFavicon: Boolean(store.getSetting('site_favicon')),
        customSettings,
    });
});
router.post('/settings', (req, res) => {
    settingsUpload.fields([
        { name: 'logo', maxCount: 1 },
        { name: 'favIcon', maxCount: 1 },
    ])(req, res, (uploadErr) => {
        if (uploadErr) {
            setAdminFlash(res, { error: uploadErr.message || 'Invalid image upload.' });
            res.redirect(303, '/admin/settings');
            return;
        }
        const body = (req.body ?? {});
        const files = (req.files ?? {});
        const siteName = String(body.site_name ?? '').trim();
        const email = String(body.email ?? '').trim();
        const address = String(body.address ?? '').trim();
        const phone = String(body.phone ?? '').trim();
        const facebook = String(body.facebook ?? '').trim();
        const twitter = String(body.twitter ?? '').trim();
        const youtube = String(body.youtube ?? '').trim();
        const instagram = String(body.instagram ?? '').trim();
        const linkedin = String(body.linkedin ?? '').trim();
        const whatsapp = String(body.whatsapp ?? '').trim();
        if (email !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            setAdminFlash(res, { error: 'Please enter a valid email address.' });
            res.redirect(303, '/admin/settings');
            return;
        }
        store.setSetting('site_name', siteName, true);
        store.setSetting('site_email', email, true);
        store.setSetting('contact_email', email, true);
        store.setSetting('site_address', address, true);
        store.setSetting('contact_location', address, true);
        store.setSetting('site_phone', phone, true);
        store.setSetting('contact_phone', phone, true);
        store.setSetting('social_facebook', facebook, true);
        store.setSetting('social_twitter', twitter, true);
        store.setSetting('social_youtube', youtube, true);
        store.setSetting('social_instagram', instagram, true);
        store.setSetting('social_linkedin', linkedin, true);
        store.setSetting('contact_whatsapp', whatsapp, true);
        // Logo upload / delete
        const logoFile = files.logo?.[0];
        if (logoFile) {
            store.setSetting('site_logo', `images/settings/${logoFile.filename}`, true);
        }
        else if (body.remove_logo === '1') {
            store.deleteSetting('site_logo', true);
        }
        // FavIcon upload / delete
        const favFile = files.favIcon?.[0];
        if (favFile) {
            store.setSetting('site_favicon', `images/settings/${favFile.filename}`, true);
        }
        else if (body.remove_favIcon === '1') {
            store.deleteSetting('site_favicon', true);
        }
        // Custom key-value settings (Add / Edit / Delete)
        const rawCustomKeys = body['custom_keys[]'] ?? body.custom_keys;
        const rawCustomValues = body['custom_values[]'] ?? body.custom_values;
        const customKeys = Array.isArray(rawCustomKeys)
            ? rawCustomKeys.map((k) => String(k ?? '').trim())
            : rawCustomKeys !== undefined
                ? [String(rawCustomKeys ?? '').trim()]
                : [];
        const customValues = Array.isArray(rawCustomValues)
            ? rawCustomValues.map((v) => String(v ?? ''))
            : rawCustomValues !== undefined
                ? [String(rawCustomValues ?? '')]
                : [];
        // Remove existing non-reserved custom keys so deleted rows are removed
        for (const existingCustom of store.getCustomSettings(RESERVED_SITE_SETTING_KEYS)) {
            store.deleteSetting(existingCustom.key, true);
        }
        for (let i = 0; i < customKeys.length; i += 1) {
            const k = customKeys[i]
                .toLowerCase()
                .replace(/[^a-z0-9_.-]+/g, '_')
                .replace(/^_+|_+$/g, '');
            const v = String(customValues[i] ?? '').trim();
            if (!k || RESERVED_SITE_SETTING_KEYS.has(k))
                continue;
            store.setSetting(k, v, true);
        }
        store.saveSeed();
        setAdminFlash(res, { success: 'Site settings updated successfully.' });
        res.redirect(303, '/admin/settings');
    });
});
router.get(['/database-export', '/database/export.sql'], (_req, res) => {
    const sql = buildUpdatedSqlDump();
    writeUpdatedSqlFile();
    res.setHeader('Content-Type', 'application/sql; charset=UTF-8');
    res.setHeader('Content-Disposition', 'attachment; filename="rcb_database_updated.sql"');
    res.send(sql);
});
router.get('/database/export.json', (_req, res) => {
    store.saveSeed();
    const seedFile = path.resolve(process.cwd(), 'data', 'seed.json');
    const content = fs.existsSync(seedFile) ? fs.readFileSync(seedFile, 'utf8') : '{}';
    res.setHeader('Content-Type', 'application/json; charset=UTF-8');
    res.setHeader('Content-Disposition', 'attachment; filename="seed.json"');
    res.send(content);
});
export default router;
