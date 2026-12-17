<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Sécurité : déplace les pièces justificatives des candidats du disque public (accessible sur le web)
 * vers le disque privé storage/app/private. Les chemins enregistrés en base restent identiques.
 */
return new class extends Migration
{
    private const FIELDS = ['school_file', 'university_file', 'national_id', 'birth_certificate', 'good_conduct_certificate'];

    public function up(): void
    {
        $this->move('public', 'local');
    }

    public function down(): void
    {
        $this->move('local', 'public');
    }

    private function move(string $from, string $to): void
    {
        $source = Storage::disk($from);
        $target = Storage::disk($to);

        DB::table('admissions')->select(self::FIELDS)->orderBy('id')->get()->each(function ($row) use ($source, $target) {
            foreach (self::FIELDS as $field) {
                $path = $row->{$field};
                if (! $path || ! $source->exists($path) || $target->exists($path)) {
                    continue;
                }
                $target->writeStream($path, $source->readStream($path));
                if ($target->exists($path)) {
                    $source->delete($path);
                }
            }
        });
    }
};
