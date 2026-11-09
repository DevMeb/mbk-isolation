<script setup>
import { computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import Header from '@/components/layout/Header.vue';
import Footer from '@/components/layout/Footer.vue';

const page = usePage();
// Sur l'accueil, le header se pose en transparent sur le grand bandeau marine
const overlayHeader = computed(() => page.component === 'Home');

defineProps({
    title: { type: String, default: 'MBK ISOLATION — Calorifuge aéraulique' },
    description: {
        type: String,
        default: "MBK ISOLATION réalise l'isolation thermique, acoustique et la protection incendie de vos réseaux aérauliques. Basés en Île-de-France, nous intervenons dans toute l'Europe.",
    },
});
</script>

<template>
    <Head>
        <title>{{ title }}</title>
        <meta head-key="description" name="description" :content="description">
        <meta head-key="og:title" property="og:title" :content="title">
        <meta head-key="og:description" property="og:description" :content="description">
        <meta head-key="og:type" property="og:type" content="website">
    </Head>

    <div class="flex min-h-screen flex-col bg-white">
        <a
            href="#contenu"
            class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-marine-900 focus:ring-2 focus:ring-accent-600"
        >Aller au contenu</a>
        <Header :overlay="overlayHeader" />
        <main id="contenu" class="flex-1">
            <slot />
        </main>
        <Footer />
    </div>
</template>
