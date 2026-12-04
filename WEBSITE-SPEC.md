---
typ: spec
status: entwurf
erstellt: 2026-12-02
thema: naturalconsult.de auf Astro und IONOS, mit Landingpage LifeStrings Timer
ersetzt: WEBSITE-SPEC.md vom 2026-09-10 (in der Git-Historie)
---

# naturalconsult.de – Spezifikation

Arbeitsweise: Bei Abweichungen anhalten und fragen. Gibt es eine bessere Lösung als hier
beschrieben, nicht bauen, sondern vorab anmerken und klären. Nichts behaupten, was nicht
ausgeführt wurde. Jeden Schritt committen.

## 1. Ziel

- Kurzfristig: sehen, wer auf die Webseite geht, und E-Mail-Adressen von Leuten
  bekommen, die den Timer herunterladen.
- Langfristig: eigene Homepage unter naturalconsult.de, die ich selbst pflege.

## 2. Rahmen

| | |
|---|---|
| Domain | naturalconsult.de |
| Hosting | IONOS Webhosting Business, Auslieferung per SFTP |
| Technik | Astro, statischer Output, kein Server-Rendering; PHP nur für das Download-Formular |
| Inhaltspflege | Pages CMS im Browser, Inhalte als Markdown im Repo |
| Repo | naturalconsult-de (GitHub), bleibt Quelle |
| Sprache | Deutsch |
| Responsiv | vom iPhone bis zum großen Monitor |

## 3. Seiten

URLs bleiben unverändert.

| Seite | URL | Inhalt |
|---|---|---|
| Startseite | / | heutiger One-Pager, inhaltlich unverändert |
| Timer | /lifestrings-timer/ | Landingpage, Aufbau nach § 5 |
| Danke | /lifestrings-timer/danke/ | nach Anmeldung |
| Bestätigt | /lifestrings-timer/bestaetigt/ | nach dem Klick in der Bestätigungsmail der Update-Liste |
| Impressum | /impressum/ | nach § 5 DDG |
| Datenschutz | /datenschutz/ | angepasst nach § 9 |

Gemeinsames Layout: Kopf, Fußzeile mit Impressum, Datenschutz, Kontakt auf jeder Seite.

## 4. Grundentscheidungen

- Download mit E-Mail-Hürde: Pflichtfeld E-Mail, danach wird der
  Download-Link angezeigt. Bewusst nur eine Hürde, kein echter Schutz – die
  Release-URL bleibt öffentlich.
- Jede Adresse aus dem Download-Formular kommt in Brevo auf die Liste
  „Downloads". Diese Liste wird nicht angeschrieben, keine Werbung.
  Rechtsgrundlage, Speicherdauer und Widerspruch stehen in der
  Datenschutzerklärung.
- Update-Liste getrennt davon: eigene, nicht vorangekreuzte Checkbox,
  Double-Opt-in über Brevo. Der Download hängt nicht an dieser Einwilligung
  (Kopplungsverbot, Art. 7 Abs. 4 DSGVO).
- Übergabe an Brevo über ein PHP-Skript auf IONOS. Der Brevo-API-Schlüssel
  liegt nur auf dem Server, nie im Browser. Das Skript setzt die Adresse auf
  „Downloads", löst bei gesetztem Häkchen das Double-Opt-in aus und gibt den
  Download-Link zurück. Schutz gegen Spam: Honigtopf-Feld.
- Benachrichtigung: Das Skript schickt Thomas bei jedem Download eine kurze Mail
  und bei einem Brevo-Fehler eine Fehlermail mit der Antwort von Brevo. Der
  Besucher bekommt den Download in jedem Fall.
- Brevo nimmt API-Aufrufe nur von freigegebenen IP-Adressen an (Brevo →
  Sicherheit → Zugelassene IPs). Die IP des IONOS-Servers ist freigegeben.
- Webstatistik: anonym, ohne Cookies, ohne Einwilligungsbanner.
  IONOS WebAnalytics (im Tarif Webhosting Business vorhanden).
- Download bleibt GitHub-Release-Asset im Repo LifeStrings-Timer-Release.
  Downloadzahl zusätzlich über die GitHub-API.
- Schriften lokal, keine Google-Dienste, keine fremden Skripte im Normalbetrieb.

## 5. Landingpage LifeStrings Timer

Aufbau wie heute live: Kopf mit Icon, Name, Einzeiler · Bewegtbild ·
Wofür das gut ist · Nutzenblöcke mit Bild · Was er bewusst nicht tut ·
Download-Bereich mit E-Mail-Hürde und Update-Checkbox · Wer das gebaut
hat (LinkedIn) · Fußzeile mit Markenhinweis.

Installationshinweis am Download: „Nach dem Laden die App in den Ordner
‚Programme' ziehen. Beim ersten Start kommt der Hinweis, dass es sich um eine
aus dem Internet geladene Datei handelt – einmal bestätigen."

## 6. Sprache und Begriffe

- „Pomodoro" nur beschreibend im Fließtext und einmal in der Meta-Description;
  nicht in Titel, Überschrift, App-Name, Domain; kein ®, keine Tomate.
- Fußzeile: „Pomodoro Technique ist eine Marke von Francesco Cirillo.
  LifeStrings Timer steht in keiner Verbindung zu ihm."
- „Jetzt-Fokus" genau einmal. Nutzen statt Funktionen, sachlich statt werblich.

## 7. Gestaltung

- Farben: Warmweiß #faf8f5 / Warmdunkel #1e1c19, Akzent Amber #d97706 /
  #f59e0b, Text #1c1a17 / #ede9e3. Hell/Dunkel über prefers-color-scheme.
- Plus Jakarta Sans lokal aus assets/fonts/.
- Ruhig, viel Weißraum, keine Schatten, keine Zier-Animationen.
  Amber nur für Download-Knöpfe.
- Video: autoplay muted loop playsinline, Standbild bei prefers-reduced-motion.

## 8. Metadaten

- Titel „LifeStrings Timer – Fokus-Timer für macOS", Open-Graph-Bild 1200×630,
  SoftwareApplication-Schema, kein FAQ-Schema.

## 9. Rechtstexte

- Datenschutz: IONOS als Hoster (Server-Logs), IONOS WebAnalytics,
  Download-Formular mit Liste „Downloads" (Zweck, Rechtsgrundlage,
  Speicherdauer, Widerspruch), Brevo als Auftragsverarbeiter für beide Listen,
  Update-Liste mit Double-Opt-in, GitHub als Auslieferer des Downloads.
  GitHub Pages entfällt.
- Impressum unverändert.

## 10. Deploy

- Tarif: IONOS Webhosting Business (SFTP, PHP).
- GitHub Action: bei Push auf den Branch astro bauen und nach stage hochladen;
  live nur manuell (Actions → Run, Ziel „live“). Upload per SFTP in ein eigenes,
  neues Verzeichnis auf dem Webspace. Bestehende Verzeichnisse auf dem
  Webspace werden nicht angefasst.
- Die Brevo-Konfiguration (/naturalconsult-config/brevo.php) erzeugt die
  Action aus config/brevo.example.php und dem Secret BREVO_API_KEY.
- SFTP-Zugangsdaten und Brevo-API-Schlüssel als GitHub-Secrets bzw. in einer
  Konfigurationsdatei außerhalb des Web-Verzeichnisses; trägt Thomas selbst ein.
- Test auf stage.naturalconsult.de: Verwendungsart auf das neue Verzeichnis
  umstellen, Passwortschutz über „Geschützte Verzeichnisse", noindex.
- Danach DNS: nur @ und www auf das neue Verzeichnis. MX, Microsoft 365 und
  die Subdomains wiki, crm, sil bleiben unberührt. SSL über IONOS.
- Das alte WordPress auf stage bleibt als Verzeichnis liegen. Sichern oder
  löschen ist eine eigene Entscheidung, nicht Teil des Umzugs.

## 11. Arbeitspakete

1. Astro-Gerüst auf eigenem Branch, gemeinsames Layout, Assets übernehmen.
2. Alle Seiten aus § 3 überführen, Inhalt unverändert.
3. Inhalte als Markdown, Pages CMS konfigurieren (.pages.yml).
4. Download-Hürde, Update-Checkbox und PHP-Skript nach § 4; Brevo-Liste
   „Downloads" anlegen.
5. GitHub Action mit SFTP-Deploy; stage umstellen und schützen; dort testen.
6. Webstatistik in WebAnalytics prüfen und einrichten.
7. Rechtstexte nach § 9.
8. DNS umstellen, GitHub Pages abschalten, CNAME entfernen.

## 12. Akzeptanzkriterien

Jedes einzeln belegen, nicht behaupten.

1. Alle Seiten aus § 3 laufen unter naturalconsult.de von IONOS, mit HTTPS.
2. Der Download-Link erscheint erst nach Eingabe einer E-Mail-Adresse.
3. Jede Testadresse landet auf „Downloads". Mit Häkchen kommt zusätzlich die
   Bestätigungsmail, und erst nach dem Klick steht die Adresse auf der
   Update-Liste.
4. Webstatistik zeigt Seitenaufrufe; kein Cookie, kein Banner.
5. Eine Textänderung in Pages CMS ist nach dem Deploy live.
6. E-Mail über Microsoft 365 funktioniert nach der DNS-Umstellung weiter.
7. Hell, Dunkel und iPhone-Breite sehen richtig aus.
8. Impressum und Datenschutz von jeder Seite in einem Klick erreichbar.
9. LinkedIn-Vorschau zeigt Titel, Beschreibung und Bild.
10. Der Brevo-API-Schlüssel taucht in keiner ausgelieferten Datei auf.
11. stage.naturalconsult.de ist nur mit Passwort erreichbar.

## 13. Offen

1. IONOS WebAnalytics: lieferte am 2026-12-02 Fehler 500 (IONOS-Störung).
   Prüfen, ob es für naturalconsult.de zählt und was es misst.
