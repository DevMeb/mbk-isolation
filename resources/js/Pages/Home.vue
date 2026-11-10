<script setup>
import { Link } from '@inertiajs/vue3';
import HomeHero from '@/components/brand/HomeHero.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import ServiceCard from '@/components/showcase/ServiceCard.vue';
import CoupeGaine from '@/components/showcase/CoupeGaine.vue';
import ChantierCard from '@/components/showcase/ChantierCard.vue';
import CertificationBadge from '@/components/showcase/CertificationBadge.vue';

defineProps({
    services: { type: Array, required: true },
    chantiers: { type: Array, required: true },
    certifications: { type: Array, required: true },
    // Bénéfice de chaque service, par slug (config/showcase.php)
    gains: { type: Object, default: () => ({}) },
    // Déroulement d'une intervention : { titre, texte } (config/showcase.php)
    methode: { type: Array, default: () => [] },
});
</script>

<template>
    <PublicLayout>
        <HomeHero />

        <section v-if="services.length" class="mx-auto max-w-6xl px-4 py-16 md:py-20">
            <div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-3">
                <h2 class="font-display text-3xl font-bold italic text-marine-900 md:text-4xl">Nos services</h2>
                <p class="max-w-md text-neutre-600">
                    Pour l'industrie, les entrepôts, les écoles, les hôpitaux et les bureaux,
                    en Île-de-France et dans toute l'Europe.
                </p>
            </div>
            <div class="mt-9 grid gap-4 sm:grid-cols-2 sm:gap-x-6 sm:gap-y-10 lg:grid-cols-4">
                <ServiceCard v-for="service in services" :key="service.id" :service="service" :gain="gains[service.slug]" />
            </div>
        </section>

        <CoupeGaine />

        <section v-if="methode.length" class="bg-marine-900 text-white">
            <div class="mx-auto max-w-6xl px-4 py-16 md:py-20">
                <h2 class="font-display text-3xl font-bold italic md:text-4xl">Comment nous travaillons</h2>
                <ol class="mt-10 grid gap-6 md:grid-cols-4 md:gap-0">
                    <li v-for="(etape, i) in methode" :key="etape.titre" class="relative pl-16 md:pl-0 md:pr-7">
                        <span
                            aria-hidden="true"
                            class="absolute left-0 top-0 flex size-12 items-center justify-center rounded-sm bg-accent-500 font-display text-2xl font-extrabold italic text-marine-950 md:static"
                        >{{ i + 1 }}</span>
                        <span
                            v-if="i < methode.length - 1"
                            aria-hidden="true"
                            class="absolute left-15 right-3 top-6 hidden h-0.5 bg-marine-200/35 md:block"
                        ></span>
                        <h3 class="text-lg font-semibold md:mt-4">{{ etape.titre }}</h3>
                        <p class="mt-1.5 text-marine-200">{{ etape.texte }}</p>
                    </li>
                </ol>
                <Link
                    href="/devis"
                    class="mt-11 inline-block rounded-sm bg-accent-600 px-7 py-3.5 text-lg font-semibold text-white transition-colors duration-150 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2 focus-visible:ring-offset-marine-900"
                >
                    Demander un devis
                </Link>
            </div>
        </section>

        <section v-if="chantiers.length" class="bg-neutre-50">
            <div class="mx-auto max-w-6xl px-4 py-16">
            <h2 class="font-display text-3xl font-bold italic text-marine-900">Dernières réalisations</h2>
            <div class="mt-8 grid gap-6 sm:grid-cols-3">
                <ChantierCard v-for="chantier in chantiers" :key="chantier.id" :chantier="chantier" />
            </div>
            </div>
        </section>

        <section v-if="certifications.length" class="mx-auto max-w-6xl px-4 py-16">
            <h2 class="font-display text-3xl font-bold italic text-marine-900">Nos certifications</h2>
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
