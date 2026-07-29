# ImmoClair — Vérifiez avant d'acheter ou de louer

Plateforme immobilière de confiance pour le marché sénégalais et la diaspora. Vente et location de biens vérifiés avec score de clarté documentaire.

## Stack technique

- **Backend** : Laravel 12 (PHP 8.2), Blade + Alpine.js, Laravel Sanctum
- **Base de données** : SQLite (dev), MySQL/PostgreSQL (prod)
- **Frontend** : Blade + Alpine.js v3 + Tailwind CSS v4 + Leaflet/OpenStreetMap
- **Fonts** : Inter + Playfair Display (self-hosted via @fontsource)
- **Assets** : Vite (tout bundlé localement, zéro CDN externe)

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

## Fonctionnalités implémentées

### Authentification et utilisateurs
- Login / Logout avec session sécurisée
- Inscription avec choix de rôle (acheteur, vendeur)
- 5 types de vendeur (promoteur, agence, particulier, mandataire, héritier)
- Récupération de mot de passe par email
- Rate limiting sur tous les endpoints sensibles
- Middleware de contrôle d'accès par rôle
- Vérification vendeur obligatoire avant publication

### Gestion des biens
- Publication complète (photos, documents, géolocalisation)
- Vente ET Location — toggle sur la recherche
- Champs spécifiques location (loyer, caution, charges, meublé, disponibilité)
- Bien en vente, en location, ou les deux
- Validation admin obligatoire avant publication
- Édition/modification (draft et rejected uniquement)

### Recherche et filtres
- Toggle Acheter / Louer
- Recherche texte (titre, description, adresse, ville)
- Filtres : ville, type de bien, budget, score de clarté, meublé
- Tri : récent, score, prix/loyer croissant/décroissant
- Pagination 12 résultats/page

### Score de clarté
- 10 critères pondérés (0-100 points)
- 3 niveaux : Faible (<40), Moyen (40-69), Élevé (≥70)
- Interface vérificateur complète (checkboxes + notes)
- Affichage détaillé côté acheteur

### Interactions
- Demandes de visite (physique, virtuelle, vidéo diaspora)
- Réservations (vente) avec score minimum requis
- Candidatures location (avec situation professionnelle)
- Favoris (AJAX sans rechargement)
- Signalements (7 motifs) avec workflow admin

### Notifications
- Notifications internes en base de données
- Centre de notifications par utilisateur
- Badge compteur non lu dans le header

### Administration
- Dashboard avec statistiques temps réel
- Validation biens (approve/reject avec motif)
- Validation vendeurs (verify/reject/suspend)
- Gestion signalements (investigate, resolve, dismiss, suspend, ban)
- Journal d'audit complet

### Sécurité
- CSRF protection
- Rate limiting endpoints sensibles
- Documents sensibles en stockage privé
- Validation serveur sur tous les formulaires
- Permissions vérifiées par middleware et policies
- Pages d'erreur personnalisées (403, 404, 419, 500)

## Biens de démonstration

| Type | Titre | Prix/Loyer | Statut |
|------|-------|------------|--------|
| Villa | Villa R+1 Almadies — Vue mer | 185M FCFA | Disponible |
| Appartement | Appartement F3 90m² — Plateau | 55M FCFA | Disponible |
| Parcelle | Parcelle viabilisée 400m² — Mbao | 18M FCFA | Disponible |
| Maison | Maison familiale R+0 — Thiès-Nord | 28M FCFA | Disponible |
| Local | Local commercial 120m² — Sandaga | 65M FCFA | Disponible |
| Villa | Villa duplex 350m² — Mermoz | 250M FCFA | Réservé |
| Programme | Résidence Les Jardins de Diamniadio | 35M FCFA | En construction |
| Terrain | Terrain héritage 600m² — Saint-Louis | 12M FCFA | En vérification |

### Biens en location

| Type | Titre | Loyer | Statut |
|------|-------|-------|--------|
| Appartement F3 meublé | Fann Hock | 450 000 FCFA/mois | Disponible |
| Studio étudiant | Point E | 85 000 FCFA/mois | Disponible |
| Bureau standing 150m² | Plateau | 1 200 000 FCFA/mois | Disponible |
| Villa 4 chambres piscine | Ngor | 2 500 000 FCFA/mois | En préavis |
| Appartement F4 (vente ou location) | Sacré-Cœur | 750 000 FCFA/mois ou 95M FCFA | Disponible |

## Configuration email (production)

Le fichier `.env.example` documente 3 options :

1. **Resend** (recommandé) — 3000 emails/mois gratuit
2. **Brevo** — 300 emails/jour gratuit
3. **SMTP générique**

## Checklist déploiement production

- [ ] Configurer `APP_DEBUG=false`
- [ ] Configurer `APP_ENV=production`
- [ ] Générer `APP_KEY` unique
- [ ] Configurer MySQL/PostgreSQL (pas SQLite)
- [ ] Configurer driver email (Resend/Brevo)
- [ ] Configurer HTTPS via reverse proxy
- [ ] Exécuter `php artisan config:cache`
- [ ] Exécuter `php artisan route:cache`
- [ ] Exécuter `php artisan view:cache`
- [ ] Exécuter `npm run build`
- [ ] Faire réviser CGU par juriste

## Architecture extensible

Préparé pour (non implémenté) :
- **Paiement** : colonnes `advance_amount` en place
- **OTP SMS** : table `otp_codes` créée
- **Push notifications** : colonne `fcm_token` en place
- **App mobile Flutter** : API Sanctum prête
- **Stockage cloud** : configuration R2/S3 documentée

## Avertissement légal

> ImmoClair ne remplace pas un notaire, un avocat, un huissier ou les autorités foncières. Le score de clarté est une aide à la décision basée sur les documents fournis — pas une certification officielle. Pour la location, le contrat de bail doit être signé devant un professionnel habilité. Les CGU et politique de confidentialité sont des brouillons à faire relire par un juriste avant mise en production.

## Fichiers de documentation

- `README.md` — Ce fichier
- `DECISIONS.md` — Décisions d'architecture et justifications
- `AUDIT.md` — État réel vérifié du projet, problèmes connus
