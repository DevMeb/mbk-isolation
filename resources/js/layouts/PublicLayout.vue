<script setup>
import { computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import Header from '@/components/layout/Header.vue';
import Footer from '@/components/layout/Footer.vue';

const page = usePage();
// Sur l'accueil, le header se pose en transparent sur le grand bandeau marine
const overlayHeader = computed(() => page.component === 'Home');

// Titre et description viennent du serveur (prop partagée `meta`, source : app/Seo/Pages.php),
// rendus aussi dans le Blade. `title` ne sert qu'aux pages d'erreur, hors registre.
const props = defineProps({
    title: { type: String, default: '' },
});
const meta = computed(() => page.props.meta ?? {});
const fullTitle = computed(() => props.title || meta.value.title || 'MBK ISOLATION');
const fullDescription = computed(() => meta.value.description ?? '');
</script>

<template>
    <Head>
        <title>{{ fullTitle }}</title>
        <link v-if="meta.url" head-key="canonical" rel="canonical" :href="meta.url">
        <meta head-key="description" name="description" :content="fullDescription">
        <meta head-key="og:title" property="og:title" :content="fullTitle">
        <meta head-key="og:description" property="og:description" :content="fullDescription">
        <meta v-if="meta.url" head-key="og:url" property="og:url" :content="meta.url">
        <meta head-key="og:type" property="og:type" content="website">
        <meta head-key="twitter:title" name="twitter:title" :content="fullTitle">
        <meta head-key="twitter:description" name="twitter:description" :content="fullDescription">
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
