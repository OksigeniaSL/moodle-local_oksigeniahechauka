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
 * Upgrades of local_oksigeniahechauka.
 *
 * @package    local_oksigeniahechauka
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Brings the tables of an older version up to this one.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_local_oksigeniahechauka_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();

    if ($oldversion < 2026103102) {
        // Warning when a screen goes down.
        $table = new xmldb_table('local_oksigeniahechauka_screen');
        $field = new xmldb_field('alerts', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '1', 'lastip');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        $field = new xmldb_field('alerted', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'alerts');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026103102, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026103106) {
        // What a screen does at its next heartbeat: reload, from the panel.
        $table = new xmldb_table('local_oksigeniahechauka_screen');
        $field = new xmldb_field('command', XMLDB_TYPE_CHAR, '20', null, null, null, null, 'alerted');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026103106, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026103107) {
        // The sound of a screen.
        $table = new xmldb_table('local_oksigeniahechauka_screen');
        $field = new xmldb_field('sound', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'command');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        // The events of the agendas.
        $table = new xmldb_table('local_oksigeniahechauka_calevent');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('itemid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('uid', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $table->add_field('title', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $table->add_field('detail', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $table->add_field('timestart', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timeend', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('allday', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0');
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('itemid', XMLDB_KEY_FOREIGN, ['itemid'], 'local_oksigeniahechauka_item', ['id']);
        $table->add_index('timestart', XMLDB_INDEX_NOTUNIQUE, ['timestart']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026103107, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026103108) {
        // Where each item goes is asked at every request of a screen: indexes for its groups and screens.
        $table = new xmldb_table('local_oksigeniahechauka_target');
        foreach (['groupid', 'screenid'] as $name) {
            $index = new xmldb_index($name, XMLDB_INDEX_NOTUNIQUE, [$name]);
            if (!$dbman->index_exists($table, $index)) {
                $dbman->add_index($table, $index);
            }
        }
        upgrade_plugin_savepoint(true, 2026103108, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026110100) {
        // Who made each item, so who publishes only in some groups changes only what they made. Until now, whoever
        // changed it last.
        $table = new xmldb_table('local_oksigeniahechauka_item');
        $field = new xmldb_field('createdby', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'targetall');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
            $DB->execute('UPDATE {local_oksigeniahechauka_item} SET createdby = usermodified');
        }
        // The two roles to run the screens without being administrators. Moodle stores the new capabilities after the
        // upgrade steps (and the old «manage» goes, its permissions copied to the four new ones): the roles need them now.
        update_capabilities('local_oksigeniahechauka');
        \local_oksigeniahechauka\local\access::create_roles();
        upgrade_plugin_savepoint(true, 2026110100, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026110200) {
        // The four fixed stage colours become the centre's own categories (each centre names its parts); the colours a
        // site had chosen are kept as its first categories, to be named in «Tu centro».
        $c = 'local_oksigeniahechauka';
        $list = [];
        for ($i = 1; $i <= 4; $i++) {
            $colour = (string) get_config($c, 'colour' . $i);
            if (preg_match('/^#[0-9a-fA-F]{6}$/', $colour)) {
                $list[] = ['id' => 'c' . $i, 'name' => get_string('category_n', $c, $i), 'colour' => $colour, 'words' => [],
                    'coursecat' => 0];
            }
            unset_config('colour' . $i, $c);
        }
        if ($list && !get_config($c, 'categories')) {
            set_config('categories', json_encode($list), $c);
        }
        // The old form gave every event the first of the four colours by default: not a choice anyone made. Events and
        // agendas go by their words until someone chooses a category for them.
        foreach ($DB->get_records_select('local_oksigeniahechauka_item', "type IN ('event', 'agenda')") as $item) {
            $data = json_decode((string) $item->data, true) ?: [];
            if (array_key_exists('color', $data)) {
                unset($data['color']);
                $DB->set_field('local_oksigeniahechauka_item', 'data', json_encode($data), ['id' => $item->id]);
            }
        }
        upgrade_plugin_savepoint(true, 2026110200, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026110202) {
        // A third role, «Publishes on every screen»: what an office needs, without running the screens.
        \local_oksigeniahechauka\local\access::create_roles();
        upgrade_plugin_savepoint(true, 2026110202, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026110204) {
        // What each screen is for (informative, showcase or mixed), and another use at some hours; a screen of
        // pictures alone becomes a showcase.
        $table = new xmldb_table('local_oksigeniahechauka_screen');
        $field = new xmldb_field('screenuse', XMLDB_TYPE_CHAR, '10', null, XMLDB_NOTNULL, null, 'info', 'sound');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        $field = new xmldb_field('useplan', XMLDB_TYPE_TEXT, null, null, null, null, null, 'screenuse');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        $DB->set_field('local_oksigeniahechauka_screen', 'screenuse', 'showcase', ['template' => 'full']);
        upgrade_plugin_savepoint(true, 2026110204, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026110205) {
        // From where each screen is read (3, 5 or 8 m) and whether it is behind glass: the size of its letters.
        $table = new xmldb_table('local_oksigeniahechauka_screen');
        $field = new xmldb_field('distance', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '3', 'useplan');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        $field = new xmldb_field('glass', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'distance');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026110205, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026110207) {
        // Surprises: the centre turns them on; each screen can do without them.
        $table = new xmldb_table('local_oksigeniahechauka_screen');
        $field = new xmldb_field('surprises', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '1', 'glass');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026110207, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026110300) {
        // The birthdays kept in the panel.
        $table = new xmldb_table('local_oksigeniahechauka_birthday');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('name', XMLDB_TYPE_CHAR, '120', null, XMLDB_NOTNULL, null, null);
        $table->add_field('groupname', XMLDB_TYPE_CHAR, '60', null, null, null, null);
        $table->add_field('month', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, null);
        $table->add_field('day', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, null);
        $table->add_field('usermodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_index('monthday', XMLDB_INDEX_NOTUNIQUE, ['month', 'day']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026110300, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026110302) {
        // A group of screens can be linked to a course category.
        $table = new xmldb_table('local_oksigeniahechauka_group');
        $field = new xmldb_field('coursecat', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'name');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026110302, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026110304) {
        // The days and the cuts of each screen, for the monthly report.
        $table = new xmldb_table('local_oksigeniahechauka_stat');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('screenid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('day', XMLDB_TYPE_CHAR, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('due', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('up', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('tvon', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('tvoff', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('played', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('screenid', XMLDB_KEY_FOREIGN, ['screenid'], 'local_oksigeniahechauka_screen', ['id']);
        $table->add_index('screenday', XMLDB_INDEX_UNIQUE, ['screenid', 'day']);
        $table->add_index('day', XMLDB_INDEX_NOTUNIQUE, ['day']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }
        $table = new xmldb_table('local_oksigeniahechauka_cut');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('screenid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('started', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('ended', XMLDB_TYPE_INTEGER, '10', null, null, null, null);
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('screenid', XMLDB_KEY_FOREIGN, ['screenid'], 'local_oksigeniahechauka_screen', ['id']);
        $table->add_index('started', XMLDB_INDEX_NOTUNIQUE, ['started']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026110304, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026110305) {
        // Someone on the birthdays list can have the ID number of Moodle, often the one of enrolment.
        $table = new xmldb_table('local_oksigeniahechauka_birthday');
        $field = new xmldb_field('idnumber', XMLDB_TYPE_CHAR, '100', null, null, null, null, 'groupname');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026110305, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026110704) {
        // Someone on the birthdays list linked to their Moodle account, and the list kept up to date from Cifra.
        $table = new xmldb_table('local_oksigeniahechauka_birthday');
        foreach (
            [
            new xmldb_field('userid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, 'idnumber'),
            new xmldb_field('source', XMLDB_TYPE_CHAR, '10', null, null, null, null, 'userid'),
            new xmldb_field('sourcekey', XMLDB_TYPE_CHAR, '64', null, null, null, null, 'source'),
            ] as $field
        ) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }
        foreach (
            [new xmldb_index('userid', XMLDB_INDEX_NOTUNIQUE, ['userid']),
                new xmldb_index('sourcekey', XMLDB_INDEX_NOTUNIQUE, ['source', 'sourcekey'])] as $index
        ) {
            if (!$dbman->index_exists($table, $index)) {
                $dbman->add_index($table, $index);
            }
        }
        upgrade_plugin_savepoint(true, 2026110704, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026110801) {
        // The short link of each web a screen shows as a QR code, and its QR when the shortener draws them.
        $table = new xmldb_table('local_oksigeniahechauka_link');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('urlhash', XMLDB_TYPE_CHAR, '40', null, XMLDB_NOTNULL, null, null);
        $table->add_field('url', XMLDB_TYPE_TEXT, null, null, XMLDB_NOTNULL, null, null);
        $table->add_field('short', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $table->add_field('qrsvg', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('qrdone', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timeseen', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timetried', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_index('urlhash', XMLDB_INDEX_UNIQUE, ['urlhash']);
        $table->add_index('timeseen', XMLDB_INDEX_NOTUNIQUE, ['timeseen']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026110801, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026110806) {
        // The list written before people were linked to their accounts: linked now, by the rules of every night.
        \local_oksigeniahechauka\local\birthdays::relink();
        upgrade_plugin_savepoint(true, 2026110806, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026111100) {
        // Someone of the list linked to another person with the same surnames the other way round: unlinked, and the list
        // looks again for the right account.
        \local_oksigeniahechauka\local\birthdays::unlink_misread();
        \local_oksigeniahechauka\local\birthdays::relink();
        upgrade_plugin_savepoint(true, 2026111100, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026111200) {
        // The place each screen is in (a library, a canteen), with its opening hours: the screen says whether it is open.
        $table = new xmldb_table('local_oksigeniahechauka_screen');
        $field = new xmldb_field('place', XMLDB_TYPE_TEXT, null, null, null, null, null, 'useplan');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026111200, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026111304) {
        // Two new Surprises, the frog and the robin: they join a centre that had chosen every one of the others; one that
        // left someone out chose, and keeps its choice.
        $who = get_config('local_oksigeniahechauka', 'surprisewho');
        $before = ['gusanito', 'abeja', 'mosca', 'arana', 'pulpo', 'pezglobo', 'geco'];
        if ($who !== false && !array_diff($before, explode(',', (string) $who))) {
            $all = array_unique(array_merge(explode(',', (string) $who), ['rana', 'petirrojo']));
            set_config('surprisewho', implode(',', $all), 'local_oksigeniahechauka');
        }
        upgrade_plugin_savepoint(true, 2026111304, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026111306) {
        // A screen by the canteen: while it serves, every menu of the day comes every other slide.
        $table = new xmldb_table('local_oksigeniahechauka_screen');
        $field = new xmldb_field('canteen', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'surprises');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026111306, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026111700) {
        // Two new Surprises that fly across, the witch and the grandfather on his carpet: as the frog and the robin, they
        // join a centre that had chosen every one of the others.
        $who = get_config('local_oksigeniahechauka', 'surprisewho');
        $before = ['gusanito', 'abeja', 'mosca', 'arana', 'pulpo', 'pezglobo', 'geco', 'rana', 'petirrojo'];
        if ($who !== false && !array_diff($before, explode(',', (string) $who))) {
            $all = array_unique(array_merge(explode(',', (string) $who), ['bruja', 'abuelo']));
            set_config('surprisewho', implode(',', $all), 'local_oksigeniahechauka');
        }
        upgrade_plugin_savepoint(true, 2026111700, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026111801) {
        // The screen people touch, at the door of a centre: whether a screen is one, and its doors.
        $table = new xmldb_table('local_oksigeniahechauka_screen');
        $fields = [
            new xmldb_field('touch', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'canteen'),
            new xmldb_field('doors', XMLDB_TYPE_CHAR, '255', null, null, null, null, 'touch'),
        ];
        foreach ($fields as $field) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }
        upgrade_plugin_savepoint(true, 2026111801, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026112000) {
        // The ladybird and the bat, new Surprises that come down from the top edge: as the others, they join a centre that
        // had chosen every one of the others.
        $who = get_config('local_oksigeniahechauka', 'surprisewho');
        $before = ['gusanito', 'abeja', 'mosca', 'arana', 'pulpo', 'pezglobo', 'geco', 'rana', 'petirrojo', 'bruja', 'abuelo'];
        if ($who !== false && !array_diff($before, explode(',', (string) $who))) {
            $all = array_unique(array_merge(explode(',', (string) $who), ['mariquita', 'murcielago']));
            set_config('surprisewho', implode(',', $all), 'local_oksigeniahechauka');
        }
        upgrade_plugin_savepoint(true, 2026112000, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026112100) {
        // The chameleon and the mother duck with her ducklings: as the others, they join a centre that had chosen every one
        // of the others.
        $who = get_config('local_oksigeniahechauka', 'surprisewho');
        $before = ['gusanito', 'abeja', 'mosca', 'arana', 'pulpo', 'pezglobo', 'geco', 'rana', 'petirrojo', 'bruja', 'abuelo',
            'mariquita', 'murcielago'];
        if ($who !== false && !array_diff($before, explode(',', (string) $who))) {
            $all = array_unique(array_merge(explode(',', (string) $who), ['camaleon', 'patos']));
            set_config('surprisewho', implode(',', $all), 'local_oksigeniahechauka');
        }
        upgrade_plugin_savepoint(true, 2026112100, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026112101) {
        // The ducks in the rain come only while it rains, as the rain: a centre that asked for the rain gets them too.
        $who = get_config('local_oksigeniahechauka', 'surprisewho');
        if ($who !== false && in_array('lluvia', explode(',', (string) $who))) {
            $all = array_unique(array_merge(explode(',', (string) $who), ['patoslluvia']));
            set_config('surprisewho', implode(',', $all), 'local_oksigeniahechauka');
        }
        upgrade_plugin_savepoint(true, 2026112101, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026112200) {
        // Where each new code was asked from (a hash): nobody without an account keeps the centre from naming screens.
        $table = new xmldb_table('local_oksigeniahechauka_pair');
        $field = new xmldb_field('fromhash', XMLDB_TYPE_CHAR, '64', null, null, null, null, 'timeexpires');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026112200, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026112800) {
        // «Sugerencias» and «No entiendo algo», the piece of the common kit: the proposals, the notes and the helps.
        foreach (['proposal', 'note', 'help'] as $name) {
            if (!$dbman->table_exists('local_oksigeniahechauka_' . $name)) {
                $dbman->install_one_table_from_xmldb_file(__DIR__ . '/install.xml', 'local_oksigeniahechauka_' . $name);
            }
        }
        upgrade_plugin_savepoint(true, 2026112800, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026112902) {
        // The creatives: what each piece of the collection did in this centre.
        if (!$dbman->table_exists('local_oksigeniahechauka_creative')) {
            $dbman->install_one_table_from_xmldb_file(__DIR__ . '/install.xml', 'local_oksigeniahechauka_creative');
        }
        upgrade_plugin_savepoint(true, 2026112902, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026112903) {
        // The first day of a run may be empty: a CHAR NOT NULL with an empty default is not valid XMLDB.
        $table = new xmldb_table('local_oksigeniahechauka_creative');
        $field = new xmldb_field('runday', XMLDB_TYPE_CHAR, '10', null, null, null, null, 'lastday');
        if ($dbman->field_exists($table, $field)) {
            $dbman->change_field_notnull($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026112903, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026112904) {
        // The paper crane: as the others, it joins a centre that had chosen every one of the others.
        $who = get_config('local_oksigeniahechauka', 'surprisewho');
        $before = ['gusanito', 'abeja', 'mosca', 'arana', 'pulpo', 'pezglobo', 'geco', 'rana', 'petirrojo', 'bruja', 'abuelo',
            'mariquita', 'murcielago', 'camaleon', 'patos'];
        if ($who !== false && !array_diff($before, explode(',', (string) $who))) {
            $all = array_unique(array_merge(explode(',', (string) $who), ['grulla']));
            set_config('surprisewho', implode(',', $all), 'local_oksigeniahechauka');
        }
        upgrade_plugin_savepoint(true, 2026112904, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026112905) {
        // The paper boat comes only while it rains: a centre that asked for the rain, or the ducks in it, gets it too.
        $who = get_config('local_oksigeniahechauka', 'surprisewho');
        if ($who !== false && array_intersect(['lluvia', 'patoslluvia'], explode(',', (string) $who))) {
            $all = array_unique(array_merge(explode(',', (string) $who), ['barquito']));
            set_config('surprisewho', implode(',', $all), 'local_oksigeniahechauka');
        }
        upgrade_plugin_savepoint(true, 2026112905, 'local', 'oksigeniahechauka');
    }

    if ($oldversion < 2026120600) {
        // The warnings of a screen that does not answer leave the bell when it comes back. The ones sent before do not
        // say which screens they were about, and are old news: read.
        $DB->set_field_select(
            'notifications',
            'timeread',
            time(),
            'timeread IS NULL AND component = :c AND eventtype = :e',
            ['c' => 'local_oksigeniahechauka', 'e' => 'screendown']
        );
        upgrade_plugin_savepoint(true, 2026120600, 'local', 'oksigeniahechauka');
    }

    return true;
}
