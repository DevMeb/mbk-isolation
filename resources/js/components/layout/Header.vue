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
