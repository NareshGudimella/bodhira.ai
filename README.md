# Bodhira LMS

AI-powered EdTech platform — Laravel 13 + MySQL + Sanctum. Single API serves both the mobile app and the web. Five roles, twelve modules, ~95 endpoints.

## Stack

| Layer | Tech |
|---|---|
| Backend | Laravel 13.8, PHP 8.3+ |
| Database | MySQL 8.0+ |
| Auth | Sanctum (Bearer for mobile, session for web — SPA stateful mode) |
| Admin UI | Tailwind CDN + custom brand component CSS |
| Student/Teacher/Parent UI | Custom Blade design system (`public_html/assets/app-web/styles.css`) |
| AI | Anthropic Claude (with topic-aware stub fallback) |
| Billing | Razorpay + Stripe (with manual-grant fallback) |
| Files | Local disk via `storage/app/public` (swap to S3 in prod) |
| Notifications | Database channel (mail wired for password reset) |

## Roles & dashboards

| Role | URL | Demo email |
|---|---|---|
| Student | `/student` | `student@bodhira.test` |
| Teacher | `/teacher` | `teacher@bodhira.test` |
| Parent | `/parent` | `parent@bodhira.test` |
| School Admin | `/admin` | `admin@bodhira.test` |
| Super Admin | `/super` | `super@bodhira.test` |

Password for all demo accounts: `password`.

## Local dev

```bash
# 1. Install deps
composer install
npm install   # only if you want to compile assets via Vite

# 2. Configure
cp .env.example .env
php artisan key:generate
# Edit .env: set DB creds (MySQL)

# 3. Migrate + seed demo data
php artisan migrate:fresh --seed

# 4. Serve (do NOT use artisan serve with this public_html/ setup)
cd public_html
php -S 127.0.0.1:8000
```

Open <http://127.0.0.1:8000/login>.

## Domain model

- 7 schools, multi-tenant
- Subjects → Chapters → Lessons (video/PDF/text)
- Classes ↔ Students (pivot), Classes ↔ Subjects (with assigned teacher)
- Parent ↔ Student linking
- Quizzes → Questions → Attempts → Answers
- Assignments → Submissions (graded)
- Attendance (per class, per date)
- AI chat sessions + messages
- Achievements, Announcements, Audit log
- Payments (billing history) + Notifications

## API

72+ endpoints under `/api/v1/*`. Auth via Sanctum bearer tokens. SPA web also gets API parity via Sanctum stateful sessions.

Generate the Postman collection:

```bash
php artisan bodhira:postman
# Wrote 72 endpoints to storage/app/bodhira-api.postman_collection.json
```

Import the JSON into Postman or Insomnia. Set `{{token}}` after login.

## Production

See [DEPLOY.md](DEPLOY.md) for the full runbook (Nginx config, supervisord queue worker, backups, pre-launch checklist).

## Security

- **Sessions:** database driver, HttpOnly + Lax SameSite cookies. Encrypt in prod.
- **CSRF:** enabled on all web POST/PUT/PATCH/DELETE except `/webhooks/*` (signature-verified).
- **Rate limits:** 8/min on `/login`, 3/min on `/otp/send`, 20/min on AI, 60/min on webhooks.
- **Headers:** `Strict-Transport-Security`, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, CSP (allows Tailwind CDN + Razorpay). See `app/Http/Middleware/SecurityHeaders.php`.
- **HTTPS:** auto-redirected in production via `ForceHttps` middleware.
- **Uploads:** extension + MIME-type validated, size-capped per category (video 200 MB, PDF 50 MB, doc 50 MB, image 10 MB).
- **Webhook secrets:** HMAC-SHA256 verified for both Razorpay and Stripe (Stripe also enforces a 5-minute timestamp window).

## Compliance

- Public pages: [/terms](resources/views/legal/terms.blade.php), [/privacy](resources/views/legal/privacy.blade.php), [/refund](resources/views/legal/refund.blade.php)
- Cookie banner on auth pages, dismissable, localStorage-persisted
- DPDP Act (India) consent flow assumed via school enrolment
- Audit log table tracks admin actions

## Tests

```bash
# PHPUnit feature tests
php artisan test

# HTTP-level smoke tests (need running server)
cd public_html && php -S 127.0.0.1:8000 &
cd ..
for f in tests/smoke_*.php; do php "$f"; done
```

## Architecture

```
┌──────────────────────────────────────────────────────────┐
│  Mobile App  ←──┐                    ┌──→  Web (Blade)   │
│                 ↓                    ↓                   │
│           ┌─────────────────────────────────┐            │
│           │   API layer (Sanctum)           │            │
│           │   routes/api.php  →  /v1/*      │            │
│           └─────────────────────────────────┘            │
│                          ↓                               │
│           ┌─────────────────────────────────┐            │
│           │  Services (StudentService,      │            │
│           │  TeacherService, ParentService, │            │
│           │  AdminService, SuperAdminService│            │
│           │  ContentService, AiService,     │            │
│           │  BillingManager, FileUpload…)   │            │
│           └─────────────────────────────────┘            │
│                          ↓                               │
│           Eloquent + MySQL  +  Local/S3 storage          │
└──────────────────────────────────────────────────────────┘
```

Services are the single source of truth — both API controllers and web controllers call them. Swap a storage driver or AI provider in one place.

## License

MIT.
