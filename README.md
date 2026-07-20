# ImmoClair — Vérifiez avant d'acheter

Plateforme immobilière digitale de confiance pour le marché sénégalais et la diaspora.

## Stack

- **Backend** : Laravel 12 (PHP 8.2), Blade + Alpine.js, Laravel Sanctum
- **Base de données** : SQLite (dev) — configurable MySQL/PostgreSQL via `.env`
- **Frontend** : Blade + Alpine.js v3 + Tailwind CSS v4 + Leaflet/OpenStreetMap
- **Fonts** : Inter + Playfair Display (self-hosted via @fontsource — aucun CDN externe)
- **Assets** : Vite (tout bundlé localement, zéro dépendance CDN tiers)

## Installation

```bash
cd immoclair
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
npm run build
php artisan serve
```

Accéder à : http://localhost:8000

## Comptes de démonstration

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Administrateur | admin@immoclair.sn | password |
| Vérificateur | verifier@immoclair.sn | password |
| Vendeur (Promoteur) ✓ | promoteur@test.sn | password |
| Vendeur (Agence) ✓ | agence@test.sn | password |
| Vendeur (Particulier) ✓ | particulier@test.sn | password |
| Vendeur (Mandataire, en attente) | mandataire@test.sn | password |
| Vendeur (Héritier, en attente) | heritier@test.sn | password |
| Acheteur | acheteur@test.sn | password |
| Acheteur (diaspora) | diaspora@test.sn | password |
| Partenaire (Notaire) | notaire@test.sn | password |

## Modules implémentés

- Authentification (email/password, rôles, redirection par profil)
- Inscription avec sélection de rôle et type de vendeur (5 sous-types)
- Contrôle d'accès strict par rôle (middleware custom)
- Publication de biens (photos, documents, localisation carte)
- Validation manuelle admin obligatoire avant publication
- Règles de contrôle différenciées par type de vendeur
- Recherche + filtres (ville, type, budget, score de clarté, vendeur)
- Score de clarté (10 critères pondérés, score 0–100, niveaux Faible/Moyen/Élevé)
- Interface vérificateur (grille de notation, résumé, compléments demandés)
- Demandes de visite (physique / virtuelle / vidéo diaspora)
- Réservations avec vérification de score minimum
- Signalements d'annonces (7 motifs)
- Notifications internes (type + morphs)
- Journal d'audit complet (toutes actions critiques)
- Tableau de bord admin avec statistiques temps réel
- Tableau de bord vendeur (stats, annonces, visites en attente)
- Tableau de bord vérificateur
- Mention légale visible sur chaque fiche bien + footer
- CGU et politique de confidentialité (brouillons)
- Favoris (AJAX sans rechargement)

## Architecture extensible prévue pour

- Paiement (Wave, Orange Money, carte) — colonnes `advance_amount` prêtes
- Signature électronique — table reservations structurée
- OTP SMS — table `otp_codes` prête
- Rapports PDF — données de scoring structurées
- App mobile Flutter — même API Laravel + Sanctum tokens
- Cloudflare R2 — adapter Storage Laravel configurable

## Avertissement légal

> ImmoClair ne remplace pas un notaire, un avocat ou les autorités foncières. Le score de clarté est une aide à la décision basée sur les documents fournis — pas une certification officielle. Les CGU et politique de confidentialité sont des brouillons à faire relire par un juriste avant mise en production.
