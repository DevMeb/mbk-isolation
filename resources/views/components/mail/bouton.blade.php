@props(['href', 'plein' => true])
{{-- Le fond est porté par la cellule (bgcolor) : certaines messageries ignorent « background » en CSS sur un lien. --}}
@if ($plein)
<table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr><td bgcolor="#C2540A" style="background:#C2540A;background-color:#C2540A;border-radius:4px;"><a href="{{ $href }}" style="display:inline-block;background:#C2540A;color:#FFFFFF;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:bold;line-height:20px;text-decoration:none;padding:12px 22px;border-radius:4px;">{{ $slot }}</a></td></tr></table>
@else
<table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr><td bgcolor="#FFFFFF" style="background:#FFFFFF;border:2px solid #001E36;border-radius:4px;"><a href="{{ $href }}" style="display:inline-block;background:#FFFFFF;color:#001E36;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:bold;line-height:20px;text-decoration:none;padding:10px 20px;border-radius:4px;">{{ $slot }}</a></td></tr></table>
@endif
