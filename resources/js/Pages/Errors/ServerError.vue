<script setup>
import PageBanner from '@/components/brand/PageBanner.vue';
import { Link } from '@inertiajs/vue3';
import PublicLayout from '@/layouts/PublicLayout.vue';
</script>

<template>
    <PublicLayout title="Erreur serveur — MBK ISOLATION">
        <PageBanner title="Erreur serveur" intro="Une erreur inattendue est survenue. Merci de réessayer dans quelques instants.">
            <Link href="/" class="mt-8 inline-block rounded-sm bg-accent-600 px-5 py-2.5 font-semibold text-white transition-colors duration-150 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2 focus-visible:ring-offset-marine-900">
                Retour à l'accueil
            </Link>
        </PageBanner>
    </PublicLayout>
</template>
