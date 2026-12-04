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

use Exception;
use mod_slides\form\general_slide_form;
use mod_slides\slideinstance as Mod_slidesSlideinstance;
use moodle_exception;
use moodle_url;
use slideinstance;
use xmldb_table;

/**
 * Slidetype class.
 *
 * @package    mod_slides
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class slidetype implements \renderable, slidetype_interface, \templatable {
    /** Listorder. */
    public const LISTORDER = -1;

    /**
     * Context data for the current module.
     *
     * @var context_module
     */
    protected $context;

    /**
     * Course module ID.
     *
     * @var int $cmid
     */
    protected $cmid;

    /**
     * Short name of the slide type.
     *
     * @var string
     */
    protected $shortname;

    /**
     * Table name of the slide type.
     *
     * @var string
     */
    protected $tablename;

    /**
     * ID of the style element stored in the table slides type.
     *
     * @var int $slidetypeid
     */
    protected $slidetypeid;

    /**
     * Course module
     *
     * @var cm_info $cm course module data
     */
    protected $cm;

    /**
     * Course Objecet
     *
     * @var mixed $course Course object
     */
    protected $course;

    /** Split head count. */
    protected const SPLIT_HEAD_COUNT = 1;

    /** Split content count. */
    protected const SPLIT_CONTENT_COUNT = 1;

    /** Split maxinstance count. */
    protected const SPLIT_MAXINSTANCE_COUNT = 1;

    /**
     * Constructor method, Setup the element basic information and context.
     *
     * @param int $cmid
     */
    public function __construct($cmid) {
        $this->cmid = $cmid;

        $this->shortname = static::slide_shortname();
        $this->tablename = static::slide_tablename();

        if (empty($cmid)) {
            throw new moodle_exception('cmidmissing', 'mod_slides');
        }
        [$course, $cm] = get_course_and_cm_from_cmid($cmid);

        $this->cm = $cm;
        $this->course = $course;
        $this->context = \context_module::instance($cmid);
    }

    /**
     * Get.
     *
     * @param mixed $property
     * @return mixed
     */
    public function __get($property) {
        return property_exists($this, $property) ? $this->$property : '';
    }

    /**
     * Slide form.
     *
     * @param mixed $url
     * @param mixed $customdata
     */
    abstract public function slide_form($url, $customdata);

    /**
     * Backup files.
     *
     * @return array
     */
    abstract public static function backup_files(): array;

    /**
     * Get the slide instance.
     *
     * @param int $instanceid
     * @return Mod_slidesSlideinstance
     */
    final public function get_instance(int $instanceid): Mod_slidesSlideinstance {
        $instanceclass = "\slidetype_" . $this->shortname . '\slideinstance';
        if (class_exists($instanceclass)) {
            $slide = $instanceclass::instance($instanceid, $this->cm, $this->context);
            $slide->set_slidetype($this);
            return $slide;
        } else {
            throw new moodle_exception('slidetypeinstancenofound', 'mod_slides');
        }
    }

    /**
     * Simple information about the element. Used in the element box.
     *
     * @return object
     */
    public static function info() {
        global $OUTPUT;

        return (object) [
            'name' => static::slide_name(),
            'shortname' => static::slide_shortname(),
            'icon' => static::slide_icon(),
            'description' => static::slide_description(),
        ];
    }

    /**
     * Get the Id of the element in the list of available elements list, this id created during the element installation.
     *
     * @return int ID of the element.
     */

    /**
     * Get the table name of the current element. By default its the shortname followed by keyword (element_SHORTNAME)
     *
     * @return string Name of the table.
     */
    public static function slide_tablename(): string {
        return 'slidetype_' . static::slide_shortname();
    }

    /**
     * Get context.
     *
     * @return mixed
     */
    public function get_context() {
        return $this->context;
    }

    /**
     * Supports multiple instance.
     *
     * @return bool
     */
    public function supports_multiple_instance(): bool {
        return true;
    }

    /**
     * Supports standard slides.
     *
     * @return bool
     */
    public function supports_standard_slides(): bool {
        return true;
    }

    /**
     * Supports custom table.
     *
     * @return bool
     */
    protected function supports_custom_table(): bool {
        return true;
    }

    /**
     * Supports autosplit.
     *
     * @return bool
     */
    public function supports_autosplit(): bool {
        return false;
    }

    /**
     * Supports autoresize.
     *
     * @return bool
     */
    public function supports_autoresize(): bool {
        return true;
    }

    /**
     * Supports listenoptions.
     *
     * @return bool
     */
    public function supports_listenoptions(): bool {
        return true;
    }

    /**
     * Includes custom jsmodule.
     *
     * @return string
     */
    public function includes_custom_jsmodule(): string {
        return '';
    }

    /**
     * Split head count.
     *
     * @return int
     */
    public function split_head_count(): int {
        return static::SPLIT_HEAD_COUNT;
    }

    /**
     * Split content count.
     *
     * @return int
     */
    public function split_content_count(): int {
        return static::SPLIT_CONTENT_COUNT;
    }

    /**
     * Split maxinstance count.
     *
     * @return int
     */
    public function split_maxinstance_count(): int {
        return static::SPLIT_MAXINSTANCE_COUNT;
    }


    /**
     * Prepare data for the element moodle form.
     *
     * @param int $instanceid Element instance id.
     * @return object
     */
    public function prepare_formdata($instanceid) {
        $instancedata = (array) ($this->get_instance($instanceid))->get_data_for_form();
        $instancedata['cmid'] = $this->cmid;
        return (object) ($instancedata);
    }

    /**
     * Prepare the form editor elements file data before render the elemnent form.
     *
     * @param stdclass $formdata
     * @return stdclass
     */


    /**
     * Update the element instance. Override the function in elements element class to add custom rules.
     *
     * @param stdclass $data
     * @return void
     */
    final public function manage_slide_instance($data) {
        global $DB;

        if (empty($data->slidesid) || empty($data->slidetype)) {
            // Future improvement: Add string.
            throw new moodle_exception('invalideslideparentorslidetype', 'slides');
        }

        // Change the array to json.
        if (!empty($data->additional) && is_array($data->additional)) {
            $data->additional = json_encode($data->additional);
        }

        // Slide instance id.
        if (empty($data->slideinstanceid) || (isset($data->slideinstaceid) && $data->slideinstaceid == 0)) {
            $data->timemodified = time();
            $data->timecreated = time();

            $lastslide = (int) $DB->get_field_sql(
                'SELECT max(sortorder) from {slides_slide} WHERE slidesid = ? ',
                [$data->slidesid]
            );

            $data->sortorder = $lastslide ? $lastslide + 1 : 1;
            return $DB->insert_record('slides_slide', $data);
        } else {
            $data->timemodified = time();
            $data->id = $data->slideinstanceid;

            if ($DB->update_record('slides_slide', $data)) {
                return $data->id;
            }
        }

        return false;
    }

    /**
     * Manage the instance data of slide type that supports the custom tabel method.
     *
     * @param [type] $data
     * @return void
     */
    protected function manage_custom_instance(&$data) {
    }


    /**
     * Delete custom instance.
     *
     * @param int $slideinstanceid
     */
    protected function delete_custom_instance(int $slideinstanceid) {
        global $DB;

        $shortname = static::slide_shortname();
        $dbman = $DB->get_manager();

        $table = new xmldb_table('slidetype_' . $shortname);
        if ($dbman->table_exists($table)) {
            $DB->delete_records('slidetype_' . $shortname, ['slideinstanceid' => $slideinstanceid]);
        }
    }

    /**
     * Update slide options.
     *
     * @param mixed $data
     * @return mixed
     */
    protected function update_slide_options($data) {
        global $DB;

        $options = (object) $data->options;

        $options->slidetype = $data->slidetype;

        // Slide instanceid.
        $options->slideinstanceid = $data->slideinstanceid;

        // Update the fontstyle.
        $options->fontstyle = json_encode($options->fontstyle);

        // Update the listen durations.
        $options->listenduration = json_encode($options->listenduration ?? []);

        // Update the audio time.
        $options->audiotime = json_encode($options->audiotime ?? []);

        // Insert global options for slide instance.
        if ($data->slideinstanceid && $record = $DB->get_record('slides_options', ['slideinstanceid' => $data->slideinstanceid])) {
            $options->timemodified = time();
            $options->id = $record->id;

            if ($DB->update_record('slides_options', $options)) {
                return $options->id;
            }
        } else {
            $options->timecreated = time();
            return $DB->insert_record('slides_options', $options);
        }
    }

    /**
     * Update slide data.
     *
     * @param stdClass $data
     * @return void
     */
    public function update_slide(&$data) {
        global $DB;

        try {
            $transaction = $DB->start_delegated_transaction();

            // ...Create/Update the slide instance.
            $slideinstanceid = $this->manage_slide_instance($data);

            if (empty($slideinstanceid)) {
                throw new moodle_exception('slideinstancenotcreated', 'slides');
            }

            // Setup instanceid if the slide is not inserted before.
            $data->slideinstanceid = $data->slideinstanceid ?: $slideinstanceid;

            // Update slide type instance records.
            // Some slide type like introduction not have separate table.
            if ($this->supports_custom_table()) {
                $this->manage_custom_instance($data);
            }

            // Update the slide general options.
            $this->update_slide_options($data);

            $transaction->allow_commit();
        } catch (\Exception $e) {
            // Extra cleanup steps.
            $transaction->rollback($e); // Rethrows exception.
        }
    }


    /**
     * Duplicate slide.
     *
     * @param int $slideinstanceid
     * @param array $additionalinfo
     * @return mixed
     */
    public function duplicate_slide(int $slideinstanceid, array $additionalinfo) {
        global $DB, $PAGE;

        $slideinstance = $DB->get_record('slides_slide', ['id' => $slideinstanceid]);
        $options = $DB->get_record('slides_options', ['slideinstanceid' => $slideinstanceid]);

        $transaction = $DB->start_delegated_transaction();

        try {
            unset($slideinstance->id);
            $newinstanceid = $DB->insert_record('slides_slide', $slideinstance);

            $options->slideinstanceid = $newinstanceid;
            $options->id = $DB->insert_record('slides_options', $options);

            $i = 1;
            if ($DB->get_manager()->table_exists('slidetype_' . $this->shortname)) {
                $records = $DB->get_records('slidetype_' . $this->shortname, ['slideinstanceid' => $slideinstanceid]);
                foreach ($records as $record) {
                    unset($record->id);
                    $record->slideinstanceid = $newinstanceid;
                    $inserts[] = $record;
                    $this->duplicate_listen_options($slideinstanceid, $newinstanceid, $i);
                    $i++;
                }
                // Insert the records.
                $DB->insert_records('slidetype_' . $this->shortname, $inserts);
            } else {
                $this->duplicate_listen_options($slideinstanceid, $newinstanceid, $i);
            }

            $this->duplicate_fileareas($slideinstanceid, $newinstanceid);

            // Update the slide instance custom table data.
            $this->update_duplicate_custom_tabledata($slideinstanceid, $newinstanceid);

            $transaction->allow_commit();
        } catch (\Exception $e) {
            // Extra cleanup steps.
            $transaction->rollback($e); // Rethrows exception.
        }

        return true;
    }


    /**
     * Update duplicate custom tabledata.
     *
     * @param int $slideinstanceid
     * @param int $newinstanceid
     * @return void
     */
    public function update_duplicate_custom_tabledata(int $slideinstanceid, int $newinstanceid): void {
    }

    /**
     * Duplicate the listen options like audio.
     *
     * @param mixed $slideinstanceid
     * @param mixed $newinstanceid
     * @param int $index
     * @return void
     */
    public function duplicate_listen_options($slideinstanceid, $newinstanceid, int $index = 1) {

        $filearea = $this->shortname . '_listenaudio_' . $index;
        $context = $this->context;
        $context = ($context === null) ? \context_module::instance($this->cm->id) : $context;

        $fs = get_file_storage();
        $files = $fs->get_area_files(
            $context->id,
            'mod_slides',
            $filearea,
            $slideinstanceid,
            'itemid, filepath, filename',
            false
        );

        if (empty($files)) {
            return '';
        }

        foreach ($files as $file) {
            $record = new \stdClass();
            $record->contextid = $file->get_contextid();
            $record->component = $file->get_component();
            $record->filearea = $file->get_filearea();
            $record->itemid = $newinstanceid;
            $record->filepath = $file->get_filepath();
            $record->filename = $file->get_filename();

            $fs->create_file_from_storedfile($record, $file);
        }
    }

    /**
     * Duplicate fileareas.
     *
     * @param mixed $slideinstanceid
     * @param mixed $newinstanceid
     */
    protected function duplicate_fileareas($slideinstanceid, $newinstanceid) {
        global $DB;

        $fileareas = static::slide_fileareas_list();

        foreach ($fileareas as $filearea) {
            $context = $this->context;
            $context = ($context === null) ? \context_module::instance($this->cm->id) : $context;

            $fs = get_file_storage();
            $files = $fs->get_area_files(
                $context->id,
                'mod_slides',
                $filearea,
                $slideinstanceid,
                'itemid, filepath, filename',
                false
            );

            if (empty($files)) {
                continue;
            }

            foreach ($files as $file) {
                $record = new \stdClass();
                $record->contextid = $file->get_contextid();
                $record->component = $file->get_component();
                $record->filearea = $file->get_filearea();
                $record->itemid = $newinstanceid;
                $record->filepath = $file->get_filepath();
                $record->filename = $file->get_filename();

                $fs->create_file_from_storedfile($record, $file);
            }
        }
    }

    /**
     * Delete the element settings.
     *
     * @param mixed $slideinstanceid
     * @return boolean status.
     */
    public function delete_slide($slideinstanceid) {
        global $DB;

        try {
            $transaction = $DB->start_delegated_transaction();
            // Delete the slide instance.
            $DB->delete_records('slides_slide', ['id' => $slideinstanceid]);

            if ($this->supports_custom_table()) {
                $this->delete_custom_instance($slideinstanceid);
            }

            // Delete the element general settings.
            $DB->delete_records('slides_options', ['slideinstanceid' => $slideinstanceid]);

            $DB->delete_records('slides_slide_completion', ['slideinstanceid' => $slideinstanceid]);

            $transaction->allow_commit();

            return true;
        } catch (\Exception $e) {
            // Extra cleanup steps.
            // $transaction->rollback($e); // Rethrows exception.
            throw new \moodle_exception('chapternotdeleted', 'element_chapter');
        }
    }

    /**
     * Update the visibility of the elements instance.
     *
     * @param int $instanceid Element instance id.
     * @param int $visibility Status of the element visibility
     * @return bool Result of the DB update
     */
    public function update_visibility($instanceid, $visibility) {
        global $DB;
        $DB->set_field('slides_slide', 'status', $visibility, ['id' => $instanceid]);
        $DB->set_field('slides_slide', 'timemodified', time(), ['id' => $instanceid]);

        return true;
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
