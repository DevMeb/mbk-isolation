<script setup>
import { Link } from '@inertiajs/vue3';
import PublicLayout from '@/layouts/PublicLayout.vue';
</script>

<template>
    <PublicLayout title="Erreur serveur — MBK ISOLATION">
        <section class="mx-auto max-w-2xl px-4 py-24 text-center">
            <h1 class="text-3xl font-bold text-secondary-900 sm:text-4xl">Erreur serveur</h1>
            <p class="mt-4 text-secondary-600">
                Une erreur inattendue est survenue. Merci de réessayer dans quelques instants.
            </p>
            <Link href="/" class="mt-6 inline-block rounded-md bg-primary-600 px-4 py-2 text-white transition-colors duration-150 hover:bg-primary-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-600 focus-visible:ring-offset-2">
                Retour à l'accueil
            </Link>
        </section>
    </PublicLayout>
</template>
