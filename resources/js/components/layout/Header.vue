<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import Logo from '@/components/brand/Logo.vue';

// overlay : posé en transparent sur le bandeau marine de l'accueil ; sinon fond marine plein.
// Dans les deux cas le header est sur fond marine : texte clair, jamais de blanc sur blanc.
defineProps({
    overlay: { type: Boolean, default: false },
});

const mobileOpen = ref(false);
const menuButton = ref(null);
const page = usePage();

const allLinks = [
    { href: '/', label: 'Accueil' },
    { href: '/services', label: 'Services' },
    { href: '/realisations', label: 'Réalisations' },
    { href: '/certifications', label: 'Certifications' },
];
// « Réalisations » et « Certifications » masqués tant qu'il n'y a rien de réel à montrer
const links = computed(() => allLinks.filter((link) => (link.href !== '/realisations' || page.props.hasRealisations)
    && (link.href !== '/certifications' || page.props.hasCertifications)));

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
    <header :class="overlay ? 'absolute inset-x-0 top-0 z-20 bg-transparent' : 'bg-marine-950'">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            <Link
                href="/"
                class="rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2 focus-visible:ring-offset-marine-950"
            >
                <Logo variant="light" size="md" />
            </Link>

            <nav aria-label="Navigation principale" class="hidden items-center gap-7 md:flex">
                <Link
                    v-for="link in links"
                    :key="link.href"
                    :href="link.href"
                    :aria-current="ariaCurrent(link.href)"
                    class="rounded-sm text-[0.95rem] font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2 focus-visible:ring-offset-marine-950"
                    :class="isActive(link.href) ? 'text-accent-500 underline decoration-2 underline-offset-8' : 'text-marine-100 hover:text-white'"
                >
                    {{ link.label }}
                </Link>
                <!-- Sur l'accueil, le bouton plein du bandeau porte l'action : ici simple contour -->
                <Link
                    href="/devis"
                    class="rounded-sm px-4 py-2 text-[0.95rem] font-semibold text-white transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2 focus-visible:ring-offset-marine-950"
                    :class="overlay ? 'border border-white/70 hover:bg-white/10' : 'bg-accent-600 hover:bg-accent-700'"
                >
                    Demander un devis
                </Link>
            </nav>

            <button
                ref="menuButton"
                type="button"
                class="rounded-sm p-2 text-white transition-colors duration-150 hover:text-accent-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2 focus-visible:ring-offset-marine-950 md:hidden"
                :aria-label="mobileOpen ? 'Fermer le menu' : 'Ouvrir le menu'"
                :aria-expanded="mobileOpen"
                aria-controls="menu-mobile"
                @click="mobileOpen = !mobileOpen"
            >
                <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path v-if="mobileOpen" d="M6 6l12 12M18 6L6 18" />
                    <path v-else d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>

        <nav
            v-if="mobileOpen"
            id="menu-mobile"
            aria-label="Navigation mobile"
            class="space-y-1 border-t border-marine-800 bg-marine-950 px-4 py-4 md:hidden"
        >
            <Link
                v-for="link in links"
                :key="link.href"
                :href="link.href"
                :aria-current="ariaCurrent(link.href)"
                class="block rounded-sm px-2 py-3 text-base font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500"
                :class="isActive(link.href) ? 'text-accent-500 underline decoration-2 underline-offset-8' : 'text-marine-100 hover:text-white'"
                @click="mobileOpen = false"
            >
                {{ link.label }}
            </Link>
            <Link
                href="/devis"
                class="mt-2 block rounded-sm bg-accent-600 px-4 py-3 text-center text-base font-semibold text-white transition-colors duration-150 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2 focus-visible:ring-offset-marine-950"
                @click="mobileOpen = false"
            >
                Demander un devis
            </Link>
        </nav>
    </header>
</template>
