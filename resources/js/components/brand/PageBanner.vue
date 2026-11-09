<script setup>
// Bandeau marine des pages intérieures : titre (h1) et introduction existants de la page,
// flèche orange en biais (décorative), bas en coupe diagonale.
defineProps({
    title: { type: String, required: true },
    intro: { type: String, default: null },
});
</script>

<template>
    <section class="coupe-diagonale relative overflow-hidden bg-marine-900 text-white">
        <span
            aria-hidden="true"
            class="pointer-events-none absolute -right-10 top-3 h-5 w-48 -skew-x-[35deg] bg-accent-500 sm:top-6 sm:w-64"
        ></span>
        <div class="relative mx-auto max-w-6xl px-4 pb-20 pt-14 sm:pb-24 sm:pt-16">
            <h1 class="max-w-3xl font-display text-3xl font-extrabold italic leading-tight sm:text-5xl">{{ title }}</h1>
            <p v-if="intro" class="mt-4 max-w-2xl text-lg text-marine-200">{{ intro }}</p>
            <slot />
        </div>
    </section>
</template>
