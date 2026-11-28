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

namespace local_oksigeniahechauka\local;

/**
 * «Sugerencias», the piece of the common kit (classes/local/proposals.php, copied from Oksigenia Marandu; Marandu is not
 * needed on the site): on each page of the panel, beside its title, for whoever may propose. The person marks on a picture
 * of what they see an idea or something that does not work, or rounds what they do not understand and gets its help
 * (pagehelp), with the walk of «How it works» where there is one. Nothing for whoever may not.
 *
 * @package    local_oksigeniahechauka
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class proposal {
    /**
     * The button for a page, for the proposal_button template; false when it has nothing to open.
     *
     * @param string $screen the page, as the panel names it («What is on», «Your centre»…)
     * @return array|false
     */
    public static function button(string $screen) {
        global $USER;
        $c = 'local_oksigeniahechauka';
        if (!proposals::js()) {
            return false;
        }
        return [
            'component' => $c,
            'screen' => clean_param($screen, PARAM_TEXT),
            'label' => get_string('proposal:button', $c),
            'icon' => icons::svg('msg'),
            'tool' => proposals::tool_name($c),
            'release' => proposals::release($c),
            'service' => $c . '_proposal_send',
            'notesservice' => $c . '_notes',
            'notes' => notes::count($c),
            'keeper' => proposals::can_read((int) $USER->id) ? 1 : 0,
            'howtos' => json_encode(howto::walks(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP),
        ];
    }
}
