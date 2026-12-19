import fs from 'node:fs';
import path from 'node:path';
const visitorStoragePath = path.resolve(process.cwd(), 'data', 'visitor-data.json');
let visitorData = { todayDate: '', todayIps: [], totalIps: [] };
// Load existing data if the file exists
function loadVisitorData() {
    try {
        const raw = fs.readFileSync(visitorStoragePath, 'utf8');
        const parsed = JSON.parse(raw);
        visitorData = {
            todayDate: typeof parsed.todayDate === 'string' ? parsed.todayDate : '',
            todayIps: Array.isArray(parsed.todayIps) ? parsed.todayIps.filter((x) => typeof x === 'string') : [],
            totalIps: Array.isArray(parsed.totalIps) ? parsed.totalIps.filter((x) => typeof x === 'string') : [],
        };
    }
    catch {
        // First run - file does not exist yet, start fresh
        visitorData = { todayDate: getTodayKey(), todayIps: [], totalIps: [] };
        saveVisitorData();
    }
}
// Load on module init
loadVisitorData();
function saveVisitorData() {
    try {
        fs.mkdirSync(path.dirname(visitorStoragePath), { recursive: true });
        fs.writeFileSync(visitorStoragePath, JSON.stringify(visitorData, null, 2), 'utf8');
    }
    catch (err) {
        console.error('Failed to save visitor data:', err);
    }
}
function getTodayKey() {
    const now = new Date();
    const y = now.getFullYear();
    const m = String(now.getMonth() + 1).padStart(2, '0');
    const d = String(now.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
}
function isBot(userAgent) {
    return /bot|crawl|spider|slurp|bingpreview|facebookexternalhit|twitterbot|whatsapp|headless|lighthouse|pagespeed|curl|wget|python-requests|node-fetch/i.test(userAgent);
}
function getCleanIp(req) {
    // Behind a proxy (LiteSpeed/Passenger/CDN) req.ip can be the proxy itself
    // (e.g. 127.0.0.1 for every visitor, so the counter never moves).
    // The real client is the first entry in X-Forwarded-For.
    const forwarded = req.headers['x-forwarded-for'];
    const forwardedFirst = Array.isArray(forwarded)
        ? forwarded[0]
        : typeof forwarded === 'string'
            ? forwarded.split(',')[0]
            : '';
    const raw = forwardedFirst?.trim() || req.ip || req.socket?.remoteAddress || 'unknown';
    return String(raw).replace(/^::ffff:/, '').trim();
}
function isCountablePageView(req) {
    if (req.method !== 'GET')
        return false;
    const pathname = req.path || '/';
    if (pathname === '/admin' ||
        pathname.startsWith('/admin/') ||
        pathname.startsWith('/api/') ||
        pathname.startsWith('/css/') ||
        pathname.startsWith('/js/') ||
        pathname.startsWith('/images/') ||
        pathname.startsWith('/uploads/') ||
        pathname.startsWith('/og-image/')) {
        return false;
    }
    // Exclude file-like paths (assets, downloads)
    const lastSegment = pathname.split('/').filter(Boolean).pop() ?? '';
    if (/\.[a-z0-9]+$/i.test(lastSegment))
        return false;
    // Browser navigations send Accept: text/html. Some clients send */* or no
    // Accept at all; those are still page views when the path has no extension.
    const accept = String(req.headers.accept ?? '').trim();
    return accept === '' || accept.includes('text/html') || accept.includes('*/*');
}
/** Ensure today's date is current (handles midnight rollover) */
function ensureToday() {
    const todayKey = getTodayKey();
    if (visitorData.todayDate !== todayKey) {
        visitorData.todayDate = todayKey;
        visitorData.todayIps = [];
        saveVisitorData();
    }
}
/**
 * Express middleware: counts unique visitors (by IP) on public pages.
 * - Only counts page views (GET requests that accept HTML), not static assets or AJAX.
 * - Admin routes are excluded (must be mounted before /admin routes).
 */
export function visitorTrackerMiddleware(req, res, next) {
    try {
        if (isCountablePageView(req)) {
            const userAgent = String(req.get('User-Agent') ?? '');
            const ip = getCleanIp(req);
            if (ip !== 'unknown' && !isBot(userAgent)) {
                ensureToday();
                let changed = false;
                // Unique visitor today (deduplicate by IP)
                if (!visitorData.todayIps.includes(ip)) {
                    visitorData.todayIps.push(ip);
                    changed = true;
                }
                // Unique visitor all-time (deduplicate by IP)
                if (!visitorData.totalIps.includes(ip)) {
                    visitorData.totalIps.push(ip);
                    changed = true;
                }
                if (changed)
                    saveVisitorData();
            }
        }
    }
    catch (err) {
        // Never let tracking break the site
        console.error('Visitor tracking error:', err);
    }
    next();
}
/** Returns { today, total } - unique visitor counts for the admin topbar */
export function getVisitorCounts() {
    ensureToday();
    return {
        today: visitorData.todayIps.length,
        total: visitorData.totalIps.length,
    };
}
/** Optional utility: reset all visitor counts */
export function resetVisitorCounts() {
    visitorData = { todayDate: getTodayKey(), todayIps: [], totalIps: [] };
    saveVisitorData();
}
/** For local testing: simulate a visit from a different IP */
export function simulateVisit(ip) {
    ensureToday();
    const testIp = ip || `192.168.1.${Math.floor(Math.random() * 255)}`;
    if (!visitorData.todayIps.includes(testIp))
        visitorData.todayIps.push(testIp);
    if (!visitorData.totalIps.includes(testIp))
        visitorData.totalIps.push(testIp);
    saveVisitorData();
    return getVisitorCounts();
}
