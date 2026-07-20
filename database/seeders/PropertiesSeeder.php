<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\PropertyMedia;
use App\Models\Verification;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertiesSeeder extends Seeder
{
    public function run(): void
    {
        $promoteur = User::where('email', 'promoteur@test.sn')->first();
        $agence = User::where('email', 'agence@test.sn')->first();
        $particulier = User::where('email', 'particulier@test.sn')->first();
        $heritier = User::where('email', 'heritier@test.sn')->first();
        $verifier = User::where('email', 'verifier@immoclair.sn')->first();

        $properties = [
            [
                'user_id' => $promoteur->id,
                'title' => 'Villa R+1 Almadies — Vue mer',
                'property_type' => 'villa',
                'seller_type' => 'promoteur',
                'description' => 'Magnifique villa R+1 aux Almadies avec vue panoramique sur l\'océan Atlantique. 4 chambres en suite, 3 salles de bain marbre, piscine à débordement privée, parking sécurisé 3 véhicules. Cuisine équipée Bosch, domotique intégrée, groupe électrogène 15 KVA. Résidence fermée avec gardiennage 24h/24. Titre foncier enregistré, aucune hypothèque. Idéale investissement locatif haut de gamme ou résidence principale.',
                'price' => 185000000,
                'advance_required' => 20000000,
                'payment_terms' => 'negociable',
                'surface_area' => 280,
                'address' => 'Almadies, Rue des Cordonniers',
                'city' => 'Dakar',
                'district' => 'Almadies',
                'latitude' => 14.7298,
                'longitude' => -17.5247,
                'availability' => 'disponible',
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'clarity_score' => 85,
                'clarity_level' => 'eleve',
                'is_featured' => true,
                'views_count' => 234,
                'image' => 'villa-almadies-1',
                'extra_images' => ['villa-almadies-2', 'villa-mermoz-2'],
            ],
            [
                'user_id' => $promoteur->id,
                'title' => 'Appartement F3 90m² — Plateau Centre',
                'property_type' => 'appartement',
                'seller_type' => 'promoteur',
                'description' => 'Appartement F3 de 90m² en plein cœur du Plateau. Immeuble récent 2022 avec ascenseur, interphone vidéo, gardien résidant. Cuisine ouverte américaine, 2 chambres lumineuses, grande terrasse orientée ouest avec vue sur la ville. Titre foncier disponible. Idéal résidence principale ou bureau premium.',
                'price' => 55000000,
                'advance_required' => 8000000,
                'payment_terms' => 'echelonne',
                'surface_area' => 90,
                'address' => 'Plateau, Avenue Léopold Sédar Senghor',
                'city' => 'Dakar',
                'district' => 'Plateau',
                'latitude' => 14.6937,
                'longitude' => -17.4441,
                'availability' => 'disponible',
                'status' => 'published',
                'published_at' => now()->subDays(12),
                'clarity_score' => 75,
                'clarity_level' => 'eleve',
                'is_featured' => false,
                'views_count' => 89,
                'image' => 'appartement-1',
                'extra_images' => ['appartement-2', 'appartement-3'],
            ],
            [
                'user_id' => $agence->id,
                'title' => 'Parcelle viabilisée 400m² — Mbao Extension',
                'property_type' => 'parcelle_viabilisee',
                'seller_type' => 'agence',
                'description' => 'Parcelle de 400m² entièrement viabilisée à Mbao. Eau courante SONES, électricité SENELEC, voie goudronnée devant la parcelle. NICAD disponible, plan cadastral certifié DUA. Quartier calme et résidentiel, 5 minutes de l\'axe VDN, proche marché et école. Idéal construction maison familiale ou investissement.',
                'price' => 18000000,
                'advance_required' => 3000000,
                'payment_terms' => 'comptant',
                'surface_area' => 400,
                'address' => 'Mbao, Cité SICAP Extension',
                'city' => 'Dakar',
                'district' => 'Mbao',
                'latitude' => 14.7517,
                'longitude' => -17.3281,
                'availability' => 'disponible',
                'status' => 'published',
                'published_at' => now()->subDays(3),
                'clarity_score' => 60,
                'clarity_level' => 'moyen',
                'views_count' => 156,
                'image' => 'terrain-mbao',
                'extra_images' => ['terrain-1', 'terrain-2'],
            ],
            [
                'user_id' => $particulier->id,
                'title' => 'Maison familiale R+0 — Thiès-Nord',
                'property_type' => 'maison',
                'seller_type' => 'particulier',
                'description' => 'Grande maison de plain-pied à Thiès-Nord. 5 pièces dont 3 chambres, 2 salles de bain carrelées, salon séparé, grande cuisine fonctionnelle. Cour intérieure de 80m² avec jardin, portail électrique, fosse septique. Quartier résidentiel calme proche de toutes commodités. Propriétaire direct, pas d\'intermédiaire. Documents complets disponibles.',
                'price' => 28000000,
                'advance_required' => null,
                'payment_terms' => 'negociable',
                'surface_area' => 180,
                'address' => 'Thiès-Nord, Quartier Médina',
                'city' => 'Thiès',
                'district' => 'Médina',
                'latitude' => 14.7956,
                'longitude' => -16.9254,
                'availability' => 'disponible',
                'status' => 'published',
                'published_at' => now()->subDays(8),
                'clarity_score' => 45,
                'clarity_level' => 'moyen',
                'views_count' => 67,
                'image' => 'maison-thies-1',
                'extra_images' => ['maison-thies-2'],
            ],
            [
                'user_id' => $agence->id,
                'title' => 'Local commercial 120m² — Sandaga',
                'property_type' => 'local_commercial',
                'seller_type' => 'agence',
                'description' => 'Local commercial de 120m² en rez-de-chaussée à Sandaga, l\'une des artères commerciales les plus fréquentées de Dakar. Façade principale de 12m, double entrée, électricité trifasée, climatisation réversible incluse. Idéal boutique, showroom, agence bancaire ou bureau. Bail commercial 3-6-9 renouvelable.',
                'price' => 65000000,
                'advance_required' => 10000000,
                'payment_terms' => 'negociable',
                'surface_area' => 120,
                'address' => 'Sandaga, Rue Vincens',
                'city' => 'Dakar',
                'district' => 'Sandaga',
                'latitude' => 14.6892,
                'longitude' => -17.4392,
                'availability' => 'disponible',
                'status' => 'published',
                'published_at' => now()->subDays(20),
                'clarity_score' => 70,
                'clarity_level' => 'eleve',
                'views_count' => 112,
                'image' => 'local-commercial-1',
                'extra_images' => ['local-commercial-2'],
            ],
            [
                'user_id' => $heritier->id,
                'title' => 'Terrain héritage 600m² — Saint-Louis Sor',
                'property_type' => 'terrain',
                'seller_type' => 'heritier',
                'description' => 'Terrain de 600m² en succession familiale à Saint-Louis. Acte de notoriété obtenu auprès du notaire Me Mbaye. 3 héritiers en accord signé devant notaire. Situation dégagée, accès route principale bitumée, eau et électricité disponibles dans la rue. Dossier en cours de finalisation.',
                'price' => 12000000,
                'advance_required' => null,
                'payment_terms' => 'negociable',
                'surface_area' => 600,
                'address' => 'Saint-Louis, Quartier Sor',
                'city' => 'Saint-Louis',
                'district' => 'Sor',
                'latitude' => 16.0139,
                'longitude' => -16.4896,
                'availability' => 'en_verification',
                'status' => 'pending',
                'clarity_score' => 20,
                'clarity_level' => 'faible',
                'views_count' => 23,
                'image' => 'terrain-2',
            ],
            [
                'user_id' => $promoteur->id,
                'title' => 'Résidence Les Jardins de Diamniadio — 48 logements',
                'property_type' => 'programme_immobilier',
                'seller_type' => 'promoteur',
                'description' => 'Nouveau programme résidentiel de 48 logements à Diamniadio, ville nouvelle à 30km de Dakar. Livraison prévue T2 2026. F2 (55m²), F3 (80m²) et F4 (110m²) disponibles. Matériaux certifiés NFS, normes parasismiques, toiture métallique isolée. Financement bancaire partenaire disponible (CBAO, SGBS, BHS). Titre foncier global + lots individuels à la livraison. Quartier résidentiel sécurisé avec espaces verts.',
                'price' => 35000000,
                'advance_required' => 5000000,
                'payment_terms' => 'echelonne',
                'surface_area' => 85,
                'address' => 'Diamniadio, Zone Résidentielle C',
                'city' => 'Diamniadio',
                'district' => 'Zone C',
                'latitude' => 14.7183,
                'longitude' => -17.1812,
                'availability' => 'en_construction',
                'status' => 'published',
                'published_at' => now()->subDays(30),
                'clarity_score' => 80,
                'clarity_level' => 'eleve',
                'is_featured' => true,
                'views_count' => 301,
                'image' => 'programme-1',
                'extra_images' => ['programme-2', 'appartement-2'],
            ],
            [
                'user_id' => $agence->id,
                'title' => 'Villa duplex 350m² — Mermoz (réservée)',
                'property_type' => 'villa',
                'seller_type' => 'agence',
                'description' => 'Villa duplex de standing à Mermoz. 350m² habitables sur terrain 600m², 5 chambres en suite, salon double hauteur, piscine chauffée, dépendance gardien, 3 garages. Dossier complet : titre foncier, certificat de non-gage, plans architecte visés. Déjà réservée — fiche visible pour transparence et liste d\'attente.',
                'price' => 250000000,
                'payment_terms' => 'comptant',
                'surface_area' => 350,
                'address' => 'Mermoz, Rue 4',
                'city' => 'Dakar',
                'district' => 'Mermoz',
                'latitude' => 14.7128,
                'longitude' => -17.4891,
                'availability' => 'reserve',
                'status' => 'published',
                'published_at' => now()->subDays(45),
                'clarity_score' => 90,
                'clarity_level' => 'eleve',
                'views_count' => 445,
                'image' => 'villa-mermoz-1',
                'extra_images' => ['villa-mermoz-2'],
            ],
        ];

        foreach ($properties as $data) {
            $mainImage = $data['image'];
            $extraImages = $data['extra_images'] ?? [];
            unset($data['image'], $data['extra_images']);

            $property = Property::create($data);

            // Attach main photo
            $mainPath = "properties/demo/{$mainImage}.jpg";
            if (file_exists(storage_path("app/public/{$mainPath}"))) {
                PropertyMedia::create([
                    'property_id' => $property->id,
                    'media_type' => 'photo',
                    'file_path' => $mainPath,
                    'original_name' => "{$mainImage}.jpg",
                    'is_cover' => true,
                    'sort_order' => 0,
                ]);
            }

            // Attach extra photos
            foreach ($extraImages as $i => $extra) {
                $path = "properties/demo/{$extra}.jpg";
                if (file_exists(storage_path("app/public/{$path}"))) {
                    PropertyMedia::create([
                        'property_id' => $property->id,
                        'media_type' => 'photo',
                        'file_path' => $path,
                        'original_name' => "{$extra}.jpg",
                        'is_cover' => false,
                        'sort_order' => $i + 1,
                    ]);
                }
            }

            // Create verification for published/scored properties
            if ($property->status === 'published' && $property->clarity_score > 0) {
                $score = $property->clarity_score;
                Verification::create([
                    'property_id' => $property->id,
                    'verifier_id' => $verifier->id,
                    'status' => 'approved',
                    'has_titre_foncier' => $score >= 60,
                    'has_cadastral_plan' => $score >= 50,
                    'has_owner_id' => $score >= 40,
                    'has_valid_mandat' => $property->seller_type === 'agence',
                    'has_no_mortgage' => $score >= 70,
                    'has_building_permit' => in_array($property->property_type, ['villa', 'appartement', 'programme_immobilier']),
                    'seller_identity_verified' => $score >= 50,
                    'no_dispute_found' => $score >= 60,
                    'docs_consistent' => $score >= 60,
                    'location_verified' => true,
                    'score' => $score,
                    'level' => $property->clarity_level,
                    'summary' => 'Vérification documentaire complète effectuée par l\'équipe ImmoClair. Dossier conforme.',
                    'assigned_at' => now()->subDays(rand(2, 10)),
                    'completed_at' => now()->subDays(rand(1, 5)),
                ]);
            }
        }
    }
}
