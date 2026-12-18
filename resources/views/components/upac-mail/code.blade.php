@props(['label'])
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:20px 0;">
    <tr>
        <td align="center" style="padding:18px; border:2px dashed #FDC72F; border-radius:14px; background:#FFFCF2;">
            <div style="font-size:11.5px; font-weight:bold; letter-spacing:1.4px; text-transform:uppercase; color:#8A6406;">{{ $label }}</div>
            <div style="margin-top:6px; font-family: 'Courier New', Courier, monospace; font-size:26px; font-weight:bold; letter-spacing:3px; color:#001F38;">{{ $slot }}</div>
        </td>
    </tr>
</table>
