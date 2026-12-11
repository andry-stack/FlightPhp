<?php

namespace app\services;

/**
 * Service d'envoi d'e-mails (envoi simulé via fichier de log)
 * Auteur : Ranton1704 (ETU 4242)
 */
class Mailer
{
    /**
     * Envoie un e-mail (simulé : écrit dans un fichier de log)
     * 
     * @param string $to Destinataire
     * @param string $subject Sujet
     * @param string $body Corps du message
     * @return void
     */
    public static function send(string $to, string $subject, string $body): void
    {
        // TODO: Implémenter l'écriture dans storage/logs/mail.log
        // Format: [YYYY-MM-DD HH:MM:SS] To: {to} | Subject: {subject} | Body: {body}
    }
}
