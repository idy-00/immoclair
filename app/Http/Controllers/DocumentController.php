<?php

namespace App\Http\Controllers;

use App\Models\PropertyDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function download(PropertyDocument $document)
    {
        $user = auth()->user();

        // Access rules: owner, admin, or verifier only
        $canAccess = $user->isAdmin()
            || $user->isVerifier()
            || $user->id === $document->user_id
            || $user->id === $document->property->user_id;

        if (!$canAccess) {
            abort(403, 'Accès refusé à ce document.');
        }

        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Document introuvable.');
        }

        return Storage::disk('local')->download(
            $document->file_path,
            $document->original_name
        );
    }
}
