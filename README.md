# K-implant – Designstudie

[Öffentliche Vorschau](https://alexdermohr.github.io/werner-k-implant/) · [Knieversorgung](https://alexdermohr.github.io/werner-k-implant/knie/) · [Beispiel 4Fit](https://alexdermohr.github.io/werner-k-implant/4fit-tin/)

Unverbindlicher Gestaltungsentwurf. Die Vorschau ist keine offizielle Herstellerseite und dient nicht der medizinischen Beratung. Wortmarke, OP-Szene und Materialstudien sind Platzhalter. Die KI-Bilder zeigen keine konkreten Produkte oder Mitarbeiter.

## Umfang

64 Seiten in Deutsch, Englisch und Russisch, mit lokaler Suche und sprachabhängiger Produktauswahl. Ist eine Übersetzung nicht vorhanden, führt die Navigation in die Produktgruppe. Die mit ↗ markierten Verweise öffnen [K-implant](https://www.k-implant.de/). Dort gelten Standortwahl, Verfügbarkeit und Originalinformationen des Herstellers. Die Vorschau simuliert keine Marktfreigabe. Quellen für Bezeichnungen und technische Merkmale sind direkt an den jeweiligen Einträgen verlinkt.

## Veröffentlichen und prüfen

* GitHub Pages stellt ausschließlich `/docs` auf dem Branch `presentation` bereit. Kein externer Build-Dienst. CSS, Bilder und JavaScript liegen in `docs/assets`.
* Mit PHP 8.3 erzeugt `php build.php` die statischen Seiten aus `data.json` und `render.php`. Entfernte Routen vor der Freigabe manuell aus der Ausgabe entfernen. Lokal mit `php -S 127.0.0.1:8080 -t docs` prüfen.
* `node test.cjs` testet die veröffentlichte Vorschau mit Playwright. Eine vorhandene Chrome-Installation kann über `CHROME_BIN` gewählt werden.
* WordPress verwendet dieselbe Darstellung separat in einer geschützten Installation. Der einmalige CLI-Import erfordert eine leere lokale Testinstanz mit eigenem Zugriffsschutz. Die Redaktion bearbeitet Seitentitel, Inhalte und Beitragsbilder. Menüstruktur, Produktzuordnung und Verweise sind im Datensatz gepflegt. Unter Seiten → Sprachübersicht öffnet die Redaktion die vorhandenen Fassungen im Editor und kann unvollständige Sprachgruppen filtern. Die Suche gewichtet Titel vor Seitentexten und berücksichtigt deutsche Suchvarianten wie Hüfte und Huefte. Änderungen im Editor bleiben privat. Es gibt keinen automatischen Export von WordPress zu Pages.

Vor einem produktiven Einsatz sind unter anderem Originalbilder, Gestaltungsfreigabe, medizinische und sprachliche Prüfung, länderspezifische Produktfreigaben und eigene rechtliche Angaben erforderlich.

## Redaktion zum Ausprobieren

Über „WordPress“ öffnet sich die Testkopie auf playground.wordpress.net in einem neuen Tab. Texte, Titel und Beitragsbilder werden in dieser Kopie gespeichert. Mit der Sprachübersicht lassen sich die dazugehörigen Seiten finden. Keine Daten aus Kundeninstallationen verwenden. Für einen frischen Stand den Tab schließen und die Demo erneut starten.

Nach dem statischen Build erstellt `python3 playground/build.py` aus Theme, Katalog und öffentlichen Bildern das Paket `docs/redaktion.zip`. Es enthält eine neue Redaktion und keine Datenbankkopie. `node test-playground.cjs` prüft den öffentlichen Einstieg, die Sprachübersicht und die Speicherung von Texten und Bildern im temporären Browser.
