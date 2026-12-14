# Mails à la charte KM ISOLATION — conception (courte)

Date : 14/12/2026 · Branche : `feat/mails-charte`

## Intention
Les trois mails du site sont aujourd'hui en texte brut, sans aucune mise en forme :
- la notification « Nouvelle demande de devis », reçue par le gérant ;
- l'envoi d'un devis au client ;
- l'envoi d'une facture ou d'un avoir au client.

Mehdi veut un **modèle commun à la charte**. Deux raisons :
- l'image de l'entreprise : les clients reçoivent les devis et les factures ;
- l'efficacité de la notification : boutons d'action.

Maquette validée (image envoyée à Mehdi le 14/12/2026) : **en-tête A**, bleu marine avec le logo en blanc.

## Approches
- **A. Retenue : gabarit Blade maison**, en tableaux HTML avec styles en ligne. C'est la technique de `/signature`, déjà éprouvée sur iPhone et dans Gmail.
- B. Mails « markdown » de Laravel avec un thème : écartée. On garde la structure de Laravel et il faut se battre contre le thème par défaut.
- C. MJML : écartée. Il ajoute un outil et une étape de compilation, ce qui est disproportionné pour trois mails.

## Ce qui est décidé
- **Gabarit commun.** Il est utilisé par les trois mails :
  - conteneur de 600 px sur fond `#F5F8FA` ;
  - en-tête `#001E36` avec le logo négatif en PNG, puis un filet orange `#E8650A` de 4 px ;
  - corps blanc ;
  - pied de page `#001E36`.
  - Uniquement des tableaux et des styles en ligne, police Arial. Aucune police web ni CSS externe.
- **Logo.** Image hébergée par son URL absolue (`config('app.url')`), comme dans la signature. Un nouveau `public/images/marque/km-isolation-logo-negatif-480.png` est produit par `exporter.mjs`, à côté du PNG de signature. Le `alt="KM ISOLATION"` reste lisible (blanc, gras) si les images sont bloquées.
- **Pied de page client** (devis, facture) : « KM ISOLATION — Calorifuge et isolation des gaines de ventilation », `config('company.area')`, lien vers le site.
- **Pied de page interne** (notification) : « Mail automatique envoyé par le site kmisolation.com. Répondre à ce mail écrit directement au client. »
- **Notification**, contenu de la maquette :
  - titre « Nouvelle demande de devis » ;
  - date et heure de réception (Europe/Paris) ;
  - encadré récapitulatif : nom, entreprise si renseignée, type de client, service (« Non précisé » à défaut), lieu, téléphone, e-mail ;
  - « Message du client », dans un encadré à filet orange, avec les sauts de ligne conservés et le texte échappé ;
  - bouton plein `#C2540A` « Répondre à {nom} » : un `mailto:` vers le client, avec le sujet « Votre demande de devis — KM ISOLATION » ;
  - bouton contour « Appeler » : un lien `tel:` construit par `Telephone::lien` ;
  - lien « Créer le devis dans l'espace de gestion → », vers `route('admin.demandes.index')` en URL absolue.

  Sujet, `replyTo` et file d'attente inchangés.
- **Devis et facture** :
  - le texte actuel est conservé, mis en forme ;
  - un récapitulatif en encadré : pour un devis, numéro, chantier, « Valable jusqu'au » ; pour une facture, numéro, montant à régler, échéance ; pour un avoir, numéro, montant, facture d'origine ;
  - un bloc signature (filet orange, `company.signature.nom` et `titre`, téléphone et e-mail de `config('company.*')`, chacun affiché seulement s'il est renseigné).

  Sujets, copies, `replyTo` et pièces jointes inchangés.
- **Version texte.** Chaque mail reçoit aussi une version texte (`text/plain`) au contenu équivalent. Cela aide la délivrabilité : un mail sans version texte est pénalisé par les filtres. C'est mon choix.
- **Échappement.** Toutes les données saisies par le client passent par `{{ }}`. Seul `nl2br(e(...))` est autorisé pour le message.

## Hors périmètre
- Le mail de réinitialisation de mot de passe et les mails système de Laravel, s'il y en a.
- Le mode sombre spécifique : l'en-tête marine reste lisible tel quel.
- Le contenu ou le sujet des mails, au-delà de ce qui est décrit ici.

## Laissé au constructeur
- La forme du gabarit : composant Blade `<x-mail.…>` ou `@extends`.
- Le découpage en partiels (signature, encadré récapitulatif, bouton).
- Les noms des vues texte.

## Vérification
- Tests qui rendent chacun des trois mails et vérifient :
  - le logo négatif en URL absolue ;
  - le bouton « Répondre à » avec le `mailto:` du client ;
  - le lien `tel:` ;
  - le lien vers `admin/demandes` ;
  - l'échappement d'un message contenant du HTML ;
  - l'absence de ligne « Entreprise » si elle est vide ;
  - la présence d'une version texte ;
  - le récapitulatif d'un avoir.
- Contrôle visuel : capture des trois mails rendus, comparée à la maquette validée.
