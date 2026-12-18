@props(['type' => 'info', 'icon' => null])
@php
    [$bg, $border, $fg, $default] = match ($type) {
        'success' => ['#ECFDF3', '#12B76A', '#054F31', '✔'],
        'warning' => ['#FFF8E6', '#F5A623', '#6B4A00', '!'],
        default => ['#EEF5FC', '#0B5A94', '#0B3558', 'i'],
    };
@endphp
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:18px 0;">
    <tr>
        <td style="background:{{ $bg }}; border-left:4px solid {{ $border }}; border-radius:10px; padding:14px 18px; font-size:14.5px; line-height:1.6; color:{{ $fg }};">
            {{ $slot }}
        </td>
    </tr>
</table>
