# Copilot Instructions

This is a Laravel 12 + Vue 3 PWA payment handler API using Inertia.js, Laravel Fortify, Laravel Cashier, and shadcn-vue components.

## Payment Handler API

**Token System**: 1 cent = 1 token
- Uses Laravel Cashier's balance management system (`Billable` trait)
- All balance operations use Cashier methods: `creditBalance()`, `deductBalance()`, `balance()`
- Transaction history tracked automatically via Stripe balance transactions
- API endpoints at `/api/v1/tokens/*` protected by Sanctum authentication

## Development Methodology

**ALWAYS follow these core principles:**

### Test-Driven Development (TDD)
- Write tests **first** before implementing features
- Use Pest for all PHP tests (`tests/Feature/` and `tests/Unit/`)
- Test structure: Arrange → Act → Assert
- Run tests with `composer test` (includes linting + Pest)
- Example flow: Write failing test → Implement minimal code → Make test pass → Refactor

### Service Pattern
- Extract business logic into service classes in `app/Services/`
- Controllers should be thin - delegate to services
- Services handle complex operations, validations, and external integrations
- Example: `PaymentService`, `TransactionService`, `BalanceService`
- Inject services via constructor dependency injection

### API-First Design
- Design API contracts and responses before implementation
- Document expected request/response shapes in tests
- Use Form Requests for input validation and type safety
- Return consistent JSON structures with proper HTTP status codes
- Inertia responses for pages, JSON for API endpoints

## Tech Stack & Architecture

- **Backend**: Laravel 12 (PHP 8.2+) with Laravel Fortify for authentication
- **Frontend**: Vue 3 + TypeScript with Inertia.js for SPA-like experience
- **UI Components**: shadcn-vue (reka-ui) with Tailwind CSS v4
- **Routing**: Laravel Wayfinder for type-safe route generation
- **Testing**: Pest for PHP tests
- **Dev Environment**: Laravel Sail (Docker) with MySQL 8.4

## Key Architectural Patterns

### Inertia.js Pages & Controllers
- Pages live in `resources/js/pages/`, controllers in `app/Http/Controllers/`
- Controllers return `Inertia::render('PageName', [...data])` instead of blade views
- SSR is **enabled by default** (see `config/inertia.php`), runs on port 13714
- Page components receive props via `defineProps<{ propName: Type }>()`
- Example: `ProfileController@edit` → `Inertia::render('settings/Profile', [...])`

### Type-Safe Routing with Wayfinder
- Laravel Wayfinder auto-generates TypeScript route helpers from Laravel routes
- Import routes from `@/routes` (generated, not version controlled)
- Usage: `import { dashboard, login } from '@/routes'` then pass to Inertia links
- Never hardcode route strings like `/dashboard` - always use generated helpers

### Authentication Flow
- Laravel Fortify handles all auth (registration, login, 2FA, password reset, email verification)
- Auth views configured in `app/Providers/FortifyServiceProvider.php` to return Inertia responses
- 2FA fully implemented with QR codes, recovery codes, and challenge views
- Auth pages in `resources/js/pages/auth/`, protected routes use `auth` middleware

### Frontend Component Organization
- **Layouts**: `resources/js/layouts/` - `AppLayout.vue` (sidebar), `AuthSplitLayout.vue`
- **UI Components**: `resources/js/components/ui/` - shadcn-vue components (excluded from ESLint)
- **Shared Components**: `resources/js/components/` - `AppHeader.vue`, `AppSidebar.vue`, etc.
- **Composables**: `resources/js/composables/` - `useAppearance.ts` (theme), `useTwoFactorAuth.ts`
- **Path Alias**: `@/*` maps to `resources/js/*` (see `tsconfig.json`)

### Styling Conventions
- Tailwind CSS v4 with Tailwind Vite plugin
- Use `cn()` utility from `@/lib/utils` to merge Tailwind classes
- Component variants via `class-variance-authority` (CVA)
- Dark mode support via `useAppearance` composable

## Development Workflows

### Running the App
- **Development**: `composer dev` - Starts Laravel server, queue worker, Pail logs, and Vite concurrently
- **SSR Mode**: `composer dev:ssr` - Same as above but with Inertia SSR server instead of Vite
- **Build**: `npm run build` for production assets
- **Docker**: `./vendor/bin/sail up` for full containerized environment

### Testing (TDD Workflow)
- **Write tests first**: Create test file before implementation
- **Run Tests**: `composer test` (runs Pint linter + Pest tests)
- **Watch Mode**: `php artisan test --parallel` for continuous testing
- **Lint PHP**: `composer lint` (Laravel Pint with parallel execution)
- **Lint JS**: `npm run lint` (ESLint with auto-fix)
- **Format**: `npm run format` (Prettier for Vue/TS files)
- Pest tests in `tests/Feature/` and `tests/Unit/`, using `uses()` for trait setup
- Feature tests should use `RefreshDatabase` trait for clean database state
- Example: `uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);`

### Code Quality Rules
- **PHP**: Laravel Pint preset (PSR-12-based), configured in `pint.json`
- **TypeScript**: Consistent type imports required (`prefer: 'type-imports'`)
- **Import Order**: Enforced alphabetically by ESLint (builtin → external → internal → relative)
- **Vue**: Multi-word component name rule disabled, TypeScript recommended rules enabled

## Project-Specific Conventions

### Service Layer Architecture
- Create service classes in `app/Services/` for business logic
- Services should be single-responsibility and testable
- Controllers call services, services don't call controllers
- Example structure:
  ```php
  class PaymentService {
      public function __construct(
          private TransactionRepository $transactions,
          private BalanceService $balance
      ) {}
      
      public function processPayment(User $user, float $amount): Transaction {
          // Business logic here
      }
  }
  ```
- Bind services in `app/Providers/AppServiceProvider.php` if needed
- Mock services in tests for isolated unit testing

### Form Requests & Validation
- Use Form Requests (e.g., `ProfileUpdateRequest`) for validation
- Validation rules extracted to traits: `PasswordValidationRules`, `ProfileValidationRules`
- Fortify Actions in `app/Actions/Fortify/` handle user creation/updates

### User Model & Types
- PHP: `App\Models\User` with Fortify traits for 2FA
- TypeScript: `User` type in `resources/js/types/auth.ts` matches Laravel model shape
- Always include `email_verified_at` in TypeScript types

### Settings Pages Pattern
- Settings routes in `routes/settings.php`, grouped by feature (profile, password, 2FA, appearance)
- Settings pages in `resources/js/pages/settings/`
- Controllers in `app/Http/Controllers/Settings/`
- Use `auth` and `verified` middleware for sensitive operations

### Navigation & Breadcrumbs
- `BreadcrumbItem` type exported from `@/types` for navigation
- App layouts accept `breadcrumbs` prop for dynamic breadcrumb rendering
- Sidebar navigation in `NavMain.vue`, user menu in `NavUser.vue`

## Common Gotchas

- **ESLint ignores**: `resources/js/components/ui/*` is excluded (generated shadcn components)
- **Vite config**: Uses `@laravel/vite-plugin-wayfinder` plugin for route generation
- **Migration naming**: Follow Laravel convention `YYYY_MM_DD_HHMMSS_description.php`
- **Form variants**: Wayfinder configured with `formVariants: true` for type-safe form helpers
- **SSR entry**: `resources/js/ssr.ts` is the SSR bundle entry point, not `app.ts`
