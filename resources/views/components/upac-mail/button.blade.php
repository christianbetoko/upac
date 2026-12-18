@props(['url', 'color' => 'navy'])
@php($bg = $color === 'yellow' ? '#FDC72F' : '#001F38')
@php($fg = $color === 'yellow' ? '#001F38' : '#FFFFFF')
<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0 6px;">
    <tr>
        <td bgcolor="{{ $bg }}" style="background:{{ $bg }}; border-radius:40px;">
            <a href="{{ $url }}" target="_blank" style="display:inline-block; padding:14px 30px; font-family: Arial, Helvetica, sans-serif; font-size:15px; font-weight:bold; color:{{ $fg }}; text-decoration:none; border-radius:40px;">{{ $slot }} &rarr;</a>
        </td>
    </tr>
</table>
