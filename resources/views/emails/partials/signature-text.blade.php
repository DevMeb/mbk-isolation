{!! config('company.signature.nom') !!}
{!! config('company.signature.titre') !!} — {!! config('company.name') !!}
@if (config('company.phone'))
Tél. {!! config('company.phone') !!}
@endif
@if (config('company.email'))
{!! config('company.email') !!}
@endif
{!! preg_replace('#^https?://#', '', rtrim(config('app.url'), '/')) !!}
