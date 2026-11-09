<script setup>
import HomeHero from '@/components/brand/HomeHero.vue';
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
        <HomeHero />

        <section v-if="services.length" class="mx-auto max-w-6xl px-4 py-16">
            <h2 class="font-display text-3xl font-bold italic text-marine-900">Nos services</h2>
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <ServiceCard v-for="service in services" :key="service.id" :service="service" />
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
