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

#[\PHPUnit\Framework\Attributes\CoversClass(helper::class)]
/**
 * Access checks: a slide can only be read or changed through its own activity.
 *
 * @package    mod_slides
 * @category   test
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \mod_slides\helper
 */
final class access_test extends \advanced_testcase {
    /**
     * Add a slide to an activity.
     *
     * @param int $slidesid
     * @return int The slide id.
     */
    private function add_slide(int $slidesid): int {
        global $DB;
        return (int) $DB->insert_record('slides_slide', (object) [
            'slidesid' => $slidesid,
            'slidetype' => 'introduction',
            'name' => 'Slide',
            'sortorder' => 1,
            'status' => 1,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
    }

    /**
     * Slides of another activity are refused, slides of the activity are returned.
     */
    public function test_require_slide_in_activity(): void {
        $this->resetAfterTest();
        $gen = $this->getDataGenerator();
        $coursea = $gen->create_course();
        $courseb = $gen->create_course();
        $slidesa = $gen->create_module('slides', ['course' => $coursea->id]);
        $slidesb = $gen->create_module('slides', ['course' => $courseb->id]);
        $own = $this->add_slide($slidesa->id);
        $other = $this->add_slide($slidesb->id);

        $this->assertEquals($own, helper::require_slide_in_activity($own, $slidesa->id)->id);

        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('slidenotinactivity', 'mod_slides'));
        helper::require_slide_in_activity($other, $slidesa->id);
    }

    /**
     * The activity used by fragment callbacks comes from the checked context.
     */
    public function test_get_cm_from_context(): void {
        $this->resetAfterTest();
        $gen = $this->getDataGenerator();
        $course = $gen->create_course();
        $slides = $gen->create_module('slides', ['course' => $course->id]);

        [$cmcourse, $cm] = helper::get_cm_from_context(\context_module::instance($slides->cmid));
        $this->assertEquals($course->id, $cmcourse->id);
        $this->assertEquals($slides->id, $cm->instance);

        $this->expectException(\moodle_exception::class);
        helper::get_cm_from_context(\context_course::instance($course->id));
    }
}
