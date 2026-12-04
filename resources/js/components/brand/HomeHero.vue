<script setup>
// Grand bandeau de l'accueil (le header se pose par-dessus en transparent).
// Photo d'illustration : Mykyta Martynenko / Unsplash (licence Unsplash). Voile marine d'au moins
// 80 % sous le texte ; sur ordinateur il s'éclaircit à droite pour montrer les gaines (voir HomeHeroImageTest).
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
        <div aria-hidden="true" data-fond class="absolute inset-0 bg-marine-950/85 md:bg-transparent md:bg-linear-to-r md:from-marine-950/95 md:via-marine-950/85 md:via-70% md:to-marine-950/35"></div>
        <div aria-hidden="true" data-fond class="absolute inset-x-0 top-0 h-32 bg-linear-to-b from-marine-950/80 to-transparent"></div>
        <div class="relative mx-auto flex max-w-6xl flex-col justify-center px-4 pb-28 pt-32 md:min-h-[70vh] md:pb-36 md:pt-40">
            <span aria-hidden="true" class="mb-6 ml-1.5 block h-2 w-24 -skew-x-[35deg] bg-accent-500 sm:h-2.5 sm:w-32"></span>
            <h1 class="max-w-3xl font-display text-4xl font-extrabold italic leading-[1.05] sm:text-6xl">
                L'isolation de vos réseaux aérauliques en Île-de-France
            </h1>
            <p class="mt-6 max-w-xl text-lg text-marine-100">
                Calorifuge et isolation acoustique des gaines de ventilation, calorifuge des tuyauteries,
                en direct ou en sous-traitance.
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
