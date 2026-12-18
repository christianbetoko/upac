@php
    $info = (array) data_get($record->data, 'program', []);
    $types = ['majeure' => 'Majeure', 'mineure' => 'Mineure', 'decouverte' => 'Découverte', 'stage' => 'Stage / projet'];
    $cell = 'padding:6px 8px;border-bottom:1px solid rgba(127,127,127,.2);';
@endphp
<div style="display:flex;flex-direction:column;gap:18px;font-size:14px;">
    @if(! $record->data)
        <p>La filière n'a encore rien enregistré. Lien à lui envoyer : <strong>{{ $record->url() }}</strong></p>
    @else
        <div>
            <p><strong>Statut :</strong> {{ $record->statusLabel() }}
                @if($record->submitted_at) · reçu le {{ $record->submitted_at->format('d/m/Y à H:i') }} @endif</p>
            <p><strong>Rempli par :</strong> {{ $record->respondent_name ?: '—' }}{{ $record->respondent_role ? ' (' . $record->respondent_role . ')' : '' }}
                @if($record->respondent_email) · {{ $record->respondent_email }} @endif
                @if($record->respondent_phone) · {{ $record->respondent_phone }} @endif</p>
        </div>

        <div>
            <h3 style="font-weight:700;font-size:15px;margin-bottom:6px;">Présentation</h3>
            <p><strong>Intitulé :</strong> {{ $info['name'] ?? '—' }}</p>
            <p><strong>Mention :</strong> {{ $info['mention'] ?? '—' }} · <strong>Diplôme :</strong> {{ $info['diploma'] ?? '—' }}</p>
            @if(filled($info['summary'] ?? null))<p style="margin-top:6px;">{{ $info['summary'] }}</p>@endif
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:8px;">
                <div><strong>Compétences visées</strong><ul style="list-style:disc;padding-left:18px;">@forelse($info['skills'] ?? [] as $s)<li>{{ $s }}</li>@empty<li>—</li>@endforelse</ul></div>
                <div><strong>Métiers ciblés</strong><ul style="list-style:disc;padding-left:18px;">@forelse($info['careers'] ?? [] as $s)<li>{{ $s }}</li>@empty<li>—</li>@endforelse</ul></div>
            </div>
        </div>

        @foreach([1, 2] as $s)
            @php($t = $record->totalsOf($s))
            <div>
                <h3 style="font-weight:700;font-size:15px;margin-bottom:6px;">
                    Semestre {{ $s }} (S{{ $record->programSemesters()[$s] }} du parcours) —
                    <span style="color:{{ $t['credits'] === \App\Models\ProgramRequest::CREDITS_PER_SEMESTER ? '#16a34a' : '#d97706' }}">{{ $t['credits'] }} / {{ \App\Models\ProgramRequest::CREDITS_PER_SEMESTER }} crédits</span>
                </h3>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;">
                        <thead><tr style="text-align:left;opacity:.7;font-size:12px;text-transform:uppercase;">
                            <th style="{{ $cell }}">Type</th><th style="{{ $cell }}">Code</th><th style="{{ $cell }}">Unité d'enseignement</th>
                            <th style="{{ $cell }}">CMI</th><th style="{{ $cell }}">TD</th><th style="{{ $cell }}">TP</th><th style="{{ $cell }}">Crédits</th>
                        </tr></thead>
                        <tbody>
                            @forelse($record->coursesOf($s) as $c)
                                <tr>
                                    <td style="{{ $cell }}">{{ $types[$c['unit_type'] ?? ''] ?? '—' }}</td>
                                    <td style="{{ $cell }}">{{ $c['code'] ?: '—' }}</td>
                                    <td style="{{ $cell }}">{{ $c['title'] }}</td>
                                    <td style="{{ $cell }}">{{ $c['cm'] ?? 0 }}h</td>
                                    <td style="{{ $cell }}">{{ $c['td'] ?? 0 }}h</td>
                                    <td style="{{ $cell }}">{{ $c['tp'] ?? 0 }}h</td>
                                    <td style="{{ $cell }}font-weight:700;">{{ $c['credits'] ?? 0 }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" style="{{ $cell }}">Aucune UE saisie.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot><tr style="font-weight:700;">
                            <td colspan="3" style="{{ $cell }}">Total ({{ $t['count'] }} UE)</td>
                            <td style="{{ $cell }}">{{ $t['cm'] }}h</td><td style="{{ $cell }}">{{ $t['td'] }}h</td><td style="{{ $cell }}">{{ $t['tp'] }}h</td><td style="{{ $cell }}">{{ $t['credits'] }}</td>
                        </tr></tfoot>
                    </table>
                </div>
            </div>
        @endforeach

        @if(filled(data_get($record->data, 'remarks')))
            <div><h3 style="font-weight:700;font-size:15px;margin-bottom:6px;">Remarques de la filière</h3><p style="white-space:pre-line;">{{ data_get($record->data, 'remarks') }}</p></div>
        @endif
    @endif
</div>
