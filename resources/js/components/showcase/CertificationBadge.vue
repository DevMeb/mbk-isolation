<script setup>
import { ref } from 'vue';
import ServiceIcon from '@/components/brand/ServiceIcon.vue';

defineProps({
    certification: { type: Object, required: true },
});

const logoFailed = ref(false);
</script>

<template>
    <div class="flex flex-col items-center gap-3 rounded-sm border border-neutre-200 bg-white p-6 text-center">
        <img
            v-if="certification.logo && !logoFailed"
            :src="`/${certification.logo}`"
            alt=""
            loading="lazy"
            class="h-16 object-contain"
            @error="logoFailed = true"
        >
        <span v-else class="inline-flex size-16 items-center justify-center rounded-sm bg-marine-900 text-accent-500">
            <ServiceIcon name="certification" class="size-8" />
        </span>
        <p class="font-semibold text-marine-900">{{ certification.name }}</p>
        <p v-if="certification.issuing_body" class="text-sm text-neutre-600">{{ certification.issuing_body }}</p>
    </div>
</template>
