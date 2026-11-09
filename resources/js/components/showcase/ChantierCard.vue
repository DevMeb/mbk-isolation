<script setup>
import { ref } from 'vue';

defineProps({
    chantier: { type: Object, required: true },
});

const imageFailed = ref(false);
</script>

<template>
    <article class="overflow-hidden rounded-sm border border-neutre-200 bg-white">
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
            class="flex h-48 w-full items-center justify-center bg-marine-50 text-sm text-marine-700"
            aria-hidden="true"
        >Photo à venir</div>
        <div class="p-4">
            <h3 class="font-semibold text-marine-900">{{ chantier.title }}</h3>
            <p v-if="chantier.service" class="mt-1 text-sm text-neutre-600">{{ chantier.service.title }}</p>
        </div>
    </article>
</template>
