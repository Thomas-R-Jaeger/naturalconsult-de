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
 * soll niemanden aussperren. Der Fehler landet im PHP-Fehlerprotokoll und, wenn
 * in der Konfiguration ein Empfänger steht, als Mail bei Thomas. Jeder
 * erfolgreiche Download löst ebenfalls eine kurze Mail aus.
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
/** @var array{api_key:string,liste_downloads:int,liste_updates:int,doi_vorlage:int,doi_weiterleitung:string,benachrichtigung?:string} $cfg */
$cfg = require $configDatei;

/**
 * Schickt Thomas eine kurze Textmail. Empfänger und Absender stehen in der
 * Konfiguration; fehlt der Empfänger, wird nichts verschickt.
 */
function melden(array $cfg, string $betreff, string $text): void
{
    $an = (string)($cfg['benachrichtigung'] ?? '');
    if ($an === '') {
        return;
    }
    $host = preg_replace('/[^a-z0-9.:-]/i', '', (string)($_SERVER['HTTP_HOST'] ?? '')) ?: 'naturalconsult.de';
    $betreff = "[$host] $betreff";
    if (isset($cfg['mail_protokoll'])) { // nur für Tests: Mail in Datei statt verschicken
        file_put_contents((string)$cfg['mail_protokoll'], "An: $an\nBetreff: $betreff\n\n$text\n----\n", FILE_APPEND);
        return;
    }
    // Kein eigener Absender: IONOS lehnt jeden Absender ab, der kein Postfach im
    // IONOS-Vertrag ist (sendmail-Fehler 65/69). Ohne From setzt IONOS selbst einen.
    $kopf = "MIME-Version: 1.0\r\n"
        . "Content-Type: text/plain; charset=UTF-8\r\n"
        . "Content-Transfer-Encoding: 8bit";
    $ok = mail($an, '=?UTF-8?B?' . base64_encode($betreff) . '?=', $text, $kopf);
    if (!$ok) {
        error_log('download.php: Mail an ' . $an . ' nicht verschickt: ' . $betreff);
    }
}

/** Ruft die Brevo-API auf. Gibt null zurück, wenn alles klappt, sonst die Fehlerbeschreibung. */
function brevo(array $cfg, string $pfad, array $daten): ?string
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
    $curlFehler = curl_error($ch);
    curl_close($ch);
    if ($status >= 200 && $status < 300) {
        return null;
    }
    $fehler = "Brevo $pfad antwortet $status"
        . ($curlFehler !== '' ? " ($curlFehler)" : '')
        . ': ' . substr(is_string($antwort) ? $antwort : '', 0, 500);
    error_log('download.php: ' . $fehler);
    return $fehler;
}

/**
 * Ziel nach dem Klick in der Bestätigungsmail. Ein Pfad wie
 * /lifestrings-timer/bestaetigt/ wird mit der aufgerufenen Domain ergänzt, so
 * gilt dieselbe Konfiguration für stage und live. Eine volle URL bleibt, wie sie ist.
 */
function weiterleitung(string $ziel): string
{
    if (!str_starts_with($ziel, '/')) {
        return $ziel;
    }
    $host = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
    if (!in_array($host, ['naturalconsult.de', 'www.naturalconsult.de', 'stage.naturalconsult.de'], true)) {
        $host = 'naturalconsult.de';
    }
    return 'https://' . $host . $ziel;
}

$fehler = [];

// 1. Liste „Downloads" – ohne Double-Opt-in, wird nicht angeschrieben.
//    updateEnabled: Gibt es den Kontakt schon, kommt nur die Liste dazu.
$fehler[] = brevo($cfg, '/contacts', [
    'email' => $email,
    'listIds' => [(int)$cfg['liste_downloads']],
    'updateEnabled' => true,
]);

// 2. Update-Liste – nur mit Häkchen, nur über Double-Opt-in.
//    Erst der Klick in der Bestätigungsmail setzt die Adresse auf die Liste.
if ($update) {
    $fehler[] = brevo($cfg, '/contacts/doubleOptinConfirmation', [
        'email' => $email,
        'includeListIds' => [(int)$cfg['liste_updates']],
        'templateId' => (int)$cfg['doi_vorlage'],
        'redirectionUrl' => weiterleitung((string)$cfg['doi_weiterleitung']),
    ]);
}
$fehler = array_values(array_filter($fehler));

// 3. Benachrichtigung an Thomas: bei jedem Download, bei Fehlern mit Hinweis.
date_default_timezone_set('Europe/Berlin');
$zeit = date('d.m.Y H:i');
$text = "Adresse: $email\n"
    . 'Update-Liste gewünscht: ' . ($update ? ($fehler === [] ? 'ja (Bestätigungsmail verschickt)' : 'ja') : 'nein') . "\n"
    . "Zeit: $zeit\n";
if ($fehler === []) {
    melden($cfg, 'Neuer Download LifeStrings Timer', $text);
} else {
    melden($cfg, 'FEHLER beim Download-Formular',
        "Die Adresse ist NICHT vollständig in Brevo angekommen. Bitte von Hand nachtragen.\n\n"
        . $text . "\n" . implode("\n", $fehler) . "\n\n"
        . "Häufige Ursachen: Brevo blockiert die IP-Adresse des Servers (Brevo → Sicherheit → Zugelassene IPs)"
        . " oder der API-Schlüssel ist abgelaufen (Brevo → SMTP & API).\n");
}

weiter(DANKE);
