<div style="display:flex;flex-direction:column;gap:10px;max-height:60vh;overflow-y:auto;padding:4px;">
    @foreach($record->messages ?? [] as $m)
        @php($user = ($m['role'] ?? '') === 'user')
        <div style="align-self:{{ $user ? 'flex-end' : 'flex-start' }};max-width:85%;padding:10px 13px;border-radius:14px;font-size:14px;line-height:1.5;{{ $user ? 'background:#001F38;color:#fff;' : 'background:rgba(127,127,127,.12);' }}">
            <div style="font-size:11px;font-weight:700;opacity:.7;margin-bottom:3px;">{{ $user ? 'Visiteur' : \App\Support\Chatbot\Assistant::name() }}</div>
            @if($user)
                {{ $m['text'] }}
            @else
                {!! \App\Livewire\Components\Chatbot::format($m['text'] ?? '') !!}
            @endif
        </div>
    @endforeach
    @if($record->page_url)
        <div style="font-size:12px;opacity:.6;margin-top:6px;">Commencée depuis : {{ $record->page_url }}</div>
    @endif
</div>
