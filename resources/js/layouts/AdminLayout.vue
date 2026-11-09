<script setup>
import { computed, ref, watch } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import Logo from '@/components/brand/Logo.vue';
import Toast from '@/components/ui/Toast.vue';

defineProps({
    title: { type: String, required: true },
});

const page = usePage();
const menuOuvert = ref(false);
const toast = ref(null);
watch(() => page.props.flash?.success, (m) => { if (m) toast.value = m; }, { immediate: true });

const liens = [
    { href: '/admin', label: 'Tableau de bord' },
    { href: '/admin/devis', label: 'Devis' },
    { href: '/admin/factures', label: 'Factures' },
    { href: '/admin/clients', label: 'Clients' },
    { href: '/admin/demandes', label: 'Demandes' },
    { href: '/admin/catalogue', label: 'Catalogue' },
];
const chemin = computed(() => page.url.split('?')[0]);
const actif = (href) => (href === '/admin' ? chemin.value === '/admin' : chemin.value.startsWith(href));
const anneau = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2 focus-visible:ring-offset-marine-950';
</script>

<template>
    <Head :title="`${title} — Gestion MBK`" />
    <Toast v-if="toast" :message="toast" @dismiss="toast = null" />

    <div class="min-h-screen bg-neutre-50 text-marine-900">
        <a href="#contenu" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-sm focus:bg-white focus:px-4 focus:py-2 focus:ring-2 focus:ring-accent-600">Aller au contenu</a>
        <header class="bg-marine-950 text-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3">
                <Link href="/admin" class="rounded-sm" :class="anneau"><Logo variant="light" size="sm" /></Link>
                <nav aria-label="Navigation de la gestion" class="hidden items-center gap-5 lg:flex">
                    <Link
                        v-for="lien in liens"
                        :key="lien.href"
                        :href="lien.href"
                        :aria-current="actif(lien.href) ? 'page' : undefined"
                        class="rounded-sm text-sm font-medium transition-colors duration-150"
                        :class="[anneau, actif(lien.href) ? 'text-accent-500' : 'text-marine-100 hover:text-white']"
                    >{{ lien.label }}</Link>
                    <Link href="/logout" method="post" as="button" class="rounded-sm text-sm text-marine-200 hover:text-white" :class="anneau">Se déconnecter</Link>
                </nav>
                <button
                    type="button"
                    class="rounded-sm p-2 lg:hidden"
                    :class="anneau"
                    :aria-expanded="menuOuvert"
                    aria-controls="menu-gestion"
                    :aria-label="menuOuvert ? 'Fermer le menu' : 'Ouvrir le menu'"
                    @click="menuOuvert = !menuOuvert"
                >
                    <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path v-if="menuOuvert" d="M6 6l12 12M18 6L6 18" />
                        <path v-else d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
            <nav v-if="menuOuvert" id="menu-gestion" aria-label="Navigation de la gestion (mobile)" class="space-y-1 border-t border-marine-800 px-4 py-3 lg:hidden">
                <Link
                    v-for="lien in liens"
                    :key="lien.href"
                    :href="lien.href"
                    :aria-current="actif(lien.href) ? 'page' : undefined"
                    class="block rounded-sm px-2 py-3 font-medium"
                    :class="[anneau, actif(lien.href) ? 'text-accent-500' : 'text-marine-100']"
                    @click="menuOuvert = false"
                >{{ lien.label }}</Link>
                <Link href="/logout" method="post" as="button" class="block w-full rounded-sm px-2 py-3 text-left text-marine-200" :class="anneau">Se déconnecter</Link>
            </nav>
        </header>
        <main id="contenu" class="mx-auto max-w-6xl px-4 py-6 sm:py-10">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h1 class="font-display text-2xl font-bold italic sm:text-3xl">{{ title }}</h1>
                <slot name="actions" />
            </div>
            <div class="mt-6">
                <slot />
            </div>
        </main>
    </div>
</template>
