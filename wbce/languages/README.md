
# WBCE CMS languages and internationalization (i18n)

## Languages supported by WBCE CMS

The WBCE CMS core runs in the following languages:

| Flag                           | Code | Language     | English name | File             |
| ------------------------------ | ---- | ------------ | ------------ | ---------------- |
| ![Flag for English](EN.svg)    | EN   | English      | English      | [EN.php](EN.php) |
| ![Flag for German](DE.svg)     | DE   | Deutsch      | German       | [DE.php](DE.php) |
| ![Flag for Dutch](NL.svg)      | NL   | Nederlands   | Dutch        | [NL.php](NL.php) |
| ![Flag for Bulgarian](BG.svg)  | BG   | Български    | Bulgarian    | [BG.php](BG.php) |
| ![Flag for Catalan](CA.svg)    | CA   | Català       | Catalan      | [CA.php](CA.php) |
| ![Flag for Czech](CS.svg)      | CS   | Čeština      | Czech        | [CS.php](CS.php) |
| ![Flag for Danish](DA.svg)     | DA   | Dansk        | Danish       | [DA.php](DA.php) |
| ![Flag for Spanish](ES.svg)    | ES   | Español      | Spanish      | [ES.php](ES.php) |
| ![Flag for Estonian](ET.svg)   | ET   | Eesti        | Estonian     | [ET.php](ET.php) |
| ![Flag for Finnish](FI.svg)    | FI   | Suomi        | Finnish      | [FI.php](FI.php) |
| ![Flag for French](FR.svg)     | FR   | Français     | French       | [FR.php](FR.php) |
| ![Flag for Greek](GR.svg)      | GR   | Ελληνικά     | Greek        | [GR.php](GR.php) |
| ![Flag for Croatian](HR.svg)   | HR   | Hrvatski     | Croatian     | [HR.php](HR.php) |
| ![Flag for Hungarian](HU.svg)  | HU   | Magyar       | Hungarian    | [HU.php](HU.php) |
| ![Flag for Italian](IT.svg)    | IT   | Italiano     | Italian      | [IT.php](IT.php) |
| ![Flag for Latvian](LV.svg)    | LV   | Latviešu     | Latvian      | [LV.php](LV.php) |
| ![Flag for Norwegian](NO.svg)  | NO   | Norsk bokmål | Norwegian    | [NO.php](NO.php) |
| ![Flag for Polish](PL.svg)     | PL   | Polski       | Polish       | [PL.php](PL.php) |
| ![Flag for Portuguese](PT.svg) | PT   | Português    | Portuguese   | [PT.php](PT.php) |
| ![Flag for Russian](RU.svg)    | RU   | Русский      | Russian      | [RU.php](RU.php) |
| ![Flag for Slovak](SK.svg)     | SK   | Slovenčina   | Slovak       | [SK.php](SK.php) |
| ![Flag for Swedish](SV.svg)    | SV   | Svenska      | Swedish      | [SV.php](SV.php) |
| ![Flag for Turkish](TR.svg)    | TR   | Türkçe       | Turkish      | [TR.php](TR.php) |

## Flags: SVG only

**Since WBCE 1.7.0 the PNG flag files in `languages/` are deprecated.** Modules,
templates and themes should use the SVG flags only:

```php
$flag = WB_URL . '/languages/' . $code . '.svg';   // $code in upper case: DE, EN, ...
```

The PNG files still ship so that older add-ons keep working, but they may be
removed in a later version. Set the size where you show a flag, for example
`width="24"` (the flags have a 3:2 format). A language you add yourself needs
its flag as SVG.

## Languages in modules

Not every module is available in every language. Each module brings its own
translations, usually in its `languages/` folder. Where a translation is missing,
the module normally shows its English texts.

Adding a language to a module is easy:

1. Copy the module's `languages/EN.php` and name the copy after the language
   code, for example `FR.php`.
2. Translate the texts. Leave the keys and placeholders such as `%s` or
   `{{name}}` as they are.

A module update may overwrite or remove your file, so keep a copy. Better still,
send your translation to the module's author.
