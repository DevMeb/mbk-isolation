<script setup>
import { ref } from 'vue';

defineProps({
    chantier: { type: Object, required: true },
});

const imageFailed = ref(false);
</script>

<template>
    <article class="overflow-hidden rounded-lg border border-secondary-200">
        <img
            v-if="chantier.cover_image && !imageFailed"
            :src="`/${chantier.cover_image}`"
            :alt="chantier.title"
            loading="lazy"
            class="h-48 w-full object-cover"
            @error="imageFailed = true"
        >
        <div
            v-else
            class="flex h-48 w-full items-center justify-center bg-secondary-100 text-sm text-secondary-500"
            aria-hidden="true"
        >Photo à venir</div>
        <div class="p-4">
            <h3 class="font-semibold text-secondary-900">{{ chantier.title }}</h3>
            <p v-if="chantier.service" class="mt-1 text-sm text-secondary-600">{{ chantier.service.title }}</p>
        </div>
    </article>
</template>
