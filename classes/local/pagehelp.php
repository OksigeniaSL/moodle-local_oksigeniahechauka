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
 * The help of each piece of the panel that has a common name (data-oks-anchor), for «No entiendo algo» of the common kit:
 * whoever does not understand a piece rounds it and gets, first, what it is for, the page of the guide that tells it and,
 * where there is one, the «How it works» piece that walks it (panel/ayuda.js opens it from #pasos-<piece>).
 *
 * @package    local_oksigeniahechauka
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class pagehelp {
    /**
     * Each piece: the string of its title (or '' when the piece has none of its own), the section of the guide that tells
     * it (a key of docs/guia/paginas.json) and the «How it works» piece that walks it, or ''. Its text is help:<piece>.
     * A name, once given, does not change: the suggestions and the notes of the centres keep it.
     */
    const PIECES = [
        'home.add' => ['add', 'add', 'publicar'],
        'home.urgent' => ['urgent_button', 'urgent', 'urgente'],
        'home.urgenton' => ['urgent_button', 'urgent', 'urgente'],
        'home.health' => ['', 'whatison', ''],
        'home.missing' => ['', 'first', ''],
        'home.wall' => ['wall_title', 'whatison', ''],
        'home.content' => ['content_title', 'whatison', ''],
        'compose.what' => ['compose_what', 'add', 'publicar'],
        'compose.when' => ['when', 'whenwhere', 'publicar'],
        'compose.fine' => ['compose_fine', 'whenwhere', ''],
        'compose.where' => ['where', 'whenwhere', 'publicar'],
        'compose.preview' => ['compose_preview', 'add', ''],
        'screens.list' => ['screens', 'screens', 'pantalla'],
        'screens.groups' => ['groups', 'screens', 'permisos'],
        'screens.permissions' => ['groups_permissions', 'whodoes', 'permisos'],
        'screens.new' => ['addscreen_card', 'setup', 'pantalla'],
        'sheet.screen' => ['sheet_screen', 'sheet', ''],
        'sheet.name' => ['sheet_namegroups', 'sheet', 'pantalla'],
        'sheet.use' => ['sheet_use', 'sheet', ''],
        'sheet.distance' => ['sheet_distance', 'sheet', ''],
        'sheet.place' => ['sheet_place', 'sheet', ''],
        'sheet.power' => ['power', 'sheet', ''],
        'sheet.ifdown' => ['sheet_ifdown', 'sheet', ''],
        'sheet.touch' => ['sheet_touch', 'touch', 'tactil'],
        'sheet.surprises' => ['sheet_surprises', 'sheet', ''],
        'sheet.device' => ['sheet_device', 'sheet', ''],
        'sheet.remove' => ['sheet_remove', 'sheet', ''],
        'centre.where' => ['centre_where', 'centre', 'centro'],
        'centre.networks' => ['centre_networks', 'networks', 'redes'],
        'centre.instagram' => ['ig_title', 'networks', 'redes'],
        'centre.logo' => ['centre_logo', 'centre', 'centro'],
        'centre.skin' => ['centre_skin', 'centre', 'centro'],
        'centre.categories' => ['centre_categories', 'centre', ''],
        'centre.birthdays' => ['birthdays_title', 'birthdays', 'cumpleanos'],
        'centre.day' => ['centre_day', 'centre', ''],
        'centre.photoday' => ['centre_photoday', 'centre', ''],
        'centre.creative' => ['centre_creative', 'centre', ''],
        'centre.phrase' => ['centre_phrase', 'centre', ''],
        'centre.surprises' => ['centre_surprises', 'centre', ''],
        'centre.directions' => ['door_centre', 'touch', 'tactil'],
        'centre.about' => ['door_about', 'touch', 'tactil'],
        'birthdays.screens' => ['birthdays_screens', 'birthdays', 'cumpleanos'],
        'birthdays.moodle' => ['birthdays_moodle', 'birthdays', ''],
        'birthdays.add' => ['birthdays_add', 'birthdays', 'cumpleanos'],
        'birthdays.list' => ['', 'birthdays', 'cumpleanos'],
        'report.cuts' => ['report_cuts_title', 'report', ''],
        'report.touch' => ['report_touch', 'report', ''],
    ];

    /**
     * The map local_oksigeniahechauka_oks_ayudas() gives: name of the piece => titulo, cadena, enlace (the page of the
     * guide in the language of the panel) and pasos.
     *
     * @return array
     */
    public static function map(): array {
        global $CFG;
        $c = 'local_oksigeniahechauka';
        $lang = howto::lang();
        $pdf = '/local/oksigeniahechauka/docs/guia/hechauka-guia-' . $lang . '.pdf';
        $pages = [];
        if (is_readable($CFG->dirroot . $pdf)) {
            $all = json_decode((string) file_get_contents(__DIR__ . '/../../docs/guia/paginas.json'), true);
            $pages = $all[$lang] ?? [];
        }
        $map = [];
        foreach (self::PIECES as $name => [$title, $section, $walk]) {
            $one = ['cadena' => 'help:' . $name];
            if ($title !== '') {
                $one['titulo'] = get_string($title, $c);
            }
            if (!empty($pages[$section])) {
                $one['enlace'] = (new \moodle_url($pdf))->out(false) . '#page=' . (int) $pages[$section];
            }
            if ($walk !== '') {
                $one['pasos'] = '#pasos-' . $walk;
            }
            $map[$name] = $one;
        }
        return $map;
    }
}
