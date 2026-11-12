<script setup>
import { computed, nextTick, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import PageBanner from '@/components/brand/PageBanner.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import UiInput from '@/components/ui/Input.vue';
import UiSelect from '@/components/ui/Select.vue';
import UiTextarea from '@/components/ui/Textarea.vue';
import UiButton from '@/components/ui/Button.vue';
import { useQuoteForm } from '@/composables/useQuoteForm';

const props = defineProps({
    services: { type: Array, required: true },
    // Service déjà choisi quand on arrive depuis la page d'un service
    serviceChoisi: { type: Number, default: null },
    // Jeton CSRF de l'envoi classique (avant le JavaScript)
    csrf: { type: String, default: '' },
});

const page = usePage();
const company = computed(() => page.props.company ?? {});
// Récapitulatif renvoyé par le serveur après l'envoi : remplace le formulaire
const demande = computed(() => page.props.flash?.demande ?? null);

const resume = ref(null);
const { form, submit } = useQuoteForm({
    serviceId: props.serviceChoisi,
    // Erreurs : le récapitulatif en haut du formulaire prend le focus (et la vue)
    onError: () => nextTick(() => resume.value?.focus()),
});

const erreurs = computed(() => Object.entries(form.errors).map(([champ, message]) => ({ champ, message })));

const clientTypes = [
    { value: 'particulier', label: 'Particulier' },
    { value: 'professionnel', label: 'Professionnel du BTP' },
    { value: 'industriel', label: 'Industriel / tertiaire' },
    { value: 'collectivite', label: 'Collectivité' },
];

const serviceOptions = computed(() => props.services.map((service) => ({ value: service.id, label: service.title })));

const etapes = [
    { titre: 'Nous étudions votre demande', texte: 'Nous revenons vers vous sous 48 h, par téléphone ou par e-mail.' },
    { titre: 'Nous précisons le chantier', texte: 'Nous vous rappelons pour préciser la surface, le type de gaines et les accès.' },
    { titre: 'Vous recevez votre devis', texte: 'Détaillé au m², prestation par prestation.' },
];
</script>

<template>
    <PublicLayout>
        <PageBanner title="Demander un devis" intro="Décrivez votre projet : nous vous répondons sous 48 h avec un devis détaillé au m²." />

        <section class="mx-auto grid max-w-6xl items-start gap-10 px-4 py-12 md:py-14 lg:grid-cols-[1.55fr_1fr] lg:gap-12">
            <!-- Après l'envoi : récapitulatif à la place du formulaire -->
            <div v-if="demande" role="status" class="rounded-sm border border-t-4 border-neutre-200 border-t-green-700 bg-white p-7">
                <h2 class="font-display text-3xl font-bold italic text-marine-900">Demande envoyée</h2>
                <p class="mt-3 text-neutre-700">Merci, {{ demande.nom }}. Nous revenons vers vous sous 48 h, par téléphone ou par e-mail.</p>
                <dl class="mt-5 grid gap-x-6 gap-y-2 text-[0.95rem] sm:grid-cols-[10rem_1fr]">
                    <template v-if="demande.service"><dt class="text-neutre-600">Service</dt><dd class="font-semibold text-marine-900">{{ demande.service }}</dd></template>
                    <dt class="text-neutre-600">Chantier</dt><dd class="font-semibold text-marine-900">{{ demande.chantier }}</dd>
                    <dt class="text-neutre-600">Nous vous contactons</dt><dd class="font-semibold text-marine-900">{{ demande.telephone }} · {{ demande.email }}</dd>
                </dl>
                <Link href="/" class="mt-6 inline-block rounded-sm font-semibold text-accent-700 underline underline-offset-4 hover:text-accent-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2">Retour à l'accueil</Link>
            </div>

            <!-- Validation par le site (messages en français), pas par le navigateur -->
            <!-- method/action/_token : envoi classique (POST, jamais les données dans l'adresse) si le
                 formulaire pré-rendu est validé avant le chargement du JavaScript -->
            <form v-else method="post" action="/devis" class="grid gap-8" novalidate @submit.prevent="submit">
                <input type="hidden" name="_token" :value="csrf">
                <div
                    v-if="erreurs.length"
                    ref="resume"
                    tabindex="-1"
                    role="alert"
                    class="rounded-sm border border-l-4 border-red-700 bg-red-50 px-4 py-3.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-700"
                >
                    <p class="font-semibold text-red-800">{{ erreurs.length === 1 ? '1 information à corriger' : `${erreurs.length} informations à corriger` }} avant l'envoi</p>
                    <ul class="mt-1.5 list-disc pl-5 text-[0.95rem] text-red-800">
                        <li v-for="e in erreurs" :key="e.champ"><a :href="`#champ-${e.champ}`" class="underline underline-offset-2">{{ e.message }}</a></li>
                    </ul>
                </div>

                <fieldset class="grid gap-5">
                    <legend class="mb-4 font-display text-2xl font-bold italic text-marine-900">Vous</legend>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <UiInput id="champ-name" v-model="form.name" name="name" autocomplete="name" label="Nom et prénom" :error="form.errors.name" required />
                        <UiInput id="champ-company" v-model="form.company" name="company" autocomplete="organization" label="Entreprise (facultatif)" :error="form.errors.company" />
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <UiInput id="champ-email" v-model="form.email" name="email" autocomplete="email" type="email" label="Adresse e-mail" :error="form.errors.email" required />
                        <UiInput id="champ-phone" v-model="form.phone" name="phone" autocomplete="tel" type="tel" label="Téléphone" :error="form.errors.phone" required />
                    </div>
                    <fieldset id="champ-client_type" tabindex="-1" class="focus:outline-none" :aria-describedby="form.errors.client_type ? 'erreur-client_type' : undefined">
                        <legend class="text-sm font-medium text-neutre-700">Vous êtes<span class="text-red-600" aria-hidden="true"> *</span></legend>
                        <div class="mt-2 flex flex-wrap gap-2.5">
                            <label v-for="type in clientTypes" :key="type.value" class="cursor-pointer">
                                <input v-model="form.client_type" type="radio" name="client_type" :value="type.value" class="peer sr-only">
                                <span
                                    class="inline-block rounded-sm border px-3.5 py-2 text-[0.95rem] font-semibold transition-colors duration-150 peer-focus-visible:ring-2 peer-focus-visible:ring-accent-600 peer-focus-visible:ring-offset-2 peer-checked:border-marine-900 peer-checked:bg-marine-900 peer-checked:text-white"
                                    :class="form.errors.client_type ? 'border-red-400 text-marine-900' : 'border-neutre-500 text-marine-900 hover:bg-neutre-50'"
                                >{{ type.label }}</span>
                            </label>
                        </div>
                        <p v-if="form.errors.client_type" id="erreur-client_type" class="mt-1 text-sm font-semibold text-red-700">{{ form.errors.client_type }}</p>
                    </fieldset>
                </fieldset>

                <fieldset class="grid gap-5">
                    <legend class="mb-4 font-display text-2xl font-bold italic text-marine-900">Votre projet</legend>
                    <UiSelect id="champ-service_id" v-model="form.service_id" name="service_id" label="Service concerné" :options="serviceOptions" :error="form.errors.service_id" required />
                    <UiInput
                        id="champ-location"
                        v-model="form.location"
                        name="location"
                        autocomplete="address-level2"
                        label="Ville ou code postal du chantier"
                        hint="Exemple : 92100 Boulogne-Billancourt"
                        :error="form.errors.location"
                        required
                    />
                    <UiTextarea
                        id="champ-message"
                        v-model="form.message"
                        name="message"
                        label="Décrivez votre besoin"
                        hint="Utile pour un devis précis : surface approximative, gaines rectangulaires ou circulaires, au sol ou en l'air, délais souhaités."
                        :error="form.errors.message"
                        required
                    />
                </fieldset>

                <!-- Champ piège anti-robots : hors écran, ignoré par les visiteurs et les lecteurs d'écran -->
                <div class="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true">
                    <label>Site web <input v-model="form.site_web" type="text" name="site_web" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="flex flex-wrap items-center gap-x-5 gap-y-3">
                    <UiButton type="submit" size="lg" :loading="form.processing">
                        {{ form.processing ? 'Envoi en cours…' : 'Envoyer ma demande' }}
                    </UiButton>
                    <p class="max-w-md text-sm text-neutre-600">Vos informations servent uniquement à répondre à votre demande. Elles sont conservées 12 mois.</p>
                </div>
            </form>

            <aside class="rounded-sm bg-marine-900 p-7 text-white lg:sticky lg:top-6" aria-labelledby="ensuite">
                <h2 id="ensuite" class="font-display text-2xl font-bold italic">Ce qui se passe ensuite</h2>
                <ol class="mt-5 grid gap-4">
                    <li v-for="(etape, i) in etapes" :key="etape.titre" class="grid grid-cols-[2.25rem_1fr] gap-3">
                        <span aria-hidden="true" class="flex size-9 items-center justify-center rounded-sm bg-accent-500 font-display text-lg font-extrabold italic text-marine-950">{{ i + 1 }}</span>
                        <div>
                            <h3 class="font-semibold">{{ etape.titre }}</h3>
                            <p class="mt-0.5 text-[0.95rem] text-marine-200">{{ etape.texte }}</p>
                        </div>
                    </li>
                </ol>
                <div v-if="company.phone || company.email" class="mt-6 border-t border-marine-200/25 pt-5">
                    <p class="text-[0.95rem] text-marine-200">Vous préférez nous appeler ?</p>
                    <a v-if="company.phone" :href="company.phone_href" class="mt-1 block rounded-sm text-lg font-semibold hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500">{{ company.phone }}</a>
                    <a v-if="company.email" :href="`mailto:${company.email}`" class="mt-1 block rounded-sm text-lg font-semibold hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500">{{ company.email }}</a>
                </div>
            </aside>
        </section>
    </PublicLayout>
</template>
