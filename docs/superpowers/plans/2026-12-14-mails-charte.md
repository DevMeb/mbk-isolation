# Mails à la charte — plan d'exécution

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal :** les trois mails du site (notification de demande de devis, devis, facture ou avoir) utilisent un gabarit commun à la charte KM ISOLATION, avec une version texte.

**Architecture :**
- Un gabarit Blade commun dans `resources/views/emails/` : en-tête marine avec le logo PNG négatif, filet orange, corps, pied de page.
- Il est écrit en tableaux HTML avec styles en ligne, comme `resources/views/signature.blade.php`.
- Les trois mails (vues HTML et vues texte) l'utilisent.

**Tech Stack :** Laravel 13 (Mailable, Blade), Playwright en Docker pour l'export du PNG.

**Spec :** `docs/superpowers/specs/2026-12-14-mails-charte-design.md`. La maquette de référence est `.superpowers/maquettes-mail/maquette.html`, en-tête A ; ce fichier est ignoré par git, mais il est lisible localement.

## Global Constraints
- **Couleurs exactes :**
  - marine `#001E36` ;
  - orange du filet `#E8650A` ;
  - orange des boutons et des liens `#C2540A` ;
  - texte secondaire `#4B5A6E` ;
  - fond `#F5F8FA` ;
  - bordures `#D9E1E8` ;
  - texte du pied de page `#B8C4CF`.
- **Mise en page :**
  - largeur 600 px ;
  - Arial ou Helvetica uniquement ;
  - styles en ligne et tableaux (`role="presentation"`) ;
  - aucune balise `<style>` dont dépendrait le rendu, ni police web, ni CSS externe.
- **Logo :** `rtrim(config('app.url'), '/').'/images/marque/km-isolation-logo-negatif-480.png'`, affiché à 150 px de large, avec `alt="{{ config('company.name') }}"`.
- **Échappement :** toute donnée saisie passe par `{{ }}`. Le message seul passe par `{!! nl2br(e(...)) !!}`.
- **À ne pas changer :** les sujets, `replyTo`, `cc`, pièces jointes, `tries` et `backoff` des trois mails.
- **Outils :** PHP uniquement par `~/.local/bin/dphp`. Lancer `npm run build` avant la suite complète.
- **Commits :** en français, au format `type: description`, terminés par :
  `Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>`
  `Claude-Session: https://claude.ai/code/session_014WjrG71iVJgduk4NoRLe6V`

## Review Focus
1. **Message du client contenant du HTML ou des sauts de ligne.** Attendu : le texte est échappé et les sauts de ligne conservés. → Test existant `NewQuoteRequestMailTest::test_mail_renders_readable_labels_and_escapes_message`, à garder vert.
2. **Téléphone saisi avec espaces ou indicatif.** Attendu : un lien `tel:` valide en +33. → Test `test_call_button_uses_international_phone_link` (tâche 1).
3. **Champ entreprise vide.** Attendu : aucune ligne « Entreprise ». → Test `test_company_row_is_hidden_when_empty` (tâche 1).
4. **Avoir (montant négatif, facture d'origine).** Attendu : récapitulatif adapté (montant positif, facture d'origine), sans « Montant à régler » ni « Échéance ». → Test `test_avoir_mail_shows_origin_invoice` (tâche 2).
5. **Téléphone de l'entreprise non renseigné.** Attendu : la signature n'affiche ni « Tél. » vide ni lien vide. → Test `test_signature_hides_missing_phone` (tâche 2).

---

### Task 1: gabarit commun et notification de demande de devis

**Files :**
- Modifier `scripts/brand-assets/exporter.mjs` : ajouter `await rendre('km-isolation-logo-negatif', 480, \`${SRC}/km-isolation-logo-negatif-480.png\`);` à côté de la ligne du PNG de signature.
- Créer `public/images/marque/km-isolation-logo-negatif-480.png`. Le produire avec `bash scripts/brand-assets/render.sh`, puis vérifier que `git status` ne montre aucun autre changement inattendu. Les binaires régénérés à l'identique sont acceptables ; dans le doute, ne commiter que le nouveau PNG et `exporter.mjs`.
- Créer le gabarit commun dans `resources/views/emails/` (composant ou layout, au choix du constructeur), avec :
  - un emplacement pour le corps ;
  - un paramètre « pied interne » ou « pied client ».
- Créer les partiels réutilisables : encadré récapitulatif (liste de paires libellé / valeur), bouton (plein ou contour), signature.
- Modifier `resources/views/emails/quote-request.blade.php` : contenu de la notification selon la spec.
- Créer `resources/views/emails/quote-request-text.blade.php` : version texte.
- Modifier `app/Quotes/Mail/NewQuoteRequestMail.php` :
  - ajouter `->text('emails.quote-request-text')` ;
  - ajouter au constructeur un paramètre optionnel `?\DateTimeInterface $recueLe = null`. Le rendu affiche `($recueLe ?? now())->timezone('Europe/Paris')` au format « 14/12/2026 à 21 h 30 ».
- Test : `tests/Unit/Quotes/NewQuoteRequestMailTest.php`.

**Interfaces :**
- Produit : le gabarit commun et les partiels (récapitulatif, bouton, signature). La tâche 2 les consomme. Le constructeur documente leurs noms et paramètres dans son rapport.
- Signature inchangée pour les appels existants : `new NewQuoteRequestMail(array $data, ?string $serviceTitle = null, ?\DateTimeInterface $recueLe = null)`.

- [ ] **Étape 1 : écrire les tests** dans `NewQuoteRequestMailTest`, avec des données `name` Jean Dupont, `company` Climatech SAS, `phone` « 06 12 34 56 78 », `email` j.dupont@example.com :
  - `test_mail_uses_brand_layout` : le HTML contient `https://kmisolation.com/images/marque/km-isolation-logo-negatif-480.png` (`app.url` configuré à https://kmisolation.com), `#001E36` et `#E8650A` ;
  - `test_reply_button_targets_the_client` : contient `mailto:j.dupont@example.com?subject=` et « Répondre à Jean Dupont » ;
  - `test_call_button_uses_international_phone_link` : contient `href="tel:+33612345678"` ;
  - `test_links_to_admin_requests` : contient `route('admin.demandes.index')` ;
  - `test_company_row_is_hidden_when_empty` : avec `company` vide, ne contient pas « Entreprise » ;
  - `test_mail_has_a_text_version` : `$mail->render()` du texte, via `(new NewQuoteRequestMail(...))->build()` puis lecture de la vue texte, ou `assertSeeInText`, contient « Jean Dupont » et « 06 12 34 56 78 » et ne contient aucune balise `<` ;
  - `test_shows_reception_time_in_paris` : avec `recueLe` = `2026-12-14 20:30:00 UTC`, contient « 14/12/2026 à 21 h 30 ».
- [ ] **Étape 2 : lancer les tests.** Commande : `~/.local/bin/dphp php artisan test --filter=NewQuoteRequestMailTest`. Résultat attendu : les nouveaux tests échouent.
- [ ] **Étape 3 : implémenter.** PNG, gabarit, partiels, vue HTML, vue texte, Mailable.
- [ ] **Étape 4 : relancer.** Commande : `~/.local/bin/dphp php artisan test --filter='NewQuoteRequestMail|SubmitQuoteRequest'`. Résultat attendu : tout passe.
- [ ] **Étape 5 : contrôle visuel.**
  - Écrire le HTML rendu (`$mail->render()`) dans `.superpowers/maquettes-mail/notification.html` avec `dphp php artisan tinker --execute=...`.
  - Le rendre en PNG avec `bash ~/.claude/skills/identite-visuelle/scripts/rendre.sh .superpowers/maquettes-mail/notification.html .superpowers/maquettes-mail/notification.png 700 1100`.
  - Le comparer à la maquette (en-tête A).
- [ ] **Étape 6 : commit.** `feat: notification de demande de devis au gabarit de la charte`

### Task 2: mails de devis, de facture et d'avoir

**Files :**
- Modifier `resources/views/emails/devis.blade.php` et `resources/views/emails/facture.blade.php` : passer au gabarit, pied client, récapitulatif et signature selon la spec. Les textes actuels sont conservés.
- Créer `resources/views/emails/devis-text.blade.php` et `resources/views/emails/facture-text.blade.php`.
- Modifier `app/Billing/Mail/DevisMail.php` et `app/Billing/Mail/FactureMail.php` : `new Content(view: ..., text: ..., with: ...)`.
- Tests : créer `tests/Feature/Billing/MailsCharteTest.php`, avec `RefreshDatabase` et le trait `BillingTestHelpers` (`informationsLegales()`, `devisAccepte()`).

**Interfaces :** consomme le gabarit et les partiels de la tâche 1.

- [ ] **Étape 1 : écrire les tests** dans `MailsCharteTest` (`app.url` https://kmisolation.com ; `company.signature.nom` « MEBARKI Younes » ; `company.phone` « 06 12 34 56 78 ») :
  - `test_devis_mail_uses_brand_layout_and_recap` : le rendu de `DevisMail` contient le PNG négatif, le numéro du devis, « Valable jusqu'au », « MEBARKI Younes » et « kmisolation.com » ;
  - `test_facture_mail_shows_amount_and_due_date` : sur une facture d'acompte (`EmettreFactureAcompte` sur `devisAccepte('taux_20')`, 100000), il contient « Montant à régler » et la date d'échéance au format d/m/Y ;
  - `test_avoir_mail_shows_origin_invoice` : sur un avoir (`EmettreAvoir`, 40000), il contient le numéro de la facture d'origine et « 400,00 » et ne contient ni « Montant à régler » ni « Échéance » ;
  - `test_signature_hides_missing_phone` : avec `company.phone` à null, le rendu du devis ne contient ni « Tél. » ni `tel:` ;
  - `test_billing_mails_have_text_versions` : les vues texte du devis et de la facture se rendent, contiennent le numéro et aucune balise `<`.
- [ ] **Étape 2 : lancer les tests.** Commande : `~/.local/bin/dphp php artisan test --filter=MailsCharteTest`. Résultat attendu : échecs.
- [ ] **Étape 3 : implémenter.**
- [ ] **Étape 4 : relancer la suite complète.** Commande : `npm run build && ~/.local/bin/dphp php artisan test`. Résultat attendu : tout passe (216 tests avant cette branche, plus les nouveaux).
- [ ] **Étape 5 : contrôle visuel.** Même méthode qu'à la tâche 1, pour un devis et une facture ; comparer à la maquette.
- [ ] **Étape 6 : commit.** `feat: mails de devis et de facture au gabarit de la charte`
