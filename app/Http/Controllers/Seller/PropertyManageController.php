<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyMedia;
use App\Models\PropertyDocument;
use App\Models\AuditLog;
use App\Models\AppNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PropertyManageController extends Controller
{
    public function index()
    {
        $properties = Property::where('user_id', auth()->id())
            ->with('coverPhoto')->latest()->paginate(10);
        return view('seller.properties.index', compact('properties'));
    }

    public function create()
    {
        return view('seller.properties.create');
    }

    public function store(Request $request)
    {
        $transactionType = $request->input('transaction_type', 'vente');

        $rules = [
            'title' => 'required|string|max:255',
            'property_type' => 'required|string',
            'transaction_type' => 'required|in:vente,location,vente_location',
            'description' => 'required|string|min:50',
            'surface_area' => 'nullable|numeric|min:0',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'district' => 'nullable|string|max:100',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'photos' => 'nullable|array',
            'photos.*' => 'image|max:5120',
            'documents' => 'nullable|array',
            'documents.*' => 'file|max:10240|mimes:pdf,jpg,jpeg,png',
            'doc_types' => 'nullable|array',
            'doc_types.*' => 'in:titre_foncier,bail,nicad,plan_cadastral,autorisation_construire,autorisation_vendre,mandat_vente,mandat_gestion_locative,procuration,piece_identite_proprietaire,certificat_heredite,acte_notoriete,compromis_vente,permis_construire,attestation_conformite,other',
        ];

        if (in_array($transactionType, ['vente', 'vente_location'])) {
            $rules['price'] = 'required|numeric|min:0';
            $rules['advance_required'] = 'nullable|numeric|min:0';
            $rules['payment_terms'] = 'nullable|in:comptant,echelonne,negociable';
        }

        if (in_array($transactionType, ['location', 'vente_location'])) {
            $rules['monthly_rent'] = 'required|numeric|min:0';
            $rules['deposit_months'] = 'nullable|integer|min:0';
            $rules['lease_duration_months'] = 'nullable|integer|min:1';
            $rules['furnished'] = 'nullable|boolean';
            $rules['charges_included'] = 'nullable|boolean';
            $rules['charges_detail'] = 'nullable|string|max:500';
            $rules['available_from'] = 'nullable|date';
            $rules['tenant_type_preferred'] = 'nullable|in:any,particulier,entreprise,etudiant';
        }

        $validated = $request->validate($rules);

        $user = auth()->user();

        $propertyData = [
            'user_id' => $user->id,
            'seller_type' => $user->seller_type,
            'slug' => Str::slug($validated['title']) . '-' . uniqid(),
            'status' => 'pending',
            'availability' => 'en_verification',
            'title' => $validated['title'],
            'property_type' => $validated['property_type'],
            'transaction_type' => $validated['transaction_type'],
            'description' => $validated['description'],
            'surface_area' => $validated['surface_area'] ?? null,
            'address' => $validated['address'],
            'city' => $validated['city'],
            'district' => $validated['district'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
        ];

        if (in_array($transactionType, ['vente', 'vente_location'])) {
            $propertyData['price'] = $validated['price'];
            $propertyData['advance_required'] = $validated['advance_required'] ?? null;
            $propertyData['payment_terms'] = $validated['payment_terms'] ?? 'negociable';
        }

        if (in_array($transactionType, ['location', 'vente_location'])) {
            $propertyData['monthly_rent'] = $validated['monthly_rent'];
            $propertyData['deposit_months'] = $validated['deposit_months'] ?? 2;
            $propertyData['lease_duration_months'] = $validated['lease_duration_months'] ?? 12;
            $propertyData['furnished'] = $request->boolean('furnished');
            $propertyData['charges_included'] = $request->boolean('charges_included');
            $propertyData['charges_detail'] = $validated['charges_detail'] ?? null;
            $propertyData['available_from'] = $validated['available_from'] ?? null;
            $propertyData['tenant_type_preferred'] = $validated['tenant_type_preferred'] ?? 'any';
        }

        $property = Property::create($propertyData);

        // Store photos
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $i => $photo) {
                $path = $photo->store('properties/' . $property->id . '/photos', 'public');
                PropertyMedia::create([
                    'property_id' => $property->id,
                    'media_type' => 'photo',
                    'file_path' => $path,
                    'original_name' => $photo->getClientOriginalName(),
                    'is_cover' => $i === 0,
                    'sort_order' => $i,
                ]);
            }
        }

        // Store documents
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $i => $doc) {
                $path = $doc->store('properties/' . $property->id . '/documents', 'local');
                PropertyDocument::create([
                    'property_id' => $property->id,
                    'user_id' => $user->id,
                    'doc_type' => $request->doc_types[$i] ?? 'other',
                    'file_path' => $path,
                    'original_name' => $doc->getClientOriginalName(),
                    'is_sensitive' => true,
                ]);
            }
        }

        AuditLog::record('property.created', $property);

        // Notify admins
        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            AppNotification::send($admin->id, 'Nouveau bien à valider',
                "Le bien \"{$property->title}\" attend validation.", 'property_published', $property);
        }

        return redirect()->route('seller.properties.show', $property)
            ->with('success', 'Bien soumis avec succès. En attente de validation administrateur.');
    }

    public function show(Property $property)
    {
        $this->authorizeProperty($property);
        $property->load(['media', 'documents', 'verification', 'visitRequests.buyer', 'reservations.buyer']);
        return view('seller.properties.show', compact('property'));
    }

    public function edit(Property $property)
    {
        $this->authorizeProperty($property);
        if ($property->status === 'published') {
            return back()->with('error', 'Un bien publié ne peut pas être modifié directement. Contactez le support.');
        }
        return view('seller.properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $this->authorizeProperty($property);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'price' => 'required|numeric|min:0',
            'advance_required' => 'nullable|numeric',
            'payment_terms' => 'required|in:comptant,echelonne,negociable',
            'surface_area' => 'nullable|numeric',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'district' => 'nullable|string|max:100',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $old = $property->toArray();
        $property->update($validated);
        AuditLog::record('property.updated', $property, $old, $validated);

        return redirect()->route('seller.properties.show', $property)
            ->with('success', 'Bien mis à jour.');
    }

    public function addDocument(Request $request, Property $property)
    {
        $this->authorizeProperty($property);
        $validDocTypes = 'titre_foncier,bail,nicad,plan_cadastral,autorisation_construire,autorisation_vendre,mandat_vente,procuration,piece_identite_proprietaire,certificat_heredite,acte_notoriete,compromis_vente,permis_construire,attestation_conformite,other';
        $request->validate([
            'document' => 'required|file|max:10240|mimes:pdf,jpg,jpeg,png',
            'doc_type' => 'required|in:' . $validDocTypes,
        ]);

        $file = $request->file('document');
        $path = $file->store('properties/' . $property->id . '/documents', 'local');

        PropertyDocument::create([
            'property_id' => $property->id,
            'user_id' => auth()->id(),
            'doc_type' => $request->doc_type,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'is_sensitive' => true,
        ]);

        AuditLog::record('document.added', $property);

        return back()->with('success', 'Document ajouté avec succès.');
    }

    public function destroy(Property $property)
    {
        $this->authorizeProperty($property);

        if ($property->status === 'published') {
            return back()->with('error', 'Un bien publié ne peut pas être supprimé. Contactez le support.');
        }

        AuditLog::record('property.deleted', $property);

        $property->delete();

        return redirect()->route('seller.properties.index')
            ->with('success', 'Bien supprimé avec succès.');
    }

    private function authorizeProperty(Property $property): void
    {
        if ($property->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
