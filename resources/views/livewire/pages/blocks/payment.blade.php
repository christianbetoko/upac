<div class="container upac-reveal">
    @include('partials.how-to-pay', ['title' => filled($data['title'] ?? null) ? $data['title'] : null, 'intro' => filled($data['intro'] ?? null) ? $data['intro'] : null])
</div>
