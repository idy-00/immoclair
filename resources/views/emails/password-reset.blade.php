<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation de mot de passe</title>
</head>
<body style="margin:0; padding:0; background-color:#F7F4EF; font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#F7F4EF; padding:40px 20px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px; background-color:#FEFCF8; border-radius:16px; border:1px solid #E8E0D4; overflow:hidden;">

                    {{-- Header --}}
                    <tr>
                        <td style="background-color:#1C1C1E; padding:30px 40px; text-align:center;">
                            <h1 style="margin:0; color:#ffffff; font-size:24px; font-weight:700;">ImmoClair</h1>
                            <p style="margin:8px 0 0 0; color:rgba(255,255,255,0.6); font-size:12px;">Vérifiez avant d'acheter</p>
                        </td>
                    </tr>

                    {{-- Content --}}
                    <tr>
                        <td style="padding:40px;">
                            <h2 style="margin:0 0 16px 0; color:#1C1C1E; font-size:20px; font-weight:600;">
                                Réinitialisation de votre mot de passe
                            </h2>

                            <p style="margin:0 0 16px 0; color:#3A3A3C; font-size:14px; line-height:1.6;">
                                Bonjour {{ $user->name }},
                            </p>

                            <p style="margin:0 0 24px 0; color:#3A3A3C; font-size:14px; line-height:1.6;">
                                Vous avez demandé la réinitialisation de votre mot de passe sur ImmoClair.
                                Cliquez sur le bouton ci-dessous pour créer un nouveau mot de passe.
                            </p>

                            <table role="presentation" cellspacing="0" cellpadding="0" style="margin:0 auto;">
                                <tr>
                                    <td style="background-color:#B5622A; border-radius:8px;">
                                        <a href="{{ $resetUrl }}"
                                           style="display:inline-block; padding:14px 32px; color:#ffffff; text-decoration:none; font-size:14px; font-weight:600;">
                                            Réinitialiser mon mot de passe
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:24px 0 0 0; color:#8A7968; font-size:12px; line-height:1.6;">
                                Ce lien expire dans <strong>60 minutes</strong>. Si vous n'avez pas demandé cette réinitialisation,
                                vous pouvez ignorer cet email.
                            </p>

                            <hr style="margin:30px 0; border:none; border-top:1px solid #E8E0D4;">

                            <p style="margin:0; color:#8A7968; font-size:11px; line-height:1.5;">
                                Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur :<br>
                                <a href="{{ $resetUrl }}" style="color:#B5622A; word-break:break-all;">{{ $resetUrl }}</a>
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color:#F0EDE8; padding:24px 40px; text-align:center;">
                            <p style="margin:0; color:#8A7968; font-size:11px; line-height:1.5;">
                                ImmoClair — Plateforme immobilière de confiance au Sénégal<br>
                                Cet email a été envoyé automatiquement, merci de ne pas y répondre.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
