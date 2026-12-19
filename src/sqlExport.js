import fs from 'node:fs';
import path from 'node:path';
import { store } from './store.js';
const baseSqlPath = path.resolve(process.cwd(), 'public', 'assets', 'aistudio', 'rcb_database__07-12-26__7d1e2d04.sql');
const generatedSqlPath = path.resolve(process.cwd(), 'data', 'rcb_database_updated.sql');
function sqlVal(v) {
    if (v === null || v === undefined)
        return 'NULL';
    if (typeof v === 'number')
        return Number.isFinite(v) ? String(v) : 'NULL';
    const escaped = String(v)
        .replace(/\\/g, '\\\\')
        .replace(/\u0000/g, '\\0')
        .replace(/\n/g, '\\n')
        .replace(/\r/g, '\\r')
        .replace(/'/g, "\\'")
        .replace(/"/g, '\\"')
        .replace(/\x1a/g, '\\Z');
    return `'${escaped}'`;
}
function sqlDate(v) {
    if (!v || String(v).trim() === '')
        return 'NULL';
    let s = String(v).trim();
    if (/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}(:\d{2})?/.test(s)) {
        s = s.replace('T', ' ').replace(/\.\d+Z?$/i, '').replace(/Z$/i, '');
        if (/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/.test(s))
            s += ':00';
    }
    return sqlVal(s);
}
function updateAutoIncrement(source, table, nextId) {
    const safeNext = Math.max(1, Math.floor(nextId));
    const re = new RegExp(`(ALTER TABLE \`${table}\`\\s+MODIFY \`id\` bigint NOT NULL AUTO_INCREMENT,\\s+AUTO_INCREMENT=)(\\d+)(;)`);
    return source.replace(re, (_m, prefix, existing, suffix) => {
        const target = Math.max(Number(existing) || 1, safeNext);
        return `${prefix}${target}${suffix}`;
    });
}
function buildInsertChunks(table, columns, rows, chunkSize = 150) {
    if (rows.length === 0)
        return '';
    const colList = columns.map((c) => `\`${c}\``).join(', ');
    const chunks = [];
    for (let i = 0; i < rows.length; i += chunkSize) {
        const slice = rows.slice(i, i + chunkSize);
        chunks.push(`INSERT INTO \`${table}\` (${colList}) VALUES\n${slice.join(',\n')};`);
    }
    return chunks.join('\n\n');
}
function replaceSqlSection(source, sectionMarker, nextMarker, replacement) {
    const startIdx = source.indexOf(sectionMarker);
    if (startIdx === -1)
        return source;
    const endIdx = source.indexOf(nextMarker, startIdx + sectionMarker.length);
    if (endIdx === -1)
        return source;
    return source.slice(0, startIdx) + replacement + '\n' + source.slice(endIdx);
}
export function buildUpdatedSqlDump() {
    const baseSql = fs.existsSync(baseSqlPath) ? fs.readFileSync(baseSqlPath, 'utf8') : '';
    const matchesSchemaAndData = [
        '-- Table structure for table `matches`',
        '--',
        '',
        'CREATE TABLE `matches` (',
        '  `id` bigint NOT NULL,',
        '  `match_number` bigint DEFAULT NULL,',
        '  `match_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `tournament_id` bigint DEFAULT NULL,',
        '  `opponent_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,',
        '  `opponent_name_bn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `opponent_team_id` bigint DEFAULT NULL,',
        '  `first_team_side` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT \'rcb\',',
        '  `opponent_short_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `opponent_logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `venue` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `match_date` datetime NOT NULL,',
        '  `match_time` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT \'upcoming\',',
        '  `format` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT \'T15\',',
        '  `rcb_score` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `rcb_overs` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `rcb_extras` bigint DEFAULT NULL,',
        '  `opponent_score` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `opponent_overs` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `opponent_extras` bigint DEFAULT NULL,',
        '  `result_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `won` tinyint(1) DEFAULT NULL,',
        '  `match_info` longtext COLLATE utf8mb4_unicode_ci,',
        '  `created_at` datetime DEFAULT NULL,',
        '  `updated_at` datetime DEFAULT NULL,',
        '  `toss_winner_id` bigint DEFAULT NULL,',
        '  `toss_elected` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `winner_team_id` bigint DEFAULT NULL,',
        '  `player_of_match_id` bigint DEFAULT NULL',
        ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;',
        '',
        '--',
        '-- Dumping data for table `matches`',
        '--',
        '',
        buildInsertChunks('matches', [
            'id', 'match_number', 'match_name', 'tournament_id', 'opponent_name', 'opponent_name_bn',
            'opponent_team_id', 'first_team_side', 'opponent_short_name', 'opponent_logo', 'venue',
            'match_date', 'match_time', 'status', 'format', 'rcb_score', 'rcb_overs', 'rcb_extras',
            'opponent_score', 'opponent_overs', 'opponent_extras', 'result_text', 'won', 'match_info',
            'created_at', 'updated_at', 'toss_winner_id', 'toss_elected', 'winner_team_id', 'player_of_match_id',
        ], [...store.matches]
            .sort((a, b) => a.id - b.id)
            .map((m) => `(${[
            sqlVal(m.id),
            sqlVal(m.match_number ?? null),
            sqlVal(m.match_name ?? null),
            sqlVal(m.tournament_id ?? null),
            sqlVal(m.opponent_name ?? ''),
            sqlVal(m.opponent_name_bn ?? null),
            sqlVal(m.opponent_team_id ?? null),
            sqlVal(store.getFirstBattingSide(m)),
            sqlVal(m.opponent_short_name ?? null),
            sqlVal(m.opponent_logo ?? null),
            sqlVal(m.venue ?? null),
            sqlDate(m.match_date),
            sqlVal(m.match_time ?? null),
            sqlVal(m.status || 'upcoming'),
            sqlVal(m.format || 'T15'),
            sqlVal(m.rcb_score ?? null),
            sqlVal(m.rcb_overs ?? null),
            sqlVal(m.rcb_extras ?? null),
            sqlVal(m.opponent_score ?? null),
            sqlVal(m.opponent_overs ?? null),
            sqlVal(m.opponent_extras ?? null),
            sqlVal(m.result_text ?? null),
            sqlVal(m.won === null || m.won === undefined ? null : (m.won ? 1 : 0)),
            sqlVal(m.match_info ?? null),
            sqlDate(m.created_at ?? null),
            sqlDate(m.updated_at ?? null),
            sqlVal(m.toss_winner_id ?? null),
            sqlVal(m.toss_elected ?? null),
            sqlVal(m.winner_team_id ?? null),
            sqlVal(m.player_of_match_id ?? null),
        ].join(', ')})`), 25),
        '',
        '-- --------------------------------------------------------',
        '',
    ].join('\n');
    const squadSection = [
        '-- Table structure for table `match_squad`',
        '--',
        '',
        'CREATE TABLE `match_squad` (',
        '  `id` bigint NOT NULL,',
        '  `match_id` bigint NOT NULL,',
        '  `player_id` bigint NOT NULL,',
        '  `squad_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT \'playing\',',
        '  `position` tinyint UNSIGNED NOT NULL DEFAULT \'0\',',
        '  `created_at` datetime DEFAULT NULL,',
        '  `updated_at` datetime DEFAULT NULL',
        ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;',
        '',
        '--',
        '-- Dumping data for table `match_squad`',
        '--',
        '',
        buildInsertChunks('match_squad', ['id', 'match_id', 'player_id', 'squad_type', 'position', 'created_at', 'updated_at'], [...store.matchSquads]
            .sort((a, b) => a.id - b.id)
            .map((s) => `(${[
            sqlVal(s.id),
            sqlVal(s.match_id),
            sqlVal(s.player_id),
            sqlVal(s.squad_type || 'playing'),
            sqlVal(s.position ?? 0),
            'NOW()',
            'NOW()',
        ].join(', ')})`), 200),
        '',
        '-- --------------------------------------------------------',
        '',
    ].join('\n');
    const playersSection = [
        '-- Table structure for table `players`',
        '--',
        '',
        'CREATE TABLE `players` (',
        '  `id` bigint NOT NULL,',
        '  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,',
        '  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `short_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `jersey_number` bigint DEFAULT NULL,',
        '  `jersey_size` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `height` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `facebook_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `is_captain` tinyint(1) NOT NULL DEFAULT \'0\',',
        '  `is_vice_captain` tinyint(1) NOT NULL DEFAULT \'0\',',
        '  `matches_played` bigint NOT NULL DEFAULT \'0\',',
        '  `runs` bigint NOT NULL DEFAULT \'0\',',
        '  `wickets` bigint NOT NULL DEFAULT \'0\',',
        '  `batting_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `bowling_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `bio` longtext COLLATE utf8mb4_unicode_ci,',
        '  `created_at` datetime DEFAULT NULL,',
        '  `updated_at` datetime DEFAULT NULL,',
        '  `name_bn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `bio_bn` longtext COLLATE utf8mb4_unicode_ci,',
        '  `team_id` bigint DEFAULT NULL,',
        '  `date_of_birth` date DEFAULT NULL,',
        '  `role_icon_id` bigint DEFAULT NULL,',
        '  `district_id` bigint DEFAULT NULL,',
        '  `thana_id` bigint DEFAULT NULL,',
        '  `village` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `post_office` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `religion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `blood_group` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `nationality` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `debut` date DEFAULT NULL,',
        '  `player_tag` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `status` tinyint(1) NOT NULL DEFAULT \'1\',',
        '  `frontend_show` tinyint(1) NOT NULL DEFAULT \'1\'',
        ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;',
        '',
        '--',
        '-- Dumping data for table `players`',
        '--',
        '',
        buildInsertChunks('players', [
            'id', 'name', 'phone', 'email', 'short_name', 'role', 'jersey_number', 'jersey_size', 'height',
            'facebook_id', 'photo', 'is_captain', 'is_vice_captain',
            'matches_played', 'runs', 'wickets', 'batting_style', 'bowling_style', 'bio', 'created_at', 'updated_at',
            'name_bn', 'bio_bn', 'team_id', 'date_of_birth', 'role_icon_id', 'district_id', 'thana_id',
            'village', 'post_office', 'religion', 'blood_group', 'nationality', 'debut', 'player_tag',
            'status', 'frontend_show',
        ], [...store.players]
            .sort((a, b) => a.id - b.id)
            .map((p) => `(${[
            sqlVal(p.id),
            sqlVal(p.name),
            sqlVal(p.phone ?? null),
            sqlVal(p.email ?? null),
            sqlVal(p.short_name ?? null),
            sqlVal(p.role ?? null),
            sqlVal(p.jersey_number ?? null),
            sqlVal(p.jersey_size ?? null),
            sqlVal(p.height ?? null),
            sqlVal(p.facebook_id ?? null),
            sqlVal(p.photo ?? null),
            sqlVal(p.is_captain ? 1 : 0),
            sqlVal(p.is_vice_captain ? 1 : 0),
            sqlVal(p.matches_played ?? 0),
            sqlVal(p.runs ?? 0),
            sqlVal(p.wickets ?? 0),
            sqlVal(p.batting_style ?? null),
            sqlVal(p.bowling_style ?? null),
            sqlVal(p.bio ?? null),
            sqlDate(p.created_at ?? null),
            sqlDate(p.updated_at ?? null),
            sqlVal(p.name_bn ?? null),
            sqlVal(p.bio_bn ?? null),
            sqlVal(p.team_id ?? null),
            sqlDate(p.date_of_birth ?? null),
            sqlVal(p.role_icon_id ?? null),
            sqlVal(p.district_id ?? null),
            sqlVal(p.thana_id ?? null),
            sqlVal(p.village ?? null),
            sqlVal(p.post_office ?? null),
            sqlVal(p.religion ?? null),
            sqlVal(p.blood_group ?? null),
            sqlVal(p.nationality ?? null),
            sqlDate(p.debut ?? null),
            sqlVal(p.player_tag ?? null),
            sqlVal(p.status ? 1 : 0),
            sqlVal(p.frontend_show ? 1 : 0),
        ].join(', ')})`), 120),
        '',
        '-- --------------------------------------------------------',
        '',
    ].join('\n');
    const tournamentsSection = [
        '-- Table structure for table `tournaments`',
        '--',
        '',
        'CREATE TABLE `tournaments` (',
        '  `id` bigint NOT NULL,',
        '  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,',
        '  `name_bn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,',
        '  `season` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `description` longtext COLLATE utf8mb4_unicode_ci,',
        '  `is_active` tinyint(1) NOT NULL DEFAULT \'1\',',
        '  `sort_order` bigint NOT NULL DEFAULT \'0\',',
        '  `created_at` datetime DEFAULT NULL,',
        '  `updated_at` datetime DEFAULT NULL',
        ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;',
        '',
        '--',
        '-- Dumping data for table `tournaments`',
        '--',
        '',
        buildInsertChunks('tournaments', ['id', 'name', 'name_bn', 'slug', 'season', 'description', 'is_active', 'sort_order', 'created_at', 'updated_at'], [...store.tournaments]
            .sort((a, b) => a.id - b.id)
            .map((t) => `(${[
            sqlVal(t.id),
            sqlVal(t.name),
            sqlVal(t.name_bn ?? null),
            sqlVal(t.slug),
            sqlVal(t.season ?? null),
            sqlVal(t.description ?? null),
            sqlVal(t.is_active ? 1 : 0),
            sqlVal(t.sort_order ?? 0),
            sqlDate(t.created_at ?? null),
            sqlDate(t.updated_at ?? null),
        ].join(', ')})`), 100),
        '',
        '-- --------------------------------------------------------',
        '',
    ].join('\n');
    const tournamentTeamsSection = [
        '-- Table structure for table `tournament_teams`',
        '--',
        '',
        'CREATE TABLE `tournament_teams` (',
        '  `id` bigint NOT NULL,',
        '  `tournament_id` bigint NOT NULL,',
        '  `team_id` bigint NOT NULL,',
        '  `created_at` datetime DEFAULT NULL,',
        '  `updated_at` datetime DEFAULT NULL',
        ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;',
        '',
        '--',
        '-- Dumping data for table `tournament_teams`',
        '--',
        '',
        buildInsertChunks('tournament_teams', ['id', 'tournament_id', 'team_id', 'created_at', 'updated_at'], [...store.tournamentTeams]
            .sort((a, b) => a.id - b.id)
            .map((tt) => `(${[
            sqlVal(tt.id),
            sqlVal(tt.tournament_id),
            sqlVal(tt.team_id),
            sqlDate(tt.created_at ?? null),
            sqlDate(tt.updated_at ?? null),
        ].join(', ')})`), 150),
        '',
        '-- --------------------------------------------------------',
        '',
    ].join('\n');
    const validUserIds = new Set(store.users.map((u) => u.id));
    const usersSection = [
        '-- Table structure for table `users`',
        '--',
        '',
        'CREATE TABLE `users` (',
        '  `id` bigint NOT NULL,',
        '  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,',
        '  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,',
        '  `email_verified_at` timestamp NULL DEFAULT NULL,',
        '  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,',
        '  `role_id` bigint DEFAULT NULL,',
        '  `manager_id` bigint DEFAULT NULL,',
        '  `is_active` tinyint(1) NOT NULL DEFAULT \'1\',',
        '  `created_at` datetime DEFAULT NULL,',
        '  `updated_at` datetime DEFAULT NULL,',
        '  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL',
        ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;',
        '',
        '--',
        '-- Dumping data for table `users`',
        '--',
        '',
        buildInsertChunks('users', ['id', 'name', 'email', 'password', 'role_id', 'manager_id', 'is_active', 'created_at', 'updated_at', 'avatar'], [...store.users]
            .sort((a, b) => a.id - b.id)
            .map((u) => {
            const safeManagerId = u.manager_id && validUserIds.has(u.manager_id) && u.manager_id !== u.id ? u.manager_id : null;
            return `(${[
                sqlVal(u.id),
                sqlVal(u.name),
                sqlVal(u.email),
                sqlVal(u.password ?? null),
                sqlVal(u.role_id ?? null),
                sqlVal(safeManagerId),
                sqlVal(u.is_active ? 1 : 0),
                sqlDate(u.created_at ?? null),
                sqlDate(u.updated_at ?? null),
                sqlVal(u.avatar ?? null),
            ].join(', ')})`;
        }), 100),
        '',
        '-- --------------------------------------------------------',
        '',
    ].join('\n');
    const siteSettingsSection = [
        '-- Table structure for table `site_settings`',
        '--',
        '',
        'CREATE TABLE `site_settings` (',
        '  `id` bigint NOT NULL,',
        '  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,',
        '  `value` longtext COLLATE utf8mb4_unicode_ci,',
        '  `created_at` datetime DEFAULT NULL,',
        '  `updated_at` datetime DEFAULT NULL',
        ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;',
        '',
        '--',
        '-- Dumping data for table `site_settings`',
        '--',
        '',
        buildInsertChunks('site_settings', ['id', 'key', 'value', 'created_at', 'updated_at'], [...store.siteSettings]
            .sort((a, b) => a.id - b.id)
            .map((s) => `(${[
            sqlVal(s.id),
            sqlVal(s.key),
            sqlVal(s.value ?? null),
            'NOW()',
            'NOW()',
        ].join(', ')})`), 100),
        '',
        '-- --------------------------------------------------------',
        '',
    ].join('\n');
    if (!baseSql) {
        return [
            '-- RCB Cricket Club Updated Database Export',
            `-- Generated at: ${new Date().toISOString()}`,
            'SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";',
            'SET time_zone = "+00:00";',
            '',
            matchesSchemaAndData,
            squadSection,
            playersSection,
            siteSettingsSection,
            tournamentsSection,
            tournamentTeamsSection,
            usersSection,
        ].join('\n');
    }
    let output = baseSql;
    output = replaceSqlSection(output, '-- Table structure for table `matches`', '-- Table structure for table `match_commentaries`', matchesSchemaAndData);
    output = replaceSqlSection(output, '-- Table structure for table `match_squad`', '-- Table structure for table `migrations`', squadSection);
    output = replaceSqlSection(output, '-- Table structure for table `players`', '-- Table structure for table `player_applications`', playersSection);
    output = replaceSqlSection(output, '-- Table structure for table `site_settings`', '-- Table structure for table `site_visits`', siteSettingsSection);
    output = replaceSqlSection(output, '-- Table structure for table `tournaments`', '-- Table structure for table `tournament_teams`', tournamentsSection);
    output = replaceSqlSection(output, '-- Table structure for table `tournament_teams`', '-- Table structure for table `users`', tournamentTeamsSection);
    output = replaceSqlSection(output, '-- Table structure for table `users`', '-- Table structure for table `user_permission`', usersSection);
    const maxId = (rows) => rows.reduce((m, r) => Math.max(m, Number(r.id) || 0), 0) + 1;
    output = updateAutoIncrement(output, 'matches', maxId(store.matches));
    output = updateAutoIncrement(output, 'match_squad', maxId(store.matchSquads));
    output = updateAutoIncrement(output, 'players', maxId(store.players));
    output = updateAutoIncrement(output, 'site_settings', maxId(store.siteSettings));
    output = updateAutoIncrement(output, 'tournaments', maxId(store.tournaments));
    output = updateAutoIncrement(output, 'tournament_teams', maxId(store.tournamentTeams));
    output = updateAutoIncrement(output, 'users', maxId(store.users));
    return output;
}
export function writeUpdatedSqlFile() {
    const sql = buildUpdatedSqlDump();
    fs.mkdirSync(path.dirname(generatedSqlPath), { recursive: true });
    fs.writeFileSync(generatedSqlPath, sql, 'utf8');
    return generatedSqlPath;
}
