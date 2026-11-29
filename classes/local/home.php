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
 * The home of the panel («Lo que sale»): first the screens, each drawn as a television with its light and what it
 * shows now, and a line that says whether one needs someone; then what is on them, in three groups (on the screens
 * now, later, no longer). Each person sees what is theirs: who publishes only in some groups sees «Lo tuyo» and the
 * screens of their groups. From the art direction's design (DESIGN.md).
 *
 * @package    local_oksigeniahechauka
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class home {
    /** @var string */
    const C = 'local_oksigeniahechauka';

    /** @var int A clock this far from the server's is said to be off (seconds). */
    const DRIFT = 120;

    /** @var int A screen without a manifest that can be built for this long is said to show nothing new (seconds). */
    const STALE_AFTER = 120;

    /** @var int A screenshot this recent stands for what the screen shows (seconds). */
    const FRESH = 30 * MINSECS;

    /** What has gone by, the most recent drawn in the list: the rest is counted. */
    const DONE_MOST = 60;

    /**
     * Everything the home template needs.
     *
     * @param int $now
     * @return array
     */
    public static function context(int $now): array {
        global $DB, $USER;
        $c = self::C;
        $userid = (int) $USER->id;
        $limited = access::limited();
        $managescreens = access::can('managescreens');
        $publishall = access::can('publishall');
        $today = schedule::day($now);

        $screens = $DB->get_records('local_oksigeniahechauka_screen', null, 'sortorder, name');
        $groups = $DB->get_records_menu('local_oksigeniahechauka_group', null, 'sortorder, name', 'id, name');
        $mygroups = $limited ? access::groups_of($userid) : [];
        if ($limited) {
            // Who publishes only in some groups sees the screens of those groups.
            $screens = array_filter($screens, function ($s) use ($mygroups) {
                return (bool) array_intersect(screens::groups_of((int) $s->id), $mygroups);
            });
        }
        $items = $DB->get_records('local_oksigeniahechauka_item', $limited ? ['createdby' => $userid] : null, 'sortorder, id');
        $titles = [];
        foreach ($items as $item) {
            $titles['i' . $item->id] = format_string($item->title);
            if ($item->type === 'album') {
                // An album goes out as one thing, with this name, whichever of its photos is on.
                $titles['album-a' . $item->id] = format_string($item->title);
            }
        }

        // The urgent notices on now, newest last, and the screens each one reaches.
        $urgents = array_values(array_filter($DB->get_records(
            'local_oksigeniahechauka_item',
            ['type' => 'urgent'],
            'sortorder, id'
        ), function ($u) use ($now) {
                return items::urgent_on($u, $now);
        }));
        $cards = [];
        $states = [];
        $reached = 0;
        // The screens each urgent notice reaches, read once for all of them.
        $groupscreens = [];
        if ($urgents) {
            foreach ($DB->get_records('local_oksigeniahechauka_member') as $m) {
                $groupscreens[(int) $m->groupid][] = (int) $m->screenid;
            }
        }
        $reach = [];
        foreach ($urgents as $u) {
            $targets = items::targets($u);
            $ids = $targets['screens'];
            foreach ($targets['groups'] as $g) {
                $ids = array_merge($ids, $groupscreens[$g] ?? []);
            }
            $reach[] = [$u, $targets['all'], array_flip($ids)];
        }
        foreach ($screens as $s) {
            $urgent = null;
            foreach ($reach as [$u, $all, $ids]) {
                if ($all || isset($ids[(int) $s->id])) {
                    $urgent = $u;
                }
            }
            $card = self::screen($s, $now, $titles, $managescreens);
            if ($urgent && $card['state'] !== 'off') {
                $card['now'] = get_string('urgent_label', $c);
                $reached++;
            }
            $states[] = $card;
            $cards[] = $card;
        }

        $actions = [];
        $destinations = access::destinations();
        $canadd = access::publishes() && ($destinations['all'] || $destinations['groups']);
        if ($publishall) {
            $actions[] = ['dialog' => 'hkp-urgent-dialog', 'label' => get_string('urgent_button', $c),
                'icon' => icons::svg('urgent'), 'primary' => false, 'url' => ''];
        }
        if ($canadd) {
            // Every action says whether it opens a dialog: Mustache would otherwise find the page's own «dialog».
            $actions[] = ['url' => (new \moodle_url('/local/oksigeniahechauka/edit.php', ['type' => 'notice']))->out(false),
                'label' => get_string('add', $c), 'icon' => icons::svg('plus'), 'primary' => true, 'dialog' => ''];
        }

        $groupnames = array_map('format_string', array_intersect_key($groups, array_flip($mygroups)));
        $context = [
            'title' => get_string('panel_title', $c),
            'proposal' => proposal::button(get_string('tab_home', $c)),
            'sub' => $limited ? ($groupnames ? get_string('panel_sub_groups', $c, phrases::join($groupnames)) :
                get_string('publish_nogroups', $c)) : '',
            'actions' => $actions,
            'hasactions' => (bool) $actions,
            'tabs' => self::tabs('home', $managescreens),
            'hastabs' => $managescreens,
            'missing' => $managescreens ? startpage::missing() : [],
            'help' => $managescreens ? '' : self::guide(),
            'howto' => howto::button('publicar'),
            'helpicon' => icons::svg('help'),
            'sample' => $publishall && sample::exists() ? ['remove' => self::remove_sample_url()] : null,
            'style' => self::stages(),
            'health' => $urgents ? [] : self::health($states, $now, $managescreens),
            'urgent' => $urgents ? self::urgent_banner(end($urgents), $reached, $publishall) : null,
            'dialog' => $publishall ? self::urgent_dialog($now) : null,
            'wall' => [
                'title' => get_string($limited ? 'wall_mine' : 'wall_title', $c),
                'count' => count($cards),
                'screens' => $cards,
                'reloadall' => $managescreens && count($cards) > 1 ? (new \moodle_url(
                    '/local/oksigeniahechauka/index.php',
                    ['action' => 'reloadall', 'sesskey' => sesskey()]
                ))->out(false) : '',
                'reloadicon' => icons::svg('reload'),
                'reloading' => $managescreens ? (new \moodle_url(
                    '/local/oksigeniahechauka/reloading.php',
                    ['sesskey' => sesskey()]
                ))->out(false) : '',
                'add' => $managescreens ? (new \moodle_url('/local/oksigeniahechauka/screens.php'))->out(false) . '#add' : '',
                'addicon' => icons::svg('qr'),
            ],
            'content' => self::content($items, $screens, $groups, $today, $limited, $publishall, $userid, $canadd),
        ];
        // A screen of one's groups first, for who only publishes: their content comes before the wall.
        $context['minefirst'] = $limited;
        return $context;
    }

    /**
     * The red banner over the home while an urgent notice is on, with the one click to take it off.
     *
     * @param \stdClass $urgent
     * @param int $screens the screens it is on now
     * @param bool $publishall
     * @return array
     */
    protected static function urgent_banner(\stdClass $urgent, int $screens, bool $publishall): array {
        $c = self::C;
        return [
            'icon' => icons::svg('urgent'),
            'line' => get_string($screens === 1 ? 'urgent_on_one' : 'urgent_on', $c, (object) ['n' => $screens,
                'since' => phrases::hour((int) $urgent->timecreated)]),
            'title' => format_string($urgent->title),
            'remove' => $publishall ? (new \moodle_url('/local/oksigeniahechauka/urgent.php', ['off' => $urgent->id,
                'sesskey' => sesskey()]))->out(false) : '',
        ];
    }

    /**
     * The dialog of the urgent notice: what happens (with sentences already made), where, until when, and the urgent
     * screen beside it.
     *
     * @param int $now
     * @return array
     */
    protected static function urgent_dialog(int $now): array {
        global $DB;
        $c = self::C;
        $members = [];
        foreach ($DB->get_records('local_oksigeniahechauka_member') as $m) {
            $members[(int) $m->groupid][] = (int) $m->screenid;
        }
        $screens = $DB->get_records('local_oksigeniahechauka_screen', null, 'sortorder, name', 'id, name, lastinfo');
        $groups = [];
        foreach ($DB->get_records_menu('local_oksigeniahechauka_group', null, 'sortorder, name', 'id, name') as $id => $name) {
            $groups[] = ['id' => $id, 'name' => format_string($name), 'count' => count($members[$id] ?? []),
                'screens' => implode(',', $members[$id] ?? [])];
        }
        $kinds = [];
        foreach (['drill', 'rain', 'early', 'other'] as $i => $kind) {
            // Nothing chosen on opening: two clicks, but both decisions, and not the gravest one by default.
            $kinds[] = ['kind' => $kind, 'label' => get_string('urgent_kind_' . $kind, $c), 'checked' => false,
                'title' => $kind === 'other' ? '' : get_string('urgent_' . $kind . '_title', $c),
                'body' => $kind === 'other' ? '' : get_string('urgent_' . $kind . '_body', $c)];
        }
        $until = [];
        foreach (['off', 'hour', 'day'] as $i => $u) {
            $until[] = ['value' => $u, 'label' => get_string('urgent_until_' . $u, $c), 'checked' => $i === 0];
        }
        $first = reset($screens);
        $info = $first ? (json_decode((string) $first->lastinfo, true) ?: []) : [];
        return [
            'action' => (new \moodle_url('/local/oksigeniahechauka/urgent.php'))->out(false),
            'sesskey' => sesskey(),
            'kinds' => $kinds,
            'title' => '',
            'body' => '',
            'groups' => $groups,
            'all' => count($screens),
            'until' => $until,
            'frame' => (new \moodle_url('/local/oksigeniahechauka/preview.php', ['frame' => 1,
                'screen' => $first ? $first->id : 0]))->out(false),
            'vertical' => ($info['display']['height'] ?? 0) > ($info['display']['width'] ?? 1),
            'howtourgent' => howto::button('urgente'),
            'icons' => ['urgent' => icons::svg('urgent'), 'x' => icons::svg('x'), 'screens' => icons::svg('screens')],
            'strings' => json_encode(['n' => get_string('urgent_go_n', $c), 'one' => get_string('urgent_go_one', $c),
                'label' => get_string('urgent_label', $c)], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP),
        ];
    }

    /**
     * The colours of the centre's categories, as the panel's variables (they mark, never carry text).
     *
     * @return string an inline style, maybe empty
     */
    public static function stages(): string {
        $out = [];
        foreach (categories::colours() as $n => $colour) {
            $out[] = '--hkp-stage-' . $n . ': ' . $colour;
        }
        return implode('; ', $out);
    }

    /**
     * The guide, at one of its parts.
     *
     * @param string $part
     * @return string
     */
    public static function guide(string $part = ''): string {
        return (new \moodle_url('/local/oksigeniahechauka/guide.php', [], $part !== '' ? $part : null))->out(false);
    }

    /**
     * Where the button that takes the example out goes.
     *
     * @return string
     */
    protected static function remove_sample_url(): string {
        $params = ['action' => 'removesample', 'sesskey' => sesskey()];
        return (new \moodle_url('/local/oksigeniahechauka/index.php', $params))->out(false);
    }

    /**
     * The tabs of the panel, for who runs the screens.
     *
     * @param string $active
     * @param bool $managescreens
     * @param string $help the part of the guide for this page, if not the one of its tab
     * @return array
     */
    public static function tabs(string $active, bool $managescreens, string $help = ''): array {
        if (!$managescreens) {
            return [];
        }
        $tabs = [];
        foreach (
            [['home', 'index.php', 'tab_home', 'tv'], ['screens', 'screens.php', 'tab_screens', 'screens'],
            ['centre', 'centre.php', 'tab_centre', 'palette'], ['report', 'report.php', 'tab_report', 'chart']] as $t
        ) {
            $tabs[] = ['url' => (new \moodle_url('/local/oksigeniahechauka/' . $t[1]))->out(false),
                'label' => get_string($t[2], self::C), 'icon' => icons::svg($t[3]), 'current' => $t[0] === $active];
        }
        // The guide, open where this page is explained.
        $parts = ['home' => 'publicar', 'screens' => 'pantalla', 'centre' => 'centro'];
        $part = $help !== '' ? $help : ($parts[$active] ?? '');
        $tabs[] = ['url' => self::guide($part), 'label' => get_string('tab_guide', self::C), 'icon' => icons::svg('help'),
            'current' => $active === 'guide'];
        return $tabs;
    }

    /**
     * A screen on the wall: its picture in its bezel, its state and what it shows now.
     *
     * @param \stdClass $s
     * @param int $now
     * @param array $titles item id in the contract => title
     * @param bool $managescreens
     * @return array
     */
    public static function screen(\stdClass $s, int $now, array $titles, bool $managescreens): array {
        $c = self::C;
        $info = json_decode((string) $s->lastinfo, true) ?: [];
        $width = (int) ($info['display']['width'] ?? 0);
        $height = (int) ($info['display']['height'] ?? 0);
        $vertical = $width && $height > $width;
        $state = self::state($s, $info, $now);
        $name = format_string($s->name);

        // The picture: what the screen sent when it is recent (or the last one, when it is off or silent); otherwise
        // the player itself, as the preview draws it.
        $picture = '';
        $shot = files::first(files::SHOT, (int) $s->id);
        if ($shot && ($state['key'] !== 'on' && $state['key'] !== 'warn' || $now - $shot->get_timemodified() < self::FRESH)) {
            $picture = \moodle_url::make_pluginfile_url(
                $shot->get_contextid(),
                $c,
                files::SHOT,
                $s->id,
                '/',
                $shot->get_filename()
            )->out(false);
        }
        $over = '';
        if ($state['key'] === 'off') {
            $over = icons::svg('moon') . s(get_string('over_off', $c));
        } else if ($state['key'] === 'down') {
            // The words «Última imagen, 10:11» go only on a real picture; the preview is not one.
            $over = icons::svg('plugoff') . s($picture !== '' ? get_string('over_down', $c, phrases::hour((int) $s->lastseen)) :
                get_string('state_down', $c));
        }

        // What it shows now, from what the screen said in its last beat.
        $showing = '';
        foreach ($info['showing'] ?? [] as $shown) {
            $item = $shown['item'] ?? '';
            if (($shown['zone'] ?? '') === 'composition' && in_array($item, ['solo-hoy', 'semana'])) {
                $showing = get_string($item === 'semana' ? 'now_week' : 'now_today', $c);
                break;
            }
            if (($shown['zone'] ?? '') === 'main' && isset($titles[$item])) {
                $showing = $titles[$item];
            }
        }

        return [
            'id' => (int) $s->id,
            'name' => $name,
            'url' => $managescreens ? (new \moodle_url('/local/oksigeniahechauka/screen.php', ['id' => $s->id]))->out(false) : '',
            'vertical' => $vertical,
            'shape' => $vertical ? 'v' : 'h',
            'state' => $state['key'],
            'why' => $state['why'] ?? '',
            'label' => $state['label'],
            'meta' => $state['meta'],
            'image' => $picture,
            'frame' => $picture === '' ? (new \moodle_url(
                '/local/oksigeniahechauka/preview.php',
                ['frame' => 1, 'screen' => $s->id]
            ))->out(false) : '',
            'alt' => get_string('picture_alt', $c, $name),
            'over' => $over,
            'now' => $state['key'] !== 'off' && $showing !== '' ? $showing : '',
            'preview' => (new \moodle_url('/local/oksigeniahechauka/preview.php', ['screen' => $s->id]))->out(false),
            'previewicon' => icons::svg('eye'),
            // Only what can answer: a screen with no signal would never hear it.
            'reload' => $managescreens && !in_array($state['key'], ['off', 'down', 'new']) ? (new \moodle_url(
                '/local/oksigeniahechauka/index.php',
                ['action' => 'reload', 'id' => $s->id, 'sesskey' => sesskey()]
            ))->out(false) : '',
            'reloadicon' => icons::svg('reload'),
            'reloading' => $managescreens && (string) ($s->command ?? '') === 'reload' &&
                !in_array($state['key'], ['off', 'down', 'new']),
            'previewlabel' => get_string('preview_of', $c, $name),
            'reloadlabel' => get_string('reload_of', $c, $name),
            'lastseen' => (int) $s->lastseen,
            'drift' => $state['drift'],
            'devicedrift' => $state['device'] ?? 0,
        ];
    }

    /**
     * The state of a screen: on, off by its hours, without signal, with its clock off, or never seen.
     *
     * @param \stdClass $s
     * @param array $info its last beat
     * @param int $now
     * @return array key, label, meta, drift (minutes, signed: more than zero is late)
     */
    public static function state(\stdClass $s, array $info, int $now): array {
        $c = self::C;
        $out = ['key' => 'on', 'label' => '', 'meta' => '', 'drift' => 0];
        if (empty($s->lastseen)) {
            return ['key' => 'new', 'label' => get_string('state_new', $c), 'meta' => get_string('meta_new', $c),
                'drift' => 0];
        }
        if (screens::online($s, $now)) {
            if (screens::frozen($info)) {
                return ['key' => 'down', 'label' => get_string('state_frozen', $c), 'meta' => get_string('meta_frozen', $c),
                    'drift' => 0];
            }
            $broken = manifest::broken_since((int) ($s->id ?? 0));
            if ($broken && $now - $broken > self::STALE_AFTER) {
                // It beats: what fails is the server, which cannot make what it shows. Not «without signal».
                return ['key' => 'warn', 'why' => 'stale', 'label' => get_string('state_stale', $c),
                    'meta' => get_string('meta_stale', $c, phrases::since($broken, $now)), 'drift' => 0];
            }
            $device = !empty($info['time']) ? (int) $s->lastseen - (int) $info['time'] : 0;
            // Since 0.25.2 the player puts a wrong clock right with the server's time, and says by how much (skew): what
            // the screen shows is the device's time plus that. Only that is a warning; the device's own clock, a note.
            $drift = $device - (int) ($info['skew'] ?? 0);
            // Since 0.40.3 it also goes by the centre's time zone: the device's own clock is what its menu shows, in its zone.
            if (isset($info['tz_shown'], $info['tz_offset'])) {
                $device -= ((int) $info['tz_offset'] - (int) $info['tz_shown']) * MINSECS;
            }
            $out['device'] = abs($device) > self::DRIFT ? (int) round($device / MINSECS) : 0;
            if (abs($drift) > self::DRIFT) {
                $minutes = (int) round(abs($drift) / MINSECS);
                return ['key' => 'warn', 'why' => 'clock', 'label' => get_string('state_clock', $c), 'meta' => get_string(
                    $drift > 0 ? 'meta_late' : 'meta_ahead',
                    $c,
                    $minutes
                ), 'drift' => $drift > 0 ? $minutes : -$minutes];
            }
            // A player that goes by the device's own time zone (before 0.40.3, or with what it kept from then): in another one,
            // «today», the menus and the agenda change at the wrong hour.
            $zone = self::zone_gap($info, (int) $s->lastseen);
            if ($zone) {
                return ['key' => 'warn', 'why' => 'zone', 'label' => get_string('state_zone', $c),
                    'meta' => get_string('meta_zone', $c, $zone), 'drift' => 0] + $out;
            }
            $out['label'] = get_string('state_on', $c);
            $out['meta'] = get_string('meta_seen', $c, phrases::ago($now - (int) $s->lastseen));
            return $out;
        }
        $power = schedule::power($s->power);
        if (!schedule::power_on($power, $now)) {
            return ['key' => 'off', 'label' => get_string('state_off', $c), 'meta' => phrases::next_on($power, $now),
                'drift' => 0];
        }
        return ['key' => 'down', 'label' => get_string('state_down', $c),
            'meta' => phrases::since((int) $s->lastseen, $now), 'drift' => 0];
    }

    /**
     * The time zone a screen is written in when it is not the centre's, as both are said (UTC+1, UTC+5:30); null when they
     * agree or the device has not said. Since 0.40.3 the player says the one it writes (tz_shown), apart from its device's.
     *
     * @param array $info what the device said last
     * @param int $when the moment it said it
     * @return \stdClass|null {device, centre}
     */
    public static function zone_gap(array $info, int $when): ?\stdClass {
        $said = $info['tz_shown'] ?? $info['tz_offset'] ?? null;
        if (!is_numeric($said)) {
            return null;
        }
        $zone = new \DateTimeZone(\core_date::get_server_timezone());
        $centre = intdiv($zone->getOffset(new \DateTime('@' . $when)), 60);
        $device = (int) $said;
        if ($device === $centre) {
            return null;
        }
        $say = function (int $minutes): string {
            $hours = 'UTC' . ($minutes < 0 ? '−' : '+') . intdiv(abs($minutes), 60);
            return abs($minutes) % 60 ? $hours . ':' . sprintf('%02d', abs($minutes) % 60) : $hours;
        };
        return (object) ['device' => $say($device), 'centre' => $say($centre)];
    }

    /**
     * The line over the wall: all well in one quiet line, or who needs someone first.
     *
     * @param array $cards from screen()
     * @param int $now
     * @param bool $managescreens
     * @return array
     */
    public static function health(array $cards, int $now, bool $managescreens): array {
        $c = self::C;
        if (!$cards) {
            return [];
        }
        $down = array_values(array_filter($cards, function ($x) {
            return $x['state'] === 'down';
        }));
        $warn = array_values(array_filter($cards, function ($x) {
            return $x['state'] === 'warn';
        }));
        $off = count(array_filter($cards, function ($x) {
            return $x['state'] === 'off';
        }));
        if (!$down && !$warn) {
            $last = max(array_column($cards, 'lastseen'));
            $parts = [];
            if ($off) {
                $parts[] = $off === 1 ? get_string('health_off_one', $c) : get_string('health_off', $c, $off);
            }
            if ($last) {
                $parts[] = get_string('health_last', $c, phrases::ago($now - $last));
            }
            return ['ok' => true, 'title' => count($cards) === 1 ? get_string('health_one', $c) :
                get_string('health_all', $c, count($cards)), 'detail' => implode(', ', $parts)];
        }
        $sentences = [];
        if ($down) {
            $first = $down[0];
            $sentences[] = count($down) === 1 ? get_string('health_down', $c, (object) ['name' => $first['name'],
                'since' => $first['meta']]) : get_string('health_downs', $c, phrases::join(array_column($down, 'name')));
        }
        $extra = [];
        foreach ($warn as $w) {
            // A warning is the clock's unless it says otherwise.
            $why = ($w['why'] ?? '') ?: 'clock';
            if ($why === 'clock') {
                $extra[] = get_string('health_clock', $c, (object) ['name' => $w['name'], 'min' => abs($w['drift'])]);
            } else {
                $extra[] = get_string($why === 'stale' ? 'health_stale' : 'health_zone', $c, $w['name']);
            }
        }
        if (count($cards) > count($down) + count($warn) + $off) {
            $extra[] = get_string('health_rest', $c);
        }
        if ($off) {
            $extra[] = $off === 1 ? get_string('health_rest_off_one', $c) : get_string('health_rest_off', $c, $off);
        }
        if (!$managescreens) {
            $who = self::who_runs();
            if ($who !== '') {
                $extra[] = get_string('health_who', $c, $who);
            }
        }
        $target = $down[0] ?? $warn[0];
        return ['ok' => false, 'bold' => $sentences ? implode(' ', $sentences) : array_shift($extra),
            'detail' => implode(' ', $extra), 'icon' => icons::svg($down ? 'plugoff' :
                ((($warn[0]['why'] ?? '') ?: 'clock') === 'stale' ? 'reload' : 'clock')),
            'see' => $managescreens ? (new \moodle_url('/local/oksigeniahechauka/screen.php', ['id' => $target['id']]))
                ->out(false) : ''];
    }

    /**
     * Who runs the screens, by name, for who cannot act: «Ya lo sabe Javier Santana».
     *
     * @return string
     */
    protected static function who_runs(): string {
        global $DB;
        $roleid = (int) $DB->get_field('role', 'id', ['shortname' => access::MANAGER]);
        if (!$roleid) {
            return '';
        }
        $users = get_role_users(
            $roleid,
            \context_system::instance(),
            false,
            'u.id, ' .
            \core_user\fields::for_name()->get_sql('u', false, '', '', false)->selects,
            'u.lastname, u.firstname',
            false,
            '',
            0,
            2
        );
        return phrases::join(array_map('fullname', $users));
    }

    /**
     * What is on the screens, in three groups, with its filters.
     *
     * @param array $items
     * @param array $screens
     * @param array $groups id => name
     * @param string $today
     * @param bool $limited
     * @param bool $publishall
     * @param int $userid
     * @param bool $canadd
     * @return array
     */
    protected static function content(
        array $items,
        array $screens,
        array $groups,
        string $today,
        bool $limited,
        bool $publishall,
        int $userid,
        bool $canadd
    ): array {
        global $DB;
        $c = self::C;
        $members = [];
        foreach ($DB->get_records('local_oksigeniahechauka_member') as $m) {
            $members[(int) $m->groupid][] = (int) $m->screenid;
        }
        $allscreens = $DB->get_records_menu('local_oksigeniahechauka_screen', null, 'sortorder, name', 'id, name');
        $authors = [];
        $ids = array_unique(array_filter(array_map(function ($i) {
            return (int) ($i->createdby ?? 0);
        }, $items)));
        if ($ids && !$limited) {
            $authors = $DB->get_records_list('user', 'id', $ids, '', 'id, ' .
                \core_user\fields::for_name()->get_sql('', false, '', '', false)->selects);
        }
        $out = ['now' => [], 'later' => [], 'done' => []];
        $counts = ['all' => 0, 'notice' => 0, 'media' => 0, 'event' => 0, 'ticker' => 0, 'agenda' => 0, 'table' => 0];
        $mine = 0;
        // What has already gone by grows for ever: the most recent of it, the rest counted.
        $moments = [];
        $done = [];
        foreach ($items as $item) {
            // An urgent notice is on until it is taken off or its hour comes.
            $moments[$item->id] = $item->type === 'urgent' ? (items::urgent_on($item, time()) ? 'now' : 'done') :
                phrases::moment($item, $today);
            if ($moments[$item->id] === 'done') {
                $done[$item->id] = (int) $item->timemodified;
            }
        }
        arsort($done);
        $shown = array_slice(array_keys($done), 0, self::DONE_MOST);
        $items = array_filter($items, function ($item) use ($moments, $shown) {
            return $moments[$item->id] !== 'done' || in_array($item->id, $shown);
        });
        // Where each one goes and its pictures, read at once for the whole list.
        $ids = array_map(function ($item) {
            return (int) $item->id;
        }, $items);
        items::prime_targets($ids);
        files::prime([files::MEDIA, files::POSTER], $ids);
        foreach ($items as $item) {
            $moment = $moments[$item->id];
            $row = self::row(
                $item,
                $moment,
                $today,
                $members,
                $allscreens,
                $groups,
                $authors,
                $limited,
                $publishall,
                $userid
            );
            $out[$moment][] = $row;
            if ($moment !== 'done') {
                $counts['all']++;
                // An urgent notice counts among the notices.
                $counts[$item->type === 'urgent' ? 'notice' : ($item->type === 'album' ? 'media' : $item->type)]++;
                $mine += $row['mine'] ? 1 : 0;
            }
        }
        if (!$items) {
            return ['empty' => self::empty_state($limited, $groups, $canadd)];
        }
        $filters = [];
        foreach (['all', 'notice', 'media', 'event', 'ticker', 'agenda', 'table'] as $type) {
            if ($type === 'all' || $counts[$type]) {
                $filters[] = ['type' => $type, 'label' => get_string('filter_' . $type, $c), 'count' => $counts[$type],
                    'pressed' => $type === 'all'];
            }
        }
        return [
            'title' => get_string($limited ? 'content_mine' : 'content_title', $c),
            'filters' => $filters,
            'hasfilters' => count($filters) > 2,
            'scope' => $publishall && $mine && $mine < $counts['all'],
            'now' => $out['now'],
            'nowcount' => count($out['now']),
            'later' => $out['later'],
            'latercount' => count($out['later']),
            'done' => $out['done'],
            'donecount' => count($done),
            'donemore' => count($done) > self::DONE_MOST ? get_string('group_done_most', $c, self::DONE_MOST) : '',
            'clockicon' => icons::svg('clock'),
            'chevicon' => icons::svg('chev'),
        ] + self::forget_primed();
    }

    /**
     * What was read at once for the list, forgotten once it is drawn.
     *
     * @return array nothing, to add
     */
    protected static function forget_primed(): array {
        items::prime_targets([]);
        files::prime([], []);
        return [];
    }

    /**
     * A row of the list: the piece drawn as on the screens, its title and meta, when, where and what one may do.
     *
     * @param \stdClass $item
     * @param string $moment now, later, done
     * @param string $today
     * @param array $members group => screen ids
     * @param array $allscreens id => name
     * @param array $groups id => name
     * @param array $authors id => user
     * @param bool $limited
     * @param bool $publishall
     * @param int $userid
     * @return array
     */
    protected static function row(
        \stdClass $item,
        string $moment,
        string $today,
        array $members,
        array $allscreens,
        array $groups,
        array $authors,
        bool $limited,
        bool $publishall,
        int $userid
    ): array {
        global $OUTPUT;
        $c = self::C;
        $data = items::data($item);
        $title = format_string($item->title);
        $thumb = self::thumb($item, $data);
        $kind = $item->type === 'media' ? ($thumb['isvideo'] ? 'video' : 'photo') : $item->type;
        $photos = $item->type === 'album' ? files::count(files::MEDIA, (int) $item->id) : 0;
        $meta = [];
        if ($item->type === 'notice' && !empty($data['important'])) {
            $meta[] = ['flag' => true, 'text' => get_string('flag_important', $c), 'icon' => icons::svg('urgent')];
        }
        if ($item->type === 'event' && !empty($data['start'])) {
            $start = (int) $data['start'];
            // What it says and when, each on its own: a text that ends in a full stop never gets a comma after it.
            $said = trim(items::plain((string) $item->body));
            if ($said !== '') {
                $meta[] = ['text' => $said];
            }
            $meta[] = ['text' => phrases::weekday(schedule::day($start)) . ', ' . phrases::hour($start)];
        }
        if ($item->type === 'table') {
            $meta[] = ['text' => ($data['result'] ?? '') === 'ok' ? get_string('table_meta', $c, (object) [
                'count' => (int) ($data['count'] ?? 0), 'ago' => phrases::ago(time() - (int) ($data['fetched'] ?? 0))]) :
                get_string('table_meta_failed', $c)];
        }
        if ($item->type === 'agenda') {
            $meta[] = ['text' => ($data['result'] ?? '') === 'ok' ? get_string('agenda_meta', $c, (object) [
                'count' => (int) ($data['count'] ?? 0), 'ago' => phrases::ago(time() - (int) ($data['fetched'] ?? 0))]) :
                get_string('agenda_meta_failed', $c)];
        }
        $author = $authors[(int) ($item->createdby ?? 0)] ?? null;
        if ($author && (int) $author->id !== $userid) {
            $meta[] = ['text' => get_string('by', $c, fullname($author))];
        }

        if ($item->type === 'urgent') {
            $ends = (int) ($data['ends'] ?? 0);
            $item = clone $item;
            if ($ends && $ends <= time()) {
                $item->visible = 0;
            }
        }
        $when = $item->type === 'urgent' ? ['when' => !empty($data['ends']) ? get_string(
            'urgent_until_at',
            $c,
            phrases::hour((int) $data['ends'])
        ) : get_string('urgent_until_off', $c), 'small' => '', 'soon' => false] :
            ($item->type === 'agenda' || $item->type === 'table' ? ['when' => get_string('when_always', $c),
            'small' => get_string($item->type === 'table' ? 'when_table' : 'when_agenda', $c), 'soon' => false] :
            phrases::when($item, $today));
        if (!$item->visible) {
            $when = ['when' => get_string('when_hidden', $c), 'small' => '', 'soon' => false];
        }
        $where = self::where($item, $members, $allscreens, $groups);

        $actions = [];
        $menu = '';
        if (access::may_edit($item)) {
            $panel = new \moodle_url('/local/oksigeniahechauka/index.php');
            $act = function (string $action) use ($panel, $item) {
                return new \moodle_url($panel, ['action' => $action, 'id' => $item->id, 'sesskey' => sesskey()]);
            };
            $edit = new \moodle_url('/local/oksigeniahechauka/edit.php', ['id' => $item->id]);
            if ($moment === 'done' && !$item->visible) {
                $actions[] = ['url' => $act('show')->out(false), 'label' => get_string('act_show', $c),
                    'icon' => icons::svg('reload')];
            } else if ($moment === 'done') {
                $actions[] = ['url' => $edit->out(false), 'label' => get_string('act_show', $c),
                    'icon' => icons::svg('reload')];
            } else if ($item->type !== 'urgent') {
                $actions[] = ['url' => $edit->out(false), 'label' => get_string('edit'), 'icon' => ''];
            }
            $am = new \action_menu();
            $am->set_menu_trigger(icons::svg('dots') . \html_writer::span(
                get_string('more_actions', $c, $title),
                'visually-hidden sr-only'
            ), 'btn btn-sm btn-outline-secondary btn-icon no-caret');
            // Also in the menu: on a phone the menu is the only button of the row.
            if ($item->type !== 'urgent') {
                $am->add_secondary_action(new \action_link($edit, get_string('edit')));
            }
            if ($moment !== 'done') {
                $am->add_secondary_action(new \action_link($act('hide'), get_string('act_hide', $c)));
            }
            if ($publishall && $item->type === 'media') {
                $am->add_secondary_action(new \action_link($act('up'), get_string('act_up', $c)));
                $am->add_secondary_action(new \action_link($act('down'), get_string('act_down', $c)));
            }
            if (items::copyable($item)) {
                $am->add_secondary_action(new \action_link($act('duplicate'), get_string('act_duplicate', $c)));
            }
            $am->add_secondary_action(new \action_link($act('delete'), get_string('delete')));
            $menu = $OUTPUT->render($am);
        }

        return [
            'id' => (int) $item->id,
            'type' => $item->type === 'urgent' ? 'notice' : ($item->type === 'album' ? 'media' : $item->type),
            'mine' => (int) ($item->createdby ?? 0) === $userid,
            'title' => $title,
            'thumb' => $thumb,
            'kind' => get_string('kind_' . $kind, $c) . ($thumb['video'] ? ', ' . $thumb['video'] : '') .
                ($thumb['unready'] ? ', ' . $thumb['unready'] : '') .
                ($photos ? ', ' . get_string('kind_album_photos', $c, $photos) : ''),
            'kindicon' => icons::svg(['photo' => 'photo', 'video' => 'video', 'album' => 'photo', 'notice' => 'notice',
                'event' => 'event', 'ticker' => 'ticker', 'agenda' => 'agenda', 'table' => 'table', 'urgent' => 'urgent'][$kind]),
            'meta' => $meta,
            'when' => $when['when'],
            'whensmall' => $when['small'],
            'soon' => $when['soon'],
            'where' => $where['where'],
            'wheresmall' => $where['small'],
            'clockicon' => icons::svg('clock'),
            'screensicon' => icons::svg('screens'),
            'actions' => $actions,
            'menu' => $menu,
        ];
    }

    /**
     * The thumb of a row, drawn with the screens' own pieces.
     *
     * @param \stdClass $item
     * @param array $data
     * @return array
     */
    protected static function thumb(\stdClass $item, array $data): array {
        $out = ['type' => $item->type, 'image' => '', 'vertical' => false, 'isvideo' => false, 'video' => '', 'unready' => '',
            'important' => false,
            'stage' => 0, 'day' => '', 'num' => '', 'agenda' => []];
        if ($item->type === 'media' || $item->type === 'album') {
            $out['type'] = 'media';
            $media = files::first(files::MEDIA, (int) $item->id);
            $poster = files::first(files::POSTER, (int) $item->id);
            $image = $poster ?: ($media && $media->is_valid_image() ? $media : null);
            if ($image) {
                $out['image'] = \moodle_url::make_pluginfile_url(
                    $image->get_contextid(),
                    self::C,
                    $image->get_filearea(),
                    $item->id,
                    '/',
                    $image->get_filename()
                )->out(false);
                $size = $image->get_imageinfo();
                $out['vertical'] = $size && $size['height'] > $size['width'];
            }
            if ($media && video::is_video($media)) {
                $seconds = (int) round((float) ($data['videoduration'] ?? 0));
                $out['isvideo'] = true;
                $out['video'] = $seconds ? floor($seconds / 60) . ':' . sprintf('%02d', $seconds % 60) : '';
                // Without its length it was not made ready: said so when the server has no ffmpeg to do it.
                $out['unready'] = !$seconds && !video::ffmpeg() ? get_string('video_unready', 'local_oksigeniahechauka') : '';
                if (!empty($data['videowidth']) && !empty($data['videoheight'])) {
                    $out['vertical'] = $data['videoheight'] > $data['videowidth'];
                }
            }
        } else if ($item->type === 'notice' || $item->type === 'urgent') {
            $out['important'] = $item->type === 'urgent' || !empty($data['important']);
            $out['isnotice'] = true;
        } else if ($item->type === 'event' && !empty($data['start'])) {
            $day = schedule::day((int) $data['start']);
            $words = explode(' ', phrases::weekday($day));
            $out['day'] = \core_text::substr($words[0], 0, 3);
            $out['num'] = $words[1] ?? '';
            $out['stage'] = categories::resolve($data['category'] ?? ($data['color'] ?? 0));
        } else if ($item->type === 'agenda' || $item->type === 'table') {
            foreach ([0, 0, 2, 0, 3, 0, 0, 0, 1, 0, 0, 4, 0, 0, 0, 2, 2, 0, 0, 0, 0] as $stage) {
                $out['agenda'][] = ['stage' => $stage ? 's' . $stage : ''];
            }
        }
        $look = ['urgent' => 'notice', 'album' => 'media', 'table' => 'agenda'];
        $out['is' . ($look[$item->type] ?? $item->type)] = true;
        if ($item->type === 'album') {
            $out['photos'] = files::count(files::MEDIA, (int) $item->id);
        }
        return $out;
    }

    /**
     * Where an item shows, said short: «Todas las pantallas», «Infantil» with «2 pantallas» under it, or the screens.
     *
     * @param \stdClass $item
     * @param array $members
     * @param array $allscreens
     * @param array $groups
     * @return array where, small
     */
    protected static function where(\stdClass $item, array $members, array $allscreens, array $groups): array {
        $c = self::C;
        $targets = items::targets($item);
        if ($targets['all']) {
            return ['where' => get_string('where_all', $c), 'small' => ''];
        }
        $names = [];
        $ids = [];
        foreach ($targets['groups'] as $g) {
            if (isset($groups[$g])) {
                $names[] = format_string($groups[$g]);
                $ids = array_merge($ids, $members[$g] ?? []);
            }
        }
        foreach ($targets['screens'] as $s) {
            if (isset($allscreens[$s])) {
                $names[] = format_string($allscreens[$s]);
                $ids[] = $s;
            }
        }
        if (!$names) {
            return ['where' => get_string('where_nowhere', $c), 'small' => ''];
        }
        $n = count(array_unique($ids));
        return ['where' => phrases::join($names), 'small' => $targets['groups'] ? ($n === 1 ?
            get_string('where_one', $c) : get_string('where_n', $c, $n)) : ''];
    }

    /**
     * Nothing yet: what already works, and the next step.
     *
     * @param bool $limited
     * @param array $groups
     * @param bool $canadd
     * @return array
     */
    protected static function empty_state(bool $limited, array $groups, bool $canadd): array {
        global $USER, $DB;
        $c = self::C;
        $config = get_config($c);
        // With no screen yet, the only step is the first one: what is added would go nowhere.
        if (!$DB->record_exists_select('local_oksigeniahechauka_screen', 'keyhash IS NOT NULL')) {
            $runs = access::can('managescreens');
            $first = $runs ? [['url' => (new \moodle_url('/local/oksigeniahechauka/screens.php'))->out(false) . '#add',
                'label' => get_string('addscreen_card', $c), 'icon' => icons::svg('plus'), 'primary' => true]] : [];
            return ['title' => get_string('empty_noscreens_title', $c),
                'text' => get_string($runs ? 'empty_noscreens_text' : 'empty_noscreens_wait', $c),
                'add' => $first, 'hasadd' => (bool) $first, 'section' => get_string('content_title', $c)];
        }
        $add = [];
        if ($canadd) {
            $add[] = ['url' => (new \moodle_url('/local/oksigeniahechauka/edit.php', ['type' => 'notice']))->out(false),
                'label' => get_string('add_notice_btn', $c), 'icon' => icons::svg('notice'), 'primary' => true];
            $add[] = ['url' => (new \moodle_url('/local/oksigeniahechauka/edit.php', ['type' => 'media']))->out(false),
                'label' => get_string('add_photo_btn', $c), 'icon' => icons::svg('photo'), 'primary' => false];
        }
        if ($limited) {
            $names = array_map('format_string', array_intersect_key($groups, array_flip(access::groups_of((int) $USER->id))));
            return ['title' => get_string('empty_mine_title', $c), 'text' => get_string(
                'empty_mine_text',
                $c,
                phrases::join($names)
            ), 'add' => $add, 'hasadd' => (bool) $add, 'section' => get_string('content_mine', $c)];
        }
        $alone = [];
        if (!empty($config->sourcemenu)) {
            $alone[] = get_string('alone_menu', $c);
        }
        if (!empty($config->sourcecalendar)) {
            $alone[] = get_string('alone_agenda', $c);
        }
        if (!empty($config->sourceweather) && !empty($config->lat)) {
            $alone[] = get_string('alone_weather', $c);
        }
        $text = !$alone ? 'empty_text_none' : (count($alone) === 1 ? 'empty_text_one' : 'empty_text');
        return ['title' => $alone ? get_string('empty_title', $c, phrases::join($alone)) :
            get_string('empty_title_none', $c), 'text' => get_string($text, $c), 'add' => $add,
            'hasadd' => (bool) $add, 'section' => get_string('content_title', $c)];
    }
}
