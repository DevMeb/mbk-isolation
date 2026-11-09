<script setup>
import PageBanner from '@/components/brand/PageBanner.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import PortfolioFilter from '@/components/showcase/PortfolioFilter.vue';
import ChantierCard from '@/components/showcase/ChantierCard.vue';

defineProps({
    chantiers: { type: Array, required: true },
    services: { type: Array, required: true },
    filters: { type: Object, required: true },
});
</script>

<template>
    <PublicLayout title="Nos réalisations — MBK ISOLATION">
        <PageBanner title="Nos réalisations" />
        <section class="mx-auto max-w-6xl px-4 py-12">
            <div>
                <PortfolioFilter :services="services" :filters="filters" />
            </div>

            <div v-if="chantiers.length" class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <ChantierCard v-for="chantier in chantiers" :key="chantier.id" :chantier="chantier" />
            </div>
            <p v-else class="mt-8 text-neutre-600">
                Aucune réalisation ne correspond à ces filtres pour le moment.
            </p>
        </section>
    </PublicLayout>
</template>
