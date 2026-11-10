<script setup>
import { Link } from '@inertiajs/vue3';

// « Comment nous travaillons » : vraie séquence, donc numérotée (accueil et pages de service).
defineProps({
    etapes: { type: Array, required: true }, // { titre, texte } (config/showcase.php)
    devis: { type: String, default: '/devis' },
});
</script>

<template>
    <section class="bg-marine-900 text-white">
        <div class="mx-auto max-w-6xl px-4 py-16 md:py-20">
            <h2 class="font-display text-3xl font-bold italic md:text-4xl">Comment nous travaillons</h2>
            <ol class="mt-10 grid gap-6 md:grid-cols-4 md:gap-0">
                <li v-for="(etape, i) in etapes" :key="etape.titre" class="relative pl-16 md:pl-0 md:pr-7">
                    <span
                        aria-hidden="true"
                        class="absolute left-0 top-0 flex size-12 items-center justify-center rounded-sm bg-accent-500 font-display text-2xl font-extrabold italic text-marine-950 md:static"
                    >{{ i + 1 }}</span>
                    <span
                        v-if="i < etapes.length - 1"
                        aria-hidden="true"
                        class="absolute left-15 right-3 top-6 hidden h-0.5 bg-marine-200/35 md:block"
                    ></span>
                    <h3 class="text-lg font-semibold md:mt-4">{{ etape.titre }}</h3>
                    <p class="mt-1.5 text-marine-200">{{ etape.texte }}</p>
                </li>
            </ol>
            <Link
                :href="devis"
                class="mt-11 inline-block rounded-sm bg-accent-600 px-7 py-3.5 text-lg font-semibold text-white transition-colors duration-150 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2 focus-visible:ring-offset-marine-900"
            >
                Demander un devis
            </Link>
        </div>
    </section>
</template>
