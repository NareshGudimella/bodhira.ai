# Bodhira LMS — Frontend API Guide

Reference for the mobile/web frontend that talks to the Bodhira backend.

- **Base URL (dev):** `http://127.0.0.1:8000/api/v1`
- **Base URL (prod):** `https://<host>/api/v1`
- **Auth:** Laravel Sanctum bearer tokens (stateless)
- **Format:** JSON request + JSON response
- **Roles:** `student`, `teacher`, `parent`, `admin`, `super_admin`

---

## 1. Conventions

### 1.1 Required headers

| Header | Value | When |
|---|---|---|
| `Accept` | `application/json` | **always** |
| `Content-Type` | `application/json` | for POST / PATCH bodies |
| `Authorization` | `Bearer <token>` | every endpoint except `auth/register`, `auth/login`, `auth/otp/send`, `auth/otp/verify`, `/ping` |
| `X-Device` | `ios | android | web` *(optional)* | helps telemetry |

### 1.2 Response envelope

**Success:**
```json
{
  "success": true,
  "message": "Logged in.",
  "data": { ... },
  "meta": { "current_page": 1, "per_page": 25, "total": 80, "last_page": 4 }
}
```

- `message` is `null` when not provided by the controller.
- `meta` is present only for paginated lists.

**Failure:**
```json
{
  "success": false,
  "message": "Invalid OTP.",
  "code": "otp_invalid",
  "errors": { "field": ["validation message"] }
}
```

- `code` is a machine-readable hint (`otp_expired`, `otp_invalid`, `account_inactive`, …) when relevant.
- `errors` is present for 422 validation responses and mirrors Laravel's bag.

### 1.3 HTTP status codes

| Code | Meaning |
|---|---|
| 200 | OK |
| 201 | Created |
| 401 | Missing / invalid bearer token |
| 403 | Authenticated but not allowed (wrong role, not your resource, school mismatch) |
| 404 | Resource not found |
| 410 | Resource was cancelled (e.g. live class) |
| 419 | CSRF (only web app — never API) |
| 422 | Validation failed |
| 429 | Rate limit hit (`throttle:auth`, `throttle:otp`, `throttle:ai`) |
| 5xx | Server error — show generic message, retry on 503 |

### 1.4 Timestamps

All `*_at` fields are ISO-8601 with timezone: `2026-06-05T10:00:00+00:00`.
Display the user's local timezone when rendering.

### 1.5 IDs

Notification IDs are UUID strings. Every other ID is a positive integer.

---

## 2. Health

### `GET /ping`

Public. Use to confirm reachability and clock-sync.

```json
{ "success": true, "data": { "service": "bodhira-api", "time": "2026-06-05T10:00:00+00:00" } }
```

---

## 3. Authentication

Tokens are issued by `register`, `login`, and `otp/verify`. Each token is bound to one device and one role; store it in secure storage (Keychain / EncryptedSharedPreferences / `localStorage` for web). Send as `Authorization: Bearer <token>`.

### 3.1 Register — `POST /auth/register`

Self-service B2C registration (student / teacher / parent).

**Body**
```json
{
  "name": "Riya Sharma",
  "email": "riya@example.com",
  "phone": "+919812345670",
  "password": "secret123",
  "password_confirmation": "secret123",
  "role": "student",
  "grade": "9",
  "school_code": "BDH-001"
}
```

| Field | Type | Notes |
|---|---|---|
| `name` | string ≤120 | required |
| `email` | email ≤160 | required, unique |
| `phone` | string ≤20 | optional, unique |
| `password` | string ≥6 | required, must match `password_confirmation` |
| `role` | enum | `student | teacher | parent` (admins are created by super_admin) |
| `grade` | string ≤10 | optional |
| `school_code` | string | optional B2B code; attaches user to that school |

**201 response** — same shape as `login` (user + token).

### 3.2 Login — `POST /auth/login`

**Body**
```json
{
  "identifier": "riya@example.com",
  "password": "secret123",
  "device": "iphone-15"
}
```

`identifier` accepts email, phone, or username — the backend auto-detects.

**200 response**
```json
{
  "success": true,
  "message": "Logged in.",
  "data": {
    "user": {
      "id": 7, "name": "Riya Sharma", "email": "riya@example.com", "phone": "+919812345670",
      "role": "student", "role_label": "Student", "avatar": null, "grade": "9",
      "gender": null, "dob": null, "status": "active",
      "school": { "id": 1, "name": "Bodhira Academy", "code": "BDH-001", "logo": "/uploads/schools/1/logo.png" },
      "email_verified": false, "phone_verified": true,
      "created_at": "2026-06-01T05:00:00+00:00"
    },
    "token": "12|aBcDeFg...HhIjK",
    "token_type": "Bearer"
  }
}
```

**Errors**

| Status | `code` | Reason |
|---|---|---|
| 422 | — | wrong credentials (`errors.identifier`) |
| 403 | `account_inactive` | user disabled or pending |
| 429 | — | too many attempts (5 / min) |

### 3.3 Phone OTP

Two-step phone-based login. OTP is 6 digits, valid for 10 minutes.

**`POST /auth/otp/send`**
```json
{ "phone": "+919812345670" }
```
Returns `{ "phone": "+919812345670" }`. In `local` env only, the actual OTP is included as `otp` (for QA convenience).

**`POST /auth/otp/verify`**
```json
{ "phone": "+919812345670", "otp": "482031", "device": "android-pixel" }
```
Same response shape as `login`.

Errors return `code: otp_expired` or `code: otp_invalid` (both 422).

### 3.4 Current user — `GET /auth/me`

Returns the same `user` object as login. Call on app start to verify the token is still valid.

### 3.5 Logout

- `POST /auth/logout` — revokes the current token only.
- `POST /auth/logout-all` — revokes every token for the user (sign-out everywhere).

---

## 4. Notifications (any role)

### `GET /me/notifications`

Paginated, newest first. 25 per page.

```json
{
  "success": true,
  "data": [
    {
      "id": "9e1b…uuid",
      "type": "live_class.scheduled",
      "icon": "🎥",
      "title": "New live class",
      "body": "Algebra revision on Jun 6, 2026 · 10:00 AM",
      "meta": { "live_class_id": 2, "scheduled_at": "...", "host": "Anita Sharma" },
      "url": "https://app.bodhira.ai/student/live/2",
      "read_at": null,
      "created_at": "2026-06-05T09:30:00+00:00"
    }
  ],
  "meta": { "current_page": 1, "per_page": 25, "total": 13, "last_page": 1, "unread_count": 4 }
}
```

`type` values seen so far: `live_class.scheduled`, `assignment.created`, `grade.posted`, `quiz.posted`, `subscription.activated`. Display the icon emoji as-is and link to `url` on tap.

### `POST /me/notifications/{id}/read` — mark one read
### `POST /me/notifications/read-all` — returns `{ "marked": N }`

---

## 5. Student endpoints (`role:student`)

### 5.1 Home — `GET /student/home`

```json
{
  "data": {
    "greeting": "Good morning, Riya",
    "streak_days": 4,
    "subjects": [ /* SubjectResource[] */ ],
    "todays_classes": [ /* live_classes starting today */ ],
    "pending_assignments": 2,
    "next_quiz": { "id": 12, "title": "Trigonometry warm-up", "starts_at": "..." }
  }
}
```

### 5.2 Profile — `GET /student/profile`

Returns aggregate stats (points, badges, hours studied, ranking) — keep flexible; treat as a free-form object.

### 5.3 Subjects

`GET /student/subjects` → list. Each item:
```json
{ "id": 3, "name": "Mathematics", "icon": "🧮", "color": "#3B82F6", "grade": "9", "chapters_count": 12 }
```

`GET /student/subjects/{subject}` → subject + chapter list. 403 if subject is for a different school or grade.

### 5.4 Chapters & lessons

`GET /student/chapters/{chapter}/lessons` →
```json
{
  "data": {
    "chapter": { "id": 9, "title": "Linear equations", "subject_id": 3 },
    "lessons": [
      {
        "id": 41, "chapter_id": 9, "title": "Intro video", "slug": "intro-video",
        "type": "video", "thumbnail": "/uploads/lessons/41/thumb.jpg",
        "content_url": "/media/lessons/41/master.m3u8",
        "duration_sec": 540, "duration_label": "9m", "is_free": true, "sort_order": 1
      }
    ]
  }
}
```

`type` ∈ `video | text | pdf | quiz`. For videos, hit `content_url` with a `Range` header — the server supports HTTP 206 partial responses.

`GET /student/lessons/{lesson}` → same lesson object plus `content_body` (HTML for text lessons), `progress` (your latest), and a `siblings` list of adjacent lessons in the chapter.

`POST /student/lessons/{lesson}/progress`
```json
{ "watched_seconds": 320, "completed": false }
```
Send every ~10 seconds while playing. Response gives back the persisted `status`, `watched_seconds`, `progress_percent`.

### 5.5 Quizzes

| Endpoint | Purpose |
|---|---|
| `GET /student/quizzes` | upcoming + recent attempts (≤20) |
| `GET /student/quizzes/{quiz}` | quiz details with question list (no answers exposed) |
| `POST /student/quizzes/{quiz}/start` | begin attempt → returns `attempt.id` |
| `POST /student/attempts/{attempt}/answer` | save one answer (see body below) |
| `POST /student/attempts/{attempt}/submit` | finalize, returns score |

Answer body:
```json
{ "question_id": 88, "answer": { "selected_option_ids": [3] } }
```
The `answer` shape varies by question type — keep it generic: `selected_option_ids` for MCQ/multi, `text` for fill-in, `boolean` for true/false.

Submit response:
```json
{ "data": { "attempt_id": 14, "score": 7, "total_marks": 10, "percent": 70, "submitted_at": "..." } }
```

### 5.6 AI Doubt Solver (`throttle:ai` — 30 req/min)

| Endpoint | Purpose |
|---|---|
| `GET /student/ai/sessions` | list past chats (newest first) |
| `POST /student/ai/sessions` | start new session, optional `body` posts the first user message |
| `GET /student/ai/sessions/{session}` | full message history |
| `POST /student/ai/sessions/{session}/messages` | `{ "body": "Why is 2x+3=11 → x=4?" }` → returns the new user + assistant messages |
| `GET /student/ai/recommendations` | suggested topics for the student |

Reply payload:
```json
{
  "data": {
    "user":      { "id": 201, "role": "user",      "content": "Why is …?", "created_at": "..." },
    "assistant": { "id": 202, "role": "assistant", "content": "Because …",  "created_at": "..." }
  }
}
```

### 5.7 Live classes

| Endpoint | Purpose |
|---|---|
| `GET /student/live-classes` | bucketed list |
| `GET /student/live-classes/{live}` | detail |
| `POST /student/live-classes/{live}/join` | records attendance + returns meeting URL |

List response:
```json
{
  "data": {
    "live_now":  [{ "id":1, "title":"Algebra revision", "scheduled_at":"...", "duration_min":60, "host_name":"Anita Sharma", "live_status":"live",      "subject_id":null }],
    "upcoming":  [{ "id":2, "title":"Geometry",         "scheduled_at":"...", "duration_min":45, "host_name":"Vivek Rao",    "live_status":"scheduled", "subject_id":null }],
    "past":      [/* ≤20 ended */]
  }
}
```

Join response:
```json
{ "message": "Recorded join.", "data": { "meeting_url": "https://meet.jit.si/bodhira-…", "provider": "jitsi", "live_status": "live" } }
```

Errors: 403 (not in audience), 410 (cancelled), 422 (no meeting URL configured).

`live_status` is computed runtime: `scheduled` (future), `live` (now within `scheduled_at` + `duration_min`), `ended`, `cancelled`. Use it instead of relative time comparisons on the client.

---

## 6. Teacher endpoints (`role:teacher`)

### 6.1 Home & classes

| Endpoint | Purpose |
|---|---|
| `GET /teacher/home` | dashboard tiles (today's classes, pending grading, etc.) |
| `GET /teacher/classes` | classes the teacher leads or teaches a subject in |
| `GET /teacher/classes/{class}` | class detail (students, subjects, recent activity) |

Class card shape:
```json
{ "id": 1, "label": "Grade 9 - A", "grade": "9", "section": "A", "students_count": 32, "academic_year": "2026-27" }
```

### 6.2 Attendance

`GET /teacher/classes/{class}/attendance?date=2026-06-05` →
```json
{
  "data": {
    "date": "2026-06-05",
    "records": [
      { "student_id": 17, "name": "Riya Sharma", "roll_no": "9A-07", "status": "present" }
    ]
  }
}
```

`POST /teacher/classes/{class}/attendance`
```json
{
  "date": "2026-06-05",
  "records": { "17": "present", "18": "absent", "19": "late" }
}
```
Each value must be `present | absent | late | excused`. Returns `{ "saved": N }`.

### 6.3 Assignments

| Endpoint | Purpose |
|---|---|
| `GET /teacher/assignments` | list |
| `POST /teacher/assignments` | create |
| `GET /teacher/assignments/{assignment}` | detail with submissions |
| `POST /teacher/submissions/{submission}/grade` | grade one submission |

Create body:
```json
{
  "class_id": 1, "subject_id": 3,
  "title": "Linear equations worksheet",
  "description": "Solve all 12 problems",
  "attachment_url": "https://files.bodhira.ai/x.pdf",
  "due_date": "2026-06-10", "max_marks": 20
}
```

Grade body:
```json
{ "score": 18, "feedback": "Excellent work — watch step 7." }
```

### 6.4 Quizzes

- `GET /teacher/quizzes` — list (with `attempts_count`, `is_published`)
- `GET /teacher/quizzes/{quiz}/analytics` — aggregate stats (avg, distribution, top wrong questions)

### 6.5 Live classes

| Endpoint | Purpose |
|---|---|
| `GET /teacher/live-classes` | classes hosted by this teacher |
| `POST /teacher/live-classes` | schedule new |
| `GET /teacher/live-classes/{live}` | detail + attendee list |
| `POST /teacher/live-classes/{live}/cancel` | cancel; students see `live_status: cancelled` |

Create body:
```json
{
  "title": "Algebra revision",
  "description": "Chapter 5 doubts",
  "scope_type": "class",
  "class_id": 1,
  "syllabus_id": null,
  "subject_id": 3,
  "scheduled_at": "2026-06-07 10:00:00",
  "duration_min": 60,
  "provider": "jitsi",
  "meeting_url": null
}
```

| Field | Notes |
|---|---|
| `scope_type` | `class` (B2B enrolled students) / `syllabus` (B2C students on that board+grade) / `school` (everyone in the teacher's school) |
| `class_id` / `syllabus_id` | required iff `scope_type` matches; ignore the others |
| `scheduled_at` | future datetime, `Y-m-d H:i:s` |
| `provider` | `jitsi` (auto-generates a Jitsi room) or `external` (then `meeting_url` is required) |

201 returns the live-class object (same shape as `GET`). Students in the audience receive a notification automatically.

Detail response adds an `attendees` array:
```json
"attendees": [
  { "user_id": 17, "name": "Riya Sharma", "joined_at": "2026-06-07T10:01:30+00:00", "left_at": null }
]
```

---

## 7. Parent endpoints (`role:parent`)

| Endpoint | Purpose |
|---|---|
| `GET /parent/home` | dashboard for all linked children |
| `GET /parent/children` | list linked students with `relation` (mother / father / guardian) |
| `GET /parent/children/{student}` | overview |
| `GET /parent/children/{student}/attendance?month=2026-05` | monthly grid |
| `GET /parent/children/{student}/performance` | grades, quiz scores, trend |
| `GET /parent/children/{student}/assignments` | upcoming + recent |

All `{student}` endpoints 403 if the parent isn't linked to that student.

---

## 8. Admin endpoints (`role:admin` or `super_admin`, scoped to their school)

### Users

| Endpoint | Purpose |
|---|---|
| `GET /admin/users?role=student&q=riya&per_page=20` | paginated search |
| `POST /admin/users` | create student / teacher / parent |
| `PATCH /admin/users/{user}` | update |
| `POST /admin/users/{user}/toggle` | activate / deactivate |

User create/update body — required: `name`, `role`; optional: `email`, `phone`, `username`, `gender`, `grade`, `dob`, `password` (required on create). `role` ∈ `student | teacher | parent`.

### Classes

| Endpoint | Purpose |
|---|---|
| `GET /admin/classes` | list |
| `POST /admin/classes` | `{ "grade":"9","section":"A","academic_year":"2026-27","class_teacher_id":15 }` |
| `GET /admin/classes/{class}` | detail (students + subjects) |
| `POST /admin/classes/{class}/students` | enroll: `{ "student_id":17, "roll_no":"9A-07" }` |
| `DELETE /admin/classes/{class}/students/{student}` | unenroll |
| `POST /admin/classes/{class}/subjects` | link: `{ "subject_id":3, "teacher_id":15 }` |
| `DELETE /admin/classes/{class}/subjects/{subject}` | unlink |

### Subjects

| Endpoint | Purpose |
|---|---|
| `GET /admin/subjects` | list |
| `POST /admin/subjects` | create |
| `PATCH /admin/subjects/{subject}` | update |
| `DELETE /admin/subjects/{subject}` | delete |

Body: `name` (req), `grade`, `icon` (emoji ≤8), `color` (hex), `description`, `is_active`.

### `GET /admin/analytics`

Returns school-wide KPI block (open shape — render as cards).

---

## 9. Super Admin endpoints (`role:super_admin`, prefix `/super`)

| Endpoint | Purpose |
|---|---|
| `GET /super/home` | platform dashboard |
| `GET /super/schools` | every school |
| `POST /super/schools` | onboard a new school |
| `GET /super/schools/{school}` | detail |
| `PATCH /super/schools/{school}` | edit |
| `POST /super/schools/{school}/toggle` | enable/disable |
| `GET /super/users` | every user across the platform |
| `GET /super/revenue` | revenue breakdown |
| `GET /super/ai-usage` | AI token consumption per school / user |
| `GET /super/health` | platform health check |

---

## 10. Rate limits

| Limiter | Scope | Default |
|---|---|---|
| `throttle:auth` | login + register + verify-OTP | 5 req/min per IP |
| `throttle:otp` | send-OTP | 3 req/min per IP |
| `throttle:ai` | student AI endpoints | 30 req/min per user |
| (global) | everything else | 60 req/min per user |

A 429 response includes `Retry-After` (seconds). Back off + display a friendly toast.

---

## 11. Frontend integration checklist

1. **App start** — read stored token → `GET /auth/me`. On 401, clear token and route to login.
2. **Login screens** — use `POST /auth/login` (email/phone/username via the `identifier` field). On success, persist `token` + `user.role` and route by role.
3. **Role routing** — `student` → `/student/home`, `teacher` → `/teacher/home`, `parent` → `/parent/home`, `admin`/`super_admin` → admin shells.
4. **Pull-to-refresh / poll** — `GET /me/notifications` every 60s while foregrounded (or wire FCM/APNs later). Use `unread_count` from `meta` for the badge.
5. **Live class join** — `POST /student/live-classes/{live}/join` → open `data.meeting_url` in an in-app browser / WebView; do **not** open in the system browser, you'll lose context.
6. **Video lessons** — set `Authorization` header on the `<video>` element (use `xhr` proxy on web, `headers` on `react-native-video`). Respect 206/Range for scrubbing.
7. **Error UX** — show `message`; if `errors` is present and 422, attach to form fields by key.
8. **Logout** — always call `POST /auth/logout` then clear local token. On 401, just clear locally (token is already dead server-side).

---

## 12. Quick cURL examples

```bash
# Login
curl -X POST http://127.0.0.1:8000/api/v1/auth/login \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"identifier":"student@bodhira.test","password":"password","device":"web"}'

# List live classes (student)
curl http://127.0.0.1:8000/api/v1/student/live-classes \
  -H "Accept: application/json" \
  -H "Authorization: Bearer 12|aBcDeFg..."

# Schedule a live class (teacher)
curl -X POST http://127.0.0.1:8000/api/v1/teacher/live-classes \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -H "Authorization: Bearer 12|aBcDeFg..." \
  -d '{"title":"Algebra revision","scope_type":"class","class_id":1,"scheduled_at":"2026-06-07 10:00:00","duration_min":60,"provider":"jitsi"}'

# Record lesson progress
curl -X POST http://127.0.0.1:8000/api/v1/student/lessons/41/progress \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -H "Authorization: Bearer 12|aBcDeFg..." \
  -d '{"watched_seconds":320,"completed":false}'
```

---

## 13. Changelog

- **2026-06-05** — Initial doc. Covers auth, notifications, all role-scoped endpoints including live classes (jitsi+external), subjects/lessons/quizzes, AI doubt solver, parent dashboards, admin & super-admin CRUD.
