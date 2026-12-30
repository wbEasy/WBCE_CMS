# News with Images

News with Images (kurz: NWI) ermöglicht das Erstellen von News-Seiten bzw. -Beiträgen und bietet u. a. folgende Funktionen:

- Beitragsbild
- integrierte Bildergalerie (Fotorama, Masonry oder Lightcase)
- optionaler 2. Inhaltsbereich
- Sortieren von Beiträgen nach Datum oder mit Drag & Drop
- Verschieben und Kopieren von Beiträgen zwischen Gruppen und Abschnitten
- Import von Beiträgen und Einstellungen aus den Modulen „Topics“ und „News“ (klassisches Newsmodul bis Version 3.5.12)
- Bereitstellung der News als RSS-Feed: `https://www.example.com/modules/news_img/rss.php?section_id=XX&page_id=YY` (Domain, XX und YY durch die tatsächlichen Werte ersetzen)

## Systemvoraussetzungen und Installation

NWI ist ein Coremodul von WBCE CMS und standardmäßig installiert. Diese Version braucht WBCE CMS 1.7 oder neuer.

Zum Aktualisieren die neue Version aus dem [WBCE CMS Add-On Repository](https://addons.wbce.org) herunterladen und wie jedes andere Modul über *Erweiterungen > Module* installieren.

## Beiträge erstellen und bearbeiten

### Loslegen und Schreiben

1. Eine neue Seite mit „News with Images“ anlegen.
2. Auf *Beitrag verfassen* klicken. Zum Bearbeiten eines vorhandenen Beitrags auf dessen Titel klicken.
3. Überschrift und weitere Felder ausfüllen, bei Bedarf Bilder auswählen.
4. Auf *Speichern* oder *Speichern und zurück* klicken. Bei *Speichern* bleibt der Beitrag geöffnet, man kann gleich weiterschreiben.
5. Die Schritte 2 bis 4 ein paar Mal wiederholen und das Ergebnis im Frontend ansehen.

NWI kann mit anderen Modulen auf einer Seite bzw. in einem Block kombiniert werden. Wie bei jedem Modul, das eigene Detailseiten erzeugt, kann das Ergebnis aber anders aussehen als erwartet.

> **Hinweis:** Pro Seite sollte es nur einen Abschnitt mit „News with Images“ geben.

### Bilder im Beitrag

Jeder Beitrag kann ein Beitragsbild haben, das auf der Übersichtsseite und bei Bedarf in der Beitragsansicht erscheint. Dazu kommen beliebig viele Bilder, die als Galerie angezeigt werden. Welches Galeriescript verwendet wird, legen die Einstellungen des Abschnitts für alle Beiträge fest.

Bilder über den Button auswählen oder in das Feld ziehen; sie werden sofort hochgeladen. Darunter lassen sich Dateiname und Beschreibung ändern. Die Reihenfolge ändert man durch Ziehen der Bilder oder mit den Pfeiltasten auf dem Griff oben links, × entfernt ein Bild. Alle Änderungen gelten erst, wenn der Beitrag gespeichert wird.

Vorhandene Dateien werden nicht überschrieben. Gibt es den Namen schon, bekommt die neue Datei eine Nummer (`bild.jpg`, `bild-1.jpg` usw.).

Beim Hochladen werden die Bilder auf die eingestellte Größe verkleinert, aufrecht gedreht (Handyfotos) und auf Wunsch umgewandelt, siehe [Galerie- und Bild-Einstellungen](#galerie-und-bild-einstellungen).

**Bearbeiten:** Der Stift neben dem Bild (Galerie: rechts unten im Bild) öffnet den Bildeditor: drehen, spiegeln, zuschneiden, verkleinern, Effekte. Dafür liegt das Original neben dem Bild, höchstens 2560 Pixel breit oder hoch: Zu `bild.webp` gehört `bild__original.webp`. Jede Bearbeitung beginnt beim Original, und das Ergebnis ersetzt das Bild sofort, ohne dass der Beitrag gespeichert wird. Speichern ohne Änderung stellt das Original wieder her. Kopierte Beiträge zeigen dasselbe Beitragsbild und ändern sich mit.

Das Beitragsbild liegt nur in der eingestellten Größe vor. Sind unterschiedlich große Darstellungen gewünscht, die größte einstellen und die kleinere über CSS lösen.

Die Bilder werden nur über den Beitrag verwaltet, nicht über die WBCE-Medienverwaltung. NWI „weiß“ sonst nicht, welche Bilder wohin gehören.

### Gruppen

Beiträge können Gruppen zugeordnet werden. So lassen sich Übersichtsseiten zu einem Thema aufrufen: über die URL der NWI-Seite mit dem Parameter `?g=GROUP_ID`, also z. B. `news.php?g=2`.

Ein Beitrag gehört immer nur zu einer Gruppe. Einzelne oder mehrere Beiträge können von einer Gruppe in eine andere kopiert oder verschoben werden.

### Stichworte

*Nur im Expertenmodus.*

Beiträge können ein oder mehrere Stichworte haben. Je nach Konfiguration erscheinen sie im Frontend auf der Übersicht und/oder in der Beitragsansicht. Jedes ist mit der Übersicht aller Beiträge zu diesem Stichwort verlinkt.

Stichworte werden im Reiter *Stichworte* für den ganzen Abschnitt angelegt und dann im Beitrag ausgewählt. Sie lassen sich später ändern und bekommen auf Wunsch eine eigene Farbe. Die Farbe wählt man direkt in der Liste. Globale Stichworte stehen in allen NWI-Abschnitten zur Verfügung, auch auf anderen Seiten.

### 2. Block

*Nur im Expertenmodus und wenn „Zweiten Block verwenden“ eingeschaltet ist.*

Sofern das Template es unterstützt, können Inhalte in einem zweiten Block (z. B. einer Randspalte) erscheinen. Angezeigt wird der Text, der beim Beitrag für den 2. Block eingetragen ist. Ist dort nichts eingetragen, erscheint der Inhalt aus den Einstellungen, auch mit Platzhaltern für Beitragsbild, Kurztext usw.

> **Achtung:** Wird der zweite Block abgeschaltet, geht beim nächsten Speichern der Einstellungen deren Inhalt für diesen Block verloren. Ein Wechsel in den Standardmodus ändert daran nichts.

### Import

Solange der Abschnitt noch keinen Beitrag hat, können Beiträge aus anderen NWI-Abschnitten, News 3.x und Topics importiert werden. Die Einstellungen werden mit übernommen. Wurde bei Topics die Funktion „Additional Images“ genutzt, ist Nacharbeit von Hand nötig.

### Beiträge kopieren und verschieben

In der Übersicht im Backend können markierte Beiträge innerhalb eines Abschnitts kopiert oder in einen anderen Abschnitt (auch auf einer anderen Seite) kopiert oder verschoben werden. Kopierte Beiträge sind zunächst nicht aktiv, also im Frontend nicht sichtbar.

### Beiträge löschen

In der Übersicht können einzelne oder alle markierten Beiträge gelöscht werden. Nach der Bestätigung sind sie **unwiderruflich weg**, es gibt **keinen** Papierkorb.

## Einstellungen

### Expertenmodus

Der Expertenmodus blendet zusätzliche Felder ein: in den Einstellungen (u. a. 2. Block, Bild-Schleife), in der Übersicht (Stichworte) und im Beitrag (Stichworte, 2. Block).

Der Schalter wirkt sofort. Andere Änderungen an den Einstellungen bleiben in den Feldern stehen, gespeichert werden sie erst mit *Speichern*. Im Standardmodus behalten die ausgeblendeten Einstellungen ihre Werte.

### Übersichtsseite

- **Sortierung**: Reihenfolge der Beiträge auf der Übersicht im Frontend, in der Beitragsliste im Backend und bei den Links zum vorherigen und nächsten Beitrag.
  - *Eigene Reihenfolge*: wie in der Beitragsliste. Nur dann lassen sich die Beiträge dort sortieren: am Griff links ziehen oder auf dem Griff die Pfeiltasten hoch und runter drücken.
  - *Startdatum*: neueste oder älteste zuerst. Beiträge ohne Startdatum stehen am Ende.
  - *Ablaufdatum*: früheste oder späteste zuerst. Beiträge ohne Ablaufdatum stehen am Ende.
  - *Zuletzt bearbeitet*: der zuletzt gespeicherte Beitrag zuerst.
  - *Angelegt*: der zuletzt angelegte Beitrag zuerst.
- **Nachrichten pro Seite**: wie viele Beiträge eine Seite der Übersicht zeigt, bis 100 in Fünferschritten. 0 = alle auf einer Seite.
- **Kopfzeile, Beitrag Schleife, Fußzeile**: HTML-Code für die Ausgabe. Platzhalter stehen in eckigen Klammern.
- **Vorschaubild Größe ändern auf**: Breite und Höhe des Beitragsbilds in Pixeln. Vorhandene Bilder werden bei einer Änderung **nicht** neu berechnet, die Größe also am besten vorab festlegen.
- **Vorschaubild in der Beitragsliste im Backend darstellen**: zeigt im Backend das Beitragsbild vor dem Titel, bei Beiträgen ohne Beitragsbild ein neutrales Ersatzbild. Steht die Maus darüber, erscheint das Bild größer, ein Klick öffnet es in der litebox. Wirkt sich nicht auf das Frontend aus.

#### Platzhalter in Kopfzeile und Fußzeile

| Platzhalter | Bedeutung |
|---|---|
| `[PREVIOUS_PAGE_LINK]` | „Vorherige Seite“, verlinkt (bei Aufteilung der Übersicht auf mehrere Seiten) |
| `[PREVIOUS_LINK]` | „Vorherige“, verlinkt |
| `[NEXT_PAGE_LINK]` | „Nächste Seite“, verlinkt |
| `[NEXT_LINK]` | „Nächste“, verlinkt |
| `[OF]`, `[OUT_OF]` | „x von y“ |
| `[DISPLAY_PREVIOUS_NEXT_LINKS]` | `visible` oder `hidden`, je nachdem, ob die Übersicht mehrere Seiten hat |

#### Platzhalter in der Beitrag Schleife

| Platzhalter | Bedeutung |
|---|---|
| `[PAGE_TITLE]` | Überschrift der Seite |
| `[GROUP_ID]` | ID der Gruppe des Beitrags, ohne Gruppe `0` |
| `[GROUP_TITLE]` | Titel der Gruppe, ohne Gruppe leer |
| `[GROUP_IMAGE]` | Bild der Gruppe (`<img src="…">`), ohne Gruppe leer |
| `[GROUP_IMAGE_URL]` | URL des Gruppenbilds |
| `[DISPLAY_GROUP]` | `inherit` oder `none` |
| `[TITLE]` | Titel (Überschrift) des Beitrags |
| `[IMAGE]` | Beitragsbild (`<img src="…">`) |
| `[DISPLAY_IMAGE]` | `inherit` oder `none` |
| `[SHORT]` | Kurztext |
| `[CONTENT_LONG]` | Langtext |
| `[LINK]` | Link zur Beitragsansicht |
| `[HREF]` | Link zur Beitragsansicht samt Attribut, z. B. `href="beitrag.php"`. Ohne Langtext und Galerie leer; mit `<a [HREF]>…</a>` ist der Beitrag also nur anklickbar, wenn es mehr zu sehen gibt |
| `[AOPEN]` | das komplette Tag `<a href="beitrag.php">`, wenn es Langtext oder Galeriebilder gibt, sonst leer |
| `[ACLOSE]` | das schließende `</a>` zu `[AOPEN]` |
| `[TEXT_READ_MORE]` | „Weiterlesen...“ |
| `[SHOW_READ_MORE]` | `visible` oder `hidden` |
| `[MODI_DATE]` | Datum der letzten Änderung |
| `[MODI_TIME]` | Uhrzeit der letzten Änderung |
| `[CREATED_DATE]` | Datum, an dem der Beitrag erstellt wurde |
| `[CREATED_TIME]` | Uhrzeit, zu der der Beitrag erstellt wurde |
| `[PUBLISHED_DATE]` | Startdatum |
| `[PUBLISHED_TIME]` | Startuhrzeit |
| `[USER_ID]` | ID des Erstellers |
| `[USERNAME]` | Benutzername des Erstellers |
| `[DISPLAY_NAME]` | Anzeigename des Erstellers |
| `[EMAIL]` | Mailadresse des Erstellers |
| `[TAGS]` | Stichworte des Beitrags als formatierte Links |
| `[TAGLIST]` | Stichworte des Beitrags als Text, durch Kommas getrennt |

### Beitragsansicht

**Nachrichten-Kopfzeile, Nachrichten-Inhalt, Nachrichten-Fußzeile und Block 2** enthalten den HTML-Code für die Ausgabe eines Beitrags.

#### Platzhalter in Kopfzeile, Fußzeile und Block 2

| Platzhalter | Bedeutung |
|---|---|
| `[PAGE_TITLE]` | Überschrift der Seite |
| `[GROUP_ID]` | ID der Gruppe des Beitrags, ohne Gruppe `0` |
| `[GROUP_TITLE]` | Titel der Gruppe, ohne Gruppe leer |
| `[GROUP_IMAGE]` | Bild der Gruppe (`<img src="…">`), ohne Gruppe leer |
| `[GROUP_IMAGE_URL]` | URL des Gruppenbilds |
| `[DISPLAY_GROUP]` | `inherit` oder `none` |
| `[TITLE]` | Titel (Überschrift) des Beitrags |
| `[IMAGE]` | Beitragsbild (`<img src="…">`) |
| `[DISPLAY_IMAGE]` | `inherit` oder `none` |
| `[IMAGE_URL]` | URL des Beitragsbilds, z. B. `https://example.com/media/.news_img/bild.jpg` |
| `[CONTENT_SHORT]` | Kurztext |
| `[MODI_DATE]` | Datum der letzten Änderung |
| `[MODI_TIME]` | Uhrzeit der letzten Änderung |
| `[CREATED_DATE]` | Datum, an dem der Beitrag erstellt wurde |
| `[CREATED_TIME]` | Uhrzeit, zu der der Beitrag erstellt wurde |
| `[PUBLISHED_DATE]` | Startdatum |
| `[PUBLISHED_TIME]` | Startuhrzeit |
| `[USER_ID]` | ID des Erstellers |
| `[USERNAME]` | Benutzername des Erstellers |
| `[DISPLAY_NAME]` | Anzeigename des Erstellers |
| `[EMAIL]` | Mailadresse des Erstellers |
| `[TAGS]` | Stichworte des Beitrags als formatierte Links |
| `[TAGLIST]` | Stichworte des Beitrags als Text, durch Kommas getrennt |
| `[BACK]` | URL der Übersichtsseite |
| `[TEXT_BACK]` | „Zurück zur Übersicht“ |
| `[PREVIOUS_PAGE_LINK]`, `[NEXT_PAGE_LINK]` | Link zum vorherigen bzw. nächsten Beitrag |
| `[DISPLAY_PREVIOUS_NEXT_LINKS]` | `visible`, wenn es einen vorherigen oder nächsten Beitrag gibt, sonst `hidden` |

#### Platzhalter im Nachrichten-Inhalt

| Platzhalter | Bedeutung |
|---|---|
| `[CONTENT]` | kompletter Inhalt: Kurztext und Langtext |
| `[CONTENT_SHORT]` | Kurztext |
| `[CONTENT_LONG]` | Langtext |
| `[IMAGES]` | Bilder der Galerie (HTML) |
| `[IMAGE_URL]` | URL des Beitragsbilds, z. B. `https://example.com/media/.news_img/bild.jpg` |
| `[TAGS]` | Stichworte des Beitrags als formatierte Links |
| `[TAGLIST]` | Stichworte des Beitrags als Text, durch Kommas getrennt |

### Texteditoren im Beitrag

Für *Kurz*, *Lang* und, falls eingeschaltet, *Block 2* lässt sich je ein eigener Editor wählen. Zur Wahl stehen der Standard-Editor der Website, alle Modi von TinyMCE und die übrigen installierten Editoren, z. B. TipTap.

| Feld | Vorgabe |
|---|---|
| Kurz | Modus *Minimal* des Standard-Editors, falls er einen hat: für einen Anreißer genügen wenige Knöpfe |
| Lang, Block 2 | Standard-Editor der Website |

Mit einem größeren Modus wird das Feld für den Kurztext höher. Wird ein Editor deinstalliert, erscheint wieder der Standard-Editor.

> **Achtung:** Ein Wechsel allein ändert keine Texte. Wird ein älterer Text aber im neuen Editor bearbeitet, fällt weg, was dieser nicht kennt. TipTap behält zum Beispiel keine `<div>`, Klassen und Farben aus TinyMCE.

### Galerie- und Bild-Einstellungen

- **Galerie in Beiträgen verwenden** (voreingestellt: an): Ausgeschaltet hat das Beitragsformular keinen Upload für Galeriebilder und die Website zeigt keine Galerie; die Einstellungen, die nur die Galerie betreffen, sind ausgeblendet. Hochgeladene Bilder bleiben erhalten und erscheinen beim Einschalten wieder.
- **Bildergalerie**: das Galeriescript. Eigene Anpassungen am Galeriecode gehen beim Wechsel verloren.
- **Bild-Konvertierung beim Upload**: ob neue Bilder zu WebP oder AVIF umgewandelt werden. Angeboten wird nur, was der Server kann. Vorhandene Bilder bleiben, wie sie sind.
- **Bild Schleife**: HTML-Code für ein einzelnes Bild. Er muss zum Galeriescript passen.
- **Größte Datei beim Hochladen**: unbegrenzt (voreingestellt), 5, 10 oder 20 MB pro Bild. Gemeint ist die Datei, wie sie geschickt wird, vor dem Verkleinern.
- **Galeriebilder Größe ändern auf / Größe der Thumbnails**: Breite und Höhe in Pixeln. Vorhandene Bilder werden bei einer Änderung **nicht** neu berechnet.
- **Beschneiden**: passt das Seitenverhältnis nicht, wird der Überstand der längeren Seite abgeschnitten.

### Vorlage / Sicht

*Nur im Expertenmodus.* Wählt eine der mitgelieferten Darstellungen. Nach dem Speichern werden Beitrag Schleife und Beitragsansicht angepasst.

## Lizenz

NWI steht unter der [GNU General Public License (GPL) v3.0](https://www.gnu.org/licenses/gpl-3.0.html).
