<?php

namespace App\Livewire;

use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Actualité - U.PA.C')]
class SinglePostPage extends Component
{
    public string $slug;

    public function mount(string $slug): void
    {
        $this->slug = $slug;
        $post = $this->post();

        // Compteur de lectures : une fois par session
        $viewedKey = 'post_viewed_' . $post->id;
        if (! session()->has($viewedKey)) {
            $post->increment('views_count');
            session()->put($viewedKey, true);
        }
    }

    /** Seuls les articles publiés sont visibles (comme dans la liste du blog). */
    protected function post(): Post
    {
        return Post::where('status', 'published')
            ->where('slug', $this->slug)
            ->with(['subCategory', 'author'])
            ->firstOrFail();
    }

    public static function url(Post $post): string
    {
        return $post->subCategory
            ? route('single-post', ['subCategory' => $post->subCategory->slug, 'slug' => $post->slug])
            : route('blog');
    }

    public function render()
    {
        Carbon::setLocale('fr');
        $post = $this->post();

        // Ancres sur les intertitres (h2/h3) du contenu pour construire le sommaire
        $toc = [];
        $used = [];
        $content = preg_replace_callback('/<h([23])([^>]*)>(.*?)<\/h\1>/is', function ($m) use (&$toc, &$used) {
            $text = trim(html_entity_decode(strip_tags($m[3]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($text === '') {
                return $m[0];
            }
            $id = Str::slug($text) ?: 'section';
            $base = $id;
            for ($i = 2; isset($used[$id]); $i++) {
                $id = $base . '-' . $i;
            }
            $used[$id] = true;
            $toc[] = ['id' => $id, 'text' => $text, 'level' => (int) $m[1]];
            $attrs = preg_replace('/\sid=("[^"]*"|\'[^\']*\')/i', '', $m[2]);

            return '<h' . $m[1] . $attrs . ' id="' . $id . '">' . $m[3] . '</h' . $m[1] . '>';
        }, \App\Support\SafeHtml::clean($post->content));

        $plain = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $post->content), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $readingTime = max(1, (int) ceil(str_word_count($plain, 0, 'àâäéèêëîïôöùûüçœÀÂÄÉÈÊËÎÏÔÖÙÛÜÇŒ') / 200));
        $excerpt = Str::limit($plain, 160);

        // Articles similaires : même rubrique d'abord, puis les plus récents
        $base = Post::where('status', 'published')->whereKeyNot($post->id)->with('subCategory');
        $related = (clone $base)->where('sub_category_id', $post->sub_category_id)->latest('published_at')->take(3)->get();
        if ($related->count() < 3) {
            $related = $related->concat(
                (clone $base)->whereNotIn('id', $related->pluck('id'))->latest('published_at')->take(3 - $related->count())->get()
            );
        }

        $previous = Post::where('status', 'published')->where('published_at', '<', $post->published_at)->latest('published_at')->with('subCategory')->first();
        $next = Post::where('status', 'published')->where('published_at', '>', $post->published_at)->oldest('published_at')->with('subCategory')->first();

        return view('livewire.single-post-page', compact('post', 'content', 'toc', 'readingTime', 'excerpt', 'related', 'previous', 'next'))
            ->title($post->title . ' - U.PA.C');
    }
}
