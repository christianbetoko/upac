<?php

namespace App\Http\Controllers;

use App\Models\Communique;
use Illuminate\Support\Facades\Storage;

class CommuniqueController extends Controller
{
    /**
     * Téléchargement du document d'un communiqué publié (compte les téléchargements).
     */
    public function download(string $slug)
    {
        $communique = Communique::published()->where('slug', $slug)->firstOrFail();

        abort_unless($communique->hasDocument() && Storage::disk('public')->exists($communique->document), 404);

        $communique->increment('downloads_count');

        return Storage::disk('public')->download($communique->document, $communique->downloadName());
    }
}
