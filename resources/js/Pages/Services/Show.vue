<script setup>
import { Link } from '@inertiajs/vue3';
import PublicLayout from '@/layouts/PublicLayout.vue';

defineProps({
    service: { type: Object, required: true },
});
</script>

<template>
    <PublicLayout :title="`${service.title} — MBK ISOLATION`" :description="service.summary">
        <section class="mx-auto max-w-3xl px-4 py-16">
            <h1 class="text-3xl font-bold text-secondary-900">{{ service.title }}</h1>
            <p class="mt-6 whitespace-pre-line text-secondary-700">{{ service.description }}</p>
            <Link
                href="/devis"
                class="mt-8 inline-block rounded-md bg-primary-600 px-4 py-2 text-white transition-colors duration-150 hover:bg-primary-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-600 focus-visible:ring-offset-2"
            >
                Demander un devis pour ce service
            </Link>
        </section>
    </PublicLayout>
</template>
