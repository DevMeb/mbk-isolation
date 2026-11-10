<script setup>
// Bandeau marine des pages intérieures : barre orange de la charte au-dessus du titre (h1),
// introduction facultative, bas en coupe diagonale. Le slot accueille des actions.
defineProps({
    title: { type: String, required: true },
    intro: { type: String, default: null },
});
</script>

<template>
    <section class="coupe-diagonale relative overflow-hidden bg-marine-900 text-white">
        <div class="relative mx-auto max-w-6xl px-4 pb-20 pt-12 sm:pb-24 sm:pt-14">
            <span aria-hidden="true" class="mb-5 ml-1.5 block h-2 w-20 -skew-x-[35deg] bg-accent-500 sm:w-24"></span>
            <h1 class="max-w-3xl font-display text-3xl font-extrabold italic leading-tight sm:text-5xl">{{ title }}</h1>
            <p v-if="intro" class="mt-4 max-w-2xl text-lg text-marine-100">{{ intro }}</p>
            <slot />
        </div>
    </section>
</template>
