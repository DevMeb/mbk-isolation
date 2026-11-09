<script setup>
import HomeHero from '@/components/brand/HomeHero.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import ServiceCard from '@/components/showcase/ServiceCard.vue';
import ChantierCard from '@/components/showcase/ChantierCard.vue';
import CertificationBadge from '@/components/showcase/CertificationBadge.vue';
import ServiceIcon from '@/components/brand/ServiceIcon.vue';

defineProps({
    services: { type: Array, required: true },
    chantiers: { type: Array, required: true },
    certifications: { type: Array, required: true },
    // Bénéfices des prestations (config/showcase.php) : { icone, titre, texte }
    gains: { type: Array, default: () => [] },
    // Matériaux réellement posés par MBK : { nom, usage } — vide = section masquée
    materiaux: { type: Array, default: () => [] },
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

        <section v-if="gains.length" class="border-b border-marine-800 bg-marine-900 text-white">
            <div class="mx-auto max-w-6xl px-4 py-16">
                <h2 class="font-display text-3xl font-bold italic">Ce que vous y gagnez</h2>
                <ul class="mt-10 grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
                    <li v-for="gain in gains" :key="gain.titre">
                        <span class="inline-flex size-12 items-center justify-center rounded-sm bg-marine-950 text-accent-500">
                            <ServiceIcon :name="gain.icone" class="size-6" />
                        </span>
                        <h3 class="mt-4 text-lg font-semibold">{{ gain.titre }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-marine-200">{{ gain.texte }}</p>
                    </li>
                </ul>
            </div>
        </section>

        <section v-if="materiaux.length" class="mx-auto max-w-6xl px-4 py-16">
            <h2 class="font-display text-3xl font-bold italic text-marine-900">Les matériaux que nous posons</h2>
            <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <li v-for="materiau in materiaux" :key="materiau.nom" class="rounded-sm border border-l-4 border-neutre-200 border-l-accent-500 bg-white p-6">
                    <h3 class="font-semibold text-marine-900">{{ materiau.nom }}</h3>
                    <p class="mt-2 text-sm text-neutre-600">{{ materiau.usage }}</p>
                </li>
            </ul>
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
