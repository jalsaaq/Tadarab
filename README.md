# Tadarab (تدرب) — Cooperative Trainee Management System

**Tadarab (تدرب)** is a bilingual (**Arabic / English**) Cooperative Trainee Management System built with **Laravel 12** and **Filament 5**. It streamlines the full cooperative training lifecycle across three role-gated portals—managing trainee onboarding and approval, hierarchical department rotations, daily training logs, weekly schedules, and multi-stage final evaluations with official bilingual PDF export.

---

## Key Features

### 1. Multi-Panel Architecture (Admin, Staff & Trainee)
- **Admin Panel (`/admin`)**: Restricted to `Super Admin` and `System Administrator` roles. Provides user and account-approval management, hierarchical parent/child department administration, role and direct-permission management via Filament Shield, cross-unit analytics (`TraineesPerUnitChart`, `DepartmentHoursChart`), and a Super Admin-only `.env` editor.
- **Staff Panel (`/staff`)**: Built for `Department Manager`, `Unit Head`, `Supervisor`, and `Mentor` roles with hierarchical visibility scoping (`TraineeScope`):
  - **Department Managers** oversee the root department and all descendant units.
  - **Unit Heads** oversee trainees within their assigned department/unit.
  - **Supervisors** oversee assigned trainees and submit final evaluations.
  - **Mentors** oversee assigned mentees and review/approve daily logs.
  - Includes a session-persisted **Trainee Selector**, training plan hour tracking (with correlated subquery `completed_hours` calculation), FullCalendar rotation/meeting scheduling, and a `PendingEvaluations` approval queue for Department Managers.
- **Trainee Panel (`/trainee`)**: Self-service portal for cooperative trainees featuring self-registration (`TraineeRegister`) with approval gating (`RedirectPendingUsers`), personal progress stats and charts (`PersonalTrainingStats`, `PersonalProgressChart`), daily training log submission, interactive schedule calendar, and `MyEvaluation` for viewing and downloading approved final evaluations.

### 2. Authentication, Approval Gating & SSO Readiness
- Dual-portal landing page (`/`) routing users to the **Employee Portal** (`/staff/login`) or **Trainee Portal** (`/trainee/login`).
- Standard email/password authentication, trainee self-registration, and password reset.
- **Microsoft Entra ID (Azure AD) SSO** integration via `laravel/socialite` and `socialiteproviders/microsoft-azure` (`/auth/azure/redirect`, `/auth/azure/callback`) with automatic role-based panel redirection.
- Middleware-enforced approval gating (`RedirectPendingUsers`) that routes unapproved accounts to a dedicated bilingual pending-approval screen (`/pending-approval`).

### 3. Bilingual Localization (RTL / LTR) & Workspace Personalization
- Seamless **Arabic (RTL)** and **English (LTR)** switching via `/set-lang` and the in-app **Settings** modal (`LocaleSettingsAction`), backed by `SetLocale` middleware and `lang/ar.json`.
- **Dark / Light Mode** toggle on both the portal landing page and inside Filament panels, paired with custom **Cairo** typography and brand-green/gold theming.
- **Compact UI** density toggle, collapsible desktop sidebar with a custom Livewire user footer card (`SidebarUserMenu`), and SPA navigation with a persistent dual-ring page loader (`tadarab-loader`).

### 4. Approval & Final Evaluation Workflows
- **Daily Logs**: Trainees log daily training content, outputs, session time, and hours; Mentors review logs through `pending` → `approved` / `rejected` transitions (reviewed logs are protected from deletion).
- **Training Plans**: Department rotation assignments (`department_trainee` pivot) tracking planned hours, program start/end dates, total required hours, duration in weeks, and approved completed hours.
- **3-Stage Final Evaluation Workflow**:
  1. **Draft (`draft`)**: Supervisors score 9 academic/professional criteria (*Enthusiasm, Work Quality, Initiative, Dependability, Learning Ability, Judgment, Relations, Attendance, Punctuality*) on a 1–4 scale (36 points maximum) with automatic total and percentage calculation.
  2. **Pending Manager (`pending_manager`)**: Submitted evaluations lock for editing and enter the Department Manager's `PendingEvaluations` queue.
  3. **Approved (`approved`)**: Once approved by the Department Manager, the evaluation becomes visible to the trainee in `MyEvaluation` with PDF export enabled.

### 5. Pixel-Perfect Bilingual PDF Generation
- Exports official A4 Final Evaluation reports via **`spatie/laravel-pdf`** and **`spatie/browsershot`** (headless Chromium via Puppeteer) instead of `dompdf`, ensuring proper Arabic glyph shaping, **Cairo** font weights, RTL/LTR directionality, and CSS Grid layouts.
- Protected by participant-level authorization in `FinalEvaluationPdfController` (accessible only to the trainee, submitting supervisor, or approving manager, and only after manager approval for trainees).

---

## Tech Stack

| Layer | Technology / Package | Version |
| :--- | :--- | :--- |
| **Language** | PHP | `^8.2` |
| **Framework** | Laravel Framework | `^12.0` |
| **Admin / Portals** | Filament | `^5.7` |
| **RBAC & Permissions** | `bezhansalleh/filament-shield` | `^4.3` |
| **Calendar Scheduling** | `saade/filament-fullcalendar` | `v4.0.0-beta7` |
| **Environment Editor** | `geo-sot/filament-env-editor` | `^2.0` |
| **Authentication / SSO** | `laravel/socialite` & `socialiteproviders/microsoft-azure` | `^5.29` / `^5.2` |
| **PDF Generation** | `spatie/laravel-pdf`, `spatie/browsershot`, `puppeteer` | `^2.12` / `^5.4` / `^25.5.0` |
| **Frontend Styling** | Tailwind CSS (`@tailwindcss/vite`) | `^4.3.3` |
| **Build Tooling** | Vite (`laravel-vite-plugin`) & Axios | `^7.0.7` / `^1.11.0` |
| **Testing** | PHPUnit | `^11.5.50` |

---

## Screenshots

> Add your application screenshots to `docs/screenshots/` to display them here.

- **Portal Picker (Light / Dark, RTL / LTR):** `docs/screenshots/portal-picker.png`
- **Staff Dashboard & Analytics:** `docs/screenshots/staff-dashboard.png`
- **Training Schedule Calendar:** `docs/screenshots/training-calendar.png`
- **Trainee Portal & Daily Logs:** `docs/screenshots/trainee-portal.png`
- **Final Evaluation Official PDF (Arabic / English):** `docs/screenshots/final-evaluation-pdf.png`

---

## Local Installation & Setup

### Prerequisites
- PHP 8.2+ with required Laravel extensions (`bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`)
- Composer
- Node.js & npm (required for Vite asset bundling and Puppeteer/Browsershot PDF generation)
- MySQL, MariaDB, PostgreSQL, or SQLite

### Step-by-Step Setup

1. **Install PHP and JavaScript dependencies**
   ```bash
   composer install
   npm install
   ```

2. **Configure environment variables**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update the database settings (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) in `.env` for your local database.

3. **Run database migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```
   This creates the schema, seeds the 7 Spatie roles (`RoleSeeder`), sets up the default department hierarchy (`DepartmentHierarchySeeder`), and creates a sample test user (`test@example.com`).

4. **Build frontend assets**
   ```bash
   npm run build
   ```

5. **Start the local development server**
   ```bash
   php artisan serve
   ```
   Visit `http://localhost:8000` to access the portal picker, or navigate directly to `/admin`, `/staff`, or `/trainee`.

### Optional Configuration

- **PDF Export (Browsershot / Headless Chrome):**
  If Puppeteer's headless browser binary is not yet installed, run:
  ```bash
  npx puppeteer browsers install chrome-headless-shell
  ```
  On Windows, if auto-detection cannot locate Node, npm, or Chrome, set `LARAVEL_PDF_NODE_BINARY`, `LARAVEL_PDF_NPM_BINARY`, `LARAVEL_PDF_NODE_MODULES_PATH`, and `LARAVEL_PDF_CHROME_PATH` in `.env`.

- **Microsoft Entra ID (Azure AD) SSO:**
  Set `AZURE_CLIENT_ID`, `AZURE_CLIENT_SECRET`, `AZURE_TENANT_ID`, and `AZURE_REDIRECT_URI` in `.env` to enable staff Microsoft login.
