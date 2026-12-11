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
        if (filter_var($to, FILTER_VALIDATE_EMAIL) === false) {
            throw new \InvalidArgumentException('Le destinataire de l’e-mail n’est pas valide.');
        }

        $directory = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'logs';
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new \RuntimeException('Impossible de créer le dossier de journaux des e-mails.');
        }

        $entry = json_encode([
            'date' => date('Y-m-d H:i:s'),
            'to' => $to,
            'subject' => $subject,
            'body' => $body
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if ($entry === false) {
            throw new \RuntimeException('Impossible d’encoder le message à journaliser.');
        }

        $logFile = $directory . DIRECTORY_SEPARATOR . 'mail.log';
        if (file_put_contents($logFile, $entry . PHP_EOL, FILE_APPEND | LOCK_EX) === false) {
            throw new \RuntimeException('Impossible d’écrire dans le journal des e-mails.');
        }
    }
}
