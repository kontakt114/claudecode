<?php
/*
 * Haltestelle – Fragekasten
 * Nimmt eine Frage aus dem Formular an und schickt sie per E-Mail an dein Postfach.
 * Es wird nichts auf dem Server gespeichert und keine IP-Adresse erfasst.
 *
 * ── HIER DEINE WERTE EINTRAGEN ───────────────────────────────────────────
 */
const EMPFAENGER = 'fragen@DEINE-DOMAIN.de';     // Postfach, in dem die Fragen ankommen (am besten beim deutschen Webhoster)
const ABSENDER   = 'fragekasten@DEINE-DOMAIN.de'; // Absender: muss eine Adresse deiner eigenen Domain sein, sonst landen Mails im Spam
const BETREFF    = 'Neue Frage im Fragekasten';
/* ──────────────────────────────────────────────────────────────────────── */

const MAX_FRAGE    = 2000;
const MIN_SEKUNDEN = 3;

/*
 * Grobe Wortliste. Sie entscheidet nichts. Sie setzt nur „DRINGEND LESEN“ in den Betreff,
 * damit solche Fragen in deinem Postfach oben auffallen. Sie übersieht vieles und schlägt
 * manchmal falsch an. Lies trotzdem jede Frage.
 */
const SIGNALWOERTER = [
    'suizid', 'selbstmord', 'umbringen', 'lebensmüde', 'nicht mehr leben',
    'nicht mehr aufwachen', 'nicht mehr da sein', 'sterben', 'tot sein',
    'ritzen', 'verletze mich', 'abschied', 'keinen sinn mehr', 'will nicht mehr',
];

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: ./', true, 303);
    exit;
}

$frage        = trim((string)($_POST['frage'] ?? ''));
$email        = trim((string)($_POST['email'] ?? ''));
$falle        = (string)($_POST['webseite'] ?? '');
$zeit         = (string)($_POST['zeit'] ?? '');
$einwilligung = ($_POST['einwilligung'] ?? '') === 'ja';

// Spam: Falle ausgefüllt oder in unter 3 Sekunden abgeschickt. Bots bekommen trotzdem „Danke“ zu sehen.
if ($falle !== '' || (ctype_digit($zeit) && time() - (int)$zeit < MIN_SEKUNDEN)) {
    header('Location: danke.html', true, 303);
    exit;
}

if ($frage === '') {
    seite('Da fehlt noch deine Frage', 'Das Feld für die Frage war leer. Geh bitte einen Schritt zurück und schreib sie noch einmal.');
}
if (mb_strlen($frage, 'UTF-8') > MAX_FRAGE) {
    seite('Deine Frage ist zu lang', 'Bitte kürze sie auf höchstens 2.000 Zeichen. Geh einen Schritt zurück, dein Text ist noch da.');
}
if (!$einwilligung) {
    seite('Ein Häkchen fehlt', 'Ohne dein Einverständnis darf ich die Frage nicht speichern. Geh bitte einen Schritt zurück und setz das Häkchen.');
}

$email = str_replace(["\r", "\n"], '', $email);
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    seite('Die E-Mail-Adresse stimmt nicht', 'Bitte prüf die Adresse. Oder lass das Feld leer, dann bleibt deine Frage anonym.');
}

$dringend = false;
$klein = mb_strtolower($frage, 'UTF-8');
foreach (SIGNALWOERTER as $wort) {
    if (mb_strpos($klein, $wort, 0, 'UTF-8') !== false) {
        $dringend = true;
        break;
    }
}

$betreff = ($dringend ? 'DRINGEND LESEN: ' : '') . BETREFF;
$text  = "Neue Frage im Fragekasten\n";
$text .= 'Eingegangen: ' . date('d.m.Y, H:i') . " Uhr\n";
$text .= 'Antwort gewünscht an: ' . ($email !== '' ? $email : 'anonym, keine Adresse angegeben') . "\n";
if ($dringend) {
    $text .= "\nACHTUNG: Die Frage enthält mögliche Warnsignale. Bitte zuerst lesen.\n";
}
$text .= "\n----------------------------------------\n\n";
$text .= $frage . "\n";

$kopf = [
    'From: Haltestelle Fragekasten <' . ABSENDER . '>',
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
];
if ($email !== '') {
    $kopf[] = 'Reply-To: ' . $email;
}

mb_internal_encoding('UTF-8');
$ok = mail(EMPFAENGER, mb_encode_mimeheader($betreff, 'UTF-8'), $text, implode("\r\n", $kopf));

if (!$ok) {
    seite('Das hat leider nicht geklappt', 'Deine Frage konnte gerade nicht verschickt werden. Das liegt an uns, nicht an dir. Bitte versuch es später noch einmal.');
}

header('Location: danke.html', true, 303);
exit;

/** Gibt eine einfache Seite im Haltestelle-Stil aus und beendet das Skript. */
function seite(string $titel, string $text): void
{
    $t = htmlspecialchars($titel, ENT_QUOTES, 'UTF-8');
    $x = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    header('Content-Type: text/html; charset=UTF-8');
    echo <<<HTML
<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>{$t} – Haltestelle</title>
<link rel="stylesheet" href="stil.css">
</head>
<body>
<div class="krisenleiste"><div class="innen"><span>Akut in Not? <strong>Notruf 112</strong> · Telefonseelsorge <strong>0800 111 0 111</strong> oder <strong>0800 111 0 222</strong></span></div></div>
<main class="innen schmal" style="padding-top: 64px">
  <div class="antwort">
    <h1>{$t}</h1>
    <p>{$x}</p>
    <p><a href="javascript:history.back()">Einen Schritt zurück</a></p>
  </div>
</main>
</body>
</html>
HTML;
    exit;
}
