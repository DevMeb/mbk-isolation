<script setup>
import { Link } from '@inertiajs/vue3';
import PublicLayout from '@/layouts/PublicLayout.vue';
import ServiceImage from '@/components/showcase/ServiceImage.vue';
import ServiceCard from '@/components/showcase/ServiceCard.vue';
import MethodeTravail from '@/components/showcase/MethodeTravail.vue';

const props = defineProps({
    service: { type: Object, required: true },
    gain: { type: String, default: null },
    inclus: { type: Array, default: () => [] },
    secteurs: { type: String, default: null },
    zone: { type: String, default: null },
    methode: { type: Array, default: () => [] },
    autres: { type: Array, default: () => [] },
});

// Le formulaire de devis arrive avec ce service déjà choisi
const devis = `/devis?service=${props.service.slug}`;
const bouton = 'inline-block rounded-sm bg-accent-600 font-semibold text-white transition-colors duration-150 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 focus-visible:ring-offset-2';
</script>

<template>
    <PublicLayout :title="`${service.title} — MBK ISOLATION`" :description="service.summary">
        <!-- Bandeau : texte et action d'abord, photo à côté (au-dessus sur téléphone) -->
        <section class="coupe-diagonale bg-marine-900 text-white">
            <div class="mx-auto grid max-w-6xl items-center gap-7 px-4 pb-24 pt-8 md:grid-cols-[1.1fr_1fr] md:gap-12 md:pb-28 md:pt-12">
                <div>
                    <nav aria-label="Fil d'Ariane" class="text-sm text-marine-200">
                        <Link href="/services" class="rounded-sm underline underline-offset-4 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500">Services</Link>
                        <span aria-hidden="true"> / </span><span aria-current="page">{{ service.title }}</span>
                    </nav>
                    <span aria-hidden="true" class="mb-5 ml-1.5 mt-5 block h-2 w-20 -skew-x-[35deg] bg-accent-500 sm:w-24"></span>
                    <h1 class="font-display text-4xl font-extrabold italic leading-tight sm:text-5xl">{{ service.title }}</h1>
                    <p class="mt-4 max-w-xl text-lg text-marine-100">{{ service.summary }}</p>
                    <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3">
                        <Link :href="devis" :class="[bouton, 'px-6 py-3 focus-visible:ring-offset-marine-900']">Demander un devis pour ce service</Link>
                        <p class="font-semibold">Réponse sous 48 h</p>
                    </div>
                </div>
                <figure v-if="service.image" class="max-md:-order-1">
                    <div class="relative overflow-hidden rounded-sm bg-marine-800">
                        <ServiceImage :image="service.image" sizes="(min-width: 768px) 560px, 100vw" eager class="md:aspect-4/3" />
                        <span aria-hidden="true" class="absolute bottom-0 left-0 h-1.5 w-18 bg-accent-500"></span>
                    </div>
                    <figcaption class="mt-2 text-xs text-marine-200">
                        Photo d'illustration<span v-if="service.image_credit"> — {{ service.image_credit }}</span>
                    </figcaption>
                </figure>
            </div>
        </section>

        <!-- Contenu et encadré d'action, sur le même alignement que le bandeau -->
        <section class="mx-auto grid max-w-6xl items-start gap-9 px-4 py-14 md:grid-cols-[1.5fr_1fr] md:gap-14 md:py-16">
            <div>
                <h2 class="font-display text-3xl font-bold italic text-marine-900">En pratique</h2>
                <p class="mt-4 max-w-2xl whitespace-pre-line text-lg leading-relaxed text-neutre-700">{{ service.description }}</p>
                <template v-if="inclus.length">
                    <h3 class="mt-9 font-display text-2xl font-bold italic text-marine-900">Ce que comprend la prestation</h3>
                    <ul class="mt-4 grid gap-x-6 gap-y-3 sm:grid-cols-2">
                        <li v-for="point in inclus" :key="point" class="flex items-start gap-3 text-neutre-800">
                            <span aria-hidden="true" class="mt-2.5 block h-1 w-4 shrink-0 -skew-x-[35deg] bg-accent-500"></span>
                            {{ point }}
                        </li>
                    </ul>
                </template>
            </div>
            <aside class="rounded-sm border border-t-4 border-neutre-200 border-t-marine-900 p-6 md:sticky md:top-6" aria-labelledby="projet-en-bref">
                <h2 id="projet-en-bref" class="font-display text-xl font-bold italic text-marine-900">Votre projet en bref</h2>
                <dl class="mt-4 grid gap-3.5">
                    <div v-if="gain"><dt class="text-sm text-neutre-600">Vous y gagnez</dt><dd class="font-semibold text-marine-900">{{ gain }}</dd></div>
                    <div v-if="secteurs"><dt class="text-sm text-neutre-600">Pour</dt><dd class="font-semibold text-marine-900">{{ secteurs }}</dd></div>
                    <div v-if="zone"><dt class="text-sm text-neutre-600">Où</dt><dd class="font-semibold text-marine-900">{{ zone }}</dd></div>
                </dl>
                <Link :href="devis" :class="[bouton, 'mt-6 block px-5 py-3 text-center']">Demander un devis</Link>
                <p class="mt-2.5 text-center text-sm text-neutre-600">Le service est déjà choisi dans le formulaire. Réponse sous 48 h.</p>
            </aside>
        </section>

        <MethodeTravail v-if="methode.length" :etapes="methode" :devis="devis" />

        <section v-if="autres.length" class="mx-auto max-w-6xl px-4 py-16 md:py-20">
            <h2 class="font-display text-3xl font-bold italic text-marine-900 md:text-4xl">Nos autres services</h2>
            <div class="mt-8 grid gap-4 sm:grid-cols-3 sm:gap-6">
                <ServiceCard v-for="autre in autres" :key="autre.id" :service="autre" />
            </div>
        </section>
    </PublicLayout>
</template>
