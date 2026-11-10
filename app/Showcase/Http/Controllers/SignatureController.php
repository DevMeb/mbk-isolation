<?php

namespace App\Showcase\Http\Controllers;

use App\Showcase\Telephone;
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
            'telephoneLien' => $telephone ? Telephone::lien($telephone) : null,
            'site' => preg_replace('#^https?://#', '', rtrim(config('app.url'), '/')),
            'logo' => rtrim(config('app.url'), '/').'/images/marque/mbk-isolation-logo-480.png',
            'zone' => config('company.area'),
        ])->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
