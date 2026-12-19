# RCB Admin Panel Fixes - Deployment Guide

## Issues Fixed

### 1. Users Page - Avatar Size Issue
**Problem**: User avatars in the table were too large
**Solution**: Added CSS classes to constrain avatar size to 36x36px

### 2. Admin Authentication - No Real Login System
**Problem**: Admin panel had no authentication - direct access to `/admin`
**Solution**: Implemented complete authentication system with:
- Email/password login
- Session management with 1-hour timeout
- Auto-logout after 1 hour of inactivity
- 5-minute warning before session expiry
- Session extension capability

### 3. Breadcrumb/Title Translation Keys Showing
**Problem**: Breadcrumbs showed raw translation keys like `site.admin.user - Add New site.admin.user`
**Solution**: Fixed translation keys and added proper translation strings

---

## Files to Copy/Replace

### New Files (Copy to Project)

| Source | Destination | Description |
|--------|-------------|-------------|
| `rcb-visitor-fix/src/auth.ts` | `src/auth.ts` | Authentication system |
| `rcb-visitor-fix/src/routes/admin-auth.ts` | `src/routes/admin-auth.ts` | Auth routes |
| `rcb-visitor-fix/public/css/admin-fixes.css` | `public/css/admin-fixes.css` | CSS fixes for avatars, login, session modal |
| `rcb-visitor-fix/views/backend/users/index.ejs` | `views/backend/users/index.ejs` | Fixed avatar size + breadcrumb |
| `rcb-visitor-fix/views/backend/users/form.ejs` | `views/backend/users/form.ejs` | Fixed breadcrumb/title |
| `rcb-visitor-fix/views/backend/login.ejs` | `views/backend/login.ejs` | New login page with styling |
| `rcb-visitor-fix/views/backend/partials/layout-end.ejs` | `views/backend/partials/layout-end.ejs` | Added session expiry modal + JS |
| `rcb-visitor-fix/locales/en.json.patch` | Merge into `locales/en.json` | New translation strings |

### Existing Files to Modify

| File | Changes Required |
|------|------------------|
| `server.ts` | 1. Add `import { requireAuth } from './src/auth.js';`<br>2. Add session cookie parser middleware |
| `src/routes/admin.ts` | **Major changes required** - See `src/routes/admin.ts.patch` |
| `src/store.ts` | Add `password` field to UserRow type (already exists in types.ts) |
| `locales/en.json` | Add new admin translation keys (see `locales/en.json.patch`) |
| `locales/bn.json` | Add Bengali translations for new keys |

---

## Detailed Implementation Steps

### Step 1: Copy New Files
```bash
# From your scratch directory to project
cp rcb-visitor-fix/src/auth.ts G:\...Website 2026\rcb-correction\rcb_cor_v3\rcb.com.bd\src\auth.ts
cp rcb-visitor-fix/src/routes/admin-auth.ts G:\...Website 2026\rcb-correction\rcb_cor_v3\rcb.com.bd\src\routes\admin-auth.ts
cp rcb-visitor-fix/public/css/admin-fixes.css G:\...Website 2026\rcb-correction\rcb_cor_v3\rcb.com.bd\public\css\admin-fixes.css
cp rcb-visitor-fix/views/backend/users/index.ejs G:\...Website 2026\rcb-correction\rcb_cor_v3\rcb.com.bd\views\backend\users\index.ejs
cp rcb-visitor-fix/views/backend/users/form.ejs G:\...Website 2026\rcb-correction\rcb_cor_v3\rcb.com.bd\views\backend\users\form.ejs
cp rcb-visitor-fix/views/backend/login.ejs G:\...Website 2026\rcb-correction\rcb_cor_v3\rcb.com.bd\views\backend\login.ejs
cp rcb-visitor-fix/views/backend/partials/layout-end.ejs G:\...Website 2026\rcb-correction\rcb_cor_v3\rcb.com.bd\views\backend\partials\layout-end.ejs
```

### Step 2: Update `server.ts`
Add these imports and middleware:

```typescript
// Add import
import { requireAuth } from './src/auth.js';

// In the middleware section, ensure cookie parser is used
app.use(cookieParser());

// Add session validation middleware for admin routes
// (This will be handled by requireAuth in admin.ts)
```

### Step 3: Update `src/routes/admin.ts` (Major Rewrite)
The best approach is to use the new `admin-auth.ts` router:

```typescript
// At top of file, add:
import authRouter from './admin-auth.js';
import { requireAuth } from '../auth.js';

// Replace the existing login/logout routes and shared middleware with:
// 1. Mount auth routes (public)
router.use('/', authRouter);

// 2. Protect all other admin routes
router.use(requireAuth);

// 3. Keep the shared locals middleware but only for protected routes
router.use((req: Request, res: Response, next: NextFunction) => {
    // ... existing adminUser logic ...
    const visitorCounts = getVisitorCounts();
    res.locals.visitorsToday = visitorCounts.today;
    res.locals.visitorsTotal = visitorCounts.total;
    // ... rest ...
    next();
});
```

### Step 4: Update `locales/en.json`
Add these keys to the `admin` object:

```json
{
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
}
```

### Step 5: Update `locales/bn.json`
Add Bengali translations:

```json
{
  "admin": {
    "session_expiring": "সেশন শীঘ্রই শেষ হচ্ছে",
    "session_expiring_text": "নিয়মিত کار্যক্রম না থাকায় আপনার সেশন <strong>{minutes} মিনিট</strong> পরে শেষ হয়ে যাবে। কি আপনি এটি প্রসারিত করতে চান?",
    "extend_session": "সেশন প্রসারিত করুন",
    "edit_user": "ব্যবহারকারী সম্পাদনা — {name}",
    "add_user": "নতুন ব্যবহারকারী যোগ করুন",
    "user_management": "ব্যবহারকারী ব্যবস্থাপনা",
    "wrong_credentials": "ভুল ইমেইল বা পাসওয়ার্ড।",
    "account_inactive": "আপনার অ্যাকাউন্ট নিষ্ক্রিয়। প্রশাসকের সাথে যোগাযোগ করুন।",
    "session_expired": "আপনার সেশন শেষ হয়ে গেছে। অনুগ্রহ করে আবার সাইন ইন করুন।"
  }
}
```

### Step 6: Update CSS
Include the new CSS file in your layout or add the styles to `app.css`:

```html
<!-- In layout-start.ejs or layout-end.ejs -->
<link rel="stylesheet" href="<%= asset('css/admin-fixes.css') %>?v=<%= cssVersion %>">
```

Or copy the contents of `admin-fixes.css` into `app.css`.

### Step 7: Initialize Admin User with Password
Run this once to set up the admin user's password:

```bash
# Create a simple script or use Node REPL
node -e "
const crypto = require('crypto');
const SECRET = 'rcb-admin-secret-change-in-production';
const hash = crypto.createHash('sha256').update('your-secure-password' + SECRET).digest('hex');
console.log('Password hash:', hash);
"
```

Then update `data/seed.json`:
```json
{
  "users": [
    {
      "id": 1,
      "name": "Super Admin",
      "email": "admin@rcb.com.bd",
      "password": "<generated-hash>",
      "role_id": 1,
      "is_active": 1,
      "avatar": null,
      "created_at": "2025-01-01 00:00:00",
      "updated_at": "2025-01-01 00:00:00"
    }
  ]
}
```

---

## Testing Checklist

After deployment, verify:

1. **Login Page** (`/admin/login`)
   - [ ] Shows properly styled login form
   - [ ] Email field required
   - [ ] Password field required with show/hide toggle
   - [ ] "Remember me" checkbox present
   - [ ] Invalid credentials show error message
   - [ ] Valid credentials redirect to `/admin`

2. **Authentication**
   - [ ] Direct access to `/admin` redirects to `/admin/login`
   - [ ] Direct access to `/admin/users` redirects to login
   - [ ] After login, can access all admin pages
   - [ ] Logout button works and redirects to login

3. **Session Management**
   - [ ] Session expires after 1 hour of inactivity
   - [ ] Warning modal appears 5 minutes before expiry
   - [ ] "Extend Session" button works
   - [ ] Auto-logout after expiry redirects to login with `expired=1`

4. **Users Page**
   - [ ] Avatars display at 36x36px (not huge)
   - [ ] Fallback initials show correctly for users without avatars
   - [ ] Breadcrumbs show "Dashboard / Users" not translation keys
   - [ ] "Add New User" button text is correct

5. **User Form Page**
   - [ ] Title shows "Add New User" or "Edit User — Name"
   - [ ] Breadcrumbs correct
   - [ ] Form fields work

---

## Rollback Plan

If issues arise:
1. Keep backups of original files
2. Revert `src/routes/admin.ts` to original
3. Remove `src/auth.ts` and `src/routes/admin-auth.ts`
4. Revert view files
5. Remove CSS additions

---

## Security Notes

1. **Change the session secret** in production:
   ```bash
   export SESSION_SECRET="your-super-secure-random-string-here"
   ```

2. **Use HTTPS in production** - the `secure: true` cookie option is set automatically when `NODE_ENV=production`

3. **Consider bcrypt/argon2** for password hashing instead of SHA-256 for production use

4. **Add rate limiting** to login endpoint to prevent brute force

5. **The default admin password** should be changed immediately after first login