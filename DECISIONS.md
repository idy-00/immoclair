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

---

## Extension location de biens (v1.1)

### Structure vente/location dans le modèle de données

**Décision** : Un champ `transaction_type` enum ('vente', 'location', 'vente_location') plutôt qu'une table pivot.

**Justification** : La majorité des biens sont soit en vente soit en location. Le cas "vente ou location" (promoteur proposant les deux options) reste minoritaire. Un champ simple évite la complexité d'une table pivot tout en couvrant ce cas. Les filtres de recherche restent performants avec un simple WHERE sur enum.

### Champs spécifiques location

| Champ | Type | Description |
|-------|------|-------------|
| monthly_rent | decimal(12,0) | Loyer mensuel en FCFA |
| charges_included | boolean | Charges comprises dans le loyer |
| charges_detail | text | Détail des charges (eau, électricité, etc.) |
| deposit_months | integer | Caution en nombre de mois de loyer |
| lease_duration_months | integer | Durée standard du bail proposée |
| furnished | boolean | Bien meublé ou non |
| available_from | date | Date de disponibilité |
| tenant_type_preferred | enum | Profil locataire souhaité (any, particulier, entreprise, etudiant) |

### Adaptation des statuts de disponibilité

**Ajouts** : 'loue' (bien actuellement loué), 'en_preavis' (locataire en préavis de départ).

**Justification** : Permet d'afficher un bien en location dont le locataire actuel est en préavis — utile pour anticiper et réduire la vacance locative.

### Score de clarté — même pondération vente/location

**Décision** : Les 10 critères existants et leur pondération restent identiques pour la location.

**Justification** : Les critères de vérification sont tout aussi pertinents pour un bailleur : titre foncier (ou mandat de gestion), identité du propriétaire, absence d'hypothèque, cohérence documentaire. Un locataire a autant besoin de confiance dans la légitimité du bailleur qu'un acheteur. Le mandat de vente devient "mandat de gestion locative" pour les agences/mandataires en location.

### Rôle "locataire" = rôle "acheteur" existant

**Décision** : Pas de nouveau rôle. Le rôle 'buyer' couvre désormais acheteur ET locataire potentiel.

**Justification** : Les parcours sont identiques : recherche, favoris, visite, demande (réservation ou candidature location). Créer un rôle distinct aurait complexifié les permissions sans bénéfice fonctionnel. L'interface s'adapte contextuellement selon le type de bien consulté.

### Demande de location vs Réservation

**Décision** : Réutilisation du workflow de réservation avec adaptation contextuelle des libellés.

**Justification** : La mécanique est identique (score minimum requis, validation par le bailleur/vendeur). Le formulaire de demande de location demande la situation professionnelle plutôt que le montant d'avance.

### Fonctionnalités NON implémentées (futures phases)

- Encaissement automatique des loyers
- Quittances automatiques
- Gestion des incidents/maintenance
- Renouvellement automatique de bail
- État des lieux numérique avancé

**Justification** : Scope explicitement exclu de cette phase. L'architecture ne bloque pas ces futures évolutions — la table reservations peut être étendue pour le suivi de bail.

---

## Mise en production (v1.2)

### Récupération de mot de passe

**Décision** : Implémentation custom plutôt que `laravel/fortify` ou `breeze`.

**Justification** : Le projet utilise déjà des contrôleurs auth custom. Ajouter Fortify aurait créé des conflits de routes et de logique. Les 4 fichiers (2 contrôleurs, 2 vues, 1 email) couvrent le besoin sans dépendance supplémentaire. Token stocké hashé dans `password_reset_tokens`, expire après 60 minutes.

### Service d'email recommandé

**Décision** : Resend en priorité, Brevo en alternative.

| Service | Free tier | Avantages |
|---------|-----------|-----------|
| Resend | 3000/mois | API moderne, SDK Laravel natif, deliverability élevée |
| Brevo | 300/jour (~9000/mois) | SMTP classique, pas de SDK requis, solution européenne |

**Justification** : Pour un lancement Sénégal avec volume modéré, le free tier Resend ou Brevo suffit largement. Pas besoin de payer. Les deux ont une bonne deliverability vers les FAI africains.

### Pages d'erreur personnalisées

**Décision** : Vues Blade dans `resources/views/errors/` (403, 404, 419, 500).

**Justification** : En production avec `APP_DEBUG=false`, Laravel utilise automatiquement ces vues. Elles maintiennent l'identité visuelle et ne révèlent aucune information technique.

### Rate limiting étendu

**Décision** : Throttle ajouté sur les endpoints à risque de spam/abus.

| Endpoint | Limite | Justification |
|----------|--------|---------------|
| Login | 5/min | Bruteforce |
| Register | 10/5min | Création massive comptes |
| Password email | 3/min | Spam de reset |
| Favoris | 30/min | Bot spam |
| Visites | 10/5min | Spam vendeurs |
| Réservations | 5/5min | Abus réservation |
| Signalements | 5/10min | Faux signalements |

### Index base de données

**Décision** : Index ajoutés sur les colonnes de filtrage et jointure fréquentes.

**Colonnes indexées** :
- `properties`: status, city, transaction_type, availability, clarity_level, property_type, published_at
- `users`: role, status
- `app_notifications`: (user_id, read)
- `visit_requests`, `reservations`, `reports`: status

**Justification** : SQLite tolère l'absence d'index sur petits volumes, mais MySQL/PostgreSQL en production bénéficieront significativement de ces index pour les recherches à facettes.

### Compatibilité MySQL

**Note** : Le schéma utilise des ENUM Laravel qui sont traduits en VARCHAR avec contraintes CHECK sur SQLite, et en vrais ENUM sur MySQL. Les migrations ont été écrites pour être portables. Un test sur MySQL réel est recommandé avant mise en production.

### Stockage des documents sensibles

**Décision** : Disque `local` (non public) pour les documents, téléchargement via contrôleur avec vérification d'accès.

**Justification** : Les documents fonciers et identités ne doivent jamais être accessibles par URL directe. Le `DocumentController@download` vérifie que l'utilisateur est propriétaire, admin ou vérificateur avant de servir le fichier.

### Double authentification (2FA) pour mandataires et héritiers

**Décision** : OTP par email obligatoire à chaque connexion pour les vendeurs de type `mandataire` ou `heritier`.

**Justification** : Ces profils représentent un risque accru de fraude immobilière :
- **Mandataires** : peuvent agir au nom d'un propriétaire absent, avec un mandat potentiellement révoqué ou falsifié
- **Héritiers** : les successions non réglées génèrent la majorité des litiges fonciers au Sénégal

La 2FA ajoute une couche de vérification d'identité à chaque session. Un code à 6 chiffres est envoyé par email, valable 10 minutes. Les autres types de vendeurs (promoteur, agence, particulier) ne sont pas concernés car leur légitimité est plus facilement vérifiable (RCCM, siège social, etc.).

**Implémentation** :
- `TwoFactorController` gère la génération, vérification et renvoi de codes
- Table `otp_codes` avec expiration et marquage `used`
- LoginController détecte le seller_type et redirige vers le flow 2FA
- Les codes précédents non utilisés sont invalidés à chaque nouveau code

**Alternative rejetée** : SMS OTP. Plus fiable pour l'identité (numéro = personne), mais :
1. Coût récurrent (Orange SMS API, Twilio)
2. Complexité technique (gateway, erreurs réseau, délais)
3. L'email est suffisant pour cette phase — amélioration SMS possible ultérieurement
