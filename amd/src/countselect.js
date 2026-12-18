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
 * Submit a slide form's hidden "update count" button when its count select changes.
 *
 * @module     mod_slides/countselect
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Watch a count select.
 *
 * @param {String} selectName Name of the select element.
 * @param {String} buttonName Name of the no-submit button to click.
 */
export const init = (selectName, buttonName) => {
    const select = document.querySelector('select[name="' + selectName + '"]');
    if (!select) {
        return;
    }
    select.addEventListener('change', () => {
        const button = document.querySelector('input[name="' + buttonName + '"]');
        if (button) {
            button.click();
        }
    });
};
