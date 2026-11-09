<script setup>
// Logo provisoire MBK ISOLATION (wordmark) en attendant le fichier d'origine :
// « MBK » italique extra-gras, parallélogramme orange évoquant la flèche du K,
// « ISOLATION » espacé dessous. Un seul fichier à remplacer le moment venu.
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

const heights = { sm: 28, md: 40, lg: 64 };
const height = computed(() => heights[props.size]);
const ink = computed(() => (props.variant === 'light' ? '#FFFFFF' : '#001E36'));
</script>

<template>
    <svg
        role="img"
        aria-label="MBK ISOLATION"
        viewBox="0 0 150 64"
        :height="height"
        :width="Math.round(height * 150 / 64)"
        class="block shrink-0"
    >
        <text
            x="2"
            y="40"
            :fill="ink"
            font-family="'Barlow Semi Condensed', 'Barlow', sans-serif"
            font-style="italic"
            font-weight="800"
            font-size="46"
            textLength="104"
            lengthAdjust="spacingAndGlyphs"
        >MBK</text>
        <polygon points="114,6 146,6 128,18 96,18" fill="#E8650A" />
        <text
            x="4"
            y="60"
            :fill="ink"
            font-family="'Barlow', sans-serif"
            font-weight="600"
            font-size="13"
            textLength="138"
            lengthAdjust="spacing"
        >ISOLATION</text>
    </svg>
</template>
