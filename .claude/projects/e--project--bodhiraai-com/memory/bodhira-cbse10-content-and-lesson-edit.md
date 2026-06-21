---
name: bodhira-cbse10-content-and-lesson-edit
description: Grade 10 CBSE demo content + the super-admin lesson edit/re-upload feature
metadata:
  type: project
---

**Student subject visibility:** `StudentService::subjectsForStudent()` shows subjects where `is_active` AND (`school_id` = student's school OR `syllabus_id` in [school's opted syllabi + student's `syllabus_id`]) AND (`grade` = student's `grade` OR grade NULL). So a student sees content by **syllabus + grade**, not class. Test student `student@bodhira.test` (id 4) was set to grade 10 + syllabus 4 (CBSE Grade 10).

**Grade 10 CBSE demo content (2026-06-14):** `database/seeders/Cbse10ContentSeeder.php` (idempotent, NOT in DatabaseSeeder — run manually: `php84\php.exe artisan db:seed --class=Cbse10ContentSeeder --force`). Creates 6 platform subjects (`school_id` null, `syllabus_id`=CBSE-10, grade '10'): Social Science, Mathematics, Science, English, Hindi, Computer Applications. Social Science has a real first chapter "History · Chapter 1: The Rise of Nationalism in Europe" with 5 NCERT-aligned topic lessons (type `text`, `is_free`=true, `is_published`=true, content in `content_body`; video left empty for the admin to upload). The test student now sees all 6 subjects.

**Lesson edit / video re-upload (NEW LMS feature, 2026-06-14):** the super-admin Content module (`/content`, `ContentController`) previously only had lessonStore + lessonDelete — added **edit**:
- `ContentService::updateLesson(Lesson, array)` (keeps slug stable).
- `ContentController::lessonEdit` + `lessonUpdate` — re-uploads video/PDF via `FileUploadService::store(...,'lessons/{chapterId}')` and deletes the old file (`uploads->delete`), replaces thumbnail, edits title/type/notes/duration/is_free/is_published.
- Routes `content.lesson.edit` (GET `/content/lessons/{lesson}/edit`) + `content.lesson.update` (PUT/PATCH).
- View `resources/views/content/lesson-edit.blade.php` (uses the dynamic `$layout` from the `content.*` composer); an "✎ Edit" link added per lesson row in `content/chapter.blade.php`.
- Flow to add a topic video: Content Library → Social Science → chapter → lesson → Edit → Type=Video + Replace file → Save.
