<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Callbacks of local_oksigeniahechauka.
 *
 * @package    local_oksigeniahechauka
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Files for the panel: thumbnails, the preview and the screenshots. Screens get theirs through api/media.php.
 *
 * @param stdClass $course
 * @param stdClass $cm
 * @param context $context
 * @param string $filearea
 * @param array $args
 * @param bool $forcedownload
 * @param array $options
 * @return bool false if the file is not found
 */
function local_oksigeniahechauka_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    if ($context->contextlevel != CONTEXT_SYSTEM) {
        return false;
    }
    global $DB, $USER;
    // The picture of a suggestion, only for whoever reads them.
    if ($filearea === \local_oksigeniahechauka\local\proposals::AREA) {
        require_login();
        if (!\local_oksigeniahechauka\local\proposals::can_read((int) $USER->id)) {
            return false;
        }
        $itemid = (int) array_shift($args);
        $file = get_file_storage()->get_file($context->id, 'local_oksigeniahechauka', $filearea, $itemid, '/', array_pop($args));
        if (!$file || $file->is_directory()) {
            return false;
        }
        send_stored_file($file, 0, 0, $forcedownload, ['cacheability' => 'private'] + $options);
    }
    $areas = ['media', 'video', 'poster', 'backdrop', 'logo', 'logodark', 'shot', 'birthday', 'contactmap', 'day', 'photoday',
        'instagram', 'guide', 'visit', 'qr'];
    if (!in_array($filearea, $areas)) {
        return false;
    }
    require_login();
    require_capability('local/oksigeniahechauka:view', $context);
    $itemid = (int) array_shift($args);
    // Whoever publishes only in their groups gets the files of what they may see, and the screenshots of their screens.
    $seen = \local_oksigeniahechauka\local\access::screens_seen();
    if (in_array($filearea, ['media', 'video', 'poster', 'backdrop'])) {
        $item = $DB->get_record('local_oksigeniahechauka_item', ['id' => $itemid]);
        if (!$item || !\local_oksigeniahechauka\local\access::may_see_item($item)) {
            return false;
        }
    } else if ($filearea === 'shot' && $seen !== null && !in_array($itemid, $seen, true)) {
        return false;
    } else if ($filearea === 'visit' && $seen !== null) {
        return false;
    }
    $filename = array_pop($args);
    $filepath = $args ? '/' . implode('/', $args) . '/' : '/';
    $file = get_file_storage()->get_file(
        $context->id,
        'local_oksigeniahechauka',
        $filearea,
        $itemid,
        $filepath,
        $filename
    );
    if (!$file || $file->is_directory()) {
        return false;
    }
    // The photos of the list of birthdays: whoever runs the screens, all of them; the rest, those the screens show these days.
    if (
        $filearea === 'birthday' && !\local_oksigeniahechauka\local\access::can('managescreens')
            && !\local_oksigeniahechauka\local\birthdays::may_show($file)
    ) {
        return false;
    }
    send_stored_file($file, 0, 0, $forcedownload, $options);
}

/**
 * The screens as a door of «Your work» (block_oksigeniatembiapo), the dashboard of whoever runs something: how many, the
 * ones that give no sign of life, an urgent notice left on. Nothing for whoever has no permission; without the block,
 * nobody calls it.
 *
 * @param int $userid
 * @return array[] the doors, as the block takes them
 */
function local_oksigeniahechauka_oksigenia_work(int $userid): array {
    // A problem is let out: the block catches it and says that the screens do not answer, which [] would hide.
    return \local_oksigeniahechauka\local\work::cards($userid, time());
}

/**
 * The help of each piece of the panel with a common name (data-oks-anchor), for «No entiendo algo» of the common kit:
 * what it is for, the page of the guide that tells it and the «How it works» walk, where there is one.
 *
 * @return array name of the piece => titulo, cadena, enlace and pasos
 */
function local_oksigeniahechauka_oks_ayudas(): array {
    return \local_oksigeniahechauka\local\pagehelp::map();
}
