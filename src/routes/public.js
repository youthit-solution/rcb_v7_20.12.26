import fs from 'node:fs';
import path from 'node:path';
import crypto from 'node:crypto';
import { Router } from 'express';
import multer from 'multer';
import { calcAge, formatDate, parseDate, t, toIsoString } from '../i18n.js';
import { normalizeAssetPath, normalizeBool, store } from '../store.js';
import { buildLiveSnapshot, buildPlayerStatistics, buildRecords, buildScorecard, buildTeamLeaders, buildTeams, getMatchesByStatus, paginate, searchAll, } from '../services/cricket.js';
import { sanitizeRichText, slugify, strLimit } from '../utils.js';
const router = Router();
const uploadDir = path.resolve(process.cwd(), 'public', 'uploads', 'applications');
const upload = multer({
    storage: multer.diskStorage({
        destination: (_req, _file, cb) => {
            try {
                fs.mkdirSync(uploadDir, { recursive: true });
                cb(null, uploadDir);
            }
            catch (err) {
                cb(err, uploadDir);
            }
        },
        filename: (_req, file, cb) => {
            const ext = path.extname(file.originalname || '').toLowerCase() || '.jpg';
            const rand = crypto.randomBytes(3).toString('hex');
            cb(null, `application_${Date.now()}_${rand}${ext}`);
        },
    }),
    limits: { fileSize: 4 * 1024 * 1024 },
    fileFilter: (_req, file, cb) => {
        if (/^image\//i.test(file.mimetype))
            cb(null, true);
        else
            cb(new Error('Only image files are allowed'));
    },
});
function sortPlayersDefault(a, b) {
    return (Number(normalizeBool(b.is_captain)) - Number(normalizeBool(a.is_captain)) ||
        Number(normalizeBool(b.is_vice_captain)) - Number(normalizeBool(a.is_vice_captain)) ||
        a.id - b.id);
}
function readFlash(req, res) {
    const raw = req.cookies?.rcb_flash;
    if (!raw)
        return {};
    res.clearCookie('rcb_flash');
    try {
        return JSON.parse(String(raw));
    }
    catch {
        return {};
    }
}
function setFlash(res, data) {
    res.cookie('rcb_flash', JSON.stringify(data), {
        httpOnly: true,
        sameSite: 'lax',
        maxAge: 60_000,
    });
}
// SEO: sitemap.xml & robots.txt
router.get('/sitemap.xml', (req, res) => {
    const baseUrl = res.locals.baseUrl;
    const urls = [];
    const staticPaths = [
        ['/', '1.0'],
        ['/fixtures', '0.9'],
        ['/players', '0.9'],
        ['/news', '0.9'],
        ['/teams', '0.8'],
        ['/gallery', '0.7'],
        ['/gallery/videos', '0.6'],
        ['/records', '0.7'],
        ['/sponsors', '0.6'],
        ['/about', '0.7'],
        ['/contact', '0.6'],
        ['/be-a-player', '0.6'],
        ['/privacy', '0.3'],
        ['/terms', '0.3'],
    ];
    for (const [p, priority] of staticPaths) {
        urls.push({ loc: `${baseUrl}${p === '/' ? '' : p}` || `${baseUrl}/`, lastmod: null, priority });
    }
    const newsSorted = [...store.newsPosts]
        .filter((n) => n.published_at)
        .sort((a, b) => String(b.published_at ?? '').localeCompare(String(a.published_at ?? '')));
    for (const post of newsSorted) {
        urls.push({
            loc: `${baseUrl}/news/detail/${encodeURIComponent(post.slug)}`,
            lastmod: toIsoString(post.updated_at ?? post.published_at),
            priority: '0.8',
        });
    }
    const playersSorted = [...store.players].sort((a, b) => a.id - b.id);
    for (const player of playersSorted) {
        urls.push({
            loc: `${baseUrl}/player/profile/${encodeURIComponent(store.getPlayerSlug(player))}`,
            lastmod: toIsoString(player.updated_at),
            priority: '0.6',
        });
    }
    const teamsSorted = [...store.teams].sort((a, b) => a.id - b.id);
    for (const team of teamsSorted) {
        urls.push({
            loc: `${baseUrl}/teams/profile/${encodeURIComponent(team.slug)}`,
            lastmod: toIsoString(team.updated_at),
            priority: '0.6',
        });
    }
    const validMatches = [...store.matches]
        .filter((m) => ['upcoming', 'live', 'completed'].includes(m.status))
        .sort((a, b) => String(b.match_date ?? '').localeCompare(String(a.match_date ?? '')));
    for (const m of validMatches) {
        urls.push({
            loc: `${baseUrl}/scoreboard/${encodeURIComponent(store.getScoreboardRouteKey(m))}`,
            lastmod: toIsoString(m.updated_at),
            priority: '0.8',
        });
    }
    res.setHeader('Content-Type', 'application/xml; charset=UTF-8');
    res.render('sitemap', { urls });
});
router.get('/robots.txt', (_req, res) => {
    const baseUrl = res.locals.baseUrl;
    const content = [
        'User-agent: *',
        'Allow: /',
        'Disallow: /admin',
        'Disallow: /search',
        '',
        `Sitemap: ${baseUrl}/sitemap.xml`,
        '',
    ].join('\n');
    res.type('text/plain; charset=UTF-8').send(content);
});
// Redirect aliases
router.get('/login', (_req, res) => res.redirect('/admin/tournaments'));
router.get('/dashboard', (_req, res) => res.redirect('/admin/tournaments'));
// Home
router.get('/', (_req, res) => {
    res.locals.routeName = 'home';
    const rcbId = store.rcbTeam?.id;
    const players = store.players
        .filter((p) => normalizeBool(p.frontend_show) && (!rcbId || p.team_id === rcbId))
        .sort(sortPlayersDefault)
        .slice(0, 12);
    const sliders = store.sliders
        .filter((s) => normalizeBool(s.is_active))
        .sort((a, b) => a.sort_order - b.sort_order || a.id - b.id);
    const liveMatches = getMatchesByStatus('live').slice(0, 3);
    const latestResults = getMatchesByStatus('completed').slice(0, 3);
    const upcomingMatches = getMatchesByStatus('upcoming').slice(0, 3);
    const latestNews = [...store.newsPosts]
        .sort((a, b) => String(b.published_at ?? '').localeCompare(String(a.published_at ?? '')))
        .slice(0, 3);
    const sponsors = [...store.sponsors].sort((a, b) => a.sort_order - b.sort_order || a.id - b.id);
    res.render('frontend/home', {
        sliders,
        liveMatches,
        latestResults,
        upcomingMatches,
        latestNews,
        players,
        sponsors,
    });
});
// Fixtures & Matches
router.get('/fixtures', (req, res) => {
    res.locals.routeName = 'fixtures.index';
    const status = String(req.query.status ?? 'all');
    const allMatches = getMatchesByStatus(status);
    const hasLiveMatches = store.matches.some((m) => m.status === 'live');
    const matches = paginate(allMatches, req.query.page, 9, '/fixtures', req.query);
    res.render('frontend/fixtures', {
        status,
        hasLiveMatches,
        matches,
    });
});
router.get('/matches', (req, res) => {
    const qs = new URLSearchParams(req.query).toString();
    res.redirect(qs ? `/fixtures?${qs}` : '/fixtures');
});
router.get('/scoreboard/:match', (req, res) => {
    res.locals.routeName = 'scoreboard.show';
    const locale = res.locals.locale;
    const match = store.resolveMatch(req.params.match);
    if (!match) {
        res.status(404).render('frontend/errors/404');
        return;
    }
    const session = store.liveSessionByMatch.get(match.id);
    const liveState = session && session.status !== 'setup' ? buildLiveSnapshot(match, locale) : { available: false };
    const scorecard = buildScorecard(match, locale, liveState);
    res.render('frontend/scoreboard/show', {
        match,
        scorecard,
        liveState,
    });
});
router.get('/matches/:match', (req, res) => {
    res.redirect(`/scoreboard/${encodeURIComponent(req.params.match)}`);
});
router.get('/live-score/:match', (req, res) => {
    res.locals.routeName = 'live-score.show';
    const locale = res.locals.locale;
    const match = store.resolveMatch(req.params.match);
    if (!match) {
        res.status(404).render('frontend/errors/404');
        return;
    }
    const liveState = buildLiveSnapshot(match, locale);
    if (!liveState.available || liveState.status === 'setup') {
        res.status(404).render('frontend/errors/404');
        return;
    }
    res.render('frontend/live-score/show', {
        match,
        liveState,
        rcbTeam: store.rcbTeam,
    });
});
router.get('/live-score/:match/data', (req, res) => {
    const locale = res.locals.locale;
    const match = store.resolveMatch(req.params.match);
    if (!match) {
        res.status(404).json({ error: 'Match not found' });
        return;
    }
    const snapshot = buildLiveSnapshot(match, locale);
    if (!snapshot.available || snapshot.status === 'setup') {
        res.status(404).json({ error: 'Live score not available' });
        return;
    }
    res.json(snapshot);
});
// Players
router.get('/players', (req, res) => {
    res.locals.routeName = 'players.index';
    const role = req.query.role ? String(req.query.role) : '';
    const rcbId = store.rcbTeam?.id;
    let list = store.players.filter((p) => normalizeBool(p.frontend_show) && (!rcbId || p.team_id === rcbId));
    if (role) {
        list = list.filter((p) => p.role === role);
    }
    list.sort(sortPlayersDefault);
    const players = paginate(list, req.query.page, 12, '/players', req.query);
    res.render('frontend/players/index', { role, players });
});
router.get('/player/profile/:player', (req, res) => {
    res.locals.routeName = 'players.profile';
    const locale = res.locals.locale;
    const player = store.resolvePlayer(req.params.player);
    if (!player) {
        res.status(404).render('frontend/errors/404');
        return;
    }
    const canonicalSlug = store.getPlayerSlug(player);
    if (req.params.player !== canonicalSlug) {
        res.redirect(`/player/profile/${encodeURIComponent(canonicalSlug)}`);
        return;
    }
    const stats = buildPlayerStatistics(player, locale);
    const district = player.district_id ? store.locationsById.get(player.district_id) : undefined;
    const thana = player.thana_id ? store.locationsById.get(player.thana_id) : undefined;
    res.render('frontend/players/profile', {
        player,
        stats,
        districtName: district ? (locale === 'bn' && district.name_bn ? district.name_bn : district.name) : null,
        thanaName: thana ? (locale === 'bn' && thana.name_bn ? thana.name_bn : thana.name) : null,
    });
});
router.get('/players/profile/:player', (req, res) => {
    res.redirect(`/player/profile/${encodeURIComponent(req.params.player)}`);
});
router.get('/players/:player', (req, res) => {
    res.redirect(`/player/profile/${encodeURIComponent(req.params.player)}`);
});
// News
router.get('/news', (req, res) => {
    res.locals.routeName = 'news.index';
    const sorted = [...store.newsPosts].sort((a, b) => String(b.published_at ?? '').localeCompare(String(a.published_at ?? '')));
    const posts = paginate(sorted, req.query.page, 9, '/news', req.query);
    res.render('frontend/news/index', { posts });
});
router.get('/news/detail/:post', (req, res) => {
    res.locals.routeName = 'news.show';
    const param = req.params.post;
    const post = store.newsBySlug.get(param) ??
        (/^\d+$/.test(param) ? store.newsPosts.find((p) => p.id === Number(param)) : undefined);
    if (!post) {
        res.status(404).render('frontend/errors/404');
        return;
    }
    const related = [...store.newsPosts]
        .filter((p) => p.id !== post.id)
        .sort((a, b) => String(b.published_at ?? '').localeCompare(String(a.published_at ?? '')))
        .slice(0, 3);
    res.render('frontend/news/detail', { post, related });
});
// Sponsors
router.get('/sponsors', (_req, res) => {
    res.locals.routeName = 'sponsors.index';
    const sponsors = [...store.sponsors].sort((a, b) => a.sort_order - b.sort_order || a.id - b.id);
    res.render('frontend/sponsors/index', { sponsors });
});
// Static/info pages
router.get('/about', (_req, res) => {
    res.locals.routeName = 'pages.about';
    const locale = res.locals.locale;
    const bn = locale === 'bn';
    const completed = getMatchesByStatus('completed');
    let customSections = [];
    try {
        const parsed = JSON.parse(store.getSetting('about_custom_sections', '[]') ?? '[]');
        if (Array.isArray(parsed)) {
            customSections = parsed.map((sec) => ({
                title: bn && String(sec.title_bn ?? '').trim() !== ''
                    ? String(sec.title_bn)
                    : String(sec.title ?? ''),
                body: bn && String(sec.body_bn ?? '').trim() !== ''
                    ? String(sec.body_bn)
                    : String(sec.body ?? ''),
            }));
        }
    }
    catch {
        customSections = [];
    }
    res.render('frontend/pages/about', {
        matchesPlayed: completed.length,
        wins: completed.filter((m) => normalizeBool(m.won)).length,
        playerCount: (() => {
            const rcbId = store.rcbTeam?.id ?? 1;
            return store.players.filter((pl) => pl.team_id === rcbId).length;
        })(),
        whoHtml: sanitizeRichText(store.getSetting(bn ? 'about_who_text_bn' : 'about_who_text', t(locale, 'site.about.who_text'))),
        believeText: store.getSetting(bn ? 'about_believe_text_bn' : 'about_believe_text', t(locale, 'site.about.believe_text')),
        missionText: store.getSetting(bn ? 'about_mission_text_bn' : 'about_mission_text', t(locale, 'site.about.mission_text')),
        visionText: store.getSetting(bn ? 'about_vision_text_bn' : 'about_vision_text', t(locale, 'site.about.vision_text')),
        homeText: store.getSetting(bn ? 'about_home_text_bn' : 'about_home_text', t(locale, 'site.about.home_text')),
        since: store.getSetting('about_since', '2004'),
        aboutImage: store.getSetting('about_image', 'images/about/about-1760654278-9326.webp'),
        customSections,
    });
});
router.get('/gallery', (req, res) => {
    res.locals.routeName = 'pages.gallery';
    const sorted = store.galleryPhotos
        .filter((g) => g.type === 'photo')
        .sort((a, b) => String(b.date ?? '').localeCompare(String(a.date ?? '')) ||
        a.sort_order - b.sort_order ||
        a.id - b.id);
    const photos = paginate(sorted, req.query.page, 12, '/gallery', req.query);
    res.render('frontend/pages/gallery', { photos });
});
router.get('/gallery/videos', (req, res) => {
    res.locals.routeName = 'pages.gallery-videos';
    const sorted = store.galleryPhotos
        .filter((g) => g.type === 'video')
        .sort((a, b) => String(b.date ?? '').localeCompare(String(a.date ?? '')) ||
        a.sort_order - b.sort_order ||
        a.id - b.id);
    const videos = paginate(sorted, req.query.page, 9, '/gallery/videos', req.query);
    res.render('frontend/pages/gallery-videos', { videos });
});
router.get('/records', (req, res) => {
    res.locals.routeName = 'pages.records';
    const locale = res.locals.locale;
    const rec = buildRecords(locale);
    const opponents = paginate(rec.opponents, req.query.page, 10, '/records', req.query);
    res.render('frontend/pages/records', {
        opponents,
        totalMatches: rec.totalMatches,
        totalWins: rec.totalWins,
        totalLosses: rec.totalLosses,
        totalDraws: rec.totalDraws,
        winPercentage: rec.winPercentage,
        rcbId: store.rcbTeam?.id ?? 1,
    });
});
router.get('/teams', (_req, res) => {
    res.locals.routeName = 'pages.teams';
    const locale = res.locals.locale;
    const teams = buildTeams(locale);
    res.render('frontend/pages/teams', { teams: Object.values(teams) });
});
router.get('/teams/profile/:team', (req, res) => {
    res.locals.routeName = 'teams.profile';
    const locale = res.locals.locale;
    const teams = buildTeams(locale);
    const raw = req.params.team;
    let slug = raw;
    if (/^\d+$/.test(raw)) {
        const found = Object.entries(teams).find(([, td]) => td.id != null && String(td.id) === raw);
        if (found)
            slug = found[0];
    }
    if (!(slug in teams)) {
        res.status(404).render('frontend/errors/404');
        return;
    }
    if (raw !== slug) {
        res.redirect(`/teams/profile/${encodeURIComponent(slug)}`);
        return;
    }
    const teamData = teams[slug];
    const dbTeam = store.teamsBySlug.get(slug);
    let players = [];
    if (dbTeam) {
        players = store.players
            .filter((p) => p.team_id === dbTeam.id && normalizeBool(p.frontend_show))
            .sort(sortPlayersDefault);
    }
    else if (teamData.is_rcb) {
        players = store.players.filter((p) => normalizeBool(p.frontend_show)).sort(sortPlayersDefault);
    }
    const teamMatches = store.matches
        .filter((m) => {
        if (teamData.is_rcb)
            return m.opponent_name != null && m.opponent_name !== '';
        return (teamData.id != null && m.opponent_team_id === teamData.id) || m.opponent_name === teamData.name;
    })
        .sort((a, b) => (b.match_number ?? 0) - (a.match_number ?? 0) ||
        String(b.match_date ?? '').localeCompare(String(a.match_date ?? '')));
    res.render('frontend/teams/profile', {
        team: teamData,
        players,
        leaders: buildTeamLeaders(players),
        teamMatches,
    });
});
router.get('/teams/:team', (req, res) => {
    res.redirect(`/teams/profile/${encodeURIComponent(req.params.team)}`);
});
router.get('/privacy', (_req, res) => {
    res.locals.routeName = 'pages.privacy';
    res.render('frontend/pages/privacy');
});
router.get('/terms', (_req, res) => {
    res.locals.routeName = 'pages.terms';
    res.render('frontend/pages/terms');
});
router.get('/contact', (_req, res) => {
    res.locals.routeName = 'pages.contact';
    const locale = res.locals.locale;
    const cfg = store.getSiteConfig(locale);
    res.render('frontend/pages/contact', {
        location: cfg.address,
        phone: cfg.phone,
        email: cfg.email,
        whatsapp: cfg.whatsapp,
    });
});
// Be A Player
router.get('/be-a-player', (req, res) => {
    res.locals.routeName = 'be-a-player.create';
    const flash = readFlash(req, res);
    const districts = store.locations
        .filter((l) => l.type === 'district' && normalizeBool(l.status))
        .sort((a, b) => a.name.localeCompare(b.name));
    const thanas = store.locations
        .filter((l) => l.type === 'thana' && normalizeBool(l.status))
        .sort((a, b) => a.name.localeCompare(b.name));
    res.render('frontend/be-a-player/create', {
        districts,
        thanas,
        success: flash.success ?? null,
        errors: flash.errors ?? {},
        old: flash.old ?? {},
    });
});
router.post('/be-a-player', (req, res) => {
    upload.single('photo')(req, res, (uploadErr) => {
        const locale = res.locals.locale;
        const body = (req.body ?? {});
        // Anti-spam: honeypot field must stay empty; form must take > 2 seconds
        const honeypotFilled = String(body._hp_url ?? '').trim() !== '';
        const startedAt = Number(String(body._started_at ?? '0'));
        const tooFast = startedAt > 0 && Date.now() - startedAt < 2000;
        if (honeypotFilled || tooFast) {
            // Silently pretend success so bots don't learn
            setFlash(res, { success: t(locale, 'site.be_a_player_page.success') });
            res.redirect(303, '/be-a-player');
            return;
        }
        const errors = {};
        if (uploadErr) {
            errors.photo = uploadErr.message || 'Invalid image upload.';
        }
        const name = String(body.name ?? '').trim();
        const phoneRaw = String(body.phone ?? '').trim();
        const email = String(body.email ?? '').trim();
        const dob = String(body.dob ?? '').trim();
        const presentDistrictId = Number(body.present_district_id || 0);
        const presentThanaId = Number(body.present_thana_id || 0);
        const permDistrictId = Number(body.permanent_district_id || 0);
        const permThanaId = Number(body.permanent_thana_id || 0);
        if (!name || name.length > 255) {
            errors.name = 'Full name is required.';
        }
        if (!/^01[0-9]{2}\s?[0-9]{3}\s?[0-9]{4}$/.test(phoneRaw)) {
            errors.phone = t(locale, 'site.be_a_player_page.phone_format_error');
        }
        if (email !== '' && !/^[^@\s]+@gmail\.com$/i.test(email)) {
            errors.email = t(locale, 'site.be_a_player_page.email_format_error');
        }
        if (!dob || !parseDate(dob)) {
            errors.dob = 'Valid date of birth is required.';
        }
        const pDistrict = store.locationsById.get(presentDistrictId);
        if (!pDistrict || pDistrict.type !== 'district' || !normalizeBool(pDistrict.status)) {
            errors.present_district_id = t(locale, 'site.be_a_player_page.invalid_district');
        }
        const pThana = store.locationsById.get(presentThanaId);
        if (!pThana ||
            pThana.type !== 'thana' ||
            !normalizeBool(pThana.status) ||
            pThana.parent_id !== presentDistrictId) {
            errors.present_thana_id = t(locale, 'site.be_a_player_page.thana_must_match_district');
        }
        if (permDistrictId) {
            const d2 = store.locationsById.get(permDistrictId);
            if (!d2 || d2.type !== 'district' || !normalizeBool(d2.status)) {
                errors.permanent_district_id = t(locale, 'site.be_a_player_page.invalid_district');
            }
        }
        if (permThanaId) {
            const t2 = store.locationsById.get(permThanaId);
            if (!t2 || t2.type !== 'thana' || !normalizeBool(t2.status) || t2.parent_id !== permDistrictId) {
                errors.permanent_thana_id = t(locale, 'site.be_a_player_page.thana_must_match_district');
            }
        }
        if (Object.keys(errors).length > 0) {
            setFlash(res, { errors, old: body });
            res.redirect(303, '/be-a-player');
            return;
        }
        const sameAsPresent = body.same_as_present === '1' || body.same_as_present === 'on';
        const photoPath = req.file ? `uploads/applications/${req.file.filename}` : null;
        store.addPlayerApplication({
            name,
            phone: `+88${phoneRaw.replace(/\D+/g, '')}`,
            email: email || null,
            age: calcAge(dob),
            dob,
            preferred_role: body.preferred_role || null,
            jersey_size: body.jersey_size || null,
            batting_style: body.batting_style || null,
            bowling_style: body.bowling_style || null,
            message: body.message || null,
            present_village: body.present_village || null,
            present_district_id: presentDistrictId || null,
            present_thana_id: presentThanaId || null,
            present_post_office: body.present_post_office || null,
            permanent_village: sameAsPresent ? (body.present_village || null) : (body.permanent_village || null),
            permanent_district_id: sameAsPresent ? (presentDistrictId || null) : (permDistrictId || null),
            permanent_thana_id: sameAsPresent ? (presentThanaId || null) : (permThanaId || null),
            permanent_post_office: sameAsPresent
                ? (body.present_post_office || null)
                : (body.permanent_post_office || null),
            nationality: body.nationality || null,
            religion: body.religion || null,
            blood_group: body.blood_group || null,
            height: body.height || null,
            facebook_id: body.facebook_id || null,
            photo: photoPath,
        });
        setFlash(res, { success: t(locale, 'site.be_a_player_page.success') });
        res.redirect(303, '/be-a-player');
    });
});
// Search
router.get('/search/live', (req, res) => {
    const locale = res.locals.locale;
    const query = String(req.query.q ?? '').trim();
    const r = searchAll(query, locale);
    res.json({
        players: r.players.slice(0, 5).map((p) => ({
            url: `/player/profile/${encodeURIComponent(store.getPlayerSlug(p))}`,
            name: store.getPlayerDisplayName(p, locale),
            role: store.getPlayerDisplayRole(p, locale),
            photo: store.getPlayerPhotoUrl(p),
        })),
        teams: r.teams.slice(0, 4).map((tm) => ({
            url: `/teams/profile/${encodeURIComponent(tm.slug)}`,
            name: store.getTeamDisplayName(tm, locale),
            short_name: tm.short_name ?? '',
            logo: store.getTeamLogoUrl(tm),
        })),
        matches: r.matches.slice(0, 5).map((m) => ({
            url: `/scoreboard/${encodeURIComponent(store.getScoreboardRouteKey(m))}`,
            label: `${t(locale, 'site.match')} ${m.match_number ?? ''} ${t(locale, 'site.vs')} ${store.getDisplayOpponentName(m, locale)}`,
            date: formatDate(m.match_date, 'd M Y', 'en'),
        })),
        news: r.news.slice(0, 4).map((n) => ({
            url: `/news/detail/${encodeURIComponent(n.slug)}`,
            title: locale === 'bn' && n.title_bn ? n.title_bn : n.title,
            date: formatDate(n.published_at, 'd M Y', 'en'),
        })),
        gallery: r.gallery.slice(0, 3).map((g) => ({
            url: g.type === 'video' ? '/gallery/videos' : '/gallery',
            title: locale === 'bn' && g.title_bn ? g.title_bn : (g.title || 'RCB'),
            date: g.date ? formatDate(g.date, 'd M Y', locale) : '',
        })),
        sponsors: r.sponsors.slice(0, 3).map((s) => ({
            url: '/sponsors',
            name: locale === 'bn' && s.name_bn ? s.name_bn : s.name,
        })),
        pages: r.pages.slice(0, 3),
    });
});
router.get('/search', (req, res) => {
    res.locals.routeName = 'search';
    const locale = res.locals.locale;
    const query = String(req.query.q ?? '').trim();
    const results = searchAll(query, locale);
    res.render('frontend/search/results', {
        query,
        ...results,
    });
});
router.get('/share-preview', async (req, res) => {
    const rawPath = String(req.query.path ?? '/player/profile/raj-ahmed').trim();
    const targetPath = rawPath.startsWith('/') && !rawPath.startsWith('//') ? rawPath : '/player/profile/raj-ahmed';
    const baseUrl = String(res.locals.baseUrl || '');
    const fullTargetUrl = `${baseUrl}${targetPath}`;
    let ogTitle = '';
    let ogDesc = '';
    let ogImage = '';
    let ogType = 'website';
    try {
        const port = Number(process.env.PORT) || 3000;
        const r = await fetch(`http://127.0.0.1:${port}${targetPath}`, {
            headers: {
                'x-forwarded-host': req.get('host') || '',
                'x-forwarded-proto': req.headers['x-forwarded-proto'] || req.protocol || 'http',
            },
        });
        const html = await r.text();
        const pick = (prop) => {
            const m = html.match(new RegExp(`<meta\\s+(?:property|name)="${prop}"\\s+content="([^"]*)"`, 'i'));
            return m ? m[1] : '';
        };
        ogTitle = pick('og:title');
        ogDesc = pick('og:description');
        ogImage = pick('og:image');
        ogType = pick('og:type') || 'website';
    }
    catch {
        // Fallback cleanly if internal fetch fails
    }
    const samplePlayer = store.players.find((p) => p.photo) ?? store.players[0];
    const sampleTeam = store.teams.find((tm) => !normalizeBool(tm.is_rcb) && tm.logo) ?? store.teams[0];
    const sampleNews = store.newsPosts.find((n) => n.image) ?? store.newsPosts[0];
    res.render('frontend/pages/share-preview', {
        targetPath,
        fullTargetUrl,
        ogTitle,
        ogDesc,
        ogImage,
        ogType,
        sampleLinks: [
            samplePlayer ? { label: `Player: ${samplePlayer.name}`, path: `/player/profile/${encodeURIComponent(store.getPlayerSlug(samplePlayer))}` } : null,
            sampleTeam ? { label: `Team: ${sampleTeam.name}`, path: `/teams/profile/${encodeURIComponent(sampleTeam.slug)}` } : null,
            sampleNews ? { label: `News: ${strLimit(sampleNews.title, 36)}`, path: `/news/detail/${encodeURIComponent(sampleNews.slug)}` } : null,
        ].filter(Boolean),
    });
});
// Unused unused helper check guard: ensure normalizeAssetPath / slugify referenced cleanly
export { normalizeAssetPath };
export default router;
