<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\SellerDocument;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = SellerDocument::where('user_id', auth()->id())
            ->latest()->get();

        return view('seller.documents.index', compact('documents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doc_type' => 'required|in:id_card,passport,driving_license,registre_commerce,ninea,mandat_vente,procuration,certificat_heredite,acte_notoriete',
            'document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $file = $request->file('document');
        $path = $file->store('seller_documents/' . auth()->id(), 'local');

        SellerDocument::create([
            'user_id' => auth()->id(),
            'doc_type' => $request->doc_type,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'status' => 'pending',
        ]);

        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            AppNotification::send($admin->id, 'Nouveau document vendeur',
                auth()->user()->name . ' a soumis un document d\'identité.',
                'seller_document', auth()->user());
        }

        return back()->with('success', 'Document soumis avec succès. Il sera examiné par notre équipe.');
    }

    public function destroy(SellerDocument $document)
    {
        if ($document->user_id !== auth()->id()) {
            abort(403);
        }

        if ($document->status === 'approved') {
            return back()->with('error', 'Impossible de supprimer un document déjà approuvé.');
        }

        \Storage::disk('local')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document supprimé.');
    }
}
