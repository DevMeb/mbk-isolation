<script setup>
import { Head } from '@inertiajs/vue3';
import Header from '@/components/layout/Header.vue';
import Footer from '@/components/layout/Footer.vue';

defineProps({
    title: { type: String, default: 'MBK ISOLATION — Calorifuge aéraulique' },
    description: {
        type: String,
        default: "MBK ISOLATION réalise l'isolation thermique, acoustique et la protection incendie de vos réseaux aérauliques, partout en France.",
    },
});
</script>

<template>
    <Head>
        <title>{{ title }}</title>
        <meta name="description" :content="description">
        <meta property="og:title" :content="title">
        <meta property="og:description" :content="description">
        <meta property="og:type" content="website">
    </Head>

    <div class="flex min-h-screen flex-col bg-white">
        <Header />
        <main class="flex-1">
            <slot />
        </main>
        <Footer />
    </div>
</template>
