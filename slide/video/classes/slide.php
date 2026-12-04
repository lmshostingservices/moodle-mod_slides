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

namespace slidetype_video;

use mod_slides\slideinstance as Mod_slidesSlideinstance;

/**
 * Slide.
 * @package    slidetype_video
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class slide extends \mod_slides\slidetype {
    /** Shortname. */
    public const SHORTNAME = 'video';

    /** Listorder. */
    public const LISTORDER = 3;

    /**
     * Undocumented function
     *
     * @return string
     */
    public static function slide_shortname(): string {
        return self::SHORTNAME;
    }

    /**
     * Slide description.
     *
     * @return string
     */
    public static function slide_description(): string {
        return get_string('slidedescription', 'slidetype_video');
    }

    /**
     * Slide name.
     *
     * @return string
     */
    public static function slide_name(): string {
        return get_string('pluginname', 'slidetype_video');
    }

    /**
     * Slide icon.
     *
     * @return string
     */
    public static function slide_icon(): string {
        global $OUTPUT;

        return $OUTPUT->image_icon('monologo', get_string('pluginname', 'slidetype_video'), 'slidetype_video', ['class' => 'icon']);
    }

    /**
     * Slide fileareas list.
     *
     * @return array
     */
    public static function slide_fileareas_list(): array {
        return ['posterimage'];
    }


    /**
     * Backup files.
     *
     * @return array
     */
    public static function backup_files(): array {
        $list = ['posterimage', 'video_listenaudio_1'];
        return $list;
    }

    /**
     * Is user completed.
     *
     * @param int $userid
     * @param int $instanceid
     * @return bool
     */
    public function is_user_completed(int $userid, int $instanceid): bool {
        return false;
    }

    /**
     * This slide doesn't supports the custom table.
     *
     * @return bool
     */
    protected function supports_custom_table(): bool {
        return false;
    }

    /**
     * Supports autoresize.
     *
     * @return bool
     */
    public function supports_autoresize(): bool {
        return false;
    }


    /**
     * Includes custom js module.
     *
     * @return string
     */
    public function includes_custom_jsmodule(): string {
        return 'slidetype_video/slide';
    }

    /**
     * Slide form
     *
     * @param mixed $url
     * @param mixed $customdata
     * @return void
     */
    public function slide_form($url, $customdata) {
        $slideform = new \slidetype_video\slideform($url, $customdata);
        return $slideform;
    }


    /**
     * Export for template.
     *
     * @param mixed $output
     * @return array
     */
    public function export_for_template($output): array {
        return [];
    }
}
