{{-- Pagination Livewire en français, au style des pages UPAC (utilisée via paginationView()). --}}
@php
    $scrollIntoViewJsSnippet = "(\$el.closest('[data-list-top]') || document.querySelector('[data-list-top]') || document.body).scrollIntoView({ behavior: 'smooth' })";
    $pageName = $paginator->getPageName();
@endphp

<div>
    @if ($paginator->hasPages())
        <nav class="upac-pager" aria-label="Pagination">
            <p class="upac-pager-info">
                <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong> sur <strong>{{ $paginator->total() }}</strong>
            </p>
            <ul>
                <li>
                    @if ($paginator->onFirstPage())
                        <span class="is-disabled" aria-hidden="true"><i class="ri-arrow-left-s-line"></i><em>Précédent</em></span>
                    @else
                        <button type="button" wire:click="previousPage('{{ $pageName }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled" aria-label="Page précédente"><i class="ri-arrow-left-s-line"></i><em>Précédent</em></button>
                    @endif
                </li>

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="is-gap"><span>{{ $element }}</span></li>
                    @endif
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            <li class="is-number" wire:key="paginator-{{ $pageName }}-page-{{ $page }}">
                                @if ($page == $paginator->currentPage())
                                    <span class="is-active" aria-current="page">{{ $page }}</span>
                                @else
                                    <button type="button" wire:click="gotoPage({{ $page }}, '{{ $pageName }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" aria-label="Page {{ $page }}">{{ $page }}</button>
                                @endif
                            </li>
                        @endforeach
                    @endif
                @endforeach

                <li>
                    @if ($paginator->hasMorePages())
                        <button type="button" wire:click="nextPage('{{ $pageName }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled" aria-label="Page suivante"><em>Suivant</em><i class="ri-arrow-right-s-line"></i></button>
                    @else
                        <span class="is-disabled" aria-hidden="true"><em>Suivant</em><i class="ri-arrow-right-s-line"></i></span>
                    @endif
                </li>
            </ul>
        </nav>
    @endif
</div>
