@props(['rows' => []])
{{-- Tableau « libellé : valeur » ; les valeurs vides sont ignorées. --}}
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:18px 0; border:1px solid #E7EBF1; border-radius:12px; border-collapse:separate; overflow:hidden;">
    @foreach(array_filter($rows, fn ($v) => filled($v)) as $label => $value)
        <tr>
            <td width="40%" style="width:40%; padding:11px 16px; background:#F6F8FB; font-size:13px; color:#6B7785; {{ $loop->last ? '' : 'border-bottom:1px solid #E7EBF1;' }}">{{ $label }}</td>
            <td style="padding:11px 16px; font-size:14px; font-weight:bold; color:#1D2733; {{ $loop->last ? '' : 'border-bottom:1px solid #E7EBF1;' }}">{!! $value instanceof \Illuminate\Support\HtmlString ? $value : e($value) !!}</td>
        </tr>
    @endforeach
</table>
