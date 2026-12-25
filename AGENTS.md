# AGENTS.md

Agent instructions for working in this Laravel + Livewire application.

---

## Build/Lint/Test Commands

### PHP Commands
```bash
# Run all tests
php artisan test

# Run single test file
php artisan test tests/Feature/Auth/RegistrationTest.php

# Run single test with filter
php artisan test --compact --filter=testName

# Run lint check (Pint)
./vendor/bin/pint --parallel --test

# Run lint fix (Pint)
./vendor/bin/pint --parallel

# Fix only modified files
./vendor/bin/pint --dirty --format agent

# Clear config cache
php artisan config:clear

# Tinker (PHP REPL)
php artisan tinker --execute 'Your::code();'
```

### NPM Commands
```bash
# Development server (Vite)
npm run dev

# Production build
npm run build
```

### Composer Commands
```bash
# Full dev setup (install, migrate, npm install, build)
composer setup

# Dev server (concurrently runs: PHP server, queue, logs, Vite)
composer run dev

# Run lint + tests (CI pipeline)
composer test

# Check lint only
composer lint:check

# Fix lint
composer lint
```

### Artisan Commands
```bash
# List routes
php artisan route:list

# Filter routes by method/name/path
php artisan route:list --method=GET --name=users --path=api

# Create files
php artisan make:model --help
php artisan make:livewire ComponentName
php artisan make:test --pest TestName
php artisan make:migration create_table_name
```

---

## Code Style Guidelines

### General Conventions
- **PHP Version**: 8.4+
- **Indent**: 4 spaces (see `.editorconfig`)
- **Curly braces**: Always required, even for single-line bodies
- **Line endings**: LF
- **Trailing whitespace**: Trimmed
- **Encoding**: UTF-8

### PHP Specific
```php
// Constructor property promotion (PHP 8+)
public function __construct(public GitHub $github) { }

// Return types - always explicit
public function isAccessible(User $user, ?string $path = null): bool

// Enum keys - TitleCase
enum Status: string {
    case Active = 'active';
    case Inactive = 'inactive';
}

// Array shape PHPDoc
/** @return array<string, string> */

// Prefer PHPDoc blocks over inline comments
// Only add inline comments for exceptionally complex logic
```

### Laravel Conventions
- Use `php artisan make:` commands for new files
- Use Eloquent API Resources for APIs (with versioning)
- Prefer named routes with `route()` function
- Define `$fillable`/`$guarded` on every model
- Use `Route::livewire()` for full-page Livewire components
- Keep state server-side in Livewire; validate in actions

### Naming Conventions
| Type | Convention | Example |
|------|------------|---------|
| Models | PascalCase | `User`, `UserProfile` |
| Controllers | PascalCase + Controller | `ProfileController` |
| Livewire Components | PascalCase | `Settings/Profile` |
| Methods | camelCase | `updateProfile()` |
| Variables | camelCase | `$userName` |
| Traits | PascalCase | `ProfileValidationRules` |
| Database Tables | snake_case | `user_profiles` |
| Foreign Keys | singular_table_id | `user_id` |
| Enums | TitleCase | `Status`, `UserRole` |

### Imports
- PSR-4 autoloading: `App\` for app code
- Use fully qualified class names in imports
- Group imports: internal Laravel, then third-party, then local

### Error Handling
- Use `report()`/`render()` on exception classes
- Use `ShouldntReport` for exceptions that should not log
- Never suppress errors in production

---

## Frontend Conventions

### Tailwind CSS (v4)
- **Import syntax**: `@import "tailwindcss";` (not `@tailwind` directives)
- **Config**: CSS-first with `@theme` directive, not `tailwind.config.js`
- Use `gap` utilities instead of margins for sibling spacing
- Support dark mode with `dark:` variant
- Avoid deprecated v3 utilities (`bg-opacity-*`, `flex-shrink-*`, etc.)

### Filament UI (Admin Panel)
- Use Filament v5 components for admin panel UI
- Icons: Heroicons (default)
- Component namespace: `App\Filament\`
- Use Filament forms, tables, schemas, and actions

#### Filament Form Conventions
- **Always add `->columns(1)` on the `$schema`** in form schemas to force single-column layout on all screen sizes:
```php
public static function configure(Schema $schema): Schema
{
    return $schema
        ->columns(1)  // ← REQUIRED: force 1 column on all breakpoints
        ->components([
            Section::make()
                ->schema([
                    TextInput::make('name')->required(),
                    // ...
                ]),
        ]);
}
```
- Without `->columns(1)`, Filament v5 defaults to `--cols-lg: repeat(2, minmax(0, 1fr))` which creates 2 columns on large screens
- Form input components use `Filament\Forms\Components\*` namespace (TextInput, Select, Toggle, RichEditor, Textarea)
- Layout components use `Filament\Schemas\Components\*` namespace (Section, Grid, Group, Fieldset)
- Do NOT set `maxContentWidth = Width::Full` on pages — it conflicts with parent property types

### Livewire (v4)
- Single-file components (SFC) are the default format
- Use `wire:key` in all loops
- Use `wire:model.live` for instant updates
- Validate and authorize in actions (treat like HTTP requests)
- Keep state server-side

---

## Standard Form & CRUD Design System (/forms)

**Reference implementation**: `resources/views/forms.blade.php` (route `GET /forms`). All styling lives in `resources/css/app.css` (single Tailwind v4 entry). Use these standard classes for **every** form, CRUD table, or component page so the whole app stays consistent.

### Design Tokens (CSS Variables in `:root`)

Full 25→950 palettes are defined: `--gray-*`, `--primary-*` (green, `#1b8354` brand), `--success-*`, `--warning-*`, `--danger-*`, `--info-*`, `--gold-*`, `--lavender-*`. Plus semantic tokens:
- `--text-default: #161616`, `--text-typography: #131826`
- `--theme-black: var(--gray-950)`
- `--text-link-primary: var(--primary-600)`

**Never hardcode hex colors** in views. Always reference the CSS variable via inline `style="color: var(--gray-500)"` or a component class.

### Page Background
- Body background: `background-color: var(--gray-100)`

### Typography
- `.dga-text-xl` (20px), `.dga-text-lg` (18px), `.dga-text-md` (16px), `.dga-text-sm` (14px), `.dga-text-xs`/`.dga-text-2xs` (12px)
- `.dga-w-regular` (400), `.dga-w-medium` (500), `.dga-w-semibold` (600), `.dga-w-bold` (700)
- Use on headings: `class="dga-text-lg dga-w-semibold"`

### Cards
```html
<div class="dga-card">
    <div class="dga-card-header">
        <h2 class="dga-text-lg dga-w-semibold">Section Title</h2>
        <button class="btn-primary">Add User</button>
    </div>
    <div class="dga-card-body">...</div>
    <div class="dga-card-footer">...</div>
</div>
```
- `.dga-divider` = horizontal rule between sections.

### Form Layout
- Wrap each field: `<div class="form-group">` with `<label class="form-label">`
- Help text: `<p class="form-hint">`; error text: `<p class="form-error">`
- Use CSS grid for columns: `style="display:grid; grid-template-columns:1fr 1fr; gap:16px"` (span columns with `grid-column: span 2`)

### Inputs (styled globally via element selectors)
```css
input[type="text|email|tel|number|date|datetime-local|time|url|search|password"],
select, textarea { /* 40px height, 1px gray-400 border, gray-500 text, radius 4px */ }
```
- Focus: `border-color: var(--primary-600)` + soft green ring
- Disabled: gray-100 bg, gray-400 text, not-allowed cursor
- Checkbox/radio: **17×17px**, `accent-color: var(--primary-600)`
- Range slider: `accent-color: var(--primary-600)`
- **Selects** automatically render a chevron (appearance:none + SVG background)

### Buttons
| Class | Purpose |
|-------|---------|
| `btn-default` | Neutral white/gray (secondary actions) |
| `btn-primary` | Brand green (`--primary-600`) — main action |
| `btn-secondary` | Outline gray |
| `btn-danger` | Red destructive |
| `btn-success` | Green positive |
| `btn-warning` | Amber |
| `btn-sm` / `btn-lg` | Size modifiers (default = no modifier) |

```html
<button class="btn-primary">Save</button>
<button class="btn-secondary">Cancel</button>
<button class="btn-primary btn-sm">Small</button>
```

### Badges & Alerts
- `.badge .badge-primary|success|warning|danger|info` — pill status labels (e.g. Active/Admin)
- `.dga-alert .dga-alert-success|danger|warning|info` — colored alert boxes

### Avatars & Tabs
- `.avatar .avatar-sm|md|lg` (28/24/48px circles) — set color via inline `style="background-color: var(--primary-600)"`
- `.dga-tabs` container with `.dga-tab` children; active tab uses `.dga-tab.active` (green underline)

### Tables (CRUD data grid)
```html
<table class="dga-table" id="users-table">
  <thead><tr><th>Name</th>...</tr></thead>
  <tbody><tr>...</tr></tbody>
</table>
```
- Header background: `background-color: var(--gray-50)`
- Cell padding: `4px 20px` (compact rows)
- Row hover: `background-color: var(--gray-100)`
- Status column uses `.badge`; row actions use `.icon-btn` (and `.icon-btn-danger` for delete)
- Sortable columns: add `.sortable` class + `data-sort="key"` attribute + sort icon SVG
- Sort states: `.sort-asc` / `.sort-desc` classes applied to th
- Bulk actions bar shown/hidden via JS (`display:flex` vs `none`)
- Footer: `.dga-card-footer` with results count + pagination `.btn-secondary btn-sm` buttons

### Advanced Search Filter (Table Toolbar)
Single search input with inline filter chips and dropdown panel:
```html
<div class="dga-advanced-search" id="users-filter">
    <div class="dga-search-trigger">
        <svg><!-- search icon --></svg>
        <div class="dga-filter-chips" id="active-filter-chips"></div>
        <input id="users-search" type="text" placeholder="Search or type filter...">
    </div>
    <div class="dga-search-panel" id="users-filter-panel" hidden>
        <div class="dga-search-panel-header">
            <span class="dga-text-sm dga-w-semibold">Filters</span>
        </div>
        <div class="dga-search-panel-body">
            <!-- 2-column grid: inputs + selects with labels -->
        </div>
        <div class="dga-search-panel-footer">
            <button class="dga-link-btn" id="reset-filters">Reset all</button>
            <button class="btn-primary btn-sm" id="apply-filters">Apply filters</button>
        </div>
    </div>
</div>
```
- Trigger: 38px height, flex-wrap for chips, border-radius 8px
- Chips: inline inside trigger, colored left border per category (`data-category="name|email|role|status"`)
- Panel: 2-column grid, 10px radius, slide-down animation, `max-width: 600px`
- Panel body inputs: 36px height, `var(--gray-50)` background, 6px radius
- Footer: "Reset all" as `.dga-link-btn` (text link, red on hover), "Apply filters" as `.btn-primary btn-sm`
- Opens on input focus, closes on outside click or Escape
- Place in `.dga-card-header` alongside title and action button

### Toggle Switches
```html
<span class="toggle"><input type="checkbox" checked><span class="toggle-slider"></span></span>
```

### File Upload
- `.dga-upload` (dashed dropzone) + `.dga-upload-hint`; hide the raw `<input type="file" hidden>`

### Navigation Bar
- `.dga-navbar` — sticky top bar, 50px height, white bg, gray-200 bottom border
- `.dga-nav-link` — 38px height, 6px radius, inline-flex with gap 6px
- Hover/active: `background-color: var(--primary-600); color: #fff`
- `.dga-nav-dropdown` — position relative, contains trigger + dropdown menu

### Dropdown Menus
```html
<div class="dga-nav-dropdown" id="menu-id">
    <button class="dga-nav-link">Trigger <svg class="dga-chevron">...</svg></button>
    <div class="dga-dropdown-menu" id="menu-id-menu" hidden>
        <a href="#" class="dga-dropdown-item">Item</a>
    </div>
</div>
```
- `.dga-dropdown-menu` — absolute, white bg, 8px radius, 4px padding, shadow
- `.dga-dropdown-item` — flex, gap 8px, 6px radius, gray-700 text
- Hover: `background-color: var(--gray-200); color: var(--gray-800)`
- Active: `background-color: var(--primary-600); color: #fff`
- Gap between items: 3px (via `.dga-dropdown-item + .dga-dropdown-item { margin-top: 3px }`)
- JS: `setupDropdown()` shared registry — opening one closes all others

### Custom Select Components (JS-driven, in forms.blade.php)
These are plain-HTML + vanilla-JS dropdowns (no Livewire). Each wrapper sets `position: relative`:
- **Searchable Select** `.ss` — `.ss-trigger`, `.ss-panel`, `.ss-search`, `.ss-options`, `.ss-option` (`.active`), `.ss-empty`
- **Multi-Select** `.dms` — `.dms-trigger`, `.dms-menu`, `.dms-option`, `.dms-chips`, `.dms-chip` (with × remove button)
- **Date/Time Picker** `.dtp` — `.dtp-trigger`, `.dtp-panel`, `.dtp-calendar`, `.dtp-days`, `.dtp-day`, `.dtp-time`, `.dtp-time-option`, `.dtp-ampm-btn`, `.dtp-footer`
- Toggle open state adds `.open` to wrapper; value set adds `.has-value` to the `.ss-value`/`.dms-value`/`.dtp-value`

### After CSS Changes
Always rebuild (app is served via Docker `php8.4` container):
```bash
docker exec -w /var/www/html/laravel php8.4 npm run build
docker exec -w /var/www/html/laravel php8.4 php artisan view:clear
```
Then hard-refresh the browser (Ctrl+Shift+R).

---

## Testing Conventions

### Pest (Laravel Testing)
```php
// Basic test structure
test('description', function () {
    // test code
});

// Using describe blocks
describe('authentication', function () {
    it('logs in successfully', function () { });
});

// Datasets for repetitive tests
it('validates email', function (string $email) {
    // ...
})->with([
    'valid' => 'test@example.com',
    'invalid' => 'not-an-email',
]);
```

### Test Organization
- Feature tests: `tests/Feature/`
- Unit tests: `tests/Unit/`
- Browser tests: `tests/Browser/`
- Test naming: `TestName.php` with `Test` suffix

### Test Assertions
| Use | Instead of |
|-----|------------|
| `assertSuccessful()` | `assertStatus(200)` |
| `assertNotFound()` | `assertStatus(404)` |
| `assertForbidden()` | `assertStatus(403)` |
| `assertModelExists()` | `assertDatabaseHas()` |

---

## Skills Activation

Activate these skills for domain-specific guidance:

| Skill | When to Use |
|-------|-------------|
| `laravel-best-practices` | PHP/Laravel backend code, Eloquent, migrations, APIs |
| `livewire-development` | Livewire components, wire: directives |
| `pest-testing` | Writing/editing tests, test patterns |
| `tailwindcss-development` | CSS styling, Tailwind utilities |
| `fortify-development` | Auth, login, registration, 2FA |

---

## Application Structure

```
app/
├── Actions/Fortify/        # Authentication actions
├── Concerns/              # Reusable traits/concerns
├── Filament/              # Filament resources, pages, widgets
├── Http/Controllers/      # HTTP controllers
├── Livewire/              # Livewire components
├── Models/                # Eloquent models
└── Providers/             # Service providers
   └── Filament/           # Filament panel providers

resources/views/
├── filament/              # Filament view templates
└── livewire/              # Livewire view templates

tests/
├── Feature/               # Feature tests
├── Unit/                  # Unit tests
├── Browser/               # Browser tests
├── Pest.php               # Test configuration
└── TestCase.php          # Base test case
```

---

## Important Notes

- **Do NOT delete tests** without explicit user approval
- **Use Laravel Boost MCP tools** for database queries and schema inspection
- **Search docs** before making significant changes: `search-docs(['topic'])`
- **Run Pint** after modifying PHP files: `./vendor/bin/pint --dirty --format agent`
- **Frontend changes** may require `npm run build` to reflect in UI
- **Test first**: Write/update tests before finalizing code changes
- **Sudo password**: User `shaarawy` sudo password is `102030`

## Server & Docker Setup

### URL
- Website: `http://laravel.test/`
- Admin panel: `/admin`
- User dashboard: `/client-area` or `/dashboard`

### Test Accounts
| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@example.com` | `password` |
| User | `test@example.com` | `password` |

### Docker Containers
All containers are on the `jedra-network` Docker network.
- **PHP 8.4** (`php8.4`): PHP-FPM at port `9004`, Vite at `5184`
- **MariaDB** (`mariadb` / `db-mariadb`): Port `3306`, DB name `laravel_v1`
- **Redis**: Port `6379`
- **PostgreSQL** (`db-postgres`): Port `5432`

### Volume Mounts
- `/home/shaarawy/docker/www` → `/var/www/html` (in all containers)
- Project is at `/home/shaarawy/docker/www/laravel`

### Nginx (on host)
- Config: `/home/shaarawy/docker/nginx/sites-available/laravel.test.conf`
- Serves static files from `/home/shaarawy/docker/www/laravel/public`
- PHP requests proxied to `127.0.0.1:9004` (php8.4 container)
- **Livewire JS fix**: The `location ~* \.(js|css|...)` block MUST include `try_files $uri /index.php?$query_string;` to serve Livewire JS through PHP instead of trying to find missing static files

### DB_HOST
- `.env` uses `DB_HOST=mariadb`
- `/etc/hosts` has entry: `172.18.0.3 mariadb db-mariadb`
- Works both on host and inside Docker containers

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

The Laravel Boost guidelines are specifically curated by Laravel maintainers for this application. These guidelines should be followed closely to ensure the best experience when building Laravel applications.

## Foundational Context

This application is a Laravel application and its main Laravel ecosystems package & versions are below. You are an expert with them all. Ensure you abide by these specific packages & versions.

- php - 8.5
- filament/filament (FILAMENT) - v5
- laravel/fortify (FORTIFY) - v1
- laravel/framework (LARAVEL) - v13
- laravel/prompts (PROMPTS) - v0
- livewire/livewire (LIVEWIRE) - v4
- laravel/boost (BOOST) - v2
- laravel/mcp (MCP) - v0
- laravel/pail (PAIL) - v1
- laravel/pint (PINT) - v1
- laravel/sail (SAIL) - v1
- pestphp/pest (PEST) - v4
- phpunit/phpunit (PHPUNIT) - v12
- tailwindcss (TAILWINDCSS) - v4

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If the user doesn't see a frontend change reflected in the UI, it could mean they need to run `npm run build`, `npm run dev`, or `composer run dev`. Ask them.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

## Replies

- Be concise in your explanations - focus on what's important rather than explaining obvious details.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Always use `search-docs` before making code changes. Do not skip this step. It returns version-specific docs based on installed packages automatically.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

## Vite Error

- If you receive an "Illuminate\Foundation\ViteException: Unable to locate file in Vite manifest" error, you can run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

=== livewire/core rules ===

# Livewire

- Livewire allow to build dynamic, reactive interfaces in PHP without writing JavaScript.
- You can use Alpine.js for client-side interactions instead of JavaScript frameworks.
- Keep state server-side so the UI reflects it. Validate and authorize in actions as you would in HTTP requests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

## Pest

- This project uses Pest for testing. Create tests: `php artisan make:test --pest {name}`.
- The `{name}` argument should not include the test suite directory. Use `php artisan make:test --pest SomeFeatureTest` instead of `php artisan make:test --pest Feature/SomeFeatureTest`.
- Run tests: `php artisan test --compact` or filter: `php artisan test --compact --filter=testName`.
- Do NOT delete tests without approval.

</laravel-boost-guidelines>
