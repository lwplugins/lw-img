# Changelog

## [2.0.7] - 2026-12-09

### Changed
- Tested up to WordPress 7.2.
- Development dependencies updated for open security advisories (build tooling only; the plugin code and the admin build are unchanged).

## [2.0.6] - 2026-12-07

### Fixed
- WordPress 7.2 browser uploads: a PNG or JPEG excluded by a rule, outside the file-size limits or of a type not selected for conversion, or one the plugin kept because the WebP was not smaller or the API failed, now stays in its own format instead of being turned into WebP by WordPress and the browser while the media library still listed it as PNG.
- WordPress 7.2 browser uploads: when the plugin converts an upload to WebP (or AVIF), the browser now makes the smaller sizes in the same format, instead of PNG or JPEG next to a WebP main file.

## [2.0.5] - 2026-11-25

### Fixed
- The Tester tab no longer fails on MySQL 8 with an "Undefined property: stdClass::$engine" error; the table storage engines are now read whatever case the database server uses for column names.

## [2.0.4] - 2026-10-03

### Fixed
- The admin Docs link now opens the plugin's page on docs.lwplugins.com, in Hungarian for Hungarian admin users.

## [2.0.3] - 2026-09-26

### Changed
- The LW Plugins overview page is now a searchable table showing each LW plugin's status and version, with one-click activation for installed plugins; it always uses the newest version shipped by any active LW plugin.

### Fixed
- `wp lw-img leftovers --format=json|csv|yaml|ids|count` with no leftovers now prints the format's empty value (e.g. `[]` for JSON) instead of a Success sentence, so scripts can parse it; `--rescan` no longer prints its progress line into machine-readable output. The table format keeps the "No leftovers found" message.

## [2.0.2] - 2026-09-25

### Fixed
- `Requires at least` raised to WordPress 6.6: the React settings screen needs the `react-jsx-runtime` script that core registers from 6.6, so on older versions the page stayed blank without an error (verified on 6.5 and 6.6)

## [2.0.1] - 2026-09-25

### Fixed
- The `lw_img_upload_converted` action now passes `attachment_id` in `$context` on bulk and on-demand runs, so a listener can tell which attachment a conversion belongs to.
- The Log tab links bulk and on-demand conversions to their attachment, like skipped and failed entries.
- `lw_img_upload_failed` always passes a file path first: the bulk "API key missing" halt passed the literal `'bulk run'`, and smart crop passed only the size file's name.

### Changed
- Every public hook is documented at its call site with `@since` and its arguments, including the `$context` keys of the `lw_img_upload_*` actions (GitHub #1). The hook list in docs/usage.md now includes `lw_img_upload_converted`.

## [2.0.0] - 2026-09-25

### Added
- New settings screen built with WordPress components on a new `lw-img/v1` admin REST API: side navigation, a top bar with Save/Discard and a Cmd/Ctrl+S shortcut, loading skeletons and a mobile layout. Tabs load their data only when opened, and an invalid value is shown next to its field (pattern rules per row) with nothing saved.
- A halted bulk run says why it stopped (no API key, no credit, key rejected) instead of silently returning to the start screen.
- The bulk dashboard keeps the current run separate from the all-time Media Library totals, shows why Start is unavailable, and reports how many images Retry or Re-scan queued.
- Hungarian translation of the plugin and the new interface.

### Changed
- The API key is never sent to the browser; the screen shows a masked hint, and a key set in wp-config.php (`LW_IMG_API_KEY`) is shown as read-only.
- The HelloImg account is cached for 10 minutes instead of being requested on every settings-page view; Test connection refreshes it.
- The admin accent and the plugin logo use a darker green (#00875f) so white text on buttons is readable.
- The WP-CLI halt warning names the real reason instead of always saying the quota is exhausted.
- The classic settings screen, its admin-post/AJAX handlers and its stylesheet and script were removed. The Media Library actions (Optimize now, Restore, Re-optimize) are unchanged.

### Fixed
- Bulk counters could lose updates when WP-Cron, the dashboard and WP-CLI worked at the same time.
- A bulk run that was cancelled or halted could be reported as finished by a worker ending at the same moment.
- Retrying or re-scanning images during a run could push progress over 100%.
- Saving settings reset debug mode and other settings without a control on the screen.
- A blank or negative number was saved as the minimum; it is now rejected.
- Start could be clicked when nothing was pending.
- The cached HelloImg account is removed on uninstall.
- Bulk workers on different sites sharing one database server no longer wait for each other's locks.
- Admin assets load even when the "LW Plugins" menu title is translated.

## [1.9.5] - 2026-09-25

### Fixed
- Notices from themes and other plugins (for example a theme's purchase-code or recommended-plugins notice) could show on the LW Image screen. They are now kept off every LW Plugins screen, whatever their markup

## [1.9.4] - 2026-09-17

### Fixed
- "Run tests again" on the Tester tab cleared only the report cache, not the redirect probe verdict the Bulk tab reads (and the Bulk panel renders first): after a web-server fix the Tester said OK while the bulk start stayed blocked for up to 10 minutes. The re-run now clears both, and the Tester row reads the same cached verdict as the bulk gate
- The nginx fix and the "could not verify" hint on the Tester tab hardcoded `/wp-content/uploads/`; they now use the uploads URL path (`/app/uploads/` on Bedrock)
- An underivable site host (empty or scheme-less `WP_HOME`) produced an empty `X-HIMG-Site`, which cURL drops, so the API answered `site_header_required`. `Api\SiteHost` falls back from `home_url()` to `site_url()`, accepts scheme-less and protocol-relative values, and throws a `site_header_required` error (halts a bulk run) instead of sending the request
- Slow jobs were never polled: the gateway's 408 carries a relative `poll_url` (`/v1/jobs/{id}`) that the client rejected, and the poll request had no `Authorization`. `Api\JobPoller` resolves the path against the API host (still pinned to `/v1/jobs/` over HTTPS), authenticates the poll, and stops on 401/402/403

## [1.9.3] - 2026-09-11

### Changed
- Deleting the plugin keeps the settings, API key, pattern rules, event log and per-image statistics by default (`delete_on_uninstall` = off); previously uninstall.php dropped all of them, so a delete-and-reinstall lost everything
- uninstall.php always clears cron events, transients and the bulk-run state; backup originals under `uploads/lw-img-backups/` are never touched

### Added
- Deactivation dialog on the Plugins screen (keep everything / delete all data on uninstall), saved via a nonce-protected AJAX call; the same switch on the Backup tab. Without JavaScript the link deactivates as before and nothing is deleted
- `Uninstall\DataPolicy` (pure, tested) and `Uninstall\Uninstaller` — uninstall.php delegates to them through the Composer autoloader
- "Select all" / "Select none" links above the smart-crop thumbnail-size list (the cost line updates with them)
- Every API call carries `X-HIMG-Site` (the site host, filterable via `lw_img_site_host`) — live keys are bound to their website on the API side; the General tab warns when the key belongs to another site

### Fixed
- The account panel read the monthly limit as a plain number; the API returns a `{monthly_images, used, ...}` object, so `is_numeric()` was always false and Free-plan sites were told they had no monthly limit

## [1.9.1] - 2026-09-07

### Changed
- Bulk tab: when the web server answers missing image files itself, the Start button is disabled with the reason and a link to the Tester tab before you click, not only after; the post-click refusal notice is scrolled into view
- The redirect probe verdict is cached for 10 minutes (cleared on settings save) so the Bulk tab does not fire a loopback request on every view

### Fixed
- The nginx fix shown by the Tester tab and `wp lw-img doctor` is now a `^~` prefix location block with the cache headers and the `.php` denial repeated inside it. The previous regex location never won against the static-asset rules most hosts ship (`location ~* \.(css|js|jpe?g|…)$ { try_files $uri =404; }` included earlier), so old-URL redirects stayed broken after applying it

## [1.9.0] - 2026-09-07

### Added
- Pattern rules on the Upload tab: per wildcard pattern choose skip entirely, keep original dimensions, use a specific optimization level, or keep EXIF. Every matching rule applies (skip wins, first level rule wins). Applies to uploads, bulk runs and smart crop; saved exclusion patterns migrate to skip rules automatically
- Media Library list filter "LW Image: optimized / skipped / failed / not yet processed"; the Bulk tab's tiles and finished banner link into it (list view — WordPress remembers the last view mode)
- `wp lw-img list --status=<optimized|skipped|failed> [--format] [--limit]`
- Retry a skipped or failed image at a chosen level from the attachment edit screen
- "This run uses" card on the Bulk tab listing the Upload settings a run applies, plus a note that thumbnails are regenerated automatically

### Changed
- "Result not smaller" skips store the original and would-be sizes; the Log, the Media Library column and the attachment box show them. Log rows link to the attachment when the id is known
- Bulk start: the button shows a checking state until the run begins; Elapsed counts from the start even before the first processed image; the feed says it is waiting for the first tick
- The Save button renders only under tabs that hold settings (General, Upload, Backup, Log)
- The old-URL redirect description explains that redirects are computed on the 404, nothing is stored
- `lw_img_optimize_request_args` runs for bulk and on-demand conversions too; `lw_img_upload_skipped` / `lw_img_upload_failed` gain an optional third `array $context` argument
- The exclusion-patterns migration to skip rules is one-way; downgrading to 1.8.9 drops the migrated rules

## [1.8.9] - 2026-09-06

### Fixed
- The release package and the Composer/Packagist dist no longer ship tests, docs or development configuration (`.gitattributes` export-ignore plus unified release excludes). A hosting malware scanner had flagged a unit-test fixture on a customer site

## [1.8.8] - 2026-08-29

### Added
- `wp lw-img doctor` — the Tester tab's environment checks from the terminal, as a table (or csv/json/yaml). Prints the copyable fix for failing checks and exits non-zero on criticals, so it slots into monitoring and remote diagnosis
- `wp lw-img optimize --level=<level>` — convert at a specific optimization level for one run, overriding the saved setting (the CLI counterpart of the Media Library's re-optimize action)

### Changed
- The default optimization level is back to **normal**. A side-by-side eye test on a real photo settled it: normal is visually transparent (~41 dB PSNR, no difference at 100% view) at roughly half the size, while the lossless default made JPEG photos skip (a lossless re-encode is larger, so the size guard keeps the original) — a fresh install looked like the plugin was doing nothing on photo sites. Lossless remains one click away for pixel-perfect graphics work; saved settings are untouched either way

## [1.8.7] - 2026-08-28

### Changed
- The default optimization level is now **lossless** — fresh installs convert pixel-perfectly (WebP VP8L) out of the box. Existing installs keep their saved level. Note the trade-off: a losslessly re-encoded JPEG photo is usually larger than the source, so the size guard keeps the original and the image is skipped; photo-heavy sites should switch to normal or stronger

## [1.8.6] - 2026-08-26

### Fixed
- The Test connection result now renders inside the connection card, right next to the button — the admin notice added in 1.8.5 rendered at the top of the panel and proved easy to miss, especially when the status pill already said "Connected"

### Removed
- The "CPU cores / load" info row is gone from the Tester — in containers the load figure reflects the whole host and only caused confusion; the bulk runner's own load guard is unaffected

## [1.8.5] - 2026-08-26

### Added
- The API key can now live in wp-config.php: `define( 'LW_IMG_API_KEY', 'himg_...' );` wins over the stored option, is never written to the database, and the settings field shows where the key comes from instead of the value
- New Tester check "Old-image redirects": a loopback probe verifies that missing-image requests reach WordPress at all. On servers that answer uploads 404s themselves (nginx without an index.php fallback for that location), the plugin's 301 safety net for old URLs of converted images can never run — the check warns and provides the copyable nginx fix

### Changed
- Bulk optimize refuses to start when old-URL redirects cannot work: retroactive conversion renames public URLs and leans on the 301 net for external links and search results. The admin shows a clear notice; WP-CLI errors out with a `--skip-redirect-check` override for sites that accept the risk. New uploads are unaffected (their converted URL is the only one that ever existed)
- The Test connection button now reports its result explicitly — success with the plan name, or the exact API error — instead of only reloading the page

## [1.8.4] - 2026-08-23

### Changed
- The Account section now shows live data from the API's account endpoint: your plan name with its monthly limit (or "no monthly limit"), and this month's API-optimized image count and bytes saved for your domain — replacing the placeholder Balance/free-tier tiles. The "Optimized on this site" tile is unchanged (it is this install's own count; the API counts the whole key)

## [1.8.3] - 2026-08-23

### Fixed
- A bulk run now halts immediately when the API key is removed or rejected mid-run. Emptying (or rotating) the key used to leave the worker marching through the queue, stamping every image "skipped" — the images stay pending now, exactly like the existing quota halt, and the halt is logged
- Rotating the API key no longer risks losing the pasted value: a Save key button now always sits next to the field (previously, with a key saved, the only adjacent button was the Test connection link, which navigated away and silently discarded the edit), and clicking Test connection with an edited key saves it first

### Changed
- A bulk run only starts with a working key: the Start action live-checks the key against the API and refuses with a clear notice when it is missing or rejected; the Start button is disabled with a hint when no key is set

## [1.8.2] - 2026-08-23

### Fixed
- The Tester no longer shows a stale verdict after a settings save. The report is cached for ten minutes (it runs live API and cron probes), and saving the API key did not clear that cache — so a Tester opened before the key was pasted in kept reporting "API not configured" until re-run. Any settings save now invalidates the cached report, and the next Tester view probes fresh

## [1.8.1] - 2026-08-23

### Fixed
- WordPress 7.1's client-side uploads no longer spend one API call per thumbnail. The browser generates every sub-size itself; each one used to pass through the conversion pipeline individually — measured at 3 calls for a 2-size upload and ~11 on a typical store. The per-thumbnail sideload requests are now recognised and skipped, and an `image_editor_output_format` mapping — active only on WordPress 7.1 with a configured API key — tells the browser to produce the thumbnails in the plugin's output format locally, so a browser upload is back to exactly one API call with format-matched thumbnails. URL-sideloaded primary images (importers) still convert
- Smart crops now run reliably on client-side uploads: scheduling used to race the browser's thumbnail sideloads (the metadata pass fires before the sizes exist); a marker now carries the job to the finalize pass, where every size is present. If finalize never fires (core treats it as best-effort), `wp lw-img smartcrop` re-crops on demand

### Changed
- The open-beta wording is gone; dashboard links now point at app.helloimg.io and go through the new `lw_img_dashboard_url` filter, so integrators can white-label the destination
- Sub-size file names from attachment metadata are passed through `wp_basename()` before touching the filesystem — the value should always be a bare name, and now that is enforced rather than assumed

## [1.8.0] - 2026-08-22

### Added
- Smart crop: opt-in, subject-aware re-cropping of hard-cropped thumbnail sizes on new uploads. WordPress cuts every such thumbnail out of the geometric centre; with smart crop enabled, the selected sizes are re-derived from the full original around the subject instead. The user picks which registered crop sizes take part, and the Upload tab shows the resulting cost ("1 + 2 = 3 API calls per upload") before anything is spent
- The crops run in the background right after the upload finishes, never block or fail the upload, and overwrite the thumbnail file in place — same name, same dimensions — so nothing else (URLs, redirects, backups) is affected. Restoring an original still brings back plain WordPress thumbnails
- Per-size failures keep the WordPress thumbnail and are logged; a quota error stops the remaining sizes instead of burning attempts
- `wp lw-img smartcrop <id>...` / `--all` re-crops existing images — the way to redo crops a restore or a thumbnail regeneration removed. Supports `--sizes` to override the saved selection for the run, `--dry-run` to list the planned jobs and total API calls without spending anything, and `--yes` to skip the confirmation prompt with `--all`; a quota error halts the whole run instead of failing one image at a time

## [1.7.2] - 2026-08-22

### Changed
- LW Image is out of pre-release. The "under active development, not yet recommended for production sites" notice is removed from `README.md`, `readme.txt` and the release-notes template, and the release title uses the display name the plugin has carried since 1.6.0 (LW Image, not LW Img)
- Earlier changelog entries keep their original wording: what they say about the plugin's state was true when they were written, and rewriting them would make the record wrong

## [1.7.1] - 2026-08-20

### Changed
- Tested up to WordPress 7.1.

## [1.7.0] - 2026-08-18

### Security
- Rate-limit the 404 image redirect's fallback lookup. That query searches postmeta by value, which no index covers — on a 95k-image library it examined ~216,000 rows and cost ~0.11s, and any anonymous request for a missing image path under the uploads directory reached it. A rolling 60-second budget in a single transient now caps how often it can run; the cheap indexed backup-path lookup is untouched, so images we actually converted still redirect. Deliberately one counter rather than a per-path negative cache, which would have written two options rows per probe on sites without an external object cache
- Strip quotes and control characters from the file name embedded in the API request's `Content-Disposition` header. Uploads were already safe (`sanitize_file_name()` removes those), but images optimized from the Media Library take their name from `_wp_attached_file`, which an importer, an FTP drop, or a direct meta write can put a quote or a newline into — enough to close the quoted value and have the rest read as further header lines
- Verify the optimized download is really an image before it replaces anything. The response now has a size ceiling and its leading bytes are checked against the formats the API can return (JPEG, PNG, GIF, WebP, AVIF); anything else aborts the swap with the original still in place. Magic bytes rather than `getimagesizefromstring()`, whose AVIF support depends on the PHP build
- Add a direct-access guard to every PHP file (only the main plugin file had one), so a request straight to a class file cannot produce a path-disclosing fatal
- Enforce `ImageRepository::save()`'s column list instead of asserting it in a comment: the method interpolates the caller's array keys into the statement, so anything outside the schema is now dropped before it can reach SQL

### Changed
- Per-image records now live in the plugin's own `{prefix}lw_img_images` table instead of eleven postmeta rows per image. The bulk queue's "what is still pending" question was an anti-join across the site-wide, EAV-shaped postmeta table; it is now a single join against a table of our own size, with an index built for exactly that question. The savings totals were a self-join over the same table and are now one indexed scan
- `Bulk\StatusMeta` keeps its role as the queue's vocabulary but delegates every read and write to `Db\ImageRepository`, which is the only class that touches the table
- The plugin is still pre-release, so there is no upgrade path from the old meta layout: images recorded by an earlier version are seen as unprocessed and re-enter the queue

### Fixed
- The Media Library column and the attachment box left a skipped image blank, which read as "nothing happened here" and invited people to run it again and again. Both now say what happened: an image skipped because the optimized file came back no smaller shows a green **0%** with "Skipped — already as small as it gets", other skips show their reason, and failures show theirs in red. The row action and the button read "Try again" instead of "Optimize now" once we have a result for that image
- The green used for savings figures now clears 4.5:1 against the admin background (the WordPress success green does not)

### Added
- `Db\Schema` creates the table on activation and whenever the schema version moves

### Removed
- The `_lw_img_status`, `_lw_img_status_detail`, `_lw_img_status_transient`, `_lw_img_claimed`, `_lw_img_optimized`, `_lw_img_original_size`, `_lw_img_new_size`, `_lw_img_savings_pct`, `_lw_img_job_id`, `_lw_img_level`, `_lw_img_keep_exif` and `_lw_img_optimized_at` meta keys. `_lw_img_backup_path` stays in postmeta: it points at files that survive uninstall
- Uninstall drops the plugin's table and clears the new options

## [1.6.2] - 2026-08-18

### Added
- Stats tab now reports leftover originals from every optimizer we know, in both shapes they take. Backup folders: ShortPixel (`uploads/ShortpixelBackups`), Imagify (`uploads/backup` and the site-root `imagify-backup`), EWWW (`wp-content/image-backup` — outside uploads). Originals dropped beside each image: Swift Performance (`<name>.swift-original`) and Smush (`<name>.bak.<ext>`). Every path and pattern was verified against that plugin's own source. Each row shows its location, size and file count, on the Stats tab and in `wp lw-img status`
- The uploads tree is walked exactly once for all beside-the-file patterns, bounded by an entry count and a wall-clock budget; when it stops early the card says "at least X" and explains that the real total is higher
- `wp lw-img leftovers` reports the same findings on the command line, with `--rescan` to walk the tree again and `--format=json|csv|yaml` for scripting (machine formats print no prose). `wp lw-img status` now reads the stored scan instead of forcing a fresh walk on every call
- Smush-optimized images are now recognized and skipped (postmeta `wp-smpro-smush-data`), and EWWW-optimized ones too — EWWW keeps no postmeta, so its own `{prefix}ewwwio_images` table is consulted (indexed lookup; the table-exists probe runs once per request, so sites without EWWW pay nothing)

## [1.6.1] - 2026-08-17

### Security
- Prevent cross-extension overwrite: an optimized target path is now de-duplicated with `wp_unique_filename()`, so converting `photo.jpg` can no longer overwrite (and orphan) an unrelated `photo.webp`
- Stop PHP object injection in the content URL rewrite: foreign serialized meta/option values are decoded with `allowed_classes=false` and rows containing any object are left untouched, so a serialized gadget is never instantiated
- Pin the slow-job poll URL to the API host over HTTPS and fetch it via `wp_safe_remote_get` with redirects disabled and a size cap (SSRF)
- Contain backup file paths: `BackupStore::resolve()` rejects directory traversal and off-root symlinks, making every backup file operation a no-op on hostile `_lw_img_backup_path` values
- Protect the backup folder with an `index.php` and `.htaccess` (no directory listing, no PHP execution; Apache-only, folder-name hardening planned), and create the options row with `autoload=false` so the API key is not held in memory every request

### Fixed
- "Log cleared" redirected to a non-matching tab anchor and rendered into a hidden panel; the success notice now appears (and "Settings saved." is shown via `settings_errors()` on this custom-menu page)
- Numeric settings are clamped server-side (e.g. request timeout 5–120) instead of trusting the field min/max; a non-array option write no longer fatals
- Bulk queue no longer builds `IN ()` when the mime list is empty; CPU detection no longer risks a `count(false)` TypeError; a malformed remote plugin registry no longer white-screens the LW Plugins page

### Accessibility
- Every settings field has an accessible name again (the redesign had replaced `<label for>` with plain spans) via `aria-label` on the API key, size, and retention fields
- Restored the keyboard focus ring on the settings tab rail with a contrast-safe outline

### Changed
- Refreshed README and repository description/topics for the LW Image name

## [1.6.0] - 2026-08-17

### Changed
- Display name is now **LW Image** (plugin header, admin page title, menu item, Media Library column, attachment box) — slugs, text domain, and the repository stay `lw-img`

### Added
- Redesigned General tab: status-first connection hero (Connected / Not connected / Error pill, API key field with show/hide toggle, Test connection), account tiles — balance shows "Unlimited" during the open beta, free-tier gauge with progress bar, and this site's own optimization total linking to Stats — plus a "current defaults" strip (output format, level, EXIF, backups, bulk speed) whose chips jump to the tab where each setting lives
- First-run onboarding: with no API key the General tab shows a three-step guide (get a key, upload as usual, bulk-optimize the library) and a reversibility note
- Redesigned Stats tab: savings hero with a before/after bar, tiles (share of the Media Library, average saving per image, backup folder), a Biggest wins top-5 list from the plugin's own size meta, the leftover-backup notice as a warning card, and an empty state that points to the Bulk tab
- Redesigned Upload tab: master auto-convert toggle with a pipeline strip (Upload → Convert → Back up → Thumbnails), settings grouped into Conversion / Size limits / Skip & exclude / After conversion, segmented controls for output format and level, toggle switches, a file-size range row, and clickable exclusion-pattern examples; turning auto-convert off dims the sections
- Redesigned Backup tab: master toggle with a lifecycle strip (Original saved → backup folder → Restorable → Cleaned up after N days), live storage tiles, retention presets (7/30/90 days, 1 year, Forever), a restore guide, and a red warning card while backups are off — backups stay on by default
- Redesigned Tester tab: verdict hero (all-green "ready for bulk optimization" or issue counts), a needs-attention block that lifts warnings and criticals above the sections with copyable fix commands (e.g. the InnoDB conversion), and section cards whose headers show each group's worst status
- Redesigned Log tab: a control bar (logging toggle + clear), count-badged status filter chips with a filename search, feed-style rows (sizes and saving for conversions, red errors, skip reasons), client-side filtering and pagination without reloads, and an empty state
- Admin UI uses icons (Dashicons/SVG) everywhere — no emoji

## [1.5.0] - 2026-08-17

### Added
- Stats tab: optimized image count, total storage saved with ratio, LW Img backup folder size, and detection of leftover backup folders from other optimizers (e.g. a previously installed ShortPixel) with size and file count — cached for an hour with a refresh button
- Redesigned Bulk tab: progress dashboard with a segmented bar (optimized/skipped/failed composition), semantic stat tiles, elapsed/speed/ETA/saved-so-far row, a live "Now processing" line, a recent-activity feed with result chips, skip-reason chips, count-aware action buttons, and a summary banner when a run finishes
- Skip-reason breakdown on the Bulk tab and in `wp lw-img status` (e.g. "file missing" for ghost attachment records)
- `wp lw-img status` also reports storage saved and backup folder sizes
- Batched content URL rewrite during bulk runs: rewrite pairs of many images are applied in one pass, so a batch costs the same table scans as a single image did before (on large databases this was the dominant per-image cost)
- Parallel-safe queue claiming (MySQL advisory lock + claim meta with expiry): several `wp lw-img optimize --all` workers, the cron worker, and poll assists can drain the same queue without double-processing — running multiple CLI workers in parallel is now the fastest path for huge libraries
- CLI optimize progress is mirrored into an active background job, so the Bulk tab dashboard stays live while CLI workers run
- Processing speed setting (gentle / normal / fast) on the Bulk tab and as `wp lw-img optimize --speed=...` — controls batch size, pause between images, and cron tick spacing
- CPU load guard: long-running workers back off in 5-second steps while the server's 1-minute load average exceeds the profile's share of the CPU cores, so bulk runs cannot starve the site
- Quota halt: when the API reports the balance is exhausted (402 / insufficient_balance), the run stops immediately instead of stamping every remaining image as failed — pending images stay queued and resume after a top-up
- Tester tab: environment checks with status pills — database engine per core table (MyISAM/Aria tables get a conversion hint: with table-level locking a bulk run can freeze the whole site), PHP version and memory, cURL, Imagick/GD with WebP/AVIF thumbnail support, uploads/backup writability, free disk space, WP-Cron mode and loopback reachability, HelloImg API reachability, and active competitor optimizers; cached for 10 minutes with a re-run button

### Fixed
- On hosts with `DISABLE_WP_CRON` and a system-cron runner the background worker now uses a much larger per-tick budget under WP-CLI (20 minutes instead of 15 seconds, with in-process cache hygiene to keep memory flat), so runs no longer crawl in short bursts between cron passes
- JSON-escaped URLs in post_content (e.g. Gutenberg block attributes) are now rewritten too, not only in page-builder meta
- HTTP 429 / rate-limit responses are classified as transient failures, so they are retried automatically instead of being stamped permanent
- A lost bulk tick is automatically re-scheduled while a run is active (self-heal on init)
- While the Bulk tab is open, the status poll itself processes a short burst when the run has stalled — runs keep moving even on hosts whose cron loopback request fails

## [1.4.0] - 2026-08-17

### Added
- Slow-job handling: when the API returns 408 with a poll URL, the job is polled for a bounded time instead of failing — slow optimizations complete instead of erroring
- Transient/permanent failure classification (based on the documented HelloImg error codes): network errors, timeouts, and 5xx responses are marked transient
- Automatic retry pass: at the end of a background bulk run, transiently-failed images are re-queued once automatically; permanent failures still wait for an explicit "Retry failed"
- Lossless optimization level (pixel-perfect) in settings, re-optimize actions, and CLI
- Request timeout setting on the General tab (5–120 s)

## [1.3.0] - 2026-08-17

### Added
- Content URL rewrite now covers every meta table (post, comment, term, user) and options too — the same serialization-aware replace, transients skipped
- Old-URL 301 redirect: requests for a converted image's old URL (external links, sent newsletters, search engines) are permanently redirected to the new file instead of 404 — sub-size URLs are matched by width; enabled by default, can be turned off in the Upload tab

## [1.2.0] - 2026-08-16

### Added
- Respect other optimizers' work: images already optimized by ShortPixel, TinyPNG (Tinify), or Imagify (detected via their own postmeta, verified against each plugin's source) are skipped by bulk and on-demand optimization, and the Media Library shows which plugin manages them
- Competitor warning: when another image optimizer is active (ShortPixel, TinyPNG, Imagify, Smush, EWWW), a dismissible admin notice suggests deactivating one — warning only, nothing is blocked; the notice returns if the set of active optimizers changes
- `lw_img_competitor_plugins` filter to extend the competitor list

## [1.1.0] - 2026-08-16

### Added
- Original image backup: before an upload is replaced with the optimized version, the original is copied to `wp-content/uploads/lw-img-backups/` (enabled by default)
- Restore original: "Restore original" row action in the Media Library — moves the original back, removes the optimized files, and regenerates thumbnails
- Backup retention: daily cleanup task deletes backups older than the configured number of days (default 30; 0 = keep forever); backups are also removed when their attachment is deleted
- Bulk optimize built for large libraries: background WP-Cron worker (runs with the browser closed), per-attempt status meta making runs resumable, persistent job record with live progress, Retry failed / Re-scan skipped re-queue actions
- Content URL rewrite on bulk convert and restore: references in post content and page-builder data (postmeta, serialization-aware, JSON-escaped variants included) are updated to the new file URLs
- WP-CLI commands: `wp lw-img status`, `wp lw-img optimize [<id>...|--all] [--limit] [--dry-run]`, `wp lw-img restore <id>...`, `wp lw-img requeue [--failed] [--skipped]`
- Media Library integration: "LW Img" savings column, "Optimize now" row action, attachment-screen info box (savings, level, EXIF, date, thumbnail count), Compare page (backup vs optimized), Re-optimize from backup at another level
- Min file size exclusion (skip tiny images)
- Exclusion patterns: wildcard filename/path rules that keep matching uploads unconverted
- Output format setting: convert to WebP (default) or AVIF
- Resize on upload/bulk: optional max width/height (proportional downscale, never upscales)
- Animated GIFs are now converted to animated WebP (frames and timing preserved); the skip option remains available
- Size guard: if the converted file would not be smaller than the original, the original is kept
- Account panel is labelled "Preview data" while HelloImg billing returns placeholder figures
- Backup and Bulk settings tabs
- `lw_img_restored` action and `restored` event log status

## [1.0.0] - 2026-08-16

### Added
- Initial release
- Auto-convert non-WebP uploads to WebP via the HelloImg API
- Settings page under the LW Plugins menu (API key, optimization level, EXIF, skip rules)
- Connection test against HelloImg `/v1/account` endpoint
- Graceful fallback when the API is unreachable, the key is invalid, or the balance is exhausted
- Upload event log (last 200 events) with pagination and clear action
- Unit test suite (PHPUnit + Brain Monkey), PHPStan level 5, PHPCS (WPCS) — all wired into CI
