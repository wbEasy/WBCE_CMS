<?php
/**
 *
 * @category        modules
 * @package         news_img
 * @author          WBCE Community
 * @copyright       2004-2009, Ryan Djurovich
 * @copyright       2009-2010, Website Baker Org. e.V.
 * @copyright       2019-, WBCE Community
 * @link            https://www.wbce.org/
 * @license         https://www.gnu.org/licenses/gpl.html
 * @platform        WBCE
 *
 */

$module_directory   = 'news_img';
$module_name        = 'News with Images';
$module_function    = 'page';
$module_version     = '5.1.4';
$module_platform    = '1.7.0';
$module_author      = 'Ryan Djurovich, Rob Smith, Silvia Reins, Martin Hecht, Florian Meerwinck, Bianka Martinovic, Slugger, Christian M. Stefan';
$module_license     = 'GNU General Public License';
$module_description = 'This page module is designed for making a news page with images and lightbox effect.';

/**
 * CHANGE LOG
 *
 * v5.1.4 - 2027/01/01
 *         - Christian M. Stefan
 *         * deleting the only section of a page no longer deletes the file of
 *           the page below pages/, which made the page unreachable
 *
 * v5.1.3 - 2026/12/31
 *         - Christian M. Stefan
 *         * site search: an expired post is no longer found, a planned one is
 *           found from its start on (needs WBCE Search 0.6.5)
 *
 * v5.1.2 - 2026/12/30
 *         - Christian M. Stefan
 *         * new setting "Use a gallery in posts" (on by default): off, the
 *           form of a post has no gallery upload and the website loads no
 *           gallery; stored images are kept
 *         * the switch for the preview images in the backend list of posts is
 *           with the overview settings now, and its label says "in the backend"
 *         * size suggestions: 350 and 500 px instead of 75 and 125; the button
 *           "200x200px" filled in 220
 *         * largest upload: a choice (unlimited, 5, 10, 20 MB) instead of a
 *           number of kilobytes; new sections no longer take PHP's upload limit
 *
 * v5.1.1 - 2026/12/25
 *         - Christian M. Stefan
 *         * settings: editor and mode for each text field of a post (new JSON
 *           column editors); without a choice the short text gets the
 *           mode "minimal". The form uses WysiwygEditor instead of
 *           show_wysiwyg_editor()
 *         * posts and groups are sorted with a finger or the arrow keys on the
 *           handle, too, without jQuery UI. If the order cannot be saved, the
 *           row goes back to its place; if the list has changed in the
 *           meantime, nothing is saved and the current list appears
 *         * save_order.php replaces ajax/ajax_dragdrop.php, move_up.php,
 *           move_down.php and move_post.php
 *         * the module's own Font Awesome is gone, the backend theme loads the
 *           same version from include/font-awesome
 *         * files nothing used any more are gone: css/, old lightbox images,
 *           droplets.functions.php, and what only BlackCat CMS needed
 *         * upgrade.php removes what earlier versions left behind, with
 *           removeObsoletePaths() of the core
 *
 * v5.1.0 - 2026/12/24
 *         - Christian M. Stefan
 *         * preview image and gallery use the upload field of WBCE 1.7
 *           (MediaUploadArea); the jQuery uploader is gone
 *         * new setting "Image conversion on upload": none, WebP or AVIF,
 *           as far as the server can; also for group images
 *         * AVIF images; photos from phones are turned upright
 *         * gallery: sort by dragging, change file names and descriptions
 *           in place; everything is saved with the post, not before
 *         * images smaller than the thumbnail size were refused and deleted
 *         * deleting a preview image took it from copied posts too
 *         * the group form shows images other than .jpg
 *         * all templates are Twig now (folder twig/), texts through L_();
 *           the PHP templates in templates/default/ are gone
 *         * new layout for posts, groups, tags, post form and settings, with
 *           the shared backend styles (cp_chrome.css)
 *         * settings: the markup fields are code fields (CodeMirror, HTT)
 *         * help: README.md, README_DE.md and README_NL.md, shown by
 *           MarkdownWbce; readme.html is gone
 *         * no more "successful" pages in between: messages are toasts, and
 *           with htmx the page stays where it is: switch posts on and off,
 *           delete, add groups and tags, mass actions, edit a tag in its row
 *         * post and settings are saved without leaving the form; a missing
 *           title no longer costs the text that was typed
 *         * expert mode: switching keeps what was typed in the other fields,
 *           and saving in default mode no longer clears the second block
 *           and "crop"
 *         * saving a group no longer switches it off: its posts had no
 *           detail page and were missing in the search; saving it again
 *           repairs it
 *         * deleting needs a POST request with a token
 *         * post: the time of start and end date can be set again; since
 *           WBCE 1.7.0 the field had only the date, and saving a post set
 *           its time to 00:00
 *         * list of posts: start and end in the format and the colours of the
 *           date picker; a post without a start date shows none
 *         * list of posts: preview images, can be switched off in the settings
 *           (new column list_thumbs)
 *         * list of posts: no column for groups if there are none
 *         * tabs: number of groups and of tags
 *         * Polish translation
 *         * list of posts: the thumb is shown larger at the mouse pointer, a click
 *           opens it in the litebox; the same for the image in the form of a post
 *         * preview image and gallery: images can be edited (turn, crop, effects)
 *           with the image editor of the media library. The original is kept
 *           for that as NAME__original.EXT; thumbnails follow
 *         * delete posts, groups and tags: the question is in the row itself,
 *           as in the Droplets tool
 *         * list of posts: an icon in its colour for every tag, not only their
 *           number; the same icon next to the tags of a post
 *         * colour of a tag: picked right in the list, with include/wbeColoris
 *           instead of the module's own copy of Spectrum
 *         * list of posts: the mass actions have icons (include/wbeSelect),
 *           so has the order in the settings; posts per page: slider and number
 *         * order of the posts: names that say what comes first, and "start
 *           date: oldest first" is new. Posts without an end date come last
 *           with "end date: earliest first", and previous / next post follow
 *           the order (both were wrong there)
 *         * galleries bring their scripts in include.twig; include.tpl of a
 *           gallery of your own still works
 *
 * v5.0.41 - 2026/12/05
 *         - florian (report), Christian M. Stefan
 *         * deleting posts works on SQLite: no "LIMIT 1" on DELETE (MySQL
 *           only), "?" placeholders, a failed image delete counts as error
 *
 * v5.0.40 - 2026/11/27
 *         - Christian M. Stefan
 *         * LinkResolver: itemLocation() — page, section and title of a
 *           post, so the editor's link dialog pre-selects them when an
 *           existing [news_img:NN] link is edited
 *         * LinkResolver: resolve() returns null instead of '' when there
 *           is no URL, so the token stays instead of an empty href
 *
 * v5.0.39 - 2026/11/27
 *         - florian (reports), Christian M. Stefan
 *         * post list: no more "Trying to access array offset on null"
 *           per post — gallery images are read without the section
 *           settings, which are only needed to render them (and are then
 *           taken from the post's own section, not a global $section_id)
 *         * a section without a settings row gets the defaults again
 *           (fetchRow() returns null on a miss, the check expected false)
 *         * upgrade no longer moves preview images (2019 migration with
 *           unwanted side effects, NWI issue 106)
 *         * install/upgrade import the fetchNewsItems droplet only when it
 *           is missing, so the site's own changes to it are kept
 *
 * v5.0.38 - 2026/11/13
 *         - Beachbone (report), Christian M. Stefan
 *         * import: the source section must be on a page the user may
 *           manage; before, an editor could copy posts, groups and tags
 *           from any news section, also on a private page, and renumber
 *           its positions. The import list offers only such sections.
 *
 * v5.0.37 - 2026/11/12
 *         - Christian M. Stefan
 *         * search_index.php: posts are found by WBCE Search (WBCE 1.7) —
 *           only what the page shows (active, published, active group),
 *           with the post's own link and preview image
 *         * mass actions and moving a post to another section mark the
 *           affected sections as changed, so the search index follows
 *         * no more rows in {TP}search and no empty placeholder rows in
 *           the module's tables (leftovers of the WebsiteBaker <= 2.6
 *           search); upgrade removes them, and the unused search.php
 *         * platform 1.7.0: the module has needed WBCE 1.7's database API
 *           (parameter binding, {TP}) for a while; '1.4' was out of date
 *
 * v5.0.36 - 2026/10/28
 *         - Fernando via Rik van Loenhout (report), Christian M. Stefan
 *         * fetchNewsItems / mod_nwi_get_news_items() returned news of every
 *           page, also private/registered ones the visitor may not see;
 *           only news of visible pages now
 *
 * v5.0.35 - 2026/10/25
 *         - Rik van Loenhout (review), Christian M. Stefan
 *         * "delete group" did nothing since 5.0.33: the link carried no
 *           section_id, so modules/admin.php set it to 0 and the ownership
 *           check (group must belong to the section) refused every deletion
 *
 * v5.0.34 - 2026/10/24
 *         - Rik van Loenhout (review), Christian M. Stefan
 *         * every IDKEY carries a purpose ('post', 'group', 'image', 'tag',
 *           'section') and every consumer requires it, so a key issued for
 *           one kind of object is no longer accepted as another
 *         * gallery images (delete, reorder) must belong to the post
 *         * uploader: 'post' key plus admin right on the post's page (it
 *           checked only the module right); no server path in the answer
 *         * drag & drop: all rows must belong to one section the user may
 *           administrate, checked before anything is written
 *         * move_up/move_down: the object must belong to the section
 *
 * v5.0.33 - 2026/10/23
 *         - Rik van Loenhout (review), Christian M. Stefan
 *         * SQL injection via manage_posts[] in the mass actions (activate,
 *           clear dates, delete, tags): post/tag ids are cast to int
 *         * a page editor could change, delete, copy or move posts, groups
 *           and tags of other pages by sending their ids with his own
 *           page_id: every endpoint now checks the object belongs to the
 *           section modules/admin.php has verified; copy/move/group targets
 *           on another page need admin rights there; global tags are
 *           admin-only
 *         * unserialize() of the group target without allowed_classes
 *         * "settings only for admins" is enforced on save, not just in the form
 *         * uploader: image extensions only, checked before the file is moved
 *         * deleting several posts at once removed the image folder of an
 *           unrelated post ("<1st id><2nd id>") instead of the 2nd post's
 *
 * v5.0.32 - 2026/08/10
 *         - Christian M. Stefan
 *         * multi-driver SQL corrections (MySQL/SQLite) as preparation for
 *           experimental SQLite readiness: all eight table DDL blocks
 *           (including the FOREIGN KEY / UNIQUE KEY constraints on
 *           mod_news_img_posts_img) moved to install_struct.sql, routed
 *           through Database::importSql() instead of raw query(sprintf(...))
 *           so they get normalized for the active driver
 *
 * v5.0.31 - 2026/03/23
 *         - slugger
 *         ! PHP 8.5 fixes
 *
 * v5.0.30 - 2025/12/30
 *         - webbird, florian
 *         ! bugfix for deprecated issue caused by tag sanitzing
 *
 * v5.0.29 - 2025/12/01
 *         - mrbaseman
 *         ! tag sanitizing 
 *
 * v5.0.28 - 2024/09/26
 *         - mrbaseman
 *         * add sorting order: expiration date ascending
 *         ! bug fix for v5.0.27 concerning access files 
 *         ! complete the language files
 *
 * v5.0.27 - 2024/09/25
 *         - mrbaseman
 *         * add mass actions to clear publication and expiration date
 *
 * v5.0.26 - 2024/05/26
 *         - florian
 *         * add TAGLIST feature
 *
 * v5.0.25 - 2024/01/31
 *         - florian
 *         ! fix issue with droplet fetchNewsItems (aka getnewsitems, which caused unwanted overwriting of droplet from NIA with the same name)
 *
 * v5.0.24 - 2023/11/20
 *         - mrbaseman
 *         ! fix post_id in access file for next/prev pages
 
 * v5.0.23 - 2023/11/20
 *         - florian
 *         ! fix sorting issue due to group assignment (undo changes from 5.0.13)
 *
 * v5.0.22 - 2023/06/17
 *         - florian
 *         ! fixing issues with missing accessfiles due to post activation handling
 *
 * v5.0.21 - 2023/04/18
 *         - florian
 *         ! several bugfixes (see Github commits) 
 *
 * v5.0.20 - 2023/04/09
 *		   - florian
 *         ! fix update issue with new setting show_settings_only_admins
 *         * better handling of post activation (remove / rebuild access file)
 *
 * v5.0.19 - 2023/02/01
 *		   - florian
 *         ! missing changes on upgrade.php in single install package. no changes in WBCE core repo.
 * 
 * v5.0.18 - 2023/01/27
 *         - florian
 *         ! fix issue with non-replacement of {SYSVAR:MEDIA_REL}
 *
 * v5.0.17 - 2022-11-14
 *         - florian         
 *         * add option to show settings only admins

 * v5.0.16 - 2022-08-15
 *         - florian         
 *         ! PHP 8.1 fixes    
 *
 * v5.0.15 - 2022-03-05
 *         - webbird
 *           ! fixed upgrade changes wrong version number
 *
 * v5.0.14 - 2022-02-08
 *         - florian
 *           * Add [AOPEN] [ACLOSE] placeholders + webp compatibility
 *
 * v5.0.13 - 2021-12-25
 *         - gchriz
 *           * Add missing option 4 and make "order news by group" working
 *
 * v5.0.12 - 2021-12-10
 *         - Florian
 *           * fix rss.php (require section_id for sql query instead of page_id since page_id is no longer stored in news_img_post table)
 *
 * v5.0.11 - 2021-10-09
 *         - Florian
 *           * added HREF placeholder
 *
 * v5.0.10 - 2021-10-02
 *         - Florian
 *           ! fixed deleted tags are still in database
 *           * added Sort tags ascending
 *
 * v5.0.9  - 2021-09-19
 *         - Florian
 *           ! remove image database changes for unfinished image handling from upgrade.php
 *           ! Post images can be either deleted or replaced now (w/o deleting the old image file)
 *           ! Remove unnecessary sorting option PostID
 *           * improved view management: views/default/config.private.php -> views/default/config.php -> add.php
 *
 * v5.0.8  - 2021-07-11
 *         - Florian
 *           * better prev/next navigation when group is selected
 *
 * v5.0.7  - 2020-09-20
 *         - Various
 *           ! fixed languages files
 *           ! fixed import script
 *           ! fixed post_id
 *
 * v5.0.6  - 2020-07-20
 *         - Florian
 *           ! Remove unnecessary link to frotorama.css from frontend.css
 *
 * v5.0.5  - 2020-07-18
 *         - Florian
 *           ! fix wrong likn to fotorama.css (reported by klawin)
 *
 * v5.0.4  - 2020-06-18
 *         - Colinax
 *           ! fix error in install.php
 **/
