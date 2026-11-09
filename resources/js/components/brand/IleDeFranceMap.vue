<script setup>
// Zone d'intervention de MBK : les 8 départements d'Île-de-France, Paris mis en avant.
// Tracés simplifiés depuis IGN Admin Express (licence ouverte Etalab) via france-geojson.
// Carte dessinée dans la page : aucune requête vers un service de cartes tiers (RGPD).
import carte from '@/data/ile-de-france.json';

const [px, py] = carte.paris;
</script>

<template>
    <svg
        :viewBox="carte.viewBox"
        role="img"
        aria-labelledby="carte-idf-titre"
        class="h-auto w-full"
    >
        <title id="carte-idf-titre">Carte de l'Île-de-France : MBK ISOLATION intervient à Paris et dans les 7 autres départements de la région</title>
        <path
            v-for="dep in carte.departements"
            :key="dep.code"
            :d="dep.d"
            :class="dep.code === '75' ? 'fill-accent-500' : 'fill-marine-800'"
            class="stroke-marine-600"
            stroke-width="1"
            stroke-linejoin="round"
        />
        <g aria-hidden="true">
            <circle :cx="px" :cy="py" r="13" class="fill-accent-500/25" />
            <circle :cx="px" :cy="py" r="4" class="fill-white" />
            <text :x="px + 16" :y="py - 12" class="fill-white text-[15px] font-semibold">Paris</text>
        </g>
    </svg>
</template>
