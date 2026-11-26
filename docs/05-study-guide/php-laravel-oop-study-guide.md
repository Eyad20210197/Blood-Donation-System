# PHP, Laravel, OOP, and Project Study Guide — Master Index

This folder contains everything you need to understand the code and ace your university viva discussion, even with **zero prior PHP or Laravel experience**.

---

## Interactive Browser Companion (Works 100% Offline)

- **[`interactive-flow-explorer.html`](interactive-flow-explorer.html)** — Double-click this file in File Explorer to open it in Chrome or Edge! Includes:
  - **Tab 1:** Interactive step-by-step code & flow explorer for **all 12 flows** in the entire system (with `←` / `→` keyboard navigation).
  - **Tab 2:** Interactive **Folder Decoder** showing your 5 core code folders vs. Laravel's 7 internal engine folders.
  - **Tab 3:** Full-Stack Architecture Map & progress-tracking study checklist (with Light/Dark mode).

---

## Recommended Study Order

0. **[00 — Start Here: Project Map, Folders & How Everything Connects](00-project-map-and-how-to-study.md)**
   - Explains the **Full-Stack MVC + Service Layer** style, every folder in the repository (what `bootstrap/`, `Kernel.php`, `public/`, `lang/`, and `storage/` do), and how Frontend, Backend, Database, and Configurations connect.

1. **[01 — PHP Fundamentals, OOP Concepts & Design Patterns](01-php-and-oop-fundamentals.md)**
   - 5-minute PHP syntax table (`$`, `->`, `::`, `=>`, `.`) compared with JavaScript/Java.
   - The 4 OOP pillars (Encapsulation, Inheritance, Polymorphism, Abstraction) with exact examples from our files.
   - MVC, Service Layer, Dependency Injection, and the **Singleton Database Connection Pattern** (`DatabaseConnectionManager`).

2. **[02 — Laravel Fundamentals Guide](02-laravel-fundamentals.md)**
   - Step-by-step lifecycle of every click (`Route -> Middleware -> FormRequest -> Policy -> Controller -> Service -> Eloquent -> Blade`).
   - Eloquent relationships (`belongsTo`, `hasMany`, `hasOne`), Migrations, Seeders, `DB::transaction`, and private file storage.

3. **[05 — All 12 System Flows Walked Through Line-by-Line](05-all-system-flows-line-by-line.md)**
   - Every feature across **Public, Auth, Admin, Donor, and BBC** traced line-by-line from HTML form/button -> `routes/web.php` -> Middleware/Policy -> FormRequest -> Controller -> Service -> MySQL -> Blade View.

4. **[03 — Complete Project Code Walkthrough](03-project-code-walkthrough.md)**
   - Quick reference dictionary of every Service, Policy, Middleware, Model, FormRequest, and Controller method.

5. **[04 — University Viva Questions & Answers](04-viva-questions-and-answers.md)**
   - 22 most likely examiner questions with concise, ready-to-speak answers.

6. **[Setup, Run & Manual Verification Guide](../06-setup-and-verification/setup-and-verification-guide.md)**
   - Commands to start XAMPP MySQL, migrate/seed, run the server, and walk through a live 6-step demo during your presentation.
