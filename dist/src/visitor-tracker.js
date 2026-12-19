import fs from 'node:fs';
import path from 'node:path';
const visitorStoragePath = path.resolve(process.cwd(), 'data', 'visitor-data.json');
let visitorData = { todayDate: '', todayIps: [], totalIps: [] };
// Load existing data if the file exists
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
}
function saveVisitorData() {
    try {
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
    const raw = req.ip || req.socket?.remoteAddress || 'unknown';
    return String(raw).replace(/^::ffff:/, '');
}
/**
 * Express middleware: counts unique visitors (by IP) on public pages.
 * - Only counts page views (GET requests that accept HTML), not static assets or AJAX.
 * - Admin routes are excluded (must be mounted before /admin routes).
 */
export function visitorTrackerMiddleware(req, res, next) {
    try {
        const isAdminPath = req.path === '/admin' || req.path.startsWith('/admin/');
        const isPageView = req.method === 'GET' &&
            String(req.headers.accept ?? '').includes('text/html');
        if (!isAdminPath && isPageView) {
            const userAgent = String(req.get('User-Agent') ?? '');
            const ip = getCleanIp(req);
            if (ip !== 'unknown' && !isBot(userAgent)) {
                const todayKey = getTodayKey();
                // New day -> reset today's list
                if (visitorData.todayDate !== todayKey) {
                    visitorData.todayDate = todayKey;
                    visitorData.todayIps = [];
                }
                // Unique visitor today (deduplicate by IP)
                if (!visitorData.todayIps.includes(ip)) {
                    visitorData.todayIps.push(ip);
                }
                // Unique visitor all-time (deduplicate by IP)
                if (!visitorData.totalIps.includes(ip)) {
                    visitorData.totalIps.push(ip);
                }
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
    // If the server has been running past midnight, refresh "today"
    const todayKey = getTodayKey();
    if (visitorData.todayDate !== todayKey) {
        visitorData.todayDate = todayKey;
        visitorData.todayIps = [];
    }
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
