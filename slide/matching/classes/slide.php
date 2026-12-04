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

namespace slidetype_matching;

use mod_slides\slideinstance as Mod_slidesSlideinstance;
use stdClass;

/**
 * Slide class.
 *
 * @package    slidetype_matching
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class slide extends \mod_slides\slidetype implements \mod_slides\dynamicsplit_interface {
    /** Shortname. */
    public const SHORTNAME = 'matching';

    /** Listorder. */
    public const LISTORDER = 4;

    /** Split content count. */
    protected const SPLIT_CONTENT_COUNT = 16;

    /** Split maxinstance count. */
    protected const SPLIT_MAXINSTANCE_COUNT = 1;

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
        return get_string('slidedescription', 'slidetype_matching');
    }

    /**
     * Slide name.
     *
     * @return string
     */
    public static function slide_name(): string {
        return get_string('pluginname', 'slidetype_matching');
    }

    /**
     * Slide icon.
     *
     * @return string
     */
    public static function slide_icon(): string {
        global $OUTPUT;

        return $OUTPUT->image_icon(
            'monologo',
            get_string('pluginname', 'slidetype_matching'),
            'slidetype_matching',
            ['class' => 'icon'],
        );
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
        $filearea = "matchingcontent_";

        foreach (range(1, 10) as $index) {
            $list[] = $filearea . $index;
            $list[] = 'matching_listenaudio_' . $index;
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
     * @package    slidetype_matching
     * @copyright  2026 LMS-Labs
     * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
     */
    protected function supports_custom_table(): bool {
        return true;
    }

    /**
     * Supports listenoptions.
     *
     * @return bool
     */
    public function supports_listenoptions(): bool {
        return false;
    }

    /**
     * Includes custom js module.
     *
     * @return string
     */
    public function includes_custom_jsmodule(): string {
        return 'slidetype_matching/slide';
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
     * Supports autoresize.
     *
     * @return bool
     */
    public function supports_autoresize(): bool {
        return false;
    }


    /**
     * Manage the instance data of slide type that supports the custom tabel method.
     *
     * @param [type] $data
     * @return void
     */
    protected function manage_custom_instance(&$data) {
        global $DB;

        $filearea = 'matchingcontent_';
        $editor = slides_get_editor_options($this->context);

        $currentmatchings = !empty($data->id) ? $DB->get_records('slidetype_matching', ['slideinstanceid' => $data->id]) : [];

        $transaction = $DB->start_delegated_transaction();

        $updates = [];

        foreach ($data->content as $key => $content) {
            // Fetch the tabrecord based on the tab's ID and instance ID.
            $matchingid = $content['id'] ?? null;

            if (!empty($content['itemid'])) {
                // Draft item.
                $draftitemid = $content['itemid'];
                // Save the draft area files.
                $data->content[$key]['text'] = file_save_draft_area_files(
                    $draftitemid,
                    $this->context->id,
                    'mod_slides',
                    $filearea . $key,
                    $data->slideinstanceid,
                    $editor,
                    $data->content[$key]['text']
                );
                // Contents to insert.
                $newcontent = new stdClass();
                $newcontent->slideinstanceid = $data->slideinstanceid;
                $newcontent->content = $data->content[$key]['text'];
                $newcontent->contentformat = $data->content[$key]['format'] ?? FORMAT_HTML;
                $newcontent->answer = $data->answer[$key] ?? '';

                if ($matchingid) {
                    $newcontent->id = $matchingid;
                    $updates[] = $newcontent;
                } else {
                    $inserts[] = $newcontent;
                }
                // Combine the contents to insert in single query.
            }
        }

        // Inser new matchings.
        if (isset($inserts)) {
            $DB->insert_records('slidetype_matching', $inserts);
        }

        // Update the matching content.
        if (isset($updates)) {
            foreach ($updates as $update) {
                $DB->update_record('slidetype_matching', $update);
            }
        }

        if (!empty($currentmatchings)) {
            $diff = array_diff(array_keys($currentmatchings), array_column($updates, 'id'));
            $DB->delete_records_list('slidetype_matching', 'id', $diff);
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
        $slideform = new \slidetype_matching\slideform($url, $customdata);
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
}
