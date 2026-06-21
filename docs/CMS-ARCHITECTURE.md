# Bodhira Marketing CMS — Architecture

> A self-contained, fully-dynamic CMS layered onto the existing Laravel 13 monolith.
> It powers **only the public marketing site** (home, about, features, contact, blog,
> pricing copy, footer, navigation, brand). **It does not touch the LMS dashboards**
> (student / teacher / parent / school-admin / super-admin) — those keep their current
> models, controllers and views unchanged.

## Goals

- Every public-facing string, image, icon, link, SEO field and CTA is stored in the DB and editable from an admin UI.
- Built natively in the existing stack (Laravel + Blade + Tailwind), reusing the current auth, roles, `FileUploadService`, `AuditLog`, and the `public_html/assets/app-web` design system.
- Managed by **Super Admin** (platform owner). School admins are unaffected.
- Pricing reuses the existing `plans` table — not duplicated.

## Where it lives

| Concern | Location |
|---|---|
| Admin UI | New `/cms/*` routes, `super_admin` only, dedicated `layouts/cms.blade.php` |
| Controllers | `app/Http/Controllers/Cms/*` |
| Service | `app/Services/Cms/SettingsService.php` (cached settings accessor) |
| Models | `app/Models/Cms/*` |
| Migrations | `database/migrations/2026_06_14_1000*` |
| Seeder | `database/seeders/CmsSeeder.php` (ports current static content) |
| Public render | `PageController` resolves a `Page` + its `PageSection`s and renders blocks |

## ER overview

```
site_settings(group, key, value json, type)                 ── global brand / SEO / contact / analytics / footer

pages(slug, name, template, status, meta_*, og_image, schema json, sort, is_system, deleted_at)
  └─< page_sections(page_id, type, key, eyebrow, heading, subheading, body, media_url, data json, sort, is_active)

services(icon, title, slug, excerpt, body, image_url, sort, is_active, is_featured, deleted_at)
features(icon, title, description, sort, is_active)
faqs(category, question, answer, sort, is_active)
testimonials(name, role, company, avatar_url, quote, rating, sort, is_active, is_featured, deleted_at)
team_members(name, role, photo_url, bio, socials json, sort, is_active, deleted_at)

blog_categories(name, slug, description, sort, is_active)
tags(name, slug)
blog_posts(blog_category_id, author_id→users, title, slug, excerpt, body, cover_image_url,
           status, published_at, is_featured, views, reading_minutes, meta_*, og_image, deleted_at)
blog_post_tag(blog_post_id, tag_id)

navigation_menus(key, name)
  └─< menu_items(navigation_menu_id, parent_id, label, url, target, icon, sort, is_active)
social_links(platform, label, url, icon, sort, is_active)

media_folders(parent_id, name, slug)
media(media_folder_id, disk, path, url, mime, size, width, height, alt, title, original_name)

contact_messages(name, email, phone, subject, message, status, ip_address, user_agent)
newsletter_subscribers(email, name, status, ip_address, confirmed_at)
```

Reused existing tables: `plans` (pricing), `student_enquiries` (lead form), `audit_logs` (morph audit), `users` (blog author).

## Section block model

A `Page` is an ordered list of `page_sections`. Each section has a `type` (e.g. `hero`,
`about`, `stats`, `services`, `features`, `promo`, `testimonials`, `faq`, `cta`, `logos`,
`team`, `rich_text`) and a flexible `data` JSON payload for type-specific fields. The public
renderer maps `type` → a Blade partial in `resources/views/cms/blocks/{type}.blade.php`.
New section types = one partial + one admin sub-form; no schema change.

## Settings groups

`general` (site name, tagline, logo light/dark, favicon, default OG) · `brand` (colors, fonts,
icon pack) · `contact` (email, phone, whatsapp, address, map embed) · `seo` (default title
suffix, meta description, robots, GTM/GA/Pixel codes, sitemap toggle) · `footer` (about blurb,
copyright, columns) · `theme` (mode, radius, accent).

Accessed via `cms_setting('general.site_name', 'Bodhira')` helper backed by `SettingsService`
(cached forever, busted on save).

## Security & integrity

- All `/cms` routes behind `auth` + `role:super_admin` (existing `EnsureRole` middleware).
- CSRF on every form (existing global middleware).
- Uploads go through the existing `FileUploadService` (extension + MIME + size validation, `storeCloud`).
- Mutations recorded in `audit_logs` via a small `LogsCmsActivity` trait.
- Soft deletes on user-authored content (`pages`, `blog_posts`, `services`, `testimonials`, `team_members`).
- Slugs unique; published blog posts require `published_at <= now()`.

## Delivery phases

1. **Schema** — migrations + models + seeder (this phase).
2. **Admin** — `/cms` dashboard, settings, page/section builder, blog, media, menus, leads, CRUD for content blocks.
3. **Frontend** — `PageController` renders pages dynamically from CMS; block partials; dynamic header/footer/SEO.
</content>
</invoke>
