<?php

namespace App\Http\Controllers;

use App\Models\BrandAsset;
use App\Models\Publication;
use Illuminate\Support\Facades\Storage;

/** Téléchargements de la médiathèque (comptés). */
class MediaController extends Controller
{
    public function brandAsset(BrandAsset $asset)
    {
        abort_unless($asset->is_active && Storage::disk('public')->exists($asset->file), 404);

        $asset->increment('downloads_count');

        return Storage::disk('public')->download($asset->file, $asset->downloadName());
    }

    public function publication(string $slug)
    {
        $publication = Publication::published()->where('slug', $slug)->firstOrFail();

        abort_unless($publication->hasFile() && Storage::disk('public')->exists($publication->file), 404);

        $publication->increment('downloads_count');

        return Storage::disk('public')->download($publication->file, $publication->downloadName());
    }
}
