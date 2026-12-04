<?php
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
 * mod_slides file.
 *
 * @package    slidetype_video
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace slidetype_video;

use html_writer;
use media_videojs_plugin;
use mod_slides\slide_editor;
use moodle_url;
use renderer_base;
use stdClass;

/**
 * Slideinstance class.
 *
 * @package    slidetype_video
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class slideinstance extends \mod_slides\slideinstance {
    /** @var mixed Data. */
    protected $data;

    /** Completion count. */
    public const COMPLETION_COUNT = 1;

    /** Forceend. */
    public const FORCEEND = 1; // Same as audio, not used the audio as listen option.

    /**
     * Get completion content count.
     *
     * @return int
     */
    public function get_completion_content_count(): int {
        return self::COMPLETION_COUNT;
    }

    /**
     * Get data for form.
     *
     * @return stdClass
     */
    public function get_data_for_form(): stdClass {
        return $this->slidedata;
    }

    /**
     * Export for template.
     *
     * @param renderer_base $output
     * @return mixed
     */
    public function export_for_template(renderer_base $output) {
        global $OUTPUT;

        $this->get_data_for_form();

        $data = $this->slidedata;

        [$viewedindex, $completed] = $this->has_view_option();

        if (empty($this->slidedata->additional['videourl'])) {
            $completed = true;
        }

        // User viewed the count of listen content, or completes the slide before or has option to view.
        $viewedindex = $completed ? self::COMPLETION_COUNT : $viewedindex;

        // Image block.
        $videoembed = html_writer::start_div('video-block', ['width' => '100%;']);
        if (!empty($this->slidedata->additional['videourl'])) {
            $controls = ['controls' => 'controls', 'width' => '1800', 'id' => 'video-element-' . $data->id];
            if (!empty($this->slidedata->additional['mute'])) {
                $controls['muted'] = true;
            }

            $videoembed .= html_writer::tag(
                'video',
                html_writer::empty_tag('source', ['src' => $this->slidedata->additional['videourl']]),
                $controls
            );
        }
        $videoembed .= html_writer::end_div();

        $index = 1;
        $content = (object) [
            'contentitemindex' => $index,
            'content' => format_text($videoembed),
            'viewed' => $viewedindex >= $index, // Viewed status of this slide.
            'currentitem' => true,
        ];

        // Inlcudes the listen options related data for the item.
        $this->include_listen_data($content, $index);

        // Format the listen content.
        $this->format_listencontent_data($data, [$content], true, $completed, $viewedindex, $index);

        if (!has_capability('mod/slides:addinstance', $this->context)) {
            $data->hideaudio = true;
        }

        return $data;
    }
}
