<?php

namespace App\Core;

class Mailer
{
    /**
     * Envoie un email.
     * En local (XAMPP sans sendmail configuré) : écrit dans storage/mail.log
     * En production : utilise mail() PHP standard
     */
    public static function send(string $to, string $subject, string $body): bool
    {
        $from     = defined('MAIL_FROM')      ? MAIL_FROM      : 'noreply@livratrack.ga';
        $fromName = defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : 'LivraTrack';

        $headers  = "From: {$fromName} <{$from}>\r\n";
        $headers .= "Reply-To: {$from}\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

        // Toujours journaliser (utile pour démo locale)
        self::log($to, $subject, $body);

        // Tentative d'envoi réel
        $sent = @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);

        return $sent;
    }

    // ── Templates ──────────────────────────────────────

    public static function statutUpdate(
        string $to,
        string $clientNom,
        string $numeroSuivi,
        string $statut,
        string $localisation,
        string $commentaire = ''
    ): bool {
        $label    = self::statutLabel($statut);
        $comments = $commentaire ? "<p><em>{$commentaire}</em></p>" : '';
        $body = self::wrap("
            <h2>Mise a jour de votre livraison</h2>
            <p>Bonjour <strong>" . htmlspecialchars($clientNom) . "</strong>,</p>
            <p>Votre colis <strong>" . htmlspecialchars($numeroSuivi) . "</strong>
               vient de changer de statut :</p>
            <table style='width:100%;border-collapse:collapse;margin:16px 0;'>
                <tr>
                    <td style='padding:10px;background:#f1f5f9;font-weight:bold;width:40%;'>Nouveau statut</td>
                    <td style='padding:10px;'><span style='background:#0f766e;color:#fff;padding:4px 12px;border-radius:20px;font-size:13px;'>"
                        . htmlspecialchars($label) . "</span></td>
                </tr>
                <tr>
                    <td style='padding:10px;background:#f1f5f9;font-weight:bold;'>Localisation</td>
                    <td style='padding:10px;'>" . htmlspecialchars($localisation) . "</td>
                </tr>
            </table>
            {$comments}
            <p style='color:#64748b;font-size:12px;margin-top:24px;'>
                Cet email est envoye automatiquement par LivraTrack Gabon.
            </p>
        ");

        return self::send($to, "Colis {$numeroSuivi} — {$label}", $body);
    }

    public static function retardAlert(
        string $to,
        string $clientNom,
        string $numeroSuivi,
        string $datePrevu
    ): bool {
        $date = $datePrevu ? date('d/m/Y', strtotime($datePrevu)) : 'non définie';
        $body = self::wrap("
            <h2 style='color:#b91c1c;'>⚠ Alerte : livraison en retard</h2>
            <p>Bonjour <strong>" . htmlspecialchars($clientNom) . "</strong>,</p>
            <p>Nous vous informons que votre colis <strong>" . htmlspecialchars($numeroSuivi) . "</strong>
               n'a pas encore été livré alors que la date prévue était le
               <strong>{$date}</strong>.</p>
            <p>Nos équipes font le nécessaire pour finaliser la livraison dans les plus brefs délais.
               Nous nous excusons pour ce désagrément.</p>
            <p style='color:#64748b;font-size:12px;margin-top:24px;'>
                Cet email est envoyé automatiquement par LivraTrack Gabon.
            </p>
        ");

        return self::send($to, "Retard livraison {$numeroSuivi}", $body);
    }

    public static function resetPassword(string $to, string $resetUrl): bool
    {
        $body = self::wrap("
            <h2>Reinitialisation de mot de passe</h2>
            <p>Vous avez demande a reinitialiser votre mot de passe sur LivraTrack.</p>
            <p style='margin:24px 0;'>
                <a href='" . htmlspecialchars($resetUrl) . "'
                   style='background:#0f766e;color:#fff;padding:12px 24px;
                          border-radius:6px;text-decoration:none;font-weight:bold;'>
                    Reinitialiser mon mot de passe
                </a>
            </p>
            <p style='color:#64748b;font-size:12px;'>
                Ce lien expire dans <strong>30 minutes</strong>.<br>
                Si vous n'avez pas fait cette demande, ignorez cet email.
            </p>
        ");

        return self::send($to, 'Reinitialisation de votre mot de passe — ' . APP_NAME, $body);
    }

    // ── Helpers privés ─────────────────────────────────

    private static function wrap(string $content): string
    {
        $appName = defined('APP_NAME') ? APP_NAME : 'LivraTrack';
        return "<!doctype html><html><head><meta charset='utf-8'></head>
        <body style='font-family:Arial,sans-serif;color:#1e293b;background:#f4f6f8;padding:24px;'>
            <div style='max-width:560px;margin:0 auto;background:#fff;border-radius:10px;
                        padding:32px;box-shadow:0 4px 16px rgba(0,0,0,.08);'>
                <p style='font-size:20px;font-weight:800;color:#0f766e;margin:0 0 20px;'>
                    {$appName}
                </p>
                {$content}
            </div>
        </body></html>";
    }

    private static function statutLabel(string $s): string
    {
        $map = [
            'enregistree'     => 'Enregistrée',
            'prise_en_charge' => 'Prise en charge',
            'en_transit'      => 'En transit',
            'arrivee_zone'    => 'Arrivée en zone',
            'livree'          => 'Livrée',
            'annulee'         => 'Annulée',
        ];
        return $map[$s] ?? ucfirst(str_replace('_', ' ', $s));
    }

    private static function log(string $to, string $subject, string $body): void
    {
        $logFile = defined('MAIL_LOG') ? MAIL_LOG : __DIR__ . '/../../storage/mail.log';
        $dir     = dirname($logFile);

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $entry = sprintf(
            "\n[%s]\nTO:      %s\nSUBJECT: %s\n%s\n",
            date('Y-m-d H:i:s'),
            $to,
            $subject,
            str_repeat('-', 60)
        );

        file_put_contents($logFile, $entry, FILE_APPEND);
    }
}
