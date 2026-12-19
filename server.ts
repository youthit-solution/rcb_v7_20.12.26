import fs from 'node:fs';
import path from 'node:path';
import express, { type NextFunction, type Request, type Response } from 'express';
import cookieParser from 'cookie-parser';
import sharp from 'sharp';
import { calcAge, formatDate, parseDate, t, toIsoString, type Locale } from './src/i18n.js';
import { normalizeAssetPath, normalizeBool, store } from './src/store.js';
import { nl2br, sanitizeMatchInfo, slugify, strLimit } from './src/utils.js';
import { visitorTrackerMiddleware } from './src/visitor-tracker.js';
import publicRouter from './src/routes/public.js';
import adminRouter from './src/routes/admin.js';
import adminAuthRouter from './src/routes/admin-auth.js';

const app = express();
const PORT = Number(process.env.PORT) || 3000;
const HOST = '0.0.0.0';

const publicDir = path.resolve(process.cwd(), 'public');
const viewsDir = path.resolve(process.cwd(), 'views');

function getAssetVersion(relPath: string): number {
  try {
    return Math.floor(fs.statSync(path.join(publicDir, relPath)).mtimeMs / 1000);
  } catch {
    return Math.floor(Date.now() / 1000);
  }
}

const cssVersion = getAssetVersion('css/app.css');
const adminFixesCssVersion = getAssetVersion('css/admin-fixes.css');
const jsVersion = getAssetVersion('js/app.js');
const adminJsVersion = getAssetVersion('js/admin.js');
const adminTableJsVersion = getAssetVersion('js/admin-table.js');
const prefetchVersion = getAssetVersion('js/prefetch.js');

app.set('trust proxy', true);
app.set('view engine', 'ejs');
app.set('views', viewsDir);

app.use(cookieParser());
app.use(express.urlencoded({ extended: true }));
app.use(express.json());

// Serve static assets from /public BEFORE route handlers
app.use(express.static(publicDir, { index: false }));

const ogImageCache = new Map<string, Buffer>();

function resolvePublicAssetPath(relPath: string | null | undefined): string | null {
  if (!relPath) return null;
  const cleaned = String(relPath).split('?')[0].replace(/^\/+/, '');
  if (!cleaned || cleaned.includes('..')) return null;
  const candidate = path.resolve(publicDir, cleaned);
  if (!candidate.startsWith(publicDir + path.sep)) return null;
  if (fs.existsSync(candidate) && fs.statSync(candidate).isFile()) return candidate;
  if (cleaned.toLowerCase().endsWith('.jpg')) {
    const stripped = cleaned.slice(0, -4);
    const alt = path.resolve(publicDir, stripped);
    if (alt.startsWith(publicDir + path.sep) && fs.existsSync(alt) && fs.statSync(alt).isFile()) {
      return alt;
    }
  }
  return null;
}

async function renderOgJpeg(filePath: string): Promise<Buffer> {
  const cached = ogImageCache.get(filePath);
  if (cached) return cached;

  const meta = await sharp(filePath).rotate().metadata();
  let pipeline = sharp(filePath).rotate();
  const w = meta.width || 0;
  const h = meta.height || 0;
  if (w > 1200 || h > 1200) {
    pipeline = pipeline.resize({ width: 1200, height: 1200, fit: 'inside', withoutEnlargement: true });
  } else if (w > 0 && h > 0 && w < 300 && h < 300) {
    pipeline = pipeline.resize({ width: 600, height: 600, fit: 'inside', withoutEnlargement: false });
  }

  const buf = await pipeline
    .flatten({ background: '#ffffff' })
    .jpeg({ quality: 88, mozjpeg: true })
    .toBuffer();

  if (ogImageCache.size >= 250) {
    const firstKey = ogImageCache.keys().next().value;
    if (firstKey) ogImageCache.delete(firstKey);
  }
  ogImageCache.set(filePath, buf);
  return buf;
}

app.get(/^\/og-image\/(.+)$/, async (req: Request, res: Response) => {
  try {
    const rawParam = String((req.params as Record<string, string>)[0] || '');
    const decoded = decodeURIComponent(rawParam);
    const filePath = resolvePublicAssetPath(decoded) ?? path.join(publicDir, 'images/logo.png');
    const buf = await renderOgJpeg(filePath);
    res.setHeader('Content-Type', 'image/jpeg');
    res.setHeader('Cache-Control', 'public, max-age=86400');
    res.setHeader('X-Content-Type-Options', 'nosniff');
    res.send(buf);
  } catch {
    res.sendFile(path.join(publicDir, 'images/logo.png'));
  }
});

// Explicit click-only language switch endpoint
app.post('/language', (req: Request, res: Response) => {
  const rawLang = typeof req.body?.lang === 'string' ? req.body.lang : '';
  const nextLang: Locale = rawLang === 'bn' ? 'bn' : 'en';
  res.cookie('rcb_lang', nextLang, {
    maxAge: 365 * 24 * 60 * 60 * 1000,
    sameSite: 'lax',
    path: '/',
  });
  const rawRedirect = typeof req.body?.redirect === 'string' ? req.body.redirect.trim() : '/';
  let target = '/';
  if (rawRedirect.startsWith('/') && !rawRedirect.startsWith('//') && !rawRedirect.startsWith('/admin')) {
    try {
      const u = new URL(rawRedirect, 'http://localhost');
      u.searchParams.delete('lang');
      target = `${u.pathname}${u.search}${u.hash}` || '/';
    } catch {
      target = '/';
    }
  }
  res.redirect(303, target);
});

// Locale & shared EJS view helpers
app.use((req: Request, res: Response, next: NextFunction) => {
  const isAdminPath = req.path === '/admin' || req.path.startsWith('/admin/');
  const locale: Locale = isAdminPath ? 'en' : (req.cookies?.rcb_lang === 'bn' ? 'bn' : 'en');

  const proto = (req.headers['x-forwarded-proto'] as string | undefined)?.split(',')[0]?.trim() || req.protocol || 'http';
  const host = req.get('host') || `localhost:${PORT}`;
  const baseUrl = `${proto}://${host}`;
  const currentPath = req.path || '/';
  const currentUrl = `${baseUrl}${currentPath}`;

  const rawQuery: Record<string, string> = {};
  for (const [k, v] of Object.entries(req.query)) {
    if (typeof v === 'string') rawQuery[k] = v;
  }

  const fullUrlWithQuery = (extra: Record<string, string | null | undefined>) => {
    const params = new URLSearchParams(rawQuery);
    for (const [k, v] of Object.entries(extra)) {
      if (v == null || v === '') params.delete(k);
      else params.set(k, v);
    }
    const qs = params.toString();
    return qs ? `${currentPath}?${qs}` : currentPath;
  };

  const asset = (relPath: string | null | undefined): string => {
    if (!relPath) return '';
    if (/^https?:\/\//i.test(relPath) || relPath.startsWith('/')) return relPath;
    return `/${relPath}`;
  };

  const absUrl = (relOrUrl: string | null | undefined): string => {
    if (!relOrUrl) return baseUrl;
    if (/^https?:\/\//i.test(relOrUrl)) return encodeURI(decodeURI(relOrUrl));
    const normalized = relOrUrl.startsWith('/') ? relOrUrl : `/${relOrUrl}`;
    return `${baseUrl}${encodeURI(normalized)}`;
  };

  const ogImageUrl = (relOrUrl: string | null | undefined): string => {
    const val = String(relOrUrl ?? '').trim();
    if (!val) return absUrl('images/logo.png');
    if (/^https?:\/\//i.test(val)) return absUrl(val);
    const cleaned = val.split('?')[0].replace(/^\/+/, '');
    if (!cleaned) return absUrl('images/logo.png');
    if (/\.(webp|avif|svg|png|jpe?g|gif)$/i.test(cleaned)) {
      const jpgPath = cleaned.toLowerCase().endsWith('.jpg') ? cleaned : `${cleaned}.jpg`;
      return absUrl(`/og-image/${jpgPath}`);
    }
    return absUrl(cleaned);
  };

  res.locals.locale = locale;
  res.locals.routeName = '';
  res.locals.baseUrl = baseUrl;
  res.locals.currentPath = currentPath;
  res.locals.currentUrl = currentUrl;
  res.locals.query = rawQuery;
  res.locals.fullUrlWithQuery = fullUrlWithQuery;
  res.locals.asset = asset;
  res.locals.absUrl = absUrl;
  res.locals.ogImageUrl = ogImageUrl;
  res.locals.cssVersion = cssVersion;
  res.locals.adminFixesCssVersion = adminFixesCssVersion;
  res.locals.jsVersion = jsVersion;
  res.locals.adminJsVersion = adminJsVersion;
  res.locals.adminTableJsVersion = adminTableJsVersion;
  res.locals.prefetchVersion = prefetchVersion;
  res.locals.currentYear = new Date().getFullYear();

  res.locals.t = (key: string, params: Record<string, string | number | null | undefined> = {}, explicit?: Locale) =>
    t(locale, key, params, explicit);
  res.locals.formatDate = (
    input: string | Date | null | undefined,
    pattern: 'd M Y' | 'M d, Y' | 'h:i A' | 'g:i A' | 'd M Y, h:i A' | 'F j, Y' | 'F-Y' | 'Y' | 'F',
    explicit?: Locale,
  ) => formatDate(input, pattern, explicit ?? locale);
  res.locals.parseDate = parseDate;
  res.locals.toIsoString = toIsoString;
  res.locals.calcAge = calcAge;
  res.locals.strLimit = strLimit;
  res.locals.slugify = slugify;
  res.locals.nl2br = nl2br;
  res.locals.sanitizeMatchInfo = sanitizeMatchInfo;
  res.locals.normalizeBool = normalizeBool;
  res.locals.normalizeAssetPath = normalizeAssetPath;
  res.locals.store = store;
  res.locals.siteConfig = store.getSiteConfig(locale);

  next();
});

// Visitor tracking middleware (counts unique visitors on public pages)
app.use(visitorTrackerMiddleware);

app.use('/admin', adminAuthRouter);
app.use('/admin', adminRouter);
app.use('/', publicRouter);

// 404 fallback
app.use((_req, res) => {
  res.status(404).render('frontend/errors/404');
});

// Error handler
app.use((err: unknown, _req: Request, res: Response, _next: NextFunction) => {
  console.error('Unhandled server error:', err);
  if (res.headersSent) return;
  res.status(500).render('frontend/errors/404');
});

app.listen(PORT, HOST, () => {
  console.log(`RCB Cricket Club server listening on http://${HOST}:${PORT}`);
});

export default app;