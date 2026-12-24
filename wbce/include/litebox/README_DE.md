# litebox

[English](README.md)

Kleine Lightbox ohne Abhängigkeiten (kein jQuery, keine Bilddateien).
Bilder werden in den Viewport eingepasst und lassen sich per Klick bis zur Originalgröße zoomen.
Videos und Ton spielt sie ab, Seiten und YouTube-Videos zeigt sie in einem Iframe.

## Warum litebox?

litebox wurde von **Christian M. Stefan** ([wbEasy.de](https://www.wbEasy.de)) entwickelt: eine passende,
leichtgewichtige Lightbox, abgestimmt auf den Bedarf von **WBCE CMS**, speziell in der neuen
Medien-Verwaltung (a.k.a. Mediathek). Sie kann selbstverständlich auch im Frontend verwendet werden.

Vieles ist so gebaut, dass der Umstieg von der in die Jahre gekommenen jQuery Colorbox leichtfällt.
Links, die für den Colorbox-Filter von WBCE geschrieben wurden, funktionieren weiter, etwa `class="cb"`
für ein Bild oder `class="cb" rel="group1"` für eine Galerie. Was anders ist, steht unter
[Umstieg von jQuery Colorbox](#umstieg-von-jquery-colorbox).

## Dateien

| Datei            | Zweck                                              |
| ---------------- | -------------------------------------------------- |
| `litebox.js`     | lesbare Quelle, wird von WBCE geladen              |
| `litebox.css`    | Aussehen                                           |
| `plugin.json`    | Dateiliste für `I::loadPlugin()`                   |

## Einbau in WBCE

Im Modul oder Template, vor der Ausgabe der Seite:

```php
I::loadPlugin('include/litebox');
```

Mehrfache Aufrufe schaden nicht, geladen wird einmal. Ein Initialisierungsaufruf ist nicht nötig.
Auch nachträglich eingefügte Links funktionieren.

**Außerhalb von WBCE** die beiden Dateien in den `<head>` einbinden:

```html
<link rel="stylesheet" href="litebox/litebox.css">
<script src="litebox/litebox.js" defer></script>
```

## Verwendung

```html
<!-- Einzelbild -->
<a class="cb" href="gross.jpg" title="Bildunterschrift"><img src="klein.jpg" alt=""></a>

<!-- Galerie: gleicher rel-Wert -->
<a class="cb" rel="urlaub" href="1.jpg">Eins</a>
<a class="cb" rel="urlaub" href="2.jpg">Zwei</a>

<!-- Diashow (6 Sekunden) -->
<a rel="cslide" href="1.jpg">Eins</a>
<a rel="cslide" href="2.jpg">Zwei</a>

<!-- YouTube und Iframe -->
<a class="youtube" href="https://youtu.be/VIDEO_ID">Video</a>
<a class="iframe" href="seite.html">Seite</a>
```

Weitere Auslöser: `class="colorbox"`, `tp_editlink`, `itemz_editlink`, `rel="cfade"`, `rel="csingle"`.
Alle Werte gelten für `<a>`-Elemente.

Mit Strg-, Umschalt- oder Mittelklick öffnet sich der Link wie gewohnt in einem neuen Tab oder Fenster.

### Video und Ton

Ein Link auf `mp4`, `webm`, `m4v`, `mov`, `ogv`, `mp3`, `wav`, `ogg`, `m4a`, `flac` oder `aac` öffnet einen Player.
Nach dem Anklicken startet er von selbst, beim Blättern nicht. Leertaste: Start und Pause. Kann der Browser
eine Datei nicht abspielen, steht das da; „In neuem Tab öffnen“ bleibt möglich. Für ein PDF `iframe` verwenden.

### Iframes

Seiten der eigenen Domain funktionieren in der Regel. Fremde Seiten können das Einbetten verbieten
(`X-Frame-Options`, `Content-Security-Policy`), dann bleibt der Rahmen leer. Für diesen Fall gibt es den
Knopf „In neuem Tab öffnen“. Solange der Mauszeiger im Iframe arbeitet, gehen Tasten wie Esc an die Seite darin.

YouTube-Links werden über `youtube-nocookie.com` eingebettet, erst beim Klick.

Zeigt YouTube „Fehler 153“, hat der Browser nicht mitgeschickt, auf welcher Website das Video eingebettet ist.
Das passiert, wenn die Seite direkt von der Festplatte geöffnet wurde (`file://`) oder eine Erweiterung oder
Einstellung den Referer unterdrückt.

## Per Skript öffnen

Für Listen, die nicht aus Links bestehen:

```js
litebox.open([
    { href: '1.jpg', title: 'Eins' },
    { href: '2.jpg', title: 'Zwei' },
    { href: 'seite.html', title: 'Seite', iframe: true }
], 1);                                  // beginnt mit dem zweiten Eintrag
```

| Eigenschaft | Bedeutung                         |
| ----------- | --------------------------------- |
| `href`      | Adresse des Bildes oder der Seite |
| `title`     | Bildunterschrift                  |
| `iframe`    | `true`: in einem Iframe zeigen    |
| `slide`     | `true`: Diashow                   |
| `type`      | `video`, `audio` oder `image`; ohne Angabe entscheidet die Endung von `href` |

Statt der Liste geht auch eine Funktion, die sie liefert. Sie wird bei jedem Blättern neu gefragt, die
Liste darf also wachsen. Das dritte Argument meldet, was gezeigt wird:

```js
litebox.open(() => liste, 0, {
    show:  (eintrag, nr) => { /* wird gezeigt */ },
    close: (eintrag, nr) => { /* zuletzt gezeigt */ }
});
```

So arbeitet die Mediathek (`showOriginal()` in `admin/media/media.js`).

## Eigene Knöpfe

Mit `buttons` kommen weitere Knöpfe in die Leiste, links vom Knopf für einen neuen Tab:

```js
litebox.open(liste, 0, {
    buttons: [{
        icon:  '<i class="fa fa-crop"></i>',                // HTML, wird nicht maskiert
        title: 'Bild bearbeiten',
        click: (eintrag, nr) => { litebox.close(); bearbeite(eintrag.href); },
        show:  (eintrag, nr) => eintrag.href.endsWith('.jpg')   // optional: nur bei diesen
    }]
});
```

Ein Icon im Stil der Leiste: `<i class="lbx-i mein-icon"></i>`, dazu im CSS
`.mein-icon { --lbx-i: url("data:image/svg+xml,…"); }`. Die Farbe kommt von der Leiste.

## Vorschau am Mauszeiger

Solange die Maus über einem Link steht, kann dessen Bild als Tooltip erscheinen, das dem Mauszeiger folgt.
Ein Klick öffnet es wie gewohnt in der litebox. Standardmäßig ist das ausgeschaltet.

```html
<a class="cb" data-preview href="gross.jpg" title="Bildunterschrift"><img src="klein.jpg" alt=""></a>
```

```js
litebox.preview = true;       // für alle Links der Seite; data-preview="false" nimmt einen aus
```

- Nur für Bilder, nicht für Videos, Iframes und `litebox.open()`, und nicht auf Touchscreens.
- `data-preview` wirkt auch bei Links, die nichts in der litebox öffnen, `<a data-preview href="gross.jpg">`.
- Der `title` des Links steht unter dem Bild, statt des Tooltips vom Browser.
- Die Vorschau lädt das Bild, auf das der Link zeigt. Bei vielen sehr großen Bildern besser auslassen.

## Transparenz sichtbar machen

Durchsichtige Bilder stehen normalerweise auf Weiß. Mit `showTranspBg` liegt ein Karomuster dahinter:

```js
litebox.showTranspBg = true;                       // für die ganze Seite, auch für Links
litebox.open(liste, 0, { showTranspBg: true });    // nur für diesen Aufruf, geht vor
```

Die Vorschau am Mauszeiger richtet sich nach `litebox.showTranspBg`.
Bei Bildern ohne Transparenz ändert sich nichts. Die Mediathek hat es eingeschaltet.

## Texte

Deutsch, wenn `<html lang>` mit `de` beginnt, sonst Englisch. Andere Sprachen vor dem ersten Öffnen setzen:

```js
Object.assign(litebox.texts, {
    play: 'Start/Stop', prev: 'Précédent', next: 'Suivant',
    tab: 'Ouvrir dans un nouvel onglet', close: 'Fermer', error: 'Image introuvable',
    in: 'Agrandir', out: 'Réduire', range: 'Zoom', size: 'Ajusté ou taille réelle'
});
```

## Umstieg von jQuery Colorbox

Die Aufrufe **im HTML** sind kompatibel zum bisherigen WBCE-Colorbox-Filter: `class="cb"`, `class="colorbox"`, `iframe`, `youtube`, die Edit-Links sowie die `rel`-Gruppen. Bestehende Links müssen nicht geändert werden.

- `rel="group1"` allein öffnet nichts, auch in Colorbox nicht. Es fasst Links zusammen, die schon einen
  Auslöser wie `class="cb"` haben. Nur `cslide`, `cfade` und `csingle` wirken ohne Klasse.
- Der Filter „jQuery Colorbox“ im OutputFilter-Dashboard lädt sich selbst, wenn er solche Links findet.
  litebox wird mit `I::loadPlugin('include/litebox')` im Template geladen, den Filter dann abschalten.

Die **JavaScript-API** von Colorbox ist nicht kompatibel:

| Colorbox                     | litebox                                                                          |
| ---------------------------- | -------------------------------------------------------------------------------- |
| `$('a.foo').colorbox({...})` | passenden Auslöser ins HTML schreiben (z. B. `class="cb"`) oder `litebox.open()` |
| `$.colorbox.close()`         | `litebox.close()`                                                                |
| Events (`cbox_*`)            | `show` und `close` bei `litebox.open()`                                          |
| Optionen, `data-cbox-*`      | nicht vorhanden                                                                  |
| Themes, `#cbox…`-CSS         | eigenes `litebox.css`                                                            |
| Inline- und AJAX-Inhalte     | nicht vorhanden                                                                  |

Außerdem: Galerien laufen immer im Kreis, eine Diashow gibt es nur mit `rel="cslide"`.

## Bedienung

- Maus über einem Link, wenn eingeschaltet: Vorschau am Mauszeiger
- Klick auf ein großes Bild: Originalgröße, erneuter Klick: eingepasst
- Zoom bis 400 %: Regler (nicht auf kleinen Bildschirmen), Strg und Mausrad, Strg und + oder − (Strg und 0: eingepasst) oder zwei Finger
- Klick auf die Prozentzahl: Originalgröße oder eingepasst
- Gezoomt: mit der Maus ziehen oder mit dem Finger scrollen
- Blättern: Pfeiltasten, Buttons oder Wischen
- Pfeil aus dem Kasten: Original in einem neuen Tab
- Schließen: Esc, ×, Klick neben das Bild

## Schließen per Skript

```js
litebox.close();        // auf derselben Seite
parent.litebox.close(); // aus einem Iframe (gleiche Domain)
```

## Voraussetzungen

Aktuelle Browser mit `<dialog>` und CSS Container Queries (ab etwa Chrome 105, Firefox 110, Safari 16).

## Anpassen

Das Aussehen steht in `litebox.css`, z. B. die Abdunklung bei `#litebox { background: ... }`.
Durchsichtige Bilder stehen auf Weiß, zu ändern bei `.lbx-stage img { background: ... }`,
das Karomuster bei `.lbx-stage.transp img`. Die Vorschau am Mauszeiger ist `#lbx-tip`.

## Autor und Lizenz

© 2026 Christian M. Stefan, [wbEasy.de](https://www.wbEasy.de). MIT-Lizenz, der Text steht in `litebox.js`.

Icons: [Tabler Icons](https://tabler.io/icons), MIT-Lizenz.
