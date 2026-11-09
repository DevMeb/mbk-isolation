<script setup>
import PageBanner from '@/components/brand/PageBanner.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import CertificationBadge from '@/components/showcase/CertificationBadge.vue';

defineProps({
    certifications: { type: Array, required: true },
});
</script>

<template>
    <PublicLayout title="Certifications & normes — MBK ISOLATION">
        <PageBanner title="Certifications & normes" />
        <section class="mx-auto max-w-6xl px-4 py-16">
            <div v-if="certifications.length" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <CertificationBadge
                    v-for="certification in certifications"
                    :key="certification.id"
                    :certification="certification"
                />
            </div>
            <p v-else class="text-neutre-600">Nos certifications seront bientôt présentées ici.</p>
        </section>
    </PublicLayout>
</template>
