<script setup>
import { ref } from 'vue';

// Illustration d'un service : deux tailles WebP (<image>-800.webp, <image>-1600.webp).
// Image absente ou en erreur : rien n'est affiché (le parent garde son rendu sans photo).
const props = defineProps({
    image: { type: String, default: null },
    // Largeur affichée, pour que le navigateur choisisse la bonne taille
    sizes: { type: String, default: '(min-width: 640px) 50vw, 100vw' },
    eager: { type: Boolean, default: false },
});

const failed = ref(false);
const src = (width) => `/${props.image}-${width}.webp`;
</script>

<template>
    <img
        v-if="image && !failed"
        :src="src(800)"
        :srcset="`${src(800)} 800w, ${src(1600)} 1600w`"
        :sizes="sizes"
        alt=""
        width="1600"
        height="900"
        :loading="eager ? 'eager' : 'lazy'"
        decoding="async"
        class="aspect-video w-full object-cover"
        @error="failed = true"
    >
</template>
