<script setup>
import { ref } from 'vue';

defineProps({
    certification: { type: Object, required: true },
});

const logoFailed = ref(false);
</script>

<template>
    <div class="flex flex-col items-center gap-3 rounded-lg border border-secondary-200 p-6 text-center">
        <img
            v-if="certification.logo && !logoFailed"
            :src="`/${certification.logo}`"
            alt=""
            loading="lazy"
            class="h-16 object-contain"
            @error="logoFailed = true"
        >
        <div
            v-else
            class="flex size-16 items-center justify-center rounded-full bg-secondary-100 text-xl font-semibold text-secondary-500"
            aria-hidden="true"
        >{{ certification.name.charAt(0) }}</div>
        <p class="font-semibold text-secondary-900">{{ certification.name }}</p>
        <p v-if="certification.issuing_body" class="text-sm text-secondary-600">{{ certification.issuing_body }}</p>
    </div>
</template>
