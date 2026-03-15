<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function storeForUser(Request $request, User $user)
    {
        $data = $request->validate([
            'titre'          => ['required','string','max:255'],
            'type'           => ['required','in:fiche_paie,attestation,contrat,autre'],
            'fichier'        => ['required','file','mimes:pdf,jpg,jpeg,png,doc,docx'],
            'date_document'  => ['nullable','date'],
            'description'    => ['nullable','string'],
        ]);

        $path = $request->file('fichier')->store("documents/{$user->id}", 'public');

        Document::create([
            'user_id'       => $user->id,
            'titre'         => $data['titre'],
            'type'          => $data['type'],
            'fichier'       => $path,
            'description'   => $data['description'] ?? null,
            'date_document' => $data['date_document'] ?? null,
        ]);

        return back()->with('success', 'Document ajouté.');
    }

    public function destroy(Document $document)
    {
        Storage::disk('public')->delete($document->fichier);
        $document->delete();

        return back()->with('success', 'Document supprimé.');
    }
}
