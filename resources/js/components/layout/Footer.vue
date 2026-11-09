<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import Logo from '@/components/brand/Logo.vue';
import IleDeFranceMap from '@/components/brand/IleDeFranceMap.vue';

const page = usePage();
const company = computed(() => page.props.company ?? {});
const phoneHref = computed(() => `tel:${(company.value.phone ?? '').replace(/[^\d+]/g, '')}`);

const linkClass = 'rounded-sm underline-offset-2 transition-colors duration-150 hover:text-white hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2 focus-visible:ring-offset-marine-950';

const allLinks = [
    { href: '/services', label: 'Services' },
    { href: '/realisations', label: 'Réalisations' },
    { href: '/certifications', label: 'Certifications' },
    { href: '/devis', label: 'Demander un devis' },
];
// « Réalisations » et « Certifications » masqués tant qu'il n'y a rien de réel à montrer
const links = computed(() => allLinks.filter((link) => (link.href !== '/realisations' || page.props.hasRealisations)
    && (link.href !== '/certifications' || page.props.hasCertifications)));

const departements = ['Paris (75)', 'Seine-et-Marne (77)', 'Yvelines (78)', 'Essonne (91)', 'Hauts-de-Seine (92)', 'Seine-Saint-Denis (93)', 'Val-de-Marne (94)', "Val-d'Oise (95)"];
</script>

<template>
    <footer class="bg-marine-950 text-sm text-marine-200">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-14 md:grid-cols-2 lg:grid-cols-[1.2fr_0.8fr_1fr_1.3fr]">
            <div>
                <Logo variant="light" size="md" />
                <p class="mt-4 max-w-xs leading-relaxed">
                    Calorifuge, isolation acoustique et protection incendie des gaines de ventilation, en direct ou en sous-traitance pour les entreprises de génie climatique.
                </p>
                <Link
                    href="/devis"
                    class="mt-6 inline-block rounded-sm bg-accent-600 px-5 py-2.5 font-semibold text-white transition-colors duration-150 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2 focus-visible:ring-offset-marine-950"
                >
                    Demander un devis
                </Link>
            </div>

            <nav aria-labelledby="pied-navigation">
                <h2 id="pied-navigation" class="font-semibold text-white">Navigation</h2>
                <ul class="mt-4 space-y-2">
                    <li><Link href="/" :class="linkClass">Accueil</Link></li>
                    <li v-for="link in links" :key="link.href">
                        <Link :href="link.href" :class="linkClass">{{ link.label }}</Link>
                    </li>
                </ul>
            </nav>

            <div>
                <h2 class="font-semibold text-white">Contact</h2>
                <ul class="mt-4 space-y-2">
                    <li v-if="company.email"><a :href="`mailto:${company.email}`" :class="linkClass">{{ company.email }}</a></li>
                    <li v-if="company.phone"><a :href="phoneHref" :class="linkClass">{{ company.phone }}</a></li>
                    <li>Réponse aux demandes de devis sous 48 h</li>
                </ul>
            </div>

            <div>
                <h2 class="font-semibold text-white">Basés en Île-de-France</h2>
                <div class="mt-4 max-w-xs">
                    <IleDeFranceMap />
                </div>
                <p class="mt-3 text-xs leading-relaxed text-marine-200">{{ departements.join(' · ') }}</p>
                <p class="mt-2 text-xs font-semibold text-white">Interventions dans toute l'Europe.</p>
            </div>
        </div>
        <div class="border-t border-marine-800">
            <div class="mx-auto flex max-w-6xl flex-col gap-1 px-4 py-4 text-xs sm:flex-row sm:justify-between">
                <p>&copy; {{ new Date().getFullYear() }} MBK ISOLATION. Tous droits réservés.</p>
                <p>Carte : IGN Admin Express, licence ouverte Etalab.</p>
            </div>
        </div>
    </footer>
</template>
