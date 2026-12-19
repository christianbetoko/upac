<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Publie l'article « Quelle filière est faite pour moi ? » (quiz d'orientation) avec son image de couverture.
 * Relançable sans doublon : l'article est retrouvé par son adresse (slug).
 *
 * php artisan db:seed --class=ArticleQuizOrientationSeeder --force
 */
class ArticleQuizOrientationSeeder extends Seeder
{
    public const SLUG = 'quelle-filiere-est-faite-pour-moi-quiz-orientation';

    public function run(): void
    {
        $author = User::query()->where('is_admin', true)->orderBy('id')->first() ?? User::query()->orderBy('id')->first();
        if (! $author) {
            $this->command?->warn('Aucun compte utilisateur : article non créé.');

            return;
        }

        // Image : copiée depuis docs/communication vers le stockage public
        $cover = 'posts/covers/quiz-orientation.png';
        $source = base_path('docs/communication/quiz-orientation-article.png');
        if (is_file($source) && ! Storage::disk('public')->exists($cover)) {
            Storage::disk('public')->put($cover, file_get_contents($source));
        }

        $post = Post::query()->firstOrNew(['slug' => self::SLUG]);
        $post->fill([
            'user_id' => $post->user_id ?: $author->id,
            'sub_category_id' => $post->sub_category_id ?: $this->subCategory()->id,
            'title' => 'Quelle filière est faite pour moi ? L\'UPAC lance son quiz d\'orientation en ligne',
            'content' => $this->content(),
            'image_cover' => Storage::disk('public')->exists($cover) ? $cover : $post->image_cover,
            'status' => 'published',
            'is_featured' => true,
            'published_at' => $post->published_at ?? now(),
        ])->save();

        $this->command?->info('Article publié : ' . route('single-post', ['subCategory' => $post->subCategory->slug, 'slug' => $post->slug]));
    }

    /** Sous-catégorie « actualités » existante, sinon la première, sinon une nouvelle « Actualités ». */
    protected function subCategory(): SubCategory
    {
        $existing = SubCategory::query()
            ->where(fn ($q) => $q->where('slug', 'like', '%actualit%')->orWhere('name', 'like', '%actualit%')
                ->orWhere('slug', 'like', '%vie-universitaire%')->orWhere('slug', 'like', '%admission%'))
            ->orderBy('id')->first()
            ?? SubCategory::query()->orderBy('id')->first();
        if ($existing) {
            return $existing;
        }

        $category = Category::query()->firstOrCreate(['slug' => 'actualites'], ['name' => 'Actualités']);

        return SubCategory::query()->firstOrCreate(['slug' => 'actualites-upac'], ['name' => 'Actualités', 'category_id' => $category->id]);
    }

    protected function content(): string
    {
        $quiz = url('/orientation');
        $admission = url('/admission');

        return <<<HTML
<p><strong>Vous hésitez entre plusieurs filières ? Vous ne savez pas encore quelle formation correspond à vos goûts et à votre projet ? L'Université Panafricaine du Congo met en ligne un quiz d'orientation gratuit pour vous aider à y voir plus clair, en deux minutes seulement.</strong></p>
<h2>Huit questions pour mieux vous connaître</h2>
<p>Le quiz vous pose huit questions simples, sans piège et sans bonne ou mauvaise réponse :</p>
<ul>
<li>les matières que vous préfériez au secondaire ;</li>
<li>ce que vous aimez faire pendant votre temps libre ;</li>
<li>l'endroit où vous vous voyez travailler plus tard ;</li>
<li>la qualité qui vous décrit le mieux ;</li>
<li>le sujet qui vous passionne le plus ;</li>
<li>votre premier réflexe face à un problème ;</li>
<li>le temps que vous êtes prêt(e) à consacrer à vos études ;</li>
<li>votre situation : travaillez-vous déjà, ou comptez-vous travailler pendant vos études ?</li>
</ul>
<h2>Un résultat immédiat et personnalisé</h2>
<p>Dès la dernière réponse, le quiz affiche les filières de l'UPAC qui vous correspondent le mieux, avec un pourcentage d'affinité pour chacune. Un clic suffit ensuite pour découvrir la filière en détail : programme, débouchés et conditions d'admission.</p>
<p>Le quiz couvre les huit filières de l'université :</p>
<ul>
<li>Génie Informatique &amp; Intelligence Artificielle</li>
<li>Architecture</li>
<li>Droit</li>
<li>Relations Internationales</li>
<li>Économie</li>
<li>Médecine Humaine</li>
<li>Sciences de Santé / Biologie Clinique</li>
<li>Communication</li>
</ul>
<p>Vous travaillez déjà ? Le quiz vous rappelle que l'UPAC organise aussi des <strong>cours du soir</strong> : vous pouvez étudier à votre rythme, avec le même niveau d'exigence.</p>
<h2>Gratuit, rapide et sans inscription</h2>
<p>Le quiz est accessible à tous, sur ordinateur comme sur téléphone, sans créer de compte ni laisser vos coordonnées. Vos réponses restent sur votre appareil. Vous pouvez recommencer autant de fois que vous le souhaitez, et partager votre résultat avec vos parents ou vos amis. Le quiz existe aussi en anglais.</p>
<h2>Une première piste, pas un verdict</h2>
<p>Ce quiz donne une première orientation. Prenez ensuite le temps de découvrir chaque filière proposée et n'hésitez pas à en parler avec nos équipes : elles sont là pour vous conseiller avant de faire votre choix. Vous pouvez aussi poser vos questions à <strong>Will</strong>, l'assistant virtuel du site, en cliquant sur la bulle « Une question ? » en bas de l'écran.</p>
<h2>Inscriptions 2026-2027 ouvertes</h2>
<p>Une fois votre filière trouvée, vous pouvez déposer votre candidature directement en ligne, pour la Licence comme pour le Master, en cours du jour ou du soir.</p>
<p>👉 <strong><a href="{$quiz}">Faites le quiz maintenant</a></strong></p>
<p>👉 <strong><a href="{$admission}">Déposez votre candidature</a></strong></p>
<p><em>Élitisme • Innovation • Épanouissement</em></p>
HTML;
    }
}
