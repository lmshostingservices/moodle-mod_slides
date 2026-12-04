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
 * @package    slidetype_flip
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace slidetype_flip;

use mod_slides\slideinstance as Mod_slidesSlideinstance;
use stdClass;

/**
 * Slide class.
 *
 * @package    slidetype_flip
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class slide extends \mod_slides\slidetype implements \mod_slides\dynamicsplit_interface {
    /** Shortname. */
    public const SHORTNAME = 'flip';

    /** Listorder. */
    public const LISTORDER = 5;

    /** Split content count. */
    protected const SPLIT_CONTENT_COUNT = 18;

    /** Split maxinstance count. */
    protected const SPLIT_MAXINSTANCE_COUNT = 10;

    /**
     * Slide shortname.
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
        return get_string('slidedescription', 'slidetype_flip');
    }

    /**
     * Slide name.
     *
     * @return string
     */
    public static function slide_name(): string {
        return get_string('pluginname', 'slidetype_flip');
    }

    /**
     * Slide icon.
     *
     * @return string
     */
    public static function slide_icon(): string {
        global $OUTPUT;

        return $OUTPUT->image_icon('monologo', get_string('pluginname', 'slidetype_flip'), 'slidetype_flip', ['class' => 'icon']);
    }

    /**
     * Slide fileareas list.
     *
     * @return array
     */
    public static function slide_fileareas_list(): array {
        return [];
    }

    /**
     * Backup files.
     *
     * @return array
     */
    public static function backup_files(): array {

        // Include file areas.
        $filearea = "flipcontent_";
        $feedbackarea = "flipfeedback_";
        $frontimagearea = "flip_frontimage_";

        foreach (range(1, 10) as $index) {
            $list[] = $filearea . $index;
            $list[] = $feedbackarea . $index;
            $list[] = 'flip_listenaudio_' . $index;
            $list[] = $frontimagearea . $index;
        }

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
        return true;
    }

    /**
     * Supports auto split.
     *
     * @return bool
     */
    public function supports_autosplit(): bool {
        return true;
    }

    /**
     * Includes custom js module.
     *
     * @return string
     */
    public function includes_custom_jsmodule(): string {
        return 'slidetype_flip/slide';
    }


    /**
     * Manage the instance data of slide type that supports the custom tabel method.
     *
     * @param [type] $data
     * @return void
     */
    protected function manage_custom_instance(&$data) {
        global $DB;

        $editor = slides_get_editor_options($this->context);

        $currentflips = !empty($data->id) ? $DB->get_records('slidetype_flip', ['slideinstanceid' => $data->id]) : [];
        $transaction = $DB->start_delegated_transaction();

        $updates = [];
        foreach ($data->content as $key => $content) {
            // Fetch the tabrecord based on the tab's ID and instance ID.
            $flipid = $content['id'] ?? null;

            if (!empty($content['itemid'])) {
                // Draft item.
                $draftitemid = $content['itemid'];
                // Save the draft area files.
                $data->content[$key]['text'] = file_save_draft_area_files(
                    $draftitemid,
                    $this->context->id,
                    'mod_slides',
                    'flipcontent_' . $key,
                    $data->slideinstanceid,
                    $editor,
                    $data->content[$key]['text'] ?? ''
                );

                $data->feedback[$key]['text'] = file_save_draft_area_files(
                    $draftitemid,
                    $this->context->id,
                    'mod_slides',
                    'flipfeedback_' . $key,
                    $data->slideinstanceid,
                    $editor,
                    $data->feedback[$key]['text'] ?? ''
                );

                // Save front image if provided.
                if (!empty($data->flip_frontimage[$key])) {
                    file_save_draft_area_files(
                        $data->flip_frontimage[$key],
                        $this->context->id,
                        'mod_slides',
                        'flip_frontimage_' . $key,
                        $data->slideinstanceid,
                        [
                           'subdirs' => 0,
                           'maxfiles' => 1,
                           'accepted_types' => ['image'],
                        ]
                    );
                }

                // Contents to insert.
                $newcontent = new stdClass();
                $newcontent->slideinstanceid = $data->slideinstanceid;
                $newcontent->content = $data->content[$key]['text'];
                $newcontent->contentformat = $data->content[$key]['format'] ?? FORMAT_HTML;
                $newcontent->feedback = $data->feedback[$key]['text'];
                $newcontent->feedbackformat = $data->feedback[$key]['format'] ?? FORMAT_HTML;

                if ($flipid) {
                    $newcontent->id = $flipid;
                    $updates[] = $newcontent;
                } else {
                    $inserts[] = $newcontent;
                }
                // Combine the contents to insert in single query.
            }
        }

        // Inser new flips.
        if (isset($inserts)) {
            $DB->insert_records('slidetype_flip', $inserts);
        }

        // Update the flip content.
        if (isset($updates)) {
            foreach ($updates as $update) {
                $DB->update_record('slidetype_flip', $update);
            }
        }

        if (!empty($currentflips)) {
            $diff = array_diff(array_keys($currentflips), array_column($updates, 'id'));
            $DB->delete_records_list('slidetype_flip', 'id', $diff);
        }

        $transaction->allow_commit();
    }

    /**
     * Slide form
     *
     * @param mixed $url
     * @param mixed $customdata
     * @return void
     */
    public function slide_form($url, $customdata) {
        $slideform = new \slidetype_flip\slideform($url, $customdata);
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

    /**
     * Split dynamic content.
     *
     * @param mixed $data
     * @param mixed $mform
     * @return void
     */
    public function split_dynamic_content($data, $mform): void {
        $autohelper = new autohelper($this->context);
        $autohelper->update_module_files($data, $this, $mform);
    }

    /**
     * Duplicate the custom table data.
     *
     * @param int $slideinstanceid
     * @param int $newinstanceid
     * @return void
     */
    public function update_duplicate_custom_tabledata(int $slideinstanceid, int $newinstanceid): void {
    }
}
