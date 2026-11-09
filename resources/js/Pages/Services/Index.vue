<script setup>
import PageBanner from '@/components/brand/PageBanner.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import ServiceCard from '@/components/showcase/ServiceCard.vue';

defineProps({
    services: { type: Array, required: true },
});
</script>

<template>
    <PublicLayout title="Nos services — MBK ISOLATION">
        <PageBanner title="Nos services" />
        <section class="mx-auto max-w-6xl px-4 py-16">
            <div class="grid gap-6 sm:grid-cols-2">
                <ServiceCard v-for="service in services" :key="service.id" :service="service" />
            </div>
        </section>
    </PublicLayout>
</template>
