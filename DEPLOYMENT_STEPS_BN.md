# RCB Admin Panel - ফিক্স মোতাবেক পদক্ষেপ

## সমস্যা সমাধান সম্পন্ন!

আপনার 3টি সমস্যার সবকটির সমাধান প্রস্তুত। নিচের ফাইলগুলো কপি করুন:

---

## ধাপ ১: নতুন ফাইলগুলো প্রজেক্টে কপি করুন

**সোর্স ফোল্ডার:** `C:\Users\rajah\AppData\Local\Claude-3p\local-agent-mode-sessions\a3a9ef53\00000000\2ad010d2\outputs\rcb-visitor-fix\`

**ডেস্টিনেশন ফোল্ডার:** `G:\...Website 2026\rcb-correction\rcb_cor_v3 (14-12-26)\rcb.com.bd (14-12-26)\`

| # | সোর্স ফাইল | ডেস্টিনেশন |
|---|---|---|
| 1 | `src/auth.ts` | `src/auth.ts` |
| 2 | `src/routes/admin-auth.ts` | `src/routes/admin-auth.ts` |
| 3 | `src/visitor-tracker.ts` | `src/visitor-tracker.ts` (আগের থেকে) |
| 4 | `public/js/admin.js` | `public/js/admin.js` |
| 5 | `public/css/admin-fixes.css` | `public/css/admin-fixes.css` |
| 6 | `views/backend/login.ejs` | `views/backend/login.ejs` |
| 7 | `views/backend/users/index.ejs` | `views/backend/users/index.ejs` |
| 8 | `views/backend/users/form.ejs` | `views/backend/users/form.ejs` |
| 9 | `views/backend/partials/layout-end.ejs` | `views/backend/partials/layout-end.ejs` |
| 10 | `server.ts` | `server.ts` (আগের থেকে) |
| 11 | `src/routes/admin.ts` | `src/routes/admin.ts` (আগের থেকে) |

---

## ধাপ ২: locales/en.json আপডেট করুন

`locales/en.json` ফাইলে `admin` অবজেক্টে এই কীগুলো যোগ করুন:

```json
"admin": {
  "session_expiring": "Session Expiring Soon",
  "session_expiring_text": "Your session will expire in <strong>{minutes} minutes</strong> due to inactivity. Would you like to extend it?",
  "extend_session": "Extend Session",
  "edit_user": "Edit User — {name}",
  "add_user": "Add New User",
  "user_management": "User Management",
  "wrong_credentials": "Incorrect email or password.",
  "account_inactive": "Your account is inactive. Contact the administrator.",
  "session_expired": "Your session has expired. Please sign in again."
}
```

## ধাপ ৩: locales/bn.json আপডেট করুন

`locales/bn.json` ফাইলে `admin` অবজেক্টে এই কীগুলো যোগ করুন:

```json
"admin": {
  "session_expiring": "সেশন শীঘ্রই শেষ হচ্ছে",
  "session_expiring_text": "নিয়মিত কার্যক্রম না থাকায় আপনার সেশন <strong>{minutes} মিনিট</strong> পরে শেষ হয়ে যাবে। কি আপনি এটি প্রসারিত করতে চান?",
  "extend_session": "সেশন প্রসারিত করুন",
  "edit_user": "ব্যবহারকারী সম্পাদনা — {name}",
  "add_user": "নতুন ব্যবহারকারী যোগ করুন",
  "user_management": "ব্যবহারকারী ব্যবস্থাপনা",
  "wrong_credentials": "ভুল ইমেইল বা পাসওয়ার্ড।",
  "account_inactive": "আপনার অ্যাকাউন্ট নিষ্ক্রিয়। প্রশাসকের সাথে যোগাযোগ করুন।",
  "session_expired": "আপনার সেশন শেষ হয়ে গেছে। অনুগ্রহ করে আবার সাইন ইন করুন।"
}
```

---

## ধাপ ৪: src/routes/admin.ts আপডেট করুন

`src/routes/admin.ts` ফাইলের শুরুতে এই ইম্পোর্টগুলো যোগ করুন:

```typescript
import { requireAuth, getSessionCookieOptions, SESSION_COOKIE_NAME, createSession, deleteSession, hashPassword, verifyPassword } from '../auth.js';
import authRouter from './admin-auth.js';
```

তারপর पुरনো login/logout রুটগুলো সরিয়ে এইভাবে বসান:

```typescript
// Mount auth routes (public - login, logout, session)
router.use('/', authRouter);

// Protect all other admin routes
router.use(requireAuth);

// Shared admin template locals (for protected routes only)
router.use((req: Request, res: Response, next: NextFunction) => {
    const session = (req as any).adminSession;
    const primaryUser = store.users.find((u) => u.id === session.userId);
    const primaryRole = primaryUser ? store.getUserRole(primaryUser) : undefined;
    res.locals.adminUser = primaryUser
        ? {
            name: primaryUser.name,
            role: primaryRole?.name ?? 'Super Admin',
            avatar: store.getUserAvatarUrl(primaryUser),
            isSuperAdmin: primaryUser.role_id === 1 || (primaryRole?.name ?? '').toLowerCase() === 'super admin',
          }
        : {
            name: session.name,
            role: session.role,
            avatar: null,
            isSuperAdmin: session.isSuperAdmin,
          };
    const visitorCounts = getVisitorCounts();
    res.locals.visitorsToday = visitorCounts.today;
    res.locals.visitorsTotal = visitorCounts.total;
    res.locals.hasLiveMatch = store.matches.some((m) => m.status === 'live');
    res.locals.applicationsCount = store.playerApplications.length;
    res.locals.flash = req.method === 'GET' ? readAdminFlash(req, res) : {};
    next();
});
```

**গুরুত্বপূর্ণ:** পুরনো `router.get('/login')`, `router.post('/login')`, `router.post('/logout')` রুটগুলো **মুছে ফেলুন** কারণ এগুলো এখন `admin-auth.ts`-এ আছে।

---

## ধাপ ৫: server.ts আপডেট করুন

`server.ts` ফাইলে এই ইম্পোর্টটি যোগ করুন:

```typescript
import { visitorTrackerMiddleware } from './src/visitor-tracker.js';
```

আর এই লাইনটি যোগ করুন (admin router এর আগে):

```typescript
// Visitor tracking middleware
app.use(visitorTrackerMiddleware);

app.use('/admin', adminRouter);
```

---

## ধাপ ৬: অ্যাডমিন ইউজারের পাসওয়ার্ড সেট করুন

একটি নতুন টার্মিনাল খুলে এই কমান্ডটি চালান:

```bash
node -e "console.log(require('crypto').createHash('sha256').update('YOUR_PASSWORD' + 'rcb-admin-secret-change-in-production').digest('hex'))"
```

তারপর `data/seed.json` ফাইলে users array-তে password ফিল্ড আপডেট করুন:

```json
"users": [
  {
    "id": 1,
    "name": "Super Admin",
    "email": "admin@rcb.com.bd",
    "password": "<আপনার generated hash এখানে>",
    "role_id": 1,
    "is_active": 1,
    "avatar": null,
    "created_at": "2025-01-01 00:00:00",
    "updated_at": "2025-01-01 00:00:00"
  }
]
```

---

## ধাপ ৭: ভিজিটর ডেটা ফাইল (আগের থেকে)

যদি `data/visitor-data.json` ফাইল থাকে তাহলে তা রেখে দিন, না থাকলে সার্ভার অটো তৈরি করবে।

---

## ধাপ ৮: CSS যোগ করুন

`views/backend/partials/layout-start.ejs` ফাইলে `<head>` সেকশনে এই লাইনটি যোগ করুন:

```html
<link rel="stylesheet" href="<%= asset('css/admin-fixes.css') %>?v=<%= cssVersion %>">
```

অথবা `public/css/app.css` ফাইলের শেষে `admin-fixes.css` এর কন্টেন্ট যোগ করুন।

---

## ধাপ ৯: সার্ভার রিস্টার্ট করুন

```bash
# পুরনো প্রসেস বন্ধ করুন (Ctrl+C)
# তারপর আবার চালান:
npm run dev
```

---

## যাচাই করুন

সার্ভার চালু হওয়ার পর:

1. **লগিন পেজ:** `http://localhost:3000/admin/login`
   - লগিন ফর্ম দেখা উচিত
   - Email ও Password দিয়ে লগিন করুন

2. **ড্যাশবোর্ড:** `http://localhost:3000/admin`
   - **টপবার ড্রপডাউন:** প্রোফাইল ছবিতে ক্লিক করলে মেনু খুলবে ✓
   - **সাইডবার ড্রপডাউন:** "Users & Permissions" এবং "Settings" ড্রপডাউন কাজ করবে ✓
   - **ভিজিটর কাউন্টার:** আসল সংখ্যা দেখাবে (আগে 1 ও 142 ছিল) ✓

3. **Users পেজ:** `http://localhost:3000/admin/users`
   - অ্যাভাটার ছোট (36x36px) দেখাবে ✓
   - Breadcrumb ঠিকঠাক দেখাবে ✓

4. **সেশন টাইমআউট:**
   - 55 মিনিট পর সতর্কবার্তা আসবে
   - 1 ঘণ্টা পর অটো লগআউট হবে ✓

---

## সমস্যা সমাধান

**যদি ড্রপডাউন এখনও কাজ না করে:**
- ব্রাউজারে Ctrl+F5 দিয়ে হার্ড রিফ্রেশ করুন (ক্যাশ ক্লিয়ার)
- কনসোলে এরর চেক করুন (F12)

**যদি লগিন না হয়:**
- `data/seed.json`-এ password hash ঠিক আছে কিনা চেক করুন
- Email ছোট হাতের অক্ষরে আছে কিনা দেখুন

**যদি সার্ভার এরর দেয়:**
- `npm run build` চালিয়ে TypeScript এরর চেক করুন
- সব ইম্পোর্ট ঠিক আছে কিনা দেখুন
