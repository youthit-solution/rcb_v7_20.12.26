import crypto from 'node:crypto';
import bcrypt from 'bcryptjs';
import { store } from './store.js';
import type { UserRow } from './types.js';

// ============================================================
// Admin Authentication System
// ============================================================

const SESSION_SECRET = process.env.SESSION_SECRET || 'rcb-admin-secret-change-in-production';
const SESSION_COOKIE_NAME = 'rcb_admin_session';
const SESSION_TIMEOUT_MS = 60 * 60 * 1000; // 1 hour
const WARNING_BEFORE_EXPIRY_MS = 5 * 60 * 1000; // 5 minutes warning

export interface AdminSession {
    userId: number;
    email: string;
    name: string;
    role: string;
    isSuperAdmin: boolean;
    createdAt: number;
    lastActivity: number;
}

declare global {
    namespace Express {
        interface Request {
            adminSession?: AdminSession;
        }
    }
}

const sessions = new Map<string, AdminSession>();

// Generate secure session ID
function generateSessionId(): string {
    return crypto.randomBytes(32).toString('hex');
}

// Hash password with bcrypt (compatible with the Laravel `$2y$` hashes in seed.json)
export function hashPassword(password: string): string {
    return bcrypt.hashSync(password, 12).replace(/^\$2b\$/, '$2y$');
}

// Legacy sha256 hash used before bcrypt support (kept only for verification)
function legacyHashPassword(password: string): string {
    return crypto.createHash('sha256').update(password + SESSION_SECRET).digest('hex');
}

// Verify password against bcrypt hashes ($2a$/$2b$/$2y$) or legacy sha256 hashes
export function verifyPassword(password: string, hashedPassword: string): boolean {
    const stored = String(hashedPassword ?? '').trim();
    if (!stored || !password) return false;

    if (/^\$2[aby]\$/.test(stored)) {
        try {
            return bcrypt.compareSync(password, stored.replace(/^\$2y\$/, '$2b$'));
        } catch {
            return false;
        }
    }

    if (/^[a-f0-9]{64}$/i.test(stored)) {
        const candidate = Buffer.from(legacyHashPassword(password), 'hex');
        const expected = Buffer.from(stored, 'hex');
        return candidate.length === expected.length && crypto.timingSafeEqual(candidate, expected);
    }

    return false;
}

// Only allow internal admin return URLs (prevents open redirects)
export function safeAdminReturnUrl(raw: unknown): string {
    const value = String(raw ?? '').trim();
    if (!value.startsWith('/') || value.startsWith('//')) return '/admin';
    if (value === '/admin' || value.startsWith('/admin/') || value.startsWith('/admin?')) return value;
    return '/admin';
}

// Create new session
export function createSession(user: UserRow): string {
    const sessionId = generateSessionId();
    const role = store.getUserRole(user);
    const session: AdminSession = {
        userId: user.id,
        email: user.email,
        name: user.name,
        role: role?.name ?? 'User',
        isSuperAdmin: user.role_id === 1 || (role?.name ?? '').toLowerCase() === 'super admin',
        createdAt: Date.now(),
        lastActivity: Date.now(),
    };
    sessions.set(sessionId, session);
    return sessionId;
}

// Get session by ID
export function getSession(sessionId: string): AdminSession | null {
    const session = sessions.get(sessionId);
    if (!session) return null;

    const now = Date.now();
    // Check if session expired
    if (now - session.lastActivity > SESSION_TIMEOUT_MS) {
        sessions.delete(sessionId);
        return null;
    }

    // Update last activity
    session.lastActivity = now;
    return session;
}

// Delete session (logout)
export function deleteSession(sessionId: string): void {
    sessions.delete(sessionId);
}

// Get remaining session time in milliseconds
export function getSessionRemainingTime(sessionId: string): number {
    const session = sessions.get(sessionId);
    if (!session) return 0;
    const remaining = SESSION_TIMEOUT_MS - (Date.now() - session.lastActivity);
    return Math.max(0, remaining);
}

// Check if session is about to expire (within warning period)
export function isSessionExpiringSoon(sessionId: string): boolean {
    const remaining = getSessionRemainingTime(sessionId);
    return remaining > 0 && remaining < WARNING_BEFORE_EXPIRY_MS;
}

// Middleware to require authentication
export function requireAuth(req: any, res: any, next: any): void {
    const sessionId = req.cookies?.[SESSION_COOKIE_NAME];
    if (!sessionId) {
        // Redirect to login with return URL
        const returnUrl = req.originalUrl || req.url;
        return res.redirect(`/admin/login?return=${encodeURIComponent(returnUrl)}`);
    }

    const session = getSession(sessionId);
    if (!session) {
        // Session expired or invalid
        res.clearCookie(SESSION_COOKIE_NAME);
        const returnUrl = req.originalUrl || req.url;
        return res.redirect(`/admin/login?return=${encodeURIComponent(returnUrl)}`);
    }

    // Attach session to request
    req.adminSession = session;
    res.locals.adminSession = session;

    // Sliding expiration: refresh cookie lifetime on activity
    res.cookie(SESSION_COOKIE_NAME, sessionId, getSessionCookieOptions());

    // Set session expiry warning flag
    if (isSessionExpiringSoon(sessionId)) {
        res.locals.sessionExpiringSoon = true;
        res.locals.sessionRemainingMinutes = Math.ceil(getSessionRemainingTime(sessionId) / 60000);
    }

    next();
}

// Middleware to check if already logged in (for login page)
export function redirectIfLoggedIn(req: any, res: any, next: any): void {
    const sessionId = req.cookies?.[SESSION_COOKIE_NAME];
    if (sessionId) {
        const session = getSession(sessionId);
        if (session) {
            return res.redirect('/admin');
        }
    }
    next();
}

// Cookie options for session — Remember Me থাকলে ৩০ দিন, না থাকলে সেশন কুকি (ব্রাউজার বন্ধ হলে শেষ)
export function getSessionCookieOptions(rememberMe = false): any {
    const opts: any = {
        httpOnly: true,
        secure: process.env.NODE_ENV === 'production',
        sameSite: 'lax',
        path: '/',
    };
    if (rememberMe) opts.maxAge = 30 * 24 * 60 * 60 * 1000;
    return opts;
}

// Constants
export { SESSION_COOKIE_NAME, SESSION_TIMEOUT_MS, WARNING_BEFORE_EXPIRY_MS };