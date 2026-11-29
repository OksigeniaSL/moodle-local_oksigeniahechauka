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
 * «The creatives»: which pieces come out each day (the new ones first, their days in a row, their rest), the index once
 * an hour with today's files on the server, and the items of the contract. Example data; the collection's answers are
 * mocked.
 *
 * @package    local_oksigeniahechauka
 * @category   test
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_oksigeniahechauka\local\creatives
 */
#[\PHPUnit\Framework\Attributes\CoversClass(creatives::class)]
final class creatives_test extends \advanced_testcase {
    /**
     * A piece of example.
     *
     * @param string $id
     * @param string $rhythm
     * @param string $theme
     * @param string $season
     * @return array
     */
    protected function piece(string $id, string $rhythm = 'se-queda', string $theme = 'tierra', string $season = ''): array {
        return ['id' => $id, 'serie' => 'pizarra', 'titulo' => ['es' => 'por qué ' . $id, 'en' => 'why ' . $id],
            'tema' => $theme, 'ritmo' => $rhythm, 'epoca' => $season, 'segundos' => 18, 'h' => 'videos/' . $id . '-h.mp4'];
    }

    /**
     * The days from one to another, each with the pieces on: as the task would choose them, day after day.
     *
     * @param array $pieces by id
     * @param string $from «YYYY-MM-DD»
     * @param int $days
     * @param array $history
     * @return array [array date => ids, array history]
     */
    protected function run_days(array $pieces, string $from, int $days, array $history = []): array {
        $out = [];
        for ($i = 0; $i < $days; $i++) {
            $date = gmdate('Y-m-d', strtotime($from . ' 12:00 UTC') + $i * DAYSECS);
            [$on, $history] = creatives::of_day($pieces, $history, $date, 'centro');
            $out[$date] = $on;
        }
        return [$out, $history];
    }

    /**
     * The new ones first, in the order of the collection, two a day; one that stays goes on its school days, also over
     * a weekend; nothing comes back before its rest is over; and the same day asked again, the same answer.
     */
    public function test_of_day(): void {
        $pieces = creatives::fitting(
            [$this->piece('a'), $this->piece('b', 'de-vez-en-cuando'), $this->piece('c')],
            ['tierra'],
            '2026-11-30'
        );
        $this->assertSame(['a', 'b', 'c'], array_keys($pieces));
        // Monday 30 November 2026: the first two.
        [$days, $history] = $this->run_days($pieces, '2026-11-30', 1);
        $this->assertSame(['a', 'b'], $days['2026-11-30']);
        $this->assertSame([['a', 'b'], $history], creatives::of_day($pieces, $history, '2026-11-30', 'centro'));
        // «b» was one day: on Tuesday «a» goes on and «c» comes out.
        [$days, $history] = $this->run_days($pieces, '2026-11-30', 60);
        $this->assertSame(['a', 'c'], $days['2026-12-01']);
        // Its first run, in the first two weeks (it rests at least 60 days after it, 30 if nothing else is free).
        [$first, $then] = $this->run_days($pieces, '2026-11-30', 14);
        $length = $then['a']['length'];
        $this->assertGreaterThanOrEqual(3, $length);
        $this->assertLessThanOrEqual(5, $length);
        // «a» was on its school days, and the weekends inside its run.
        $on = array_keys(array_filter($first, function ($ids) {
            return in_array('a', $ids, true);
        }));
        $school = array_filter($on, function ($d) {
            return (int) gmdate('N', strtotime($d . ' 12:00 UTC')) <= 5;
        });
        $this->assertCount($length, $school);
        // Nothing back before its rest: «b» rests at least 14 days after its day, or half of it when nothing else is free.
        $b = array_keys(array_filter($days, function ($ids) {
            return in_array('b', $ids, true);
        }));
        for ($i = 1; $i < count($b); $i++) {
            $gap = (strtotime($b[$i]) - strtotime($b[$i - 1])) / DAYSECS;
            $this->assertTrue($gap == 1 || $gap >= 7, 'b came back after ' . $gap . ' days');
        }
        // And it does come back within two months, when a place is free.
        $this->assertGreaterThanOrEqual(2, count($b));
        // The same choice from the same history and seed, on any server.
        $this->assertSame($days, $this->run_days($pieces, '2026-11-30', 60)[0]);
    }

    /**
     * With nothing free, the one that has rested longest comes back, but only once it has rested half its rest; and a
     * piece of a season only in its season, of the hemisphere of the centre.
     */
    public function test_tired_and_season(): void {
        $pieces = creatives::fitting([$this->piece('a', 'de-vez-en-cuando')], ['tierra'], '2026-11-30');
        $history = ['a' => ['first' => '2026-11-02', 'last' => '2026-11-20', 'run' => '2026-11-20', 'length' => 1,
            'shown' => 1, 'rest' => 30, 'days' => 1]];
        // Ten days after, out of thirty: not yet.
        $this->assertSame([], creatives::of_day($pieces, $history, '2026-11-30', 'centro')[0]);
        // Seventeen days after, more than half its rest, and nothing else to show: on Monday, not on the weekend before.
        $this->assertSame([], creatives::of_day($pieces, $history, '2026-12-05', 'centro')[0]);
        $this->assertSame(['a'], creatives::of_day($pieces, $history, '2026-12-07', 'centro')[0]);
        // Nor on a holiday.
        $this->assertSame([], creatives::of_day($pieces, $history, '2026-12-07', 'centro', true)[0]);
        $snow = [$this->piece('nieve', 'vuelve-despues', 'tierra', 'invierno')];
        $this->assertCount(1, creatives::fitting($snow, ['tierra'], '2026-12-15'));
        $this->assertCount(0, creatives::fitting($snow, ['tierra'], '2026-12-15', true));
        $this->assertCount(0, creatives::fitting($snow, ['arte'], '2026-12-15'));
        // Without a video, or with a path out of its folder, it never comes.
        $bad = $this->piece('mala');
        $bad['h'] = '../fuera.mp4';
        $this->assertCount(0, creatives::fitting([$bad], ['tierra'], '2026-12-15'));
    }

    /**
     * The task brings the index and today's videos, keeps only those, keeps what each piece did, and the manifest gets
     * them in the screen's language, with the name of their series; nothing while the source is off.
     */
    public function test_refresh_and_items(): void {
        global $CFG, $DB;
        require_once($CFG->libdir . '/filelib.php');
        $this->resetAfterTest();
        $c = 'local_oksigeniahechauka';
        // A Monday: a weekend opens nothing.
        $now = strtotime('2026-11-30 11:00 UTC');
        set_config('sourcecreative', 0, $c);
        $this->assertSame('off', creatives::refresh($now));
        set_config('sourcecreative', 1, $c);
        set_config('creativethemes', 'tierra', $c);
        $mp4 = "\x00\x00\x00\x18ftypisom" . str_repeat("\x00", 64);
        $index = ['piezas' => [$this->piece('lluvia'), $this->piece('estrellas', 'se-queda', 'universo'),
            $this->piece('semilla', 'de-vez-en-cuando')],
            'series' => ['pizarra' => ['es' => 'La pizarra de hoy', 'en' => 'Today\'s blackboard']]];
        // The answers go out last first: the index, then the video of each piece of today.
        \curl::mock_response($mp4);
        \curl::mock_response($mp4);
        \curl::mock_response(json_encode($index));
        $this->assertSame('today: lluvia, today: semilla', creatives::refresh($now));
        $this->assertSame('waiting', creatives::refresh($now + 60));
        $this->assertSame(2, $DB->count_records(creatives::TABLE));
        force_current_language('en');
        $items = creatives::items($now);
        $this->assertCount(2, $items);
        $this->assertSame('creative', $items[0]['type']);
        $this->assertSame('pizarra', $items[0]['kind']);
        $this->assertSame('Today\'s blackboard', $items[0]['label']);
        $this->assertSame('why lluvia', $items[0]['title']);
        $this->assertSame(18, $items[0]['seconds']);
        $this->assertArrayHasKey('h', $items[0]['media']);
        $this->assertArrayNotHasKey('v', $items[0]['media']);
        $file = get_file_storage()->get_file(
            \context_system::instance()->id,
            files::COMPONENT,
            creatives::AREA,
            0,
            '/',
            'lluvia-h.mp4'
        );
        $this->assertTrue(files::from_source($file));
        // Asked again the same day: the same pieces, and nothing more kept.
        $this->assertSame(['creative-lluvia', 'creative-semilla'], array_column(creatives::items($now), 'id'));
        $this->assertSame(2, $DB->count_records(creatives::TABLE));
    }

    /**
     * A holiday of the agenda opens nothing, and does not count for a run: the piece goes on afterwards for the school
     * days it had left.
     */
    public function test_holidays(): void {
        global $DB;
        $this->resetAfterTest();
        $monday = strtotime('2026-12-07 11:00 UTC');
        $this->assertFalse(creatives::closed($monday));
        // The tests run with English only; on a site in Spanish, «Festivo» says it the same.
        $DB->insert_record(agendas::TABLE, (object) ['itemid' => 1, 'uid' => 'x', 'title' => 'Constitution Day',
            'detail' => 'Holiday', 'timestart' => usergetmidnight($monday, \core_date::get_server_timezone()),
            'timeend' => usergetmidnight($monday, \core_date::get_server_timezone()) + DAYSECS, 'allday' => 1]);
        $this->assertTrue(creatives::closed($monday));
        $this->assertFalse(creatives::closed($monday + DAYSECS));
        $pieces = creatives::fitting([$this->piece('a')], ['tierra'], '2026-12-04');
        // Friday it opens; Monday is a holiday; Tuesday it goes on, and its run counts only the school days it came out.
        [$on, $history] = creatives::of_day($pieces, [], '2026-12-04', 'centro');
        $this->assertSame(['a'], $on);
        [$on, $history] = creatives::of_day($pieces, $history, '2026-12-07', 'centro', true);
        $this->assertSame(['a'], $on);
        $this->assertSame(1, $history['a']['shown']);
        [$on, $history] = creatives::of_day($pieces, $history, '2026-12-08', 'centro');
        $this->assertSame(['a'], $on);
        $this->assertSame(2, $history['a']['shown']);
    }
}
