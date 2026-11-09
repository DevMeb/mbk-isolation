<script setup>
// Grand bandeau de l'accueil (le header se pose par-dessus en transparent).
// Photo d'illustration : Mykyta Martynenko / Unsplash (licence Unsplash), sous un voile marine
// d'au moins 75 % pour garder le texte lisible (contrastes mesurés, voir HomeHeroImageTest).
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <section class="coupe-diagonale relative overflow-hidden bg-marine-900 text-white md:min-h-[70vh]">
        <img
            src="/images/accueil/bandeau-1280.webp"
            srcset="/images/accueil/bandeau-1280.webp 1280w, /images/accueil/bandeau-2400.webp 2400w"
            sizes="100vw"
            alt=""
            fetchpriority="high"
            decoding="async"
            class="absolute inset-0 size-full object-cover"
        >
        <div aria-hidden="true" data-fond class="absolute inset-0 bg-linear-to-r from-marine-950/90 via-marine-950/80 to-marine-950/75"></div>
        <span
            aria-hidden="true"
            class="pointer-events-none absolute -right-10 top-20 h-4 w-40 -skew-x-[35deg] bg-accent-500 sm:-right-16 sm:top-20 sm:h-7 sm:w-96 md:top-24 lg:top-36"
        ></span>
        <span
            aria-hidden="true"
            class="pointer-events-none absolute -right-24 top-48 hidden h-2 w-112 -skew-x-[35deg] bg-accent-500/40 lg:block"
        ></span>
        <div class="relative mx-auto flex max-w-6xl flex-col justify-center px-4 pb-28 pt-32 md:min-h-[70vh] md:pb-36 md:pt-40">
            <h1 class="max-w-3xl font-display text-4xl font-extrabold italic leading-[1.05] sm:text-6xl">
                L'isolation de vos réseaux aérauliques en Île-de-France
            </h1>
            <p class="mt-6 max-w-2xl text-lg text-marine-200">
                Calorifuge, isolation acoustique et protection incendie des gaines de ventilation,
                pour l'industrie, les entrepôts, les écoles et les hôpitaux. En direct ou en sous-traitance
                pour les entreprises de génie climatique. Basés en Île-de-France, nous intervenons dans toute l'Europe.
            </p>
            <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-3">
                <Link
                    href="/devis"
                    class="inline-block rounded-sm bg-accent-600 px-7 py-3.5 text-lg font-semibold text-white transition-colors duration-150 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2 focus-visible:ring-offset-marine-900"
                >
                    Demander un devis
                </Link>
                <p class="font-semibold text-white">Réponse sous 48 h</p>
            </div>
        </div>
    </section>
</template>
