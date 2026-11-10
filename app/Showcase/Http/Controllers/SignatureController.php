<?php

namespace App\Showcase\Http\Controllers;

use Illuminate\Http\Response;

/** Page à ouvrir sur l'iPhone du gérant pour copier sa signature de mail (non indexée). */
class SignatureController
{
    public function __invoke(): Response
    {
        $telephone = config('company.phone');

        return response()->view('signature', [
            'nom' => config('company.signature.nom'),
            'titre' => config('company.signature.titre'),
            'entreprise' => config('company.name'),
            'email' => config('company.email'),
            'telephone' => $telephone,
            'telephoneLien' => $telephone ? self::lienTelephone($telephone) : null,
            'site' => preg_replace('#^https?://#', '', rtrim(config('app.url'), '/')),
            'logo' => rtrim(config('app.url'), '/').'/images/marque/mbk-isolation-logo-480.png',
            'zone' => config('company.area'),
        ])->header('X-Robots-Tag', 'noindex, nofollow');
    }

    /** « 06 12 34 56 78 » → « tel:+33612345678 » (numéro français à 10 chiffres), sinon chiffres bruts. */
    private static function lienTelephone(string $telephone): string
    {
        $chiffres = preg_replace('/\D/', '', $telephone);

        return 'tel:'.(strlen($chiffres) === 10 && str_starts_with($chiffres, '0') ? '+33'.substr($chiffres, 1) : $chiffres);
    }
}
