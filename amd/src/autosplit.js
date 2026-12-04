
// eslint-disable-next-line no-unused-vars
import * as jQuery from 'jquery';
import {loadFragment} from 'core/fragment';
// eslint-disable-next-line no-unused-vars
import * as LoadingIcon from 'core/loadingicon';

const SELECTORS = {
    form: '#page-mod-slides-autosplit form.mform',
    dynamicBtn: '#fitem_id_updatedynamic input[type=submit]#id_updatedynamic',
    dynamicEditor: '#fitem_id_dynamiccontent #id_dynamiccontent',
    slide: '#id_slide',
    contentEditors: '#id_contentsection [id^="fitem_id_content_"] textarea[id^="id_content_"]',
    contentSection: '#id_contentsection',
    titleEditor: '#fitem_id_title #id_title',
    previewSection: '.autosplit-preview-section',
    previewBtn: '#id_splitpreview',
    other: {
        contentID: 'id_content_',
    },
};

class autoSplit {

    constructor(id, contextid) {
        this.contextID = contextid;
        this.id = id;
        this.addEventListeners();
        this.updateSplitPreview();
    }

    addEventListeners() {
        // eslint-disable-next-line no-unused-vars
        var thisQ = this;
        /* Document.querySelector(SELECTORS.previewBtn)?.addEventListener('click', function() {
            thisQ.updateSplitPreview();
        }); */
    }

    // eslint-disable-next-line consistent-return
    updateSplitPreview() {

        // eslint-disable-next-line no-unused-vars
        /* global tinyMCE; */
        const form = document.querySelector(SELECTORS.form);
        if (form === null) {
            return false;
        }
        const previewBtn = form.querySelector(SELECTORS.previewBtn);
        if (previewBtn === null) {
            return false;
        }
        // eslint-disable-next-line camelcase
        const split_content = (e) => {
            e.preventDefault();

            // Var spinner = LoadingIcon.addIconToContainerWithPromise(previewBtn.parentNode);

            let dynamicElem = document.querySelector(SELECTORS.dynamicEditor);
            // eslint-disable-next-line no-undef
            let dynamicContent = tinyMCE.get(dynamicElem.id).getContent();
            let slidename = document.querySelector(SELECTORS.slide)?.value;

            loadFragment('mod_slides', 'split_content', this.contextID, {
                content: dynamicContent,
                slidename: slidename,
            // eslint-disable-next-line consistent-return, no-unused-vars
            }).then((html, js) => {
                // Spinner.resolve();
                html = JSON.parse(html);
                // eslint-disable-next-line no-eq-null, promise/always-return
                if (html == '' || html == null) {
                    // Form.submit();
                    // eslint-disable-next-line no-restricted-globals
                    Notification.exception('EmptyContent');
                    return false;
                }

                var previewSection = document.querySelector(previewSection);
                previewSection.innerHTML = html;

                // Let title = html.title !== null ? html.title : '';
                /* if (title) {
                    const titleElem = form.querySelector(SELECTORS.editForm.titleEditor);
                    tinyMCE.get(titleElem.id).setContent(title);
                }
                let contents = html.contents !== null ? html.contents : {}; */

                // window.console.log(contents);
               /*  if (Object.entries(contents).length >= 1) {
                    const contentEditors = form.querySelectorAll(SELECTORS.editForm.contentEditors);
                    contentEditors.forEach((e) => {
                        var index = e.id.replace(SELECTORS.editForm.other.contentID, '');
                        if (contents.hasOwnProperty(index)) {
                            tinyMCE.get(e.id).setContent(contents[index]);
                        } else {
                            tinyMCE.get(e.id).setContent("");
                        }
                    })
                } */
            // eslint-disable-next-line no-restricted-globals
            }).catch(Notification.exception);
        };
        // eslint-disable-next-line camelcase
        previewBtn.onclick = split_content;
    }


}


export const init = (id, contextid) => {
    // eslint-disable-next-line @babel/new-cap
    return new autoSplit(id, contextid);
};
