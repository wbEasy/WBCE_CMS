# PclZip is deprecated

**Deprecated since WBCE 1.7.0. This folder will be removed in a future version
of WBCE.** Please do not use it in new code, and switch existing modules over.

The library dates from 2009 and is no longer maintained. The WBCE core does not
use it any more. It only stays here so that existing modules keep working.

## Use `WbceZipper` instead

`WbceZipper` is part of the core since WBCE 1.7.0. It is autoloaded, so there is
nothing to include. It works with and without the PHP extension "zip".

| PclZip | WbceZipper |
|---|---|
| `require_once WB_PATH.'/include/pclzip/pclzip.lib.php';` | not needed |
| `$zip->extract(PCLZIP_OPT_PATH, $folder)` | `WbceZipper::unpack($file, $folder)` |
| `$zip->create($folder, PCLZIP_OPT_REMOVE_PATH, $folder)` | `WbceZipper::pack($file, WbceZipper::filesIn($folder))` |
| `$zip->listContent()` | `WbceZipper::names($file)` |
| `$zip->properties() == 0` (not a ZIP file) | `WbceZipper::names($file) === null` |
| `$zip->extract(PCLZIP_OPT_BY_NAME, $name, PCLZIP_OPT_EXTRACT_AS_STRING)` | see "Read a single file" |
| `$zip->add()`, `$zip->delete()` | see "Change what goes in" |

### Unpack

```php
if (!WbceZipper::unpack($file, $folder)) {
    // no ZIP file, damaged, an unsafe path in it, or not writable
}
```

The folder is created if needed. If a path in the archive leads out of the
folder (`../../config.php`), nothing is unpacked at all.

`unpack()` takes files of every type, PHP too. That is right for add-ons, but
not for files that users upload. Check those yourself before you use them.

### Pack

```php
WbceZipper::pack($file, WbceZipper::filesIn($folder));

// or name the files yourself: name in the archive => path on the server
WbceZipper::pack($file, [
    'info.php'       => $folder . '/info.php',
    'docs/guide.pdf' => $other . '/guide.pdf',
]);
```

An existing archive is replaced. Empty folders are not packed.

### Change what goes in

`WbceZipper` does not change existing archives. Put the list together first,
then pack once:

```php
$files = WbceZipper::filesIn($folder);
unset($files['notes.txt']);                  // instead of delete()
$files['install.php'] = $temp . '/new.php';  // instead of add()
WbceZipper::pack($file, $files);
```

### Read a single file

```php
$zip = WbceZipper::tool();
if ($zip->open($file, WbceZipper::RDONLY) === true) {
    for ($i = 0; $i < $zip->numFiles; $i++) {
        if ($zip->getNameIndex($i) === 'info.php') {
            $content = $zip->getFromIndex($i);
        }
    }
    $zip->close();
}
```

### Return values

PclZip returned a list or `0` and had the reason in `errorInfo()`. `unpack()` and
`pack()` return `true` or `false`, `names()` a list of names or `null`.

## Modules that also support older versions of WBCE

```php
if (class_exists('WbceZipper')) {
    $ok = WbceZipper::unpack($file, $folder);
} else {
    require_once WB_PATH . '/include/pclzip/pclzip.lib.php';
    $ok = (new PclZip($file))->extract(PCLZIP_OPT_PATH, $folder) !== 0;
}
```

## Find the places in your code

Search for `pclzip` in your module. Or switch on `WBCE_CANONICAL_DEBUG` on a test
site (Admin-Tools → Errorlog viewer → Settings): every use of PclZip is then
reported in the error log with file and line.
