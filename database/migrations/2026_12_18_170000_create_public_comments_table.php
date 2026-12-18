<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Commentaires des visiteurs (actualités, communiqués, revues, événements, médias),
        // publiés seulement après validation dans le backoffice.
        Schema::create('public_comments', function (Blueprint $table) {
            $table->id();
            $table->morphs('commentable');
            $table->string('author_name', 100);
            $table->string('author_email', 160);
            $table->text('content');
            $table->string('status', 20)->default('pending')->index();
            $table->text('admin_reply')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->string('visitor_hash', 64)->nullable()->index();
            $table->string('locale', 5)->default('fr');
            $table->timestamps();
        });

        // Reprise des commentaires de l'ancien système (table « comments », actualités seulement)
        if (Schema::hasTable('comments') && Schema::hasColumn('comments', 'post_id')) {
            foreach (\Illuminate\Support\Facades\DB::table('comments')->orderBy('id')->get() as $old) {
                \Illuminate\Support\Facades\DB::table('public_comments')->insert([
                    'commentable_type' => \App\Models\Post::class,
                    'commentable_id' => $old->post_id,
                    'author_name' => mb_substr((string) $old->user_name, 0, 100),
                    'author_email' => mb_substr((string) $old->user_email, 0, 160),
                    'content' => (string) $old->content,
                    'status' => $old->is_visible ? 'approved' : 'pending',
                    'approved_at' => $old->is_visible ? $old->created_at : null,
                    'locale' => 'fr',
                    'created_at' => $old->created_at,
                    'updated_at' => $old->updated_at,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('public_comments');
    }
};
