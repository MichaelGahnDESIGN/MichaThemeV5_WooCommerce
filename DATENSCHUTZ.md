# Datenschutz: MichaThemeV5 für WooCommerce (Theme und Plugin)

**Entwurf, bitte anwaltlich prüfen lassen.**

Stand: Code vom 13.12.2026 (eingebauter MGD-Baukasten 1.24.0 im Plugin).
Hier steht nur, was im Programmcode zu sehen ist. Was die Server der Gegenseite mit den Daten machen, ist nicht geprüft.

Hinweise stehen schon in der [README](README.md), Abschnitt "Datenschutz: Aktiv-Meldung". Diese Datei ergänzt sie. Die README nennt dort fünf gesendete Angaben. Nach der ersten Meldung wird zusätzlich ein Installations-Schlüssel mitgeschickt (Abschnitt 4).

## 1. Kurz gesagt

- Für Shop-Besucher: Schriften liegen beim Theme, keine Analyse-Dienste, keine eigenen Cookies im Theme-Code.
- YouTube und Vimeo werden voreingestellt erst nach einem Klick geladen.
- Das **Theme allein** meldet sich nicht. Das **Plugin** meldet sich bei `theme.michael-gahn.de`, **von Anfang an eingeschaltet**.

## 2. Shop-Besucher

| Funktion | Was passiert |
|---|---|
| Hell/Dunkel umschalten | Wahl wird im Browser gespeichert (`localStorage` `mt-mode`), erst wenn der Besucher umschaltet |
| Favoriten | Liste wird nur im Browser gespeichert (`localStorage` `mt-favs`, höchstens 50) |
| Videos (YouTube, Vimeo) | Platzhalter; erst nach Klick lädt der Browser das Video (`youtube-nocookie.com` bzw. `player.vimeo.com`). Schaltest du die Zwei-Klick-Funktion ab, laden Videos sofort |

WooCommerce und WordPress setzen eigene Cookies (Warenkorb, Anmeldung). Diese, Zahlungsanbieter, Profilbilder in Bewertungen und andere Plugins sind hier nicht geprüft.

## 3. Was gespeichert wird

| Ort | Inhalt | Beim Löschen des Plugins |
|---|---|---|
| Theme-Einstellungen (Customizer) | Gestaltung, Angaben zu Rechtstexten, ggf. Lizenzschlüssel | bleiben stehen |
| Optionen `michatheme_v5_...` | Lizenzschlüssel, Farbpalette, Stand, Sicherung der Einstellungen | werden gelöscht (Lizenzschlüssel wandert in die Theme-Einstellung zurück) |
| Benutzer-Feld `mt_plugin_notice_until` | Hinweis ausgeblendet bis | bleibt stehen |
| Demo-Import | Beispielprodukte und Bilder | bleiben, bis du sie entfernst |

## 4. Verbindungen (gilt für die Verwaltung)

Bei jeder Verbindung sieht die Gegenseite technisch die IP-Adresse deines Webservers.

| Wann | Ziel | Was wird gesendet |
|---|---|---|
| Plugin: Meldung der Installation und Update-Prüfung. Eingeschaltet, solange du sie nicht abschaltest. Höchstens einmal am Tag im Verwaltungsbereich, außerdem bei der Update-Suche | `https://theme.michael-gahn.de/api/v1/updates/michatheme-v5-woocommerce.json` | zufällige Installations-ID, Plattform (`woocommerce`), Domain des Shops, Plugin-Version, nach der ersten Meldung ein Installations-Schlüssel, Kennung `MGDInstallClient` |
| Update-Prüfung bei abgeschalteter Meldung oder bei Ausfall | `https://theme.michael-gahn.de/plugin-updates/michatheme-v5-woocommerce.json` | keine Angaben zum Shop, nur die Kennung des Programms |
| Meldung abschalten oder Plugin löschen | `https://theme.michael-gahn.de/api/v1/installs` | Löschauftrag mit Produktname, Installations-ID und Schlüssel |
| Lizenzprüfung, **nur wenn ein Lizenzschlüssel eingetragen ist** (Theme und Plugin, Ergebnis 24 Stunden gemerkt) | `https://theme.michael-gahn.de/api/license/verify` | Lizenzschlüssel und Domain; über WordPress zusätzlich dessen Standard-Kennung |
| Update installieren | `github.com` (Release-Datei, ggf. Weiterleitung zum GitHub-Dateiserver) | Standard-Kennung von WordPress (enthält üblicherweise WordPress-Version und Adresse der Website) |
| Liste "Weitere Plugins" | `https://theme.michael-gahn.de/api/v1/recommendations/woocommerce.json` | keine Angaben zum Shop (bei Abruf über WordPress dessen Standard-Kennung) |
| Bilder zur Liste | `https://theme.michael-gahn.de/uploads/catalog/` | Dein Server holt die Bilder und speichert Kopien. Der Browser lädt nur diese Kopien |
| Klick auf "Installieren" in der Liste | `https://theme.michael-gahn.de/api/v1/updates/<produkt>.json`, danach `github.com` | Standard-Kennung von WordPress |
| Konto-Status. Nur wenn schon ein Installations-Schlüssel da ist, beim Öffnen von MGD Tools bzw. der Update-Seite | `https://theme.michael-gahn.de/api/connect/status` | Produktname, Installations-ID, Schlüssel |
| Konto verbinden oder trennen (nur auf Klick) | `https://theme.michael-gahn.de/api/connect/...`, danach öffnet sich `theme.michael-gahn.de/app/verbinden` im Browser | Produktname, Installations-ID, Schlüssel, Einmal-Code. Zum Nachweis der Domain ruft die Gegenseite kurz deine Website auf |

Die Meldung schaltest du unter MGD Tools mit dem Schalter "Installation bei Michael Gahn DESIGN melden" ab.
Laut Kommentar im Code werden Einträge auf dem Server nach 12 Monaten ohne Meldung gelöscht (nicht geprüft).

Der Baukasten speichert dazu in der Datenbank `mgd_install_...` und `mgd_kit_...` (wird beim Löschen entfernt), gemeinsame Einstellungen `mgd_tools_...` und Katalog-Bilder in `uploads/mgd-kit-catalog` (bleiben stehen).

## 5. Cookies und Browser-Speicher

- Shop-Besucher: `localStorage` `mt-mode` und `mt-favs` (siehe Abschnitt 2). Keine eigenen Cookies im Theme-Code.
- Nur im Verwaltungsbereich: `localStorage` `mtadm-expert`, `mt-cp-palette`, `mgd-mode`, `mgd-color`.

## 6. Nicht geprüft

- Speicherdauer und Verwendung der Daten auf `theme.michael-gahn.de` und bei GitHub.
- Ob ein Vertrag zur Auftragsverarbeitung nötig ist.
- WooCommerce, WordPress, YouTube, Vimeo und Zahlungsanbieter.

## 7. Textbaustein für deine Datenschutzerklärung

> **Darstellung unseres Shops**
> Verantwortlich: [Name und Anschrift]
> Wenn du zwischen heller und dunkler Ansicht wechselst oder Produkte als Favoriten merkst, wird das nur im Speicher deines Browsers (localStorage) festgehalten.
> **Videos:** Videos von YouTube oder Vimeo werden erst geladen, wenn du sie anklickst. Dann erhält der jeweilige Anbieter deine IP-Adresse und weitere technische Angaben; dabei kann eine Übermittlung in Länder außerhalb der EU stattfinden.
> Rechtsgrundlage: [bitte prüfen lassen, zum Beispiel Art. 6 Abs. 1 Buchst. a DSGVO und § 25 TDDDG].
