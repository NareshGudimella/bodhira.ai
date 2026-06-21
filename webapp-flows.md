# Bodhira LMS — Functional Flows for the Mobile App

Companion to [api.md](api.md). The API doc tells the frontend **what to call**; this doc tells it **how the feature should behave** so the mobile app matches the web.

Read this top-to-bottom once. Each section describes a flow with: who it's for, what the user sees, the business rules, edge cases, and the matching endpoints.

---

## Table of contents

1. [Roles and routing](#1-roles-and-routing)
2. [B2B vs B2C](#2-b2b-vs-b2c)
3. [Onboarding & Auth](#3-onboarding--auth)
4. [Subscriptions, Trial, Paywall](#4-subscriptions-trial-paywall)
5. [Pricing, Checkout & Invoices](#5-pricing-checkout--invoices)
6. [Student app](#6-student-app)
7. [Teacher app](#7-teacher-app)
8. [Parent app](#8-parent-app)
9. [Admin & Super Admin (out-of-scope for mobile v1)](#9-admin--super-admin)
10. [Notifications](#10-notifications)
11. [Media & video playback](#11-media--video-playback)
12. [Forms, validation & error UX](#12-forms-validation--error-ux)
13. [Offline & connectivity](#13-offline--connectivity)
14. [Design tokens](#14-design-tokens)

---

## 1. Roles and routing

After login the API returns `user.role`. Route to the role's home **and** scope navigation to that role's feature set. There is no shared dashboard.

| Role | Home | Bottom tabs (recommended) |
|---|---|---|
| `student` | `GET /student/home` | Home · Learn · Quizzes · Live · AI · Profile |
| `teacher` | `GET /teacher/home` | Home · Classes · Assignments · Quizzes · Live · Profile |
| `parent` | `GET /parent/home` | Home · Children · Notifications · Profile |
| `admin` | (web admin only) | redirect them to web in v1 |
| `super_admin` | (web admin only) | redirect to web in v1 |

If a user with role `admin` or `super_admin` logs into the app, show: *"Admin tools are on web — bodhira.ai/login"* and a Logout button.

Never let the user navigate to a screen outside their role. A 403 from the API means the local role state is stale → re-fetch `GET /auth/me` and re-route.

---

## 2. B2B vs B2C

Two distinct go-to-market modes. The same user model handles both — what differs is **how content reaches them**.

| Aspect | B2B (school) | B2C (individual) |
|---|---|---|
| Onboarded by | School Admin imports/creates them | Self-registers from `/pricing` |
| `user.school_id` | set | `null` |
| `user.syllabus_id` | `null` | set (board + grade chosen at signup) |
| Content scope | Class → Subject → Chapter → Lesson | Syllabus → Subject → Chapter → Lesson |
| Live classes | from class teacher and school-wide | from anyone on the same syllabus |
| Billing | school pays per-seat (handled by admin) | student pays a subscription |
| Paywall | never (school always covers) | hits when trial / sub lapses |

The mobile app **does not** ask which mode the user is in — it reads `user.school` (object or null) and `user.grade` from `auth/me` and behaves accordingly. All endpoints already filter content the right way.

---

## 3. Onboarding & Auth

### 3.1 Splash → app start

```
[Splash logo]
    │
    ├─ token in secure storage?
    │     ├─ yes → GET /auth/me
    │     │         ├─ 200 → route by role
    │     │         └─ 401 → clear token → Welcome
    │     └─ no  → Welcome
```

### 3.2 Welcome screen

Three CTAs:
- **Sign in** → Login
- **I'm a student — start free trial** → B2C Register
- **My school gave me login** → Login (with a hint "use email or phone provided by your school")

Below: tiny role chips (Student / Teacher / Parent) — purely informational, no selection state.

### 3.3 Login

One field labeled **"Email, phone, or username"** + a Password field. The API auto-detects which it is. Don't make the user pick.

Body → `POST /auth/login`:
```json
{ "identifier": "<email|phone|username>", "password": "...", "device": "ios | android | web" }
```

**Edge cases**

| Response | What user sees |
|---|---|
| 200 | persist token → route by role |
| 422 (`errors.identifier`) | inline error under the field: "These credentials don't match our records." |
| 403 `code: account_inactive` | full-screen card: "Your account is paused. Contact your school admin." with a back button |
| 429 | toast: "Too many attempts — try again in 60 seconds." Disable the submit button for that long |

Below the form: **Forgot password?** and **Sign in with phone OTP** links.

### 3.4 Phone OTP login

Two screens:

**a) Enter phone** → `POST /auth/otp/send` → on success, push to OTP screen.
- In `local` env the server echoes the OTP — display it on screen as a yellow banner for QA: *"DEV ONLY: 482031"*.
- Failures are rare; just toast the `message`.

**b) Enter OTP** → 6 numeric inputs (auto-advance, paste-aware). On 6 digits filled, auto-submit `POST /auth/otp/verify`.
- 422 `otp_expired` → red banner: "Code expired" + a **Resend** button (calls `otp/send` again).
- 422 `otp_invalid` → shake animation + "Wrong code". Don't clear the digits; let them edit.
- Success → same as login: persist token + route.

### 3.5 Forgot password (email link)

Single field → `POST /auth/password.email` (web route — API equivalent not yet exposed; in v1 of the app, open the web URL `/forgot-password` in an in-app browser). Show: "If that email exists, we sent reset instructions" regardless of result (don't reveal whether the email exists).

### 3.6 B2C self-registration (the `/pricing → /register/student` funnel on web)

On web a visitor browses `/pricing`, taps **Get Started** on a plan card, and lands on a 30-second sign-up form. The mobile version is **identical in spirit** but native:

```
[Pricing screen] ── tap a plan ──▶ [Register form]
                                        │
                                        ▼
                       trial starts immediately
                                        │
                       free plan? ───▶ student home
                       paid plan? ───▶ Checkout
```

**Register form fields** (single screen, scrollable):
1. Full name
2. Email
3. Phone (optional — but if filled, must be unique)
4. Password + Confirm password
5. **Syllabus** picker — grouped by board (CBSE, ICSE, State boards). Required.
6. Checkbox: *"I accept the Terms and Privacy Policy"*

Body → `POST /auth/register`:
```json
{
  "name":"...", "email":"...", "phone":"...",
  "password":"...", "password_confirmation":"...",
  "role":"student",
  "grade":"<derived from picked syllabus.grade>"
}
```

> **Note:** the web form also persists `syllabus_id`. The current API `register` endpoint accepts a `school_code` (B2B), not `syllabus_id` (B2C). For mobile B2C, **call the web register endpoint** instead, or wait for the upcoming `auth/register-individual` API addition. Track which route you used; behavior after is the same.

**After success:**
- A `Subscription` is created in `trialing` status with `trial_ends_at = now + plan.trial_days` (default 7).
- The token is returned — log the user in.
- If the plan they chose is free or no plan was picked → route to `student.home`.
- If the plan they chose is paid → route to **Checkout** (next section) with the subscription id.

Show a sticky banner on the first student-home view after signup: *"Your N-day free trial has started. Cancel anytime."* — dismissible.

### 3.7 Logout

- One-tap from Profile → `POST /auth/logout` → clear token → Welcome.
- "Sign out of all devices" → `POST /auth/logout-all`. Use sparingly; same routing.

---

## 4. Subscriptions, Trial, Paywall

Only B2C (`user.school_id === null`) students hit this.

### 4.1 Status model

A `Subscription` is created at register-time and goes through:

```
trialing ──▶ active ──▶ past_due ──▶ cancelled
   │
   └──▶ (no payment, trial expired) ──▶ past_due
```

The mobile app should treat **`trialing` and `active` as "can use the app"**. Anything else (`past_due`, `cancelled`, `paused`) is **gated**.

The web app uses a `subscribed` middleware on the `/student/*` routes that redirects gated users to `/paywall`. Mobile must do the same: if any `/student/*` endpoint returns **403 with `code: subscription_required`** (or similar), push the Paywall screen on top of whatever the user tapped.

### 4.2 Paywall screen

Triggered when:
- A gated student opens any locked screen.
- A trial expires while the app is open (re-check on resume from background).

Show:
1. Friendly headline: *"Your free trial has ended"* or *"Your subscription expired"*.
2. List of available plans (call `GET /pricing-plans` — see §5.1).
3. Pre-selected plan = the one they were on; toggle Monthly/Yearly.
4. **Continue** → starts checkout.
5. Small "Log out" link in the footer.

The paywall is a **modal**, not a tab. Dismissing it returns to Welcome, not the locked screen.

---

## 5. Pricing, Checkout & Invoices

### 5.1 Pricing screen

Same data as web `/pricing`. Plans are read from the DB by Super Admin (dynamic) — never hardcode.

Two columns of plans:
- **Individual** (B2C — shown in the app)
- **School** (B2B — not relevant in app; hide)

Each plan card displays:
- Name (e.g. "Premium")
- Price for current cycle (Monthly default; toggle to Yearly recomputes)
- Trial days (e.g. "Includes 7-day free trial")
- Feature bullet list (`features` JSON array)
- "Most popular" ribbon when `is_featured: true`
- **Get Started** button (primary on featured, secondary on others)

> Pricing API: not yet a dedicated endpoint — for v1 the app should either embed the same DB-driven data via a small `/api/v1/pricing/plans` endpoint (to be added) or open the web `/pricing` in an in-app browser. Recommended: add the endpoint; treat plans as cached for 5 minutes.

### 5.2 Checkout flow

Triggered from:
- B2C register with paid plan
- Paywall continue
- Pricing → Get Started while already logged in

```
[Checkout screen]
├── Selected plan summary (name, cycle, trial info)
├── Order breakdown
│     Subtotal   ₹599.00
│     GST (18%)  ₹107.82
│     Total      ₹706.82
└── [Pay ₹706.82 with Razorpay]    ← primary button
```

GST rate is `InvoiceService::TAX_RATE_BPS / 100 = 18%`. Backend computes; frontend displays.

**Demo mode:** if the backend is in demo mode (no Razorpay key configured), the **Pay** button auto-completes the order without opening the Razorpay sheet. Show a small badge **"DEMO"** next to the button so testers know.

**Real mode (Razorpay):**
1. Frontend submits to `POST /checkout/{subscription}/complete` to get the order detail (or pre-creates the order via `BillingManager`).
2. Open Razorpay's native SDK (or web sheet in WebView).
3. On `payment.captured` callback → POST back with `razorpay_payment_id`, `razorpay_order_id`, `razorpay_signature` to `complete`.
4. Server verifies the signature, activates the subscription, generates an invoice, emails the PDF, and returns the invoice.

On success → **Thank You screen**:
- ✅ icon + "Payment successful"
- Invoice number: `BDH-INV-2026-00001`
- "We've emailed your invoice to {email}"
- **Download invoice (PDF)** button → fetches `GET /invoices/{invoice}/download`
- **Continue to dashboard** → student home

### 5.3 Invoice rules

- Number format: `BDH-INV-{year}-{sequence}` (e.g. `BDH-INV-2026-00042`).
- Sequence resets per year.
- PDF is generated via dompdf, stored under `storage/app/public/invoices/`, accessible via `Storage::disk('public')`.
- Email is sent automatically (logged to `storage/logs/laravel.log` in `MAIL_MAILER=log` dev mode — show a dev banner if env is `local`).
- Mobile can re-fetch the PDF anytime from Profile → Billing → Invoices.

---

## 6. Student app

### 6.1 Home

`GET /student/home` returns dashboard tiles. Layout:

```
┌─────────────────────────────────┐
│  Greeting + streak              │
│  "Good morning, Riya 🔥 4 days" │
├─────────────────────────────────┤
│  Today's live classes (carousel)│
│   ─ Algebra revision · 10:00 AM │
├─────────────────────────────────┤
│  Continue learning              │
│   ─ last-watched lesson card    │
├─────────────────────────────────┤
│  Pending assignments (count)    │
│  Next quiz                      │
├─────────────────────────────────┤
│  AI Recommendations (chips)     │
└─────────────────────────────────┘
```

Tap behaviors:
- Live class card → Live class detail
- Continue learning → resume the lesson
- Pending assignments → Assignments tab
- Recommendation chip → start a new AI session pre-filled with that topic

Pull-to-refresh re-calls `/student/home`.

### 6.2 Subjects → Chapters → Lessons

A **3-deep drill-down**:

```
Subjects tab ──▶ Subject detail ──▶ Lesson player
   (cards)         (chapter list)
```

**Subjects screen** (`GET /student/subjects`)
- Grid of subject cards (icon emoji, name, chapter count, color accent).
- For B2B students: filtered to subjects taught in their enrolled class.
- For B2C: filtered to subjects on their `syllabus_id`.

**Subject detail** (`GET /student/subjects/{subject}`)
- Subject hero (icon + name + progress bar across all chapters).
- Chapter list (ordered, accordion-style). Each row shows lesson count and a small progress chip.

**Chapter expanded → lesson list** (`GET /student/chapters/{chapter}/lessons`)
- Each lesson row: type icon (▶ video / 📄 text / 📕 pdf / ❓ quiz), title, duration label (`9m`, `45s`), free/locked badge.
- Tap → opens the lesson player.

**Lesson player** (`GET /student/lessons/{lesson}`)

Behavior depends on `type`:

| Type | UI |
|---|---|
| `video` | Full-screen video player with custom controls; play/pause, seek bar, fullscreen, mute, captions if available. Send `POST /student/lessons/{lesson}/progress` every ~10 seconds with `watched_seconds`. When watched ≥ 90% of `duration_sec`, send one final call with `"completed": true`. |
| `text` | Render `content_body` as HTML. Track scroll depth; when user reaches the bottom, send `completed: true`. |
| `pdf` | Embed PDF viewer (`react-native-pdf` / browser native on web). Track page reached; completed when last page hit. |
| `quiz` | Push to the quiz attempt screen (§6.3) using the linked `quiz_id`. |

**Lesson navigation:** `siblings` in the response is the adjacent-lesson list. Show **Previous** / **Next** buttons that consume it without going back to the list.

### 6.3 Quizzes

**Quiz list** (`GET /student/quizzes`)
- Sections: *Upcoming*, *In progress*, *Recently attempted*.
- Each card: title, subject, duration, marks, status badge.

**Quiz detail** (`GET /student/quizzes/{quiz}`)
- Quiz info (no answers exposed). **Start quiz** button — on tap → `POST /student/quizzes/{quiz}/start` → routes to attempt screen.

**Attempt screen**

State machine:
```
in_progress ──▶ submitted (terminal)
   │
   └──▶ abandoned (timeout — server-side)
```

- One question per screen with a top progress bar (`3 / 12`).
- Numeric timer if `duration_min` is set — turns red in last 60s.
- Save each answer locally **and** call `POST /student/attempts/{attempt}/answer` (don't wait — fire-and-forget; queue retries if offline).
- Bottom nav: Previous / Next / Flag for review.
- A **Question pad** modal shows all questions, marking answered (●), unanswered (○), flagged (◑).
- **Submit** confirmation modal: *"You have 2 unanswered questions. Submit anyway?"*
- On submit → `POST /student/attempts/{attempt}/submit` → Results screen.

**Results screen** (`GET /student/attempts/{attempt}/result` on web; API returns the score on submit)
- Big score circle: `7 / 10`
- Percentage and pass/fail badge (server determines pass mark)
- Per-question review: question + your answer + correct answer + explanation (if provided)
- **Retake** if `retakes_allowed > attempts_used` else greyed

### 6.4 Assignments

**List** — upcoming due first, then graded, then past-due.
Each card: title, class, subject, due date, status (`pending` / `submitted` / `graded`), marks if graded.

**Detail**
- Description, attachment download, due date, max marks.
- **Submit** form: text body + optional file attachment.
- After submit: show status `Submitted at <time>`.
- After grading (push notification): show score + teacher feedback.

### 6.5 AI Doubt Solver

**Sessions list** (`GET /student/ai/sessions`)
- Each row: title (auto-derived from first message), last message timestamp, message count.
- Empty state: hero with a few suggestion chips (from `GET /student/ai/recommendations`).

**Conversation** (`GET /student/ai/sessions/{session}`)
- Standard chat UI: user bubbles right, assistant bubbles left.
- Assistant messages render Markdown + LaTeX (`$x^2$` blocks).
- Composer at the bottom; tap **Send** → `POST /student/ai/sessions/{session}/messages`.
- The endpoint is `throttle:ai = 30/min`. On 429, disable input for `Retry-After` seconds and show: *"Slow down — you've been busy."*
- Long replies stream visually (you can simulate by gradually revealing chunks — server returns the full reply at once for now).

**Start a new session**
- `+` button in Sessions list → push composer screen → on first send: `POST /student/ai/sessions` with the first `body`. Server creates the session and returns the user + assistant pair.

### 6.6 Live classes

**List** (`GET /student/live-classes`)
- Bucketed sections: **🔴 Live now**, **⏰ Upcoming**, **Past**.
- Live cards have a red border and a primary **Join now** button.
- Upcoming cards show relative time ("in 2h 15m").

**Detail** (`GET /student/live-classes/{live}`)
- Teacher name, subject, scheduled time, duration, description.
- Action button changes by `live_status`:
  - `scheduled` → disabled "Opens at 10:00 AM"
  - `live` → primary **Join now**
  - `ended` → muted "This class has ended"
  - `cancelled` → red "This class was cancelled"

**Join flow**
1. Tap Join → `POST /student/live-classes/{live}/join`.
2. Server records attendance and returns `meeting_url`.
3. **Open `meeting_url` in an in-app browser / WebView** — DO NOT open in system browser (keeps the app session).
4. On exit from the WebView, return to the live class detail screen.

Errors:
- 403 → "You're not in the audience for this class." (rare; means scope changed)
- 410 → "This class was cancelled."
- 422 → "No meeting link configured."

> Provider note: most classes are Jitsi (`provider: "jitsi"`, URL `https://meet.jit.si/bodhira-...`). Some may be `external` (Zoom / Google Meet / Teams) — same flow, same WebView.

### 6.7 Profile

Sections:
1. Header: avatar, name, role badge, school name (B2B) or syllabus label (B2C).
2. Stats: streak, hours studied, lessons completed, AI sessions, average quiz score.
3. **Subscription card** (B2C only): plan name, status chip, "Renews on …" or "Trial ends …", **Manage** → Pricing.
4. **Billing & Invoices** (B2C only): list of past invoices with download links.
5. Settings: edit profile, change password, language, notifications.
6. Help: FAQs, Contact support.
7. Legal: Terms, Privacy, Refund (open via in-app browser to web pages).
8. **Log out** (red text).

---

## 7. Teacher app

### 7.1 Home

`GET /teacher/home` — dashboard with:
- Today's schedule (live classes hosted by this teacher today)
- Pending grading count
- Recent submissions feed
- Quick actions: **Schedule live class** · **Create assignment** · **Take attendance**

### 7.2 Classes

`GET /teacher/classes` — list of classes the teacher leads or teaches a subject in.

**Class detail** (`GET /teacher/classes/{class}`)
- Tabs: **Students** · **Subjects** · **Recent activity**
- Floating action button: ➕ posts a quick action sheet (Take attendance / Schedule live / Create assignment)

### 7.3 Attendance

**Date picker** → loads `GET /teacher/classes/{class}/attendance?date=YYYY-MM-DD`

**Grid UI:**
- Vertical list of students; each row has 4 segmented buttons: P · A · L · E (Present / Absent / Late / Excused).
- "Mark all present" header button.
- Save button stays sticky at bottom; calls `POST /teacher/classes/{class}/attendance` with `{ date, records: { studentId: status, ... } }`.
- Success toast + return to class.

### 7.4 Assignments

**List** — sortable by due date, class, status.

**Create form**:
1. Pick class (the teacher's own classes only)
2. Subject (optional)
3. Title, description (rich text textarea)
4. Attachment URL (file picker → uploads to backend → URL inserted; v1 can defer to plain URL field)
5. Due date
6. Max marks

`POST /teacher/assignments`

**Assignment detail** — submissions tab shows all submitted students. Tap a submission → grading screen.

**Grading screen**
- View student's work (text + attachment download)
- Score input (0..maxMarks)
- Feedback textarea
- `POST /teacher/submissions/{submission}/grade`
- After save → next ungraded submission auto-loads (smooth flow).

### 7.5 Quizzes

- List of quizzes created by this teacher with attempts count.
- Tap → **Analytics** screen (`GET /teacher/quizzes/{quiz}/analytics`): average score, distribution histogram, hardest questions table, attempt-by-attempt list.

Quiz **creation** is web-only in v1 (complex content editor) — show a card: *"Build quizzes on the web — bodhira.ai/content/quizzes"* with a deep-link button.

### 7.6 Live classes

**Schedule form** (`POST /teacher/live-classes`):
1. Title (required)
2. Description (optional, multiline)
3. **Audience picker** — 3 mutually-exclusive radios:
   - **A class I teach** → class dropdown (the teacher's own classes)
   - **All students on a syllabus** (B2C) → syllabus dropdown
   - **School-wide** → no extra field
4. Subject (optional)
5. Scheduled at (datetime picker, must be future)
6. Duration in minutes (5..480, default 45)
7. Provider:
   - **Jitsi Meet** (default) — server auto-generates a unique room URL
   - **External link** — text field for Zoom/Meet/Teams URL

On submit → server schedules the class, fires `LiveClassScheduled` database notifications to the audience, returns the class.

**List** — sortable by date, filter by status. Each card shows the status badge derived from `live_status`.

**Detail**
- Meeting URL with **Copy** and **Open** buttons.
- **Start / Join now** when `live_status === 'live'` or `'scheduled'`.
- **Cancel class** button (red, with confirm) → `POST /teacher/live-classes/{live}/cancel`.
- Attendees list with `joined_at` timestamps (live-updates if attendance pings in the open detail screen — poll every 30s).

### 7.7 Profile

Same shape as student profile minus billing (teachers don't pay) plus:
- "My classes" shortcut
- Email signature for emails sent to students (future)

---

## 8. Parent app

Parents link to one or more children (a `parent_child` pivot with `relation`).

### 8.1 Home

`GET /parent/home` — overview cards summarising all linked children.

### 8.2 Children list

`GET /parent/children` — one row per child. Tap a row → Child detail.

### 8.3 Child detail

Tabs inside:
- **Overview** (`GET /parent/children/{student}` — name, class, syllabus, recent activity)
- **Attendance** (`GET /parent/children/{student}/attendance?month=YYYY-MM`)
  - Calendar grid; tap a date for the status. Cycle months with arrows.
- **Performance** (`GET /parent/children/{student}/performance`)
  - Per-subject grade chart, quiz score trend, assignment grades table.
- **Assignments** (`GET /parent/children/{student}/assignments`)
  - Same shape as student's assignment list, read-only.

All `{student}` endpoints 403 if not linked → fall back to children list and toast "Link expired."

---

## 9. Admin & Super Admin

Out of scope for the mobile app in v1. Both roles get all CRUD on web. If they log into the app, route them to a placeholder screen with a "Open admin panel on web" button.

What's in the admin panel today (web):
- School Admin: users, classes, subjects, syllabi (school-scoped), analytics, billing.
- Super Admin: schools, all-users view, revenue, AI usage, platform syllabi, dynamic pricing plans CRUD, manual billing grants.

---

## 10. Notifications

### 10.1 In-app drawer

A bell icon (top-right or top-bar on every authenticated screen) opens the notifications drawer.

- Header shows the unread count badge from `meta.unread_count`.
- Pull-to-refresh.
- Each item renders:

```
[icon emoji]  Title                       2h ago
              Short body line
              [bullet] meta hints (host, subject, etc.)
```

- Unread items have a subtle blue dot on the left.
- Tap → open `url` (in-app navigation if it's an app deep link; WebView otherwise) **and** call `POST /me/notifications/{id}/read`.
- Bottom action: **Mark all read** → `POST /me/notifications/read-all`.

### 10.2 Known notification types

| `type` | Icon | Title | Action target |
|---|---|---|---|
| `live_class.scheduled` | 🎥 | New live class | Student live detail |
| `assignment.created` | 📝 | New assignment | Student assignment detail |
| `grade.posted` | ⭐ | Assignment graded | Student assignment detail |
| `quiz.posted` | ✏️ | New quiz available | Student quiz detail |
| `subscription.activated` | ✅ | Subscription active | Student profile / billing |

Render unknown types defensively — show `data.title` + `data.body`, fall back to the generic 🔔 if `icon` is missing.

### 10.3 Push notifications

- v1 polls `/me/notifications` every 60 seconds while the app is foregrounded.
- v2 will add FCM (Android) and APNs (iOS). When wired, the push payload mirrors the database row's `data` field so the same renderer handles both.

---

## 11. Media & video playback

### 11.1 Relative URLs

All uploaded asset URLs come back **relative** (e.g. `/media/lessons/41/master.mp4`) so they work regardless of host (`127.0.0.1`, `localhost`, production). The frontend must:

1. Read API base URL from app config.
2. Prepend it to any URL that starts with `/`.
3. Leave absolute `http(s)://` URLs untouched (external Zoom links, etc.).

### 11.2 Video streaming

- All `/media/...` URLs support HTTP **Range** requests (server returns 206 Partial Content).
- The video player **must** send `Authorization: Bearer <token>` on every Range request — that means:
  - **React Native:** use `react-native-video` with `source={{ uri, headers: { Authorization: '...' } }}`.
  - **Web:** Use a fetch + Blob URL proxy, or set the header via service worker. A bare `<video src="...">` won't include it.
  - **Flutter:** use `video_player` with `httpHeaders`.
- MP4 files are stored faststart-remuxed (moov atom at the front) so play starts immediately without buffering the whole file.

### 11.3 Thumbnails

`lesson.thumbnail` is also a relative URL. Use a standard image component with the same base-URL prepending logic.

---

## 12. Forms, validation & error UX

### 12.1 Field-level errors

When a 422 returns `errors: { field: ["message"] }`:
- Highlight the matching field with a red border.
- Show the **first message** in red below it.
- Scroll to the topmost errored field.

### 12.2 Form-level errors

Anything that isn't field-specific goes into a top toast (`message` from the response body).

### 12.3 Optimistic vs pessimistic

- **Optimistic** (don't wait for server): toggling a flag/notification mark-read, scrubbing in a video, drafting an answer.
- **Pessimistic** (wait + spinner): submitting an attempt, paying, logging in, sending a chat message.

### 12.4 Confirm dialogs

Use a native confirm modal for **destructive** or **irreversible** actions:
- Cancel a live class
- Submit a quiz
- Log out
- Delete an attempt

Always default the destructive button to the **right** and the cancel to the **left** to match platform conventions.

---

## 13. Offline & connectivity

### 13.1 Read paths

Cache responses for `/student/home`, `/student/subjects`, `/student/subjects/{id}`, `/student/chapters/{id}/lessons`, `/student/lessons/{id}` for **5 minutes** so re-opening the app feels instant. Background-revalidate on focus.

### 13.2 Write paths

These must work offline → queue and retry on reconnect:
- `POST /student/lessons/{lesson}/progress`
- `POST /student/attempts/{attempt}/answer`
- `POST /me/notifications/{id}/read`

Show a small "offline — your progress will sync when you're back online" banner.

### 13.3 Network errors vs auth errors

| Symptom | Treat as |
|---|---|
| Total failure to reach server (DNS, TCP) | Network — offline banner, retry on tap |
| 401 | Auth — clear token, route to Welcome |
| 5xx | Server — generic error card with **Try again** button |

---

## 14. Design tokens

Match the web app for visual consistency. Pull these from `resources/views/app/assets/` on web:

```
Brand primary:   #6366F1   (indigo)
Brand secondary: #8B5CF6   (violet)
Success:         #22C55E
Danger:          #EF4444
Warning:         #F59E0B

Text 1: #111827 (light) / #F9FAFB (dark)
Text 2: #6B7280
Border: #E5E7EB (light) / #374151 (dark)
Bg-soft: #F3F4F6 (light) / #1F2937 (dark)

Radius: 8px (cards), 12px (modals)
Font: Inter (or platform default if Inter unavailable)
```

Subject color tokens come from the data — render the chip with `subject.color` directly.

Icons are emoji-first (matches the web). Use Material/SF icons only for chrome (back, close, settings).

---

## 15. Glossary

| Term | Meaning |
|---|---|
| **Syllabus** | Combination of board + grade (e.g. CBSE Grade 9). B2C students pick one at signup. |
| **Klass** | The PHP-safe model name for a school class (since `class` is reserved). API field is just `class_id` / `class`. |
| **Plan** | A pricing tier (Individual Basic, Premium, School Pro, etc.) authored by Super Admin. |
| **Subscription** | A user's (or school's) ongoing access record. `subscribable_type` is `User` or `School`. |
| **Live class** | A scheduled real-time session hosted by a teacher on Jitsi or an external link. |
| **Attempt** | A student's single try at a quiz. |
| **Audience scope** | Who can see/join a live class — `class`, `syllabus`, or `school`. |
| **Live status** | Runtime-derived state of a live class — `scheduled` / `live` / `ended` / `cancelled`. |
| **Demo mode** | When payment gateway keys are not configured; checkout auto-completes for testing. |

---

## 16. Changelog

- **2026-06-05** — Initial draft. Covers all auth, billing, student, teacher, parent flows, notifications, media, offline behavior, and design tokens for mobile v1.
