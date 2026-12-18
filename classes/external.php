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

use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use mod_slides\completion\custom_completion;
use moodle_exception;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/lib/externallib.php');

/**
 * External class.
 *
 * @package    mod_slides
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class external extends \core_external\external_api {
    /**
     * Update fontsize
     *
     * @return external_function_parameters
     * @package    mod_slides
     * @copyright  2026 LMS-Labs
     * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
     */
    public static function update_fontsize_parameters() {

        return new external_function_parameters([
            'instanceid' => new external_value(PARAM_INT, 'ID of the Slides activity instance', VALUE_REQUIRED),
            'slideinstanceid' => new external_value(PARAM_INT, 'ID of the slide in that activity', VALUE_REQUIRED),
            'contentsize' => new external_value(PARAM_FLOAT, 'Size of the content', VALUE_REQUIRED),
        ]);
    }

    /**
     * Update the font size.
     *
     * @param int $instanceid Slides activity instance id.
     * @param int $slideinstanceid Slide id, must belong to that activity.
     * @param float $contentsize
     *
     * @return bool
     */
    public static function update_fontsize($instanceid, $slideinstanceid, $contentsize) {
        global $DB;

        $params = self::validate_parameters(self::update_fontsize_parameters(), [
            'instanceid' => $instanceid,
            'slideinstanceid' => $slideinstanceid,
            'contentsize' => $contentsize,
        ]);
        $instanceid = $params['instanceid'];
        $slideinstanceid = $params['slideinstanceid'];
        $contentsize = $params['contentsize'];

        if (!$record = $DB->get_record('slides', ['id' => $instanceid])) {
            return false;
        }

        // Validate the caller against this activity's context and capability.
        $cm = get_coursemodule_from_instance('slides', $instanceid, 0, false, MUST_EXIST);
        $context = \context_module::instance($cm->id);
        self::validate_context($context);
        require_capability('mod/slides:view', $context);

        // Only slides of this activity can be changed.
        $slide = helper::require_slide_in_activity($slideinstanceid, $cm->instance);

        if (!$record->autotextsize) {
            return false;
        }

        // The autofontsize column is optional; only write it if the schema has it.
        if (!$DB->get_manager()->field_exists('slides_options', 'autofontsize')) {
            return false;
        }

        return (bool) $DB->set_field(
            'slides_options',
            'autofontsize',
            $contentsize,
            ['slideinstanceid' => (int) $slide->id]
        );
    }

    /**
     * Update fontsize returns.
     *
     * @return mixed
     */
    public static function update_fontsize_returns() {
        return new external_value(PARAM_BOOL, 'Result of the font size update');
    }

    /**
     * Update slidecompletion parameters.
     *
     * @return mixed
     */
    public static function update_slidecompletion_parameters() {
        return new external_function_parameters([
            'cmid' => new external_value(PARAM_INT, 'Course module id'),
            'slideinstanceid' => new external_value(PARAM_INT, 'Slide instance id'),
            'slidetype' => new external_value(PARAM_ALPHA, 'Slide instance id'),
            'listenitem' => new external_value(PARAM_INT, 'Listen content item index'),
        ]);
    }

    /**
     * Update slidecompletion.
     *
     * @param mixed $cmid
     * @param mixed $slideinstanceid
     * @param mixed $slidetype
     * @param mixed $listenitem
     * @return mixed
     */
    public static function update_slidecompletion($cmid, $slideinstanceid, $slidetype, $listenitem) {
        global $USER;

        $params = self::validate_parameters(self::update_slidecompletion_parameters(), [
            'cmid' => $cmid,
            'slideinstanceid' => $slideinstanceid,
            'slidetype' => $slidetype,
            'listenitem' => $listenitem,
        ]);

        if (!confirm_sesskey()) {
            throw new moodle_exception('sessionexpired', 'core');
        }

        // Validate the caller against the activity context before recording completion.
        $cm = get_coursemodule_from_id('slides', $params['cmid'], 0, false, MUST_EXIST);
        $context = \context_module::instance($cm->id);
        self::validate_context($context);
        require_capability('mod/slides:view', $context);

        // The slide must belong to this activity and be visible to learners.
        $slide = helper::require_slide_in_activity($params['slideinstanceid'], $cm->instance);
        if ($slide->status != slideinstance::STATUS_ENABLE) {
            throw new moodle_exception('slidenotinactivity', 'mod_slides');
        }

        // Get the slide type and the related slideinstance.
        $slidetype = helper::get_slide($slide->slidetype, $cm->id);
        $slideinstance = $slidetype->get_instance($slide->id);

        // Store the completion for the item.
        $result = $slideinstance->update_slide_content_viewed($slide->id, $USER->id, $params['listenitem']);

        // Update the module slides completion.
        helper::update_slides_completion($slideinstance->slidesid);

        // Get the status of current slide completion.
        [$completed, $viewedindex, $itemcount] = $slideinstance->is_slide_completed();

        $slidescompleted = helper::is_slides_completed($slideinstance->slidesid);

        if ($slidescompleted) {
            custom_completion::slides_completion($slideinstance, $slidetype->course, $slidetype->cm);
        }

        $data = [
            'status' => $result ? true : false,
            'updateitem' => !$completed && $viewedindex < $itemcount,
            'updatenextslide' => $completed && !$slidescompleted ? true : false,
            'updatenextbuttons' => $slidescompleted,
        ];

        return $data;
    }

    /**
     * Update slidecompletion returns.
     *
     * @return mixed
     */
    public static function update_slidecompletion_returns() {
        return new external_single_structure([
            'status' => new external_value(PARAM_BOOL, 'Status of status'),
            'updateitem' => new external_value(PARAM_BOOL, 'Status of updateitem'),
            'updatenextslide' => new external_value(PARAM_BOOL, 'Status of updatenextslide'),
            'updatenextbuttons' => new external_value(PARAM_BOOL, 'Status of updatenextbuttons'),
        ]);
    }
}
