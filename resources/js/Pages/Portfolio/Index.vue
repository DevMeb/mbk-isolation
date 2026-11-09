<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import PageBanner from '@/components/brand/PageBanner.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import PortfolioFilter from '@/components/showcase/PortfolioFilter.vue';
import ChantierCard from '@/components/showcase/ChantierCard.vue';

const page = usePage();

defineProps({
    chantiers: { type: Array, required: true },
    services: { type: Array, required: true },
    filters: { type: Object, required: true },
});
</script>

<template>
    <PublicLayout title="Nos réalisations — MBK ISOLATION">
        <PageBanner title="Nos réalisations" />
        <!-- Aucun chantier publié pour l'instant : message honnête plutôt qu'une page vide ou des exemples -->
        <section v-if="!page.props.hasRealisations" class="mx-auto max-w-3xl px-4 py-16">
            <h2 class="text-xl font-semibold text-marine-900">Nos chantiers arrivent bientôt en ligne</h2>
            <p class="mt-3 text-neutre-700">
                Nous préparons la présentation de nos réalisations. En attendant, nous pouvons vous transmettre
                des références de chantiers comparables au vôtre : il suffit de nous en faire la demande.
            </p>
            <Link
                href="/devis"
                class="mt-8 inline-block rounded-sm bg-accent-600 px-5 py-2.5 font-semibold text-white transition-colors duration-150 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2"
            >
                Nous contacter
            </Link>
        </section>
        <section v-else class="mx-auto max-w-6xl px-4 py-12">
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
