// The schedule rules of the contract («when», power hours, the dark theme), evaluated on the wall clock of the screen.
// Pure functions: the same code runs on the screen, in the preview of the panel and in the tests.

import {here} from './zone.js';

const MS_DAY = 86400000;

function two(n) {
    return (n < 10 ? '0' : '') + n;
}

/**
 * The wall clock of a moment, by the clocks of the centre (zone.js); by the device's until a manifest says its zone.
 *
 * @param {Date} moment
 * @returns {{date: string, dow: number, min: number, stamp: string}}
 */
export function wallOf(moment) {
    const d = here(moment);
    const date = d.getFullYear() + '-' + two(d.getMonth() + 1) + '-' + two(d.getDate());
    const dow = d.getDay() === 0 ? 7 : d.getDay();
    const min = d.getHours() * 60 + d.getMinutes();
    return {date, dow, min, stamp: date + 'T' + two(d.getHours()) + ':' + two(d.getMinutes())};
}

/** Minutes from midnight of "HH:MM". */
export function toMinutes(hm) {
    const p = String(hm).split(':');
    return parseInt(p[0], 10) * 60 + parseInt(p[1] || '0', 10);
}

/** Days since 1970-01-01 of "YYYY-MM-DD", whatever the time zone. */
export function dayNumber(ymd) {
    const p = String(ymd).split('-');
    return Math.floor(Date.UTC(+p[0], +p[1] - 1, +p[2]) / MS_DAY);
}

/** "YYYY-MM-DD" of a day number (dayNumber's inverse). */
export function dateFromNumber(n) {
    return new Date(n * MS_DAY).toISOString().slice(0, 10);
}

/** ISO weekday (1 Monday … 7 Sunday) of a day number: 1970-01-01 was a Thursday. */
export function weekdayOf(day) {
    return ((day + 3) % 7 + 7) % 7 + 1;
}

/** Whether a minute of the day falls in one ["HH:MM", "HH:MM"] range; a range can cross midnight. */
export function inRange(range, min) {
    const a = toMinutes(range[0]);
    const b = toMinutes(range[1]);
    if (a === b) {
        return true;
    }
    return a < b ? (min >= a && min < b) : (min >= a || min < b);
}

/**
 * Whether a «when» of the contract holds at a wall time. No «when» means always.
 *
 * @param {object|undefined} when {from, until, days, times, every}
 * @param {{date: string, dow: number, min: number}} wall
 */
export function matchesWhen(when, wall) {
    if (!when) {
        return true;
    }
    if (when.from && wall.date < when.from) {
        return false;
    }
    if (when.until && wall.date > when.until) {
        return false;
    }
    if (when.days && when.days.length && when.days.indexOf(wall.dow) === -1) {
        return false;
    }
    if (when.times && when.times.length) {
        let any = false;
        for (let i = 0; i < when.times.length; i++) {
            if (inRange(when.times[i], wall.min)) {
                any = true;
                break;
            }
        }
        if (!any) {
            return false;
        }
    }
    if (when.every > 1 && when.from) {
        const start = dayNumber(when.from);
        const monday = start - (weekdayOf(start) - 1);
        const today = dayNumber(wall.date);
        const week = Math.floor((today - monday) / 7);
        if (week < 0 || week % when.every !== 0) {
            return false;
        }
    }
    return true;
}

/** When an event stops being news: its end, its start without an end, or the end of its day if it is all day. */
export function eventOver(item, wall) {
    const last = item.end || item.start;
    if (!last) {
        return false;
    }
    if (item.allday) {
        return wall.date > last.slice(0, 10);
    }
    if (!item.end) {
        // Without an end it stays an hour: «10:00 Museum visit» is news while it is happening.
        const startMin = dayNumber(last.slice(0, 10)) * 1440 + toMinutes(last.slice(11, 16));
        return dayNumber(wall.date) * 1440 + wall.min >= startMin + 60;
    }
    return wall.stamp >= last.slice(0, 16);
}

/** Whether an item is on at a wall time. */
export function isLive(item, wall) {
    if (!matchesWhen(item.when, wall)) {
        return false;
    }
    if (item.type === 'event' && eventOver(item, wall)) {
        return false;
    }
    return true;
}

/** Whether the screen should be on, after the «power» of the manifest. No power hours means always on. */
export function isPowerOn(power, wall) {
    if (!power || !power.length) {
        return true;
    }
    for (let i = 0; i < power.length; i++) {
        const p = power[i];
        if (p.days && p.days.length && p.days.indexOf(wall.dow) === -1) {
            continue;
        }
        if (inRange([p.on, p.off], wall.min)) {
            return true;
        }
    }
    return false;
}

/** Minutes before the end of the power hours, and after it, in which the player writes nothing (isQuiet). */
export const QUIET_BEFORE = 2;
export const QUIET_AFTER = 45;

/**
 * Whether the screen is in the minutes around the end of its power hours, when the device itself may cut the power: a
 * television's own timer, set a few minutes after the screen's hours by a clock that may be some minutes out. Then the
 * player asks for nothing and keeps nothing, since a cut in the middle of a write can break what the browser keeps and
 * leave the screen black at the next start (two Samsung displays, three mornings, always the first start after their
 * timer). A window that another one carries on does not end.
 */
export function isQuiet(power, wall) {
    if (!power || !power.length) {
        return false;
    }
    const yesterday = wall.dow === 1 ? 7 : wall.dow - 1;
    for (let i = 0; i < power.length; i++) {
        const p = power[i];
        const on = toMinutes(p.on);
        const off = toMinutes(p.off);
        if (on === off) {
            continue;
        }
        const days = p.days && p.days.length ? p.days : null;
        // Today's end, and yesterday's when it ends so late that its quiet minutes go past midnight.
        const ends = [];
        if (!days || days.indexOf(wall.dow) !== -1) {
            ends.push({dow: wall.dow, at: off});
        }
        if (off + QUIET_AFTER > 1440 && (!days || days.indexOf(yesterday) !== -1)) {
            ends.push({dow: yesterday, at: off - 1440});
        }
        for (let j = 0; j < ends.length; j++) {
            const at = ends[j].at;
            if (wall.min < at - QUIET_BEFORE || wall.min >= at + QUIET_AFTER) {
                continue;
            }
            const end = ends[j].dow === wall.dow ? at : at + 1440;
            if (!isPowerOn(power, {dow: end >= 1440 ? (ends[j].dow % 7) + 1 : ends[j].dow, min: end % 1440})) {
                return true;
            }
        }
    }
    return false;
}

/** Whether the dark theme is on: always, never or by hours. */
export function isDark(theme, wall) {
    if (!theme || !theme.mode || theme.mode === 'light') {
        return false;
    }
    if (theme.mode === 'dark') {
        return true;
    }
    if (theme.mode === 'auto' && theme.dark_from && theme.dark_until) {
        return inRange([theme.dark_from, theme.dark_until], wall.min);
    }
    return false;
}

/** The live items of a zone, in their order. */
export function liveItems(items, zone, wall) {
    const out = [];
    for (let i = 0; i < items.length; i++) {
        const it = items[i];
        if (it.zone === zone && isLive(it, wall)) {
            out.push(it);
        }
    }
    // Chromium 56's sort is not stable past ten items: items of the same order keep the manifest's (the networks one a turn,
    // Marandu's channel first, come in the order Hechauka gives them).
    const at = out.map(function (it, i) {
        return {it: it, i: i};
    });
    at.sort(function (a, b) {
        return (a.it.order || 0) - (b.it.order || 0) || a.i - b.i;
    });
    return at.map(function (x) {
        return x.it;
    });
}

/**
 * The urgent notice on now, if any: the newest one whose «when» is live and whose «ends» has not come. It covers the
 * whole screen until it is taken off (the panel's «Aviso urgente»).
 *
 * @param {object[]} items
 * @param {{date: string, dow: number, min: number, stamp: string}} wall
 * @returns {object|null}
 */
export function urgentOf(items, wall) {
    let found = null;
    (items || []).forEach(function (it) {
        if (it.type === 'urgent' && isLive(it, wall) && !(it.ends && it.ends <= wall.stamp)) {
            found = it;
        }
    });
    return found;
}

/** The uses a screen can have; the first is the default. */
export const USES = ['info', 'showcase', 'mixed'];

/**
 * What the screen is for now: its use, or another one at some hours («useplan», days 1 Monday to 7 Sunday, from and
 * until, until before from crossing midnight, «24:00» the end of the day).
 *
 * @param {object} m the manifest
 * @param {{dow: number, min: number}} wall
 * @returns {string} info, showcase or mixed
 */
export function useOf(m, wall) {
    const plan = (m && m.useplan) || [];
    for (let i = 0; i < plan.length; i++) {
        const w = plan[i];
        if (!w || USES.indexOf(w.use) === -1 || (w.days && w.days.length && w.days.indexOf(wall.dow) === -1)) {
            continue;
        }
        if (inRange([w.from, w.until === '24:00' ? '00:00' : w.until], wall.min)) {
            return w.use;
        }
    }
    return m && USES.indexOf(m.use) !== -1 ? m.use : USES[0];
}
