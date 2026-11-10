<script setup>
import { Link, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import BoutonLien from '@/components/admin/BoutonLien.vue';
import ConfirmerEmission from '@/components/admin/ConfirmerEmission.vue';
import StatutBadge from '@/components/admin/StatutBadge.vue';
import Button from '@/components/ui/Button.vue';
import Input from '@/components/ui/Input.vue';
import { euros, totalLigneCentimes } from '@/utils/montants';

const props = defineProps({
    devis: { type: Object, required: true },
    factures: { type: Array, default: () => [] },
});

const date = (iso) => new Date(iso).toLocaleDateString('fr-FR');
const quantite = (q) => Number(q).toLocaleString('fr-FR', { maximumFractionDigits: 2 });

function statut(valeur) {
    router.patch(`/admin/devis/${props.devis.id}/statut`, { statut: valeur }, { preserveScroll: true });
}
const envoi = useForm({ destinataire: props.devis.client.email ?? '' });
// Émission en deux temps : récapitulatif, puis « Émettre définitivement » (numéro légal irréversible)
const aConfirmer = ref(null); // 'acompte' | 'finale' | null
const tauxTva = { taux_20: 2000, taux_10: 1000, autoliquidation: 0 }[props.devis.regime_tva] ?? 0;
const avecTva = (ht) => ht + Math.floor((ht * tauxTva + 5000) / 10000);
const echeance = (jours) => {
    const n = Number(jours) || 0;
    if (n === 0) return 'à réception';
    const d = new Date();
    d.setDate(d.getDate() + n);
    return `le ${d.toLocaleDateString('fr-FR')} (${n} jours)`;
};
const ligneTva = (ht) => props.devis.regime_tva === 'autoliquidation'
    ? { libelle: 'TVA', valeur: 'Autoliquidation' }
    : { libelle: 'Total TTC', valeur: euros(avecTva(ht)) };

const acompte = useForm({ montant: '', delai_jours: '0' });
const acompteHt = computed(() => (acompte.montant.trim() === ''
    ? Math.floor((props.devis.total_ht_centimes * props.devis.acompte_pourcentage + 50) / 100)
    : totalLigneCentimes(acompte.montant, 100)));
const recapAcompte = computed(() => [
    { libelle: 'Acompte HT', valeur: euros(acompteHt.value) },
    ligneTva(acompteHt.value),
    { libelle: 'Échéance', valeur: echeance(acompte.delai_jours) },
]);
function facturerAcompte() {
    acompte.post(`/admin/devis/${props.devis.id}/acompte`, { onError: () => (aConfirmer.value = null) });
}

const finale = useForm({
    quantites: Object.fromEntries(props.devis.lignes.map((l) => [l.id, String(Number(l.quantite)).replace('.', ',')])),
    retenue: false,
    delai_jours: '0',
});
const finaleHt = computed(() => props.devis.lignes.reduce((s, l) => s + totalLigneCentimes(finale.quantites[l.id], l.prix_unitaire_centimes), 0));
const recapFinale = computed(() => [
    { libelle: 'Total HT', valeur: euros(finaleHt.value) },
    ligneTva(finaleHt.value),
    { libelle: 'Acomptes déjà facturés', valeur: props.factures.some((f) => f.type === 'acompte') ? 'déduits' : 'aucun' },
    { libelle: 'Retenue de garantie', valeur: finale.retenue ? '5 %' : 'non' },
    { libelle: 'Échéance', valeur: echeance(finale.delai_jours) },
]);
function facturerFinale() {
    finale.post(`/admin/devis/${props.devis.id}/finale`, { onError: () => (aConfirmer.value = null) });
}
const erreurFinale = (id) => finale.errors[`quantites.${id}`];
function envoyer() {
    envoi.post(`/admin/devis/${props.devis.id}/envoyer`, { preserveScroll: true });
}

function dupliquer() {
    router.post(`/admin/devis/${props.devis.id}/dupliquer`);
}
</script>

<template>
    <AdminLayout :title="`Devis ${devis.numero}`">
        <template #actions>
            <div class="flex flex-wrap gap-2">
                <BoutonLien v-if="devis.modifiable" :href="`/admin/devis/${devis.id}/edit`">Modifier</BoutonLien>
                <a
                    :href="`/admin/devis/${devis.id}/pdf`"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex items-center justify-center rounded-sm border border-marine-900 px-4 py-2.5 font-semibold text-marine-900 transition-colors duration-150 hover:bg-marine-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2"
                >Aperçu PDF</a>
                <Button variant="secondary" @click="dupliquer">Dupliquer</Button>
            </div>
        </template>

        <div class="space-y-6">
            <div class="flex flex-wrap items-center gap-3">
                <StatutBadge :statut="devis.statut" :libelle="devis.statut_libelle" />
                <span class="text-sm text-neutre-600">Du {{ date(devis.date) }}, valable jusqu'au {{ date(devis.valide_jusqu_au) }}</span>
            </div>

            <form
                v-if="devis.statut === 'brouillon' || devis.statut === 'envoye'"
                class="flex flex-wrap items-end gap-3 rounded-sm border border-neutre-200 bg-white p-4"
                novalidate
                @submit.prevent="envoyer"
            >
                <div class="min-w-64 flex-1">
                    <Input v-model="envoi.destinataire" label="Envoyer le devis à" type="email" name="destinataire" required :error="envoi.errors.destinataire" />
                </div>
                <Button type="submit" :loading="envoi.processing">{{ devis.statut === 'envoye' ? 'Renvoyer' : 'Envoyer' }}</Button>
                <p v-if="devis.envoye_le" class="w-full text-sm text-neutre-600">Envoyé le {{ new Date(devis.envoye_le).toLocaleString('fr-FR') }}. Une copie part à l'adresse de MBK.</p>
            </form>

            <div v-if="devis.statut === 'envoye'" class="flex flex-wrap items-center gap-3 rounded-sm border border-neutre-200 bg-white p-4">
                <span class="font-semibold">Réponse du client :</span>
                <Button size="sm" @click="statut('accepte')">Accepté</Button>
                <Button size="sm" variant="secondary" @click="statut('refuse')">Refusé</Button>
            </div>

            <form
                v-if="devis.statut === 'accepte'"
                class="flex flex-wrap items-end gap-3 rounded-sm border border-neutre-200 bg-white p-4"
                novalidate
                @submit.prevent="aConfirmer = 'acompte'"
            >
                <div class="min-w-48 flex-1">
                    <Input v-model="acompte.montant" :label="`Acompte HT (vide = ${devis.acompte_pourcentage} % du devis)`" name="montant" inputmode="decimal" :error="acompte.errors.montant || acompte.errors.facture" />
                </div>
                <div class="w-40">
                    <Input v-model="acompte.delai_jours" label="Délai (jours)" type="number" min="0" max="60" name="delai_jours" inputmode="numeric" :error="acompte.errors.delai_jours" />
                </div>
                <Button v-if="aConfirmer !== 'acompte'" type="submit">Facturer l'acompte</Button>
                <ConfirmerEmission
                    v-else
                    class="w-full"
                    titre="Émettre cette facture d'acompte ?"
                    :lignes="recapAcompte"
                    :processing="acompte.processing"
                    @confirmer="facturerAcompte"
                    @annuler="aConfirmer = null"
                />
            </form>

            <form
                v-if="devis.statut === 'accepte'"
                class="space-y-4 rounded-sm border border-neutre-200 bg-white p-4"
                novalidate
                @submit.prevent="aConfirmer = 'finale'"
            >
                <h2 class="font-semibold">Facture finale</h2>
                <p class="text-sm text-neutre-600">Ajustez les quantités réellement posées (0 retire la ligne). Les acomptes déjà facturés sont déduits.</p>
                <div class="grid gap-3 sm:grid-cols-2">
                    <Input
                        v-for="l in devis.lignes"
                        :key="l.id"
                        v-model="finale.quantites[l.id]"
                        :label="`${l.designation} (${l.unite})`"
                        :name="`quantites[${l.id}]`"
                        inputmode="decimal"
                        :error="erreurFinale(l.id)"
                    />
                </div>
                <label class="flex items-start gap-3">
                    <input v-model="finale.retenue" type="checkbox" name="retenue" class="mt-1 size-5 rounded-sm border-neutre-500 accent-accent-600 focus:ring-accent-600">
                    <span>
                        <span class="block font-semibold">Retenue de garantie de 5 %</span>
                        <span class="block text-sm text-neutre-600">Déduite du net à payer, encaissée plus tard.</span>
                    </span>
                </label>
                <div class="w-40">
                    <Input v-model="finale.delai_jours" label="Délai de paiement (jours)" type="number" min="0" max="60" name="delai_jours" inputmode="numeric" :error="finale.errors.delai_jours" />
                </div>
                <p v-if="finale.errors.facture || finale.errors.quantites" class="text-sm font-semibold text-red-700" role="alert">{{ finale.errors.facture || finale.errors.quantites }}</p>
                <Button v-if="aConfirmer !== 'finale'" type="submit">Émettre la facture finale</Button>
                <ConfirmerEmission
                    v-else
                    titre="Émettre cette facture finale ?"
                    :lignes="recapFinale"
                    :processing="finale.processing"
                    @confirmer="facturerFinale"
                    @annuler="aConfirmer = null"
                />
            </form>

            <section v-if="factures.length" class="rounded-sm border border-neutre-200 bg-white p-4">
                <h2 class="font-semibold">Factures de ce devis</h2>
                <ul class="mt-2 divide-y divide-neutre-100 text-sm">
                    <li v-for="f in factures" :key="f.id" class="flex flex-wrap justify-between gap-2 py-2">
                        <Link :href="`/admin/factures/${f.id}`" class="font-semibold text-accent-700 underline">{{ f.type_libelle }} {{ f.numero }}</Link>
                        <span>{{ euros(f.net_a_payer_centimes) }}</span>
                    </li>
                </ul>
            </section>

            <dl class="grid gap-4 rounded-sm border border-neutre-200 bg-white p-4 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-neutre-600">Client</dt>
                    <dd class="font-semibold">{{ devis.client.nom }}<span v-if="devis.client.sous_traitance" class="ml-2 text-sm font-normal text-neutre-600">(sous-traitance)</span></dd>
                </div>
                <div>
                    <dt class="text-sm text-neutre-600">Chantier</dt>
                    <dd>{{ [devis.chantier_adresse, [devis.chantier_code_postal, devis.chantier_ville].filter(Boolean).join(' ')].filter(Boolean).join(', ') }}</dd>
                </div>
            </dl>

            <ul class="space-y-3 sm:hidden">
                <li v-for="l in devis.lignes" :key="l.id" class="rounded-sm border border-l-4 border-neutre-200 border-l-accent-500 bg-white p-4 text-sm">
                    <strong class="block">{{ l.designation }}</strong>
                    <span v-if="l.description" class="mt-1 block text-neutre-600">{{ l.description }}</span>
                    <span class="mt-2 flex justify-between">
                        <span>{{ quantite(l.quantite) }} {{ l.unite }} × {{ euros(l.prix_unitaire_centimes) }}</span>
                        <strong>{{ euros(l.total_ht_centimes) }} HT</strong>
                    </span>
                </li>
            </ul>

            <div class="hidden overflow-x-auto rounded-sm border border-neutre-200 bg-white sm:block">
                <table class="w-full text-left text-sm">
                    <thead class="bg-marine-900 text-white">
                        <tr>
                            <th scope="col" class="px-4 py-3">Désignation</th>
                            <th scope="col" class="px-4 py-3 text-right">Qté</th>
                            <th scope="col" class="px-4 py-3 text-right">PU HT</th>
                            <th scope="col" class="px-4 py-3 text-right">Total HT</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="l in devis.lignes" :key="l.id" class="border-b border-neutre-100 last:border-0 align-top">
                            <td class="px-4 py-3"><strong>{{ l.designation }}</strong><span v-if="l.description" class="block text-neutre-600">{{ l.description }}</span></td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">{{ quantite(l.quantite) }} {{ l.unite }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">{{ euros(l.prix_unitaire_centimes) }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-right font-semibold">{{ euros(l.total_ht_centimes) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <dl class="ml-auto max-w-xs space-y-1 text-sm">
                <div class="flex justify-between"><dt>Total HT</dt><dd class="font-semibold">{{ euros(devis.total_ht_centimes) }}</dd></div>
                <div class="flex justify-between"><dt>{{ devis.regime_tva_libelle }}</dt><dd>{{ devis.regime_tva === 'autoliquidation' ? '—' : euros(devis.total_tva_centimes) }}</dd></div>
                <div class="flex justify-between bg-marine-900 px-2 py-1 text-white"><dt>Total TTC</dt><dd class="font-semibold">{{ euros(devis.total_ttc_centimes) }}</dd></div>
                <p v-if="devis.mention_tva" class="pt-2 text-xs text-neutre-600">{{ devis.mention_tva }}</p>
            </dl>

            <p v-if="devis.notes_internes" class="whitespace-pre-line rounded-sm bg-neutre-100 p-4 text-sm text-neutre-700"><strong>Notes internes :</strong> {{ devis.notes_internes }}</p>
        </div>
    </AdminLayout>
</template>
