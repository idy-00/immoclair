# DECISIONS.md — Décisions d'architecture ImmoClair

## Stack frontend : Blade + Alpine.js + Tailwind CSS

**Décision** : Blade/Alpine/Tailwind plutôt que React/Vue séparé.

**Justification** : Une SPA séparée aurait ajouté une couche API + CORS + hydratation sans bénéfice pour ce type de plateforme. Blade + Alpine couvre les besoins interactifs (formulaires accordion, galerie, favoris AJAX, carte) avec zéro build complexity côté React. La recherche à facettes est gérée par rechargement de page (comportement attendu, indexable SEO). Si une app mobile Flutter consomme l'API plus tard, les endpoints Sanctum sont déjà disponibles.

## Aucun CDN externe (fonts, Leaflet, scripts)

**Décision** : Tous les assets sont bundlés via Vite (@fontsource, leaflet npm package).

**Justification** : CDNs tiers exposent à l'injection de scripts compromis (supply chain). Le plugin security-guidance a confirmé ce risque sur le layout initial. En self-hébergeant via npm, on élimine la surface d'attaque sans SRI à maintenir manuellement.

## Base de données : SQLite en dev, MySQL-compatible en prod

**Décision** : SQLite pour le dev local (zéro configuration), schéma écrit pour être 100% compatible MySQL.

**Justification** : Permet l'installation en une commande sans serveur MySQL. Le `.env` de prod pointera vers MySQL Hostinger ou autre. Toutes les migrations utilisent des types portables (string, text, decimal, json).

## Scoring de clarté : 10 critères pondérés (0–100)

| Critère | Poids |
|---------|-------|
| Titre foncier | 25 pts |
| Identité propriétaire | 15 pts |
| Plan cadastral | 10 pts |
| Mandat de vente valide | 10 pts |
| Absence d'hypothèque | 10 pts |
| Identité vendeur vérifiée | 10 pts |
| Aucun litige connu | 10 pts |
| Cohérence documentaire | 5 pts |
| Localisation confirmée | 3 pts |
| Permis de construire | 2 pts |

**Justification** : Le titre foncier pèse 25% car c'est le document fondamental de la propriété foncière au Sénégal. Les critères d'identité et d'absence de litiges ont un poids élevé car ce sont les risques les plus fréquents pour les acheteurs. Les seuils : Faible < 40, Moyen 40–69, Élevé ≥ 70.

## Identité visuelle

**Palette** :
- Bleu marine #1B3A6B (primaire) — sérieux, confiance, institutionnel
- Or #C9A84C (accent) — prestige, patrimoine, sénégalais/africain sans cliché
- Vert #2D7D46 (score élevé) — confiance, validation
- Amber #D97706 (score moyen) — prudence
- Rouge #DC2626 (score faible/alerte) — risque

**Typographie** : Playfair Display (serif, titres) pour l'autorité et le registre immobilier premium + Inter (sans-serif, corps) pour la lisibilité et le côté tech moderne.

**Justification** : Le bleu marine évite le rouge/vert "fintech générique" et ancre la plateforme dans un registre institutionnel (foncier, juridique). L'or est la couleur de la réussite dans la culture sénégalaise sans être un cliché africain touristique.

## Validation manuelle obligatoire pour tous les vendeurs

**Décision** : Aucun bien n'est publié automatiquement — validation admin requise.

**Justification** : Le produit repose sur la confiance. Une publication automatique viderait le scoring de son sens. Les acheteurs doivent pouvoir se fier au fait que chaque bien visible a été examiné par un humain.

## Table `app_notifications` custom vs notifications Laravel natives

**Décision** : Table custom `app_notifications` avec morphs, plutôt que `DatabaseNotification` de Laravel.

**Justification** : Les notifications Laravel natives sont couplées à la colonne `id` UUID string et au polymorphisme via la classe notifiable. Ici on a besoin de stocker le `fcm_token` pour la préparation Firebase et de typer finement les notifications pour le frontend. La table custom est plus simple à requêter et à étendre.

## SQLite : pas de full-text search natif

**Note** : Les recherches utilisent `LIKE %...%` acceptable pour les volumes actuels. En production MySQL, on pourra ajouter un index FULLTEXT sur `properties(title, description, address)` sans changer le code applicatif.

## App mobile : non construite dans cette version

**Décision** : Plateforme web complète et responsive uniquement.

**Justification** : Conforme aux instructions. L'API Laravel + Sanctum est déjà prête pour une app Flutter. Priorité Android confirmée (marché sénégalais).
