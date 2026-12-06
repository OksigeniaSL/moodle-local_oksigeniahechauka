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

namespace local_oksigeniahechauka;

use local_oksigeniahechauka\local\alerts;

/**
 * The warning when a screen stops answering: once, within its hours; and when it comes back, a mail and the bell clear.
 *
 * @package    local_oksigeniahechauka
 * @category   test
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_oksigeniahechauka\local\alerts
 */
#[\PHPUnit\Framework\Attributes\CoversClass(alerts::class)]
final class alerts_test extends \advanced_testcase {
    /**
     * A paired screen.
     *
     * @param string $name
     * @param array $fields
     * @return int
     */
    protected function screen(string $name, array $fields = []): int {
        global $DB;
        return (int) $DB->insert_record('local_oksigeniahechauka_screen', (object) ($fields + ['name' => $name,
            'template' => 'zones', 'theme' => 'site', 'keyhash' => sha1($name), 'alerts' => 1, 'alerted' => 0,
            'timecreated' => 1, 'timemodified' => 1]));
    }

    /**
     * A moment on the site clock.
     *
     * @param string $when
     * @return int
     */
    protected function moment(string $when): int {
        return (new \DateTime($when, new \DateTimeZone('Europe/Madrid')))->getTimestamp();
    }

    /**
     * Someone who runs the screens.
     *
     * @return \stdClass
     */
    protected function manager(): \stdClass {
        global $DB;
        $user = $this->getDataGenerator()->create_user();
        role_assign($DB->get_field('role', 'id', ['shortname' => 'manager']), $user->id, \context_system::instance());
        return $user;
    }

    /**
     * A warning in the bell, as a notification sent for some screens.
     *
     * @param int $userid
     * @param int[]|null $screens Null for one from before the warnings said their screens.
     * @param string $component
     * @return int
     */
    protected function notice(int $userid, ?array $screens, string $component = 'local_oksigeniahechauka'): int {
        global $DB;
        return (int) $DB->insert_record('notifications', (object) ['useridfrom' => \core_user::NOREPLY_USER,
            'useridto' => $userid, 'subject' => 'Down', 'fullmessage' => 'Down', 'fullmessageformat' => FORMAT_PLAIN,
            'fullmessagehtml' => '', 'smallmessage' => 'Down', 'component' => $component, 'eventtype' => 'screendown',
            'timecreated' => 1, 'customdata' => $screens === null ? null : json_encode(['screens' => $screens])]);
    }

    /**
     * Down for half an hour: one warning to whoever runs the screens. When it comes back, a mail, and the warning leaves
     * the bell.
     */
    public function test_down_and_back(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setTimezone('Europe/Madrid');
        $manager = $this->manager();
        $now = $this->moment('2026-11-02 10:00');
        $id = $this->screen('Library', ['lastseen' => $now - 60]);
        $sink = $this->redirectMessages();

        $this->assertSame(['down' => 0, 'back' => 0], alerts::check($now));
        $this->assertSame(['down' => 0, 'back' => 0], alerts::check($now + 1200));
        $this->assertSame(['down' => 1, 'back' => 0], alerts::check($now + 1900));
        $this->assertSame(['down' => 0, 'back' => 0], alerts::check($now + 2400));
        $messages = $sink->get_messages();
        $this->assertCount(1, $messages);
        $this->assertEquals($manager->id, $messages[0]->useridto);
        $this->assertSame('screendown', $messages[0]->eventtype);
        $this->assertStringContainsString('Library', $messages[0]->subject);
        $this->assertSame(['screens' => [$id]], json_decode($messages[0]->customdata, true));

        // The sink reads what it catches: the one in the bell is put back by hand.
        $bell = $this->notice((int) $manager->id, [$id]);
        $DB->set_field('local_oksigeniahechauka_screen', 'lastseen', $now + 2500, ['id' => $id]);
        $this->assertSame(['down' => 0, 'back' => 1], alerts::check($now + 2550));
        $messages = $sink->get_messages();
        $this->assertCount(2, $messages);
        $this->assertSame('screenback', $messages[1]->eventtype);
        $this->assertEquals(0, $DB->get_field('local_oksigeniahechauka_screen', 'alerted', ['id' => $id]));
        $this->assertNotEmpty($DB->get_field('notifications', 'timeread', ['id' => $bell]));
    }

    /**
     * Not outside its hours, not when it has only just reached them, not when its warning is off, not when it has
     * no key.
     */
    public function test_quiet(): void {
        $this->resetAfterTest();
        $this->setTimezone('Europe/Madrid');
        $this->manager();
        $power = json_encode([['days' => [1, 2, 3, 4, 5], 'on' => '07:30', 'off' => '18:30']]);
        $friday = $this->moment('2026-11-06 18:29');
        $this->screen('Hall', ['lastseen' => $friday, 'power' => $power]);
        $this->screen('Gym', ['lastseen' => $friday, 'power' => $power, 'alerts' => 0]);
        $this->screen('Old', ['lastseen' => $friday, 'power' => $power, 'keyhash' => null]);
        $sink = $this->redirectMessages();

        $this->assertSame(['down' => 0, 'back' => 0], alerts::check($this->moment('2026-11-06 22:00')));
        $this->assertSame(['down' => 0, 'back' => 0], alerts::check($this->moment('2026-11-09 07:40')));
        $this->assertSame(['down' => 0, 'back' => 0], alerts::check($this->moment('2026-11-09 07:55')));
        $this->assertSame(['down' => 1, 'back' => 0], alerts::check($this->moment('2026-11-09 08:01')));
        $this->assertCount(1, $sink->get_messages());
    }

    /**
     * A screen whose own timer puts it off a little before the hours in its sheet end, or puts it on a little after they
     * begin, is not a warning.
     */
    public function test_a_timer_a_little_off(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setTimezone('Europe/Madrid');
        $this->manager();
        $power = json_encode([['days' => [1, 2, 3, 4, 5], 'on' => '07:05', 'off' => '16:25']]);
        $id = $this->screen('Office', ['lastseen' => $this->moment('2026-11-06 16:00'), 'power' => $power]);
        $sink = $this->redirectMessages();

        $this->assertSame(['down' => 0, 'back' => 0], alerts::check($this->moment('2026-11-06 16:20')));
        $this->assertSame(['down' => 0, 'back' => 0], alerts::check($this->moment('2026-11-06 16:30')));
        $this->assertSame(['down' => 0, 'back' => 0], alerts::check($this->moment('2026-11-09 07:25')));
        $DB->set_field('local_oksigeniahechauka_screen', 'lastseen', $this->moment('2026-11-09 07:24'), ['id' => $id]);
        $this->assertSame(['down' => 0, 'back' => 0], alerts::check($this->moment('2026-11-09 07:40')));
        $this->assertCount(0, $sink->get_messages());
    }

    /**
     * A warning leaves the bell when all its screens answer again; the ones from before, and those of others, stay.
     */
    public function test_the_bell(): void {
        global $DB;
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $back = $this->screen('Library');
        $down = $this->screen('Hall', ['alerted' => 5]);
        $one = $this->notice((int) $user->id, [$back]);
        $both = $this->notice((int) $user->id, [$back, $down]);
        $other = $this->notice((int) $user->id, [$down]);
        $before = $this->notice((int) $user->id, null);
        $foreign = $this->notice((int) $user->id, [$back], 'local_other');
        $read = fn(int $id): bool => !empty($DB->get_field('notifications', 'timeread', ['id' => $id]));

        $this->assertSame(1, alerts::settle(100));
        $this->assertTrue($read($one));
        $this->assertFalse($read($both));
        $this->assertFalse($read($other));

        $DB->set_field('local_oksigeniahechauka_screen', 'alerted', 0, ['id' => $down]);
        $this->assertSame(2, alerts::settle(200));
        $this->assertTrue($read($both));
        $this->assertTrue($read($other));
        $this->assertFalse($read($before));
        $this->assertFalse($read($foreign));
    }

    /**
     * A screen that still answers but paints nothing counts as down, with its agent or without one; and only what is known is kept.
     */
    public function test_a_frozen_picture(): void {
        $this->assertFalse(\local_oksigeniahechauka\local\screens::frozen(['on' => true, 'stalled' => 40]));
        $this->assertTrue(\local_oksigeniahechauka\local\screens::frozen(['on' => true, 'stalled' => 300]));
        $this->assertFalse(\local_oksigeniahechauka\local\screens::frozen(['on' => false, 'stalled' => 900]));
        $this->assertTrue(\local_oksigeniahechauka\local\screens::frozen(['device' => ['frozen' => true]]));
        $kept = \local_oksigeniahechauka\local\screens::clean_beat(['stalled' => 5, 'device' => ['frozen' => false,
            'tv' => 'standby', 'temp' => 58.4, 'nonsense' => 'x', 'last_reboot' => '2026-11-02 frozen picture again']]);
        $this->assertSame(5, $kept['stalled']);
        $this->assertSame('standby', $kept['device']['tv']);
        $this->assertArrayNotHasKey('nonsense', $kept['device']);
        $this->assertArrayNotHasKey('frozen', $kept['device']);
        $this->assertArrayNotHasKey('touch', $kept);
    }

    /**
     * What a touch screen says about its touches is kept, inside the page and short; nothing more.
     */
    public function test_the_touches(): void {
        $kept = \local_oksigeniahechauka\local\screens::clean_beat(['touch' => ['points' => 10, 'pointer' => true,
            'ratio' => 2.004, 'events' => ['pointerdown' => 3, 'touchstart' => '2', 'other' => 9],
            'last' => ['type' => 'pointerdown', 'kind' => 'touch', 'x' => 1.7, 'y' => 0.256, 'extra' => 'x']]]);
        $this->assertSame(['points' => 10, 'pointer' => true, 'ratio' => 2.0,
            'events' => ['pointerdown' => 3, 'touchstart' => 2, 'mousedown' => 0, 'pointercancel' => 0, 'click' => 0],
            'last' => ['type' => 'pointerdown', 'kind' => 'touch', 'x' => 1.0, 'y' => 0.26]], $kept['touch']);
        $video = \local_oksigeniahechauka\local\screens::clean_beat(['video' => ['way' => 'memory', 'moved' => 4, 'stuck' => '1',
            'rest' => 1, 'extra' => 'x']]);
        $this->assertSame(['way' => 'memory', 'moved' => 4, 'stuck' => 1, 'rest' => true], $video['video']);
        $this->assertArrayNotHasKey('video', \local_oksigeniahechauka\local\screens::clean_beat([]));
        $quiet = \local_oksigeniahechauka\local\screens::clean_beat(['touch' => ['points' => 0, 'pointer' => false,
            'ratio' => 1]]);
        $this->assertSame(['points' => 0, 'pointer' => false, 'ratio' => 1.0], $quiet['touch']);
    }
}
