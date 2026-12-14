<script setup>
// Logo KM ISOLATION (fichiers vectoriels de public/images/marque, générés par scripts/brand-assets/logo.py).
// variant « light » = version négative (blanc + orange) pour fond marine ; « dark » = version couleur pour fond clair.
import { computed } from 'vue';

const props = defineProps({
    variant: {
        type: String,
        default: 'dark',
        validator: (v) => ['light', 'dark'].includes(v),
    },
    size: {
        type: String,
        default: 'md',
        validator: (v) => ['sm', 'md', 'lg'].includes(v),
    },
});

// Proportions du dessin : 457,5 × 158
const heights = { sm: 32, md: 40, lg: 64 };
const height = computed(() => heights[props.size]);
const width = computed(() => Math.round((height.value * 457.5) / 158));
const src = computed(() => `/images/marque/km-isolation-logo${props.variant === 'light' ? '-negatif' : ''}.svg?v=2`);
</script>

<template>
    <img :src="src" alt="KM ISOLATION" :width="width" :height="height" class="block shrink-0">
</template>
