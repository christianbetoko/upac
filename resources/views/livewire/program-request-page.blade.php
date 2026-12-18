@php
    $levelName = $request->level?->name ?? 'Tous niveaux';
    $deptName = $request->department?->name ?? 'Filière';
    $editable = $request->isEditable();
@endphp
<div>
@section('meta_tags')
    <meta name="robots" content="noindex, nofollow">
@endsection

<x-upac-hero
    kicker="Collecte des programmes"
    :title="'Programme des cours <em>' . e($levelName) . '</em>'"
    :subtitle="e($deptName) . ' · année académique ' . (now()->month >= 9 ? now()->year . '-' . (now()->year + 1) : (now()->year - 1) . '-' . now()->year)"
    :image="asset('storage/pages/seed/facade-upac.jpg')"
    :crumbs="['Programme des cours']" />

<section class="upac-prq">
    <div class="container">

        @if(! $editable)
            {{-- Formulaire envoyé : récapitulatif en lecture seule --}}
            <div class="upac-prq-done">
                <i class="ri-checkbox-circle-fill"></i>
                <div>
                    <h2>Merci, le programme a bien été transmis</h2>
                    <p>
                        Envoyé le {{ $request->submitted_at?->translatedFormat('d F Y à H:i') }}{{ $request->respondent_name ? ' par ' . $request->respondent_name : '' }}.
                        L'administration le vérifie avant de le publier sur le site. Pour une correction, contactez-la : elle pourra rouvrir ce formulaire.
                    </p>
                </div>
            </div>

            @foreach([1, 2] as $s)
                @php($rows = $request->coursesOf($s))
                <div class="upac-prq-card">
                    <h3>Semestre {{ $s }} <small>(S{{ $semesterNumbers[$s] }} du parcours)</small></h3>
                    <div class="upac-prq-scroll">
                        <table class="upac-prq-table is-readonly">
                            <thead><tr><th>Type</th><th>Code</th><th>Unité d'enseignement</th><th>CMI</th><th>TD</th><th>TP</th><th>Crédits</th></tr></thead>
                            <tbody>
                                @foreach($rows as $c)
                                    <tr><td>{{ $types[$c['unit_type'] ?? ''] ?? '—' }}</td><td>{{ $c['code'] ?: '—' }}</td><td>{{ $c['title'] }}</td><td>{{ $c['cm'] ?? 0 }}h</td><td>{{ $c['td'] ?? 0 }}h</td><td>{{ $c['tp'] ?? 0 }}h</td><td><strong>{{ $c['credits'] ?? 0 }}</strong></td></tr>
                                @endforeach
                            </tbody>
                            @php($t = $request->totalsOf($s))
                            <tfoot><tr><td colspan="3">Total</td><td>{{ $t['cm'] }}h</td><td>{{ $t['td'] }}h</td><td>{{ $t['tp'] }}h</td><td><strong>{{ $t['credits'] }}</strong></td></tr></tfoot>
                        </table>
                    </div>
                </div>
            @endforeach
        @else
            <div class="upac-prq-intro">
                <i class="ri-information-line"></i>
                <div>
                    <strong>Ce formulaire concerne la filière « {{ $deptName }} », niveau {{ $levelName }}.</strong>
                    <p>
                        Renseignez la présentation de la formation, puis toutes les unités d'enseignement (UE) des deux semestres de l'année, avec leurs heures et leurs crédits.
                        @if($request->program && $request->program->courses->isNotEmpty())
                            Le programme actuellement publié sur le site a été pré-rempli : il vous suffit de le corriger.
                        @endif
                        Vous pouvez <strong>enregistrer un brouillon</strong> et revenir plus tard avec le même lien.
                        @if($request->due_date)
                            <br>À envoyer avant le <strong>{{ $request->due_date->translatedFormat('d F Y') }}</strong>.
                        @endif
                    </p>
                </div>
            </div>

            <form wire:submit="submit" class="upac-prq-form" novalidate>

                {{-- 1. Personne qui remplit --}}
                <div class="upac-prq-card">
                    <h3><span>1</span> Vos coordonnées</h3>
                    <div class="upac-prq-grid">
                        <label>Nom complet *<input type="text" wire:model.blur="respondent.name" maxlength="160" autocomplete="name">@error('respondent.name')<em>{{ $message }}</em>@enderror</label>
                        <label>Fonction<input type="text" wire:model.blur="respondent.role" maxlength="160" placeholder="Ex : Chef de filière, Secrétaire académique"></label>
                        <label>Email *<input type="email" wire:model.blur="respondent.email" maxlength="160" autocomplete="email">@error('respondent.email')<em>{{ $message }}</em>@enderror</label>
                        <label>Téléphone<input type="tel" wire:model.blur="respondent.phone" maxlength="40" autocomplete="tel"></label>
                    </div>
                </div>

                {{-- 2. Présentation de la formation --}}
                <div class="upac-prq-card">
                    <h3><span>2</span> Présentation de la formation</h3>
                    <div class="upac-prq-grid">
                        <label class="is-wide">Intitulé de la formation *<input type="text" wire:model.blur="data.program.name" maxlength="255" placeholder="Ex : Master en Sciences Informatiques — Parcours Ingénierie logicielle">@error('data.program.name')<em>{{ $message }}</em>@enderror</label>
                        <label>Mention<input type="text" wire:model.blur="data.program.mention" maxlength="255" placeholder="Ex : Génie logiciel & Intelligence Artificielle"></label>
                        <label>Diplôme délivré<input type="text" wire:model.blur="data.program.diploma" maxlength="255" placeholder="Ex : Master en Sciences et Technologies"></label>
                        <label class="is-wide">Présentation courte<textarea wire:model.blur="data.program.summary" rows="3" maxlength="3000" placeholder="Quelques lignes : à qui s'adresse la formation, ce qu'elle apporte."></textarea></label>
                    </div>

                    <div class="upac-prq-lists">
                        @foreach(['skills' => ['Compétences visées', 'Ex : Concevoir et développer des systèmes d\'information', 'Ajouter une compétence'], 'careers' => ['Métiers ciblés', 'Ex : Administrateur de bases de données', 'Ajouter un métier']] as $field => [$label, $placeholder, $add])
                            <div>
                                <p class="upac-prq-label">{{ $label }}</p>
                                @foreach($data['program'][$field] ?? [] as $i => $item)
                                    <div class="upac-prq-item" wire:key="{{ $field }}-{{ $i }}">
                                        <input type="text" wire:model.blur="data.program.{{ $field }}.{{ $i }}" maxlength="255" placeholder="{{ $placeholder }}">
                                        <button type="button" wire:click="removeItem('{{ $field }}', {{ $i }})" title="Retirer" aria-label="Retirer"><i class="ri-close-line"></i></button>
                                    </div>
                                @endforeach
                                <button type="button" class="upac-prq-add" wire:click="addItem('{{ $field }}')"><i class="ri-add-line"></i> {{ $add }}</button>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- 3. Semestres --}}
                @foreach([1, 2] as $s)
                    @php($t = $totals[$s])
                    <div class="upac-prq-card">
                        <div class="upac-prq-head">
                            <h3><span>{{ $s + 2 }}</span> Semestre {{ $s }} <small>(S{{ $semesterNumbers[$s] }} du parcours)</small></h3>
                            <div class="upac-prq-credits {{ $t['credits'] === $expected ? 'is-ok' : 'is-warn' }}">
                                <strong>{{ $t['credits'] }}</strong> / {{ $expected }} crédits
                            </div>
                        </div>
                        <p class="upac-prq-hint">Une ligne par UE. Heures en nombre entier (25 pour 25h). CMI = cours magistral, TD = travaux dirigés, TP = travaux pratiques.</p>

                        <div class="upac-prq-scroll">
                            <table class="upac-prq-table">
                                <thead>
                                    <tr><th>Type</th><th>Code UE</th><th>Unité d'enseignement *</th><th>CMI</th><th>TD</th><th>TP</th><th>Crédits *</th><th></th></tr>
                                </thead>
                                <tbody>
                                    @foreach($data['semesters'][$s] ?? [] as $i => $row)
                                        <tr wire:key="s{{ $s }}-{{ $i }}">
                                            <td>
                                                <select wire:model="data.semesters.{{ $s }}.{{ $i }}.unit_type" aria-label="Type d'UE">
                                                    @foreach($types as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
                                                </select>
                                            </td>
                                            <td><input type="text" wire:model.blur="data.semesters.{{ $s }}.{{ $i }}.code" maxlength="30" class="is-code" aria-label="Code UE"></td>
                                            <td><input type="text" wire:model.blur="data.semesters.{{ $s }}.{{ $i }}.title" maxlength="255" class="is-title" aria-label="Intitulé de l'UE"></td>
                                            @foreach(['cm' => 'CMI', 'td' => 'TD', 'tp' => 'TP'] as $n => $nLabel)
                                                <td><input type="number" min="0" max="600" inputmode="numeric" wire:model.live.debounce.400ms="data.semesters.{{ $s }}.{{ $i }}.{{ $n }}" class="is-num" aria-label="Heures {{ $nLabel }}"></td>
                                            @endforeach
                                            <td><input type="number" min="0" max="60" inputmode="numeric" wire:model.live.debounce.400ms="data.semesters.{{ $s }}.{{ $i }}.credits" class="is-num is-credit" aria-label="Crédits"></td>
                                            <td class="upac-prq-row-actions">
                                                <button type="button" wire:click="moveCourse({{ $s }}, {{ $i }}, -1)" title="Monter" aria-label="Monter" @disabled($i === 0)><i class="ri-arrow-up-s-line"></i></button>
                                                <button type="button" wire:click="moveCourse({{ $s }}, {{ $i }}, 1)" title="Descendre" aria-label="Descendre" @disabled($loop->last)><i class="ri-arrow-down-s-line"></i></button>
                                                <button type="button" wire:click="removeCourse({{ $s }}, {{ $i }})" title="Supprimer la ligne" aria-label="Supprimer la ligne" class="is-danger"><i class="ri-delete-bin-line"></i></button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr><td colspan="3">Total du semestre</td><td>{{ $t['cm'] }}h</td><td>{{ $t['td'] }}h</td><td>{{ $t['tp'] }}h</td><td><strong>{{ $t['credits'] }}</strong></td><td></td></tr>
                                </tfoot>
                            </table>
                        </div>
                        <button type="button" class="upac-prq-add" wire:click="addCourse({{ $s }})"><i class="ri-add-line"></i> Ajouter une UE</button>
                        @if($t['credits'] !== $expected && $t['credits'] > 0)
                            <p class="upac-prq-warn"><i class="ri-error-warning-line"></i> Un semestre LMD compte normalement {{ $expected }} crédits. Vérifiez les crédits, ou expliquez l'écart dans les remarques.</p>
                        @endif
                    </div>
                @endforeach

                {{-- Remarques et envoi --}}
                <div class="upac-prq-card">
                    <h3><span>5</span> Remarques et envoi</h3>
                    <label class="upac-prq-block">Remarques pour l'administration (facultatif)
                        <textarea wire:model.blur="data.remarks" rows="3" maxlength="3000" placeholder="Changements par rapport à l'an dernier, UE optionnelles, prérequis…"></textarea>
                    </label>

                    @error('semesters')<p class="upac-prq-error"><i class="ri-error-warning-fill"></i> {{ $message }}</p>@enderror
                    @if($errors->isNotEmpty() && ! $errors->has('semesters') && ! $errors->has('confirm'))
                        <p class="upac-prq-error"><i class="ri-error-warning-fill"></i> Certains champs sont à corriger (voir les messages en rouge).</p>
                    @endif

                    <label class="upac-prq-check">
                        <input type="checkbox" wire:model="confirm">
                        <span class="upac-prq-box" aria-hidden="true"><i class="ri-check-line"></i></span>
                        <span>Je confirme que ce programme est le programme officiel de la filière pour ce niveau. Après l'envoi, il ne sera plus modifiable sans l'administration.</span>
                    </label>
                    @error('confirm')<p class="upac-prq-error">{{ $message }}</p>@enderror

                    <div class="upac-prq-actions">
                        <button type="button" class="upac-prq-btn is-ghost" wire:click="saveDraft" wire:loading.attr="disabled">
                            <i class="ri-save-3-line"></i> Enregistrer le brouillon
                        </button>
                        <button type="submit" class="upac-prq-btn" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="submit"><i class="ri-send-plane-fill"></i> Envoyer le programme</span>
                            <span wire:loading wire:target="submit">Envoi…</span>
                        </button>
                        @if($savedAt)<span class="upac-prq-saved"><i class="ri-check-line"></i> Brouillon enregistré à {{ $savedAt }}</span>@endif
                    </div>
                </div>
            </form>
        @endif
    </div>
</section>

@once
<style>
    .upac-prq { padding: 50px 0 80px; background: #f6f8fc; }
    .upac-prq .container { max-width: 1120px; }
    .upac-prq-intro, .upac-prq-done { display: flex; gap: 14px; align-items: flex-start; padding: 18px 20px; margin-bottom: 22px; border-radius: 14px; background: #fff8e1; border: 1px solid #f6dc8b; color: #4a3d12; }
    .upac-prq-intro > i, .upac-prq-done > i { font-size: 24px; color: #c79100; line-height: 1; }
    .upac-prq-intro p { margin: 6px 0 0; font-size: 15px; line-height: 1.6; }
    .upac-prq-done { background: #e9f8ef; border-color: #b6e4c6; color: #164a2c; }
    .upac-prq-done > i { color: #1f9d55; font-size: 30px; }
    .upac-prq-done h2 { font-size: 21px; margin: 0 0 6px; color: #164a2c; }
    .upac-prq-done p { margin: 0; }
    .upac-prq-card { background: #fff; border-radius: 16px; padding: 24px; margin-bottom: 20px; box-shadow: 0 6px 24px rgba(13, 38, 76, .06); border: 1px solid #e7ebf3; }
    .upac-prq-card h3 { display: flex; align-items: center; gap: 10px; font-size: 19px; margin: 0 0 16px; color: #0d264c; }
    .upac-prq-card h3 span { display: inline-grid; place-items: center; width: 30px; height: 30px; border-radius: 50%; background: #0d264c; color: #FDC72F; font-size: 14px; }
    .upac-prq-card h3 small { font-size: 13px; font-weight: 500; color: #6b7588; }
    .upac-prq-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
    .upac-prq-head h3 { margin-bottom: 6px; }
    .upac-prq-credits { padding: 6px 14px; border-radius: 999px; font-size: 14px; font-weight: 600; }
    .upac-prq-credits.is-ok { background: #e9f8ef; color: #1f7a45; }
    .upac-prq-credits.is-warn { background: #fff4e0; color: #9a5b00; }
    .upac-prq-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px 18px; }
    .upac-prq-grid label, .upac-prq-block { display: flex; flex-direction: column; gap: 6px; font-size: 14px; font-weight: 600; color: #1d2433; }
    .upac-prq-grid .is-wide { grid-column: 1 / -1; }
    .upac-prq-form input[type=text], .upac-prq-form input[type=email], .upac-prq-form input[type=tel], .upac-prq-form input[type=number], .upac-prq-form textarea, .upac-prq-form select {
        width: 100%; padding: 10px 12px; border: 1px solid #d6dce8; border-radius: 10px; font-size: 15px; font-weight: 400; background: #fff; color: #1d2433; font-family: inherit;
    }
    .upac-prq-form input:focus, .upac-prq-form textarea:focus, .upac-prq-form select:focus { outline: none; border-color: #0d264c; box-shadow: 0 0 0 3px rgba(253, 199, 47, .35); }
    .upac-prq-grid em, .upac-prq-error { font-style: normal; font-weight: 500; font-size: 13px; color: #c62828; }
    .upac-prq-error { margin: 12px 0 0; font-size: 14px; }
    .upac-prq-lists { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin-top: 20px; }
    .upac-prq-label { font-size: 14px; font-weight: 600; margin: 0 0 8px; color: #1d2433; }
    .upac-prq-item { display: flex; gap: 6px; margin-bottom: 8px; }
    .upac-prq-item button, .upac-prq-row-actions button { flex: none; width: 34px; height: 34px; display: inline-grid; place-items: center; border: 1px solid #d6dce8; border-radius: 8px; background: #fff; color: #4b5568; cursor: pointer; }
    .upac-prq-item button:hover, .upac-prq-row-actions button:hover:not(:disabled) { background: #f1f4f9; }
    .upac-prq-row-actions button:disabled { opacity: .35; cursor: default; }
    .upac-prq-row-actions button.is-danger:hover { color: #c62828; border-color: #f1b4b4; background: #fff5f5; }
    .upac-prq-row-actions { white-space: nowrap; }
    .upac-prq-row-actions button { width: 30px; height: 30px; }
    .upac-prq-add { margin-top: 10px; display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border: 1px dashed #9aa6bd; border-radius: 10px; background: #fff; color: #0d264c; font-weight: 600; font-size: 14px; cursor: pointer; }
    .upac-prq-add:hover { border-color: #0d264c; background: #f6f8fc; }
    .upac-prq-hint { margin: 0 0 12px; font-size: 13.5px; color: #6b7588; }
    .upac-prq-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .upac-prq-table { width: 100%; border-collapse: collapse; min-width: 860px; }
    .upac-prq-table th { text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: .04em; color: #6b7588; padding: 8px 6px; border-bottom: 2px solid #e7ebf3; }
    .upac-prq-table td { padding: 6px; border-bottom: 1px solid #eef1f6; vertical-align: middle; }
    .upac-prq-table tfoot td { font-weight: 700; color: #0d264c; background: #f6f8fc; padding: 10px 6px; border-bottom: 0; }
    .upac-prq-table select { min-width: 150px; padding: 9px 8px; }
    .upac-prq-table .is-code { width: 110px; }
    .upac-prq-table .is-title { min-width: 280px; }
    .upac-prq-table .is-num { width: 74px; text-align: center; padding: 9px 4px; }
    .upac-prq-table .is-credit { font-weight: 700; }
    .upac-prq-table.is-readonly { min-width: 640px; }
    .upac-prq-table.is-readonly td { padding: 10px 8px; font-size: 14.5px; }
    .upac-prq-warn { margin: 12px 0 0; padding: 10px 14px; border-radius: 10px; background: #fff4e0; color: #8a5300; font-size: 14px; }
    .upac-prq-check { position: relative; display: flex; gap: 12px; align-items: flex-start; margin-top: 18px; font-size: 14.5px; cursor: pointer; }
    .upac-prq-check input { position: absolute; opacity: 0; width: 1px; height: 1px; }
    .upac-prq-box { flex: none; width: 22px; height: 22px; border: 2px solid #0d264c; border-radius: 6px; display: grid; place-items: center; color: transparent; margin-top: 1px; }
    .upac-prq-check input:checked + .upac-prq-box { background: #0d264c; color: #FDC72F; }
    .upac-prq-check input:focus-visible + .upac-prq-box { box-shadow: 0 0 0 3px rgba(253, 199, 47, .5); }
    .upac-prq-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; margin-top: 22px; }
    .upac-prq-btn { display: inline-flex; align-items: center; gap: 8px; padding: 13px 22px; border-radius: 12px; border: 0; background: #0d264c; color: #fff; font-weight: 700; font-size: 15px; cursor: pointer; }
    .upac-prq-btn:hover { background: #163a70; }
    .upac-prq-btn.is-ghost { background: #fff; color: #0d264c; border: 1.5px solid #0d264c; }
    .upac-prq-btn.is-ghost:hover { background: #f6f8fc; }
    .upac-prq-btn:disabled { opacity: .6; }
    .upac-prq-saved { color: #1f7a45; font-weight: 600; font-size: 14px; }
    @media (max-width: 767px) {
        .upac-prq { padding: 30px 0 60px; }
        .upac-prq-card { padding: 18px 14px; }
        .upac-prq-grid, .upac-prq-lists { grid-template-columns: 1fr; }
        .upac-prq-btn { width: 100%; justify-content: center; }
    }
</style>
@endonce
</div>
