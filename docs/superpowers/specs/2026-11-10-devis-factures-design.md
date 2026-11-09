# Espace devis et factures de MBK ISOLATION — conception

Date : 10/11/2026. Auteur : Claude, avec Mehdi (DevMeb). Maquettes validées : `.superpowers/brainstorm/53421-1794262132/content/devis-et-saisie.html`.

## 1. Intention

Le frère de Mehdi, qui dirige MBK ISOLATION (calorifuge des gaines de ventilation, 3 salariés, Île-de-France et Europe), fait aujourd'hui ses devis et factures sous Word : chaque document repart de zéro, les calculs et la mise en page sont refaits à la main, « c'est long ».

Le but : **un devis en quelques minutes, depuis l'ordinateur ou le téléphone, puis l'acompte et la facture finale en un clic depuis ce devis**, avec des PDF propres aux couleurs de MBK et les règles légales appliquées automatiquement.

**Succès** : le frère crée et envoie un vrai devis depuis son téléphone sans aide ; les factures produites respectent les mentions obligatoires, la numérotation continue et l'autoliquidation ; il voit d'un coup d'œil ce qui reste à encaisser.

## 2. Objectifs, non-objectifs, anti-objectifs

**Objectifs (v1)**
- Clients (fiche avec type : direct ou donneur d'ordre en sous-traitance).
- Devis : lignes au m² pré-remplies depuis un catalogue de prestations, lignes libres, TVA, PDF, envoi par mail, statuts.
- Facture d'acompte et facture finale générées depuis un devis accepté ; la finale déduit l'acompte.
- Avoir pour corriger une facture émise.
- Suivi des encaissements (envoyée, payée, en retard, reste à encaisser).
- Demande de devis reçue par le site → brouillon de devis pré-rempli.
- Utilisable confortablement sur téléphone (saisie) et ordinateur.

**Non-objectifs (v1)**
- Connexion à une plateforme agréée de facturation électronique : obligatoire pour l'**émission** des factures entre professionnels à partir du **1er septembre 2027** pour les petites entreprises ; prévue en **phase 2**, avant cette date. La v1 doit stocker les données de facture de façon structurée pour la permettre.
- Signature en ligne du devis par le client (phase ultérieure ; v1 : le frère marque « accepté »).
- Comptabilité, relances automatiques, export comptable, multi-utilisateurs avec rôles, situations de travaux intermédiaires.

**Anti-objectifs**
- Une facture modifiable après émission, ou une numérotation avec trous ou doublons (illégal).
- Une autoliquidation oubliée ou appliquée à tort (risque fiscal pour MBK et son client).
- Un outil plus lent que Word sur téléphone (le frère ne s'en servira pas).
- Des données de MBK accessibles sans connexion.

## 3. Contraintes

- Construit **dans le site existant** `~/DevMeb/MbkClimax` (Laravel 13, Inertia v3, Vue 3, Tailwind v4, identité « Marine affirmé »), en espace privé `/admin`, déployé par le CD existant. Règles du CLAUDE.md global de Mehdi (dphp, tests, Form Requests, policies, code rangé par domaine, contrastes mesurés…).
- **Brique comptes/admin** reprise du squelette `DevMeb/laravel-socle` (connexion limitée en tentatives, comptes définis par le `.env` et alignés par seeder, pas d'inscription publique, `admin:check` dans `deploy.sh`). Comptes : le frère (`ADMIN_*`), Mehdi en second compte (`CLIENT_*` du squelette, à renommer clairement).
- **Repris de ProMeb** (`~/DevMeb/ProMeb`, application de facturation de Mehdi) comme inspiration, pas comme code à copier tel quel (ProMeb est une SPA avec API Sanctum, à l'ancienne approche) : modèle Client (nom, adresse, code postal, ville, pays, SIREN), statuts de facture (à envoyer, en attente de paiement, payée), PDF par `barryvdh/laravel-dompdf`, envoi par mail.
- Montants stockés en **centimes (entiers)** ; quantités en décimal (m² avec 2 décimales).
- PDF générés côté serveur ; mails via la file d'attente existante (`queue` en production).
- Polices et assets auto-hébergés ; aucun service tiers.

## 4. Ce que Mehdi et son frère ont décidé

- **Tarification** : pose de laine de verre au m², hors fourniture, réseau au sol et en l'air, rectangulaire et circulaire, coudes et local technique inclus. Prix indicatifs : **25 mm : 12,50 à 14 €/m²** ; **50 mm : 16 €/m²** (production moyenne 50 à 100 m²/jour, information non affichée sur les documents).
- **TVA** : **20 % par défaut**, **10 %** au choix selon le chantier, **autoliquidation** pour la sous-traitance (mention : « Autoliquidation — TVA due par le preneur, article 283-2 nonies du CGI »).
- **Paiement** : **acompte à la commande puis facture finale**.
- **Utilisateur** : le frère, sur ordinateur et téléphone.
- **Base** : partir de ProMeb en l'adaptant aux besoins de MBK ; maquettes du devis PDF et de la saisie mobile validées (« on commence sur cette base »).
- **Périmètre (10/11/2026)** : **chantiers en France uniquement** et **clients professionnels uniquement** (B2B). Un chantier à l'étranger relève d'autres règles de TVA (lieu du chantier) : hors v1, l'outil refuse une adresse de chantier hors de France. Pas de particuliers : pas de mentions consommateur ni de médiateur ; le taux de 10 % reste une option manuelle.

## 5. Fonctionnement

### 5.1 Catalogue de prestations
Prestations pré-définies, modifiables par le frère (nom, texte descriptif standard, unité, prix HT par défaut) :
- « Calorifuge laine de verre 25 mm » — m² — 13,00 € ; texte : « Réseau rectangulaire et circulaire, au sol et en l'air, coudes et local technique compris. Hors fourniture. »
- « Calorifuge laine de verre 50 mm » — m² — 16,00 € ; même texte.
- « Finition aluminium » — m² — sans prix par défaut (voir §8).
- « Fourniture » — unité libre — sans prix par défaut.
Une ligne peut aussi être **libre** (désignation, quantité, unité, prix saisis).

### 5.2 Devis
- Numéro attribué à la **création du premier enregistrement** du devis : `D-AAAA-NNN` (séquence par année, sans trou côté devis émis ; un brouillon supprimé ne réutilise pas son numéro — décision de construction : numéro attribué à l'envoi ou à la création, voir §8).
- Contenu : client, adresse du chantier (en France), date, validité (30 jours par défaut, modifiable), lignes (désignation, description, quantité, unité, PU HT, total HT), régime de TVA (20 %, 10 %, autoliquidation), taux d'acompte (30 % par défaut, modifiable), conditions.
- **Autoliquidation portée par le devis** (choix de Claude) : pré-cochée si la fiche client est « donneur d'ordre en sous-traitance », modifiable sur chaque devis (une même entreprise peut commander en sous-traitance ou en direct pour son propre bâtiment) ; reprise telle quelle sur les factures du devis.
- Statuts : brouillon → envoyé → accepté | refusé | expiré. Seul un brouillon est modifiable ; un devis envoyé se duplique pour être modifié.
- PDF conforme à la maquette ; envoi par mail au client (PDF joint) avec copie à `contact@mbkisolation.com`.
- **Demandes reçues par le site** (choix de Claude) : chaque demande est désormais enregistrée en base (en plus du mail), visible dans `/admin`, purgée après 12 mois (à indiquer dans la future politique de confidentialité). Le frère transforme une demande en brouillon de devis d'un clic (nom, e-mail, téléphone, service, localisation → adresse du chantier, message en note interne) ; aucune création automatique (spam).

### 5.3 Factures
- Types : **acompte**, **finale**, **avoir**.
- Numérotation légale : `F-AAAA-NNN`, **une seule séquence continue** pour factures et avoirs, **numéro de départ réglable** par configuration (à confirmer avec le frère : continuer sa numérotation Word de 2026 ou démarrer une série distincte), attribuée **à l'émission** (une facture n'existe en base avec un numéro qu'une fois émise ; un brouillon n'a pas de numéro), sans trou ni doublon même en cas d'accès concurrent.
- **Acompte** : depuis un devis accepté ; montant = taux d'acompte × total (modifiable) ; une ligne « Acompte de X % sur devis D-… ».
- **Finale** : reprend les lignes du devis, quantités ajustables aux m² réellement posés, déduit les acomptes déjà facturés, affiche le net à payer. **Retenue de garantie** en option (5 % par défaut quand activée, désactivée par défaut — choix de Claude) : affichée sur la facture, réduit le net à payer immédiat, suivie comme montant à encaisser à échéance.
- **Avoir** : annule tout ou partie d'une facture émise, référence la facture d'origine.
- Une facture émise n'est **jamais modifiable** (ni supprimable) ; seuls ses champs de suivi évoluent (envoyée le, payée le, montant encaissé).
- Statuts : émise → envoyée → payée | en retard (échéance dépassée).
- **Mentions obligatoires** sur chaque facture : identité de MBK (dénomination, forme, adresse, SIRET, n° TVA intracommunautaire), identité et adresse du client (+ SIREN pour un professionnel), numéro, date d'émission, date de la prestation, désignation et quantités, prix unitaires HT, taux et montant de TVA (ou mention d'autoliquidation), total HT/TTC, date d'échéance, pénalités de retard et **indemnité forfaitaire de 40 €** pour frais de recouvrement (clients professionnels), adresse du chantier. Les informations de MBK viennent de `config/company.php` (variables `COMPANY_*`), contrôlées comme dans le squelette.
- Délai de paiement : à réception par défaut, modifiable par facture (plafonds légaux à respecter).
- TVA exigible à l'encaissement (cas général des prestations de services ; choix de Claude) : pas de mention « débits ».
- **Assurance** : la loi demande d'indiquer l'assurance professionnelle (décennale / RC) sur devis et factures du BTP ; MBK n'en a pas à ce jour (réponse du 09/11). Champs prévus dans `config/company.php` (assureur, n° de contrat, zone couverte), affichés s'ils sont remplis ; pas de blocage. Mehdi est prévenu du risque.

### 5.4 Suivi
Tableau de bord `/admin` : devis en attente de réponse, factures à envoyer, à encaisser (montant total), en retard. Liste filtrable des devis et factures, recherche par client.

## 6. Écrans
- Mobile d'abord (maquette) : saisie d'un devis par boutons de prestations, champs surface et prix, total en direct, « Aperçu PDF » et « Envoyer ».
- Ordinateur : mêmes écrans élargis, listes en tableau.
- Identité visuelle du site (marine, orange, Barlow), contrastes WCAG AA mesurés.

## 7. Sécurité et données
- Espace `/admin` derrière connexion ; policies sur chaque ressource ; aucune donnée client exposée publiquement.
- Sauvegarde : la base MBK est déjà dans la sauvegarde nocturne MySQL du VPS ; les PDF sont régénérables depuis les données (pas stockés comme source de vérité, mais une copie du PDF envoyé est conservée pour preuve).
- Conservation des factures : 10 ans (obligation comptable) — pas de purge.

## 8. Laissé au constructeur (ou à confirmer en cours de route)
- **Finition aluminium** : facturée à part au m² ou incluse ? Non tranché : ligne de catalogue sans prix par défaut, le frère saisit.
- Moment d'attribution du numéro de devis (création ou envoi) : choix du constructeur, sans trou pour les devis envoyés.
- Composants exacts, structure des tables (respecter centimes, séquences en transaction avec verrou).
- Format de stockage structuré compatible avec un futur Factur-X (phase 2).
- Informations légales de MBK manquantes (forme, adresse, SIRET, TVA intracommunautaire) : bloquer l'émission de factures tant qu'elles manquent (même principe que `company:check`), sans bloquer les devis brouillons.
