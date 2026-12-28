# framework/Media

The classes behind the media library. They load themselves; never `require` them.

| Class             | Purpose                                                           | For modules                       |
|-------------------|-------------------------------------------------------------------|-----------------------------------|
| `MediaLibrary`    | files and folders below `media/`, rights, home and module folders | yes: `moduleFolder()`            |
| `MediaUploadArea` | an upload field for images in a module's form                     | yes                               |
| `MediaUpload`     | receives files in pieces                                          | for an upload form of your own    |
| `MediaEditor`     | turns, crops, shrinks, converts images, effects; the original stays | optional                          |
| `MediaArchive`    | packs into a ZIP, unpacks one safely                              | optional                          |
| `MediaTrash`      | keeps deleted files, restores them; undoes a move                 | optional, instead of deleting     |
| `MediaFetch`      | fetches a file from an internet address, safely                   | optional, for addresses of users  |
| `MediaConfig`     | the settings of the media library                                 | optional, to read them            |
| `MediaThumbs`     | preview images for the backend                                    | optional, backend only            |
| `MediaUsage`      | finds where media files are used                                  | optional, before deleting files   |
| `MediaSvg`        | removes script from an SVG, adds `xmlns` and `viewBox`; its size  | if you store uploads yourself     |

Only `MediaLibrary` decides about rights and paths; the others ask it.

**How to use them, with examples:** [admin/media/README.md](../../admin/media/README.md)

- [The upload area](../../admin/media/README.md#the-upload-area)
- [Module folders](../../admin/media/README.md#module-folders), more in
  [docs/reference/MediaLibrary.md](../../docs/reference/MediaLibrary.md)
- [PHP classes](../../admin/media/README.md#php-classes)
