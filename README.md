# naturalconsult.de

Website von Thomas Jäger: One-Pager, Landingpage LifeStrings Timer, Impressum, Datenschutz.
Astro, statische Seiten; PHP nur für das Download-Formular (`public/api/download.php`).

- Was die Seite ist und tut: [WEBSITE-SPEC.md](WEBSITE-SPEC.md)
- Betrieb (Hosting, DNS, Zugänge): im Vault unter `Areas/KI-OS/Infrastruktur/Website-naturalconsult.md`

## Lokal starten

    npm install
    npm run dev

## Ablauf einer Änderung

1. Texte: in Pages CMS (https://app.pagescms.org) ändern. Daraus wird ein Commit, der automatisch auf stage landet.
2. Code oder Design: ändern und auf den Branch `astro` pushen. Das landet ebenfalls automatisch auf stage.
3. Prüfen auf https://stage.naturalconsult.de (Passwortschutz).
4. Live nur von Hand: Actions → „Deploy zu IONOS“ → Run workflow, Ziel `live`.

## Geheimnisse

SFTP-Zugang und Brevo-API-Schlüssel stehen nur in den GitHub-Secrets.
`config/brevo.php` ist lokal und nicht im Repo; die Vorlage ist `config/brevo.example.php`.
