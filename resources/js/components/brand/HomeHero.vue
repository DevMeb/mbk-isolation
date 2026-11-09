<script setup>
// Grand bandeau de l'accueil (le header se pose par-dessus en transparent).
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <section class="coupe-diagonale relative overflow-hidden bg-marine-900 text-white md:min-h-[70vh]">
        <span
            aria-hidden="true"
            class="pointer-events-none absolute -right-10 top-20 h-4 w-40 -skew-x-[35deg] bg-accent-500 sm:-right-16 sm:top-28 sm:h-7 sm:w-96 md:top-36"
        ></span>
        <span
            aria-hidden="true"
            class="pointer-events-none absolute -right-24 top-40 hidden h-2 w-72 -skew-x-[35deg] bg-accent-500/40 sm:block sm:w-[28rem] md:top-48"
        ></span>
        <div class="relative mx-auto flex max-w-6xl flex-col justify-center px-4 pb-28 pt-32 md:min-h-[70vh] md:pb-36 md:pt-40">
            <h1 class="max-w-3xl font-display text-4xl font-extrabold italic leading-[1.05] sm:text-6xl">
                L'isolation de vos réseaux aérauliques, partout en France
            </h1>
            <p class="mt-6 max-w-2xl text-lg text-marine-200">
                MBK ISOLATION réalise le calorifuge thermique, l'isolation acoustique et la
                protection incendie de vos gaines de ventilation, pour les professionnels,
                industriels, collectivités et particuliers.
            </p>
            <div class="mt-10">
                <Link
                    href="/devis"
                    class="inline-block rounded-sm bg-accent-600 px-7 py-3.5 text-lg font-semibold text-white transition-colors duration-150 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2 focus-visible:ring-offset-marine-900"
                >
                    Demander un devis
                </Link>
            </div>
        </div>
    </section>
</template>
