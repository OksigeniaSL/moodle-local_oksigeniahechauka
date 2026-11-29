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
 * The creatives: short animated pieces of Oksigenia (a blackboard that explains why it rains…) that come by themselves,
 * like the picture of the day, from a collection with an index. Each piece has its rhythm, written in the index by
 * whoever made it: «se-queda» (several school days in a row when it opens, back months later), «de-vez-en-cuando» (a day,
 * back a few weeks later) or «vuelve-despues» (a day or two, back after a year; with «epoca», in its season). Which ones
 * are on each day is chosen here, for the whole centre: the new ones first and only on a school day (never on a weekend
 * or a holiday, which do not count for a run either), nothing back before its rest is over, the
 * rest at random with a seed of the site and the day; and with nothing free, the one that has rested longest, if it has
 * rested at least half of its rest. What each piece did is kept in a table of its own, so that a collection of years
 * neither bores nor is wasted.
 *
 * @package    local_oksigeniahechauka
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class creatives {
    /** @var string Where the collection is, unless the site says another. */
    const BASE = 'https://recursos.oksigenia.com/hechauka/creatividades/';

    /** @var string The index of the collection. */
    const INDEX = 'indice.json';

    /** @var string The file area of the pieces on the server (item 0) and of the index (item 1). */
    const AREA = 'creative';

    /** @var int The item of the index. */
    const INDEX_ITEM = 1;

    /** @var string The table of what each piece did. */
    const TABLE = 'local_oksigeniahechauka_creative';

    /** @var int How often the index is asked for. */
    const EVERY = HOURSECS;

    /** @var int The most a file of the collection may weigh. */
    const MOST = 40 * 1024 * 1024;

    /** @var int The most an index may weigh. */
    const MOST_INDEX = 2 * 1024 * 1024;

    /** @var int How many pieces a day. */
    const PER_DAY = 2;

    /**
     * The rhythms: school days on when it comes out [least, most] and days of rest before it may come back [least, most].
     */
    const RHYTHMS = [
        'se-queda' => [[3, 5], [60, 120]],
        'de-vez-en-cuando' => [[1, 1], [14, 35]],
        'vuelve-despues' => [[1, 2], [300, 420]],
    ];

    /**
     * Where the collection is.
     *
     * @return string with its final slash
     */
    public static function base(): string {
        $base = trim((string) get_config('local_oksigeniahechauka', 'creativebase'));
        return preg_match('#^https://\S+$#', $base) ? rtrim($base, '/') . '/' : self::BASE;
    }

    /**
     * The themes the centre has chosen for them: all of them until it says (the themes of the picture of the day).
     *
     * @return string[]
     */
    public static function themes(): array {
        $chosen = get_config('local_oksigeniahechauka', 'creativethemes');
        if ($chosen === false) {
            return photoday::THEMES;
        }
        return array_values(array_intersect(photoday::THEMES, explode(',', (string) $chosen)));
    }

    /**
     * The rhythm of a piece, as the index says it; «de-vez-en-cuando» when it says none or one this version does not know.
     *
     * @param array $piece
     * @return array [[least, most] school days on, [least, most] days of rest]
     */
    public static function rhythm(array $piece): array {
        return self::RHYTHMS[(string) ($piece['ritmo'] ?? '')] ?? self::RHYTHMS['de-vez-en-cuando'];
    }

    /**
     * A number between 0 and 1 from a seed: the same seed, the same number, on any server.
     *
     * @param string $seed
     * @return float
     */
    protected static function chance(string $seed): float {
        return hexdec(substr(sha1($seed), 0, 8)) / 0xffffffff;
    }

    /**
     * A whole number between two, from a seed.
     *
     * @param int[] $range [least, most]
     * @param string $seed
     * @return int
     */
    protected static function between(array $range, string $seed): int {
        return $range[0] + (int) floor(self::chance($seed) * ($range[1] - $range[0] + 0.999));
    }

    /**
     * Days from one date to another.
     *
     * @param string $from «YYYY-MM-DD»
     * @param string $to «YYYY-MM-DD»
     * @return int
     */
    protected static function days(string $from, string $to): int {
        return (int) round((strtotime($to . ' 12:00 UTC') - strtotime($from . ' 12:00 UTC')) / DAYSECS);
    }


    /**
     * The pieces that may come out: with an id and a file, of the chosen themes, and of the season or of any.
     *
     * @param array $pieces of the index
     * @param string[] $themes
     * @param string $date «YYYY-MM-DD»
     * @param bool $south
     * @return array[] by id, in the order of the index
     */
    public static function fitting(array $pieces, array $themes, string $date, bool $south = false): array {
        $season = photoday::season($date, $south);
        $out = [];
        foreach ($pieces as $p) {
            if (!is_array($p) || !self::id_of($p) || (!self::file_of($p, 'h') && !self::file_of($p, 'v'))) {
                continue;
            }
            $own = (string) ($p['epoca'] ?? '');
            if (!in_array((string) ($p['tema'] ?? ''), $themes, true) || ($own !== '' && $own !== $season)) {
                continue;
            }
            $out[self::id_of($p)] = $p;
        }
        return $out;
    }

    /**
     * Which pieces are on a day, and what each piece did after it. A day without classes (a weekend, a holiday) opens
     * nothing and does not count: what was in the middle of its run comes out if a screen is on, and goes on afterwards.
     *
     * @param array[] $pieces that may come out, by id, in the order of the index (fitting())
     * @param array[] $history by id: first, last and run (dates), length and shown (school days of its run), rest (days),
     *     days (how many it has come out)
     * @param string $date «YYYY-MM-DD»
     * @param string $seed of the site: two centres never go together
     * @param bool $closed a day the centre does not open (a weekend is always one)
     * @return array [string[] ids on that day, array[] history after it]
     */
    public static function of_day(array $pieces, array $history, string $date, string $seed, bool $closed = false): array {
        $closed = $closed || (int) gmdate('N', strtotime($date . ' 12:00 UTC')) > 5;
        $on = [];
        // The same day asked for again: the same answer.
        foreach ($history as $id => $h) {
            if (isset($pieces[$id]) && $h['last'] === $date) {
                $on[] = $id;
            }
        }
        if ($on) {
            return [$on, $history];
        }
        // What is in the middle of its run goes on.
        foreach ($history as $id => $h) {
            if (isset($pieces[$id]) && self::going($h) && count($on) < self::PER_DAY) {
                $on[] = $id;
            }
        }
        if (!$closed) {
            $fresh = [];
            $rested = [];
            $tired = [];
            foreach ($pieces as $id => $p) {
                if (in_array($id, $on, true)) {
                    continue;
                }
                if (!isset($history[$id])) {
                    $fresh[] = $id;
                    continue;
                }
                $since = self::days($history[$id]['last'], $date);
                $rest = (int) $history[$id]['rest'];
                if ($since >= $rest) {
                    // The longer it is overdue, the likelier; a bit of chance so that the order is never the same.
                    $rested[$id] = ($since - $rest + 1) * (0.5 + self::chance($seed . $date . $id));
                } else if ($since * 2 >= $rest) {
                    $tired[$id] = $since / max(1, $rest);
                }
            }
            arsort($rested);
            $next = array_merge($fresh, array_keys($rested));
            while (count($on) < self::PER_DAY && $next) {
                $on[] = array_shift($next);
            }
            // Nothing free at all: the one that has rested longest, if it has rested at least half its rest.
            if (!$on && $tired) {
                arsort($tired);
                $on[] = array_key_first($tired);
            }
        }
        foreach ($on as $id) {
            $h = $history[$id] ?? ['first' => $date, 'last' => '', 'run' => '', 'length' => 0, 'shown' => 0, 'rest' => 0,
                'days' => 0];
            if (!self::going($h)) {
                [$stay, $rest] = self::rhythm($pieces[$id]);
                $h['run'] = $date;
                $h['length'] = self::between($stay, $seed . $id . $date . 'stay');
                $h['rest'] = self::between($rest, $seed . $id . $date . 'rest');
                $h['shown'] = 0;
            }
            if (!$closed) {
                $h['shown'] = (int) $h['shown'] + 1;
            }
            $h['last'] = $date;
            $h['days'] = (int) $h['days'] + 1;
            $history[$id] = $h;
        }
        return [$on, $history];
    }

    /**
     * Whether a piece is in the middle of its run: it has come out fewer school days than its run lasts.
     *
     * @param array $h what it did
     * @return bool
     */
    protected static function going(array $h): bool {
        return ($h['run'] ?? '') !== '' && (int) ($h['shown'] ?? $h['length'] ?? 0) < (int) ($h['length'] ?? 0);
    }

    /**
     * Whether the centre does not open on a day, by its agenda: an event of that day with one of the words of
     * creative_closed_words («Festivo», «No lectivo», «Vacaciones»…, in the site's language and in Spanish and English),
     * from the site's calendar or from an agenda of the panel. The screens read a holiday the same way
     * (player/src/lead.js, isHoliday).
     *
     * @param int $now a moment of that day
     * @return bool
     */
    public static function closed(int $now): bool {
        global $DB;
        // The words of the site's language, and Spanish and English too: an agenda need not be in the panel's language.
        $strings = get_string_manager();
        $words = [];
        foreach (array_unique([current_language(), 'es', 'en']) as $lang) {
            // The plugin carries its own Spanish and English, whatever language packs the site has.
            $said = $strings->get_string('creative_closed_words', 'local_oksigeniahechauka', null, $lang);
            $words = array_merge($words, array_map('trim', explode(',', \core_text::strtolower($said))));
        }
        $words = array_unique(array_filter($words));
        $date = schedule::day($now);
        $said = [];
        foreach (sources::events($now, 0) as $e) {
            if (($e['when']['from'] ?? '') <= $date && ($e['when']['until'] ?? '') >= $date) {
                $said[] = $e['title'] ?? '';
            }
        }
        $from = usergetmidnight($now, \core_date::get_server_timezone());
        $rows = $DB->get_records_select(
            agendas::TABLE,
            'timestart < :to AND (timeend > :from OR (timeend = 0 AND timestart >= :from2))',
            ['to' => $from + DAYSECS, 'from' => $from, 'from2' => $from],
            '',
            'id, title, detail',
            0,
            300
        );
        foreach ($rows as $r) {
            $said[] = $r->title . ' ' . $r->detail;
        }
        foreach ($said as $text) {
            foreach ($words as $w) {
                if (preg_match('/(?<!\p{L})' . preg_quote($w, '/') . '(?!\p{L})/u', \core_text::strtolower($text))) {
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * The id of a piece, as the collection names it.
     *
     * @param array $piece
     * @return string
     */
    protected static function id_of(array $piece): string {
        $id = (string) ($piece['id'] ?? '');
        return preg_match('/^[a-z0-9][a-z0-9-]{0,98}$/', $id) ? $id : '';
    }

    /**
     * A file of a piece, as the collection serves it: a plain name, or one in its folder «videos/»; never another path.
     *
     * @param array $piece
     * @param string $key h or v (the video), poster_h or poster_v (its last picture)
     * @return string
     */
    protected static function file_of(array $piece, string $key): string {
        $file = (string) ($piece[$key] ?? '');
        $kind = strpos($key, 'poster') === 0 ? 'jpe?g|webp|png' : 'mp4';
        return preg_match('#^(videos/)?[A-Za-z0-9._-]+\.(' . $kind . ')$#', $file) ? $file : '';
    }

    /**
     * Whether the centre is in the southern hemisphere, by the place set in «Your centre».
     *
     * @return bool
     */
    protected static function south(): bool {
        $lat = get_config('local_oksigeniahechauka', 'lat');
        return $lat !== false && $lat !== '' && (float) $lat < 0;
    }

    /**
     * The seed of this site: two centres do not show the same piece on the same day.
     *
     * @return string
     */
    protected static function seed(): string {
        global $CFG;
        return (string) ($CFG->siteidentifier ?? $CFG->wwwroot);
    }

    /**
     * What each piece did, from the table.
     *
     * @return array[] by id
     */
    protected static function history(): array {
        global $DB;
        $out = [];
        foreach ($DB->get_records(self::TABLE) as $r) {
            $out[$r->piece] = ['first' => $r->firstday, 'last' => $r->lastday, 'run' => (string) $r->runday,
                'length' => (int) $r->runlength, 'shown' => (int) $r->runshown, 'rest' => (int) $r->rest,
                'days' => (int) $r->days];
        }
        return $out;
    }

    /**
     * Keeps what changed of what each piece did.
     *
     * @param array[] $before by id
     * @param array[] $after by id
     * @param int $now
     * @return void
     */
    protected static function keep(array $before, array $after, int $now): void {
        global $DB;
        foreach ($after as $id => $h) {
            if (($before[$id] ?? null) === $h) {
                continue;
            }
            $row = (object) ['piece' => $id, 'firstday' => $h['first'], 'lastday' => $h['last'], 'runday' => $h['run'] ?: null,
                'runlength' => $h['length'], 'runshown' => $h['shown'], 'rest' => $h['rest'], 'days' => $h['days'],
                'timemodified' => $now];
            $old = $DB->get_record(self::TABLE, ['piece' => $id], 'id');
            if ($old) {
                $row->id = $old->id;
                $DB->update_record(self::TABLE, $row);
            } else {
                $DB->insert_record(self::TABLE, $row);
            }
        }
    }

    /**
     * The index as the server keeps it.
     *
     * @return array|null [pieces, series]
     */
    protected static function kept_index(): ?array {
        $file = get_file_storage()->get_file(
            \context_system::instance()->id,
            files::COMPONENT,
            self::AREA,
            self::INDEX_ITEM,
            '/',
            self::INDEX
        );
        $index = $file ? json_decode($file->get_content(), true) : null;
        return is_array($index) && isset($index['pieces']) ? $index : null;
    }

    /**
     * Today's pieces, chosen once a day for the whole centre and kept.
     *
     * @param array $index as kept_index() gives it
     * @param int $now
     * @return array[] the pieces on, in order
     */
    protected static function today(array $index, int $now): array {
        $c = 'local_oksigeniahechauka';
        $date = schedule::day($now);
        $pieces = self::fitting($index['pieces'], self::themes(), $date, self::south());
        $kept = json_decode((string) get_config($c, 'creativetoday'), true) ?: [];
        if (($kept['date'] ?? '') === $date && ($kept['themes'] ?? null) === self::themes()) {
            $ids = $kept['ids'] ?? [];
        } else {
            $before = self::history();
            [$ids, $after] = self::of_day($pieces, $before, $date, self::seed(), self::closed($now));
            self::keep($before, $after, $now);
            set_config('creativetoday', json_encode(['date' => $date, 'themes' => self::themes(), 'ids' => $ids]), $c);
        }
        return array_values(array_filter(array_map(function ($id) use ($pieces) {
            return $pieces[$id] ?? null;
        }, $ids)));
    }

    /**
     * Asks for the index, at most once an hour, chooses today's pieces and brings their files: from the scheduled task
     * of every five minutes.
     *
     * @param int $now
     * @return string what happened, for the log of the task
     */
    public static function refresh(int $now): string {
        $c = 'local_oksigeniahechauka';
        if (!get_config($c, 'sourcecreative')) {
            return 'off';
        }
        $tried = (int) get_config($c, 'creativetried');
        // A new day does not wait for the hour: its pieces are on the server before the screens look for them.
        if ($tried > $now - self::EVERY && schedule::day($tried) === schedule::day($now)) {
            return 'waiting';
        }
        set_config('creativetried', $now, $c);
        $answer = self::fetch(self::base() . self::INDEX, self::MOST_INDEX);
        $index = $answer === null ? null : json_decode($answer, true);
        if (!is_array($index) || !is_array($index['piezas'] ?? null)) {
            return 'no index';
        }
        $fs = get_file_storage();
        $context = \context_system::instance();
        $kept = ['pieces' => array_values($index['piezas']), 'series' => is_array($index['series'] ?? null) ?
            $index['series'] : []];
        $fs->delete_area_files($context->id, files::COMPONENT, self::AREA, self::INDEX_ITEM);
        $fs->create_file_from_string(['contextid' => $context->id, 'component' => files::COMPONENT, 'filearea' => self::AREA,
            'itemid' => self::INDEX_ITEM, 'filepath' => '/', 'filename' => self::INDEX], json_encode($kept));
        $wanted = [];
        $said = [];
        foreach (self::today($kept, $now) as $piece) {
            foreach (['h', 'v', 'poster_h', 'poster_v'] as $key) {
                $path = self::file_of($piece, $key);
                if ($path === '') {
                    continue;
                }
                $name = basename($path);
                $wanted[] = $name;
                if ($fs->file_exists($context->id, files::COMPONENT, self::AREA, 0, '/', $name)) {
                    continue;
                }
                $body = self::fetch(self::base() . implode('/', array_map('rawurlencode', explode('/', $path))), self::MOST);
                $video = $key === 'h' || $key === 'v';
                if ($body === null || ($video ? substr($body, 4, 4) !== 'ftyp' : !@getimagesizefromstring($body))) {
                    $said[] = 'no file: ' . $name;
                    continue;
                }
                $fs->create_file_from_string(['contextid' => $context->id, 'component' => files::COMPONENT,
                    'filearea' => self::AREA, 'itemid' => 0, 'filepath' => '/', 'filename' => $name], $body);
            }
            $said[] = 'today: ' . self::id_of($piece);
        }
        // Only today's are kept.
        foreach ($fs->get_area_files($context->id, files::COMPONENT, self::AREA, 0, 'id', false) as $file) {
            if (!in_array($file->get_filename(), $wanted, true)) {
                $file->delete();
            }
        }
        return $said ? implode(', ', $said) : 'none today';
    }

    /**
     * One answer of the collection, or null.
     *
     * @param string $url
     * @param int $most what it may weigh at most
     * @return string|null
     */
    protected static function fetch(string $url, int $most): ?string {
        global $CFG;
        require_once($CFG->libdir . '/filelib.php');
        $curl = new \curl(['ignoresecurity' => false]);
        // Never more than it may take, while it comes: an answer that does not end does not fill the memory of the task.
        shortener::cap($curl, $most);
        $curl->setopt(['CURLOPT_TIMEOUT' => 120, 'CURLOPT_CONNECTTIMEOUT' => 8, 'CURLOPT_MAXREDIRS' => 2,
            'CURLOPT_FOLLOWLOCATION' => true]);
        $body = $curl->get($url);
        $info = $curl->get_info();
        if ($curl->get_errno() || (int) ($info['http_code'] ?? 0) !== 200 || !is_string($body) || $body === '') {
            return null;
        }
        return $body;
    }

    /**
     * Today's pieces as items of the contract: those whose video is on the server.
     *
     * @param int $now
     * @return array items of the contract
     */
    public static function items(int $now): array {
        $index = self::kept_index();
        if (!$index) {
            return [];
        }
        $fs = get_file_storage();
        $context = \context_system::instance();
        $file = function (array $piece, string $key) use ($fs, $context) {
            $path = self::file_of($piece, $key);
            $f = $path === '' ? null : $fs->get_file($context->id, files::COMPONENT, self::AREA, 0, '/', basename($path));
            return $f ? files::media($f) : null;
        };
        $out = [];
        foreach (self::today($index, $now) as $piece) {
            $media = array_filter(['h' => $file($piece, 'h'), 'v' => $file($piece, 'v')]);
            if (!$media) {
                continue;
            }
            $series = (string) ($piece['serie'] ?? '');
            $item = ['id' => 'creative-' . self::id_of($piece), 'type' => 'creative', 'zone' => 'extra', 'kind' => $series,
                'label' => photoday::text(['serie' => $index['series'][$series] ?? ''], 'serie') ?:
                    get_string('label_creative', 'local_oksigeniahechauka'),
                'title' => photoday::text($piece, 'titulo'), 'media' => $media,
                'seconds' => max(5, min(60, (int) ($piece['segundos'] ?? 20)))];
            $poster = array_filter(['h' => $file($piece, 'poster_h'), 'v' => $file($piece, 'poster_v')]);
            if ($poster) {
                $item['poster'] = $poster;
            }
            $out[] = $item;
        }
        return $out;
    }
}
