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

namespace mod_slides;

use stdClass;
use mod_slides_mod_form;

/**
 * Helper class.
 *
 * @package    mod_slides
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class helper {
    /**
     * Returns the given slides class instance object.
     *
     * @param mixed $slidetype
     * @param int|null $cmid
     * @param mixed $exist
     * @return \slides
     * @package    mod_slides
     * @copyright  2026 LMS-Labs
     * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
     */
    public static function get_slide($slidetype, $cmid = null, $exist = MUST_EXIST) {
        global $DB;

        if (is_number($slidetype)) {
            $slidetype = $DB->get_field('slides_type', 'shortname', ['id' => $slidetype]);
        }

        $slideclass = self::get_slideclass($slidetype);
        if (class_exists($slideclass) && is_subclass_of($slideclass, "mod_slides\slidetype")) {
            return new $slideclass($cmid, []);
        } else if ($exist == MUST_EXIST) {
            throw new \moodle_exception('slidenotfound', 'mod_slides');
        }

        return false;
    }

    /**
     * Get the course and Slides course module of a checked module context.
     *
     * Callbacks take the activity from the context the fragment API has already
     * validated, never from an id sent by the browser.
     *
     * @param \context $context
     * @return array [$course, $cm]
     */
    public static function get_cm_from_context($context): array {
        if (!$context instanceof \context_module) {
            throw new \moodle_exception('invalidcoursemodule', 'mod_slides');
        }
        return get_course_and_cm_from_cmid($context->instanceid, 'slides');
    }

    /**
     * Return a slide record only when it belongs to the given Slides activity.
     *
     * @param int $slideinstanceid Slide id (slides_slide.id).
     * @param int $slidesid Slides activity instance id.
     * @return stdClass The slide record.
     */
    public static function require_slide_in_activity(int $slideinstanceid, int $slidesid): stdClass {
        global $DB;

        $slide = $DB->get_record('slides_slide', ['id' => $slideinstanceid, 'slidesid' => $slidesid]);
        if (!$slide) {
            throw new \moodle_exception('slidenotinactivity', 'mod_slides');
        }
        return $slide;
    }

    /**
     * Get list of available slides for the modal to insert.
     *
     * @param int $cmid course module id.
     * @return string HTML of the slides list.
     */
    public static function get_slides_list(int $cmid) {

        $plugins = \core_plugin_manager::instance()->get_installed_plugins('slidetype');

        global $OUTPUT;

        $types = [];
        foreach ($plugins as $plugin => $version) {
            $slideobj = self::get_slide($plugin, $cmid, IGNORE_MISSING);

            if (empty($slideobj)) {
                continue;
            }

            if (!$slideobj->supports_multiple_instance()) {
                continue;
            }

            $info = $slideobj::info();
            $types[$slideobj::LISTORDER] = [
                'shortname' => $info->shortname,
                'name' => $info->name,
                'icon' => $info->icon,
                'description' => $info->description,
            ];
        }

        ksort($types); // Sort by the weight of plugin.

        return $OUTPUT->render_from_template('mod_slides/slidetypes_list', ['types' => array_values($types)]);
    }

    /**
     * Get the slide type class namespace.
     *
     * @param string $slidetype
     * @return string
     */
    public static function get_slideclass(string $slidetype) {

        return '\slidetype_' . $slidetype . '\slide';
    }

    /**
     * Is slides completed.
     *
     * @param int $slidesid
     * @param int $userid
     * @return mixed
     */
    public static function is_slides_completed(int $slidesid, int $userid = 0) {
        global $DB, $USER;

        if ($completion = $DB->get_record('slides_completion', ['slidesid' => $slidesid, 'userid' => $userid ?: $USER->id])) {
            return $completion->completion ? true : false;
        }

        return false;
    }

    /**
     * Update slides completion.
     *
     * @param int $slidesid
     * @param int $userid
     * @return mixed
     */
    public static function update_slides_completion(int $slidesid, int $userid = 0) {
        global $DB, $USER;

        // Try to fetch the existing record in the 'completion' table for the user and course.
        $completion = $DB->get_record(
            'slides_completion',
            ['slidesid' => $slidesid, 'userid' => $userid ?: $USER->id],
            '*',
            IGNORE_MULTIPLE,
        );

        // If the record exists, increment the 'tabviewed' field.
        $sql = 'SELECT count(*)
                FROM {slides_slide_completion}
                WHERE userid = :userid AND completion=:completion AND slideinstanceid IN (
                    SELECT id FROM {slides_slide} WHERE slidesid = :slidesid
                )';

        $slideviewed = $DB->count_records_sql($sql, ['slidesid' => $slidesid, 'userid' => $userid ?: $USER->id, 'completion' => 1]);
        $slidecount = $DB->count_records('slides_slide', ['slidesid' => $slidesid, 'status' => slideinstance::STATUS_ENABLE]);

        if ($completion) {
            $completion->slideviewed = $slideviewed;
            $completion->slidecount = $slidecount;
            $completion->completion = $slideviewed >= $slidecount;

            $completion->timemodified = time(); // Update the timestamp.
            $DB->update_record('slides_completion', $completion); // Update the record.

            $completionid = $completion->id;
        } else {
            // If no record exists, insert a new record into the 'completion' table.
            $completion = new stdClass();
            $completion->slidesid = $slidesid;
            $completion->userid = $userid ?: $USER->id;
            $completion->timecreated = time();
            $completion->slideviewed = $slideviewed;
            $completion->slidecount = $slidecount;
            $completion->completion = $slideviewed >= $slidecount;
            $completionid = $DB->insert_record('slides_completion', $completion); // Insert the completion.
        }
    }

    /**
     * Get slides slide list.
     *
     * @param mixed $slidesid
     * @return array
     */
    public static function get_slides_slide_list($slidesid): array {
        global $DB, $PAGE;

        $jsdata = [];

        // Get all the slide created for this slides module, ordered by sortorder
        // so get_next_slide() walks them in display order, not DB insertion order.
        // Without this, slides added/reordered after initial creation have higher
        // DB ids and appear at the end of the array — causing the "jumps to last
        // slide" bug where e.g. slide 7's next is slide 19 instead of slide 8.
        $slideinstances = $DB->get_records(
            'slides_slide',
            ['slidesid' => $slidesid, 'status' => slideinstance::STATUS_ENABLE],
            'sortorder ASC',
        );

        if (empty($slideinstances)) {
            return [];
        }

        return $slideinstances;
    }

    /**
     * Get next slide.
     *
     * @param int $slideinstanceid
     * @return mixed
     */
    public static function get_next_slide(int $slideinstanceid) {
        global $DB;

        $slidesid = $DB->get_field('slides_slide', 'slidesid', ['id' => $slideinstanceid]);

        if (!$slidesid) {
            return false;
        }

        $listofslide = self::get_slides_slide_list($slidesid);

        while ($current = current($listofslide)) {
            $next = next($listofslide);
            if ($current->id == $slideinstanceid) {
                break;
            }
        }

        return $next ?? [];
    }


    /**
     * Get slide from instance.
     *
     * @param int $slideinstanceid
     * @param int $cmid
     * @return mixed
     */
    public static function get_slide_from_instance(int $slideinstanceid, int $cmid) {
        global $DB;

        $slidetype = $DB->get_field('slides_slide', 'slidetype', ['id' => $slideinstanceid]);

        if (!$slidetype) {
            return false;
        }

        $slide = self::get_slide($slidetype, $cmid);

        return $slide;
    }

    /**
     * Backup include files.
     *
     * @param mixed $pluginfile
     * @param mixed $pluginname
     * @return mixed
     */
    public static function backup_include_files($pluginfile, $pluginname) {
        global $DB;

        // Merge sub slides area files.
        $areas = \mod_slides\slide_editor::get_slides_areafiles();
        $list = $areas[$pluginname] ?? [];
        foreach ($list as $filearea) {
            $pluginfile->annotate_files('mod_slides', $filearea, null);
        }
    }

    /**
     * Backup get relatedfiles.
     *
     * @param mixed $pluginname
     * @return mixed
     */
    public static function backup_get_relatedfiles($pluginname) {
        $areas = \mod_slides\slide_editor::get_slides_areafiles();
        return $areas[$pluginname] ?? [];
    }

    /**
     * Return every mod_slides filearea that actually holds files in this activity's
     * module context. This is used by the backup step to annotate all slide media
     * (poster images, per-slide-type areas, and the dynamic "listen audio" areas
     * whose names include a content-item index) so nothing is lost on backup.
     *
     * @param int $activityid The slides activity instance id (slides.id).
     * @return string[] Distinct filearea names.
     */
    public static function backup_include_slides_areafiles($activityid) {
        global $DB;

        $cm = get_coursemodule_from_instance('slides', $activityid, 0, false, IGNORE_MISSING);
        if ($cm) {
            $context = \context_module::instance($cm->id);
            $areas = $DB->get_fieldset_select(
                'files',
                'DISTINCT filearea',
                'contextid = :ctx AND component = :comp',
                ['ctx' => $context->id, 'comp' => 'mod_slides']
            );
            if (!empty($areas)) {
                return array_values(array_unique($areas));
            }
        }

        // Fallback: the static per-slide-type area list declared by the subplugins.
        $all = [];
        foreach (\mod_slides\slide_editor::get_slides_areafiles() as $list) {
            $all = array_merge($all, (array) $list);
        }
        return array_values(array_unique($all));
    }

    /**
     * Clear a user's completion for a slides activity so they always get the fresh,
     * interactive version of every slide type (matching drag-drop, flip cards, etc.).
     * Used for teachers/site admins previewing an activity so they can trial it and
     * are never locked into a pre-completed state.
     *
     * @param int $slidesid The slides activity instance id (slides.id).
     * @param int $userid
     * @return void
     */
    public static function reset_user_slides_completion(int $slidesid, int $userid) {
        global $DB;

        // Overall activity completion for this user.
        $DB->delete_records('slides_completion', ['slidesid' => $slidesid, 'userid' => $userid]);

        // Per-slide completion for every slide in this activity.
        $slideids = $DB->get_fieldset_select('slides_slide', 'id', 'slidesid = :sid', ['sid' => $slidesid]);
        if (!empty($slideids)) {
            [$insql, $inparams] = $DB->get_in_or_equal($slideids, SQL_PARAMS_NAMED);
            $inparams['userid'] = $userid;
            $DB->delete_records_select(
                'slides_slide_completion',
                "slideinstanceid $insql AND userid = :userid",
                $inparams
            );
        }
    }

    /**
     * The dynamic per-content "listen audio" fileareas. These are already covered by
     * backup_include_slides_areafiles() (which reads every mod_slides filearea present
     * in the context), so this returns an empty list — kept for API compatibility with
     * the backup step, which merges the two results.
     *
     * @param int $activityid The slides activity instance id (slides.id).
     * @return array List of objects each exposing a ->filearea property.
     */
    public static function backup_include_listenaudio($activityid) {
        return [];
    }
}
