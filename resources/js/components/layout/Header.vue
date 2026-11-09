<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const mobileOpen = ref(false);
const menuButton = ref(null);
const page = usePage();

const links = [
    { href: '/', label: 'Accueil' },
    { href: '/services', label: 'Services' },
    { href: '/realisations', label: 'Réalisations' },
    { href: '/certifications', label: 'Certifications' },
];

const currentPath = computed(() => page.url.split('?')[0]);

function isActive(href) {
    return href === '/' ? currentPath.value === '/' : currentPath.value.startsWith(href);
}

function ariaCurrent(href) {
    return isActive(href) ? 'page' : undefined;
}

function onKeydown(event) {
    if (event.key === 'Escape' && mobileOpen.value) {
        mobileOpen.value = false;
        menuButton.value?.focus();
    }
}

onMounted(() => document.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => document.removeEventListener('keydown', onKeydown));
</script>

<template>
    <header class="border-b border-neutre-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            <Link
                href="/"
                class="rounded-sm text-xl font-bold text-marine-900 transition-colors duration-150 hover:text-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2"
            >MBK ISOLATION</Link>

            <nav aria-label="Navigation principale" class="hidden items-center gap-6 md:flex">
                <Link
                    v-for="link in links"
                    :key="link.href"
                    :href="link.href"
                    :aria-current="ariaCurrent(link.href)"
                    class="rounded-sm text-sm font-medium text-neutre-600 transition-colors duration-150 hover:text-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2"
                >
                    {{ link.label }}
                </Link>
                <Link
                    href="/devis"
                    class="rounded-md bg-accent-600 px-4 py-2 text-sm font-medium text-white transition-colors duration-150 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2"
                >
                    Demander un devis
                </Link>
            </nav>

            <button
                ref="menuButton"
                type="button"
                class="rounded-md p-2 text-neutre-600 transition-colors duration-150 hover:text-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2 md:hidden"
                :aria-label="mobileOpen ? 'Fermer le menu' : 'Ouvrir le menu'"
                :aria-expanded="mobileOpen"
                aria-controls="menu-mobile"
                @click="mobileOpen = !mobileOpen"
            >
                <span aria-hidden="true">☰</span>
            </button>
        </div>

        <nav
            v-if="mobileOpen"
            id="menu-mobile"
            aria-label="Navigation mobile"
            class="space-y-2 border-t border-neutre-200 px-4 py-4 md:hidden"
        >
            <Link
                v-for="link in links"
                :key="link.href"
                :href="link.href"
                :aria-current="ariaCurrent(link.href)"
                class="block rounded-sm text-sm font-medium text-neutre-600 transition-colors duration-150 hover:text-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2"
                @click="mobileOpen = false"
            >
                {{ link.label }}
            </Link>
            <Link
                href="/devis"
                class="block rounded-sm text-sm font-medium text-accent-700 transition-colors duration-150 hover:text-accent-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2"
                @click="mobileOpen = false"
            >
                Demander un devis
            </Link>
        </nav>
    </header>
</template>
