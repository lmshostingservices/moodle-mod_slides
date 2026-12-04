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
 * @package    mod_slides
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_slides;

/**
 * Slidetype interface interface.
 *
 * @package    mod_slides
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
interface slidetype_interface {
    /**
     * Slide name.
     *
     * @return string
     */
    public static function slide_name(): string;

    /**
     * Slide shortname.
     *
     * @return string
     */
    public static function slide_shortname(): string;

    /**
     * Slide tablename.
     *
     * @return string
     */
    public static function slide_tablename(): string;

    /**
     * Slide description.
     *
     * @return string
     */
    public static function slide_description(): string;

    /**
     * Slide icon.
     *
     * @return string
     */
    public static function slide_icon(): string;

    /**
     * Slide fileareas list.
     *
     * @return array
     */
    public static function slide_fileareas_list(): array;



    /**
     * Is user completed.
     *
     * @param int $userid
     * @param int $instanceid
     * @return bool
     */
    public function is_user_completed(int $userid, int $instanceid): bool;
}
