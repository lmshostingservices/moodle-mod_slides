# Changelog — mod_slides

All notable changes to the Slides activity module. Versions use Moodle's
10-digit `YYYYMMDDXX` format.

## 2026121800 (v1.7.0) - 2026-12-18

Fixes from the Moodle Marketplace review (MMRT-382). Nothing to do after upgrading.

### Security
- A teacher could hide, delete or reorder slides of another course by sending their own activity with another course's slide ids. The slide editor now takes the activity from the checked page context and refuses any slide that does not belong to it.
- Anyone signed in could download the images and media of any Slides activity, also hidden ones. Files are now served only to users who can open that activity (course login plus mod/slides:view).
- Saving text size and learner progress now checks that the slide belongs to the activity, and progress is only recorded for visible slides. Opening or duplicating a slide of another activity through the slide form is refused.
- The slide types list, next slide and auto split callbacks now check the activity capability too.

### Fixed
- The slide view page raised "$ is not a function" on Boost, so the fullscreen button did nothing and videos kept playing after a slide change. The page script is now an AMD module (mod_slides/view).
- Error messages showed placeholders: added the missing strings (cmidmissing, slidetypeinstancenofound, invalideslideparentorslidetype, slideinstancenotcreated, invaildrecord, invaildslide, slidenotfound, slidenotdeleted).

### Changed
- The slide count selects in the flip, matching and summary forms use an AMD module (mod_slides/countselect) instead of inline JavaScript.
- The "Add slide" list, the image poster image and the video block are rendered from Mustache templates.
- Hard-coded text moved to language strings ("Slide to auto split", the matching hint, image alt text).
- The Google font names list ships with the plugin (fonts/googlefonts.json). Building the slide form no longer downloads it from raw.githubusercontent.com.
- The ffmpeg program path (an admin executable setting) is passed through escapeshellarg() where the command is built.
- Moodle boilerplate headers on all JavaScript sources. README lists requirements, ffmpeg and Google Fonts.
- All slide types carry release 1.7.0.

## 2026120900 (v1.6.18) - 2026-12-09

### Fixed
- Privacy: learner progress (per activity and per slide) is now declared, exported and deleted through Moodle's privacy tools. Before, the plugin wrongly said it stored no personal data. Google Fonts loading for teacher-chosen fonts is declared as an outside service.
- Each slide type now has its own privacy declaration (they store slide content only).
- Removed two unused templates that referred to a different plugin (mod_ncttabs).

## 2026120702 (v1.6.17) - 2026-12-07

- Store release of the 1.6.16 fixes. 1.6.16 was tagged on GitHub but never reached the lms-labs.com store, so it is released again under a new number with no code change. Nothing to do after upgrading.

## 2026120701 (v1.6.16) - 2026-12-07

- Fixed: on Moodle 5.2 and 5.3 the "Add slide" button in the slide editor did nothing, because the
  editor used a Moodle JavaScript module (core/modal_factory) that Moodle 5.2 removed. It now uses
  core/modal, and only falls back to the old module on Moodle 4.0 to 4.2.
- Fixed: on some sites (seen on Moodle 4.5) "Add slide" failed with a JavaScript error because the
  editor read the activity id before the page had provided it. It now uses the id the page passes in.
- Supported Moodle versions now include 5.3. Nothing for site administrators to do.

## 2026120700 (v1.6.15) - 2026-12-07

- Fixed: lms-labs.com refused to serve the 1.6.14 download (HTTP 409), so Moodle sites could not
  upgrade. The slide types inside the plugin still carried the 1.6.13 release label; they now
  carry 1.6.15. No change to how the activity works.

## 2026112400 (v1.6.14) - 2026-11-24
- Fixed: adding or editing the activity failed on Moodle 4.0 to 4.2 with "Call to undefined method ... get_suffix()". The completion settings now use the 4.3+ field suffix only where Moodle has it.
- Fixed: Moodle 5.x showed "No subplugintypes defined ... Falling back to deprecated plugintypes value" (MDL-83705) on every upgrade, cron run and CLI command. db/subplugins.json now declares subplugintypes, and keeps plugintypes for Moodle 4.x.
- Added a test data generator, so the activity can be created by Moodle's automated tests and by demo and course-building tools. Tests cover creating, listing, deleting, backing up and restoring the activity.

## 2026110100 (v1.6.13) - 2026-11-01 — Performance + metadata
- PERFORMANCE: settings.php ran `ffmpeg -version` via shell_exec every time
  Moodle built the admin tree (most page loads for site admins, plus admin
  search), adding ~30–100 ms per affected request. Settings are now only built
  when `$ADMIN->fulltree` is set (the settings page, admin search, upgrade).
- `autohelper::is_ffmpeg_installed()` memoises per request and caches the result
  for one hour in a new application cache (`mod_slides/ffmpegcheck`), keyed by
  the configured path, so changing the path re-checks immediately. The slide
  editor form, which also calls it, loads faster as a result.
- The FFmpeg probe now fails safe (reports "not installed") on servers where
  `shell_exec` is disabled, instead of raising errors.
- Removed an unused `require_once resourcelib.php` from settings.php.
- METADATA: all seven `slidetype_*` subplugins now share the parent's version
  (2026110100) and declare `release`, `requires` (Moodle 4.0+), `maturity` and a
  dependency on `mod_slides`. Previously they carried mixed versions
  (2026081205 / 2026081336 / 2026081337 / 2026081338) and no release string.
  Corrected `@package` tags in the subplugin version files.
- Upgrade: run Site administration → Notifications to register the new cache.
  No schema or content changes.

## 2026081338 (v1.6.12) - 2026-08-14 — Video force-watch nav gate
- When a video slide requires watching (teacher's minimum-time or full-video
  setting), the forward controls — Next arrow, Finish button and pagination
  dots — are now disabled until the requirement is met. Previous stays enabled.
  The gate clears automatically once the requirement is satisfied and follows
  the correct slide as the learner moves back and forth.
- Replaces the earlier pause-on-next behaviour, which paused the video without
  advancing. Pausing now only fires on a completed slide change.
- Navigation rewritten to use event delegation with a busy guard and safety-net
  timeout so a transition can never get stuck.
- slidetype_video bumped to 2026081338.

## 2026081337 (v1.6.11) - 2026-08-14 — Consistent slide height
- Image poster slides are capped to the same frame height as other slide types,
  with contain-scaling and centring, so large or tall images no longer stretch
  the slide and cause a size jump when clicking Next.
- Flip cards fit the consistent-height frame: the grid takes its natural height
  and is centred, with equal-height cards per row (previously rows stretched).
- Flip stacking fix: a flipping card is lifted above its neighbours so a
  top-row card no longer "disappears" behind the next row when flipped.
- slidetype_flip bumped to 2026081337.

## 2026081217 – 2026081336 (v1.5.1 – v1.6.10) - 2026-08-13 → 2026-08-14
Per-release notes were not recorded for this range. The changes below are
reconstructed from the shipped code and are listed by feature, not by release.
- Fullscreen player: a toggle expands the whole player to fill the screen.
  Content grows by layout (not transform scaling) so drag-drop hit-testing stays
  accurate.
- One consistent player height for every slide type (video, flip, matching,
  "Activity Finished"). Short slides centre vertically; tall slides scroll
  inside the frame instead of stretching it.
- Flat look: removed the nested grey player box and per-slide card backgrounds
  so content sits cleanly on the page. Functional elements keep their styling.
- Matching v2: two-column layout (question card + equal-size drop rectangle),
  shuffled answers that fly in one at a time, drag AND tap-and-tap matching,
  and drag-over recolours the same rectangle. Accents follow the theme's
  primary colour.
- Matching in fullscreen: rows, boxes and text scale to the viewport.
- Video: the Video.js hover scrim now fades out in 0.2s instead of ~1s.
- Teacher preview runs the full progressive-reveal flow.
- slidetype_matching bumped to 2026081336.

## 2026081216 (v1.5.0) - 2026-08-13 — Premium design + delight pass
- Full visual makeover to a world-class e-learning look: a cohesive design-token
  system (elevated cards, soft gradients, layered shadows, rounded corners, smooth
  hover/motion) applied across the stage, nav arrows, pagination, and every slide
  type's content boxes.
- Flip cards rebuilt as real 3D flip cards with shaded front/back faces, hover lift,
  and a "tap to flip" hint.
- Matching drag activity redesigned: premium draggable chips (grab cursor, hover
  lift, elevated drag shadow), inviting drop zones that glow on valid hover, and a
  green "placed" state. Now works with TOUCH on mobile/tablet (touch-action:none on
  the chips so a drag doesn't scroll the page).
- Whole activity is mobile-responsive: arrows stay on-canvas, matching columns
  stack, flip cards go full-width, padding/titles scale down.
- Delight: a self-contained sound + confetti engine (mod_slides/effects) — no audio
  files, all synthesized via Web Audio + canvas. Satisfying cues on drag pickup,
  correct/incorrect placement, and card flips; on reaching the FINAL slide, a
  confetti burst plus an ascending "achievement" chime. Respects
  prefers-reduced-motion and degrades silently where audio is unavailable.

## 2026081215 (v1.4.15) - 2026-08-13
- CRITICAL: fixed "e is not a constructor" that stopped the slide AFTER the video
  (and any progressively-revealed slide) from appearing. Two code paths build a
  slide-type instance; the initial one already unwrapped the ES-module default
  export, but `updateNextSlide` (the on-demand loader that reveals the next slide
  once the current one is completed) called `new customSlide(...)` on the module
  namespace instead of its `.default` class, throwing and aborting the reveal.
  It now unwraps the default export exactly like the initial path. (This surfaced
  for teachers too after v1.4.14, because teacher preview now runs the full
  progressive-reveal flow rather than seeing everything pre-completed.)
- Video slides now display immediately instead of behind a "Click to display and
  read text" gate — the click-to-view overlay is dropped for the video slide type,
  so the player shows straight away (learners can still press play if the browser
  blocks autoplay).
- Guarded the video player start against missing elements (no more silent throw if
  a video slide has no player yet).

## 2026081214 (v1.4.14) - 2026-08-13
- Teachers / site admins can now TRIAL activities like a student. Previously anyone
  with editing rights was force-completed (`has_view_option()` returned completed),
  so matching, flip cards and other interactions rendered pre-answered/locked with
  green ticks. Their completion is now reset on each view, so every slide type shows
  its fresh, interactive version. The forced-next navigation is also shown to them
  (was hidden for editors), so their experience matches a student's.
- Fixed the "mod_slides/slide - notfound" error on the Activity Finished screen: the
  load-next-slide fragment tried to render a non-existent slide after the last one;
  it now returns nothing when there is no next slide.
- Backup no longer fatals: implemented the two missing helper methods
  (backup_include_slides_areafiles / backup_include_listenaudio) so backup annotates
  every slide media filearea; restore now re-adds all those areas (previously only
  the intro image survived a restore).
- Data-integrity fixes: corrected a wrong table name (`slides_slides` → `slides_type`)
  in the slide-type lookup; fixed a mis-named completion field and timestamp on the
  per-slide completion insert (`contentcount`/`timecreated` → `contentscount`/
  `timemodified`); and the activity-completion insert now honours an explicit userid.
- Secured the web services: `update_slidecompletion` and `update_fontsize` now
  validate the activity context and capability (and `update_fontsize` no longer
  targets a non-existent column).

## 2026081213 (v1.4.13) - 2026-08-13
- Redesigned the slide pagination dots. The old numbered `<ol><li>` markup used
  Bootstrap-4 carousel-indicator classes that collapsed into one broken oval on
  Bootstrap 5. Replaced with discrete circular step-dots (`<button.slides-dot>`)
  that don't depend on Bootstrap's indicator CSS; the nav highlights the current
  dot and marks reached slides as available.
- Bootstrap-5 colour safety: every `var(--primary)`/`var(--success)` now falls
  back to `var(--bs-primary/…, #hex)` so fills/lines don't vanish on BS5 themes.
- Accessibility: carousel controls use `.visually-hidden` (BS5) + `aria-label`;
  dots carry `aria-label`.
- JS hardening: removed an unused `theme_boost/bootstrap/carousel` import from
  `nctslides` (it was a hard AMD dependency that could fail the whole module on
  some Bootstrap builds), and added the missing `core/notification` import (the
  load-next-slide error handler referenced `Notification` without importing it).
- Security: added `require_capability('mod/slides:viewslideeditor', …)` to the
  delete-slide, toggle-visibility and reorder-slides fragment endpoints, which
  previously performed destructive writes with no editing-capability check.

## 2026081212 (v1.4.12) - 2026-08-13
- Fixed the frozen drag-and-drop on the matching slide type. The build tool was
  double-wrapping `slidetype_matching/ddmatching` (an already-AMD module that
  begins with `//` comments): it emitted `define("slidetype_matching/ddmatching",
  [], function(){ define([...real deps...], factory) })`, so RequireJS threw
  "Mismatched anonymous define() module" and the drag-drop engine never loaded —
  its `init` (called for incomplete questions only) failed, so no drag handlers
  were ever attached and learners could not move the items to complete the
  activity. The build now detects an existing AMD `define()` past line comments
  and emits a single correctly-named module (no Babel wrapping). Verified: the
  module now loads as one named define exporting `init()`. Also corrects
  `mod_slides/slide_editor` (the other already-AMD module) to a named define.

## 2026081211 (v1.4.11) - 2026-08-13
- Replaced the carousel navigation with a self-contained implementation that does
  NOT drive Bootstrap's carousel JS. The previous approach (v1.4.7) called
  Bootstrap's carousel API, but on Bootstrap 5 that API is unreliable on the
  plugin's legacy markup: after one transition the `slid` event often never fires,
  so Bootstrap's `_isSliding` flag sticks and blocks all further navigation (arrows
  dead after one move, no going back) and the incoming slide's content never
  initialises (blank card). The new code performs the slide transition directly and
  always fires slide/slid.bs.carousel, with a guard + safety-net timeout so it can
  never get stuck. Verified live: forward and backward through every slide,
  multi-step indicator jumps, and content rendering on each slide. Fixes: "couldn't
  move to next slide", "move forward once but not back", and "nothing displays in
  the cards after the video".

## 2026081210 (v1.4.10) - 2026-08-13
- Version bump only, to trigger the Moodle DB upgrade past 2026081209. Identical
  code to 2026081206/v1.4.7 below (Bootstrap 5 carousel navigation fix + 10-digit
  upgrade savepoints).

## 2026081209 (v1.4.9) - 2026-08-13
- Version bump only, to upgrade strictly past the current stamp (2026081208).
  Identical code to 2026081206/v1.4.7 below (Bootstrap 5 carousel navigation fix
  + 10-digit upgrade savepoints).

## 2026081208 (v1.4.8) - 2026-08-13
- Version bump only, to clear the LMS Labs auto-promotion check (the pipeline had
  a promoted numeric of 2026081207; a build must be strictly greater). Identical
  code to 2026081206/v1.4.7 below.

## 2026081206 (v1.4.7) - 2026-08-13
- Fixed carousel navigation on Bootstrap 5 Moodle sites. The prev/next controls
  used Bootstrap 4 data-api attributes (`data-slide` / `href`), but modern Moodle
  (4.4+/5.x) ships Bootstrap 5 and registers no carousel click data-api on the
  activity view, so the arrows rendered but never moved the carousel. This left
  learners stuck after the video: the arrows did nothing, the video never
  advanced to the next slide, and the "reach the end" completion rule could never
  be met. The controls are now wired directly in JavaScript, so navigation works
  on both Bootstrap 4 and 5. Event delegation preserves the existing
  forced-listen gating (a control disabled via pointer-events is still ignored).
- Hardened `db/upgrade.php`: converted four legacy 13-digit upgrade savepoints to
  10-digit values below the current version, so upgrading from the 10-digit
  version line no longer risks re-stamping a 13-digit version (which previously
  caused "downgrade not allowed" revert loops). No schema changes.

## 2026081205 (v1.4.6) - 2026-08-12
- Fixed a null-reference crash in the slide event setup: the course-index click
  handler assumed the drawer element always exists. On themes without it,
  `addEventListener` threw and aborted ALL slide handlers, breaking navigation
  arrows, video-end auto-advance, and completion tracking. Now null-guarded.

## 2026081204 (v1.4.5) - 2026-08-12
- Recompiled ALL AMD modules (parent + video/flip/matching subplugins) with one
  consistent build so cross-module imports and class inheritance resolve
  correctly. Fixes `Class extends value #<Object> is not a constructor` when the
  video slide-type extends the base slide class. This completes the JS chain that
  renders the video.

## 2026081203 (v1.4.4) - 2026-08-12
- Fixed slide-type module loading: replaced a native dynamic `import()` (which
  browsers cannot resolve for bare Moodle specifiers like `slidetype_video/slide`)
  with Moodle's `require()` loader. This was the last blocker preventing the
  video slide from rendering.

## 2026081202 (v1.4.3) - 2026-08-12
- Exposed `init` as a named export on the `nctslides` AMD module so Moodle's
  `js_call_amd('mod_slides/nctslides','init')` resolves (fixes
  `amd.init is not a function`, which left the slide on a loading spinner).

## 2026081201 (v1.4.2) — 2026-08-12
- Version bump so Moodle runs a normal plugin upgrade on upload.
- Tightened form-field parameter types to `PARAM_TEXT` on the button-group and matching-answer
  form fields (Moodle marketplace security check).
- Added the missing `cachedef_webfonts` language string.
- Ships the JavaScript fix: `selectors.js` provides named exports (`SELECTORS`,
  `forceListen`) and the AMD build is regenerated, resolving the
  `Cannot read properties of undefined (reading 'root')` error that left Video
  Activity pages stuck with no content.

## 2026081200 (v1.4.1) — 2026-08-12
- Fixed `db/subplugins.json` to use the `plugintypes` key (was `subplugintypes`),
  which on Moodle 4.x/5.x caused the `slidetype` subplugin type to fail to
  register and Video Activity pages to throw `slide video - notfound`.
- Standardised every component to a 10-digit version number (parent and all
  seven `slidetype_*` subplugins now `2026081200`) for Moodle plugin directory
  compliance.
- Fixed a JavaScript import/export mismatch: `selectors.js` now provides named
  exports (`SELECTORS`, `forceListen`) so `slide.js`'s named imports resolve
  (previously `SELECTORS` was `undefined`, breaking slide content rendering).
- Recompiled the AMD JavaScript modules (`slide`, `nctslides`, `selectors`,
  `autosplit`) from source to correct `define()` output.

## 2026081100 (v1.4)
- Video slide type and slide-editor improvements.

## 2026072700 (v1.3)
- Added the `video` slide type and packaging of all built-in slide types.

## 2025051500 (v1.2)
- Slide-type subplugin framework (flip, imagetext, imageposter, introduction,
  matching, summary).

## 2024093012 (v1.1)
- Initial public release of the Slides activity module.
