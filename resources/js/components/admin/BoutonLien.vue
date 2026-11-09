<script setup>
import { Link } from '@inertiajs/vue3';

// Lien d'action de l'espace de gestion, au style du bouton principal du site.
defineProps({
    href: { type: String, required: true },
    variante: { type: String, default: 'principal' },
});
</script>

<template>
    <Link
        :href="href"
        class="inline-flex items-center justify-center rounded-sm px-4 py-2.5 font-semibold transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2"
        :class="variante === 'principal' ? 'bg-accent-600 text-white hover:bg-accent-700' : 'border border-marine-900 text-marine-900 hover:bg-marine-50'"
    ><slot /></Link>
</template>
