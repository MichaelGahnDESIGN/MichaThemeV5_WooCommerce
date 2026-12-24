# MichaThemeV5 für WooCommerce

Theme von Michael Gahn DESIGN mit Hell-/Dunkelmodus, vielen Optionen und rechtssicherer Ausrichtung für DE und EU.

**Version:** 2.5.19

⚠️ Bitte vor jedem Update eine Sicherung von Shop und Datenbank machen. Neue Versionen am besten zuerst in einem Test-Shop ausprobieren.

<!-- MGD-RELATED:START -->
## Skill-Empfehlungen

## Verwandte MGD Projekte

<details><summary>Alle MGD-Skills und Werkzeuge anzeigen</summary>

| Projekt | Befehl | Wofür |
|---|---|---|
| [MGD_Todo_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Todo_SKILL) | `/todo` | Aufgabenliste in einer HTML-Datei, dazu /board, /wissen, /fragenkatalog, /prozesse |
| [MGD_DEV_SKILL](https://github.com/MichaelGahnDESIGN/MGD_DEV_SKILL) | `/dev` | Release, Sync, Backup, Cleanup, Tests und Wissensdokumentation |
| [MGD_Autopilot_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Autopilot_SKILL) | `/autopilot` | Projektziele sicher unbeaufsichtigt abarbeiten |
| [MGD_Backup_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Backup_SKILL) | `/backup` | Backups lokal, NAS und Cloud mit Prüfsummen |
| [MGD_AI-Thread](https://github.com/MichaelGahnDESIGN/MGD_AI-Thread) | `/thread` | Ehrliche Übergabe, bevor das Kontextfenster voll ist |
| [MGD_ProjectClean_SKILL](https://github.com/MichaelGahnDESIGN/MGD_ProjectClean_SKILL) | `/projectclean` | Abschluss und Aufräumen: Version, Tests, Commit, Doku, Backup |
| [MGD_Living-Documentation](https://github.com/MichaelGahnDESIGN/MGD_Living-Documentation) | `/doku` | Lebendige Dokumentation: keine Entscheidung geht verloren |
| [MGD_BugReport_SKILL](https://github.com/MichaelGahnDESIGN/MGD_BugReport_SKILL) | `/bugreport` | Handbuch für Bug-Reports, Feedback und QA in Apps |
| [MGD_AI-PlayTest_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-PlayTest_SKILL) | `/playtest` | Test aus Nutzerperspektive für KI-gebaute Funktionen |
| [MGD_AI-Testaccount_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-Testaccount_SKILL) | `/testaccount` | Testkonten per Plus-Adresse mit klaren Sicherheitsregeln |
| [MGD_Software-Updater_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Software-Updater_SKILL) | `/software-updater` | Update-Systeme planen und umsetzen |
| [MGD_Divi5-Dev_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Divi5-Dev_SKILL) | `/divi` | WordPress und Divi 5: Animationen, Plugins, Child-Themes |
| [MGD_JTL-OPC_SKILL](https://github.com/MichaelGahnDESIGN/MGD_JTL-OPC_SKILL) | `/jtl-opc` | JTL-Shop-5-Seiten im OnPage Composer automatisch befüllen |
| [MGD-SEO](https://github.com/MichaelGahnDESIGN/MGD-SEO) | `/seo` | SEO-Skill mit lokalem Prüfkern |
| [MGD-Motion-Graphics-Video-Skill](https://github.com/MichaelGahnDESIGN/MGD-Motion-Graphics-Video-Skill) | `/mgd-video` | Reels, YouTube, Werbefilme und Animationen |
| [MGD-Foundry-VTT_Skill](https://github.com/MichaelGahnDESIGN/MGD-Foundry-VTT_Skill) | `/vttl-notizbuch` | Foundry VTT und D&D-Notizbücher |
| [MGD_AI-Basic-Projektordner_TOOL](https://github.com/MichaelGahnDESIGN/MGD_AI-Basic-Projektordner_TOOL) | `Vorlage` | Projektordner für ChatGPT Codex, Cowork und Claude Code |
| [MGD_Docker_Projektbuilder](https://github.com/MichaelGahnDESIGN/MGD_Docker_Projektbuilder) | `Generator` | Docker-Plattform-Gerüste aus sechs Fragen |
| [MGD_Claude-Codex_MCP](https://github.com/MichaelGahnDESIGN/MGD_Claude-Codex_MCP) | `MCP` | Lokales MCP für Aufgaben, Chat und Übergaben zwischen KI-Agenten |

</details>

Mit `/skill-update` (im Todo-Skill) holst du alle lokal installierten MGD-Skills auf den neuesten Stand.
<!-- MGD-RELATED:END -->

## Lizenzprüfung (ab Version 0.6.1)

Die Lizenzprüfung läuft nur noch per HTTPS. Der Lizenzcode steht nicht in Adressen (URLs), sondern im Kopfteil der Anfrage. Theme und Plugin immer gemeinsam aktualisieren. [Details und Grenzen](docs/LIZENZTRANSPORT.md).

## Funktionen

35 Free-Funktionen sind aufgeführt (fertig oder noch in Arbeit, den Stand zeigt die Liste). Dieses Repo enthält ausschließlich die kostenlosen Funktionen.
Die vollständige Liste mit Status steht in [`docs/FEATURES.md`](docs/FEATURES.md), offene Punkte in [`TODO.md`](TODO.md).

## Aussehen (ab Version 0.3.0)

Hell: Weiß und Hellgrau. Dunkel: Anthrazit. Der Standard-Akzent ist Rot und lässt sich in den Theme-Einstellungen ändern. Rot steht nur bei bedienbaren Dingen (Kaufen-Button, Menüpunkt, Seitenzahl). Alle anderen Buttons sind neutral. Der Hell/Dunkel-Umschalter sitzt standardmäßig in der Kopfzeile.

## Farben und Colorpicker

Der Colorpicker ist ein Farbwähler. Er hat eine Farbfläche, einen Farbton-Regler und ein Feld für den HEX-Wert (zum Beispiel `#c8161a`) mit Kopieren-Knopf. Dazu kommt eine Palette für bis zu 12 gespeicherte Farben und eine Warnung, wenn Text auf deinen Farben schlecht lesbar wäre.

Eingebunden ist er in der Einstellungsseite des Plugins MichaThemeV5: bei WooCommerce ab Plugin 0.5.0, bei JTL-Shop 5 ab Plugin 0.5.1 und bei Shopware 6 im Admin-Modul ab 0.5.1. Dort gibt es 16 Farbfelder je Hell und Dunkel. Ohne Plugin wählst du die Akzentfarbe wie bisher aus der Liste oder als eigene Farbe (HEX-Wert) in den Theme-Einstellungen. Bei Shopify gibt es den Colorpicker nicht: Der Theme-Editor hat einen eigenen Farbwähler, und gespeicherte Paletten sind dort nicht möglich.

Ehrlich gesagt: Die Plugins sind bisher in Test- und Demo-Umgebungen geprüft. Mach vor dem Einsatz in deinem Shop eine Sicherung.

## Icon-Leiste in der Kopfzeile (ab Version 0.4.0)

Von links nach rechts: Hell/Dunkel-Schalter, Glocke, Merkliste, Favoriten, Konto, Warenkorb. Die Suche bleibt in der Mitte. Glocke, Merkliste und Favoriten sind unsichtbar, solange nichts drin ist.

- **Hell/Dunkel-Schalter:** In der Kopfzeile nur ein Symbol (ohne Text). Den Ort ändern: WordPress-Menü, Design, Customizer, Farben, „Ort des Hell/Dunkel-Schalters“ (Header, Footer oder Benutzerkonto).
- **Glocke:** Kommt vom Plugin „MGD Notification Center“ und erscheint erst, wenn es mindestens einen Eintrag liefert.
- **Merkliste:** WooCommerce hat von sich aus keine. Das Symbol erscheint nur, wenn „YITH WooCommerce Wishlist“ oder „TI WooCommerce Wishlist“ aktiv ist.
- **Favoriten:** Eine eigene Herz-Liste des Themes. Das Herz sitzt auf den Produktkarten und auf der Artikelseite. Die Liste steht nur im Browser des Besuchers. Abschaltbar im Customizer („Favoriten (Herz-Liste) anzeigen“).

Mehr dazu: [`docs/ICON-LEISTE.md`](docs/ICON-LEISTE.md).

## Plugin MichaThemeV5 (ab Version 0.5.0)

Das Plugin ist die bequeme Einstellungsseite für das Theme. Das Theme läuft auch ohne Plugin, dann stellst du alles wie bisher im Customizer ein.

Die Seite des Plugins findest du im WordPress-Menü **MGD Tools**, **MichaThemeV5**. Dort gibt es drei Reiter. Updates, Weitere Plugins und „Installation melden“ stehen gemeinsam für alle MGD-Plugins unter **MGD Tools**:

1. **Einstellungen**: alle Optionen, gruppiert, mit Suche, Ansicht „Einfach“ oder „Experte“, Filter und Live-Hinweisen. Oben stehen die **Design-Presets** (Standard, Glas, Kompakt): ein Klick setzt mehrere Einstellungen. Vorher wird automatisch gesichert. Dazu kommen drei Layout-Einstellungen: **Kartenstil** (flach, mit Rahmen, mit Schatten), **Flächenstil** (einfarbig oder Glas) und **Inhaltsbreite** (schmal, normal, breit).
2. **Eigene Farben** (Gruppe in den Einstellungen): 16 Farben, je für Hell und Dunkel einzeln. Leer heißt: Standard des Themes. Mit Colorpicker, einer Palette für 12 Farben (gilt für den ganzen Shop) und einer Vorschau. Die Warnung zeigt dir, wenn Text zu schwach zu lesen wäre (Text mindestens 4,5 zu 1, Rahmen und Fokus mindestens 3 zu 1). Gespeichert wird trotzdem.
3. **Lizenzen** (eigener Reiter): Lizenzcode einfügen, Status sehen, Link zum Kauf. Ohne Code läuft alles in der Free-Version.
4. **Info** (eigener Reiter: Versionen, Theme einrichten, Einstellungen wiederherstellen). Updates, Weitere Plugins und der Schalter „Installation melden“ stehen unter **MGD Tools**.

Datenschutz: Für die Lizenzprüfung gehen nur Lizenzcode und Domain an https://theme.michael-gahn.de. Die Empfehlungen werden nur im Admin geladen. Besucher deines Shops sind nicht betroffen.

Verträglichkeit: Das Plugin lädt Skripte und Stile nur auf seinen eigenen Admin-Seiten. Im Shop und in Seitenbaukästen wie Divi oder Elementor tut es nichts.

## Theme aktualisieren: nur über das Plugin

⚠️ Lade eine neue Version nicht von Hand als Theme hoch.

So aktualisierst du richtig:

1. Mache eine Sicherung.
2. Aktualisiere zuerst das Plugin **MichaThemeV5**.
3. Öffne **MGD Tools**, dann **MichaThemeV5**, dann den Reiter **Info**.
4. Klicke bei **Theme einrichten** auf den Knopf zum Aktualisieren. Das Plugin findet deinen Theme-Ordner selbst.

Die Datei `michatheme-v5-woocommerce-….zip` (nur das Theme, ohne Plugin) ist nur für eine **Neuinstallation** gedacht. Lädst du sie in einem Shop hoch, der das Theme schon hat, kann WordPress ein zweites Theme daneben anlegen.

## Favicon (ab Version 1.5.1)

Das Favicon ist das kleine Bild im Browser-Tab.

- Ab Werk zeigt der Shop das Michael-Gahn-DESIGN-Logo.
- Eigenes Favicon:
  1. WordPress-Admin öffnen.
  2. Design > Customizer > Website-Identität.
  3. Bei „Website-Icon“ ein Bild wählen (quadratisch, mindestens 512 × 512 Pixel).
  4. Veröffentlichen.
- Entfernst du dein Icon wieder, erscheint automatisch das Logo.

## Datenschutz: Aktiv-Meldung (ab Version 1.5.0, Schalter im neuen Dashboard ab 1.6.0)

Kurz gesagt: Das **Plugin** MichaThemeV5 meldet sich höchstens einmal am Tag bei theme.michael-gahn.de. So wissen wir, wie viele Shops es nutzen, und können Updates bereitstellen.

**Was wird gesendet?** Nur diese fünf Dinge:

1. Plugin-Name (`michatheme-v5-woocommerce`)
2. Version (z. B. 1.5.0)
3. Shopsystem (`woocommerce`)
4. Die Domain deines Shops (z. B. `mein-shop.de`)
5. Eine zufällige Installations-ID (eine lange Zufallsnummer, nichts Persönliches)

**Was wird nicht gesendet?** Keine Kundendaten, keine E-Mail-Adressen, keine Bestellungen, keine Shop-Inhalte, kein Lizenzcode.

**Wann?**

- Nur wenn du als Admin im WordPress-Adminbereich bist. Besucher deines Shops lösen nie etwas aus.
- Beim ersten Mal bekommt das Plugin einen eigenen Schlüssel. Danach höchstens einmal am Tag „Ich bin noch aktiv“.
- Ist die Plattform nicht erreichbar, passiert nichts Schlimmes. Das Plugin versucht es später noch einmal.

**So schaltest du es ab:**

1. Öffne im WordPress-Menü **MGD Tools**, dann **Übersicht und Updates**.
2. Dort steht der Bereich **Installation melden**.
3. Nimm den Haken bei „Installation bei Michael Gahn DESIGN melden“ weg.
4. Klicke auf **Speichern**.

Seit Version 1.6.0 gibt es den Schalter nur noch an dieser Stelle. Unten in den Einstellungen steht er nicht mehr.

Danach wird nichts mehr gesendet, und dein Eintrag auf der Plattform wird gelöscht. Plugin und Theme funktionieren genauso weiter wie vorher.

**Gut zu wissen:**

- Der Schalter ist ab Werk an.
- Das **Theme allein** (ohne Plugin) meldet sich nie. Das macht nur das Plugin.
- Updates: Das Plugin fragt die Update-Datei höchstens einmal am Tag über dieselbe Meldung ab. Sonst und bei einer Störung nimmt es wie bisher die feste Datei. Die Sicherheitsprüfungen (Prüfsumme, Größe, Pfade, kein automatisches Update) bleiben gleich.
- Löschst du das Plugin, werden auch die gespeicherten Daten der Aktiv-Meldung entfernt. Einträge ohne Meldung seit 12 Monaten löscht die Plattform selbst.

## Demo-Artikel importieren und entfernen (ab Version 0.6.0)

Mit einem Klick bekommt dein Test-Shop 16 Beispielartikel in 4 Kategorien (je 3 Platzhalterbilder, ohne Internetzugriff). Voraussetzung: WooCommerce ist aktiv.

1. WordPress: Werkzeuge, Demo-Inhalte, „Importieren“. Ein zweiter Import legt nichts doppelt an.
2. Zum Aufräumen dort „Entfernen“ wählen und bestätigen.
3. Per WP-CLI: `wp michatheme demo import`, `wp michatheme demo status`, `wp michatheme demo remove` (mit `--yes` ohne Rückfrage).

Entfernen löscht nur markierte Demo-Einträge. Eigene Artikel bleiben. Bitte vorher eine Sicherung machen und zuerst in einem Test-Shop ausprobieren.

## Weitere Funktionen (Pro)

Dieses Repo enthält nur die kostenlosen Funktionen (Free). Pro-Funktionen und Erweiterungen werden separat und privat ausgeliefert und sind nicht Teil dieses Repos; Informationen, Kauf und Verwaltung unter https://theme.michael-gahn.de (Konto erforderlich).

## Rechtliches

Alle rechtlichen Angaben sind technische Hinweise zum Stand der Erstellung und keine Rechtsberatung. Vor Veröffentlichung von einer Anwältin oder einem Anwalt prüfen lassen.

## Paketprüfung für Katalogfreigaben

Der GitHub-Check `packages` baut das uploadfertige Begleitplugin einschließlich Theme und prüft Versionen, die vollständige Theme-Prüfliste und ausgeschlossene Entwicklungsdateien. Er läuft bei Pull Requests, auf `main` und bei neuen `v*`-Tags. Neue Katalogfreigaben benötigen zusätzlich die serverseitige Prüfung des veröffentlichten ZIPs gegen Git und SHA-256. Die bestehende Version 2.3.0 bleibt als bereits abgenommene Bestandsfreigabe erhalten; dieser CI-Nachweis wird nicht rückwirkend behauptet.

Alle MGD-Plugins für WordPress, Shopware, JTL und Shopify findest du im Katalog: [theme.michael-gahn.de/plugins](https://theme.michael-gahn.de/plugins).

<!-- MGD-USAGE-SUPPORT:START -->
> [!CAUTION]
> **Nutzung auf eigene Gefahr**
>
> Die Nutzung dieses Projekts erfolgt auf eigene Verantwortung. Prüfe Funktionen, Anleitungen und Ergebnisse für deinen konkreten Einsatzzweck und sichere betroffene Daten vor Änderungen. Tests und Beispiele können nicht alle Systemumgebungen und Anwendungsfälle abdecken.

> [!TIP]
> **Support durch Michael Gahn DESIGN**
>
> Unterstützung bei Einrichtung, individuellen Anpassungen und Fehleranalyse erhältst du bei [Michael Gahn DESIGN](https://michael-gahn.de/kontakt/) oder per E-Mail an [Anfrage@Michael-Gahn.de](mailto:Anfrage@Michael-Gahn.de). Der Support kann kostenpflichtig sein; Umfang und Kosten werden vorab abgestimmt.
<!-- MGD-USAGE-SUPPORT:END -->

<!-- MGD-LEGAL -->
---

## Lizenz

Das Theme steht unter **GPL-2.0-or-later** (siehe `style.css` und [`LICENSE`](LICENSE)), weil WordPress und WooCommerce selbst GPL sind. Marke, Name, Update-Service und Pro-Inhalte vom Server sind davon getrennt (siehe [`MGD-HINWEISE.md`](MGD-HINWEISE.md)). Updates und Support: Konto auf https://theme.michael-gahn.de (Bedingungen ab Veröffentlichung). _Entwurf, anwaltlich zu prüfen._

- Die mitgelieferten Schriften stehen unter der SIL Open Font License. Die Lizenztexte liegen in `assets/mt/fonts/`.
- Fremdcode und Plugins behalten ihre eigene Lizenz.

Das ist keine Rechtsberatung; die Lizenzfrage wird noch rechtlich geprüft.

## Impressum

**Angaben gemäß § 5 DDG (Digitale-Dienste-Gesetz)**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de

Umsatzsteuer-Identifikationsnummer gemäß § 27 a Umsatzsteuergesetz:  
Ust-ID: DE288143343

Wir sind zur Teilnahme an einem Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle weder verpflichtet noch bereit.

**Redaktionell verantwortlich:**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de
<!-- /MGD-LEGAL -->
