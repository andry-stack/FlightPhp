<?php

/**
 * Routes pour l'administration et la traçabilité (journal d'audit)
 * Géré par : andry-stack (ETU 4371)
 */

use \Flight;

// Journal d'audit (réservé à l'administrateur)
Flight::route('GET /admin/journal', function() {
    // TODO: AdminJournalController::index()
});

Flight::route('GET /admin/journal/export', function() {
    // TODO: AdminJournalController::export() (optionnel)
});
