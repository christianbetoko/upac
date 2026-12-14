<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Support\Facades\Storage;

class ProgramController extends Controller
{
    /**
     * Téléchargement de la brochure / du programme officiel d'un parcours visible.
     */
    public function document(string $slug)
    {
        $program = Program::active()
            ->where('slug', $slug)
            ->whereHas('department', fn ($q) => $q->active())
            ->firstOrFail();

        abort_unless($program->hasDocument() && Storage::disk('public')->exists($program->document), 404);

        $program->increment('downloads_count');

        return Storage::disk('public')->download($program->document, $program->downloadName());
    }
}
