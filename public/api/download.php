<?php
/**
 * Download-Hürde LifeStrings Timer
 *
 * Nimmt das Formular von /lifestrings-timer/ entgegen:
 *   1. trägt jede gültige Adresse in Brevo auf die Liste „Downloads" ein,
 *   2. startet bei gesetztem Häkchen zusätzlich das Double-Opt-in für die
 *      Update-Liste,
 *   3. leitet auf /lifestrings-timer/danke/ weiter, wo der Download-Link steht.
 *
 * Der Brevo-API-Schlüssel steht NICHT hier, sondern in einer Konfigurationsdatei
 * außerhalb des Web-Verzeichnisses (Vorlage: config/brevo.example.php im Repo).
 * Gesucht wird sie zwei Ebenen über diesem Skript, im Ordner naturalconsult-config/.
 *
 * Schlägt Brevo fehl, bekommt der Besucher den Download trotzdem – die Hürde
 * soll niemanden aussperren. Der Fehler landet im PHP-Fehlerprotokoll.
 */

declare(strict_types=1);

const DANKE = '/lifestrings-timer/danke/';
const ZURUECK = '/lifestrings-timer/#download';

function weiter(string $ziel): void
{
    header('Location: ' . $ziel, true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    weiter(ZURUECK);
}

// Honigtopf: Menschen sehen das Feld nicht. Ist es gefüllt, war es ein Bot.
// Er bekommt dieselbe Antwort, aber nichts wird gespeichert.
if (trim((string)($_POST['website'] ?? '')) !== '') {
    weiter(DANKE);
}

$email = trim((string)($_POST['email'] ?? ''));
if ($email === '' || strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    weiter(ZURUECK);
}
$update = (string)($_POST['update'] ?? '') === '1';

$configDatei = dirname(__DIR__, 2) . '/naturalconsult-config/brevo.php';
if (!is_readable($configDatei)) {
    error_log('download.php: Konfiguration fehlt: ' . $configDatei);
    weiter(DANKE);
}
/** @var array{api_key:string,liste_downloads:int,liste_updates:int,doi_vorlage:int,doi_weiterleitung:string} $cfg */
$cfg = require $configDatei;

function brevo(array $cfg, string $pfad, array $daten): bool
{
    $basis = $cfg['api_basis'] ?? 'https://api.brevo.com/v3'; // nur für Tests überschreibbar
    $ch = curl_init($basis . $pfad);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 8,
        CURLOPT_HTTPHEADER => [
            'accept: application/json',
            'content-type: application/json',
            'api-key: ' . $cfg['api_key'],
        ],
        CURLOPT_POSTFIELDS => json_encode($daten, JSON_UNESCAPED_UNICODE),
    ]);
    $antwort = curl_exec($ch);
    $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($status < 200 || $status >= 300) {
        error_log("download.php: Brevo $pfad antwortet $status: " . (is_string($antwort) ? $antwort : ''));
        return false;
    }
    return true;
}

// 1. Liste „Downloads" – ohne Double-Opt-in, wird nicht angeschrieben.
//    updateEnabled: Gibt es den Kontakt schon, kommt nur die Liste dazu.
brevo($cfg, '/contacts', [
    'email' => $email,
    'listIds' => [(int)$cfg['liste_downloads']],
    'updateEnabled' => true,
]);

// 2. Update-Liste – nur mit Häkchen, nur über Double-Opt-in.
//    Erst der Klick in der Bestätigungsmail setzt die Adresse auf die Liste.
if ($update) {
    brevo($cfg, '/contacts/doubleOptinConfirmation', [
        'email' => $email,
        'includeListIds' => [(int)$cfg['liste_updates']],
        'templateId' => (int)$cfg['doi_vorlage'],
        'redirectionUrl' => (string)$cfg['doi_weiterleitung'],
    ]);
}

weiter(DANKE);
