<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from 'vue';

// Carrousel de photos : défilement natif (doigt, molette, clavier) calé sur chaque photo,
// flèches et compteur sur ordinateur, agrandissement au clic (flèches, Échap, focus rendu).
// Pas de défilement automatique. Chaque photo porte son crédit (auteur, licence, liens).
const props = defineProps({
    // { image: 'images/…' (sans suffixe), titre, detail, credit: { auteur, licence, source, lien_licence } }
    photos: { type: Array, required: true },
    // Nom accessible de la piste (ex. « Photos d'illustration de réseaux calorifugés »)
    libelle: { type: String, required: true },
});

const piste = ref(null);
const position = ref(0);
const auDebut = ref(true);
const aLaFin = ref(false);
const src = (photo, largeur) => `/${photo.image}-${largeur}.webp`;

function pas() {
    const vignette = piste.value?.querySelector('[data-vignette]');
    return vignette ? vignette.getBoundingClientRect().width + 20 : 1;
}
function majPosition() {
    const el = piste.value;
    if (!el) return;
    position.value = Math.min(Math.round(el.scrollLeft / pas()), props.photos.length - 1);
    auDebut.value = el.scrollLeft < 4;
    aLaFin.value = el.scrollLeft + el.clientWidth >= el.scrollWidth - 4;
}
const defiler = (sens) => piste.value?.scrollBy({ left: sens * pas() });

// Agrandissement
const ouverte = ref(null);
const fermer = ref(null);
let dernierFocus = null;
const photoOuverte = computed(() => (ouverte.value === null ? null : props.photos[ouverte.value]));
function ouvrir(i) {
    dernierFocus = document.activeElement;
    ouverte.value = i;
    nextTick(() => fermer.value?.focus());
}
function refermer() {
    ouverte.value = null;
    dernierFocus?.focus();
}
const voisine = (sens) => (ouverte.value = (ouverte.value + sens + props.photos.length) % props.photos.length);
function clavier(e) {
    if (ouverte.value === null) return;
    if (e.key === 'Escape') refermer();
    if (e.key === 'ArrowLeft') voisine(-1);
    if (e.key === 'ArrowRight') voisine(1);
}
onMounted(() => {
    document.addEventListener('keydown', clavier);
    majPosition();
});
onBeforeUnmount(() => document.removeEventListener('keydown', clavier));

const fleche = 'flex size-11 items-center justify-center rounded-sm border-[1.5px] text-xl leading-none transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2 disabled:cursor-default disabled:opacity-35';
</script>

<template>
    <div>
        <div class="flex items-center justify-end gap-3 max-md:hidden">
            <button type="button" :class="[fleche, 'border-marine-900 bg-white text-marine-900 hover:bg-marine-50']" :disabled="auDebut" aria-label="Photos précédentes" @click="defiler(-1)">‹</button>
            <span class="min-w-14 text-center font-semibold tabular-nums text-neutre-600" aria-live="polite">{{ position + 1 }} / {{ photos.length }}</span>
            <button type="button" :class="[fleche, 'border-marine-900 bg-white text-marine-900 hover:bg-marine-50']" :disabled="aLaFin" aria-label="Photos suivantes" @click="defiler(1)">›</button>
        </div>

        <ul
            ref="piste"
            class="mt-5 flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-smooth pb-1.5 [scrollbar-width:none] motion-reduce:scroll-auto [&::-webkit-scrollbar]:hidden"
            tabindex="0"
            :aria-label="libelle"
            @scroll.passive="majPosition"
        >
            <li v-for="(photo, i) in photos" :key="photo.image" data-vignette class="shrink-0 basis-[84%] snap-start sm:basis-[calc((100%-1.25rem)/2)] lg:basis-[calc((100%-2.5rem)/3)]">
                <button
                    type="button"
                    class="group block w-full cursor-zoom-in rounded-sm text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2"
                    :aria-label="`Agrandir la photo : ${photo.titre}`"
                    @click="ouvrir(i)"
                >
                    <span class="relative block aspect-4/3 overflow-hidden rounded-sm bg-marine-50">
                        <img :src="src(photo, 800)" :srcset="`${src(photo, 800)} 800w, ${src(photo, 1600)} 1600w`" sizes="(min-width: 1024px) 370px, (min-width: 640px) 50vw, 84vw" alt="" loading="lazy" decoding="async" width="800" height="600" class="size-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                        <span aria-hidden="true" class="absolute bottom-0 left-0 h-1.5 w-14 bg-accent-500"></span>
                    </span>
                    <span class="mt-3 block font-semibold text-marine-900">{{ photo.titre }}</span>
                    <span class="mt-0.5 block text-sm text-neutre-600">{{ photo.detail }}</span>
                </button>
                <p class="mt-1.5 text-xs text-neutre-600">
                    Photo : <a :href="photo.credit.source" target="_blank" rel="noopener" class="underline underline-offset-2 hover:text-marine-900">{{ photo.credit.auteur }}</a>,
                    <a :href="photo.credit.lien_licence" target="_blank" rel="noopener" class="underline underline-offset-2 hover:text-marine-900">{{ photo.credit.licence }}</a>
                </p>
            </li>
        </ul>

        <!-- Agrandissement -->
        <div
            v-if="photoOuverte"
            class="fixed inset-0 z-50 flex items-center justify-center bg-marine-950/95 p-3 sm:p-6"
            role="dialog"
            aria-modal="true"
            :aria-label="`Photo agrandie : ${photoOuverte.titre}`"
            @click.self="refermer"
        >
            <button ref="fermer" type="button" :class="[fleche, 'absolute right-4 top-4 border-white/70 text-white hover:bg-white/10']" aria-label="Fermer" @click="refermer">
                <svg viewBox="0 0 24 24" aria-hidden="true" class="size-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
            </button>
            <button type="button" :class="[fleche, 'absolute bottom-4 left-4 border-white/70 text-white hover:bg-white/10 sm:bottom-auto sm:top-1/2 sm:-translate-y-1/2']" aria-label="Photo précédente" @click="voisine(-1)">‹</button>
            <figure class="w-full max-w-5xl">
                <img :src="src(photoOuverte, 1600)" :alt="photoOuverte.titre" class="max-h-[78vh] w-full rounded-sm object-contain">
                <figcaption class="mt-3 flex flex-wrap justify-between gap-x-6 gap-y-1 text-white">
                    <span><span class="font-semibold">{{ photoOuverte.titre }}</span> — {{ photoOuverte.detail }}</span>
                    <span class="text-sm text-marine-200">
                        Photo : <a :href="photoOuverte.credit.source" target="_blank" rel="noopener" class="underline underline-offset-2">{{ photoOuverte.credit.auteur }}</a>,
                        <a :href="photoOuverte.credit.lien_licence" target="_blank" rel="noopener" class="underline underline-offset-2">{{ photoOuverte.credit.licence }}</a>
                        · {{ ouverte + 1 }} / {{ photos.length }}
                    </span>
                </figcaption>
            </figure>
            <button type="button" :class="[fleche, 'absolute bottom-4 right-4 border-white/70 text-white hover:bg-white/10 sm:bottom-auto sm:top-1/2 sm:-translate-y-1/2']" aria-label="Photo suivante" @click="voisine(1)">›</button>
        </div>
    </div>
</template>
