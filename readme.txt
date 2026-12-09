=== LW Image ===
Contributors: lwplugins
Tags: image optimization, webp, image compression, performance, helloimg
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 2.0.7
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lightweight image optimization — auto-convert WordPress uploads to WebP via the HelloImg API. No bloat, no upsell.

== Description ==

LW Image is a lightweight image optimization plugin that converts non-WebP uploads to WebP automatically using the HelloImg API. The original format is replaced — sub-sizes (thumbnails) are generated from the WebP source, so a single API call optimizes every variant.

**Features:**

* Auto-convert JPEG / PNG / GIF / HEIC / TIFF / BMP uploads to WebP or AVIF on upload
* Already-WebP / AVIF uploads are skipped (no API call, no credit usage)
* Animated GIFs become animated WebP (frames and timing preserved; optional skip)
* Optional resize on upload (max width/height, never upscales)
* Size guard: the original is kept if the converted file would not be smaller
* Graceful fallback — if the API is unreachable, the original upload is kept
* Original image backup (on by default) with configurable retention — restore any optimized image from the Media Library, thumbnails are regenerated automatically
* Four optimization levels: lossless (pixel-perfect), normal (the default), aggressive, ultra
* Optional EXIF preservation
* Free tier: 1,000 images/month via HelloImg

* Bulk optimize the existing Media Library in the background (WP-Cron worker, resumable, or WP-CLI for huge libraries)
* Smart crop (opt-in): re-crop selected hard-cropped thumbnail sizes around the subject instead of the centre — you pick the sizes and see the per-upload API cost before enabling
* Built for scale: parallel-safe queue claiming, processing-speed profiles (gentle/normal/fast), and a CPU load guard so a bulk run never starves the site
* Content URL rewrite on bulk convert/restore (post content + page-builder data, serialization-aware) plus a 301 redirect from old image URLs
* Tabbed admin: General, Stats, Upload, Bulk, Backup, Tester, and Log
* Tester tab: environment checks (database table engines, WebP thumbnail support, cron loopback, disk space, API reachability) that catch hosting problems before a bulk run
* Stats tab: total savings, biggest wins, backup folder size, and originals left behind by other optimizers (ShortPixel backup folders and Swift Performance .swift-original files)
* Recognizes images already optimized by ShortPixel, TinyPNG, Imagify, Smush, or EWWW and leaves them untouched
* Media Library savings column, "Optimize now" / "Restore original" row actions, attachment info box, Compare, Re-optimize
* Pattern rules (wildcard filename/path rules: skip, keep dimensions, level, keep EXIF) and min/max file size limits
* WP-CLI: wp lw-img status / list / optimize / restore / requeue / leftovers / smartcrop / doctor

**Roadmap:**

* LW Site Manager Abilities API integration

== Installation ==

1. Upload `lw-img` to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu
3. Get an API key at [app.helloimg.io](https://app.helloimg.io/)
4. Go to LW Plugins → Image and paste your API key
5. Upload images — they'll be converted to WebP automatically

== Frequently Asked Questions ==

= Does this keep the original JPEG / PNG file? =

The Media Library file is replaced by the WebP version, and WordPress sub-sizes (thumbnails) are generated from the WebP source. By default the original is kept as a backup in wp-content/uploads/lw-img-backups/ and can be restored any time from the Media Library ("Restore original"). Backups are cleaned up after the configured retention period (30 days by default, 0 = keep forever). Backups are never deleted on uninstall. Deleting the plugin also keeps your settings, API key, log and image statistics by default — the Deactivate link asks whether to remove them, and the Backup tab has the same switch.

= What happens if my HelloImg balance runs out? =

The upload proceeds with the original format. No upload ever fails because of LW Image.

= Does this work with images already in the media library? =

Yes — use the Bulk tab (or `wp lw-img optimize --all`). The run happens in the background via WP-Cron, so you can close the browser; note WP-Cron only fires while the site receives traffic, so for libraries with thousands of images the command line is the guaranteed path. Converting renames the file (photo.jpg becomes photo.webp) and references in post content and page-builder data (Elementor/Bricks JSON in postmeta) are rewritten automatically — widgets and options are not covered, and images can always be excluded or restored.

= What does smart crop cost? =

One extra API call per selected size per upload — the Upload tab shows the exact multiplier as you pick sizes. Sizes that keep the aspect ratio never appear in the list: nothing is cut off them, so a plain resize gives the same result. If a crop fails, the normal WordPress thumbnail simply stays in place. Crops removed by a restore or a thumbnail regeneration can be redone with `wp lw-img smartcrop <id>` (or `--all`).

= Is there a free tier? =

Yes. HelloImg includes 1,000 images/month free. After that, $0.001 per image.

== Changelog ==

= 2.0.7 =
* Update: Tested up to WordPress 7.2.
* Update: Development dependencies updated for open security advisories (build tooling only; the plugin code and the admin build are unchanged).

= 2.0.6 =
* Fix: WordPress 7.2 browser uploads: a PNG or JPEG excluded by a rule, outside the file-size limits or of a type not selected for conversion, or one the plugin kept because the WebP was not smaller or the API failed, now stays in its own format instead of being turned into WebP by WordPress and the browser while the media library still listed it as PNG.
* Fix: WordPress 7.2 browser uploads: when the plugin converts an upload to WebP (or AVIF), the browser now makes the smaller sizes in the same format, instead of PNG or JPEG next to a WebP main file.

= 2.0.5 =
* Fix: The Tester tab no longer fails on MySQL 8 with an "Undefined property: stdClass::$engine" error; the table storage engines are now read whatever case the database server uses for column names.

= 2.0.4 =
* Fix: The admin Docs link now opens the plugin's page on docs.lwplugins.com, in Hungarian for Hungarian admin users.

= 2.0.3 =
* Change: the LW Plugins overview page is now a searchable table showing each LW plugin's status and version, with one-click activation for installed plugins; it always uses the newest version shipped by any active LW plugin.
* Fix: `wp lw-img leftovers --format=json|csv|yaml|ids|count` with no leftovers now prints the format's empty value (e.g. `[]` for JSON) instead of a Success sentence, so scripts can parse it; `--rescan` no longer prints its progress line into machine-readable output. The table format keeps the "No leftovers found" message.

= 2.0.2 =
* Fix: "Requires at least" raised to WordPress 6.6 - the React settings screen needs the react-jsx-runtime script core registers from 6.6; on older versions the page stayed blank.

= 2.0.1 =
* Fix: The lw_img_upload_converted action now passes attachment_id in $context on bulk and on-demand runs, so a listener can tell which attachment a conversion belongs to.
* Fix: The Log tab links bulk and on-demand conversions to their attachment, like skipped and failed entries.
* Fix: lw_img_upload_failed always passes a file path first: the bulk "API key missing" halt passed the literal 'bulk run', and smart crop passed only the size file's name.
* Update: Every public hook is documented at its call site with @since and its arguments, including the $context keys of the lw_img_upload_* actions (GitHub #1). The hook list in docs/usage.md now includes lw_img_upload_converted.

= 2.0.0 =
* New: New settings screen built with WordPress components on a new lw-img/v1 admin REST API: side navigation, a top bar with Save/Discard and a Cmd/Ctrl+S shortcut, loading skeletons and a mobile layout. Tabs load their data only when opened, and an invalid value is shown next to its field (pattern rules per row) with nothing saved.
* New: A halted bulk run says why it stopped (no API key, no credit, key rejected) instead of silently returning to the start screen.
* New: The bulk dashboard keeps the current run separate from the all-time Media Library totals, shows why Start is unavailable, and reports how many images Retry or Re-scan queued.
* New: Hungarian translation of the plugin and the new interface.
* Change: The API key is never sent to the browser; the screen shows a masked hint, and a key set in wp-config.php (LW_IMG_API_KEY) is shown as read-only.
* Change: The HelloImg account is cached for 10 minutes instead of being requested on every settings-page view; Test connection refreshes it.
* Change: The admin accent and the plugin logo use a darker green (#00875f) so white text on buttons is readable.
* Change: The WP-CLI halt warning names the real reason instead of always saying the quota is exhausted.
* Change: The classic settings screen, its admin-post/AJAX handlers and its stylesheet and script were removed. The Media Library actions (Optimize now, Restore, Re-optimize) are unchanged.
* Fix: Bulk counters could lose updates when WP-Cron, the dashboard and WP-CLI worked at the same time.
* Fix: A bulk run that was cancelled or halted could be reported as finished by a worker ending at the same moment.
* Fix: Retrying or re-scanning images during a run could push progress over 100%.
* Fix: Saving settings reset debug mode and other settings without a control on the screen.
* Fix: A blank or negative number was saved as the minimum; it is now rejected.
* Fix: Start could be clicked when nothing was pending.
* Fix: The cached HelloImg account is removed on uninstall.
* Fix: Bulk workers on different sites sharing one database server no longer wait for each other's locks.
* Fix: Admin assets load even when the "LW Plugins" menu title is translated.

= 1.9.5 =
* Fix: Notices from themes and other plugins (for example a theme's purchase-code or recommended-plugins notice) could show on the LW Image screen. They are now kept off every LW Plugins screen, whatever their markup

= 1.9.4 =
* Fix: after a web-server fix, "Run tests again" on the Tester tab showed the old-image redirects as OK while the Bulk tab kept the start button blocked for up to 10 minutes — both now read the same probe result, and the re-run clears it
* Fix: the nginx block and hint on the Tester tab used /wp-content/uploads/ even on Bedrock and other custom layouts — they now follow the real uploads path (e.g. /app/uploads/)
* Fix: when the site host could not be derived (empty or scheme-less WP_HOME), the X-HIMG-Site header was silently dropped and the API answered "X-HIMG-Site header required" — the host now falls back to the WordPress address, and an underivable host gives a clear error instead of a doomed request
* Fix: slow optimize jobs were never polled — the API's relative poll URL was rejected and the poll request carried no API key, so the image was re-uploaded on retry instead

= 1.9.3 =
* Change: deleting the plugin now KEEPS your settings, API key, pattern rules, event log and per-image statistics by default — a delete-and-reinstall no longer wipes them
* New: the Deactivate link on the Plugins screen asks whether to keep or delete the plugin's data on a later uninstall; the same switch lives on the Backup tab
* Change: uninstall always clears its cron events, transients and bulk-run state; backup originals are never touched
* New: Select all / Select none links above the smart-crop size list
* New: every API call carries X-HIMG-Site (the site host) — live keys are bound to their website on the API side; the General tab warns when the key belongs to another site
* Fix: the account panel read the monthly limit as a number and told Free-plan sites they had no limit

= 1.9.1 =
* Update: the Bulk tab says up front when a run cannot start because the web server answers missing image files itself (disabled button + reason + link to the Tester tab), instead of only after clicking; the refusal notice is scrolled into view
* Fix: the nginx fix shown by the Tester and wp lw-img doctor is now a ^~ prefix location block — the previous regex location never won against the static-asset rules most hosts ship, so old-URL redirects stayed broken after applying it
* Change: the redirect probe result is cached for 10 minutes (cleared on settings save), so the Bulk tab does not make a loopback request on every view

= 1.9.0 =
* New: pattern rules — per wildcard pattern: skip entirely, keep original dimensions, use a specific optimization level, or keep EXIF; applies to uploads, bulk and smart crop (existing exclusion patterns migrate automatically)
* New: Media Library filter by LW Image status (optimized / skipped / failed / not yet processed); Bulk tiles and the finished banner open it in list view
* New: wp lw-img list --status=<status>
* New: retry a skipped or failed image at a chosen level from the attachment screen
* New: "This run uses" card on the Bulk tab — level, output, resize, rules, EXIF, backup, and a note that thumbnails regenerate automatically
* Update: skipped "not smaller" entries record and show the original and would-be sizes in the Log, the Media Library column and the attachment box; Log rows link to the attachment
* Update: bulk start shows a checking state, Elapsed counts before the first tick, the feed says it is waiting
* Update: the Save button appears only on tabs that hold settings
* Update: the old-URL redirect description explains that nothing is stored
* Update: lw_img_optimize_request_args now runs for bulk and on-demand conversions too; lw_img_upload_skipped / lw_img_upload_failed gain an optional context argument
* Update: the exclusion-patterns migration to skip rules is one-way; downgrading to 1.8.9 drops the migrated rules

= 1.8.9 =
* Fix: the release package and Composer dist no longer ship tests, docs or development configuration

= 1.8.8 =
* New: wp lw-img doctor — the Tester's environment checks from the terminal, with non-zero exit on critical failures
* New: wp lw-img optimize --level=<level> — override the saved optimization level for one run
* Change: the default optimization level is back to normal — visually transparent on photos at roughly half the size, while the lossless default made fresh installs skip most JPEG photos; lossless stays available for pixel-perfect graphics

= 1.8.7 =
* Change: the default optimization level is now lossless (pixel-perfect) — existing installs keep their saved level; photo-heavy sites should switch to normal or stronger, since losslessly re-encoded JPEGs are usually larger and get skipped by the size guard

= 1.8.6 =
* Fix: the Test connection result renders inside the connection card next to the button, where it cannot be missed
* Change: the "CPU cores / load" info row was removed from the Tester (misleading in containers; the bulk load guard is unaffected)

= 1.8.5 =
* New: the API key can be defined in wp-config.php (`LW_IMG_API_KEY`) — it wins over the stored option and is never written to the database
* New: Tester check "Old-image redirects" — detects servers that answer missing image files themselves (where the 301 redirect for old URLs can never run) and provides the copyable nginx fix
* Change: bulk optimize refuses to start when old-URL redirects cannot work (admin notice; WP-CLI `--skip-redirect-check` override) — new uploads are unaffected
* Change: the Test connection button reports its result explicitly instead of only reloading the page

= 1.8.4 =
* Change: the Account section shows live plan, monthly limit, and this month's API usage (images + bytes saved) for your domain, replacing the placeholder Balance/free-tier tiles

= 1.8.3 =
* Fix: a bulk run halts immediately when the API key is removed or rejected mid-run — images stay pending instead of being stamped "skipped"
* Fix: rotating the API key no longer risks losing the pasted value — a Save key button always sits next to the field, and Test connection saves an edited key first
* Change: a bulk run only starts with a working key — the Start action live-checks it and refuses with a notice; the button is disabled when no key is set

= 1.8.2 =
* Fix: the Tester no longer shows a stale verdict after a settings save — saving the API key (or any setting) now clears the cached report, so the next Tester view runs fresh checks instead of reporting "API not configured" from before the key was entered

= 1.8.1 =
* Fix: WordPress 7.1's client-side uploads no longer spend one API call per thumbnail. The browser generates every sub-size itself; each one used to pass through the conversion pipeline individually — measured at 3 calls for a 2-size upload and ~11 on a typical store. The per-thumbnail sideload requests are now recognised and skipped, and an image_editor_output_format mapping — active only on WordPress 7.1 with a configured API key — tells the browser to produce the thumbnails in the plugin's output format locally, so a browser upload is back to exactly one API call with format-matched thumbnails. URL-sideloaded primary images (importers) still convert
* Fix: Smart crops now run reliably on client-side uploads: scheduling used to race the browser's thumbnail sideloads (the metadata pass fires before the sizes exist); a marker now carries the job to the finalize pass, where every size is present. If finalize never fires (core treats it as best-effort), wp lw-img smartcrop re-crops on demand
* Change: The open-beta wording is gone; dashboard links now point at app.helloimg.io and go through the new lw_img_dashboard_url filter, so integrators can white-label the destination
* Change: sub-size file names are sanitized before filesystem operations (hardening)

= 1.8.0 =
* New: smart crop — opt-in subject-aware re-cropping of the hard-cropped thumbnail sizes you select, on new uploads. Runs in the background, never blocks an upload, and shows its per-upload API cost before you enable it
* New: per-size failures keep the WordPress thumbnail; a quota error stops the remaining sizes
* New: wp lw-img smartcrop — re-crop existing images by ID or --all, with --sizes override and --dry-run

= 1.7.2 =
* Change: LW Image is out of pre-release. The "under active development" notice is gone from the readme, the README and every future release note

= 1.7.1 =
* Update: Tested up to WordPress 7.1.

= 1.7.0 =
* Security: the redirect for missing images could be made to run an expensive, unindexed database lookup by anyone requesting a non-existent image URL — it is now rate-limited
* Security: file names are stripped of characters that could break out of the API request's headers, the optimized download is verified to be an image before it replaces anything, and every plugin file now refuses to run when loaded directly
* Change: per-image records moved from postmeta into the plugin's own table — one row per image instead of eleven, so the bulk queue and the Stats totals no longer search the site-wide meta table
* Fix: the Media Library left skipped images blank, so you could not tell whether anything had happened. Images we skipped because the optimized file was no smaller now show a green 0% and "already as small as it gets"; other skips and failures show their reason, and the action reads "Try again" once there is a result
* Note: the plugin is still pre-release and there is no upgrade path from the old layout — images recorded by an earlier version re-enter the queue
* Note: backup paths stay in postmeta, and uninstall now drops the plugin's table

= 1.6.2 =
* New: Stats tab finds leftover originals from ShortPixel, Imagify, EWWW, Swift Performance and Smush — both backup folders and the originals some of them save next to each image (.swift-original, .bak.jpg) — so you can reclaim that disk space
* New: wp lw-img leftovers — the same report on the command line (--rescan, --format=json)
* New: images already optimized by Smush or EWWW are recognized and left untouched (previously only ShortPixel, TinyPNG and Imagify were)
* Note: the uploads scan is bounded on very large libraries; when it stops early the total is shown as "at least"

= 1.6.1 =
* Security: prevent cross-extension overwrite — a converted upload can no longer overwrite an unrelated attachment's file (wp_unique_filename on the target)
* Security: stop PHP object injection in the content URL rewrite — foreign serialized meta/option rows are decoded with objects disallowed and left untouched if they contain any
* Security: pin the slow-job poll URL to the API host (SSRF) and contain backup file paths against directory traversal
* Security: protect the backup folder (index.php + .htaccess) and stop autoloading the API key option
* Fix: "Log cleared" and "Settings saved" confirmations now actually appear
* Fix: numeric settings are clamped server-side; invalid non-array option writes no longer fatal
* Accessibility: every settings field has an accessible name again, and the tab rail shows a keyboard focus ring
* Hardening: guard against a bulk-queue SQL error on empty mime types, a CPU-detection TypeError, and a white screen if the remote plugin registry is malformed
* Docs: refreshed README and repository metadata for the LW Image name

= 1.6.0 =
* Change: display name is now LW Image (slugs and text domain stay lw-img)
* New: Redesigned Stats tab — savings hero with before/after bar, biggest-wins list, leftover-backup warning card, and an empty state
* New: Redesigned Upload tab — master toggle with pipeline strip, grouped settings, segmented controls, and clickable exclusion examples
* New: Redesigned Backup tab — lifecycle strip, live storage tiles, retention presets, restore guide, and an off-state warning
* New: Redesigned Tester tab — verdict hero, needs-attention block with copyable fix commands, and per-section worst-status cards
* New: Redesigned Log tab — status filter chips with counts, filename search, feed-style rows, and reload-free pagination
* New: Redesigned General tab — connection status pill with the API key field and show/hide toggle, account tiles (balance shows Unlimited during the open beta, free-tier gauge, this site's optimization total), a "current defaults" strip linking to each setting's tab, and a three-step onboarding when no key is set

= 1.5.0 =
* New: Stats tab — total savings, backup folder size, and leftover backup folders from other optimizers (e.g. ShortPixel)
* New: Redesigned Bulk tab — progress dashboard with segmented bar, stat tiles, elapsed/speed/ETA, live activity feed, and a finish summary
* New: Skip-reason breakdown on the Bulk tab and in wp lw-img status
* New: Batched content URL rewrite during bulk runs — large-database bulk optimization is several times faster
* New: Parallel-safe queue claiming — multiple wp lw-img optimize --all workers can drain the queue together; CLI progress shows up live on the Bulk tab
* New: Processing speed setting (gentle / normal / fast) with a CPU load guard — bulk runs back off while the server is busy and can never starve the site
* New: Quota halt — an exhausted API balance stops the run instead of failing every remaining image; the queue resumes after a top-up
* New: Tester tab — environment checks (database table engines, WebP thumbnail support, cron loopback, disk space, API reachability and more) so hosting problems surface before a bulk run trips over them
* Fix: much larger background worker budget under WP-CLI system cron (DISABLE_WP_CRON hosts no longer crawl)
* Fix: lost bulk ticks are re-scheduled automatically while a run is active
* Fix: with the Bulk tab open, a stalled run is kept moving by the status poll itself (works even when the host's cron loopback fails)
* Fix: JSON-escaped URLs in post_content (Gutenberg block attributes) are rewritten too
* Fix: HTTP 429 rate-limit responses are retried automatically instead of failing permanently

= 1.4.0 =
* New: Slow jobs are polled instead of failing (API 408 + poll URL handling)
* New: Transient failures (timeouts, network, 5xx) are retried automatically once at the end of a bulk run
* New: Lossless optimization level
* New: Request timeout setting on the General tab

= 1.3.0 =
* New: Content URL rewrite extended to all meta tables (post/comment/term/user) and options
* New: Old-URL 301 redirect — requests for a converted image's old URL are redirected to the new file instead of 404 (default on)

= 1.2.0 =
* New: Images already optimized by ShortPixel, TinyPNG (Tinify), or Imagify are recognized and left untouched
* New: Dismissible warning when another image optimizer plugin is active (ShortPixel, TinyPNG, Imagify, Smush, EWWW)
* New: lw_img_competitor_plugins filter

= 1.1.0 =
* New: Original image backup before conversion (on by default), stored in wp-content/uploads/lw-img-backups/
* New: "Restore original" row action in the Media Library — restores the original and regenerates thumbnails
* New: Backup retention — daily cleanup of backups older than the configured days (default 30, 0 = forever); backups are removed with their attachment
* New: Bulk optimize for large Media Libraries — background WP-Cron worker (keeps running with the browser closed), resumable runs, Retry failed / Re-scan skipped
* New: Content URL rewrite on bulk convert/restore — post content and page-builder data are updated to the new file URLs (serialization-aware)
* New: WP-CLI commands — wp lw-img status / optimize / restore / requeue
* New: "LW Img" savings column, "Optimize now" row action, attachment info box, Compare page, and Re-optimize at another level
* New: Min file size exclusion
* New: Exclusion patterns (wildcard filename/path rules)
* New: Output format setting — WebP (default) or AVIF
* New: Resize on upload/bulk — optional max width/height, never upscales
* New: Animated GIF to animated WebP conversion (skip option remains)
* New: Size guard — the original is kept if the converted file would not be smaller
* New: Backup and Bulk settings tabs
* New: lw_img_restored action and "restored" event log status

= 1.0.0 =
* New: Initial release
* New: Auto-convert non-WebP uploads to WebP via HelloImg API
* New: Settings page under LW Plugins menu (API key, optimization level, EXIF, skip rules)
* New: Connection test against HelloImg /v1/account endpoint
* New: Graceful fallback when the API is unreachable, the key is invalid, or the balance is exhausted
* New: Upload event log (last 200 events) with pagination and clear action

== Upgrade Notice ==

= 2.0.0 =
New settings screen. Your settings, bulk queue, backups and log are kept; the API key is no longer shown in the browser.
