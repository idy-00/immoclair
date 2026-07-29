<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Code de vérification</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background-color: #f5f5f5;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f5f5f5; padding: 40px 20px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 480px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);">
                    <tr>
                        <td style="background: linear-gradient(135deg, #1B4F72 0%, #2E86AB 100%); padding: 32px; text-align: center;">
                            <span style="font-size: 28px; font-weight: 700; color: #ffffff;">Immo</span><span style="font-size: 28px; font-weight: 700; color: #D4AF37;">Clair</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 40px 32px;">
                            <h1 style="margin: 0 0 16px; font-size: 22px; font-weight: 600; color: #1a1a1a; text-align: center;">
                                Vérification de connexion
                            </h1>
                            <p style="margin: 0 0 24px; font-size: 15px; line-height: 1.6; color: #666666; text-align: center;">
                                Bonjour {{ $user->name }},<br>
                                Voici votre code de vérification pour vous connecter :
                            </p>

                            <div style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 12px; padding: 24px; text-align: center; margin: 24px 0;">
                                <span style="font-size: 36px; font-weight: 700; letter-spacing: 8px; color: #1B4F72; font-family: 'Monaco', 'Consolas', monospace;">{{ $code }}</span>
                            </div>

                            <p style="margin: 24px 0 0; font-size: 14px; line-height: 1.6; color: #999999; text-align: center;">
                                Ce code expire dans <strong>10 minutes</strong>.
                            </p>

                            <div style="margin-top: 32px; padding-top: 24px; border-top: 1px solid #eee;">
                                <p style="margin: 0; font-size: 13px; color: #999999; text-align: center;">
                                    Cette vérification est requise car votre compte est de type <strong>{{ $user->getSellerTypeLabel() }}</strong>.
                                </p>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: #f8f9fa; padding: 20px 32px; text-align: center;">
                            <p style="margin: 0; font-size: 12px; color: #999999;">
                                Si vous n'avez pas demandé ce code, ignorez cet email.<br>
                                Quelqu'un a peut-etre essayé de se connecter à votre compte.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
