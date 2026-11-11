<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import Logo from '@/components/brand/Logo.vue';
import IleDeFranceMap from '@/components/brand/IleDeFranceMap.vue';

const page = usePage();
const company = computed(() => page.props.company ?? {});

// Liens assez hauts pour un appui au doigt sur téléphone (≈ 44 px)
const linkClass = 'inline-block rounded-sm py-2.5 lg:py-1 underline-offset-2 transition-colors duration-150 hover:text-white hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2 focus-visible:ring-offset-marine-950';

const allLinks = [
    { href: '/services', label: 'Services' },
    { href: '/realisations', label: 'Réalisations' },
    { href: '/certifications', label: 'Certifications' },
];
// « Réalisations » et « Certifications » masqués tant qu'il n'y a rien de réel à montrer
const links = computed(() => allLinks.filter((link) => (link.href !== '/realisations' || page.props.hasRealisations)
    && (link.href !== '/certifications' || page.props.hasCertifications)));

</script>

<template>
    <footer class="bg-marine-950 text-[0.95rem] text-marine-200">
        <div class="mx-auto grid max-w-6xl grid-cols-2 gap-x-5 gap-y-7 px-4 pb-8 pt-11 lg:grid-cols-[1.3fr_0.7fr_1fr_1fr] lg:gap-10 lg:pb-12 lg:pt-14">
            <div class="col-span-2 lg:col-span-1">
                <Logo variant="light" size="md" />
                <p class="mt-3.5 leading-relaxed lg:max-w-64">
                    Isolation des gaines de ventilation, en direct ou en sous-traitance.
                </p>
                <Link
                    href="/devis"
                    class="mt-5 inline-block rounded-sm bg-accent-600 px-5 py-2.5 font-semibold text-white transition-colors duration-150 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2 focus-visible:ring-offset-marine-950"
                >
                    Demander un devis
                </Link>
            </div>

            <nav aria-labelledby="pied-navigation">
                <h2 id="pied-navigation" class="font-semibold text-white">Navigation</h2>
                <ul class="mt-1.5 lg:mt-2.5">
                    <li><Link href="/" :class="linkClass">Accueil</Link></li>
                    <li v-for="link in links" :key="link.href">
                        <Link :href="link.href" :class="linkClass">{{ link.label }}</Link>
                    </li>
                </ul>
            </nav>

            <div class="order-3 col-span-2 lg:order-none lg:col-span-1">
                <h2 class="font-semibold text-white">Contact</h2>
                <ul class="mt-1.5 lg:mt-2.5">
                    <li v-if="company.email"><a :href="`mailto:${company.email}`" :class="linkClass">{{ company.email }}</a></li>
                    <li v-if="company.phone"><a :href="company.phone_href" :class="linkClass">{{ company.phone }}</a></li>
                    <li class="py-2.5 lg:py-1">Réponse aux demandes de devis sous 48 h</li>
                </ul>
            </div>

            <div class="order-2 lg:order-none">
                <h2 class="font-semibold text-white">Basés en Île-de-France</h2>
                <div class="mt-3 max-w-40 lg:max-w-56">
                    <IleDeFranceMap />
                </div>
                <p class="mt-3.5 flex items-start gap-2.5 font-semibold text-white">
                    <span aria-hidden="true" class="mt-2.5 block h-1 w-5 shrink-0 -skew-x-[35deg] bg-accent-500"></span>
                    Interventions dans toute l'Europe
                </p>
            </div>
        </div>
        <div class="border-t border-marine-800">
            <div class="mx-auto flex max-w-6xl flex-col gap-1 px-4 py-4 text-xs sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ new Date().getFullYear() }} MBK ISOLATION. Tous droits réservés.</p>
                <ul class="flex flex-wrap gap-x-5">
                    <li><Link href="/mentions-legales" :class="linkClass">Mentions légales</Link></li>
                    <li><Link href="/confidentialite" :class="linkClass">Politique de confidentialité</Link></li>
                    <li v-if="page.props.credit" class="py-2.5 lg:py-1">
                        Fait avec <span aria-hidden="true">❤️</span><span class="sr-only">amour</span> par
                        <a :href="page.props.credit.url" target="_blank" rel="noopener" class="rounded-sm underline underline-offset-2 transition-colors duration-150 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2 focus-visible:ring-offset-marine-950">{{ page.props.credit.nom }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </footer>
</template>
