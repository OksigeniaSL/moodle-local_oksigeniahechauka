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

namespace local_oksigeniahechauka\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\transform;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use local_oksigeniahechauka\local\notes;
use local_oksigeniahechauka\local\proposals;

/**
 * What the suggestions keep of a person (the piece of the common kit, «Sugerencias» and «No entiendo algo»): their
 * proposals with the picture of the screen, the notes they pinned and the doubts they asked. All of it lives in the
 * system context.
 *
 * @package    local_oksigeniahechauka
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class suggestions {
    /** @var string The plugin. */
    const C = 'local_oksigeniahechauka';

    /**
     * The tables and where a suggestion goes when it is passed to Oksigenia.
     *
     * @param collection $collection
     */
    public static function metadata(collection $collection): void {
        $collection->add_database_table(proposals::TABLE, [
            'userid' => 'privacy:metadata:proposal:userid',
            'body' => 'privacy:metadata:proposal:body',
            'pageurl' => 'privacy:metadata:proposal:pageurl',
            'doneby' => 'privacy:metadata:proposal:doneby',
            'note' => 'privacy:metadata:proposal:note',
            'remoteby' => 'privacy:metadata:proposal:remoteby',
            'browser' => 'privacy:metadata:proposal:browser',
            'anchors' => 'privacy:metadata:proposal:anchors',
            'timecreated' => 'privacy:metadata:proposal:timecreated',
        ], 'privacy:metadata:proposal');
        $collection->add_database_table(notes::TABLE, [
            'userid' => 'privacy:metadata:note:userid',
            'body' => 'privacy:metadata:note:body',
            'questions' => 'privacy:metadata:note:questions',
        ], 'privacy:metadata:note');
        $collection->add_database_table(notes::HELP, [
            'userid' => 'privacy:metadata:help:userid',
            'body' => 'privacy:metadata:help:body',
        ], 'privacy:metadata:help');
        $collection->add_external_location_link('proposalreceiver', [
            'body' => 'privacy:metadata:proposalreceiver:body',
            'pageurl' => 'privacy:metadata:proposalreceiver:pageurl',
            'browser' => 'privacy:metadata:proposalreceiver:browser',
            'image' => 'privacy:metadata:proposalreceiver:image',
        ], 'privacy:metadata:proposalreceiver');
    }

    /**
     * Whether the person has anything here.
     *
     * @param int $userid
     * @return bool
     */
    public static function has_data(int $userid): bool {
        global $DB;
        return $DB->record_exists_select(proposals::TABLE, 'userid = ? OR doneby = ? OR remoteby = ?', [$userid, $userid, $userid])
            || $DB->record_exists(notes::TABLE, ['userid' => $userid])
            || $DB->record_exists(notes::HELP, ['userid' => $userid])
            || self::asked_in($userid);
    }

    /**
     * The people with something here, for the system context.
     *
     * @param userlist $userlist
     */
    public static function add_users(userlist $userlist): void {
        global $DB;
        $userlist->add_from_sql('userid', 'SELECT userid FROM {' . proposals::TABLE . '}', []);
        $userlist->add_from_sql('doneby', 'SELECT doneby FROM {' . proposals::TABLE . '} WHERE doneby > 0', []);
        $userlist->add_from_sql('remoteby', 'SELECT remoteby FROM {' . proposals::TABLE . '} WHERE remoteby > 0', []);
        $userlist->add_from_sql('userid', 'SELECT userid FROM {' . notes::TABLE . '} WHERE userid > 0', []);
        $userlist->add_from_sql('userid', 'SELECT userid FROM {' . notes::HELP . '} WHERE userid > 0', []);
        $asked = [];
        foreach ($DB->get_records_select(notes::TABLE, 'questions IS NOT NULL', null, '', 'id, questions') as $note) {
            foreach ((array) json_decode((string) $note->questions, true) as $question) {
                if (!empty($question['userid'])) {
                    $asked[(int) $question['userid']] = true;
                }
            }
        }
        $userlist->add_users(array_keys($asked));
    }

    /**
     * Export what the person proposed, pinned and asked.
     *
     * @param int $userid
     */
    public static function export(int $userid): void {
        global $DB;
        $proposals = array_values(array_map(fn($one) => [
            'screen' => (string) $one->screen,
            'url' => (string) $one->pageurl,
            'kind' => (string) $one->kind,
            'text' => $one->body,
            'status' => $one->status,
            'time' => transform::datetime($one->timecreated),
        ], $DB->get_records(proposals::TABLE, ['userid' => $userid], 'id')));
        $notes = array_values(array_map(fn($one) => [
            'piece' => (string) $one->label,
            'text' => $one->body,
            'time' => transform::datetime($one->timecreated),
        ], $DB->get_records(notes::TABLE, ['userid' => $userid], 'id')));
        $asked = [];
        foreach ($DB->get_records_select(notes::TABLE, 'questions IS NOT NULL', null, 'id') as $note) {
            foreach ((array) json_decode((string) $note->questions, true) as $question) {
                if ((int) ($question['userid'] ?? 0) === $userid) {
                    $asked[] = ['piece' => (string) $note->label, 'question' => (string) ($question['text'] ?? ''),
                        'answer' => $note->body];
                }
            }
        }
        if (!$proposals && !$notes && !$asked) {
            return;
        }
        writer::with_context(\context_system::instance())->export_data(
            [get_string('pluginname', self::C), get_string('proposal:button', self::C)],
            (object) ['proposals' => $proposals, 'notes' => $notes, 'doubts' => $asked]
        );
    }

    /**
     * Everything, for everyone: the system context is going.
     */
    public static function delete_all(): void {
        global $DB;
        get_file_storage()->delete_area_files(\context_system::instance()->id, self::C, proposals::AREA);
        $DB->delete_records(proposals::TABLE);
        $DB->delete_records(notes::TABLE);
        $DB->delete_records(notes::HELP);
    }

    /**
     * What is a person's: their proposals go, with their pictures; the notes they pinned or answered stay for the centre,
     * without who; their questions leave the notes; and those they closed or passed to Oksigenia stay, without who did it.
     *
     * @param int[] $userids
     */
    public static function delete_users(array $userids): void {
        global $DB;
        if (!$userids) {
            return;
        }
        $userids = array_map('intval', $userids);
        [$insql, $params] = $DB->get_in_or_equal($userids);
        $fs = get_file_storage();
        $systemid = \context_system::instance()->id;
        foreach ($DB->get_fieldset_select(proposals::TABLE, 'id', "userid $insql", $params) as $proposalid) {
            $fs->delete_area_files($systemid, self::C, proposals::AREA, (int) $proposalid);
        }
        $DB->delete_records_select(proposals::TABLE, "userid $insql", $params);
        $DB->set_field_select(proposals::TABLE, 'doneby', null, "doneby $insql", $params);
        $DB->set_field_select(proposals::TABLE, 'remoteby', null, "remoteby $insql", $params);
        $DB->set_field_select(notes::TABLE, 'userid', null, "userid $insql", $params);
        $DB->set_field_select(notes::HELP, 'userid', null, "userid $insql", $params);
        foreach ($DB->get_records_select(notes::TABLE, 'questions IS NOT NULL') as $note) {
            $questions = (array) json_decode((string) $note->questions, true);
            $kept = array_values(array_filter($questions, fn($q) => !in_array((int) ($q['userid'] ?? 0), $userids, true)));
            if (count($kept) !== count($questions)) {
                $DB->set_field(notes::TABLE, 'questions', json_encode($kept, JSON_UNESCAPED_UNICODE), ['id' => $note->id]);
            }
        }
    }

    /**
     * Whether the person asked a doubt answered in a note.
     *
     * @param int $userid
     * @return bool
     */
    protected static function asked_in(int $userid): bool {
        global $DB;
        foreach ($DB->get_records_select(notes::TABLE, 'questions IS NOT NULL', null, '', 'id, questions') as $note) {
            foreach ((array) json_decode((string) $note->questions, true) as $question) {
                if ((int) ($question['userid'] ?? 0) === $userid) {
                    return true;
                }
            }
        }
        return false;
    }
}
