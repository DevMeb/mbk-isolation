<script setup>
import { Link } from '@inertiajs/vue3';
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
        <section class="bg-secondary-50 px-4 py-24 text-center">
            <h1 class="text-3xl font-bold text-secondary-900 sm:text-4xl">
                L'isolation de vos réseaux aérauliques, partout en France
            </h1>
            <p class="mx-auto mt-4 max-w-2xl text-secondary-600">
                MBK ISOLATION réalise le calorifuge thermique, l'isolation acoustique et la
                protection incendie de vos gaines de ventilation, pour les professionnels,
                industriels, collectivités et particuliers.
            </p>
            <Link
                href="/devis"
                class="mt-8 inline-block rounded-md bg-primary-600 px-6 py-3 font-medium text-white transition-colors duration-150 hover:bg-primary-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-600 focus-visible:ring-offset-2"
            >
                Demander un devis
            </Link>
        </section>

        <section v-if="services.length" class="mx-auto max-w-6xl px-4 py-16">
            <h2 class="text-2xl font-bold text-secondary-900">Nos services</h2>
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <ServiceCard v-for="service in services" :key="service.id" :service="service" />
            </div>
        </section>

        <section v-if="chantiers.length" class="mx-auto max-w-6xl px-4 py-16">
            <h2 class="text-2xl font-bold text-secondary-900">Dernières réalisations</h2>
            <div class="mt-8 grid gap-6 sm:grid-cols-3">
                <ChantierCard v-for="chantier in chantiers" :key="chantier.id" :chantier="chantier" />
            </div>
        </section>

        <section v-if="certifications.length" class="mx-auto max-w-6xl px-4 py-16">
            <h2 class="text-2xl font-bold text-secondary-900">Nos certifications</h2>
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
