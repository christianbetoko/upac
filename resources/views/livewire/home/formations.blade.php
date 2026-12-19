{{-- Page d'accueil : formations --}}
@if($departments->isNotEmpty())
<section class="upac-hm-section is-cream" id="formations" x-data="{ faculty: 'all' }">
    <div class="container">
        <div class="upac-hm-head is-split upac-reveal">
            <div>
                <span class="upac-hm-eyebrow">{{ $home->text('formations.eyebrow') }}</span>
                <h2 class="upac-hm-title">{{ $home->title('formations.title') }}</h2>
            </div>
            <p>{{ $home->text('formations.text') }}</p>
        </div>

        @if($faculties->count() > 1)
            <div class="upac-hm-filters upac-reveal" role="tablist" aria-label="{{ __('Filtrer par faculté') }}">
                <button type="button" role="tab" :aria-selected="faculty === 'all'" :class="{ 'is-active': faculty === 'all' }" @click="faculty = 'all'">{{ __('Toutes') }} <span>{{ $departments->count() }}</span></button>
                @foreach($faculties as $faculty)
                    <button type="button" role="tab" :aria-selected="faculty === '{{ $faculty->id }}'" :class="{ 'is-active': faculty === '{{ $faculty->id }}' }" @click="faculty = '{{ $faculty->id }}'">
                        {{ $shortFaculty($faculty->tr('name')) }}
                        <span>{{ $departments->where('faculty_id', $faculty->id)->count() }}</span>
                    </button>
                @endforeach
            </div>
        @endif

        <div class="upac-hm-programs">
            @foreach($departments as $department)
                @php($featured = $department->programs_count > 0)
                <a href="{{ route('filiere', $department->slug) }}"
                   class="upac-hm-program upac-reveal {{ $featured ? 'is-featured' : '' }}"
                   style="--d: {{ ($loop->index % 4) * 70 }}ms"
                   x-show="faculty === 'all' || faculty === '{{ $department->faculty_id }}'"
                   x-transition.opacity.duration.300ms>
                    <span class="upac-hm-program-icon"><i class="{{ $department->icon ?: 'ri-graduation-cap-line' }}" aria-hidden="true"></i></span>
                    @if($department->faculty)<span class="upac-hm-program-faculty">{{ $shortFaculty($department->faculty->name) }}</span>@endif
                    <h3>{{ $department->tr('name') }}</h3>
                    @if($department->tr('tagline'))<p>{{ $department->tr('tagline') }}</p>@endif
                    <span class="upac-hm-program-foot">
                        @if($degrees->has($department->id))
                            <span class="upac-hm-program-tags">
                                @foreach($degrees[$department->id] as $degree)<span>{{ $degree }}</span>@endforeach
                                <span>{{ $department->programs_count }} parcours</span>
                            </span>
                        @else
                            <span class="upac-hm-program-tags"><span>{{ __('Système LMD') }}</span></span>
                        @endif
                        <i class="ri-arrow-right-up-line upac-hm-program-arrow" aria-hidden="true"></i>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
