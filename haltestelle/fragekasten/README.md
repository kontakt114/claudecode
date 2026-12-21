# Fragekasten – so kommt er auf deinen Webspace

Vier Dateien. Keine Datenbank, kein Login, kein Plugin.

| Datei | Was sie tut |
|---|---|
| `index.html` | Die Seite mit dem Formular |
| `senden.php` | Schickt die Frage per Mail an dein Postfach. Speichert nichts. |
| `danke.html` | Die Seite nach dem Abschicken |
| `stil.css` | Das Aussehen |

## 1. Prüfen: Kann dein Webspace PHP?

Fast jeder deutsche Webhoster kann das (IONOS, Strato, all-inkl, Hetzner, netcup …). Im Kundenmenü steht es meist unter „PHP-Version“. Version 8 oder neuer ist gut.

## 2. Ein Postfach anlegen

Im Kundenmenü deines Webhosters zwei Adressen anlegen:

- **`fragen@deine-domain.de`** – ein echtes Postfach. Hier landen die Fragen.
- **`fragekasten@deine-domain.de`** – reicht als Weiterleitung oder Alias. Das ist der Absender.

Warum nicht Google Workspace? Die Fragen sind Gesundheitsdaten. Sie bleiben besser beim deutschen Hoster, auf dem gleichen Server wie die Seite.

## 3. Zwei Zeilen in `senden.php` anpassen

Öffne `senden.php` mit einem Texteditor (nicht Word). Oben stehen:

```php
const EMPFAENGER = 'fragen@DEINE-DOMAIN.de';
const ABSENDER   = 'fragekasten@DEINE-DOMAIN.de';
```

Trag deine echten Adressen ein. Speichern. Fertig.

## 4. Links zu Impressum und Datenschutz eintragen

In `index.html` und `danke.html` stehen Platzhalter:

- `[LINK ZUM IMPRESSUM]`
- `[LINK ZUR DATENSCHUTZERKLÄRUNG]`

Ersetz sie durch die echten Adressen, z. B. `https://deine-domain.de/impressum`. Ohne Datenschutzerklärung bitte nicht live gehen. Hier geht es um Gesundheitsdaten.

## 5. Hochladen

Zwei Wege, beide gehen:

- **Dateimanager im Kundenmenü** – einfacher. Einen Ordner `fragekasten` anlegen, die vier Dateien hineinziehen.
- **FTP-Programm** wie FileZilla – Zugangsdaten stehen im Kundenmenü unter „FTP“ oder „SFTP“.

Danach ist der Fragekasten unter `https://deine-domain.de/fragekasten/` erreichbar.

## 6. Testen

1. Seite öffnen. Frage eintippen. Ein paar Sekunden warten. Abschicken.
2. Kommt die Danke-Seite? Gut.
3. Kommt die Mail im Postfach an? Sehr gut. Auch im Spam-Ordner nachsehen.
4. Einmal mit dem Wort „Suizid“ testen. Der Betreff muss mit **DRINGEND LESEN** beginnen.

Keine Mail? Meist stimmt der Absender nicht. Er muss zu deiner Domain gehören.

## Was der Fragekasten bewusst nicht tut

- Er speichert keine IP-Adressen.
- Er legt nichts auf dem Server ab. Die Frage existiert nur in deinem Postfach.
- Die Wortliste für „DRINGEND LESEN“ ist grob. Sie übersieht Dinge. Sie schlägt falsch an. Sie ersetzt nicht, dass du jede Frage liest.

## Spam-Schutz

Zwei stille Fallen, kein Captcha:

- Ein unsichtbares Feld. Menschen sehen es nicht, Bots füllen es aus.
- Wer schneller als 3 Sekunden abschickt, ist kein Mensch.

Bots sehen trotzdem die Danke-Seite. So merken sie nichts.
