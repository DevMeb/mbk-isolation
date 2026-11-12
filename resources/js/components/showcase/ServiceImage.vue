<script setup>
import { onMounted, ref } from 'vue';

// Illustration d'un service : deux tailles WebP (<image>-800.webp, <image>-1600.webp).
// Image absente ou en erreur : rien n'est affiché (le parent garde son rendu sans photo).
const props = defineProps({
    image: { type: String, default: null },
    // Largeur affichée, pour que le navigateur choisisse la bonne taille
    sizes: { type: String, default: '(min-width: 640px) 50vw, 100vw' },
    eager: { type: Boolean, default: false },
});

const failed = ref(false);
// Image rendue par le serveur (SSR) : son erreur de chargement peut survenir avant que Vue
// n'écoute @error. On la rattrape au montage pour afficher quand même le rendu de repli.
const img = ref(null);
onMounted(() => {
    if (img.value?.complete && img.value.naturalWidth === 0) failed.value = true;
});
const src = (width) => `/${props.image}-${width}.webp`;
</script>

<template>
    <img
        v-if="image && !failed"
        ref="img"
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
