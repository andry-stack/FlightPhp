<?php

/**
 * Routes pour la sécurité du compte (mot de passe oublié, vérification e-mail)
 * Géré par : Ranton1704 (ETU 4242)
 */

use \Flight;

// Mot de passe oublié
Flight::route('GET /mot-de-passe-oublie', function() {
    // TODO: PasswordResetController::showForm()
});

Flight::route('POST /mot-de-passe-oublie', function() {
    // TODO: PasswordResetController::request()
});

Flight::route('GET /reinitialiser/@token', function($token) {
    // TODO: PasswordResetController::showResetForm($token)
});

Flight::route('POST /reinitialiser/@token', function($token) {
    // TODO: PasswordResetController::reset($token)
});

// Vérification d'e-mail
Flight::route('GET /verifier-email/@token', function($token) {
    // TODO: EmailVerificationController::verify($token)
});

Flight::route('POST /renvoyer-verification', function() {
    // TODO: EmailVerificationController::resend()
});
