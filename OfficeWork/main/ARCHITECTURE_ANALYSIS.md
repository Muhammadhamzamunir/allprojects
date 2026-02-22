# Fixitize Architecture Analysis - Frontend & Backend Flow

## 🏗️ Architecture Overview

Your application uses a **Token-Based SPA Architecture** with multi-tenancy:
- **Backend**: Laravel (API)
- **Frontend**: Vue.js (SPA)
- **Authentication**: Laravel Sanctum with Bearer Tokens (NOT session-based)
- **Multi-tenancy**: Stancl Tenancy (subdomain-based)

---

## 📊 Complete Request Flow

### 1. **Initial Page Load** (Web Routes)

```
User visits: https://dev.fixitize.space
     ↓
web.php (Line 41-66)
     ↓
Check: Is domain in central_domains? ['app.fixitize.com', 'app.fixitize.space']
     ↓
NO → Route to: layouts.frontend (Line 64)
     ↓
frontend.blade.php loads Vue.js SPA
     ↓
Vue Router takes over all subsequent routing
```

**File**: `routes/web.php`
```php
if (in_array(request()->getHost(), config('tenancy.central_domains'))) {
    // Central app routes (login/register pages)
} else {
    // Tenant routes - Load Vue SPA
    Route::get('/{any}', function () {
        return view('layouts.frontend');
    })->where('any', '.*')->name('app');
}
```

---

### 2. **Vue.js Initialization** (Frontend)

**File**: `resources/views/layouts/frontend.blade.php`
```html
<div id="app"></div>
<script type="module" src="{{ asset('build/assets/main.js') }}"></script>
```

**File**: `vue/src/main.js`
- Creates Vue app
- Loads Vuex store (manages state)
- Loads Vue Router (client-side routing)
- Initializes WebSockets
- Mounts to `#app`

---

### 3. **Authentication Flow** (API)

#### Login Process:

```
User enters credentials
     ↓
Vue: LoginComponent.vue
     ↓
axios.post('/api/login', {email, password})
     ↓
Laravel: api.php → AuthController@login
     ↓
Middleware: InitializeTenancyByDomain (identifies tenant from subdomain)
     ↓
AuthController creates:
  - Access Token (Bearer Token, expires in 2 hours)
  - Refresh Token (expires in 7/30 days)
     ↓
Returns JSON:
{
  user: {...},
  access_token: { token: "...", expires_at: "..." },
  refresh_token: { token: "...", expires_at: "..." }
}
     ↓
Vue stores in:
  - Vuex Store (state.user.token)
  - localStorage (TOKEN, REFRESH_TOKEN)
     ↓
All subsequent API calls include:
  Authorization: Bearer <token>
```

**File**: `app/Http/Controllers/Api/Auth/AuthController.php`
```php
public function login(Request $request) {
    // Validates credentials
    // Generates Access Token (2 hours)
    // Generates Refresh Token (7 or 30 days based on remember_me)
    return response()->json([
        'access_token' => $accessToken,
        'refresh_token' => $refreshToken,
    ]);
}
```

---

### 4. **API Request Flow**

#### Every API Request:

```
Vue Component makes API call
     ↓
axios interceptor adds headers:
  - Authorization: Bearer <token>
  - X-BRANCH: <branch_id>
     ↓
Laravel: routes/api.php
     ↓
Middleware Chain:
  1. InitializeTenancyByDomain (subdomain → tenant)
  2. PreventAccessFromCentralDomains
  3. auth:sanctum (validates Bearer token)
  4. throttle:auth-500-per-min
     ↓
Controller executes
     ↓
Returns JSON response
```

**File**: `routes/api.php`
```php
Route::middleware([
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::middleware(['auth:sanctum', 'throttle:auth-500-per-min'])->group(function () {
        // All authenticated routes
    });
});
```

**File**: `vue/src/axios.js`
```javascript
axiosClient.interceptors.request.use(config => {
    config.headers.Authorization = `Bearer ${store.state.user.token}`;
    config.headers['X-BRANCH'] = store.state.branch;
    return config;
});
```

---

### 5. **Token Refresh Flow**

```
API request returns 401/419
     ↓
axios interceptor catches error
     ↓
Checks: Is refresh_token available?
     ↓
YES → POST /api/refresh-token
     ↓
Laravel validates refresh token
     ↓
Returns new:
  - access_token
  - refresh_token
     ↓
Vue updates localStorage & Vuex
     ↓
Retries original failed request
```

**File**: `vue/src/axios.js` (Lines 60-123)
```javascript
if (error.response && [401, 419].includes(error.response.status)) {
    const refreshToken = localStorage.getItem('REFRESH_TOKEN');
    const res = await axiosClient.post(`/refresh-token`, { refresh_token: refreshToken });
    // Update tokens and retry request
}
```

---

## ⚠️ CSRF Token Issue Analysis

### **Problem**: You're experiencing CSRF token mismatch

### **Root Cause**: Architecture Mismatch

**Your App Uses**: Token-Based Authentication (Bearer Tokens)  
**CSRF Protection Is For**: Session-Based Authentication (Cookies)

---

## 🔍 Why CSRF Token Mismatch is Happening

### **Current Environment Variables**:
```bash
SESSION_DOMAIN=app.fixitize.space        # ❌ Wrong for tenant subdomains
SANCTUM_STATEFUL_DOMAINS=                # ❌ Empty
SESSION_DRIVER=file                      # ✅ OK (but not needed for APIs)
SESSION_SECURE_COOKIE=true               # ✅ OK
```

### **The Issue**:

1. **SESSION_DOMAIN is too specific**
   - Set to `app.fixitize.space` (without leading dot)
   - Blocks cookies on `dev.fixitize.space`, `demo.fixitize.space`
   - Sessions can't be shared across tenant subdomains

2. **SANCTUM_STATEFUL_DOMAINS is empty**
   - Sanctum doesn't know which domains to trust for CSRF
   - All API requests are treated as "stateless" (token-only)

3. **CORS doesn't support credentials**
   - `supports_credentials = false` in cors.php
   - Browser won't send cookies even if they exist

---

## ✅ Do You Need Sessions for API Calls?

### **Short Answer**: NO

Your architecture is **Token-Based** (stateless), not session-based.

### **Two Authentication Approaches**:

#### **Approach 1: Stateless (What You're Using) ✅ RECOMMENDED**
```
Authentication: Bearer Token in Authorization header
Sessions: NOT NEEDED
CSRF: NOT NEEDED
Cookies: NOT NEEDED
```

**Pros**:
- Scalable across multiple servers
- Works with mobile apps
- No session management overhead
- Multi-tenant friendly

**Cons**:
- Requires secure token storage
- Need token refresh mechanism

#### **Approach 2: Stateful (Session-Based)**
```
Authentication: Session cookies
Sessions: REQUIRED
CSRF: REQUIRED
Cookies: REQUIRED
```

**Pros**:
- Built-in Laravel auth
- Automatic CSRF protection

**Cons**:
- Requires sticky sessions
- Complex multi-tenant setup
- Mobile apps not supported

---

## 🎯 Your Current Issues & Solutions

### **Issue 1: Mixed Authentication Pattern**

**Problem**:
- Using Bearer tokens (stateless)
- But some routes checking for sessions/CSRF
- Especially routes in `web.php` with `tenant` middleware

**File**: `routes/web.php` (Lines 28-39)
```php
Route::middleware(['tenant', 'throttle:20,1'])->group(function () {
    Route::get('/directories', [RegistryController::class, 'get']);
    Route::post('/bookings', BookingController::class);
    // These routes use CSRF protection from 'web' middleware group
});
```

**Solution**: These routes should either:
1. Be in `api.php` with Bearer token auth
2. OR excluded from CSRF verification in `VerifyCsrfToken.php`

Currently, `/bookings` IS excluded (Line 15 of VerifyCsrfToken.php) ✅

---

### **Issue 2: Axios Configuration**

**Problem**: Hardcoded localhost URL

**File**: `vue/src/axios.js` (Line 11)
```javascript
baseURL: `http://demo.localhost:8000/api`,  // ❌ Hardcoded
```

**Solution**: Use dynamic URL
```javascript
baseURL: `${window.location.origin}/api`,  // ✅ Dynamic
```

---

### **Issue 3: Session Domain Configuration**

**Problem**: Sessions blocked on tenant subdomains

**Current**:
```bash
SESSION_DOMAIN=app.fixitize.space  # Only works on app.fixitize.space
```

**Solution**:
```bash
SESSION_DOMAIN=.fixitize.space     # Works on all subdomains
```

**BUT**: You don't actually need sessions for your API!

---

## 🚀 RECOMMENDED FIXES

### **Option A: Pure Token-Based (RECOMMENDED)**

#### 1. **Update axios.js**
```javascript
const axiosClient = axios.create({
    baseURL: `${window.location.origin}/api`,  // Dynamic URL
    headers: {
        'Content-Type': 'application/json'
    },
    // withCredentials: false  // Don't send cookies
});
```

#### 2. **Update .env**
```bash
# Session not needed for API auth
SESSION_DOMAIN=.fixitize.space
SESSION_DRIVER=file

# Sanctum stateful domains (only if using cookie auth)
# Leave empty for pure token-based
SANCTUM_STATEFUL_DOMAINS=

# CORS - no credentials needed
CORS_SUPPORTS_CREDENTIALS=false
```

#### 3. **Verify VerifyCsrfToken.php**
Make sure API routes are excluded:
```php
protected $except = [
    '/api/*',  // All API routes
    '/bookings',
    // ... other public routes
];
```

---

### **Option B: Hybrid Approach (If You Need Sessions)**

If some parts need sessions (like public booking widget):

#### 1. **Update .env**
```bash
SESSION_DOMAIN=.fixitize.space                    # Leading dot for all subdomains
SANCTUM_STATEFUL_DOMAINS=*.fixitize.space         # Allow all tenant subdomains
SESSION_DRIVER=database                            # Use database for multi-server
SESSION_SECURE_COOKIE=true
SESSION_SAMESITE=lax
```

#### 2. **Update cors.php**
```php
'supports_credentials' => true,  // Allow cookies
```

#### 3. **Update axios.js**
```javascript
const axiosClient = axios.create({
    baseURL: `${window.location.origin}/api`,
    withCredentials: true,  // Send cookies
});
```

---

## 🔧 Specific Areas to Check

### **1. Tenant Middleware Routes** (`web.php`)

These routes use `tenant` middleware but are in `web.php`:
```php
Route::middleware(['tenant', 'throttle:20,1'])->group(function () {
    Route::get('/directories', ...);
    Route::post('/bookings', ...);  // Public form submissions
});
```

**Questions**:
- Are these called from Vue SPA or external forms?
- Do they need authentication?
- Should they be in `api.php` instead?

### **2. ResolveTenant Middleware**

**File**: `app/Http/Middleware/ResolveTenant.php`

This uses `Application-Key` header, not subdomain:
```php
$applicationKey = $request->header('Application-Key') ?? $request->key;
```

**Questions**:
- When is this used vs `InitializeTenancyByDomain`?
- Are you using both tenant resolution methods?

### **3. WebSocket Configuration**

**File**: `vue/src/main.js` (Lines 140-146)
```javascript
wsHost: 'demo.localhost',  // ❌ Hardcoded
wsPort: 6001,
```

Should be dynamic:
```javascript
wsHost: window.location.hostname,  // ✅ Dynamic
```

---

## 📋 Step-by-Step Fix Guide

### **Step 1: Update Axios Configuration**
```bash
cd /var/www/fixitize/vue
```

Edit `src/axios.js`:
```javascript
const axiosClient = axios.create({
    baseURL: `${window.location.origin}/api`,
    headers: {
        'Content-Type': 'application/json'
    }
});
```

### **Step 2: Update Environment Variables**

For **pure token-based** (recommended):
```bash
nano /var/www/fixitize/.env
```

Change:
```bash
SESSION_DOMAIN=.fixitize.space
```

### **Step 3: Clear Caches**
```bash
cd /var/www/fixitize
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

### **Step 4: Rebuild Vue**
```bash
cd /var/www/fixitize/vue
npm run build
```

### **Step 5: Test**
1. Visit `https://dev.fixitize.space`
2. Login
3. Check browser console for errors
4. Check Network tab for Authorization headers

---

## 🐛 Debugging Checklist

- [ ] Check axios baseURL is dynamic (not hardcoded)
- [ ] Verify Authorization header is sent with every API request
- [ ] Check token is stored in localStorage
- [ ] Verify tenant is resolved from subdomain correctly
- [ ] Check CSRF is excluded for API routes
- [ ] Verify SESSION_DOMAIN has leading dot
- [ ] Check browser cookies (should be minimal for token auth)
- [ ] Test token refresh flow on 401 errors

---

## 📊 Summary

### **Your Architecture**:
✅ Token-Based (Bearer)  
✅ Stateless API  
✅ Vue.js SPA  
✅ Multi-tenant (subdomain)

### **What You DON'T Need**:
❌ Session cookies for API auth  
❌ CSRF tokens for API routes  
❌ SANCTUM_STATEFUL_DOMAINS (unless using cookie auth)

### **What You DO Need**:
✅ Dynamic axios baseURL  
✅ Bearer token in Authorization header  
✅ Token refresh mechanism (already implemented)  
✅ SESSION_DOMAIN with leading dot (for any session routes)

### **The CSRF Issue**:
The CSRF token mismatch is likely happening because:
1. Some routes in `web.php` expect sessions/CSRF
2. Axios might be hardcoded to wrong URL
3. SESSION_DOMAIN blocks cookies on tenant subdomains

**Solution**: Follow Option A (Pure Token-Based) above.

---

## 🎯 Next Steps

1. Review which routes truly need sessions vs tokens
2. Move API routes from `web.php` to `api.php`
3. Update axios baseURL to be dynamic
4. Fix SESSION_DOMAIN for any session-based routes
5. Test thoroughly on all subdomains

Need more help? Check specific files mentioned above!

