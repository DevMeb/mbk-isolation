<script setup>
import { computed, watch } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import Button from '@/components/ui/Button.vue';
import Input from '@/components/ui/Input.vue';
import Select from '@/components/ui/Select.vue';
import Textarea from '@/components/ui/Textarea.vue';
import { euros, saisieEuros, totalLigneCentimes } from '@/utils/montants';

const props = defineProps({
    devis: { type: Object, default: null },
    clients: { type: Array, required: true },
    catalogue: { type: Array, required: true },
    defauts: { type: Object, required: true },
});

const form = useForm({
    client_id: props.devis?.client_id ?? '',
    chantier_adresse: props.devis?.chantier_adresse ?? '',
    chantier_code_postal: props.devis?.chantier_code_postal ?? '',
    chantier_ville: props.devis?.chantier_ville ?? '',
    regime_tva: props.devis?.regime_tva ?? 'taux_20',
    acompte_pourcentage: String(props.devis?.acompte_pourcentage ?? props.defauts.acompte_pourcentage),
    notes_internes: props.devis?.notes_internes ?? '',
    lignes: (props.devis?.lignes ?? []).map((l) => ({
        designation: l.designation, description: l.description ?? '', quantite: String(l.quantite).replace('.', ','),
        unite: l.unite, prix_unitaire: saisieEuros(l.prix_unitaire_centimes),
    })),
});

const regimes = [
    { value: 'taux_20', label: 'TVA 20 %' },
    { value: 'taux_10', label: 'TVA 10 %' },
    { value: 'autoliquidation', label: 'Autoliquidation (sous-traitance)' },
];
const optionsClients = computed(() => props.clients.map((c) => ({ value: c.id, label: c.nom })));

// Nouveau devis : le régime suit le type du client choisi (modifiable ensuite)
watch(() => form.client_id, (id) => {
    if (props.devis) return;
    const client = props.clients.find((c) => c.id === Number(id));
    if (client) form.regime_tva = client.sous_traitance ? 'autoliquidation' : 'taux_20';
});

function ajouter(item) {
    form.lignes.push({
        designation: item?.designation ?? '', description: item?.description ?? '', quantite: '',
        unite: item?.unite ?? 'u', prix_unitaire: saisieEuros(item?.prix_unitaire_centimes ?? null),
    });
}
function retirer(index) {
    form.lignes.splice(index, 1);
}

// Totaux affichés pendant la saisie : même arrondi que le serveur (entiers, sans flottant)
const nombre = (v) => Number(String(v ?? '').replace(/\s/g, '').replace(',', '.')) || 0;
const totalLigne = (l) => totalLigneCentimes(l.quantite, Math.round(nombre(l.prix_unitaire) * 100));
const totalHt = computed(() => form.lignes.reduce((s, l) => s + totalLigne(l), 0));
const taux = computed(() => ({ taux_20: 0.2, taux_10: 0.1, autoliquidation: 0 })[form.regime_tva]);
const tva = computed(() => Math.round(totalHt.value * taux.value));

function enregistrer() {
    if (props.devis) form.put(`/admin/devis/${props.devis.id}`);
    else form.post('/admin/devis');
}
</script>

<template>
    <AdminLayout :title="devis ? `Devis ${devis.numero}` : 'Nouveau devis'">
        <form class="max-w-2xl space-y-6 pb-28" novalidate @submit.prevent="enregistrer">
            <section class="space-y-4">
                <Select v-model="form.client_id" label="Client" name="client_id" :options="optionsClients" required :error="form.errors.client_id" />
                <p v-if="clients.length === 0" class="text-sm text-neutre-700">
                    Aucun client : <Link href="/admin/clients/create" class="font-semibold text-accent-700 underline">créez-en un</Link> d'abord.
                </p>
                <Input v-model="form.chantier_adresse" label="Adresse du chantier" name="chantier_adresse" :error="form.errors.chantier_adresse" />
                <div class="grid grid-cols-[8rem_1fr] gap-4">
                    <Input v-model="form.chantier_code_postal" label="Code postal" name="chantier_code_postal" inputmode="numeric" required :error="form.errors.chantier_code_postal" />
                    <Input v-model="form.chantier_ville" label="Ville" name="chantier_ville" :error="form.errors.chantier_ville" />
                </div>
            </section>

            <section>
                <h2 class="text-lg font-semibold">Lignes</h2>
                <p class="mt-1 text-sm text-neutre-600">Ajouter une ligne :</p>
                <div class="mt-2 flex flex-wrap gap-2">
                    <button
                        v-for="item in catalogue"
                        :key="item.id"
                        type="button"
                        class="rounded-sm bg-marine-900 px-3 py-2 text-sm font-semibold text-white transition-colors duration-150 hover:bg-marine-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2"
                        @click="ajouter(item)"
                    >{{ item.designation }}</button>
                    <button
                        type="button"
                        class="rounded-sm border border-marine-900 px-3 py-2 text-sm font-semibold text-marine-900 hover:bg-marine-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2"
                        @click="ajouter(null)"
                    >Ligne libre</button>
                </div>
                <p v-if="form.errors.lignes" class="mt-2 text-sm text-red-600">{{ form.errors.lignes }}</p>

                <ol class="mt-4 space-y-3">
                    <li v-for="(ligne, i) in form.lignes" :key="i" class="rounded-sm border border-l-4 border-neutre-200 border-l-accent-500 bg-white p-4">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex-1">
                                <Input v-model="ligne.designation" :label="`Ligne ${i + 1} — désignation`" :name="`lignes.${i}.designation`" required :error="form.errors[`lignes.${i}.designation`]" />
                            </div>
                            <button type="button" class="mt-6 rounded-sm px-2 py-2 text-sm text-red-700 hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-600" :aria-label="`Retirer la ligne ${i + 1}`" @click="retirer(i)">Retirer</button>
                        </div>
                        <div class="mt-3">
                            <Textarea v-model="ligne.description" label="Texte sous la désignation" :name="`lignes.${i}.description`" :rows="2" :error="form.errors[`lignes.${i}.description`]" />
                        </div>
                        <div class="mt-3 grid grid-cols-[1fr_5rem_1fr] gap-3">
                            <Input v-model="ligne.quantite" label="Quantité" :name="`lignes.${i}.quantite`" inputmode="decimal" required :error="form.errors[`lignes.${i}.quantite`]" />
                            <Input v-model="ligne.unite" label="Unité" :name="`lignes.${i}.unite`" required :error="form.errors[`lignes.${i}.unite`]" />
                            <Input v-model="ligne.prix_unitaire" label="Prix HT (€)" :name="`lignes.${i}.prix_unitaire`" inputmode="decimal" required :error="form.errors[`lignes.${i}.prix_unitaire`]" />
                        </div>
                        <p class="mt-2 text-right font-semibold">{{ euros(totalLigne(ligne)) }} HT</p>
                    </li>
                </ol>
            </section>

            <section class="space-y-4">
                <Select v-model="form.regime_tva" label="TVA" name="regime_tva" :options="regimes" required :error="form.errors.regime_tva" />
                <Input v-model="form.acompte_pourcentage" label="Acompte à la commande (%)" name="acompte_pourcentage" inputmode="decimal" :error="form.errors.acompte_pourcentage" />
                <Textarea v-model="form.notes_internes" label="Notes internes (non imprimées)" name="notes_internes" :rows="3" :error="form.errors.notes_internes" />
            </section>

            <div class="fixed inset-x-0 bottom-0 z-10 border-t border-neutre-200 bg-white px-4 py-3 shadow-[0_-2px_8px_rgba(0,30,54,0.08)]">
                <div class="mx-auto max-w-6xl"><div class="flex max-w-2xl items-center justify-between gap-4">
                    <div class="text-sm">
                        <span class="block">Total HT <strong>{{ euros(totalHt) }}</strong></span>
                        <span class="block text-neutre-600">{{ form.regime_tva === 'autoliquidation' ? 'Autoliquidation' : `TVA ${euros(tva)} · TTC ${euros(totalHt + tva)}` }}</span>
                    </div>
                    <Button type="submit" :loading="form.processing">Enregistrer</Button>
                </div></div>
            </div>
        </form>
    </AdminLayout>
</template>
