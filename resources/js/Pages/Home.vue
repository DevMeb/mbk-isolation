<script setup>
import HomeHero from '@/components/brand/HomeHero.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import ServiceCard from '@/components/showcase/ServiceCard.vue';
import CoupeGaine from '@/components/showcase/CoupeGaine.vue';
import MethodeTravail from '@/components/showcase/MethodeTravail.vue';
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

        <MethodeTravail v-if="methode.length" :etapes="methode" />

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
