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

use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\writer;
use local_oksigeniahechauka\privacy\provider;

/**
 * «Sugerencias» and «No entiendo algo» of the common kit in the panel: the button beside the title of each page, the help
 * of each piece with a common name, and what is kept of a person.
 *
 * @package    local_oksigeniahechauka
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_oksigeniahechauka\local\pagehelp
 * @covers     \local_oksigeniahechauka\local\proposal
 * @covers     \local_oksigeniahechauka\privacy\suggestions
 */
#[\PHPUnit\Framework\Attributes\CoversClass(pagehelp::class)]
final class suggestions_test extends \advanced_testcase {
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    public function test_every_named_piece_is_on_a_page_and_has_its_help_in_both_languages(): void {
        global $CFG;
        $c = 'local_oksigeniahechauka';
        $templates = '';
        foreach (glob($CFG->dirroot . '/local/oksigeniahechauka/templates/*.mustache') as $file) {
            $templates .= file_get_contents($file);
        }
        preg_match_all('/data-oks-anchor="([a-z.]+)"/', $templates, $found);
        $this->assertEqualsCanonicalizing(array_keys(pagehelp::PIECES), array_values(array_unique($found[1])));
        $pages = json_decode(file_get_contents($CFG->dirroot . '/local/oksigeniahechauka/docs/guia/paginas.json'), true);
        $strings = [];
        foreach (['es', 'en'] as $lang) {
            $string = [];
            include($CFG->dirroot . '/local/oksigeniahechauka/lang/' . $lang . '/' . $c . '.php');
            $strings[$lang] = $string;
        }
        $helps = component_callback($c, 'oks_ayudas', [], []);
        $this->assertSame(array_keys(pagehelp::PIECES), array_keys($helps));
        foreach (pagehelp::PIECES as $piece => [$title, $section, $walk]) {
            $this->assertTrue(notes::named($piece), $piece);
            foreach ($strings as $lang => $string) {
                $this->assertGreaterThan(40, \core_text::strlen($string['help:' . $piece] ?? ''), "$lang $piece");
                $this->assertArrayHasKey($section, $pages[$lang], $piece);
            }
            $this->assertSame('help:' . $piece, $helps[$piece]['cadena']);
            if ($title !== '') {
                $this->assertSame(get_string($title, $c), $helps[$piece]['titulo'], $piece);
            }
            if ($walk !== '') {
                $this->assertContains($walk, howto::PIECES, $piece);
                $this->assertSame('#pasos-' . $walk, $helps[$piece]['pasos']);
            }
            $this->assertStringContainsString('hechauka-guia-', $helps[$piece]['enlace'], $piece);
        }
        // What «No entiendo algo» shows first, for a piece of the sheet of a screen.
        $help = notes::help($c, 'sheet.power');
        $this->assertSame(get_string('power', $c), $help['title']);
        $this->assertSame(get_string('help:sheet.power', $c), $help['text']);
        $this->assertStringEndsWith('#page=' . $pages['en']['sheet'], $help['url']);
        $this->assertFalse($help['own']);
        $this->assertNull(notes::help($c, 'sheet.nothinghere'));
    }

    public function test_the_button_beside_the_title_goes_to_the_kit_of_the_panel(): void {
        global $OUTPUT;
        $this->setAdminUser();
        $button = proposal::button('Tu centro');
        $this->assertSame('local_oksigeniahechauka_proposal_send', $button['service']);
        $this->assertSame('local_oksigeniahechauka_notes', $button['notesservice']);
        $this->assertSame(1, $button['keeper']);
        $walks = json_decode($button['howtos'], true);
        $this->assertSame(howto::PIECES, array_keys($walks['titles']));
        $html = $OUTPUT->render_from_template('local_oksigeniahechauka/proposal_button', $button);
        $this->assertStringContainsString('data-marandu-proposal="local_oksigeniahechauka"', $html);
        $this->assertStringContainsString('data-screen="Tu centro"', $html);
        $this->assertStringContainsString(get_string('proposal:button', 'local_oksigeniahechauka'), $html);
        // Whoever cannot propose does not see it.
        $this->setGuestUser();
        $this->assertFalse(proposal::button('Tu centro'));
    }

    public function test_the_tables_of_the_kit_are_there(): void {
        global $DB;
        $dbman = $DB->get_manager();
        foreach (['proposal', 'note', 'help'] as $table) {
            $this->assertTrue($dbman->table_exists('local_oksigeniahechauka_' . $table), $table);
        }
        $this->assertTrue($dbman->field_exists('local_oksigeniahechauka_proposal', 'anchors'));
    }

    public function test_what_someone_proposed_asked_or_pinned_is_exported_and_forgotten(): void {
        global $DB;
        $c = 'local_oksigeniahechauka';
        $person = $this->getDataGenerator()->create_user();
        $keeper = $this->getDataGenerator()->create_user();
        $now = time();
        $DB->insert_record(proposals::TABLE, (object) ['userid' => $person->id, 'component' => $c,
            'screen' => 'Tu centro', 'body' => 'Que el tiempo salga en grados y en el dibujo', 'status' => 'new', 'kind' => 'idea',
            'timecreated' => $now, 'timemodified' => $now]);
        $closed = $DB->insert_record(proposals::TABLE, (object) ['userid' => $keeper->id, 'component' => $c,
            'body' => 'Otra', 'status' => 'done', 'kind' => 'idea', 'doneby' => $person->id, 'remoteby' => $person->id,
            'timecreated' => $now, 'timemodified' => $now]);
        $answer = $DB->insert_record(notes::TABLE, (object) ['component' => $c, 'piece' => 'sheet.power',
            'label' => 'Horario de encendido', 'pagepath' => '/local/oksigeniahechauka/screen.php', 'kind' => 'answer',
            'body' => 'Pon el mismo horario que la tele.', 'questions' => json_encode([['text' => '¿Qué horas pongo?',
                'userid' => (int) $person->id], ['text' => '¿Y los sábados?', 'userid' => (int) $keeper->id]]), 'public' => 1,
            'adopted' => 0, 'userid' => $keeper->id, 'timecreated' => $now, 'timemodified' => $now]);
        $pinned = $DB->insert_record(notes::TABLE, (object) ['component' => $c, 'piece' => 'centre.phrase',
            'pagepath' => '/local/oksigeniahechauka/centre.php', 'kind' => 'centre', 'body' => 'La frase la decide dirección.',
            'public' => 1, 'adopted' => 0, 'userid' => $person->id, 'timecreated' => $now, 'timemodified' => $now]);
        $system = \context_system::instance();
        $contexts = provider::get_contexts_for_userid((int) $person->id);
        $this->assertContains((int) $system->id, array_map('intval', $contexts->get_contextids()));
        $userlist = new \core_privacy\local\request\userlist($system, $c);
        provider::get_users_in_context($userlist);
        $this->assertContains((int) $person->id, array_map('intval', $userlist->get_userids()));

        $approved = new approved_contextlist($person, $c, [$system->id]);
        provider::export_user_data($approved);
        $data = writer::with_context($system)->get_data([get_string('pluginname', $c), get_string('proposal:button', $c)]);
        $this->assertSame('Que el tiempo salga en grados y en el dibujo', $data->proposals[0]['text']);
        $this->assertSame('¿Qué horas pongo?', $data->doubts[0]['question']);
        $this->assertSame('La frase la decide dirección.', $data->notes[0]['text']);

        provider::delete_data_for_user($approved);
        $this->assertFalse($DB->record_exists(proposals::TABLE, ['userid' => $person->id]));
        $kept = $DB->get_record(proposals::TABLE, ['id' => $closed]);
        $this->assertNull($kept->doneby);
        $this->assertNull($kept->remoteby);
        // The note of the centre stays, without who; the doubt leaves the answer, which keeps the other one.
        $this->assertNull($DB->get_field(notes::TABLE, 'userid', ['id' => $pinned]));
        $questions = json_decode($DB->get_field(notes::TABLE, 'questions', ['id' => $answer]), true);
        $this->assertSame([(int) $keeper->id], array_column($questions, 'userid'));
        $this->assertFalse(\local_oksigeniahechauka\privacy\suggestions::has_data((int) $person->id));
    }
}
