# News with Images

News with Images (NWI for short) makes it easy to create news pages and posts. Among other things it offers:

- a preview image for each post
- a built-in picture gallery (Fotorama, Masonry or Lightcase)
- an optional second content area
- sorting posts by date or by drag & drop
- moving and copying posts between groups and sections
- importing posts and settings from the modules "Topics" and "News" (the classic news module up to version 3.5.12)
- an RSS feed: `https://www.example.com/modules/news_img/rss.php?section_id=XX&page_id=YY` (replace the domain, XX and YY with the actual values)

## Requirements and installation

NWI is a core module of WBCE CMS and installed by default. This version needs WBCE CMS 1.7 or newer.

To update it, download the new version from the [WBCE CMS Add-On Repository](https://addons.wbce.org) and install it like any other module via *Add-ons > Modules*.

## Creating and editing posts

### Getting started

1. Create a new page with "News with Images".
2. Click *Add post*. To edit an existing post, click its title.
3. Fill in the title and the other fields, and select images if you like.
4. Click *Save* or *Save and go back*. With *Save* the post stays open, so you can go on writing.
5. Repeat steps 2 to 4 a few times and look at the result in the frontend.

NWI can be combined with other modules on a page or in a block. As with any module that creates its own detail pages, the result may differ from what you expect.

> **Note:** Use only one "News with Images" section per page.

### Images in a post

Each post can have a preview image, shown on the overview page and, if you like, in the post view. You can also add any number of images, which are shown as a gallery. The gallery script is set for all posts in the settings of the section.

Select images with the button or drag them into the field; they are uploaded at once. File name and description can be changed below each image. Change the order by dragging the images or with the arrow keys on the handle at the top left; × removes an image. All changes only take effect when the post is saved.

Existing files are not overwritten. If the name is taken, the new file gets a number (`image.jpg`, `image-1.jpg` and so on).

On upload, images are scaled down to the configured size, turned upright (photos from phones) and converted if you want, see [Gallery and image settings](#gallery-and-image-settings).

**Editing:** the pencil next to the image (gallery: at the bottom right of the image) opens the image editor: turn, mirror, crop, resize, effects. For this, the original is kept beside the image, at most 2560 pixels wide or high: `image.webp` has `image__original.webp`. Every edit starts from the original, and the result replaces the image right away, without saving the post. Saving without a change brings the original back. Posts copied from this one show the same preview image and change with it.

The preview image only exists in the configured size. If you need it in different sizes, set the largest one and scale it down with CSS.

Images are managed in the post only, not in the WBCE media administration. Otherwise NWI does not "know" which images belong where.

### Groups

Posts can be assigned to groups. This gives you overview pages on one topic: add the parameter `?g=GROUP_ID` to the URL of the NWI page, e.g. `news.php?g=2`.

A post belongs to one group only. Single or multiple posts can be copied or moved from one group to another.

### Tags

*Expert mode only.*

Posts can have one or more tags. Depending on the configuration they appear in the frontend on the overview and/or in the post view. Each one links to the overview of all posts with that tag.

Tags are created for the whole section on the *Tags* tab and then selected in the post. They can be changed later and can have a color of their own. Pick the color right in the list. Global tags are available in all NWI sections, also on other pages.

### Second block

*Expert mode only, and if "Use second block" is switched on.*

If the template supports it, content can appear in a second block (e.g. a sidebar). It shows the text entered for the second block in the post. If there is none, the content from the settings appears, which may contain placeholders for the preview image, the short text and so on.

> **Attention:** If you switch off the second block, its content in the settings is lost the next time the settings are saved. Changing to default mode does not affect it.

### Import

As long as the section has no post yet, posts can be imported from other NWI sections, News 3.x and Topics. The settings are imported too. If "Additional Images" was used in Topics, some manual work remains.

### Copying and moving posts

On the overview in the backend, marked posts can be copied within a section, or copied or moved to another section (also on another page). Copied posts are not active at first, so they are not visible in the frontend.

### Deleting posts

On the overview you can delete single posts or all marked ones. Once confirmed they are **gone for good**; there is **no** trash.

## Settings

### Expert mode

Expert mode shows additional fields: in the settings (second block and image loop, among others), on the overview (tags) and in the post (tags, second block).

The switch takes effect at once. Other changes to the settings stay in their fields and are saved with *Save*. In default mode the hidden settings keep their values.

### Overview page settings

- **Order by**: order of the posts on the overview in the frontend, in the list of posts in the backend, and for the links to the previous and next post.
  - *Own order*: as in the list of posts. Only then can the posts be sorted there: drag the handle on the left, or use the up and down arrow keys on it.
  - *Start date*: newest or oldest first. Posts without a start date come last.
  - *End date*: earliest or latest first. Posts without an end date come last.
  - *Last edited*: the post saved last comes first.
  - *Created*: the post created last comes first.
- **Posts per page**: how many posts one page of the overview shows, up to 100 in steps of 5. 0 = all on one page.
- **Header, post loop, footer**: HTML code for the output. Placeholders are written in square brackets.
- **Resize preview image to**: width and height of the preview image in pixels. Existing images are **not** recalculated after a change, so it is best to decide on a size beforehand.
- **Show preview image in the list of posts in the backend**: shows the preview image in front of the title in the backend, and a neutral picture for posts without one. With the mouse over it the image is shown larger, a click opens it in the litebox. It does not affect the frontend.

#### Placeholders in header and footer

| Placeholder | Meaning |
|---|---|
| `[PREVIOUS_PAGE_LINK]` | "Previous page", linked (if the overview is split over several pages) |
| `[PREVIOUS_LINK]` | "Previous", linked |
| `[NEXT_PAGE_LINK]` | "Next page", linked |
| `[NEXT_LINK]` | "Next", linked |
| `[OF]`, `[OUT_OF]` | "x of y" |
| `[DISPLAY_PREVIOUS_NEXT_LINKS]` | `visible` or `hidden`, depending on whether the overview has several pages |

#### Placeholders in the post loop

| Placeholder | Meaning |
|---|---|
| `[PAGE_TITLE]` | headline of the page |
| `[GROUP_ID]` | ID of the post's group, `0` without a group |
| `[GROUP_TITLE]` | title of the group, empty without a group |
| `[GROUP_IMAGE]` | image of the group (`<img src="…">`), empty without a group |
| `[GROUP_IMAGE_URL]` | URL of the group image |
| `[DISPLAY_GROUP]` | `inherit` or `none` |
| `[TITLE]` | title (headline) of the post |
| `[IMAGE]` | preview image (`<img src="…">`) |
| `[DISPLAY_IMAGE]` | `inherit` or `none` |
| `[SHORT]` | short text |
| `[CONTENT_LONG]` | long text |
| `[LINK]` | link to the post view |
| `[HREF]` | link to the post view including the attribute, e.g. `href="post.php"`. Empty without long text and gallery, so `<a [HREF]>…</a>` is only clickable if there is more to see |
| `[AOPEN]` | the complete tag `<a href="post.php">` if there is a long text or a gallery, otherwise empty |
| `[ACLOSE]` | the closing `</a>` for `[AOPEN]` |
| `[TEXT_READ_MORE]` | "Read more" |
| `[SHOW_READ_MORE]` | `visible` or `hidden` |
| `[MODI_DATE]` | date of the last change |
| `[MODI_TIME]` | time of the last change |
| `[CREATED_DATE]` | date the post was created |
| `[CREATED_TIME]` | time the post was created |
| `[PUBLISHED_DATE]` | start date |
| `[PUBLISHED_TIME]` | start time |
| `[USER_ID]` | ID of the author |
| `[USERNAME]` | user name of the author |
| `[DISPLAY_NAME]` | display name of the author |
| `[EMAIL]` | email address of the author |
| `[TAGS]` | tags of the post as formatted links |
| `[TAGLIST]` | tags of the post as plain text, separated by commas |

### Post settings

**Post header, post content, post footer and block 2** contain the HTML code for the output of a single post.

#### Placeholders in post header, post footer and block 2

| Placeholder | Meaning |
|---|---|
| `[PAGE_TITLE]` | headline of the page |
| `[GROUP_ID]` | ID of the post's group, `0` without a group |
| `[GROUP_TITLE]` | title of the group, empty without a group |
| `[GROUP_IMAGE]` | image of the group (`<img src="…">`), empty without a group |
| `[GROUP_IMAGE_URL]` | URL of the group image |
| `[DISPLAY_GROUP]` | `inherit` or `none` |
| `[TITLE]` | title (headline) of the post |
| `[IMAGE]` | preview image (`<img src="…">`) |
| `[DISPLAY_IMAGE]` | `inherit` or `none` |
| `[IMAGE_URL]` | URL of the preview image, e.g. `https://example.com/media/.news_img/image.jpg` |
| `[CONTENT_SHORT]` | short text |
| `[MODI_DATE]` | date of the last change |
| `[MODI_TIME]` | time of the last change |
| `[CREATED_DATE]` | date the post was created |
| `[CREATED_TIME]` | time the post was created |
| `[PUBLISHED_DATE]` | start date |
| `[PUBLISHED_TIME]` | start time |
| `[USER_ID]` | ID of the author |
| `[USERNAME]` | user name of the author |
| `[DISPLAY_NAME]` | display name of the author |
| `[EMAIL]` | email address of the author |
| `[TAGS]` | tags of the post as formatted links |
| `[TAGLIST]` | tags of the post as plain text, separated by commas |
| `[BACK]` | URL of the overview page |
| `[TEXT_BACK]` | "Back" |
| `[PREVIOUS_PAGE_LINK]`, `[NEXT_PAGE_LINK]` | link to the previous or next post |
| `[DISPLAY_PREVIOUS_NEXT_LINKS]` | `visible` if there is a previous or next post, otherwise `hidden` |

#### Placeholders in the post content

| Placeholder | Meaning |
|---|---|
| `[CONTENT]` | complete content: short and long text |
| `[CONTENT_SHORT]` | short text |
| `[CONTENT_LONG]` | long text |
| `[IMAGES]` | images of the gallery (HTML) |
| `[IMAGE_URL]` | URL of the preview image, e.g. `https://example.com/media/.news_img/image.jpg` |
| `[TAGS]` | tags of the post as formatted links |
| `[TAGLIST]` | tags of the post as plain text, separated by commas |

### Text editors of a post

*Short*, *Long* and, if switched on, *Block 2* can each have their own editor. You can choose the default editor of the website, every mode of TinyMCE, and the other installed editors, e.g. TipTap.

| Field | Default |
|---|---|
| Short | mode *Minimal* of the default editor if it has one: a teaser needs few buttons |
| Long, Block 2 | default editor of the website |

With a larger mode the field for the short text gets higher. If an editor is uninstalled, the default editor is used again.

> **Note:** Changing the editor alone does not change any text. But once an older text is edited in the new editor, everything this editor does not know is lost. TipTap, for example, keeps no `<div>`, classes or colours made with TinyMCE.

### Gallery and image settings

- **Use a gallery in posts** (on by default): switched off, the form of a post has no upload for gallery images and the website shows no gallery; the settings that only concern the gallery are hidden. Images already uploaded are kept and come back when it is switched on again.
- **Image gallery**: the gallery script. Your own changes to the gallery code are lost when you switch to another one.
- **Image conversion on upload**: whether new images are converted to WebP or AVIF. Only what the server can do is offered. Existing images stay as they are.
- **Image loop**: HTML code for a single image. It has to match the gallery script.
- **Largest file on upload**: unlimited (default), 5, 10 or 20 MB per image. It is the file as it is sent, before it is reduced.
- **Resize gallery images to / Thumbnail size**: width and height in pixels. Existing images are **not** recalculated after a change.
- **Crop**: if the aspect ratio does not match, the overlap of the longer edge is cut off.

### Presentation / View

*Expert mode only.* Selects one of the views that come with the module. After saving, the markup of post loop and post view is adjusted.

## License

NWI is licensed under the [GNU General Public License (GPL) v3.0](https://www.gnu.org/licenses/gpl-3.0.html).
