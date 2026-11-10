<script setup>
import { Link } from '@inertiajs/vue3';
import ServiceImage from '@/components/showcase/ServiceImage.vue';

// Carte d'un service : photo marquée de la barre orange, titre, résumé, bénéfice (facultatif)
// et lien explicite. Sur téléphone : vignette à gauche, texte à droite, sans le bénéfice.
defineProps({
    service: { type: Object, required: true },
    gain: { type: String, default: null },
});
</script>

<template>
    <Link
        :href="`/services/${service.slug}`"
        class="group flex flex-col rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-4 max-sm:grid max-sm:grid-cols-[7rem_1fr] max-sm:gap-x-4"
    >
        <div class="relative overflow-hidden rounded-sm bg-marine-50 max-sm:row-span-3 max-sm:h-28">
            <ServiceImage :image="service.image" sizes="(min-width: 1024px) 25vw, (min-width: 640px) 50vw, 7rem" class="h-full transition-transform duration-300 group-hover:scale-[1.03]" />
            <span aria-hidden="true" class="absolute bottom-0 left-0 h-1.5 w-14 bg-accent-500 max-sm:h-1 max-sm:w-8"></span>
        </div>
        <h3 class="mt-4 font-display text-2xl font-bold italic text-marine-900 max-sm:mt-0 max-sm:text-xl">{{ service.title }}</h3>
        <p class="mt-1.5 text-neutre-600">{{ service.summary }}</p>
        <p v-if="gain" class="mt-2.5 text-sm text-marine-900 max-sm:hidden">
            <span class="font-semibold">Vous y gagnez :</span> {{ gain }}
        </p>
        <span class="mt-auto pt-3.5 font-semibold text-accent-700 underline underline-offset-4 transition-colors duration-150 group-hover:text-accent-800 max-sm:pt-1.5">En savoir plus</span>
    </Link>
</template>
