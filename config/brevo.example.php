<?php
// Vorlage für die Brevo-Konfiguration des Download-Formulars.
//
// NICHT ins Web-Verzeichnis legen und NICHT mit echtem Schlüssel committen.
// Auf dem IONOS-Webspace als  naturalconsult-config/brevo.php  ablegen,
// und zwar neben dem Verzeichnis, in das die Seite deployt wird:
//
//   /naturalconsult-stage/        ← Seite (enthält api/download.php)
//   /naturalconsult-config/brevo.php
//
// Werte in Brevo: API-Schlüssel unter „SMTP & API", Listen-IDs unter
// „Kontakte → Listen", Vorlagen-ID der Double-Opt-in-Mail unter „Vorlagen".

return [
    'api_key'           => 'xkeysib-…',
    'liste_downloads'   => 0,   // ID der Liste „Downloads"
    'liste_updates'     => 0,   // ID der Update-Liste
    'doi_vorlage'       => 0,   // ID der Double-Opt-in-Vorlage
    'doi_weiterleitung' => 'https://naturalconsult.de/lifestrings-timer/',
];
