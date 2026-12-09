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
 * Privacy Subsystem implementation for mod_slides.
 *
 * @package    mod_slides
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_slides\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\transform;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Privacy provider: learner progress through slides, and fonts loaded from Google Fonts.
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /**
     * Describe the data this plugin stores and sends.
     *
     * @param collection $collection The collection to add metadata to.
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table('slides_completion', [
            'userid' => 'privacy:metadata:slides_completion:userid',
            'slidecount' => 'privacy:metadata:slides_completion:slidecount',
            'slideviewed' => 'privacy:metadata:slides_completion:slideviewed',
            'completion' => 'privacy:metadata:slides_completion:completion',
            'timecreated' => 'privacy:metadata:slides_completion:timecreated',
        ], 'privacy:metadata:slides_completion');
        $collection->add_database_table('slides_slide_completion', [
            'userid' => 'privacy:metadata:slides_slide_completion:userid',
            'viewed' => 'privacy:metadata:slides_slide_completion:viewed',
            'completion' => 'privacy:metadata:slides_slide_completion:completion',
            'additional' => 'privacy:metadata:slides_slide_completion:additional',
            'timemodified' => 'privacy:metadata:slides_slide_completion:timemodified',
        ], 'privacy:metadata:slides_slide_completion');
        $collection->add_external_location_link('googlefonts', [
            'ipaddress' => 'privacy:metadata:googlefonts:ipaddress',
        ], 'privacy:metadata:googlefonts');
        return $collection;
    }

    /**
     * SQL joining a Slides module context to its activity, with the user's progress.
     *
     * @return string
     */
    protected static function context_sql(): string {
        return "SELECT ctx.id
                  FROM {context} ctx
                  JOIN {course_modules} cm ON cm.id = ctx.instanceid AND ctx.contextlevel = :ctxlevel
                  JOIN {modules} m ON m.id = cm.module AND m.name = :modname
                 WHERE cm.instance IN (SELECT c.slidesid FROM {slides_completion} c WHERE c.userid = :userid1)
                    OR cm.instance IN (SELECT s.slidesid
                                         FROM {slides_slide_completion} sc
                                         JOIN {slides_slide} s ON s.id = sc.slideinstanceid
                                        WHERE sc.userid = :userid2)";
    }

    /**
     * Get the contexts where a user has slides progress.
     *
     * @param int $userid The user ID.
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();
        $contextlist->add_from_sql(self::context_sql(), [
            'ctxlevel' => CONTEXT_MODULE, 'modname' => 'slides', 'userid1' => $userid, 'userid2' => $userid,
        ]);
        return $contextlist;
    }

    /**
     * Find the slides instance id for a module context.
     *
     * @param \context $context The context.
     * @return int|null
     */
    protected static function instance_id(\context $context): ?int {
        if (!$context instanceof \context_module) {
            return null;
        }
        $cm = get_coursemodule_from_id('slides', $context->instanceid);
        return $cm ? (int)$cm->instance : null;
    }

    /**
     * Get the users with progress in a context.
     *
     * @param userlist $userlist The userlist to fill.
     */
    public static function get_users_in_context(userlist $userlist) {
        $instanceid = self::instance_id($userlist->get_context());
        if (!$instanceid) {
            return;
        }
        $userlist->add_from_sql(
            'userid',
            'SELECT userid FROM {slides_completion} WHERE slidesid = :sid',
            ['sid' => $instanceid]
        );
        $userlist->add_from_sql('userid', 'SELECT sc.userid
                                              FROM {slides_slide_completion} sc
                                              JOIN {slides_slide} s ON s.id = sc.slideinstanceid
                                             WHERE s.slidesid = :sid', ['sid' => $instanceid]);
    }

    /**
     * Export a user's progress.
     *
     * @param approved_contextlist $contextlist The approved contexts.
     */
    public static function export_user_data(approved_contextlist $contextlist) {
        global $DB;
        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            $instanceid = self::instance_id($context);
            if (!$instanceid) {
                continue;
            }
            $data = (object)['activity' => null, 'slides' => []];
            $overall = $DB->get_record('slides_completion', ['slidesid' => $instanceid, 'userid' => $userid]);
            if ($overall) {
                $data->activity = (object)[
                    'slidecount' => $overall->slidecount,
                    'slideviewed' => $overall->slideviewed,
                    'completion' => transform::yesno($overall->completion),
                    'timecreated' => transform::datetime($overall->timecreated),
                ];
            }
            $rows = $DB->get_records_sql(
                'SELECT sc.*
                                            FROM {slides_slide_completion} sc
                                            JOIN {slides_slide} s ON s.id = sc.slideinstanceid
                                           WHERE s.slidesid = :sid AND sc.userid = :userid',
                ['sid' => $instanceid, 'userid' => $userid]
            );
            foreach ($rows as $row) {
                $data->slides[] = (object)[
                    'slide' => $row->slideinstanceid,
                    'viewed' => $row->viewed,
                    'completion' => transform::yesno($row->completion),
                    'additional' => $row->additional,
                    'timemodified' => $row->timemodified ? transform::datetime($row->timemodified) : null,
                ];
            }
            writer::with_context($context)->export_data([get_string('privacy:path:progress', 'mod_slides')], $data);
        }
    }

    /**
     * Delete everyone's progress in a context.
     *
     * @param \context $context The context.
     */
    public static function delete_data_for_all_users_in_context(\context $context) {
        global $DB;
        $instanceid = self::instance_id($context);
        if (!$instanceid) {
            return;
        }
        $DB->delete_records('slides_completion', ['slidesid' => $instanceid]);
        $slideids = $DB->get_fieldset_select('slides_slide', 'id', 'slidesid = :sid', ['sid' => $instanceid]);
        if ($slideids) {
            [$insql, $params] = $DB->get_in_or_equal($slideids, SQL_PARAMS_NAMED);
            $DB->delete_records_select('slides_slide_completion', "slideinstanceid $insql", $params);
        }
    }

    /**
     * Delete one user's progress in the approved contexts.
     *
     * @param approved_contextlist $contextlist The approved contexts.
     */
    public static function delete_data_for_user(approved_contextlist $contextlist) {
        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            $instanceid = self::instance_id($context);
            if ($instanceid) {
                \mod_slides\helper::reset_user_slides_completion($instanceid, $userid);
            }
        }
    }

    /**
     * Delete several users' progress in one context.
     *
     * @param approved_userlist $userlist The approved users.
     */
    public static function delete_data_for_users(approved_userlist $userlist) {
        $instanceid = self::instance_id($userlist->get_context());
        if (!$instanceid) {
            return;
        }
        foreach ($userlist->get_userids() as $userid) {
            \mod_slides\helper::reset_user_slides_completion($instanceid, (int)$userid);
        }
    }
}
