# Site vitrine MBK ISOLATION — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Construire l'application web du site vitrine MBK ISOLATION (pages de présentation, portfolio filtrable, formulaire de devis par email) selon le design validé dans `docs/superpowers/specs/2026-11-08-site-vitrine-calorifuge-design.md`.

**Architecture:** Laravel 13 + Inertia v3 + Vue 3 (Composition API) + Tailwind v4, architecture par domaine métier (`app/Showcase/`, `app/Quotes/`), contenu géré par Eloquent + seeders idempotents (pas de back-office), formulaire de devis envoyant un email sans persistance.

**Tech Stack:** PHP 8.4.27+, Laravel 13, Vue 3 `<script setup>`, Inertia v3, Tailwind CSS v4 (`@tailwindcss/vite`), SQLite (dev/test, valeur par défaut Laravel), PHPUnit.

## Global Constraints

- PHP **≥ 8.4.27** (CVE-2026-109618/109619 — PHP2Shell) — vérifier `php -v` avant toute exécution locale.
- Laravel 13, Vue 3 Composition API + `<script setup>` systématiquement, Tailwind v4 via `@theme` (pas de `tailwind.config.js`), Inertia v3.
- `env()` uniquement dans les fichiers `config/` — jamais dans les controllers/actions/seeders.
- Architecture par domaine métier : pas d'`app/Models/` à plat.
- Pas de back-office, pas d'authentification, pas d'upload de fichiers dans le formulaire de devis, pas de blog, pas de page "À propos" dédiée. Site en français uniquement.
- Commits Git en français, format `type: description`.
- Docker, CI/CD et déploiement VPS Infine sont **hors scope de ce plan** — traités dans un plan séparé une fois l'application fonctionnelle.

---

### Task 1: Scaffolding du projet (Laravel 13 + Inertia v3 + Vue 3 + Tailwind v4)

**Files:**
- Create: tout le squelette Laravel (via `composer create-project`)
- Create: `resources/views/app.blade.php`
- Create: `app/Http/Middleware/HandleInertiaRequests.php`
- Create: `resources/js/app.js`
- Create: `resources/css/app.css`
- Create: `resources/js/Pages/Welcome.vue` (placeholder temporaire, supprimé en Task 9)
- Modify: `vite.config.js`
- Modify: `routes/web.php` (route placeholder temporaire)
- Modify: `bootstrap/app.php` (enregistrement du middleware Inertia)
- Test: `tests/Feature/ApplicationBootTest.php`

**Interfaces:**
- Produces: route `GET /` fonctionnelle (remplacée en Task 9), structure Inertia/Vue/Tailwind opérationnelle consommée par toutes les tâches suivantes.

- [ ] **Step 1: Scaffolder Laravel dans un dossier temporaire puis fusionner**

Le répertoire courant contient déjà `.git/` et `docs/` (spec déjà commitée) — on scaffolde à côté puis on fusionne pour éviter les particularités de `composer create-project` sur un dossier non vide.

```bash
composer create-project laravel/laravel ../MbkClimax-scaffold
rsync -a --exclude='.git' ../MbkClimax-scaffold/ ./
rm -rf ../MbkClimax-scaffold
```

- [ ] **Step 2: Installer Inertia côté Laravel**

```bash
composer require inertiajs/inertia-laravel -W
```

- [ ] **Step 3: Installer Vue 3, l'adaptateur Inertia et Tailwind v4**

```bash
npm install vue@3 @inertiajs/vue3 @vitejs/plugin-vue
npm install tailwindcss @tailwindcss/vite
```

- [ ] **Step 4: Configurer Vite**

Remplacer le contenu de `vite.config.js` :

```js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        tailwindcss(),
    ],
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
});
```

- [ ] **Step 5: Créer la feuille de style Tailwind v4**

Créer `resources/css/app.css` :

```css
@import "tailwindcss";
@source "../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php";
@source "../**/*.blade.php";
@source "../**/*.vue";

/* Palette provisoire — à remplacer par la palette dérivée du logo MBK ISOLATION */
@theme {
  --color-primary-50: #eff6ff;
  --color-primary-100: #dbeafe;
  --color-primary-200: #bfdbfe;
  --color-primary-300: #93c5fd;
  --color-primary-400: #60a5fa;
  --color-primary-500: #3b82f6;
  --color-primary-600: #2563eb;
  --color-primary-700: #1d4ed8;
  --color-primary-800: #1e40af;
  --color-primary-900: #1e3a8a;

  --color-secondary-50: #f8fafc;
  --color-secondary-100: #f1f5f9;
  --color-secondary-200: #e2e8f0;
  --color-secondary-300: #cbd5e1;
  --color-secondary-400: #94a3b8;
  --color-secondary-500: #64748b;
  --color-secondary-600: #475569;
  --color-secondary-700: #334155;
  --color-secondary-800: #1e293b;
  --color-secondary-900: #0f172a;

  --font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif;
  --radius-sm: 0.25rem;
  --radius-md: 0.5rem;
  --radius-lg: 0.75rem;
}
```

- [ ] **Step 6: Créer le point d'entrée JS Inertia**

Créer `resources/js/app.js` :

```js
import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

createInertiaApp({
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
});
```

- [ ] **Step 7: Créer la vue racine Blade**

Créer `resources/views/app.blade.php` :

```blade
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title inertia>MBK ISOLATION — Calorifuge aéraulique</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body class="antialiased">
    @inertia
</body>
</html>
```

- [ ] **Step 8: Créer le middleware Inertia**

Créer `app/Http/Middleware/HandleInertiaRequests.php` :

```php
<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
            ],
        ];
    }
}
```

Dans `bootstrap/app.php`, à l'intérieur du bloc `->withMiddleware(function (Middleware $middleware) { ... })`, ajouter :

```php
$middleware->web(append: [
    \App\Http\Middleware\HandleInertiaRequests::class,
]);
```

- [ ] **Step 9: Créer la route et la page placeholder**

Remplacer le contenu de `routes/web.php` :

```php
<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
});
```

Créer `resources/js/Pages/Welcome.vue` :

```vue
<template>
    <div class="flex min-h-screen items-center justify-center">
        <h1 class="text-2xl font-bold">MBK ISOLATION</h1>
    </div>
</template>
```

- [ ] **Step 10: Écrire le test de boot**

Créer `tests/Feature/ApplicationBootTest.php` :

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApplicationBootTest extends TestCase
{
    public function test_root_route_boots_successfully(): void
    {
        $response = $this->get('/');

        $response->assertOk();
    }
}
```

- [ ] **Step 11: Vérifier que tout démarre**

```bash
php artisan test --filter=ApplicationBootTest
npm run build
```

Expected: le test passe, le build Vite réussit sans erreur.

- [ ] **Step 12: Commit**

```bash
git add -A
git commit -m "init: squelette laravel 13 + inertia v3 + vue 3 + tailwind v4"
```

---

### Task 2: Design system Tailwind + layout public (Header/Footer)

**Files:**
- Create: `resources/js/layouts/PublicLayout.vue`
- Create: `resources/js/components/layout/Header.vue`
- Create: `resources/js/components/layout/Footer.vue`
- Test: `tests/Feature/HomePagePlaceholderTest.php` (temporaire — vérifie que le layout s'affiche, remplacé par le vrai test Home en Task 9)

**Interfaces:**
- Consumes: alias `@` configuré en Task 1 (`resources/js`)
- Produces: `PublicLayout` (props `title`, `description`), utilisé par toutes les pages des tâches suivantes.

- [ ] **Step 1: Créer le composant Header**

Créer `resources/js/components/layout/Header.vue` :

```vue
<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const mobileOpen = ref(false);

const links = [
    { href: '/', label: 'Accueil' },
    { href: '/services', label: 'Services' },
    { href: '/realisations', label: 'Réalisations' },
    { href: '/certifications', label: 'Certifications' },
];
</script>

<template>
    <header class="border-b border-secondary-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            <Link href="/" class="text-xl font-bold text-secondary-900">MBK ISOLATION</Link>

            <nav class="hidden items-center gap-6 md:flex">
                <Link
                    v-for="link in links"
                    :key="link.href"
                    :href="link.href"
                    class="text-sm font-medium text-secondary-600 transition-colors duration-150 hover:text-primary-600"
                >
                    {{ link.label }}
                </Link>
                <Link
                    href="/devis"
                    class="rounded-md bg-primary-600 px-4 py-2 text-sm font-medium text-white transition-colors duration-150 hover:bg-primary-700"
                >
                    Demander un devis
                </Link>
            </nav>

            <button
                type="button"
                class="md:hidden"
                aria-label="Ouvrir le menu"
                :aria-expanded="mobileOpen"
                @click="mobileOpen = !mobileOpen"
            >
                <span class="sr-only">Menu</span>
                ☰
            </button>
        </div>

        <nav v-if="mobileOpen" class="space-y-2 border-t border-secondary-200 px-4 py-4 md:hidden">
            <Link
                v-for="link in links"
                :key="link.href"
                :href="link.href"
                class="block text-sm font-medium text-secondary-600"
                @click="mobileOpen = false"
            >
                {{ link.label }}
            </Link>
            <Link href="/devis" class="block text-sm font-medium text-primary-600" @click="mobileOpen = false">
                Demander un devis
            </Link>
        </nav>
    </header>
</template>
```

- [ ] **Step 2: Créer le composant Footer**

Créer `resources/js/components/layout/Footer.vue` :

```vue
<script setup></script>

<template>
    <footer class="border-t border-secondary-200 bg-secondary-50">
        <div class="mx-auto max-w-6xl px-4 py-10 text-sm text-secondary-600">
            <p class="font-semibold text-secondary-900">MBK ISOLATION</p>
            <p class="mt-2">Calorifuge aéraulique — intervention sur toute la France.</p>
            <p class="mt-4">&copy; {{ new Date().getFullYear() }} MBK ISOLATION. Tous droits réservés.</p>
        </div>
    </footer>
</template>
```

- [ ] **Step 3: Créer le layout public avec meta SEO/OpenGraph**

Créer `resources/js/layouts/PublicLayout.vue` :

```vue
<script setup>
import { Head } from '@inertiajs/vue3';
import Header from '@/components/layout/Header.vue';
import Footer from '@/components/layout/Footer.vue';

defineProps({
    title: { type: String, default: 'MBK ISOLATION — Calorifuge aéraulique' },
    description: {
        type: String,
        default: "MBK ISOLATION réalise l'isolation thermique, acoustique et la protection incendie de vos réseaux aérauliques, partout en France.",
    },
});
</script>

<template>
    <Head>
        <title>{{ title }}</title>
        <meta name="description" :content="description">
        <meta property="og:title" :content="title">
        <meta property="og:description" :content="description">
        <meta property="og:type" content="website">
    </Head>

    <div class="flex min-h-screen flex-col bg-white">
        <Header />
        <main class="flex-1">
            <slot />
        </main>
        <Footer />
    </div>
</template>
```

- [ ] **Step 4: Appliquer le layout à la page placeholder pour vérifier visuellement**

Modifier `resources/js/Pages/Welcome.vue` :

```vue
<script setup>
import PublicLayout from '@/layouts/PublicLayout.vue';
</script>

<template>
    <PublicLayout>
        <div class="flex min-h-[60vh] items-center justify-center">
            <h1 class="text-2xl font-bold">MBK ISOLATION</h1>
        </div>
    </PublicLayout>
</template>
```

- [ ] **Step 5: Vérifier**

```bash
php artisan test --filter=ApplicationBootTest
npm run build
```

Expected: test toujours au vert, build réussi.

- [ ] **Step 6: Commit**

```bash
git add resources/js/layouts resources/js/components/layout resources/js/Pages/Welcome.vue
git commit -m "feat: ajoute le design system et le layout public (header/footer)"
```

---

### Task 3: Composants UI primitifs (Button, Input, Select, Textarea, Toast)

**Files:**
- Create: `resources/js/components/ui/Button.vue`
- Create: `resources/js/components/ui/Input.vue`
- Create: `resources/js/components/ui/Select.vue`
- Create: `resources/js/components/ui/Textarea.vue`
- Create: `resources/js/components/ui/Toast.vue`

**Interfaces:**
- Produces: composants `ui/Button` (`variant`, `size`, `type`, `disabled`), `ui/Input`, `ui/Select`, `ui/Textarea` (tous `v-model` + prop `error`), `ui/Toast` (`message`, `duration`, emit `dismiss`) — consommés par les pages des tâches 10-15.

- [ ] **Step 1: Créer Button.vue**

```vue
<script setup>
defineProps({
    variant: { type: String, default: 'primary' },
    size: { type: String, default: 'md' },
    type: { type: String, default: 'button' },
    disabled: { type: Boolean, default: false },
});

const variants = {
    primary: 'bg-primary-600 text-white hover:bg-primary-700 focus-visible:outline-primary-600',
    secondary: 'bg-secondary-100 text-secondary-900 hover:bg-secondary-200 focus-visible:outline-secondary-400',
    ghost: 'bg-transparent text-primary-600 hover:bg-primary-50 focus-visible:outline-primary-600',
    danger: 'bg-red-600 text-white hover:bg-red-700 focus-visible:outline-red-600',
};

const sizes = {
    sm: 'px-3 py-1.5 text-sm',
    md: 'px-4 py-2 text-base',
    lg: 'px-6 py-3 text-lg',
};
</script>

<template>
    <button
        :type="type"
        :disabled="disabled"
        class="inline-flex items-center justify-center rounded-md font-medium transition-colors duration-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
        :class="[variants[variant], sizes[size]]"
    >
        <slot />
    </button>
</template>
```

- [ ] **Step 2: Créer Input.vue**

```vue
<script setup>
defineProps({
    modelValue: { type: String, default: '' },
    label: { type: String, required: true },
    type: { type: String, default: 'text' },
    error: { type: String, default: null },
    required: { type: Boolean, default: false },
});

defineEmits(['update:modelValue']);
</script>

<template>
    <label class="block">
        <span class="text-sm font-medium text-secondary-700">{{ label }}</span>
        <input
            :type="type"
            :value="modelValue"
            :required="required"
            class="mt-1 block w-full rounded-md border px-3 py-2 text-secondary-900 shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-primary-500"
            :class="error ? 'border-red-400' : 'border-secondary-300'"
            :aria-invalid="!!error"
            @input="$emit('update:modelValue', $event.target.value)"
        >
        <span v-if="error" class="mt-1 block text-sm text-red-600">{{ error }}</span>
    </label>
</template>
```

- [ ] **Step 3: Créer Select.vue**

```vue
<script setup>
defineProps({
    modelValue: { type: [String, Number], default: '' },
    label: { type: String, required: true },
    options: { type: Array, required: true },
    error: { type: String, default: null },
    required: { type: Boolean, default: false },
});

defineEmits(['update:modelValue']);
</script>

<template>
    <label class="block">
        <span class="text-sm font-medium text-secondary-700">{{ label }}</span>
        <select
            :value="modelValue"
            :required="required"
            class="mt-1 block w-full rounded-md border px-3 py-2 text-secondary-900 shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-primary-500"
            :class="error ? 'border-red-400' : 'border-secondary-300'"
            :aria-invalid="!!error"
            @change="$emit('update:modelValue', $event.target.value)"
        >
            <option value="" disabled>Sélectionner…</option>
            <option v-for="option in options" :key="option.value" :value="option.value">
                {{ option.label }}
            </option>
        </select>
        <span v-if="error" class="mt-1 block text-sm text-red-600">{{ error }}</span>
    </label>
</template>
```

- [ ] **Step 4: Créer Textarea.vue**

```vue
<script setup>
defineProps({
    modelValue: { type: String, default: '' },
    label: { type: String, required: true },
    error: { type: String, default: null },
    required: { type: Boolean, default: false },
    rows: { type: Number, default: 5 },
});

defineEmits(['update:modelValue']);
</script>

<template>
    <label class="block">
        <span class="text-sm font-medium text-secondary-700">{{ label }}</span>
        <textarea
            :value="modelValue"
            :required="required"
            :rows="rows"
            class="mt-1 block w-full rounded-md border px-3 py-2 text-secondary-900 shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-primary-500"
            :class="error ? 'border-red-400' : 'border-secondary-300'"
            :aria-invalid="!!error"
            @input="$emit('update:modelValue', $event.target.value)"
        ></textarea>
        <span v-if="error" class="mt-1 block text-sm text-red-600">{{ error }}</span>
    </label>
</template>
```

- [ ] **Step 5: Créer Toast.vue**

```vue
<script setup>
import { onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({
    message: { type: String, required: true },
    duration: { type: Number, default: 5000 },
});

const emit = defineEmits(['dismiss']);

let timer;

onMounted(() => {
    timer = setTimeout(() => emit('dismiss'), props.duration);
});

onBeforeUnmount(() => clearTimeout(timer));
</script>

<template>
    <div
        role="status"
        class="fixed inset-x-0 top-4 z-50 mx-auto w-fit rounded-md bg-primary-600 px-4 py-3 text-white shadow-lg"
    >
        {{ message }}
    </div>
</template>
```

- [ ] **Step 6: Vérifier le build**

```bash
npm run build
```

Expected: build réussi sans erreur de compilation Vue.

- [ ] **Step 7: Commit**

```bash
git add resources/js/components/ui
git commit -m "feat: ajoute les composants UI primitifs (button, input, select, textarea, toast)"
```

---

### Task 4: Showcase — migrations, modèles et factories

**Files:**
- Create: `database/migrations/xxxx_create_services_table.php`
- Create: `database/migrations/xxxx_create_chantiers_table.php`
- Create: `database/migrations/xxxx_create_certifications_table.php`
- Create: `app/Showcase/Models/Service.php`
- Create: `app/Showcase/Models/Chantier.php`
- Create: `app/Showcase/Models/Certification.php`
- Create: `database/factories/Showcase/Models/ServiceFactory.php`
- Create: `database/factories/Showcase/Models/ChantierFactory.php`
- Create: `database/factories/Showcase/Models/CertificationFactory.php`
- Test: `tests/Unit/Showcase/ServiceModelTest.php`

**Interfaces:**
- Produces: `Service` (slug route key, scope `ordered()`, relation `chantiers()`), `Chantier` (relation `service()`, scopes `forSector(?string)`, `forService(?int)`), `Certification` (scope `ordered()`) — consommés par les controllers des tâches 6-9 et 14.

- [ ] **Step 1: Écrire le test unitaire du modèle Service (comportement de tri et de clé de route)**

Créer `tests/Unit/Showcase/ServiceModelTest.php` :

```php
<?php

namespace Tests\Unit\Showcase;

use App\Showcase\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_route_key_name_is_slug(): void
    {
        $service = new Service();

        $this->assertSame('slug', $service->getRouteKeyName());
    }

    public function test_ordered_scope_sorts_by_order_column(): void
    {
        Service::factory()->create(['title' => 'B', 'order' => 2]);
        Service::factory()->create(['title' => 'A', 'order' => 1]);

        $titles = Service::query()->ordered()->pluck('title')->all();

        $this->assertSame(['A', 'B'], $titles);
    }
}
```

- [ ] **Step 2: Lancer le test pour vérifier qu'il échoue**

```bash
php artisan test --filter=ServiceModelTest
```

Expected: FAIL — classe `App\Showcase\Models\Service` introuvable.

- [ ] **Step 3: Créer les migrations**

```bash
php artisan make:migration create_services_table
php artisan make:migration create_chantiers_table
php artisan make:migration create_certifications_table
```

Contenu de `database/migrations/xxxx_create_services_table.php` :

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('summary');
            $table->text('description');
            $table->string('icon')->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
```

Contenu de `database/migrations/xxxx_create_chantiers_table.php` (doit s'exécuter après `services`) :

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chantiers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->string('sector');
            $table->text('description')->nullable();
            $table->string('cover_image');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chantiers');
    }
};
```

Contenu de `database/migrations/xxxx_create_certifications_table.php` :

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certifications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('issuing_body');
            $table->string('logo');
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certifications');
    }
};
```

- [ ] **Step 4: Créer les modèles**

Créer `app/Showcase/Models/Service.php` :

```php
<?php

namespace App\Showcase\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['slug', 'title', 'summary', 'description', 'icon', 'order'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function chantiers()
    {
        return $this->hasMany(Chantier::class);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order');
    }
}
```

Créer `app/Showcase/Models/Chantier.php` :

```php
<?php

namespace App\Showcase\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chantier extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'service_id', 'sector', 'description', 'cover_image'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function scopeForSector(Builder $query, ?string $sector): Builder
    {
        return $sector ? $query->where('sector', $sector) : $query;
    }

    public function scopeForService(Builder $query, ?int $serviceId): Builder
    {
        return $serviceId ? $query->where('service_id', $serviceId) : $query;
    }
}
```

Créer `app/Showcase/Models/Certification.php` :

```php
<?php

namespace App\Showcase\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'issuing_body', 'logo', 'order'];

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order');
    }
}
```

- [ ] **Step 5: Créer les factories**

Créer `database/factories/Showcase/Models/ServiceFactory.php` :

```php
<?php

namespace Database\Factories\Showcase\Models;

use App\Showcase\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(2),
            'title' => fake()->words(2, true),
            'summary' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'icon' => 'thermometer',
            'order' => fake()->numberBetween(1, 10),
        ];
    }
}
```

Créer `database/factories/Showcase/Models/ChantierFactory.php` :

```php
<?php

namespace Database\Factories\Showcase\Models;

use App\Showcase\Models\Chantier;
use App\Showcase\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChantierFactory extends Factory
{
    protected $model = Chantier::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'service_id' => Service::factory(),
            'sector' => fake()->randomElement(['particulier', 'professionnel', 'industriel', 'collectivite']),
            'description' => fake()->paragraph(),
            'cover_image' => 'images/chantiers/placeholder.jpg',
        ];
    }
}
```

Créer `database/factories/Showcase/Models/CertificationFactory.php` :

```php
<?php

namespace Database\Factories\Showcase\Models;

use App\Showcase\Models\Certification;
use Illuminate\Database\Eloquent\Factories\Factory;

class CertificationFactory extends Factory
{
    protected $model = Certification::class;

    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'issuing_body' => fake()->company(),
            'logo' => 'images/certifications/placeholder.png',
            'order' => fake()->numberBetween(1, 10),
        ];
    }
}
```

- [ ] **Step 6: Lancer les migrations et vérifier que le test passe**

```bash
php artisan migrate
php artisan test --filter=ServiceModelTest
```

Expected: PASS.

- [ ] **Step 7: Commit**

```bash
git add database/migrations database/factories app/Showcase/Models tests/Unit/Showcase
git commit -m "feat: ajoute les modeles Showcase (service, chantier, certification)"
```

---

### Task 5: Showcase — seeders idempotents

**Files:**
- Create: `database/seeders/ServiceSeeder.php`
- Create: `database/seeders/ChantierSeeder.php`
- Create: `database/seeders/CertificationSeeder.php`
- Modify: `database/seeders/DatabaseSeeder.php`
- Test: `tests/Unit/Showcase/ServiceSeederTest.php`

**Interfaces:**
- Consumes: modèles `Service`, `Chantier`, `Certification` (Task 4)
- Produces: jeu de données de référence (4 services, 4 chantiers, 2 certifications) consommé par les tests feature des tâches 6-9.

- [ ] **Step 1: Écrire le test d'idempotence du seeder**

Créer `tests/Unit/Showcase/ServiceSeederTest.php` :

```php
<?php

namespace Tests\Unit\Showcase;

use App\Showcase\Models\Service;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_running_seeder_twice_does_not_create_duplicates(): void
    {
        (new ServiceSeeder())->run();
        (new ServiceSeeder())->run();

        $this->assertSame(4, Service::query()->count());
    }
}
```

- [ ] **Step 2: Lancer le test pour vérifier qu'il échoue**

```bash
php artisan test --filter=ServiceSeederTest
```

Expected: FAIL — classe `Database\Seeders\ServiceSeeder` introuvable.

- [ ] **Step 3: Créer ServiceSeeder**

```php
<?php

namespace Database\Seeders;

use App\Showcase\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'slug' => 'calorifuge-thermique',
                'title' => 'Calorifuge thermique',
                'summary' => 'Isolation thermique des gaines de ventilation et réseaux aérauliques.',
                'description' => "Nous isolons thermiquement vos gaines de ventilation et réseaux aérauliques pour limiter les pertes d'énergie et prévenir la condensation.",
                'icon' => 'thermometer',
                'order' => 1,
            ],
            [
                'slug' => 'isolation-acoustique',
                'title' => 'Isolation acoustique',
                'summary' => 'Traitement phonique des réseaux CVC pour réduire les nuisances sonores.',
                'description' => "Nos solutions d'isolation acoustique réduisent la propagation du bruit généré par vos installations de ventilation et de climatisation.",
                'icon' => 'speaker-wave',
                'order' => 2,
            ],
            [
                'slug' => 'protection-incendie',
                'title' => 'Protection incendie',
                'summary' => 'Habillage coupe-feu des gaines et conduits selon les normes en vigueur.',
                'description' => "Nous assurons la mise en conformité incendie de vos réseaux aérauliques grâce à des habillages coupe-feu certifiés.",
                'icon' => 'fire',
                'order' => 3,
            ],
            [
                'slug' => 'maintenance-renovation',
                'title' => 'Maintenance & rénovation',
                'summary' => "Entretien, diagnostic et rénovation d'isolations existantes.",
                'description' => "Nous intervenons sur vos installations existantes pour diagnostiquer, entretenir et rénover leur isolation thermique, acoustique ou incendie.",
                'icon' => 'wrench',
                'order' => 4,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->firstOrCreate(['slug' => $service['slug']], $service);
        }
    }
}
```

- [ ] **Step 4: Créer CertificationSeeder**

```php
<?php

namespace Database\Seeders;

use App\Showcase\Models\Certification;
use Illuminate\Database\Seeder;

class CertificationSeeder extends Seeder
{
    public function run(): void
    {
        $certifications = [
            [
                'name' => 'Qualibat',
                'issuing_body' => 'Qualibat',
                'logo' => 'images/certifications/qualibat.png',
                'order' => 1,
            ],
            [
                'name' => 'Norme incendie NF',
                'issuing_body' => 'AFNOR',
                'logo' => 'images/certifications/nf-incendie.png',
                'order' => 2,
            ],
        ];

        foreach ($certifications as $certification) {
            Certification::query()->firstOrCreate(['name' => $certification['name']], $certification);
        }
    }
}
```

- [ ] **Step 5: Créer ChantierSeeder (dépend des services)**

```php
<?php

namespace Database\Seeders;

use App\Showcase\Models\Chantier;
use App\Showcase\Models\Service;
use Illuminate\Database\Seeder;

class ChantierSeeder extends Seeder
{
    public function run(): void
    {
        $chantiers = [
            [
                'title' => 'Isolation thermique — entrepôt logistique Lyon',
                'service_slug' => 'calorifuge-thermique',
                'sector' => 'industriel',
                'description' => "Isolation thermique complète des réseaux de ventilation d'un entrepôt logistique de 8000 m².",
                'cover_image' => 'images/chantiers/entrepot-lyon.jpg',
            ],
            [
                'title' => 'Traitement acoustique — immeuble de bureaux Paris',
                'service_slug' => 'isolation-acoustique',
                'sector' => 'professionnel',
                'description' => "Réduction des nuisances sonores des centrales de traitement d'air d'un immeuble de bureaux.",
                'cover_image' => 'images/chantiers/bureaux-paris.jpg',
            ],
            [
                'title' => 'Mise en conformité incendie — collège Marseille',
                'service_slug' => 'protection-incendie',
                'sector' => 'collectivite',
                'description' => "Habillage coupe-feu des gaines de ventilation d'un établissement scolaire.",
                'cover_image' => 'images/chantiers/college-marseille.jpg',
            ],
            [
                'title' => "Rénovation d'isolation — maison individuelle Bordeaux",
                'service_slug' => 'maintenance-renovation',
                'sector' => 'particulier',
                'description' => "Diagnostic et rénovation de l'isolation d'un réseau de VMC existant.",
                'cover_image' => 'images/chantiers/maison-bordeaux.jpg',
            ],
        ];

        foreach ($chantiers as $chantier) {
            $service = Service::query()->where('slug', $chantier['service_slug'])->firstOrFail();

            Chantier::query()->firstOrCreate(
                ['title' => $chantier['title']],
                [
                    'service_id' => $service->id,
                    'sector' => $chantier['sector'],
                    'description' => $chantier['description'],
                    'cover_image' => $chantier['cover_image'],
                ]
            );
        }
    }
}
```

- [ ] **Step 6: Mettre à jour DatabaseSeeder**

Remplacer le contenu de `database/seeders/DatabaseSeeder.php` :

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ServiceSeeder::class,
            ChantierSeeder::class,
            CertificationSeeder::class,
        ]);
    }
}
```

- [ ] **Step 7: Vérifier**

```bash
php artisan test --filter=ServiceSeederTest
php artisan db:seed
```

Expected: test au vert, seeding réussi sans erreur.

- [ ] **Step 8: Commit**

```bash
git add database/seeders tests/Unit/Showcase/ServiceSeederTest.php
git commit -m "feat: ajoute les seeders idempotents services/chantiers/certifications"
```

---

### Task 6: Showcase — pages Services (backend)

**Files:**
- Create: `app/Showcase/Http/Controllers/ServiceController.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/Showcase/ServicePagesTest.php`

**Interfaces:**
- Consumes: `Service` (Task 4), `Inertia::render`
- Produces: routes nommées `services.index` (GET `/services`) et `services.show` (GET `/services/{service:slug}`), composants Inertia `Services/Index` (prop `services`) et `Services/Show` (prop `service`) — consommés par le frontend en Task 10.

- [ ] **Step 1: Écrire les tests feature**

Créer `tests/Feature/Showcase/ServicePagesTest.php` :

```php
<?php

namespace Tests\Feature\Showcase;

use App\Showcase\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ServicePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_services_index_lists_all_services(): void
    {
        Service::factory()->create(['order' => 1]);
        Service::factory()->create(['order' => 2]);

        $response = $this->get(route('services.index'));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Services/Index')
            ->has('services', 2));
    }

    public function test_service_show_displays_requested_service(): void
    {
        $service = Service::factory()->create(['slug' => 'calorifuge-thermique']);

        $response = $this->get(route('services.show', $service));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Services/Show')
            ->where('service.slug', 'calorifuge-thermique'));
    }
}
```

- [ ] **Step 2: Lancer les tests pour vérifier qu'ils échouent**

```bash
php artisan test --filter=ServicePagesTest
```

Expected: FAIL — route `services.index` introuvable.

- [ ] **Step 3: Créer le controller**

Créer `app/Showcase/Http/Controllers/ServiceController.php` :

```php
<?php

namespace App\Showcase\Http\Controllers;

use App\Showcase\Models\Service;
use Inertia\Inertia;
use Inertia\Response;

class ServiceController
{
    public function index(): Response
    {
        return Inertia::render('Services/Index', [
            'services' => Service::query()->ordered()->get(['id', 'slug', 'title', 'summary', 'icon']),
        ]);
    }

    public function show(Service $service): Response
    {
        return Inertia::render('Services/Show', [
            'service' => $service->only(['id', 'slug', 'title', 'summary', 'description', 'icon']),
        ]);
    }
}
```

- [ ] **Step 4: Ajouter les routes**

Dans `routes/web.php`, ajouter sous l'import existant :

```php
use App\Showcase\Http\Controllers\ServiceController;

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');
```

- [ ] **Step 5: Vérifier**

```bash
php artisan test --filter=ServicePagesTest
```

Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Showcase/Http/Controllers/ServiceController.php routes/web.php tests/Feature/Showcase/ServicePagesTest.php
git commit -m "feat: ajoute les routes et le controller services"
```

---

### Task 7: Showcase — page Portfolio avec filtres (backend)

**Files:**
- Create: `app/Showcase/Http/Controllers/PortfolioController.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/Showcase/PortfolioPageTest.php`

**Interfaces:**
- Consumes: `Chantier`, `Service` (Task 4)
- Produces: route nommée `portfolio.index` (GET `/realisations`, query params `service_id`, `sector`), composant Inertia `Portfolio/Index` (props `chantiers`, `services`, `filters`) — consommé par le frontend en Task 11.

- [ ] **Step 1: Écrire les tests feature**

Créer `tests/Feature/Showcase/PortfolioPageTest.php` :

```php
<?php

namespace Tests\Feature\Showcase;

use App\Showcase\Models\Chantier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_lists_all_chantiers_by_default(): void
    {
        Chantier::factory()->count(3)->create();

        $response = $this->get(route('portfolio.index'));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio/Index')
            ->has('chantiers', 3));
    }

    public function test_portfolio_filters_by_sector(): void
    {
        Chantier::factory()->create(['sector' => 'particulier']);
        Chantier::factory()->create(['sector' => 'industriel']);

        $response = $this->get(route('portfolio.index', ['sector' => 'particulier']));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio/Index')
            ->has('chantiers', 1));
    }

    public function test_portfolio_filters_with_no_match_returns_empty_list(): void
    {
        Chantier::factory()->create(['sector' => 'particulier']);

        $response = $this->get(route('portfolio.index', ['sector' => 'collectivite']));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio/Index')
            ->has('chantiers', 0));
    }
}
```

- [ ] **Step 2: Lancer les tests pour vérifier qu'ils échouent**

```bash
php artisan test --filter=PortfolioPageTest
```

Expected: FAIL — route `portfolio.index` introuvable.

- [ ] **Step 3: Créer le controller**

Créer `app/Showcase/Http/Controllers/PortfolioController.php` :

```php
<?php

namespace App\Showcase\Http\Controllers;

use App\Showcase\Models\Chantier;
use App\Showcase\Models\Service;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioController
{
    public function index(Request $request): Response
    {
        $serviceId = $request->integer('service_id') ?: null;
        $sector = $request->string('sector')->toString() ?: null;

        $chantiers = Chantier::query()
            ->with('service:id,slug,title')
            ->forService($serviceId)
            ->forSector($sector)
            ->latest()
            ->get(['id', 'title', 'service_id', 'sector', 'cover_image']);

        return Inertia::render('Portfolio/Index', [
            'chantiers' => $chantiers,
            'services' => Service::query()->ordered()->get(['id', 'slug', 'title']),
            'filters' => [
                'service_id' => $serviceId,
                'sector' => $sector,
            ],
        ]);
    }
}
```

- [ ] **Step 4: Ajouter la route**

Dans `routes/web.php` :

```php
use App\Showcase\Http\Controllers\PortfolioController;

Route::get('/realisations', [PortfolioController::class, 'index'])->name('portfolio.index');
```

- [ ] **Step 5: Vérifier**

```bash
php artisan test --filter=PortfolioPageTest
```

Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Showcase/Http/Controllers/PortfolioController.php routes/web.php tests/Feature/Showcase/PortfolioPageTest.php
git commit -m "feat: ajoute les routes et le controller portfolio avec filtres"
```

---

### Task 8: Showcase — page Certifications (backend)

**Files:**
- Create: `app/Showcase/Http/Controllers/CertificationController.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/Showcase/CertificationsPageTest.php`

**Interfaces:**
- Consumes: `Certification` (Task 4)
- Produces: route nommée `certifications.index` (GET `/certifications`), composant Inertia `Certifications/Index` (prop `certifications`) — consommé par le frontend en Task 12.

- [ ] **Step 1: Écrire le test feature**

Créer `tests/Feature/Showcase/CertificationsPageTest.php` :

```php
<?php

namespace Tests\Feature\Showcase;

use App\Showcase\Models\Certification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CertificationsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_certifications_page_lists_all_certifications(): void
    {
        Certification::factory()->count(2)->create();

        $response = $this->get(route('certifications.index'));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Certifications/Index')
            ->has('certifications', 2));
    }
}
```

- [ ] **Step 2: Lancer le test pour vérifier qu'il échoue**

```bash
php artisan test --filter=CertificationsPageTest
```

Expected: FAIL — route `certifications.index` introuvable.

- [ ] **Step 3: Créer le controller**

Créer `app/Showcase/Http/Controllers/CertificationController.php` :

```php
<?php

namespace App\Showcase\Http\Controllers;

use App\Showcase\Models\Certification;
use Inertia\Inertia;
use Inertia\Response;

class CertificationController
{
    public function index(): Response
    {
        return Inertia::render('Certifications/Index', [
            'certifications' => Certification::query()->ordered()->get(['id', 'name', 'issuing_body', 'logo']),
        ]);
    }
}
```

- [ ] **Step 4: Ajouter la route**

Dans `routes/web.php` :

```php
use App\Showcase\Http\Controllers\CertificationController;

Route::get('/certifications', [CertificationController::class, 'index'])->name('certifications.index');
```

- [ ] **Step 5: Vérifier**

```bash
php artisan test --filter=CertificationsPageTest
```

Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Showcase/Http/Controllers/CertificationController.php routes/web.php tests/Feature/Showcase/CertificationsPageTest.php
git commit -m "feat: ajoute les routes et le controller certifications"
```

---

### Task 9: Showcase — page Home (backend) et suppression du placeholder

**Files:**
- Create: `app/Showcase/Http/Controllers/HomeController.php`
- Modify: `routes/web.php` (remplace la route placeholder)
- Delete: `resources/js/Pages/Welcome.vue`
- Test: `tests/Feature/Showcase/HomePageTest.php`
- Delete: `tests/Feature/ApplicationBootTest.php` (remplacé par `HomePageTest`)

**Interfaces:**
- Consumes: `Service`, `Chantier`, `Certification` (Task 4)
- Produces: route nommée `home` (GET `/`), composant Inertia `Home` (props `services`, `chantiers`, `certifications`) — consommé par le frontend en Task 13.

- [ ] **Step 1: Écrire le test feature**

Créer `tests/Feature/Showcase/HomePageTest.php` :

```php
<?php

namespace Tests\Feature\Showcase;

use App\Showcase\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_with_services(): void
    {
        Service::factory()->count(4)->create();

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->has('services', 4));
    }
}
```

- [ ] **Step 2: Lancer le test pour vérifier qu'il échoue**

```bash
php artisan test --filter=HomePageTest
```

Expected: FAIL — la route `/` rend encore `Welcome`, pas `Home`.

- [ ] **Step 3: Créer le controller**

Créer `app/Showcase/Http/Controllers/HomeController.php` :

```php
<?php

namespace App\Showcase\Http\Controllers;

use App\Showcase\Models\Certification;
use App\Showcase\Models\Chantier;
use App\Showcase\Models\Service;
use Inertia\Inertia;
use Inertia\Response;

class HomeController
{
    public function index(): Response
    {
        return Inertia::render('Home', [
            'services' => Service::query()->ordered()->get(['id', 'slug', 'title', 'summary', 'icon']),
            'chantiers' => Chantier::query()->latest()->take(3)->get(['id', 'title', 'cover_image']),
            'certifications' => Certification::query()->ordered()->get(['id', 'name', 'logo']),
        ]);
    }
}
```

- [ ] **Step 4: Remplacer la route racine**

Remplacer le contenu complet de `routes/web.php` :

```php
<?php

use App\Showcase\Http\Controllers\CertificationController;
use App\Showcase\Http\Controllers\HomeController;
use App\Showcase\Http\Controllers\PortfolioController;
use App\Showcase\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/realisations', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/certifications', [CertificationController::class, 'index'])->name('certifications.index');
```

- [ ] **Step 5: Supprimer le placeholder**

```bash
rm resources/js/Pages/Welcome.vue
rm tests/Feature/ApplicationBootTest.php
```

- [ ] **Step 6: Vérifier**

```bash
php artisan test --filter=HomePageTest
```

Expected: FAIL (normal à ce stade — le composant Vue `Home` n'existe pas encore, créé en Task 13). Noter : les assertions Inertia côté backend (`component`, `has`) passent dès que le controller répond correctement ; seule l'absence du fichier `.vue` ferait échouer un rendu réel navigateur, pas le test HTTP qui ne compile pas le frontend. Confirmer que `response->assertOk()` et les assertions `Assert` passent.

- [ ] **Step 7: Commit**

```bash
git add -A
git commit -m "feat: ajoute la route et le controller home, supprime le placeholder"
```

---

### Task 10: Frontend — pages Services (Index + Show)

**Files:**
- Create: `resources/js/components/showcase/ServiceCard.vue`
- Create: `resources/js/Pages/Services/Index.vue`
- Create: `resources/js/Pages/Services/Show.vue`

**Interfaces:**
- Consumes: `PublicLayout` (Task 2), props `services`/`service` fournies par `ServiceController` (Task 6)
- Produces: `ServiceCard` (prop `service`), réutilisé en Task 13 (Home).

- [ ] **Step 1: Créer ServiceCard.vue**

```vue
<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    service: { type: Object, required: true },
});

const icons = {
    thermometer: '🌡️',
    'speaker-wave': '🔊',
    fire: '🔥',
    wrench: '🔧',
};
</script>

<template>
    <Link
        :href="`/services/${service.slug}`"
        class="block rounded-lg border border-secondary-200 p-6 transition-shadow duration-200 hover:shadow-md"
    >
        <span class="text-3xl" aria-hidden="true">{{ icons[service.icon] ?? '🛠️' }}</span>
        <h3 class="mt-4 text-lg font-semibold text-secondary-900">{{ service.title }}</h3>
        <p class="mt-2 text-sm text-secondary-600">{{ service.summary }}</p>
    </Link>
</template>
```

- [ ] **Step 2: Créer Services/Index.vue**

```vue
<script setup>
import PublicLayout from '@/layouts/PublicLayout.vue';
import ServiceCard from '@/components/showcase/ServiceCard.vue';

defineProps({
    services: { type: Array, required: true },
});
</script>

<template>
    <PublicLayout title="Nos services — MBK ISOLATION">
        <section class="mx-auto max-w-6xl px-4 py-16">
            <h1 class="text-3xl font-bold text-secondary-900">Nos services</h1>
            <div class="mt-8 grid gap-6 sm:grid-cols-2">
                <ServiceCard v-for="service in services" :key="service.id" :service="service" />
            </div>
        </section>
    </PublicLayout>
</template>
```

- [ ] **Step 3: Créer Services/Show.vue**

```vue
<script setup>
import PublicLayout from '@/layouts/PublicLayout.vue';

defineProps({
    service: { type: Object, required: true },
});
</script>

<template>
    <PublicLayout :title="`${service.title} — MBK ISOLATION`" :description="service.summary">
        <section class="mx-auto max-w-3xl px-4 py-16">
            <h1 class="text-3xl font-bold text-secondary-900">{{ service.title }}</h1>
            <p class="mt-6 whitespace-pre-line text-secondary-700">{{ service.description }}</p>
            <a
                href="/devis"
                class="mt-8 inline-block rounded-md bg-primary-600 px-4 py-2 text-white transition-colors duration-150 hover:bg-primary-700"
            >
                Demander un devis pour ce service
            </a>
        </section>
    </PublicLayout>
</template>
```

- [ ] **Step 4: Vérifier**

```bash
php artisan test --filter=ServicePagesTest
npm run build
```

Expected: test backend toujours au vert, build frontend réussi (les composants `.vue` référencés par Inertia existent désormais).

- [ ] **Step 5: Commit**

```bash
git add resources/js/components/showcase/ServiceCard.vue resources/js/Pages/Services
git commit -m "feat: ajoute les pages frontend services"
```

---

### Task 11: Frontend — page Portfolio avec filtres

**Files:**
- Create: `resources/js/components/showcase/ChantierCard.vue`
- Create: `resources/js/components/showcase/PortfolioFilter.vue`
- Create: `resources/js/Pages/Portfolio/Index.vue`

**Interfaces:**
- Consumes: `PublicLayout` (Task 2), props `chantiers`/`services`/`filters` fournies par `PortfolioController` (Task 7)
- Produces: `ChantierCard` (prop `chantier`), réutilisé en Task 13 (Home).

- [ ] **Step 1: Créer ChantierCard.vue**

```vue
<script setup>
defineProps({
    chantier: { type: Object, required: true },
});
</script>

<template>
    <article class="overflow-hidden rounded-lg border border-secondary-200">
        <img :src="`/${chantier.cover_image}`" :alt="chantier.title" class="h-48 w-full object-cover">
        <div class="p-4">
            <h3 class="font-semibold text-secondary-900">{{ chantier.title }}</h3>
            <p v-if="chantier.service" class="mt-1 text-sm text-secondary-600">{{ chantier.service.title }}</p>
        </div>
    </article>
</template>
```

- [ ] **Step 2: Créer PortfolioFilter.vue**

```vue
<script setup>
import { router } from '@inertiajs/vue3';

const props = defineProps({
    services: { type: Array, required: true },
    filters: { type: Object, required: true },
});

const sectors = [
    { value: '', label: 'Tous les secteurs' },
    { value: 'particulier', label: 'Particulier' },
    { value: 'professionnel', label: 'Professionnel' },
    { value: 'industriel', label: 'Industriel' },
    { value: 'collectivite', label: 'Collectivité' },
];

function applyFilter(key, value) {
    router.get('/realisations', { ...props.filters, [key]: value || undefined }, {
        preserveState: true,
        replace: true,
    });
}
</script>

<template>
    <div class="flex flex-wrap gap-4">
        <select
            :value="filters.service_id ?? ''"
            class="rounded-md border border-secondary-300 px-3 py-2 text-sm"
            @change="applyFilter('service_id', $event.target.value)"
        >
            <option value="">Tous les services</option>
            <option v-for="service in services" :key="service.id" :value="service.id">
                {{ service.title }}
            </option>
        </select>

        <select
            :value="filters.sector ?? ''"
            class="rounded-md border border-secondary-300 px-3 py-2 text-sm"
            @change="applyFilter('sector', $event.target.value)"
        >
            <option v-for="sector in sectors" :key="sector.value" :value="sector.value">
                {{ sector.label }}
            </option>
        </select>
    </div>
</template>
```

- [ ] **Step 3: Créer Portfolio/Index.vue**

```vue
<script setup>
import PublicLayout from '@/layouts/PublicLayout.vue';
import PortfolioFilter from '@/components/showcase/PortfolioFilter.vue';
import ChantierCard from '@/components/showcase/ChantierCard.vue';

defineProps({
    chantiers: { type: Array, required: true },
    services: { type: Array, required: true },
    filters: { type: Object, required: true },
});
</script>

<template>
    <PublicLayout title="Nos réalisations — MBK ISOLATION">
        <section class="mx-auto max-w-6xl px-4 py-16">
            <h1 class="text-3xl font-bold text-secondary-900">Nos réalisations</h1>

            <div class="mt-6">
                <PortfolioFilter :services="services" :filters="filters" />
            </div>

            <div v-if="chantiers.length" class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <ChantierCard v-for="chantier in chantiers" :key="chantier.id" :chantier="chantier" />
            </div>
            <p v-else class="mt-8 text-secondary-600">
                Aucune réalisation ne correspond à ces filtres pour le moment.
            </p>
        </section>
    </PublicLayout>
</template>
```

- [ ] **Step 4: Vérifier**

```bash
php artisan test --filter=PortfolioPageTest
npm run build
```

Expected: test backend au vert, build réussi.

- [ ] **Step 5: Commit**

```bash
git add resources/js/components/showcase/ChantierCard.vue resources/js/components/showcase/PortfolioFilter.vue resources/js/Pages/Portfolio
git commit -m "feat: ajoute la page frontend portfolio avec filtres"
```

---

### Task 12: Frontend — page Certifications

**Files:**
- Create: `resources/js/components/showcase/CertificationBadge.vue`
- Create: `resources/js/Pages/Certifications/Index.vue`

**Interfaces:**
- Consumes: `PublicLayout` (Task 2), prop `certifications` fournie par `CertificationController` (Task 8)
- Produces: `CertificationBadge` (prop `certification`), réutilisé en Task 13 (Home).

- [ ] **Step 1: Créer CertificationBadge.vue**

```vue
<script setup>
defineProps({
    certification: { type: Object, required: true },
});
</script>

<template>
    <div class="flex flex-col items-center gap-3 rounded-lg border border-secondary-200 p-6 text-center">
        <img :src="`/${certification.logo}`" :alt="certification.name" class="h-16 object-contain">
        <p class="font-semibold text-secondary-900">{{ certification.name }}</p>
        <p class="text-sm text-secondary-600">{{ certification.issuing_body }}</p>
    </div>
</template>
```

- [ ] **Step 2: Créer Certifications/Index.vue**

```vue
<script setup>
import PublicLayout from '@/layouts/PublicLayout.vue';
import CertificationBadge from '@/components/showcase/CertificationBadge.vue';

defineProps({
    certifications: { type: Array, required: true },
});
</script>

<template>
    <PublicLayout title="Certifications & normes — MBK ISOLATION">
        <section class="mx-auto max-w-6xl px-4 py-16">
            <h1 class="text-3xl font-bold text-secondary-900">Certifications & normes</h1>
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <CertificationBadge
                    v-for="certification in certifications"
                    :key="certification.id"
                    :certification="certification"
                />
            </div>
        </section>
    </PublicLayout>
</template>
```

- [ ] **Step 3: Vérifier**

```bash
php artisan test --filter=CertificationsPageTest
npm run build
```

Expected: test backend au vert, build réussi.

- [ ] **Step 4: Commit**

```bash
git add resources/js/components/showcase/CertificationBadge.vue resources/js/Pages/Certifications
git commit -m "feat: ajoute la page frontend certifications"
```

---

### Task 13: Frontend — page Home

**Files:**
- Create: `resources/js/Pages/Home.vue`

**Interfaces:**
- Consumes: `PublicLayout` (Task 2), `ServiceCard` (Task 10), `ChantierCard` (Task 11), `CertificationBadge` (Task 12), props `services`/`chantiers`/`certifications` fournies par `HomeController` (Task 9)

- [ ] **Step 1: Créer Home.vue**

```vue
<script setup>
import PublicLayout from '@/layouts/PublicLayout.vue';
import ServiceCard from '@/components/showcase/ServiceCard.vue';
import ChantierCard from '@/components/showcase/ChantierCard.vue';
import CertificationBadge from '@/components/showcase/CertificationBadge.vue';

defineProps({
    services: { type: Array, required: true },
    chantiers: { type: Array, required: true },
    certifications: { type: Array, required: true },
});
</script>

<template>
    <PublicLayout>
        <section class="bg-secondary-50 px-4 py-24 text-center">
            <h1 class="text-4xl font-bold text-secondary-900">
                L'isolation de vos réseaux aérauliques, partout en France
            </h1>
            <p class="mx-auto mt-4 max-w-2xl text-secondary-600">
                MBK ISOLATION réalise le calorifuge thermique, l'isolation acoustique et la
                protection incendie de vos gaines de ventilation, pour les professionnels,
                industriels, collectivités et particuliers.
            </p>
            <a
                href="/devis"
                class="mt-8 inline-block rounded-md bg-primary-600 px-6 py-3 font-medium text-white transition-colors duration-150 hover:bg-primary-700"
            >
                Demander un devis
            </a>
        </section>

        <section class="mx-auto max-w-6xl px-4 py-16">
            <h2 class="text-2xl font-bold text-secondary-900">Nos services</h2>
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <ServiceCard v-for="service in services" :key="service.id" :service="service" />
            </div>
        </section>

        <section v-if="chantiers.length" class="mx-auto max-w-6xl px-4 py-16">
            <h2 class="text-2xl font-bold text-secondary-900">Dernières réalisations</h2>
            <div class="mt-8 grid gap-6 sm:grid-cols-3">
                <ChantierCard v-for="chantier in chantiers" :key="chantier.id" :chantier="chantier" />
            </div>
        </section>

        <section v-if="certifications.length" class="mx-auto max-w-6xl px-4 py-16">
            <h2 class="text-2xl font-bold text-secondary-900">Nos certifications</h2>
            <div class="mt-8 grid gap-6 sm:grid-cols-3">
                <CertificationBadge
                    v-for="certification in certifications"
                    :key="certification.id"
                    :certification="certification"
                />
            </div>
        </section>
    </PublicLayout>
</template>
```

- [ ] **Step 2: Vérifier**

```bash
php artisan test --filter=HomePageTest
npm run build
```

Expected: PASS pour le test backend (désormais vraiment complet puisque le composant `Home.vue` existe), build réussi.

- [ ] **Step 3: Commit**

```bash
git add resources/js/Pages/Home.vue
git commit -m "feat: ajoute la page frontend home"
```

---

### Task 14: Quotes — module complet (formulaire de devis par email)

**Files:**
- Create: `app/Quotes/Http/Requests/StoreQuoteRequest.php`
- Create: `app/Quotes/Mail/NewQuoteRequestMail.php`
- Create: `app/Quotes/Actions/SubmitQuoteRequest.php`
- Create: `app/Quotes/Http/Controllers/QuoteController.php`
- Create: `resources/views/emails/quote-request.blade.php`
- Modify: `config/mail.php`
- Modify: `.env.example`
- Modify: `routes/web.php`
- Test: `tests/Feature/Quotes/SubmitQuoteRequestTest.php`
- Test: `tests/Unit/Quotes/SubmitQuoteRequestActionTest.php`

**Interfaces:**
- Consumes: `Service` (Task 4, pour la validation `exists:services,id` et la liste déroulante)
- Produces: route nommée `quotes.create` (GET `/devis`) et `quotes.store` (POST `/devis`), composant Inertia `Devis/Index` (prop `services`) — consommé par le frontend en Task 15.

- [ ] **Step 1: Écrire le test feature (cas valide et invalide)**

Créer `tests/Feature/Quotes/SubmitQuoteRequestTest.php` :

```php
<?php

namespace Tests\Feature\Quotes;

use App\Quotes\Mail\NewQuoteRequestMail;
use App\Showcase\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SubmitQuoteRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_submission_queues_mail_and_redirects_with_success(): void
    {
        Mail::fake();
        $service = Service::factory()->create();

        $response = $this->post(route('quotes.store'), [
            'name' => 'Jean Dupont',
            'email' => 'jean.dupont@example.com',
            'phone' => '0601020304',
            'client_type' => 'professionnel',
            'service_id' => $service->id,
            'location' => 'Lyon',
            'message' => "Besoin d'un devis pour l'isolation d'un réseau de ventilation.",
        ]);

        $response->assertRedirect(route('quotes.create'));
        $response->assertSessionHas('success');

        Mail::assertQueued(NewQuoteRequestMail::class, function (NewQuoteRequestMail $mail) {
            return $mail->data['email'] === 'jean.dupont@example.com';
        });
    }

    public function test_invalid_submission_returns_validation_errors(): void
    {
        Mail::fake();

        $response = $this->post(route('quotes.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'phone' => '',
            'client_type' => 'inconnu',
            'service_id' => 999,
            'location' => '',
            'message' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'phone', 'client_type', 'service_id', 'location', 'message']);

        Mail::assertNothingQueued();
    }
}
```

- [ ] **Step 2: Lancer le test pour vérifier qu'il échoue**

```bash
php artisan test --filter=SubmitQuoteRequestTest
```

Expected: FAIL — route `quotes.store` introuvable.

- [ ] **Step 3: Ajouter la configuration mail**

Dans `config/mail.php`, ajouter cette clé à la fin du tableau retourné (juste avant le `];` final) :

```php

    'quote_recipient' => env('MAIL_QUOTE_RECIPIENT', env('MAIL_FROM_ADDRESS')),
```

Dans `.env.example`, ajouter :

```
MAIL_QUOTE_RECIPIENT=contact@mbk-isolation.fr
```

- [ ] **Step 4: Créer la Form Request de validation**

Créer `app/Quotes/Http/Requests/StoreQuoteRequest.php` :

```php
<?php

namespace App\Quotes\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'client_type' => ['required', Rule::in(['particulier', 'professionnel', 'industriel', 'collectivite'])],
            'service_id' => ['required', 'exists:services,id'],
            'location' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }
}
```

- [ ] **Step 5: Créer le Mailable**

Créer `resources/views/emails/quote-request.blade.php` :

```blade
<p>Nouvelle demande de devis reçue depuis le site MBK ISOLATION :</p>

<ul>
    <li><strong>Nom :</strong> {{ $data['name'] }}</li>
    <li><strong>Email :</strong> {{ $data['email'] }}</li>
    <li><strong>Téléphone :</strong> {{ $data['phone'] }}</li>
    <li><strong>Type de client :</strong> {{ $data['client_type'] }}</li>
    <li><strong>Localisation :</strong> {{ $data['location'] }}</li>
</ul>

<p><strong>Message :</strong></p>
<p>{{ $data['message'] }}</p>
```

Créer `app/Quotes/Mail/NewQuoteRequestMail.php` :

```php
<?php

namespace App\Quotes\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewQuoteRequestMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public array $data)
    {
    }

    public function build(): self
    {
        return $this->subject('Nouvelle demande de devis — MBK ISOLATION')
            ->view('emails.quote-request');
    }
}
```

- [ ] **Step 6: Créer l'Action**

Créer `app/Quotes/Actions/SubmitQuoteRequest.php` :

```php
<?php

namespace App\Quotes\Actions;

use App\Quotes\Mail\NewQuoteRequestMail;
use Illuminate\Support\Facades\Mail;

class SubmitQuoteRequest
{
    public function execute(array $data): void
    {
        Mail::to(config('mail.quote_recipient'))->queue(new NewQuoteRequestMail($data));
    }
}
```

- [ ] **Step 7: Créer le controller**

Créer `app/Quotes/Http/Controllers/QuoteController.php` :

```php
<?php

namespace App\Quotes\Http\Controllers;

use App\Quotes\Actions\SubmitQuoteRequest;
use App\Quotes\Http\Requests\StoreQuoteRequest;
use App\Showcase\Models\Service;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class QuoteController
{
    public function create(): Response
    {
        return Inertia::render('Devis/Index', [
            'services' => Service::query()->ordered()->get(['id', 'title']),
        ]);
    }

    public function store(StoreQuoteRequest $request, SubmitQuoteRequest $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()->route('quotes.create')
            ->with('success', 'Votre demande de devis a bien été envoyée. Nous vous recontacterons rapidement.');
    }
}
```

- [ ] **Step 8: Ajouter les routes**

Dans `routes/web.php` :

```php
use App\Quotes\Http\Controllers\QuoteController;

Route::get('/devis', [QuoteController::class, 'create'])->name('quotes.create');
Route::post('/devis', [QuoteController::class, 'store'])->name('quotes.store');
```

- [ ] **Step 9: Vérifier le test feature**

```bash
php artisan test --filter=SubmitQuoteRequestTest
```

Expected: PASS.

- [ ] **Step 10: Écrire et vérifier le test unitaire de l'Action**

Créer `tests/Unit/Quotes/SubmitQuoteRequestActionTest.php` :

```php
<?php

namespace Tests\Unit\Quotes;

use App\Quotes\Actions\SubmitQuoteRequest;
use App\Quotes\Mail\NewQuoteRequestMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SubmitQuoteRequestActionTest extends TestCase
{
    public function test_execute_queues_mail_to_configured_recipient_with_submitted_data(): void
    {
        Mail::fake();
        config(['mail.quote_recipient' => 'contact@mbk-isolation.fr']);

        $data = [
            'name' => 'Jean Dupont',
            'email' => 'jean.dupont@example.com',
            'phone' => '0601020304',
            'client_type' => 'professionnel',
            'service_id' => 1,
            'location' => 'Lyon',
            'message' => 'Besoin de devis.',
        ];

        (new SubmitQuoteRequest())->execute($data);

        Mail::assertQueued(NewQuoteRequestMail::class, function (NewQuoteRequestMail $mail) use ($data) {
            return $mail->hasTo('contact@mbk-isolation.fr') && $mail->data === $data;
        });
    }
}
```

```bash
php artisan test --filter=SubmitQuoteRequestActionTest
```

Expected: PASS.

- [ ] **Step 11: Commit**

```bash
git add app/Quotes config/mail.php .env.example routes/web.php resources/views/emails tests/Feature/Quotes tests/Unit/Quotes
git commit -m "feat: ajoute le module quotes (formulaire de devis par email)"
```

---

### Task 15: Frontend — page Devis

**Files:**
- Create: `resources/js/composables/useQuoteForm.js`
- Create: `resources/js/Pages/Devis/Index.vue`

**Interfaces:**
- Consumes: `PublicLayout` (Task 2), `ui/Input`, `ui/Select`, `ui/Textarea`, `ui/Button`, `ui/Toast` (Task 3), prop `services` fournie par `QuoteController@create` (Task 14)

- [ ] **Step 1: Créer le composable useQuoteForm**

```js
import { useForm } from '@inertiajs/vue3';

export function useQuoteForm() {
    const form = useForm({
        name: '',
        email: '',
        phone: '',
        client_type: '',
        service_id: '',
        location: '',
        message: '',
    });

    function submit() {
        form.post('/devis', {
            onSuccess: () => form.reset(),
        });
    }

    return { form, submit };
}
```

- [ ] **Step 2: Créer Devis/Index.vue**

```vue
<script setup>
import { computed, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import PublicLayout from '@/layouts/PublicLayout.vue';
import UiInput from '@/components/ui/Input.vue';
import UiSelect from '@/components/ui/Select.vue';
import UiTextarea from '@/components/ui/Textarea.vue';
import UiButton from '@/components/ui/Button.vue';
import Toast from '@/components/ui/Toast.vue';
import { useQuoteForm } from '@/composables/useQuoteForm';

const props = defineProps({
    services: { type: Array, required: true },
});

const { form, submit } = useQuoteForm();
const page = usePage();
const successMessage = computed(() => page.props.flash?.success ?? null);
const showToast = ref(!!successMessage.value);

watch(successMessage, (value) => {
    showToast.value = !!value;
});

const clientTypes = [
    { value: 'particulier', label: 'Particulier' },
    { value: 'professionnel', label: 'Professionnel du BTP' },
    { value: 'industriel', label: 'Industriel / tertiaire' },
    { value: 'collectivite', label: 'Collectivité' },
];

const serviceOptions = computed(() =>
    props.services.map((service) => ({ value: service.id, label: service.title }))
);
</script>

<template>
    <PublicLayout title="Demande de devis — MBK ISOLATION">
        <Toast v-if="showToast" :message="successMessage" @dismiss="showToast = false" />

        <section class="mx-auto max-w-2xl px-4 py-16">
            <h1 class="text-3xl font-bold text-secondary-900">Demander un devis</h1>
            <p class="mt-2 text-secondary-600">
                Décrivez votre projet, nous vous recontactons rapidement.
            </p>

            <form class="mt-8 space-y-6" @submit.prevent="submit">
                <UiInput v-model="form.name" label="Nom complet" :error="form.errors.name" required />
                <UiInput v-model="form.email" type="email" label="Email" :error="form.errors.email" required />
                <UiInput v-model="form.phone" type="tel" label="Téléphone" :error="form.errors.phone" required />
                <UiSelect
                    v-model="form.client_type"
                    label="Vous êtes"
                    :options="clientTypes"
                    :error="form.errors.client_type"
                    required
                />
                <UiSelect
                    v-model="form.service_id"
                    label="Service concerné"
                    :options="serviceOptions"
                    :error="form.errors.service_id"
                    required
                />
                <UiInput v-model="form.location" label="Localisation du projet" :error="form.errors.location" required />
                <UiTextarea v-model="form.message" label="Décrivez votre besoin" :error="form.errors.message" required />
                <UiButton type="submit" :disabled="form.processing">
                    {{ form.processing ? 'Envoi en cours…' : 'Envoyer ma demande' }}
                </UiButton>
            </form>
        </section>
    </PublicLayout>
</template>
```

- [ ] **Step 3: Vérifier**

```bash
php artisan test --filter=SubmitQuoteRequestTest
npm run build
```

Expected: test backend au vert, build réussi.

- [ ] **Step 4: Commit**

```bash
git add resources/js/composables/useQuoteForm.js resources/js/Pages/Devis
git commit -m "feat: ajoute la page frontend devis"
```

---

### Task 16: Finition — pages d'erreur Inertia personnalisées

**Files:**
- Create: `resources/js/Pages/Errors/NotFound.vue`
- Create: `resources/js/Pages/Errors/ServerError.vue`
- Modify: `bootstrap/app.php`
- Test: `tests/Feature/ErrorPagesTest.php`

**Interfaces:**
- Consumes: `PublicLayout` (Task 2)

- [ ] **Step 1: Écrire le test feature**

Créer `tests/Feature/ErrorPagesTest.php` :

```php
<?php

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    public function test_unknown_route_renders_custom_404_page(): void
    {
        $response = $this->get('/route-inexistante');

        $response->assertStatus(404);
        $response->assertInertia(fn (Assert $page) => $page->component('Errors/NotFound'));
    }
}
```

- [ ] **Step 2: Lancer le test pour vérifier qu'il échoue**

```bash
php artisan test --filter=ErrorPagesTest
```

Expected: FAIL — la page 404 par défaut de Laravel est rendue, pas `Errors/NotFound`.

- [ ] **Step 3: Créer les pages d'erreur**

Créer `resources/js/Pages/Errors/NotFound.vue` :

```vue
<script setup>
import PublicLayout from '@/layouts/PublicLayout.vue';
</script>

<template>
    <PublicLayout title="Page introuvable — MBK ISOLATION">
        <section class="mx-auto max-w-2xl px-4 py-24 text-center">
            <h1 class="text-4xl font-bold text-secondary-900">404</h1>
            <p class="mt-4 text-secondary-600">Cette page n'existe pas ou a été déplacée.</p>
            <a href="/" class="mt-6 inline-block rounded-md bg-primary-600 px-4 py-2 text-white">
                Retour à l'accueil
            </a>
        </section>
    </PublicLayout>
</template>
```

Créer `resources/js/Pages/Errors/ServerError.vue` :

```vue
<script setup>
import PublicLayout from '@/layouts/PublicLayout.vue';
</script>

<template>
    <PublicLayout title="Erreur serveur — MBK ISOLATION">
        <section class="mx-auto max-w-2xl px-4 py-24 text-center">
            <h1 class="text-4xl font-bold text-secondary-900">Erreur serveur</h1>
            <p class="mt-4 text-secondary-600">
                Une erreur inattendue est survenue. Merci de réessayer dans quelques instants.
            </p>
            <a href="/" class="mt-6 inline-block rounded-md bg-primary-600 px-4 py-2 text-white">
                Retour à l'accueil
            </a>
        </section>
    </PublicLayout>
</template>
```

- [ ] **Step 4: Brancher le rendu d'erreur Inertia**

Dans `bootstrap/app.php`, ajouter les imports nécessaires en haut du fichier :

```php
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
```

Puis, à l'intérieur du bloc `->withExceptions(function (Exceptions $exceptions) { ... })`, ajouter :

```php
$exceptions->respond(function (Response $response, Throwable $exception, Request $request) {
    if (! $request->header('X-Inertia')) {
        return $response;
    }

    if ($response->getStatusCode() === 404) {
        return Inertia::render('Errors/NotFound')->toResponse($request)->setStatusCode(404);
    }

    if ($response->getStatusCode() >= 500) {
        return Inertia::render('Errors/ServerError')->toResponse($request)->setStatusCode($response->getStatusCode());
    }

    return $response;
});
```

- [ ] **Step 5: Vérifier**

```bash
php artisan test --filter=ErrorPagesTest
npm run build
```

Expected: PASS.

- [ ] **Step 6: Lancer la suite de tests complète**

```bash
php artisan test
```

Expected: tous les tests passent (Showcase, Quotes, pages d'erreur).

- [ ] **Step 7: Commit**

```bash
git add resources/js/Pages/Errors bootstrap/app.php tests/Feature/ErrorPagesTest.php
git commit -m "feat: ajoute les pages d'erreur inertia personnalisees"
```

---

## Hors scope de ce plan

- Docker, docker-compose, Dockerfile multi-stage, déploiement VPS Infine, CI/CD GitHub Actions — à traiter dans un plan séparé une fois l'application validée en local.
- Intégration du logo et de la palette finale MBK ISOLATION (palette provisoire en Task 1, Step 5, à remplacer).
- Contenu réel des chantiers/certifications (données d'exemple dans les seeders — à remplacer par le contenu fourni par le client).
