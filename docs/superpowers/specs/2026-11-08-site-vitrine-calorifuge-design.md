# Design — Site vitrine MBK ISOLATION

**Date :** 2026-11-08
**Statut :** Validé — en attente de revue finale avant passage au plan d'implémentation

## Contexte

MBK ISOLATION est une entreprise de calorifuge aéraulique (isolation thermique, acoustique et protection incendie de gaines de ventilation et réseaux aérauliques). Le site est un site vitrine destiné à présenter l'activité, rassurer les clients professionnels et institutionnels, et générer des demandes de devis.

**Nom commercial :** MBK ISOLATION
**Logo :** à intégrer (fourni séparément par le client)

## Cibles clientèle

- Professionnels du BTP (entreprises générales, bureaux d'études, architectes)
- Industriels / tertiaire (usines, entrepôts, bâtiments CVC)
- Particuliers
- Collectivités / marchés publics

## Zone géographique

Intervention nationale — pas de zone restreinte à afficher.

## Services proposés

1. Calorifuge thermique (gaines/réseaux)
2. Isolation acoustique
3. Protection incendie (coupe-feu)
4. Maintenance / rénovation

## Identité visuelle

Direction : **moderne épuré** — fond clair, accents de couleur dérivés du logo MBK ISOLATION, typographie sans-serif nette, beaucoup d'espace blanc. Palette et détails `@theme` (Tailwind v4) finalisés à réception du logo.

## Pages & structure du site

| Route | Page | Contenu |
|---|---|---|
| `/` | Accueil | Hero, présentation courte de l'entreprise (section "À propos" intégrée, pas de page dédiée), aperçu des 4 services, extraits portfolio, bandeau confiance (certifications), CTA devis |
| `/services` | Liste des services | Les 4 services en cartes |
| `/services/{slug}` | Détail service | Description détaillée, cas d'usage, visuels — une page par service pour le SEO |
| `/realisations` | Portfolio | Galerie de chantiers, filtrable par type de service et secteur (pro/industriel/particulier/collectivité) |
| `/certifications` | Certifications & normes | Qualibat, normes incendie NF, etc. |
| `/devis` | Demande de devis | Formulaire (coordonnées, type de client, type de service, description texte, zone géographique) |

Pas de blog. Pas de page "À propos" séparée.

## Fonctionnalités

- **Formulaire de demande de devis** — champs : nom, email, téléphone, type de client (particulier/pro/industriel/collectivité), type de service, description texte du besoin, zone géographique du projet. **Pas d'upload de fichiers** (texte uniquement — le client peut envoyer des pièces jointes par email ensuite).
- **Portfolio de chantiers réalisés** — galerie filtrable, contenu géré via base de données (voir Architecture).
- **Page certifications/normes** — contenu géré via base de données.

## Gestion des demandes de devis

Chaque soumission déclenche l'envoi d'un **email** à l'entreprise (adresse configurée via `config('mail.quote_recipient')`). **Pas de back-office**, pas d'authentification, aucune donnée de devis persistée en base — c'est un flux "fire-and-forget" côté stockage.

## Gestion du contenu (services, chantiers, certifications)

**Approche retenue : Eloquent + seeders idempotents.** Les modèles `Service`, `Chantier`, `Certification` sont alimentés via des seeders (`firstOrCreate`), pas de back-office CRUD. Toute évolution de contenu = modification du seeder + redéploiement. Choisi pour rester cohérent avec les conventions Laravel du projet tout en gardant un périmètre simple (pas d'auth, pas d'UI d'administration), tout en permettant filtres/tris côté serveur sur le portfolio.

## Architecture backend (modules Laravel)

Architecture par domaine métier, conforme à la règle du `CLAUDE.md` (pas d'`app/Models/` à plat) :

```
app/
├── Showcase/                           # Contenu vitrine en lecture seule
│   ├── Models/
│   │   ├── Service.php                 # slug, titre, description, icône
│   │   ├── Chantier.php                 # titre, service_id, secteur, photos, description
│   │   └── Certification.php            # nom, organisme, visuel
│   └── Http/Controllers/
│       ├── ServiceController.php        # index, show
│       ├── PortfolioController.php       # index (filtres via query string)
│       └── CertificationController.php   # index
│
└── Quotes/                             # Demandes de devis
    ├── Actions/
    │   └── SubmitQuoteRequest.php       # construit + dispatch le mail
    ├── Http/
    │   ├── Controllers/QuoteController.php    # store (1 seule méthode)
    │   └── Requests/StoreQuoteRequest.php     # validation
    └── Mail/
        └── NewQuoteRequestMail.php       # Mailable queued
```

**Base de données :**
- `database/migrations/` — tables `services`, `chantiers`, `certifications`. Pas de table pour les devis.
- `database/seeders/` — `ServiceSeeder`, `ChantierSeeder`, `CertificationSeeder`, tous idempotents (`firstOrCreate`).

**Flux devis :** `StoreQuoteRequest` (Form Request, validation) → `QuoteController@store` → `SubmitQuoteRequest` (Action) → `NewQuoteRequestMail` (Mailable queued) envoyé vers l'email entreprise → redirect Inertia avec flash message de succès.

## Architecture frontend (Vue 3 / Inertia)

```
resources/js/
├── pages/
│   ├── Home.vue
│   ├── Services/Index.vue
│   ├── Services/Show.vue
│   ├── Portfolio/Index.vue
│   ├── Certifications/Index.vue
│   └── Devis/Index.vue
├── components/
│   ├── ui/              # Button, Input, Select, Textarea, Badge, Modal (toast succès devis)
│   ├── layout/          # Header (nav), Footer (coordonnées, zone nationale), MobileNav
│   └── showcase/        # ServiceCard, ChantierCard, CertificationBadge, PortfolioFilter
├── composables/
│   └── useQuoteForm.js   # état du formulaire + soumission Inertia
└── layouts/
    └── PublicLayout.vue  # Header + Footer communs à toutes les pages
```

**États UI couverts :**
- Formulaire devis : loading (bouton disabled + spinner), erreurs de validation inline par champ, succès (toast + message de confirmation)
- Portfolio : état vide si aucun chantier ne correspond aux filtres actifs
- Pages de contenu : pas de skeleton nécessaire (rendu Inertia classique, pas de fetch client)

## Gestion des erreurs

- Validation du formulaire devis : erreurs Laravel partagées via Inertia, affichées sous chaque champ concerné
- Échec d'envoi mail (SMTP down) : le job de mail reste en queue et retente (backoff par défaut Laravel) — l'utilisateur voit le message de succès dès que la requête est acceptée, pour ne pas bloquer l'UX sur un problème SMTP transitoire
- Pages 404/500 : vues Inertia personnalisées reprenant le layout public (header/footer)
- Filtres portfolio sans résultat : état vide explicite, pas d'erreur

## Tests

- **Feature tests :** soumission du formulaire devis (cas valide → mail queued + redirect succès ; cas invalide → erreurs 422) ; affichage des pages Services/Portfolio/Certifications (200, contenu issu des seeders)
- **Unit test :** `SubmitQuoteRequest` (construction correcte du Mailable à partir des données validées)
- Pas de tests E2E/Dusk prévus — hors scope pour un site vitrine sans back-office. Validation manuelle du responsive et de l'accessibilité avant livraison (checklist `CLAUDE.md`).

## Contraintes transverses (héritées du CLAUDE.md global)

- Stack : Laravel 13, PHP **≥ 8.4.27** (CVE-2026-109618/109619 — PHP2Shell), Vue 3 Composition API, Tailwind v4, Inertia v3, Docker
- Déploiement : VPS Infine déjà configuré (réseau `sites_network`, reverse proxy Nginx existant) — ce projet s'ajoute aux sites déjà en place, pas de configuration initiale du VPS nécessaire
- `env()` uniquement dans `config/`, `LOG_CHANNEL=stderr` en prod, assets statiques dans `public/`
- Commits Git en français, format `type: description`

## Hors scope (explicitement écarté)

- Back-office / espace d'administration avec authentification
- Upload de fichiers dans le formulaire de devis
- Blog / actualités
- Page "À propos" dédiée
- Multi-langue (site en français uniquement)
