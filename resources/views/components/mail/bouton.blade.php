@props(['href', 'plein' => true])
@if ($plein)
<a href="{{ $href }}" style="display:inline-block;background:#C2540A;color:#FFFFFF;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:bold;line-height:20px;text-decoration:none;padding:12px 22px;border-radius:4px;">{{ $slot }}</a>
@else
<a href="{{ $href }}" style="display:inline-block;background:#FFFFFF;color:#001E36;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:bold;line-height:20px;text-decoration:none;padding:10px 20px;border-radius:4px;border:2px solid #001E36;">{{ $slot }}</a>
@endif
