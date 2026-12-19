import { Router, type Request, type Response } from 'express';
import { normalizeBool, store } from '../store.js';
import { t } from '../i18n.js';
import { createSession, deleteSession, getSession, getSessionRemainingTime, redirectIfLoggedIn, safeAdminReturnUrl, verifyPassword, getSessionCookieOptions, SESSION_COOKIE_NAME } from '../auth.js';

const router = Router();

// ========================
// AUTH ROUTES
// ========================

// Login page - redirect if already logged in
router.get('/login', redirectIfLoggedIn, (req: Request, res: Response) => {
    const error = req.query.error as string | undefined;
    const returnUrl = safeAdminReturnUrl(req.query.return);

    let errorMessage: string | null = null;
    if (error === 'invalid') {
        errorMessage = t('en', 'admin.wrong_credentials');
    } else if (error === 'inactive') {
        errorMessage = 'This account is inactive. Please contact the administrator.';
    }

    // Remember Me: আগের লগইনের ইমেইল থাকলে সেটাই দেখাবে (ডিফল্ট কোনো ইমেইল শো হবে না)
    const rememberedEmail = String(req.cookies?.rcb_remember_email ?? '').trim();
    res.render('backend/login', { error: errorMessage, returnUrl, rememberedEmail });
});

// Login POST - authenticate user
router.post('/login', async (req: Request, res: Response) => {
    const email = String(req.body?.email ?? '').trim().toLowerCase();
    const password = String(req.body?.password ?? '');
    const returnUrl = safeAdminReturnUrl(req.body?.return);

    // Find user by email
    const user = store.users.find((u) => u.email.toLowerCase() === email);

    if (!user || !user.password) {
        return res.redirect(`/admin/login?error=invalid&return=${encodeURIComponent(returnUrl)}`);
    }

    // Verify password
    if (!verifyPassword(password, user.password)) {
        return res.redirect(`/admin/login?error=invalid&return=${encodeURIComponent(returnUrl)}`);
    }

    // Check if user is active
    if (!normalizeBool(user.is_active)) {
        return res.redirect(`/admin/login?error=inactive&return=${encodeURIComponent(returnUrl)}`);
    }

    // Create session
    const sessionId = createSession(user);

    // Set session cookie (Remember Me checked থাকলে ৩০ দিন মনে রাখবে)
    const rememberMe = req.body?.remember_me === '1' || req.body?.remember_me === 'on' || req.body?.remember_me === 'true';
    if (rememberMe) {
        res.cookie('rcb_remember_email', email, { httpOnly: true, path: '/', maxAge: 30 * 24 * 60 * 60 * 1000, sameSite: 'lax' });
    } else {
        res.clearCookie('rcb_remember_email', { path: '/' });
    }
    res.cookie(SESSION_COOKIE_NAME, sessionId, getSessionCookieOptions(rememberMe));

    // Redirect to return URL or admin dashboard
    res.redirect(303, returnUrl);
});

// Logout
router.post('/logout', (req: Request, res: Response) => {
    const sessionId = req.cookies?.[SESSION_COOKIE_NAME];
    if (sessionId) {
        deleteSession(sessionId);
    }
    res.clearCookie(SESSION_COOKIE_NAME, { path: '/' });
    res.redirect(303, '/admin/login');
});

// Logout GET (for convenience)
router.get('/logout', (req: Request, res: Response) => {
    const sessionId = req.cookies?.[SESSION_COOKIE_NAME];
    if (sessionId) {
        deleteSession(sessionId);
    }
    res.clearCookie(SESSION_COOKIE_NAME, { path: '/' });
    res.redirect(303, '/admin/login');
});



// Session status endpoint (for AJAX polling) — JSON, never an HTML redirect
router.get('/session/status', (req: Request, res: Response) => {
    const sessionId = req.cookies?.[SESSION_COOKIE_NAME] ?? '';
    const session = sessionId ? getSession(sessionId) : null;

    if (!session) {
        return res.status(401).json({ authenticated: false, remainingMs: 0, expiringSoon: false });
    }

    const remainingMs = getSessionRemainingTime(sessionId);

    res.json({
        authenticated: true,
        user: {
            id: session.userId,
            name: session.name,
            email: session.email,
            role: session.role,
            isSuperAdmin: session.isSuperAdmin,
        },
        remainingMs,
        expiringSoon: remainingMs > 0 && remainingMs < 5 * 60 * 1000,
    });
});

// Tab/browser-close logout: called by the per-tab sessionStorage guard when a
// page loads without this tab's marker (new tab, or tab reopened after close).
// Deletes the server session so the browser cannot go straight back to the
// dashboard; the next visit must log in again.
router.post('/session/tab-close', (req: Request, res: Response) => {
    const sessionId = req.cookies?.[SESSION_COOKIE_NAME];
    if (sessionId) {
        deleteSession(sessionId);
    }
    res.clearCookie(SESSION_COOKIE_NAME, { path: '/' });
    res.json({ success: true });
});

// Extend session (keep-alive)
router.post('/session/extend', (req: Request, res: Response) => {
    const sessionId = req.cookies?.[SESSION_COOKIE_NAME] ?? '';
    const session = sessionId ? getSession(sessionId) : null;

    if (session) {
        res.cookie(SESSION_COOKIE_NAME, sessionId, getSessionCookieOptions());
        res.json({ success: true, remainingMs: getSessionRemainingTime(sessionId) });
    } else {
        res.status(401).json({ success: false, message: 'Session expired' });
    }
});

export default router;