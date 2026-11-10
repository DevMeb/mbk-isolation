<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import StatutBadge from '@/components/admin/StatutBadge.vue';
import ConfirmerEmission from '@/components/admin/ConfirmerEmission.vue';
import Button from '@/components/ui/Button.vue';
import Input from '@/components/ui/Input.vue';
import { euros, totalLigneCentimes } from '@/utils/montants';

const props = defineProps({
    facture: { type: Object, required: true },
});

const avoir = useForm({ montant: '', motif: '' });
const envoi = useForm({ destinataire: props.facture.client_email ?? '' });
function envoyer() {
    envoi.post(`/admin/factures/${props.facture.id}/envoyer`, { preserveScroll: true });
}
const enEuros = (c) => (c / 100).toFixed(2).replace('.', ',');
const aujourdhui = () => new Date().toLocaleDateString('sv-SE');
const paiement = useForm({
    montant: enEuros(props.facture.reste_a_encaisser_centimes || props.facture.retenue_a_encaisser_centimes),
    date: aujourdhui(),
});
function encaisser() {
    paiement.post(`/admin/factures/${props.facture.id}/paiement`, {
        preserveScroll: true,
        onSuccess: () => paiement.defaults({ montant: enEuros(props.facture.reste_a_encaisser_centimes || props.facture.retenue_a_encaisser_centimes), date: aujourdhui() }).reset(),
    });
}
const confirmerAvoir = ref(false);
const recapAvoir = computed(() => [
    { libelle: 'Montant HT', valeur: `− ${euros(totalLigneCentimes(avoir.montant, 100))}` },
    { libelle: 'Sur la facture', valeur: props.facture.numero },
    { libelle: 'Motif', valeur: avoir.motif },
]);
function demanderAvoir() {
    avoir.clearErrors();
    if (avoir.montant.trim() === '') avoir.setError('montant', "Le montant HT de l'avoir est obligatoire.");
    if (avoir.motif.trim() === '') avoir.setError('motif', 'Le motif est obligatoire.');
    confirmerAvoir.value = !avoir.hasErrors;
}
function emettreAvoir() {
    avoir.post(`/admin/factures/${props.facture.id}/avoir`, { onError: () => (confirmerAvoir.value = false) });
}

const date = (iso) => new Date(iso).toLocaleDateString('fr-FR');
const quantite = (q) => Number(q).toLocaleString('fr-FR', { maximumFractionDigits: 2 });
</script>

<template>
    <AdminLayout :title="`${facture.type_libelle} ${facture.numero}`">
        <template #actions>
            <a
                :href="`/admin/factures/${facture.id}/pdf`"
                target="_blank"
                rel="noopener"
                class="inline-flex items-center justify-center rounded-sm border border-marine-900 px-4 py-2.5 font-semibold text-marine-900 transition-colors duration-150 hover:bg-marine-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2"
            >PDF</a>
        </template>

        <div class="space-y-6">
            <div class="flex flex-wrap items-center gap-3">
                <StatutBadge :statut="facture.statut" :libelle="facture.statut_libelle" />
                <span v-if="facture.montant_encaisse_centimes" class="text-sm text-neutre-600">Encaissé : {{ euros(facture.montant_encaisse_centimes) }}<template v-if="facture.paye_le">, soldée le {{ date(facture.paye_le) }}</template></span>
            </div>

            <p class="text-sm text-neutre-600">
                Émise le {{ date(facture.date_emission) }} · échéance {{ date(facture.echeance) }} · {{ facture.client }}
                <template v-if="facture.devis"> · devis <Link :href="`/admin/devis/${facture.devis.id}`" class="font-semibold text-accent-700 underline">{{ facture.devis.numero }}</Link></template>
                <template v-if="facture.origine"> · avoir sur <Link :href="`/admin/factures/${facture.origine.id}`" class="font-semibold text-accent-700 underline">{{ facture.origine.numero }}</Link></template>
            </p>

            <form class="flex flex-wrap items-end gap-3 rounded-sm border border-neutre-200 bg-white p-4" novalidate @submit.prevent="envoyer">
                <div class="min-w-64 flex-1">
                    <Input v-model="envoi.destinataire" :label="facture.type === 'avoir' ? 'Envoyer l\'avoir à' : 'Envoyer la facture à'" type="email" name="destinataire" required :error="envoi.errors.destinataire" />
                </div>
                <Button type="submit" :loading="envoi.processing">{{ facture.envoye_le ? 'Renvoyer' : 'Envoyer' }}</Button>
                <p v-if="facture.envoye_le" class="w-full text-sm text-neutre-600">Envoyée le {{ new Date(facture.envoye_le).toLocaleString('fr-FR') }}. Une copie part à l'adresse de MBK.</p>
            </form>

            <form
                v-if="facture.reste_a_encaisser_centimes > 0 || facture.retenue_a_encaisser_centimes > 0"
                class="space-y-3 rounded-sm border border-neutre-200 bg-white p-4"
                novalidate
                @submit.prevent="encaisser"
            >
                <h2 class="font-semibold">Enregistrer un encaissement</h2>
                <p class="text-sm text-neutre-600">
                    Reste à encaisser : {{ euros(facture.reste_a_encaisser_centimes) }}<template v-if="facture.retenue_a_encaisser_centimes">, plus {{ euros(facture.retenue_a_encaisser_centimes) }} de retenue de garantie</template>.
                </p>
                <div class="grid gap-3 sm:grid-cols-2">
                    <Input v-model="paiement.montant" label="Montant encaissé" name="montant" inputmode="decimal" required :error="paiement.errors.montant" />
                    <Input v-model="paiement.date" label="Date d'encaissement" type="date" name="date" required :error="paiement.errors.date" />
                </div>
                <Button type="submit" :loading="paiement.processing">Enregistrer</Button>
            </form>


            <ul class="space-y-3">
                <li v-for="l in facture.lignes" :key="l.id" class="rounded-sm border border-l-4 border-neutre-200 border-l-accent-500 bg-white p-4 text-sm">
                    <strong class="block">{{ l.designation }}</strong>
                    <span v-if="l.description" class="mt-1 block text-neutre-600">{{ l.description }}</span>
                    <span class="mt-2 flex justify-between">
                        <span>{{ quantite(l.quantite) }} {{ l.unite }} × {{ euros(l.prix_unitaire_centimes) }}</span>
                        <strong>{{ euros(l.total_ht_centimes) }} HT</strong>
                    </span>
                </li>
            </ul>

            <dl class="ml-auto max-w-sm space-y-1 text-sm">
                <div class="flex justify-between"><dt>Total HT</dt><dd class="font-semibold">{{ euros(facture.total_ht_centimes) }}</dd></div>
                <div class="flex justify-between"><dt>{{ facture.regime_tva_libelle }}</dt><dd>{{ facture.mention_tva ? '—' : euros(facture.total_tva_centimes) }}</dd></div>
                <div v-if="!facture.mention_tva" class="flex justify-between"><dt>Total TTC</dt><dd>{{ euros(facture.total_ttc_centimes) }}</dd></div>
                <div v-if="facture.deductions_centimes" class="flex justify-between"><dt>Acomptes déjà facturés</dt><dd>− {{ euros(facture.deductions_centimes) }}</dd></div>
                <div v-if="facture.retenue_centimes" class="flex justify-between"><dt>Retenue de garantie</dt><dd>− {{ euros(facture.retenue_centimes) }}</dd></div>
                <div class="flex justify-between bg-marine-900 px-2 py-1 text-white"><dt>{{ facture.type === 'avoir' ? "Montant de l'avoir" : 'Net à payer' }}</dt><dd class="font-semibold">{{ euros(facture.net_a_payer_centimes) }}</dd></div>
                <p v-if="facture.mention_tva" class="pt-2 text-xs text-neutre-600">{{ facture.mention_tva }}</p>
            </dl>

            <ul v-if="facture.avoirs.length" class="space-y-1 text-sm">
                <li v-for="a in facture.avoirs" :key="a.id">
                    Avoir <Link :href="`/admin/factures/${a.id}`" class="font-semibold text-accent-700 underline">{{ a.numero }}</Link> : {{ euros(a.net_a_payer_centimes) }}
                </li>
            </ul>

            <form
                v-if="facture.reste_ht_centimes > 0"
                class="space-y-3 rounded-sm border border-neutre-200 bg-white p-4"
                novalidate
                @submit.prevent="demanderAvoir"
            >
                <h2 class="font-semibold">Émettre un avoir</h2>
                <p class="text-sm text-neutre-600">Une facture émise ne se modifie pas : pour la corriger, émettez un avoir (au plus {{ euros(facture.reste_ht_centimes) }} HT).</p>
                <div class="grid gap-3 sm:grid-cols-2">
                    <Input v-model="avoir.montant" label="Montant HT de l'avoir" name="montant" inputmode="decimal" required :error="avoir.errors.montant" />
                    <Input v-model="avoir.motif" label="Motif" name="motif" required :error="avoir.errors.motif" />
                </div>
                <Button v-if="!confirmerAvoir" type="submit" variant="secondary">Émettre l'avoir</Button>
                <ConfirmerEmission
                    v-else
                    titre="Émettre cet avoir ?"
                    :lignes="recapAvoir"
                    :processing="avoir.processing"
                    @confirmer="emettreAvoir"
                    @annuler="confirmerAvoir = false"
                />
            </form>
        </div>
    </AdminLayout>
</template>
