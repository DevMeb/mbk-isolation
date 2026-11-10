<script setup>
import { Link } from '@inertiajs/vue3';
import PageBanner from '@/components/brand/PageBanner.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import ServiceImage from '@/components/showcase/ServiceImage.vue';

defineProps({
    services: { type: Array, required: true },
    // Bénéfice de chaque service, par slug (config/showcase.php)
    gains: { type: Object, default: () => ({}) },
});

const focus = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2';
</script>

<template>
    <PublicLayout title="Nos services — MBK ISOLATION">
        <PageBanner
            title="Nos services"
            intro="Calorifuge, acoustique, protection incendie et rénovation des gaines de ventilation, pour l'industrie, les entrepôts, les écoles, les hôpitaux et les bureaux."
        />

        <!-- Un service par ligne, photo et texte en alternance -->
        <section class="mx-auto grid max-w-6xl gap-12 px-4 py-14 md:gap-16 md:py-16">
            <article
                v-for="(service, i) in services"
                :key="service.id"
                class="grid items-center gap-5 md:grid-cols-2 md:gap-14"
            >
                <div class="relative overflow-hidden rounded-sm bg-marine-50" :class="i % 2 === 1 ? 'md:order-2' : ''">
                    <ServiceImage :image="service.image" sizes="(min-width: 768px) 560px, 100vw" class="md:aspect-16/10" />
                    <span aria-hidden="true" class="absolute bottom-0 left-0 h-1.5 w-16 bg-accent-500"></span>
                </div>
                <div>
                    <h2 class="font-display text-3xl font-bold italic text-marine-900">{{ service.title }}</h2>
                    <p class="mt-3 max-w-lg text-lg text-neutre-700">{{ service.summary }}</p>
                    <p v-if="gains[service.slug]" class="mt-3 text-marine-900">
                        <span class="font-semibold">Vous y gagnez :</span> {{ gains[service.slug] }}
                    </p>
                    <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-3">
                        <Link :href="`/services/${service.slug}`" :class="['rounded-sm font-semibold text-accent-700 underline underline-offset-4 hover:text-accent-800', focus]">
                            En savoir plus<span class="sr-only"> sur {{ service.title }}</span>
                        </Link>
                        <Link :href="`/devis?service=${service.slug}`" :class="['rounded-sm border-[1.5px] border-marine-900 px-4 py-2 font-semibold text-marine-900 transition-colors duration-150 hover:bg-marine-50', focus]">
                            Demander un devis<span class="sr-only"> pour {{ service.title }}</span>
                        </Link>
                    </div>
                </div>
            </article>
        </section>

        <section class="bg-neutre-100">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-6 px-4 py-14">
                <div>
                    <h2 class="font-display text-3xl font-bold italic text-marine-900">Un réseau à isoler ?</h2>
                    <p class="mt-2.5 max-w-xl text-neutre-600">Décrivez votre projet : surface, type de gaines, adresse du chantier. Nous vous répondons sous 48 h.</p>
                </div>
                <Link href="/devis" :class="['inline-block rounded-sm bg-accent-600 px-7 py-3.5 text-lg font-semibold text-white transition-colors duration-150 hover:bg-accent-700', focus]">
                    Demander un devis
                </Link>
            </div>
        </section>
    </PublicLayout>
</template>
