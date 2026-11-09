# Espace devis et factures MBK — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Ajouter au site MBK un espace privé `/admin` où le frère crée devis, factures d'acompte, factures finales et avoirs conformes (B2B, France), en PDF aux couleurs de MBK, depuis son téléphone ou son ordinateur.

**Architecture:** Brique comptes/admin reprise du squelette `~/DevMeb/laravel-socle` (connexion, comptes du `.env`). Nouveau module de domaine `app/Billing` (clients, catalogue, devis, factures, numérotation, calcul des montants, PDF, envois). Les demandes de devis du site (`app/Quotes`, existant) sont désormais aussi enregistrées et deviennent des brouillons de devis à la demande. Montants en centimes ; numéros attribués en transaction avec verrou.

**Tech Stack:** Laravel 13, PHP 8.4.27 (`dphp`), Inertia v3, Vue 3, Tailwind v4 (identité marine/accent/neutre, Barlow), `barryvdh/laravel-dompdf`, MySQL 8.4 en prod / SQLite en test, file d'attente existante.

**Spec:** `docs/superpowers/specs/2026-11-10-devis-factures-design.md` — maquette validée : `.superpowers/brainstorm/53421-1794262132/content/devis-et-saisie.html`.

## Global Constraints

- PHP via `~/.local/bin/dphp` uniquement ; `npm run build` avant `dphp php artisan test`.
- Clients **professionnels uniquement**, chantiers **en France uniquement** (adresse de chantier hors France refusée).
- TVA : `taux_20` (défaut), `taux_10`, `autoliquidation` ; mention exacte : « Autoliquidation — TVA due par le preneur, article 283-2 nonies du CGI ».
- Catalogue initial : « Calorifuge laine de verre 25 mm » m² 1300 centimes ; « Calorifuge laine de verre 50 mm » m² 1600 ; « Finition aluminium » m² sans prix ; « Fourniture » unité libre sans prix. Texte standard laine de verre : « Réseau rectangulaire et circulaire, au sol et en l'air, coudes et local technique compris. Hors fourniture. »
- Devis : numéro `D-AAAA-NNN`, validité 30 jours par défaut, acompte 30 % par défaut. Factures et avoirs : **une seule séquence** `F-AAAA-NNN`, numéro attribué **à l'émission**, départ réglable (`BILLING_INVOICE_START`, défaut 1), sans trou ni doublon.
- Facture émise : jamais modifiée ni supprimée (seuls `envoye_le`, `paye_le`, `montant_encaisse_centimes` évoluent).
- Retenue de garantie : option sur facture finale, désactivée par défaut, 5 % quand activée.
- Montants : entiers en centimes, arrondi au centime par ligne (`round half up`), totaux = somme des lignes.
- Mentions légales de facture : dénomination, forme, adresse, SIRET, n° TVA intracommunautaire de MBK ; client + SIREN ; n° ; date d'émission ; date de prestation ; adresse du chantier ; lignes ; TVA ou mention d'autoliquidation ; totaux ; échéance ; pénalités de retard ; « Indemnité forfaitaire pour frais de recouvrement : 40 € ». Assurance affichée si renseignée.
- Interface en français, Form Requests avec `attributes()` français, policies, contrastes WCAG AA mesurés (`node scripts/check-contrast.mjs`), aucun emoji, mobile d'abord.
- Comptes : `ADMIN_*` = le frère, `ADMIN2_*` = Mehdi (facultatif).

## Review Focus

- Deux émissions simultanées de factures : numéros distincts et consécutifs, jamais le même → test de concurrence simulée en Task 4.
- Facture finale après plusieurs acomptes et un avoir : net à payer = total – acomptes émis – avoirs liés, jamais négatif sans alerte → test en Task 8.
- Quantité décimale (ex. 12,35 m² × 13,00 €) : arrondi au centime cohérent entre écran, PDF et base → test en Task 3.
- Émission d'une facture alors que le SIRET ou le n° de TVA de MBK manque : refus clair, aucun numéro consommé → test en Task 7.
- Devis client en sous-traitance passé ensuite en « direct » : la TVA suit le devis, les factures reprennent le régime du devis au moment de l'acompte → test en Task 8.

---

### Task 1: Espace admin (connexion, comptes, layout)

**Files:**
- Create (repris du squelette, adaptés à l'identité MBK) : `app/Auth/Http/Controllers/LoginController.php`, `app/Auth/Http/Requests/LoginRequest.php`, `app/Admin/AdminServiceProvider.php`, `app/Admin/AdminAccounts.php`, `app/Admin/Console/CheckAdminCommand.php`, `config/admin.php`, `database/seeders/AdminUserSeeder.php`, `routes/admin.php`, `resources/js/layouts/AdminLayout.vue`, `resources/js/Pages/Auth/Login.vue`, `resources/js/Pages/Admin/Dashboard.vue` (vide pour l'instant)
- Modify: `bootstrap/providers.php`, `database/seeders/DatabaseSeeder.php`, `deploy.sh` (contrôle `admin:check` avant mise en ligne, comme le squelette), `.env.example`, `.env.production.example`
- Test: `tests/Feature/Admin/{LoginTest,AdminUserSeederTest}.php` (repris du squelette)

**Interfaces:**
- Produces: routes `login`, `logout`, `admin.dashboard` (`GET /admin`) dans le groupe `auth` ; `AdminLayout` (props `title`, slot ; navigation : Tableau de bord, Devis, Factures, Clients, Demandes, Catalogue) ; `AdminAccounts::problems(bool $production): array`.

- [ ] **Step 1:** Copier les tests du squelette ; remplacer `CLIENT_*` par `ADMIN2_*` et `/admin/messages` par `/admin`. Lancer → échecs.
- [ ] **Step 2:** Reprendre les fichiers du squelette (`~/DevMeb/laravel-socle`), renommer la variable du second compte en `ADMIN2_*`, adapter `AdminLayout` aux couleurs MBK (en-tête `bg-marine-950`, liens actifs `text-accent-500`, menu en tiroir sur mobile).
- [ ] **Step 3:** `deploy.sh` : bloc `check_config admin:check` avant `up -d` (copié du squelette, avec `check_config()`).
- [ ] **Step 4:** Tests → PASS ; `npm run build` ; Pint. Commit `feat: espace admin (connexion et comptes)`.

### Task 2: Clients et catalogue

**Files:**
- Create: migrations `create_billing_clients_table` (`nom`, `adresse`, `code_postal`, `ville`, `siren` nullable, `email` nullable, `telephone` nullable, `sous_traitance` bool défaut false, timestamps), `create_billing_catalogue_items_table` (`designation`, `description` text nullable, `unite` string, `prix_unitaire_centimes` int nullable, `ordre` int, `actif` bool) ; `app/Billing/Models/{Client,CatalogueItem}.php` ; `app/Billing/Http/Controllers/{ClientController,CatalogueItemController}.php` ; `app/Billing/Http/Requests/{SaveClientRequest,SaveCatalogueItemRequest}.php` ; `app/Billing/Policies/BillingPolicy.php` (tout compte admin autorisé) ; `database/seeders/CatalogueSeeder.php` (firstOrCreate sur `designation`, valeurs des Global Constraints) ; pages `resources/js/Pages/Admin/Clients/{Index,Form}.vue`, `Admin/Catalogue/{Index,Form}.vue`
- Test: `tests/Feature/Billing/{ClientsTest,CatalogueTest}.php`

**Interfaces:**
- Produces: `App\Billing\Models\Client` (`sous_traitance` bool), `CatalogueItem` ; routes ressources `admin.clients.*`, `admin.catalogue.*` (index, create, store, edit, update ; pas de suppression d'un client référencé par un document).

- [ ] **Step 1:** Tests : CRUD client (validation française : `nom` et `code_postal` obligatoires, code postal français `^\d{5}$`, SIREN 9 chiffres si fourni) ; invité redirigé vers `/login` ; seeder crée les 4 entrées du catalogue avec 1300 / 1600 / null / null centimes et n'écrase pas un prix modifié au second passage ; suppression d'un client qui a un devis → refus 422.
- [ ] **Step 2:** Lancer → échecs. **Step 3:** Implémenter (prix saisi en euros « 13,00 » converti en centimes dans la Form Request). **Step 4:** PASS, Pint. Commit `feat: clients et catalogue de prestations`.

### Task 3: Calcul des montants

**Files:**
- Create: `app/Billing/RegimeTva.php` (enum string : `taux_20`, `taux_10`, `autoliquidation` ; `taux(): int` en points de base 2000/1000/0 ; `mention(): ?string`), `app/Billing/Montants.php`
- Test: `tests/Unit/Billing/MontantsTest.php`

**Interfaces:**
- Produces: `Montants::ligne(string $quantite, int $prixUnitaireCentimes): int` (quantité décimale en chaîne, résultat arrondi half-up au centime) ; `Montants::totaux(array $lignesHtCentimes, RegimeTva $regime): array{ht:int, tva:int, ttc:int}` (TVA = round(ht × taux / 10000)).

- [ ] **Step 1:** Tests : `ligne('420', 1300) === 546000` ; `ligne('12.35', 1300) === 16055` ; `ligne('0.005', 100) === 1` (half-up) ; `totaux([546000, 240000], RegimeTva::Autoliquidation) === ['ht' => 786000, 'tva' => 0, 'ttc' => 786000]` ; `totaux([100000], RegimeTva::Taux20)['tva'] === 20000` ; `totaux([33333], RegimeTva::Taux10)['tva'] === 3333` ; `RegimeTva::Autoliquidation->mention()` = la mention exacte des Global Constraints.
- [ ] **Step 2–4:** échec → implémentation sans flottants (bcmath, `bcmul` puis arrondi) → PASS. Commit `feat: calcul des montants et régimes de TVA`.

### Task 4: Numérotation légale

**Files:**
- Create: migration `create_billing_sequences_table` (`cle` string unique, `annee` int, `dernier_numero` int) ; `app/Billing/Numerotation.php` ; `config/billing.php` (`invoice_start` ← `BILLING_INVOICE_START` défaut 1, `devis_validite_jours` 30, `acompte_pourcentage` 30, `retenue_garantie_pourcentage` 5, `delai_paiement_jours` 0)
- Test: `tests/Feature/Billing/NumerotationTest.php`

**Interfaces:**
- Produces: `Numerotation::suivant(string $cle, int $annee): string` — `$cle` ∈ `devis` (préfixe `D`), `facture` (préfixe `F`) ; format `X-AAAA-NNN` (NNN sur 3 chiffres minimum) ; doit être appelée **dans** une transaction ; verrouille la ligne (`lockForUpdate`) ; pour `facture`, le premier numéro de l'année vaut `config('billing.invoice_start')`.

- [ ] **Step 1:** Tests : premier appel `devis` 2026 → `D-2026-001`, second → `D-2026-002` ; changement d'année repart à 001 ; `facture` avec `invoice_start = 15` → `F-2026-015` ; transaction annulée après l'appel → le numéro n'est pas consommé (l'appel suivant redonne le même) ; 50 appels successifs → 50 numéros distincts consécutifs (Review Focus 1, concurrence simulée par appels imbriqués en transactions séparées).
- [ ] **Step 2–4:** échec → implémentation → PASS. Commit `feat: numérotation continue des devis et factures`.

### Task 5: Devis (création, édition, statuts)

**Files:**
- Create: migrations `create_billing_devis_table` (`numero` unique, `client_id`, `chantier_adresse`, `chantier_code_postal`, `chantier_ville`, `date`, `valide_jusqu_au`, `regime_tva`, `acompte_pourcentage`, `statut`, `notes_internes` nullable, `total_ht_centimes`, `total_tva_centimes`, `total_ttc_centimes`, `envoye_le` nullable, `quote_request_id` nullable, timestamps), `create_billing_devis_lignes_table` (`devis_id`, `ordre`, `designation`, `description` nullable, `quantite` decimal(10,2), `unite`, `prix_unitaire_centimes`, `total_ht_centimes`) ; `app/Billing/Models/{Devis,DevisLigne}.php` ; `app/Billing/StatutDevis.php` (enum : `brouillon`, `envoye`, `accepte`, `refuse`, `expire`) ; `app/Billing/Actions/{EnregistrerDevis,DupliquerDevis}.php` ; `app/Billing/Http/Requests/SaveDevisRequest.php` ; `app/Billing/Http/Controllers/DevisController.php` ; pages `Admin/Devis/{Index,Edit,Show}.vue` (saisie mobile conforme à la maquette : boutons de catalogue, surface + prix, total en direct)
- Test: `tests/Feature/Billing/DevisTest.php`

**Interfaces:**
- Consumes: `Montants`, `RegimeTva`, `Numerotation::suivant('devis', …)`, `Client`, `CatalogueItem`.
- Produces: `EnregistrerDevis::handle(array $data, ?Devis $devis = null): Devis` (crée ou met à jour un **brouillon**, recalcule lignes et totaux, attribue le numéro à la création) ; routes `admin.devis.index|create|store|show|edit|update`, `admin.devis.statut` (PATCH, transitions : brouillon→envoyé géré par Task 6 ; envoyé→accepté|refusé), `admin.devis.dupliquer` (POST, crée un brouillon) ; défauts : `regime_tva` = `autoliquidation` si `client.sous_traitance`, sinon `taux_20` ; `valide_jusqu_au` = date + 30 j ; `acompte_pourcentage` = 30.

- [ ] **Step 1:** Tests : création avec 2 lignes (420 m² × 13 €, 150 m² × 16 €) client en sous-traitance → numéro `D-AAAA-001`, régime autoliquidation, total HT 786000, TVA 0 ; régime modifiable sur le devis (client sous-traitance passé en `taux_20`) ; code postal de chantier non français (`B-1000`, `75` seul) → erreur « Le chantier doit être situé en France. » ; modification d'un devis `envoye` → 403 ; duplication → nouveau brouillon avec nouveau numéro et mêmes lignes ; statut `accepte` impossible depuis `brouillon` ; Policy : invité → `/login`.
- [ ] **Step 2–4:** échec → implémentation → PASS ; `npm run build`, captures (`bash scripts/screenshots.sh` après ajout des pages admin à son script avec connexion), contrastes. Commit `feat: devis (création, édition, statuts)`.

### Task 6: PDF et envoi des devis

**Files:**
- Modify: `composer.json` (+ `barryvdh/laravel-dompdf` version courante) ; `config/company.php` (+ `legal_form`, `address`, `siret`, `vat`, `insurance_name`, `insurance_policy`, `insurance_zone` depuis `COMPANY_*`)
- Create: `resources/views/billing/pdf/{layout,devis}.blade.php` (maquette validée, police Barlow TTF depuis `node_modules/@fontsource` copiée dans `storage/fonts` au build ou DejaVu Sans si Barlow non embarquable), `app/Billing/Pdf.php`, `app/Billing/Mail/DevisMail.php` (en file, `$tries = 5`, `$backoff = [60, 300, 900]`, PDF joint, copie à `config('company.email')`), `app/Billing/Actions/EnvoyerDevis.php` ; routes `admin.devis.pdf` (GET, inline) et `admin.devis.envoyer` (POST)
- Test: `tests/Feature/Billing/DevisPdfTest.php`

**Interfaces:**
- Produces: `Pdf::devis(Devis $d): string` (octets PDF) ; `Pdf::facture(Facture $f): string` (utilisé en Task 7) ; `EnvoyerDevis::handle(Devis $d, string $destinataire): void` (passe en `envoye`, `envoye_le`, met le mail en file ; refuse si e-mail destinataire absent).

- [ ] **Step 1:** Tests : `GET admin.devis.pdf` → `application/pdf`, et le HTML rendu (vue Blade testée séparément avec `view(...)->render()`) contient numéro, « Calorifuge laine de verre 25 mm », « 5 460,00 € », la mention d'autoliquidation pour un devis en autoliquidation et pas pour un devis à 20 % (« TVA 20 % » + montant) ; envoi → `Mail::assertQueued(DevisMail::class)` avec pièce jointe `D-AAAA-NNN.pdf`, statut `envoye` ; envoi d'un devis sans e-mail client ni saisi → erreur française.
- [ ] **Step 2–4:** échec → implémentation → PASS ; vérifier visuellement un PDF généré (le lire en image après conversion `pdftoppm` dans le conteneur, ou capture du rendu HTML). Commit `feat: pdf et envoi des devis`.

### Task 7: Factures (émission, acompte, mentions, blocage légal)

**Files:**
- Create: migrations `create_billing_factures_table` (`numero` unique nullable jusqu'à l'émission — en pratique une facture n'est créée qu'émise, donc non nullable ; `type` (`acompte`, `finale`, `avoir`), `devis_id`, `client_id`, `facture_origine_id` nullable, `regime_tva`, `date_emission`, `date_prestation`, `echeance`, `retenue_garantie_pourcentage` nullable, champs chantier copiés, totaux HT/TVA/TTC, `deductions_centimes` (acomptes déduits), `retenue_centimes`, `net_a_payer_centimes`, `envoye_le`, `paye_le`, `montant_encaisse_centimes`, `pdf_path` nullable, timestamps), `create_billing_factures_lignes_table` ; `app/Billing/Models/{Facture,FactureLigne}.php` (événement `updating` qui lève une exception si un champ autre que `envoye_le`, `paye_le`, `montant_encaisse_centimes`, `pdf_path` change ; `deleting` interdit) ; `app/Billing/TypeFacture.php` ; `app/Billing/InformationsLegales.php` ; `app/Billing/Actions/EmettreFactureAcompte.php` ; `resources/views/billing/pdf/facture.blade.php` ; `app/Billing/Http/Controllers/FactureController.php` ; pages `Admin/Factures/{Index,Show}.vue`
- Test: `tests/Feature/Billing/FactureAcompteTest.php`, `tests/Unit/Billing/FactureImmuableTest.php`

**Interfaces:**
- Consumes: `Numerotation::suivant('facture', …)`, `Montants`, `Pdf::facture`.
- Produces: `InformationsLegales::manquantes(): array` (clés `company.*` manquantes parmi `name`, `legal_form`, `address`, `siret`, `vat`) ; `EmettreFactureAcompte::handle(Devis $d, ?int $montantHtCentimes = null): Facture` (devis `accepte` requis ; défaut = pourcentage d'acompte × total HT ; une ligne « Acompte de 30 % sur devis D-… » ; reprend le `regime_tva` du devis ; refuse si `manquantes()` non vide, **sans consommer de numéro** ; enregistre le PDF dans `storage/app/factures/F-AAAA-NNN.pdf`).

- [ ] **Step 1:** Tests : acompte sur devis accepté de 786000 HT autoliquidation → facture `F-AAAA-001`, net 235800, mention d'autoliquidation au PDF, pénalités et « Indemnité forfaitaire pour frais de recouvrement : 40 € » présentes ; devis non accepté → 422 ; SIRET vide → refus « Informations légales de MBK incomplètes : siret » et la séquence `facture` n'a pas bougé (Review Focus 4) ; modifier `total_ht_centimes` d'une facture émise → exception ; `paye_le` modifiable ; suppression → exception.
- [ ] **Step 2–4:** échec → implémentation → PASS. Commit `feat: facture d'acompte et règles d'émission`.

### Task 8: Facture finale, retenue de garantie et avoirs

**Files:**
- Create: `app/Billing/Actions/{EmettreFactureFinale,EmettreAvoir}.php` ; formulaires dans `Admin/Factures/` (quantités réellement posées, option retenue)
- Test: `tests/Feature/Billing/FactureFinaleTest.php`, `tests/Feature/Billing/AvoirTest.php`

**Interfaces:**
- Produces: `EmettreFactureFinale::handle(Devis $d, array $quantites, bool $retenue = false): Facture` (`$quantites` = [ligne_id => quantité réellement posée] ; total recalculé ; `deductions_centimes` = somme TTC des acomptes émis du devis moins avoirs sur ces acomptes ; `retenue_centimes` = 5 % du TTC si activée ; `net_a_payer_centimes` = TTC − déductions − retenue ; refuse un net négatif avec « Le total des acomptes dépasse la facture finale : émettez un avoir. ») ; `EmettreAvoir::handle(Facture $origine, int $montantHtCentimes, string $motif): Facture` (type `avoir`, montants négatifs, même régime de TVA, référence « Avoir sur facture F-… », plafonné au montant restant de l'origine).

- [ ] **Step 1:** Tests (Review Focus 2 et 5) : devis 786000 HT à 20 % → acompte 30 % émis → finale avec quantités inchangées : TTC 943200, déductions 282960, net 660240 ; avec retenue : retenue 47160, net 613080 ; quantités réellement posées 400 m² au lieu de 420 → total recalculé ; deux acomptes puis avoir de la totalité du second → seul le premier est déduit ; avoir supérieur au restant → 422 ; régime du devis changé après l'acompte → la finale reprend le régime de l'acompte (les factures d'un même devis partagent le régime de la première émise).
- [ ] **Step 2–4:** échec → implémentation → PASS. Commit `feat: facture finale, retenue de garantie et avoirs`.

### Task 9: Envoi des factures et suivi des encaissements

**Files:**
- Create: `app/Billing/Mail/FactureMail.php` (en file, PDF stocké joint, copie à `company.email`), `app/Billing/Actions/{EnvoyerFacture,EnregistrerPaiement}.php`, `app/Billing/StatutFacture.php` (calculé : `a_envoyer`, `envoyee`, `payee`, `en_retard` si échéance dépassée et non payée) ; tableau de bord `Admin/Dashboard.vue` (devis en attente de réponse, factures à envoyer, reste à encaisser en €, factures en retard) ; liste des factures filtrable par statut et client
- Test: `tests/Feature/Billing/SuiviTest.php`

**Interfaces:**
- Produces: `EnvoyerFacture::handle(Facture $f, string $destinataire): void` ; `EnregistrerPaiement::handle(Facture $f, int $montantCentimes, \DateTimeInterface $date): void` (cumule `montant_encaisse_centimes`, `paye_le` quand soldée) ; `Facture::statut(): StatutFacture`.

- [ ] **Step 1:** Tests : envoi → mail en file avec le PDF stocké (pas régénéré), `envoye_le` renseigné ; paiement partiel → toujours `envoyee`, reste à encaisser correct au tableau de bord ; paiement complet → `payee` ; échéance passée non payée → `en_retard` ; retenue de garantie comptée à part dans le reste à encaisser.
- [ ] **Step 2–4:** échec → implémentation → PASS. Commit `feat: envoi des factures et suivi des encaissements`.

### Task 10: Demandes du site → brouillons de devis

**Files:**
- Create: migration `create_quote_requests_table` (champs du formulaire existant + `devis_id` nullable, timestamps) ; `app/Quotes/Models/QuoteRequest.php` (`Prunable` > 12 mois) ; `app/Billing/Actions/CreerDevisDepuisDemande.php` ; page `Admin/Demandes/Index.vue` ; service `scheduler` dans `docker-compose.prod.yml` + injection `.env` et contrôle dans `deploy.sh` (copiés du squelette) ; `routes/console.php` (`model:prune` quotidien)
- Modify: `app/Quotes/Actions/SubmitQuoteRequest.php` (enregistre puis met le mail en file ; le mail existant ne change pas)
- Test: `tests/Feature/Billing/DemandesTest.php` ; adapter `tests/Feature/Quotes/SubmitQuoteRequestTest.php`

**Interfaces:**
- Produces: `CreerDevisDepuisDemande::handle(QuoteRequest $r): Devis` (crée ou retrouve un client par e-mail, brouillon avec adresse de chantier = localisation, message en `notes_internes`, une ligne du catalogue correspondant au service quand elle existe ; lie `devis_id`) ; route `admin.demandes.index`, `admin.demandes.devis` (POST).

- [ ] **Step 1:** Tests : soumission du formulaire du site → 1 ligne `quote_requests` + mail en file (comportement actuel conservé) ; transformation → brouillon avec client, notes, adresse ; seconde transformation de la même demande → redirige vers le devis existant ; demande de plus de 12 mois purgée par `model:prune`.
- [ ] **Step 2–4:** échec → implémentation → PASS ; smoke test (`scripts/smoke-test-deploy.sh`) vert avec le service `scheduler`. Commit `feat: demandes du site en brouillons de devis`.

### Task 11: Vérifications finales et mise en service

- [ ] **Step 1:** `npm run build && dphp php artisan test && dphp ./vendor/bin/pint --test && node scripts/check-contrast.mjs` verts ; `bash scripts/screenshots.sh` (pages admin incluses, mobile 390 px) sans chevauchement.
- [ ] **Step 2:** Smoke test de déploiement complet vert (compte admin, scheduler, PDF généré dans le conteneur : `docker exec mbk_app php artisan tinker --execute=...` produit un PDF non vide).
- [ ] **Step 3:** Documenter dans `deploy/README.md` les nouvelles variables (`ADMIN_*`, `ADMIN2_*`, `COMPANY_*` légales, `BILLING_INVOICE_START`) et la procédure : renseigner les informations légales avant la première facture.
- [ ] **Step 4:** Commit `docs: mise en service de l'espace devis et factures`. Pas de push sans accord de Mehdi.
