<?php
// Vorlage für die Brevo-Konfiguration des Download-Formulars.
//
// NICHT ins Web-Verzeichnis legen und NICHT mit echtem Schlüssel committen.
// Die GitHub Action erzeugt daraus brevo.php: Sie setzt das Secret
// BREVO_API_KEY beim api_key ein und lädt die Datei hoch.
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
    'liste_downloads'   => 5,   // Liste „Downloads" (Ordner LifeStrings)
    'liste_updates'     => 4,   // Liste „LifeStrings-Timer" = Update-Liste
    'doi_vorlage'       => 5,   // Vorlage „DOI – LifeStrings Timer Updates" (Tag optin)
    'doi_weiterleitung' => '/lifestrings-timer/bestaetigt/', // Pfad: Domain kommt aus dem Aufruf (stage oder live)
    'benachrichtigung'  => 'thomas.jaeger@naturalconsult.de', // Mail bei jedem Download und bei Fehlern; leer = keine Mail
    'absender'          => 'website@naturalconsult.de',
];
