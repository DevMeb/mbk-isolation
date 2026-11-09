<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import Logo from '@/components/brand/Logo.vue';

const company = computed(() => usePage().props.company ?? {});
const phoneHref = computed(() => `tel:${(company.value.phone ?? '').replace(/[^\d+]/g, '')}`);

const linkClass = 'rounded-sm underline-offset-2 transition-colors duration-150 hover:text-white hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2 focus-visible:ring-offset-marine-950';

const allLinks = [
    { href: '/services', label: 'Services' },
    { href: '/realisations', label: 'Réalisations' },
    { href: '/certifications', label: 'Certifications' },
    { href: '/devis', label: 'Demander un devis' },
];
// « Réalisations » et « Certifications » masqués tant qu'il n'y a rien de réel à montrer
const links = computed(() => allLinks.filter((link) => (link.href !== '/realisations' || usePage().props.hasRealisations)
    && (link.href !== '/certifications' || usePage().props.hasCertifications)));
</script>

<template>
    <footer class="bg-marine-950 text-marine-200">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 text-sm sm:grid-cols-2">
            <div>
                <Logo variant="light" size="md" />
                <p class="mt-4 max-w-sm">Calorifuge aéraulique — intervention sur toute la France.</p>
                <ul class="mt-4 space-y-1">
                    <li v-if="company.area">{{ company.area }}</li>
                    <li v-if="company.email"><a :href="`mailto:${company.email}`" :class="linkClass">{{ company.email }}</a></li>
                    <li v-if="company.phone"><a :href="phoneHref" :class="linkClass">{{ company.phone }}</a></li>
                </ul>
            </div>
            <nav aria-label="Navigation de pied de page" class="sm:justify-self-end">
                <ul class="space-y-2">
                    <li v-for="link in links" :key="link.href">
                        <Link :href="link.href" :class="linkClass">{{ link.label }}</Link>
                    </li>
                </ul>
            </nav>
        </div>
        <div class="border-t border-marine-800">
            <p class="mx-auto max-w-6xl px-4 py-4 text-xs">&copy; {{ new Date().getFullYear() }} MBK ISOLATION. Tous droits réservés.</p>
        </div>
    </footer>
</template>
