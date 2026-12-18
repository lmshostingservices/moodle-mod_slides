# Slides (mod_slides)

An interactive, slide-based activity module for Moodle. Build rich learning
sequences from a set of built-in slide types — introduction, image & text,
image poster, flip card, matching, video and summary — each delivered as a
subplugin of type `slidetype`.

## Requirements
- Moodle 4.0 to 5.3 (`$plugin->requires = 2022041900`, `$plugin->supported = [400, 503]`).
  Tested on Moodle 4.5, 5.2 and 5.3.
- PHP as required by your Moodle version.
- Optional: **ffmpeg** on the server, only for splitting a slide's narration audio into
  parts by silence. Set its full path in *Site administration → Plugins → Activity
  modules → Slides → FFmpeg path*. Without ffmpeg everything else works and audio
  can still be split by custom times.

## Outside services and data
- No LMS Labs account, licence key or unlock is needed. The plugin makes no calls to
  lms-labs.com.
- **Google Fonts**: if a teacher picks a Google font for a slide, the learner's
  browser loads that font from `fonts.googleapis.com` / `fonts.gstatic.com`, which
  sends Google the learner's IP address and browser details. This is declared in the
  privacy provider. Slides without a Google font make no outside request.
- The list of Google font names in the slide settings form ships with the plugin
  (`fonts/googlefonts.json`); building the form makes no outside request.
- Learner progress (which slides and items were viewed) is stored in Moodle and can be
  exported and deleted with Moodle's privacy tools.

## Installation
1. Copy the `slides` folder into your Moodle `mod/` directory (so it lives at
   `mod/slides`), or install the ZIP via *Site administration → Plugins →
   Install plugins*.
2. Visit *Site administration → Notifications* and complete the upgrade to
   register the module and its seven `slidetype_*` subplugins.

## Capabilities
- `mod/slides:view`: open the activity and its files.
- `mod/slides:viewslideeditor`: add, edit, order, hide and delete slides.

## Subplugins
Slide types live under `mod/slides/slide/<type>` and are declared in
`db/subplugins.json` as plugin type `slidetype`.

## License
GNU GPL v3 or later — see `LICENSE`.
