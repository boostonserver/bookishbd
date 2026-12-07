# CRITICAL BOOKISHBD PROJECT INSTRUCTION

Ei project-er shob AI Agent (Antigravity, Claude, Cursor, Gemini)-er jonno nirdeshona:

1. **Language**: Sorbodha Banglish e short ebong point-to-point kotha bolte hobe.
2. **Memory & Rules**: Proti session er shuru te `PROJECT_RULES.md` ebong `PROJECT_MEMORY.md` porte hobe.
3. **Surgical Updates**: Kono bug fix ba kajer somoy file er puron code shuru theke shesh porjonto porte hobe, ebong surgical update korte hobe. Pura file replace kora jabe na.
4. **Discussion & Permission First**: Huthat kono kaj kora jabe na; age user-er sathe alochona o jukti diye kaj thik kore explicit permission nite hobe (Strict Scope).
5. **Path Transparency**: Kajer somoy file er location bolte hobe ebong task sesh hole local file path sposto vabe janate hobe.
6. **Testing & Live Safety**: Coding local computer-e korte hobe, user live hosting-e test korben. Live site/data safety, 0-bug check, CSRF, `e()`/Blade XSS escape, prepared bindings o `DB::transaction()` nishchit korte hobe.
7. **Sync Memory**: Kono kaj complete hole ba notun decision neya hole sathe sathe `PROJECT_MEMORY.md` update korte hobe.

---

## 📱 MULTIMODAL VISUAL-FIRST & TRIPLE-VIEWPORT AUDIT MANDATE (DESKTOP, TABLET & MOBILE LAW):
BookishBD-te kono Dark Mode nei, eta strictly ১০০% Luxury Light Mode (Cream, Gold `#C9A84C` & White Theme, 60-30-10 balance)। Ondher moto CSS/UI code lekha strictly prohibited:
- **Step 1 (Pre-Change Visual Audit)**: Kaj shuru korar age Playwright script diye Desktop (`1920x1080` / `1440px`), Tablet (`768px`) ebong Mobile (`375px/390px`) screenshot tule `read_file` tool diye nijer chokhe inspect korte hobe।
- **Step 2 (Surgical Polish)**: Cheap AI vibe/glow/gradient dur kora, weight strictly `400/500/600` (no `800`), fixed icon container (`36px`/`40px`), flat 1px micro-borders ebong responsive alignment ensure kora।
- **Step 3 (Post-Change Visual Verification)**: Code change-er por abar Playwright screenshot tule `read_file` diye verify korte hobe kono distortion, regression, unreadable, washed out, low-contrast text, ba mobile/tablet misalignment nei।
- **Step 4 (Summary & Version Sync)**: Kaj sheshe visual proof o summary janano ebong `PROJECT_MEMORY.md` sync kora।

---

## 🚫 ZERO TEXT TRUNCATION & ZERO LAYOUT SHIFT LAW:
Kono important label ba title awkward ellipsis (Snap...) diye kete jabe na। Flex/grid layout emon vhabe thakbe jate full text clear dekha jay। Hover korle kono element jump/jitter korbe na (CLS = 0)।

---

## 🎯 STRICT ICON CONTAINER & OPTICAL ALIGNMENT LAW:
Shob icon ekti nirdisto fixed-size container-e thakbe (36px × 36px ba 40px × 40px, flex-center aligned)। Icon size standard 16px/18px। Asoman ba random size icon cirotore nishiddho।

---

## 🔲 ZERO HARDCODED INLINE STYLE (CSS TOKEN ISOLATION LAW):
Component-e arbitrary inline style (style={{ color: '#...', background: '#...' }}) likha jabe na। Shob styling centralized CSS variables (var(--bg-surface), var(--text-primary), var(--border-color)) diye hote hobe।

---

## 🔘 UNIFIED FORM INPUTS & 5-STATE BUTTON MACHINE LAW:
Shob input (textbox, select, textarea, switch) er height (40px), radius (8px), border, focus glow identical hobe। Button-er 5-ti state (Default, Hover, Focus, Disabled, Loading) shob page-e obikol ekoi hobe।

---

## 💎 THE ANTI-AI "CHEAP VIBE" MANIFESTO & TRUE BRAND IDENTITY LAW:
- 🚫 **No Cheesy Placeholder Pills**: Topbar theke Cloud Infrastructure | POWERED BY BOOSTONCP neon glowing pills dur kora।
- 🚫 **No Cyberpunk Neon Borders**: Neon blue/cyan glowing box-shadows dur kore clean, razor-sharp 1px neutral slate borders (#e2e8f0 light, #1e293b dark) babohar korte hobe।
- 🚫 **No Rainbow Candy Icons**: Ek jaigai fiery orange, tar pashe cyan pill, abar tool icon light blue—emon chaotic rainbow clash cirotore nishiddho।
- 🏛️ **True Enterprise Brand Foundation**: Weights strictly 400 (body/subtitles), 500 (labels/navigation), 600 (section titles/cards)। Never use heavy gaming font-weight 800।

---

## 🛠️ THE HANDCRAFTED HUMAN ENGINEERING CHARTER (ZERO "VIBE-CODING" DOCTRINE):
- 🚫 **No Sci-Fi / Cyberpunk Gimmicks**: Random pulsing dots, glowing animated laser borders, fake tags jemon [ SYSTEM OPTIMAL ], [ NEURAL CORE ]—eigulo dur korte hobe।
- 🚫 **Zero Marketing Fluff Inside Workspace**: Control panel holo kajer jayga (Work Tool), kono sales page noy।
- 🚫 **No Bouncy Rubber-Band Animations**: Hover transitions hobe instantaneous, calm ebong solid (150ms ease)।
- 🏛️ **Information Density**: Gigantic bubbly cards diye screen nostho kora jabe na। Table row height strictly 44px - 48px।

---

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

The Laravel Boost guidelines are specifically curated by Laravel maintainers for this application. These guidelines should be followed closely to ensure the best experience when building Laravel applications.

## Foundational Context

This application is a Laravel application running on PHP 8.5. You are an expert with the Laravel ecosystem. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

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

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists (settled decisions, non-obvious traps, standing constraints). Framework and package guidelines that only apply to specific paths (testing, frontend, components) also live there, under `.ai/rules/boost` — this is not just recorded decisions, it is load-bearing guidance you have not seen inline. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.
- Record durable rules with `record-rule` so the next agent or teammate inherits them instead of working them out again. Pass a `glob` (e.g. `app/Http/Controllers/**`), a short `title`, and a few-line `note`. Always use `record-rule`, never your native memory or notes tool — native memory is personal and session-scoped; only `.ai/rules` is shared with the team and persists in the repo.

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

=== tests rules ===

# Test Enforcement

- Every change must be programmatically tested. Write a new test or update an existing test, then run the affected tests to make sure they pass.
- Run the minimum number of tests needed to ensure code quality and speed. Use `php artisan test --compact` with a specific filename or filter.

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

=== realrashid/sweet-alert/core rules ===

# Sweet Alert (realrashid/sweet-alert)

This package provides Blade helpers and published assets to easily display SweetAlert2 popups and toasts from Laravel applications. It publishes view templates, configuration, and JavaScript/CSS assets so applications can customize themes and loading behavior.

## Features

- Helper API: `alert()` helper and `RealRashid\SweetAlert\Facades\Alert` facade for dispatching alerts from controllers.
- Publishable resources: view templates, config, and bundled JS assets (publish tags listed below).
- Blade view integration: a Blade view injects `Swal.fire(...)` calls when `Session::has('alert.config')` or `alert()->delete()` flows are used.

## Publishable tags

- `sweetalert-view` — publishes `resources/views/vendor/sweetalert`
- `sweetalert-config` — publishes `config/sweetalert.php`
- `sweetalert-asset` — publishes the JS/CSS assets to `public/vendor/sweetalert`

Example: `php artisan vendor:publish --provider="RealRashid\SweetAlert\SweetAlertServiceProvider" --tag="sweetalert-config"`

## Typical usage

1. Install the package via Composer and (optionally) publish assets.

```php
// In a controller
use RealRashid\SweetAlert\Facades\Alert;

public function destroy($id)
{
    // Perform deletion logic...
    Alert::success('Deleted', 'Record was deleted successfully');
    return redirect()->route('items.index');
}
```

2. In Blade, the package's `alert` view will automatically enqueue the required JS/CSS depending on `config('sweetalert')` settings. The view uses `asset('vendor/sweetalert/sweetalert.all.js')` by default.

3. To add client-side confirm-on-delete behavior, the package supports `data-confirm-delete` anchors. Example:

```html
<a href="{{ route('items.destroy', $item->id) }}" data-confirm-delete>Delete</a>
```

When the attribute is present, the package injects a `Swal.fire({ ... })` confirmation and, if confirmed, submits a hidden form to perform the deletion.

## Configuration hints

- `alwaysLoadJS`, `neverLoadJS` — controls whether the bundled JS is loaded automatically.
- `theme` — controls which SweetAlert2 theme to load from CDN when set.

## Notes for Laravel 13

- The package advertises Laravel 13 compatibility; ensure your project PHP requirement matches Laravel 13's minimum if you upgrade the application.
- This file is short and prescriptive so AI agents can provide correct integration snippets and publishing commands.

=== spatie/laravel-activitylog/core rules ===

# spatie/laravel-activitylog

Activity logging package for Laravel. Logs model events and manual activities to a database table.

## Key Concepts

- **Activity**: An Eloquent model (`Spatie\Activitylog\Models\Activity`) storing log entries with subject, causer, event, attribute_changes, and properties.
- **Subject**: The model being acted upon (polymorphic `subject_type`/`subject_id`).
- **Causer**: The model that caused the action, typically the authenticated user (polymorphic `causer_type`/`causer_id`).
- **LogOptions**: Fluent configuration object returned by `getActivitylogOptions()` on models using the `LogsActivity` trait.
- **ActivityEvent**: Enum with cases `Created`, `Updated`, `Deleted`, `Restored`.
- **`attribute_changes`** column: stores `{"attributes": {...}, "old": {...}}` for tracked model changes.
- **`properties`** column: stores custom user data set via `withProperties()`.

## Traits

### `LogsActivity`

Add to models to automatically log create/update/delete events. Optionally implement `getActivitylogOptions()` to configure which attributes to track (defaults to logging events without attribute changes).

```php
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Article extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}
```

### `CausesActivity`

Add to user/causer models. Provides `activitiesAsCauser()` relationship.

### `HasActivity`

Combines `LogsActivity` and `CausesActivity`. Provides `activities()`, `activitiesAsSubject()`, and `activitiesAsCauser()`.

## Manual Logging

```php
activity()
    ->performedOn($article)
    ->causedBy($user)
    ->event(ActivityEvent::Updated)
    ->withProperties(['key' => 'value'])
    ->log('Article was updated');
```

## LogOptions Methods

| Method | Description |
|--------|-------------|
| `logFillable()` | Log all fillable attributes |
| `logAll()` | Log all attributes |
| `logOnly(array)` | Log specific attributes |
| `logExcept(array)` | Exclude attributes |
| `logOnlyDirty()` | Only log changed attributes |
| `dontLogEmptyChanges()` | Skip logging when no tracked attributes changed |
| `dontLogIfAttributesChangedOnly(array)` | Ignore updates that only change these attributes |
| `useLogName(string)` | Set custom log name |
| `setDescriptionForEvent(Closure)` | Custom description per event |
| `useAttributeRawValues(array)` | Store raw (uncast) values |

## Querying Activities

```php
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Enums\ActivityEvent;

Activity::forEvent(ActivityEvent::Created)->get();
Activity::causedBy($user)->get();
Activity::forSubject($article)->get();
Activity::inLog('orders')->get();
```

## Setting the causer

Override the causer for a block of code:

```php
use Spatie\Activitylog\Facades\Activity;

Activity::defaultCauser($admin, function () {
    // all activities here are caused by $admin
});

// or set globally for the rest of the request
Activity::defaultCauser($admin);
```

## Disabling Logging

```php
activity()->withoutLogging(function () {
    // no activities logged here
});
```

## Accessing Changes and Properties

```php
$activity = Activity::latest()->first();

// Tracked model changes (set automatically by LogsActivity)
$activity->attribute_changes; // Collection: {"attributes": {...}, "old": {...}}

// Custom user data (set via withProperties)
$activity->properties; // Collection
$activity->getProperty('key'); // single value
```

## Custom Activity Model

Set `activity_model` in `config/activitylog.php` to a class that extends `Model` and implements `Spatie\Activitylog\Contracts\Activity`. Use a custom model for custom table names or database connections.

## Customizing Actions

The package uses action classes (`LogActivityAction`, `CleanActivityLogAction`) that can be extended and swapped via config:

```php
// config/activitylog.php
'actions' => [
    'log_activity' => \App\Actions\CustomLogActivityAction::class,
    'clean_log' => \App\Actions\CustomCleanAction::class,
],
```

Custom action classes must extend the originals. Override protected methods (`save()`, `beforeActivityLogged()`, `resolveDescription()`, etc.) to customize behavior.

## Configuration

Key config options in `config/activitylog.php`:
- `enabled`: Master on/off switch (env: `ACTIVITYLOG_ENABLED`)
- `clean_after_days`: Days to keep records for `activitylog:clean` command
- `default_log_name`: Default log name (string)
- `default_auth_driver`: Auth driver for causer resolution
- `include_soft_deleted_subjects`: Include soft-deleted subjects
- `activity_model`: Custom Activity model class
- `default_except_attributes`: Globally excluded attributes
- `actions.log_activity`: Action class for logging activities
- `actions.clean_log`: Action class for cleaning old activities

</laravel-boost-guidelines>
