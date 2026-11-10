<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Signature de mail — {{ $entreprise }}</title>
    <link rel="icon" href="/favicon.svg?v=2" type="image/svg+xml">
    <style>
        body { margin: 0; background: #F5F8FA; color: #001E36; font: 16px/1.5 Arial, Helvetica, sans-serif; }
        main { max-width: 34rem; margin: 0 auto; padding: 24px 16px 48px; }
        h1 { font-size: 22px; margin: 0 0 4px; }
        .aide { color: #4B5A6E; margin: 0 0 20px; }
        .carte { background: #fff; border: 1px solid #D9E1E8; border-radius: 4px; padding: 20px; }
        button { margin-top: 16px; width: 100%; padding: 14px; border: 0; border-radius: 4px; background: #C2540A; color: #fff; font: 600 17px Arial, sans-serif; }
        button:focus-visible { outline: 3px solid #001E36; outline-offset: 2px; }
        #etat { min-height: 1.5em; margin: 8px 0 0; font-weight: 600; text-align: center; }
        ol { padding-left: 1.3em; margin: 24px 0 0; }
        li { margin-bottom: 10px; }
        b { color: #001E36; }
    </style>
</head>
<body>
<main>
    <h1>Votre signature de mail</h1>
    <p class="aide">À ouvrir dans Safari sur l'iPhone, puis à coller dans l'application Mail.</p>

    <div class="carte">
        {{-- Signature : tableaux et styles en ligne, seuls compris par toutes les messageries --}}
        <div id="signature">
            <table cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;font-family:Arial,Helvetica,sans-serif;color:#001E36;">
                <tr>
                    <td style="padding:0 0 10px 0;">
                        <a href="https://{{ $site }}" style="text-decoration:none;"><img src="{{ $logo }}" width="200" height="53" alt="{{ $entreprise }}" style="display:block;border:0;width:200px;height:53px;"></a>
                    </td>
                </tr>
                <tr>
                    <td style="border-left:3px solid #E8650A;padding:2px 0 2px 10px;">
                        <div style="font-size:15px;font-weight:bold;color:#001E36;">{{ $nom }}</div>
                        <div style="font-size:13px;color:#4B5A6E;">{{ $titre }} — {{ $entreprise }}</div>
                    </td>
                </tr>
                <tr>
                    <td style="padding:8px 0 0 0;font-size:13px;line-height:20px;color:#001E36;">
                        @if ($telephone)
                            Tél. <a href="{{ $telephoneLien }}" style="color:#001E36;text-decoration:none;">{{ $telephone }}</a><br>
                        @endif
                        <a href="mailto:{{ $email }}" style="color:#C2540A;text-decoration:none;">{{ $email }}</a><br>
                        <a href="https://{{ $site }}" style="color:#C2540A;text-decoration:none;">{{ $site }}</a>
                    </td>
                </tr>
                <tr>
                    <td style="padding:6px 0 0 0;font-size:11px;color:#4B5A6E;">
                        Calorifuge et isolation des gaines de ventilation<br>{{ $zone }}
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <button type="button" id="copier">Copier la signature</button>
    <p id="etat" role="status"></p>

    <ol>
        <li>Touchez <b>Copier la signature</b>.</li>
        <li>Ouvrez <b>Réglages</b> → <b>Apps</b> → <b>Mail</b> → <b>Signature</b> (sur les iOS plus anciens : Réglages → Mail → Signature).</li>
        <li>Effacez « Envoyé de mon iPhone », faites un appui long dans la zone, puis <b>Coller</b>.</li>
        <li>Si les couleurs ou le logo disparaissent : <b>secouez l'iPhone</b> juste après le collage et touchez <b>Annuler</b>.</li>
        <li>Envoyez-vous un mail de test pour vérifier le résultat.</li>
    </ol>
</main>
<script>
    document.getElementById('copier').addEventListener('click', async () => {
        const bloc = document.getElementById('signature');
        const etat = document.getElementById('etat');
        try {
            await navigator.clipboard.write([new ClipboardItem({
                'text/html': new Blob([bloc.innerHTML], { type: 'text/html' }),
                'text/plain': new Blob([bloc.innerText], { type: 'text/plain' }),
            })]);
            etat.textContent = 'Signature copiée.';
        } catch (e) {
            // Repli : sélection de la signature puis copie classique
            const plage = document.createRange();
            plage.selectNodeContents(bloc);
            const selection = window.getSelection();
            selection.removeAllRanges();
            selection.addRange(plage);
            etat.textContent = document.execCommand('copy') ? 'Signature copiée.' : 'Copie impossible : sélectionnez la signature à la main puis « Copier ».';
        }
    });
</script>
</body>
</html>
