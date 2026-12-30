# News with Images

Met News with Images (kort: NWI) maakt u eenvoudig nieuwspagina's en berichten. De module biedt onder andere:

- een voorbeeldafbeelding per bericht
- een ingebouwde fotogalerij (Fotorama, Masonry of Lightcase)
- een optioneel tweede inhoudsgebied
- berichten sorteren op datum of door te slepen
- berichten verplaatsen en kopiëren tussen groepen en secties
- import van berichten en instellingen uit de modules "Topics" en "News" (de klassieke nieuwsmodule tot versie 3.5.12)
- een RSS-feed: `https://www.example.com/modules/news_img/rss.php?section_id=XX&page_id=YY` (vervang het domein, XX en YY door de werkelijke waarden)

## Systeemvereisten en installatie

NWI is een kernmodule van WBCE CMS en standaard geïnstalleerd. Deze versie heeft WBCE CMS 1.7 of nieuwer nodig.

Download voor een update de nieuwe versie uit de [WBCE CMS Add-On Repository](https://addons.wbce.org) en installeer die zoals elke andere module via *Add-ons > Modules*.

## Berichten maken en bewerken

### Aan de slag

1. Maak een nieuwe pagina met "News with Images".
2. Klik op de knop om een bericht toe te voegen. Klik op de titel om een bestaand bericht te bewerken.
3. Vul de titel en de andere velden in en kies eventueel afbeeldingen.
4. Sla het bericht op. Het blijft geopend, u kunt meteen verder schrijven.
5. Herhaal stap 2 tot en met 4 een paar keer en bekijk het resultaat in de frontend.

NWI kan met andere modules op een pagina of in een blok worden gecombineerd. Zoals bij elke module die eigen detailpagina's maakt, kan het resultaat anders zijn dan verwacht.

> **Let op:** gebruik per pagina maar één sectie met "News with Images".

### Afbeeldingen in het bericht

Elk bericht kan een voorbeeldafbeelding hebben, die op de overzichtspagina en eventueel in de berichtweergave verschijnt. Daarnaast kunt u een willekeurig aantal afbeeldingen toevoegen, die als galerij worden getoond. Het galerijscript wordt voor alle berichten gekozen in de instellingen van de sectie.

Kies afbeeldingen met de knop of sleep ze in het veld; ze worden meteen geüpload. Daaronder kunt u bestandsnaam en beschrijving wijzigen. De volgorde wijzigt u door de afbeeldingen te slepen of met de pijltjestoetsen op de greep linksboven; × verwijdert een afbeelding. Alle wijzigingen gelden pas als het bericht wordt opgeslagen.

Bestaande bestanden worden niet overschreven. Bestaat de naam al, dan krijgt het nieuwe bestand een nummer (`foto.jpg`, `foto-1.jpg` enz.).

Bij het uploaden worden afbeeldingen verkleind tot de ingestelde grootte, rechtop gezet (foto's van telefoons) en desgewenst omgezet, zie [Galerij en afbeeldingen](#galerij-en-afbeeldingen).

**Bewerken:** het potlood naast de afbeelding (galerij: rechtsonder in de afbeelding) opent de afbeeldingseditor: draaien, spiegelen, bijsnijden, verkleinen, effecten. Daarvoor blijft het origineel naast de afbeelding bewaard, hoogstens 2560 pixels breed of hoog: bij `foto.webp` hoort `foto__original.webp`. Elke bewerking begint bij het origineel, en het resultaat vervangt de afbeelding meteen, zonder dat het bericht wordt opgeslagen. Opslaan zonder wijziging herstelt het origineel. Gekopieerde berichten tonen dezelfde voorbeeldafbeelding en veranderen mee.

De voorbeeldafbeelding bestaat alleen in de ingestelde grootte. Hebt u verschillende groottes nodig, stel dan de grootste in en verklein met CSS.

Afbeeldingen worden alleen via het bericht beheerd, niet via het mediabeheer van WBCE. Anders "weet" NWI niet welke afbeeldingen waar horen.

### Groepen

Berichten kunnen aan groepen worden toegewezen. Zo krijgt u overzichtspagina's per onderwerp: via de URL van de NWI-pagina met de parameter `?g=GROUP_ID`, bijv. `news.php?g=2`.

Een bericht hoort bij maar één groep. Eén of meer berichten kunnen naar een andere groep worden gekopieerd of verplaatst.

### Tags

*Alleen in de expertmodus.*

Berichten kunnen een of meer tags hebben. Afhankelijk van de configuratie verschijnen ze in de frontend in het overzicht en/of in de berichtweergave. Elke tag linkt naar het overzicht van alle berichten met die tag.

Tags worden op het tabblad met tags voor de hele sectie gemaakt en daarna in het bericht gekozen. Ze kunnen later worden gewijzigd en een eigen kleur krijgen. De kleur kies je direct in de lijst. Globale tags zijn in alle NWI-secties beschikbaar, ook op andere pagina's.

### Tweede blok

*Alleen in de expertmodus en als "Gebruik tweede blok" is ingeschakeld.*

Als het template het ondersteunt, kan inhoud in een tweede blok verschijnen (bijv. een zijkolom). Getoond wordt de tekst die in het bericht voor het tweede blok is ingevuld. Is die er niet, dan verschijnt de inhoud uit de instellingen, ook met plaatshouders voor de voorbeeldafbeelding, de korte tekst enz.

> **Let op:** als u het tweede blok uitschakelt, gaat de inhoud ervan in de instellingen verloren zodra de instellingen weer worden opgeslagen. Overschakelen naar de standaardmodus verandert daar niets aan.

### Import

Zolang de sectie nog geen bericht heeft, kunnen berichten uit andere NWI-secties, News 3.x en Topics worden geïmporteerd. De instellingen worden meegenomen. Is in Topics de functie "Additional Images" gebruikt, dan is nog handwerk nodig.

### Berichten kopiëren en verplaatsen

In het overzicht in de backend kunnen gemarkeerde berichten binnen een sectie worden gekopieerd, of naar een andere sectie (ook op een andere pagina) worden gekopieerd of verplaatst. Gekopieerde berichten zijn eerst niet actief en dus niet zichtbaar in de frontend.

### Berichten verwijderen

In het overzicht kunt u losse of alle gemarkeerde berichten verwijderen. Na bevestiging zijn ze **definitief weg**; er is **geen** prullenbak.

## Instellingen

### Expertmodus

De expertmodus toont extra velden: in de instellingen (o.a. tweede blok en de lus voor afbeeldingen), in het overzicht (tags) en in het bericht (tags, tweede blok).

De schakelaar werkt meteen. Andere wijzigingen in de instellingen blijven in de velden staan en worden pas met *Opslaan* bewaard. In de standaardmodus houden de verborgen instellingen hun waarden.

### Overzichtspagina

- **Volgorde**: volgorde van de berichten in het overzicht in de frontend, in de berichtenlijst in de backend en bij de links naar het vorige en volgende bericht.
  - *Eigen volgorde*: zoals in de berichtenlijst. Alleen dan kunt u de berichten daar sorteren: sleep aan de greep links of druk op de greep op de pijltjestoetsen omhoog en omlaag.
  - *Startdatum*: nieuwste of oudste eerst. Berichten zonder startdatum staan achteraan.
  - *Einddatum*: vroegste of laatste eerst. Berichten zonder einddatum staan achteraan.
  - *Laatst bewerkt*: het laatst opgeslagen bericht eerst.
  - *Aangemaakt*: het laatst aangemaakte bericht eerst.
- **Berichten per pagina**: hoeveel berichten één pagina van het overzicht toont, tot 100 in stappen van 5. 0 = alles op één pagina.
- **Koptekst, berichtenlus, voettekst**: HTML-code voor de uitvoer. Plaatshouders staan tussen vierkante haken.
- **Verklein voorbeeldafbeelding naar**: breedte en hoogte van de voorbeeldafbeelding in pixels. Bestaande afbeeldingen worden na een wijziging **niet** opnieuw berekend; bepaal de grootte dus liefst vooraf.

#### Plaatshouders in koptekst en voettekst

| Plaatshouder | Betekenis |
|---|---|
| `[PREVIOUS_PAGE_LINK]` | "Vorige pagina", gelinkt (als het overzicht over meerdere pagina's is verdeeld) |
| `[PREVIOUS_LINK]` | "Vorige", gelinkt |
| `[NEXT_PAGE_LINK]` | "Volgende pagina", gelinkt |
| `[NEXT_LINK]` | "Volgende", gelinkt |
| `[OF]`, `[OUT_OF]` | "x van y" |
| `[DISPLAY_PREVIOUS_NEXT_LINKS]` | `visible` of `hidden`, afhankelijk van of het overzicht meerdere pagina's heeft |

#### Plaatshouders in de berichtenlus

| Plaatshouder | Betekenis |
|---|---|
| `[PAGE_TITLE]` | kop van de pagina |
| `[GROUP_ID]` | ID van de groep van het bericht, zonder groep `0` |
| `[GROUP_TITLE]` | titel van de groep, zonder groep leeg |
| `[GROUP_IMAGE]` | afbeelding van de groep (`<img src="…">`), zonder groep leeg |
| `[GROUP_IMAGE_URL]` | URL van de groepsafbeelding |
| `[DISPLAY_GROUP]` | `inherit` of `none` |
| `[TITLE]` | titel (kop) van het bericht |
| `[IMAGE]` | voorbeeldafbeelding (`<img src="…">`) |
| `[DISPLAY_IMAGE]` | `inherit` of `none` |
| `[SHORT]` | korte tekst |
| `[CONTENT_LONG]` | lange tekst |
| `[LINK]` | link naar de berichtweergave |
| `[HREF]` | link naar de berichtweergave inclusief attribuut, bijv. `href="bericht.php"`. Leeg zonder lange tekst en galerij; met `<a [HREF]>…</a>` is het bericht dus alleen klikbaar als er meer te zien is |
| `[AOPEN]` | de volledige tag `<a href="bericht.php">` als er een lange tekst of galerij is, anders leeg |
| `[ACLOSE]` | de sluitende `</a>` bij `[AOPEN]` |
| `[TEXT_READ_MORE]` | "Lees verder" |
| `[SHOW_READ_MORE]` | `visible` of `hidden` |
| `[MODI_DATE]` | datum van de laatste wijziging |
| `[MODI_TIME]` | tijd van de laatste wijziging |
| `[CREATED_DATE]` | datum waarop het bericht is gemaakt |
| `[CREATED_TIME]` | tijd waarop het bericht is gemaakt |
| `[PUBLISHED_DATE]` | startdatum |
| `[PUBLISHED_TIME]` | starttijd |
| `[USER_ID]` | ID van de auteur |
| `[USERNAME]` | gebruikersnaam van de auteur |
| `[DISPLAY_NAME]` | weergavenaam van de auteur |
| `[EMAIL]` | e-mailadres van de auteur |
| `[TAGS]` | tags van het bericht als opgemaakte links |
| `[TAGLIST]` | tags van het bericht als tekst, gescheiden door komma's |

### Berichtweergave

**Koptekst, inhoud en voettekst van het bericht en blok 2** bevatten de HTML-code voor de uitvoer van één bericht.

#### Plaatshouders in koptekst, voettekst en blok 2

| Plaatshouder | Betekenis |
|---|---|
| `[PAGE_TITLE]` | kop van de pagina |
| `[GROUP_ID]` | ID van de groep van het bericht, zonder groep `0` |
| `[GROUP_TITLE]` | titel van de groep, zonder groep leeg |
| `[GROUP_IMAGE]` | afbeelding van de groep (`<img src="…">`), zonder groep leeg |
| `[GROUP_IMAGE_URL]` | URL van de groepsafbeelding |
| `[DISPLAY_GROUP]` | `inherit` of `none` |
| `[TITLE]` | titel (kop) van het bericht |
| `[IMAGE]` | voorbeeldafbeelding (`<img src="…">`) |
| `[DISPLAY_IMAGE]` | `inherit` of `none` |
| `[IMAGE_URL]` | URL van de voorbeeldafbeelding, bijv. `https://example.com/media/.news_img/foto.jpg` |
| `[CONTENT_SHORT]` | korte tekst |
| `[MODI_DATE]` | datum van de laatste wijziging |
| `[MODI_TIME]` | tijd van de laatste wijziging |
| `[CREATED_DATE]` | datum waarop het bericht is gemaakt |
| `[CREATED_TIME]` | tijd waarop het bericht is gemaakt |
| `[PUBLISHED_DATE]` | startdatum |
| `[PUBLISHED_TIME]` | starttijd |
| `[USER_ID]` | ID van de auteur |
| `[USERNAME]` | gebruikersnaam van de auteur |
| `[DISPLAY_NAME]` | weergavenaam van de auteur |
| `[EMAIL]` | e-mailadres van de auteur |
| `[TAGS]` | tags van het bericht als opgemaakte links |
| `[TAGLIST]` | tags van het bericht als tekst, gescheiden door komma's |
| `[BACK]` | URL van de overzichtspagina |
| `[TEXT_BACK]` | "Terug" |
| `[PREVIOUS_PAGE_LINK]`, `[NEXT_PAGE_LINK]` | link naar het vorige of volgende bericht |
| `[DISPLAY_PREVIOUS_NEXT_LINKS]` | `visible` als er een vorig of volgend bericht is, anders `hidden` |

#### Plaatshouders in de inhoud van het bericht

| Plaatshouder | Betekenis |
|---|---|
| `[CONTENT]` | volledige inhoud: korte en lange tekst |
| `[CONTENT_SHORT]` | korte tekst |
| `[CONTENT_LONG]` | lange tekst |
| `[IMAGES]` | afbeeldingen van de galerij (HTML) |
| `[IMAGE_URL]` | URL van de voorbeeldafbeelding, bijv. `https://example.com/media/.news_img/foto.jpg` |
| `[TAGS]` | tags van het bericht als opgemaakte links |
| `[TAGLIST]` | tags van het bericht als tekst, gescheiden door komma's |

### Teksteditors van een bericht

*Kort*, *Lang* en, indien ingeschakeld, *Blok 2* kunnen elk een eigen editor hebben. U kunt kiezen uit de standaardeditor van de website, alle modi van TinyMCE en de overige geïnstalleerde editors, bijv. TipTap.

| Veld | Standaard |
|---|---|
| Kort | modus *Minimaal* van de standaardeditor, als die er is: een inleiding heeft weinig knoppen nodig |
| Lang, Blok 2 | standaardeditor van de website |

Met een grotere modus wordt het veld voor de korte tekst hoger. Wordt een editor verwijderd, dan verschijnt weer de standaardeditor.

> **Let op:** Alleen wisselen van editor verandert geen teksten. Wordt een oudere tekst echter in de nieuwe editor bewerkt, dan verdwijnt alles wat die niet kent. TipTap behoudt bijvoorbeeld geen `<div>`, klassen en kleuren uit TinyMCE.

### Galerij en afbeeldingen

- **Galerij in berichten gebruiken** (standaard aan): uitgeschakeld heeft het berichtformulier geen upload voor galerijafbeeldingen en toont de website geen galerij; de instellingen die alleen de galerij betreffen, zijn verborgen. Geüploade afbeeldingen blijven bewaard en komen terug als u de galerij weer inschakelt.
- **Afbeeldingengalerij**: het galerijscript. Eigen aanpassingen aan de galerijcode gaan bij een wissel verloren.
- **Afbeeldingen omzetten bij uploaden**: of nieuwe afbeeldingen naar WebP of AVIF worden omgezet. Alleen wat de server kan, wordt aangeboden. Bestaande afbeeldingen blijven zoals ze zijn.
- **Lus voor afbeeldingen**: HTML-code voor één afbeelding. Die moet bij het galerijscript passen.
- **Grootste bestand bij uploaden**: onbeperkt (standaard), 5, 10 of 20 MB per afbeelding. Het gaat om het bestand zoals het wordt verzonden, vóór het verkleinen.
- **Formaat van galerijafbeeldingen / Thumbnail grootte**: breedte en hoogte in pixels. Bestaande afbeeldingen worden na een wijziging **niet** opnieuw berekend.
- **Miniatuur in de berichtenlijst tonen**: toont in de backend de voorbeeldafbeelding vóór de titel, en een neutrale afbeelding bij berichten zonder voorbeeldafbeelding. Met de muis erboven verschijnt de afbeelding groter, een klik opent haar in de litebox. Heeft geen invloed op de frontend.
- **Bijsnijden**: past de beeldverhouding niet, dan wordt het overschot van de langste zijde afgesneden.

### Presentatie / weergave

*Alleen in de expertmodus.* Kiest een van de meegeleverde weergaven. Na het opslaan worden de berichtenlus en de berichtweergave aangepast.

## Licentie

NWI valt onder de [GNU General Public License (GPL) v3.0](https://www.gnu.org/licenses/gpl-3.0.html).
