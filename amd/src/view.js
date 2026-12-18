// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Slide view page behaviour: first slide, pausing videos on slide change, fullscreen.
 *
 * @module     mod_slides/view
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import $ from 'jquery';

let initialised = false;

/**
 * Set up the slide view page.
 */
export const init = () => {
    if (initialised) {
        return;
    }
    initialised = true;

    setTimeout(() => document.body.classList.remove("nctslidesview-onloading"), 1000);

    // Make the first slide as active.
    if (document.querySelector('.nct-slides-carousel .slide-item') !== null) {
        document.querySelector('.nct-slides-carousel .slide-item').classList.add('active');
        var firstDot = document.querySelector('.slides-pagination-dots .slides-dot');
        if (firstDot !== null) {
            firstDot.classList.add('current');
        }
    }

    // Auto-pause any playing video ONLY once a slide change has actually COMPLETED (the
    // `slid.bs.carousel` event), so a video the learner has navigated away from stops. We do
    // NOT pause on the pre-transition `slide.bs.carousel` event or on raw nav-control clicks:
    // those fire even when the navigation is vetoed by the force-watch gate, which would pause
    // the current video without moving — and it would then appear "stuck" (paused, not
    // advancing). Pausing strictly on `slid` means a vetoed click leaves the video playing.
    (() => {
        var $c = $('#nct-slides-carousel');
        if (!$c.length) {
            return;
        }
        var carousel = $c[0];
        /**
         * Pause every video and embedded player in the carousel.
         */
        function pauseAllVideos() {
            // Video.js players (this is what actually controls the YouTube tech).
            try {
                if (window.videojs && window.videojs.getAllPlayers) {
                    window.videojs.getAllPlayers().forEach(function(p) {
                        try {
                            p.pause();
                        } catch (e) {
                            // Ignore players that cannot pause.
                        }
                    });
                }
            } catch (e) {
                // Ignore: Video.js is optional.
            }
            carousel.querySelectorAll('video').forEach(function(v) {
                try {
                    v.pause();
                } catch (e) {
                    // Ignore videos that cannot pause.
                }
            });
            carousel.querySelectorAll('iframe').forEach(function(f) {
                if (/youtube|vimeo/i.test(f.src || '')) {
                    try {
                        f.contentWindow.postMessage('{"event":"command","func":"pauseVideo","args":""}', '*');
                        f.contentWindow.postMessage('{"method":"pause"}', '*'); // Vimeo.
                    } catch (e) {
                        // Ignore cross-origin frames that refuse the message.
                    }
                }
            });
        }
        $c.on('slid.bs.carousel', pauseAllVideos);
    })();

    // Fullscreen toggle: expand the whole player to fill the screen. Content is grown
    // by layout (the same %-based slide inside a bigger stage), so proportions are kept
    // and drag-drop coordinates stay correct (no CSS transform scaling).
    (() => {
        var view = document.getElementById('mod-nct-slides');
        if (!view) {
            return;
        }
        var btn = view.querySelector('.slides-fullscreen-toggle');
        if (!btn) {
            return;
        }

        var requestFs = view.requestFullscreen || view.webkitRequestFullscreen || view.msRequestFullscreen;
        var exitFs = document.exitFullscreen || document.webkitExitFullscreen || document.msExitFullscreen;

        /**
         * Element currently shown fullscreen.
         *
         * @returns {Element|null}
         */
        function fsElement() {
            return document.fullscreenElement || document.webkitFullscreenElement || document.msFullscreenElement;
        }
        /**
         * Update the fullscreen class and icon.
         */
        function sync() {
            var active = fsElement() === view || view.classList.contains('slides-fullscreen-fallback');
            view.classList.toggle('slides-fullscreen', !!active);
            var icon = btn.querySelector('i');
            if (icon) {
                icon.className = active ? 'fa fa-compress' : 'fa fa-expand';
            }
        }

        btn.addEventListener('click', function() {
            var active = fsElement() === view || view.classList.contains('slides-fullscreen-fallback');
            if (!active) {
                if (requestFs) {
                    try {
                        var p = requestFs.call(view);
                        if (p && p.catch) {
                            p.catch(function() {
                                view.classList.add('slides-fullscreen-fallback');
                                sync();
                            });
                        }
                    } catch (e) {
                        view.classList.add('slides-fullscreen-fallback');
                    }
                } else {
                    // No native fullscreen (older/iOS Safari): fixed-position fallback.
                    view.classList.add('slides-fullscreen-fallback');
                }
            } else {
                if (fsElement() === view && exitFs) {
                    exitFs.call(document);
                }
                view.classList.remove('slides-fullscreen-fallback');
            }
            sync();
        });

        // Exit the fallback with the Escape key (native fullscreen handles Esc itself).
        document.addEventListener('keydown', function(e) {
            if ((e.key === 'Escape' || e.keyCode === 27) && view.classList.contains('slides-fullscreen-fallback')) {
                view.classList.remove('slides-fullscreen-fallback');
                sync();
            }
        });

        document.addEventListener('fullscreenchange', sync);
        document.addEventListener('webkitfullscreenchange', sync);
        document.addEventListener('msfullscreenchange', sync);
    })();
};
