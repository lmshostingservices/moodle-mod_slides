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
 * Manage each individual slide.
 *
 * @module     slidetype_matching/slide
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// import $ from 'jquery';
import {forceListen} from "mod_slides/selectors";
import {SELECTORS as BaseSelectors} from "mod_slides/selectors";
/* import Ajax from 'core/ajax';
import * as Fragment from "core/fragment";
import * as Templates from 'core/templates';
import * as LoadingIcon from 'core/loadingicon'; */
import BaseSlide from 'mod_slides/slide';

// const getRoot = document.querySelector(BaseSelectors.root);

const SELECTORS = {...BaseSelectors, ...{
    matchingCardBlock: '.matching-card-block'
}};


export default class Slide extends BaseSlide {

    constructor (element, nctslides, options) {
        super(element, nctslides, options);

        this.currentListenItem = null;
        this.timeOut = null;
    }

/*     addEventListeners() {

        this.startViewContent();


        // Disable the clicks on course index during the user listen.
        document.querySelector(SELECTORS.courseIndex).addEventListener('click', function (e) {
            if (self.disableMenu) {
                e.preventDefault();
            }
        });
    } */

    startViewContent() {


        var contents = this.element.querySelectorAll(SELECTORS.listenItem);
        this.contentAnimation(contents);

        // Its already completed
        if (this.element.dataset.slidecompletion != "true") {
            this.forceListen();
        }

    }

    updateNextItem(completedIndex) {
        return false;
        // console.log(SELECTORS.listenItem + '[data-index="' + completedIndex + '"]');
        // this.element.querySelector(SELECTORS.listenItem +'[data-index="'+completedIndex+'"]').dataset.completed = true;
    }

    forceListen() {

        var self = this;

        const enableNextButton = () => {
            // Remove the feedback listen class from response form to continue the form submissions.
            // element.classList.remove(SELECTORS.other.forceListen);
            self.loadListenItem(1);
            // Enable the course index.
            this.enableCourseIndexMenu(false);
            self.nctSlides.setCurrentAudio(null);
        };

        this.element.addEventListener('slidesMatchingCompleted', function(e) {
            enableNextButton();
        });
    }
}

// Slide;
