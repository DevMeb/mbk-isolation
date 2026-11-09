<script setup>
import PageBanner from '@/components/brand/PageBanner.vue';
import { Link } from '@inertiajs/vue3';
import PublicLayout from '@/layouts/PublicLayout.vue';
import ServiceImage from '@/components/showcase/ServiceImage.vue';

defineProps({
    service: { type: Object, required: true },
});
</script>

<template>
    <PublicLayout :title="`${service.title} — MBK ISOLATION`" :description="service.summary">
        <PageBanner :title="service.title" :intro="service.summary" />
        <figure v-if="service.image" class="mx-auto max-w-5xl px-4 pt-12">
            <div class="overflow-hidden rounded-sm bg-marine-50">
                <ServiceImage :image="service.image" sizes="(min-width: 1024px) 1024px, 100vw" eager />
            </div>
            <figcaption class="mt-2 text-xs text-neutre-600">
                Photo d'illustration<span v-if="service.image_credit"> — {{ service.image_credit }}</span>
            </figcaption>
        </figure>
        <section class="mx-auto max-w-3xl px-4 py-16">
            <p class="whitespace-pre-line text-lg leading-relaxed text-neutre-700">{{ service.description }}</p>
            <Link
                href="/devis"
                class="mt-10 inline-block rounded-sm bg-accent-600 px-5 py-2.5 font-semibold text-white transition-colors duration-150 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2"
            >
                Demander un devis pour ce service
            </Link>
        </section>
    </PublicLayout>
</template>
