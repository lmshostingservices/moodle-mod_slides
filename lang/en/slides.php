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
 * @package    mod_slides
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['addslide'] = 'Add slide';
$string['animation'] = 'Content animations';
$string['animationtitle'] = 'Animations';
$string['appearancetitle'] = 'Appearance';
$string['audiosplit'] = 'FFmpeg Path Configuration';
$string['audiosplitdesc'] = 'This section contains config related to the audio split method';
$string['audiosplitmethod'] = 'Split audio based on';
$string['autosplit'] = 'Auto split content';
$string['autosplitaudio'] = 'Auto - silence';
$string['autotextsize'] = 'Auto size the content text';
$string['backinup'] = 'BackInUp';
$string['bouncein'] = 'BounceIn';
$string['bounceindown'] = 'BounceInDown';
$string['bounceinleft'] = 'BounceInLeft';
$string['bounceinright'] = 'BounceInRight';
$string['bounceinup'] = 'BounceInUp';
$string['cachedef_ffmpegcheck'] = 'FFmpeg installation check result';
$string['cachedef_webfonts'] = 'Web fonts used by the Slides activity';
$string['cmidmissing'] = 'The course module id of the Slides activity is missing.';
$string['completiondetail:reachend'] = 'Reach the end of the slide to complete';
$string['completionendreach'] = 'Completed when user finish the slide';
$string['completionendreach_help'] = 'User should reach the end of slide to finish this activity.';
$string['containerheight'] = 'Height of the container';
$string['containerheight_help'] = 'Set a fixed height for the container to prevent it from resizing as slides change. Leave blank to allow automatic adjustment based on the tallest slide.';
$string['content'] = 'Intro content';
$string['contentfonts'] = 'Content font style';
$string['contentfontsize'] = 'Content font size';
$string['createnewslide'] = 'Create new slide';
$string['deletechecktype'] = 'Are you sure! you want to <label class="text-danger">delete</label> the slide <b> {$a->slide} </b>';
$string['duplicate'] = 'Duplicate';
$string['dynamicaudio'] = 'Dynamic audio';
$string['dynamicaudioinstruction'] = 'Note: Set time gap between blocks to {$a} seconds in the voiceover software you use. We recommend MicMonster';
$string['dynamiccontent'] = 'Generated content';
$string['fadein'] = 'FadeIn';
$string['fadeindown'] = 'FadeInDown';
$string['fadeinleft'] = 'FadeInLeft';
$string['fadeinright'] = 'FadeInRight';
$string['fadeinup'] = 'FadeInUp';
$string['feedbackfonts'] = 'Feedback font style';
$string['feedbackfontsize'] = 'Feedback font size';
$string['feedbackinfo:listen'] = 'Please listen to the feedback to proceed with the attempt.';
$string['feedbackinfo:read'] = 'Please read the feedback to proceed with the attempt';
$string['ffmpegpath'] = 'FFmpeg path';
$string['ffmpegpathdesc'] = 'Please enter the path where FFmpeg is installed on your server. <br><b>Ex:</b> yourpath/ffmpeg/bin/ffmpeg.exe <br>
The current FFmpeg path is <b> {$a->p} </b>, and it is <b> {$a->e} executable</b> .
<p>
Ensure that the provided path is accurate to allow proper audio processing within the system.</p>';
$string['finish'] = 'Finish';
$string['flipactivity'] = 'Flip Cards Activity';
$string['forceaudio'] = 'Audio';
$string['forceaudiostr'] = 'Click to display text and listen to voiceover';
$string['forceduration'] = 'Duration';
$string['forcedurationstr'] = 'Click to display and read text';
$string['forcelisten'] = ' Listen Options';
$string['forcenextconfig'] = 'Hide/disable next button';
$string['forceseconds'] = 'Seconds';
$string['fullscreen'] = 'Toggle fullscreen';
$string['generaltitle'] = 'Add/Edit slide';
$string['heading'] = 'Heading';
$string['headingfonts'] = 'Heading font style';
$string['headingfontsize'] = 'Heading font size';
$string['hidden'] = 'Hide';
$string['imageanimation'] = 'Image animation';
$string['imageheight'] = 'Image height';
$string['imageheightdesc'] = 'Enter the height of the image to add element';
$string['installffmpeg'] = 'Please install ffmpeg on your server to use the audio split feature.';
$string['introimage'] = 'Intro image';
$string['introimageheight'] = 'Intro image height';
$string['invaildrecord'] = 'This slide does not exist in this Slides activity.';
$string['invaildslide'] = 'This slide type is not installed.';
$string['invalidcoursemodule'] = 'Invalid course module id used.';
$string['invalideslideparentorslidetype'] = 'The slide has no Slides activity or slide type.';
$string['listenaudio'] = 'Click to display text and listen to voiceover';
$string['listenaudioconfig'] = 'Listen audio';
$string['listenduration'] = 'Duration Length (s)';
$string['listenoptions'] = 'Listen options';
$string['listenoptionsaudio'] = 'Audios';
$string['matchingactivity'] = 'Matching activity';
$string['moduleinstancemissing'] = 'Module instance is missing.';
$string['modulename'] = 'Slides';
$string['modulenameplural'] = 'Slides';
$string['move'] = 'Move Slide';
$string['mute'] = 'Mute';
$string['next'] = 'Next';
$string['none'] = 'None';
$string['noslidesconfigured'] = 'Slides are not yet configured.';
$string['onlynumeric'] = 'Only numberic values allowed';
$string['pluginadministration'] = 'Slide editor';
$string['pluginname'] = 'Slides';
$string['posterimage'] = 'Poster image';
$string['previous'] = 'Previous';
$string['privacy:metadata:googlefonts'] = 'When a slide uses a Google font chosen by the teacher, the learner\'s browser loads that font from Google Fonts (fonts.googleapis.com).';
$string['privacy:metadata:googlefonts:ipaddress'] = 'The learner\'s IP address and browser details, sent by the browser when it requests the font.';
$string['privacy:metadata:slides_completion'] = 'Each learner\'s overall progress through a Slides activity.';
$string['privacy:metadata:slides_completion:completion'] = 'Whether the learner has completed the activity.';
$string['privacy:metadata:slides_completion:slidecount'] = 'The number of slides in the activity.';
$string['privacy:metadata:slides_completion:slideviewed'] = 'The number of slides the learner has viewed.';
$string['privacy:metadata:slides_completion:timecreated'] = 'When the progress record was created.';
$string['privacy:metadata:slides_completion:userid'] = 'The learner.';
$string['privacy:metadata:slides_slide_completion'] = 'Each learner\'s progress on each slide.';
$string['privacy:metadata:slides_slide_completion:additional'] = 'Extra progress details for the slide, such as audio listened to.';
$string['privacy:metadata:slides_slide_completion:completion'] = 'Whether the learner has completed the slide.';
$string['privacy:metadata:slides_slide_completion:timemodified'] = 'When the slide progress last changed.';
$string['privacy:metadata:slides_slide_completion:userid'] = 'The learner.';
$string['privacy:metadata:slides_slide_completion:viewed'] = 'How many items on the slide the learner has viewed.';
$string['privacy:path:progress'] = 'Slides progress';
$string['seconds'] = '{$a} Seconds';
$string['silenceduration'] = 'Silence Duration for Audio Splitting';
$string['silencedurationdesc'] = 'Specify the duration of silence (in seconds) between segments to be used for splitting the audio.';
$string['slide'] = 'Slide';
$string['slidecreate'] = 'Create';
$string['slideimage'] = 'Slide image';
$string['slideindown'] = 'SlideInDown';
$string['slideinleft'] = 'SlideInLeft';
$string['slideinright'] = 'SlideInRight';
$string['slideinstancenotcreated'] = 'The slide could not be saved.';
$string['slideinup'] = 'SlideInUp';
$string['slidenotdeleted'] = 'The slide could not be deleted.';
$string['slidenotfound'] = 'The slide type could not be found.';
$string['slidenotinactivity'] = 'This slide does not belong to this Slides activity.';
$string['slides:addinstance'] = 'Add a new Slides activity';
$string['slides:view'] = 'View Slides activity';
$string['slides:viewslideeditor'] = 'View and use the slide editor';
$string['slideseditor'] = 'Slide editor';
$string['slidesettings'] = 'Slide general settings';
$string['slidetitle'] = 'Slide title';
$string['slidetoautosplit'] = 'Slide to auto split';
$string['slidetypeinstancenofound'] = 'The slide content for this slide type could not be found.';
$string['slideupdate'] = 'Update';
$string['slidevideo'] = 'Slide video';
$string['splitaudio'] = 'Split audio';
$string['splitaudiocustom'] = 'Custom time';
$string['splitcontent'] = 'Split content';
$string['staticfontstylesize'] = 'Font style and size';
$string['subplugintype_slidetype'] = 'Slide type plugin';
$string['subplugintype_slidetype_plural'] = 'Slide type plugins';
$string['timeaudio'] = 'Audio {$a} start-end time';
$string['title'] = 'Title';
$string['updatedynamic'] = 'Split both';
$string['videomute'] = 'Mute video';
$string['videourl'] = 'Video URL';
$string['visibility'] = 'Visibility';
$string['visibility_help'] = 'Show/hide the slide from the students';
$string['zoomin'] = 'ZoomIn';
$string['zoominup'] = 'ZoomInUp';
