// The schedule rules of the contract, on fixed wall times: nothing here depends on the clock of the machine.

import {test} from 'node:test';
import assert from 'node:assert/strict';
import {dayNumber, eventOver, inRange, isDark, isLive, isPowerOn, isQuiet, liveItems, matchesWhen, urgentOf, wallOf,
    weekdayOf} from '../src/rules.js';

function wall(stamp) {
    const [date, hm] = stamp.split('T');
    const [h, m] = hm.split(':').map(Number);
    return {date, dow: weekdayOf(dayNumber(date)), min: h * 60 + m, stamp};
}

test('weekdays: 2 November 2026 is a Monday, 8 November a Sunday', () => {
    assert.equal(weekdayOf(dayNumber('2026-11-02')), 1);
    assert.equal(weekdayOf(dayNumber('2026-11-08')), 7);
    assert.equal(weekdayOf(dayNumber('1970-01-01')), 4);
});

test('wallOf reads the local clock of a Date', () => {
    const w = wallOf(new Date(2026, 10, 2, 9, 5));
    assert.deepEqual(w, {date: '2026-11-02', dow: 1, min: 545, stamp: '2026-11-02T09:05'});
});

test('no «when» is always on', () => {
    assert.equal(matchesWhen(undefined, wall('2026-11-02T10:00')), true);
    assert.equal(matchesWhen({}, wall('2026-11-02T10:00')), true);
});

test('first and last day are both included', () => {
    const when = {from: '2026-11-02', until: '2026-11-06'};
    assert.equal(matchesWhen(when, wall('2026-11-01T23:59')), false);
    assert.equal(matchesWhen(when, wall('2026-11-02T00:00')), true);
    assert.equal(matchesWhen(when, wall('2026-11-06T23:59')), true);
    assert.equal(matchesWhen(when, wall('2026-11-07T00:00')), false);
});

test('a single day, only a first day, only a last day', () => {
    const one = {from: '2026-11-04', until: '2026-11-04'};
    assert.equal(matchesWhen(one, wall('2026-11-03T12:00')), false);
    assert.equal(matchesWhen(one, wall('2026-11-04T12:00')), true);
    assert.equal(matchesWhen(one, wall('2026-11-05T12:00')), false);
    const from = {from: '2026-11-04'};
    assert.equal(matchesWhen(from, wall('2026-11-03T23:59')), false);
    assert.equal(matchesWhen(from, wall('2027-06-30T12:00')), true);
    const until = {until: '2026-11-04'};
    assert.equal(matchesWhen(until, wall('2025-01-01T12:00')), true);
    assert.equal(matchesWhen(until, wall('2026-11-05T00:00')), false);
});

test('everything at once: some days, between two dates, at some hours, every other week', () => {
    const when = {from: '2026-11-02', until: '2026-11-30', days: [1, 3], times: [['08:00', '10:30'], ['16:00', '17:00']],
        every: 2};
    assert.equal(matchesWhen(when, wall('2026-11-02T09:00')), true);
    assert.equal(matchesWhen(when, wall('2026-11-02T11:00')), false);
    assert.equal(matchesWhen(when, wall('2026-11-04T16:30')), true);
    assert.equal(matchesWhen(when, wall('2026-11-03T09:00')), false);
    assert.equal(matchesWhen(when, wall('2026-11-09T09:00')), false);
    assert.equal(matchesWhen(when, wall('2026-11-16T09:00')), true);
    assert.equal(matchesWhen(when, wall('2026-12-14T09:00')), false);
});

test('weekdays of the rule', () => {
    const when = {days: [1, 3, 5]};
    assert.equal(matchesWhen(when, wall('2026-11-02T10:00')), true);
    assert.equal(matchesWhen(when, wall('2026-11-03T10:00')), false);
    assert.equal(matchesWhen(when, wall('2026-11-04T10:00')), true);
});

test('time ranges: start included, end excluded, and across midnight', () => {
    assert.equal(inRange(['08:00', '10:30'], 8 * 60), true);
    assert.equal(inRange(['08:00', '10:30'], 10 * 60 + 30), false);
    assert.equal(inRange(['22:00', '02:00'], 23 * 60), true);
    assert.equal(inRange(['22:00', '02:00'], 60), true);
    assert.equal(inRange(['22:00', '02:00'], 12 * 60), false);
    const when = {times: [['08:00', '09:00'], ['14:00', '15:00']]};
    assert.equal(matchesWhen(when, wall('2026-11-02T14:30')), true);
    assert.equal(matchesWhen(when, wall('2026-11-02T11:00')), false);
});

test('every two weeks counts from the week of the first day', () => {
    // From Wednesday 4 November: weeks of 2, 16 and 30 November are on; 9 and 23 are off.
    const when = {from: '2026-11-04', every: 2, days: [1]};
    assert.equal(matchesWhen(when, wall('2026-11-02T10:00')), false);
    assert.equal(matchesWhen(when, wall('2026-11-09T10:00')), false);
    assert.equal(matchesWhen(when, wall('2026-11-16T10:00')), true);
    assert.equal(matchesWhen(when, wall('2026-11-23T10:00')), false);
    assert.equal(matchesWhen(when, wall('2026-11-30T10:00')), true);
    assert.equal(matchesWhen({from: '2026-11-04', every: 2}, wall('2026-11-05T10:00')), true);
});

test('every three weeks, across the end of a year', () => {
    const when = {from: '2026-12-21', every: 3};
    assert.equal(matchesWhen(when, wall('2026-12-23T10:00')), true);
    assert.equal(matchesWhen(when, wall('2026-12-30T10:00')), false);
    assert.equal(matchesWhen(when, wall('2027-01-11T10:00')), true);
});

test('an event goes away once it is over', () => {
    const ev = {type: 'event', start: '2026-11-02T10:30', end: '2026-11-02T11:30'};
    assert.equal(eventOver(ev, wall('2026-11-02T11:00')), false);
    assert.equal(eventOver(ev, wall('2026-11-02T11:30')), true);
    // Without an end, an hour.
    assert.equal(eventOver({type: 'event', start: '2026-11-02T10:30'}, wall('2026-11-02T10:31')), false);
    assert.equal(eventOver({type: 'event', start: '2026-11-02T10:30'}, wall('2026-11-02T11:30')), true);
    assert.equal(eventOver({type: 'event', start: '2026-11-02T23:30'}, wall('2026-11-03T00:15')), false);
    const allday = {type: 'event', start: '2026-11-02', allday: true};
    assert.equal(eventOver(allday, wall('2026-11-02T23:00')), false);
    assert.equal(eventOver(allday, wall('2026-11-03T00:00')), true);
    assert.equal(isLive(ev, wall('2026-11-02T12:00')), false);
});

test('power hours', () => {
    const power = [{days: [1, 2, 3, 4, 5], on: '07:30', off: '18:30'}];
    assert.equal(isPowerOn(power, wall('2026-11-02T07:29')), false);
    assert.equal(isPowerOn(power, wall('2026-11-02T07:30')), true);
    assert.equal(isPowerOn(power, wall('2026-11-02T18:30')), false);
    assert.equal(isPowerOn(power, wall('2026-11-07T10:00')), false);
    assert.equal(isPowerOn(undefined, wall('2026-11-07T10:00')), true);
});

test('quiet around the end of the power hours, when the device may cut the power', () => {
    const power = [{days: [1, 2, 3, 4, 5], on: '07:05', off: '19:55'}];
    assert.equal(isQuiet(power, wall('2026-11-30T19:52')), false);
    assert.equal(isQuiet(power, wall('2026-11-30T19:53')), true);
    assert.equal(isQuiet(power, wall('2026-11-30T20:00')), true);
    assert.equal(isQuiet(power, wall('2026-11-30T20:39')), true);
    assert.equal(isQuiet(power, wall('2026-11-30T20:40')), false);
    assert.equal(isQuiet(power, wall('2026-11-30T12:00')), false);
    // Not on a day without hours, nor without hours at all.
    assert.equal(isQuiet(power, wall('2026-12-05T20:00')), false);
    assert.equal(isQuiet(undefined, wall('2026-11-30T20:00')), false);
    assert.equal(isQuiet([{on: '00:00', off: '00:00'}], wall('2026-11-30T20:00')), false);
    // A second window that carries on from the first: no end there.
    const two = [{days: [6], on: '08:05', off: '12:00'}, {days: [6], on: '12:00', off: '12:55'}];
    assert.equal(isQuiet(two, wall('2026-12-05T12:00')), false);
    assert.equal(isQuiet(two, wall('2026-12-05T13:00')), true);
    // An end late at night: its quiet minutes go on past midnight, into the next day.
    const late = [{days: [1], on: '18:00', off: '23:50'}];
    assert.equal(isQuiet(late, wall('2026-11-30T23:55')), true);
    assert.equal(isQuiet(late, wall('2026-12-01T00:34')), true);
    assert.equal(isQuiet(late, wall('2026-12-01T00:35')), false);
});

test('the dark theme: always, never or by hours', () => {
    assert.equal(isDark({mode: 'dark'}, wall('2026-11-02T12:00')), true);
    assert.equal(isDark({mode: 'light'}, wall('2026-11-02T22:00')), false);
    const auto = {mode: 'auto', dark_from: '19:00', dark_until: '07:30'};
    assert.equal(isDark(auto, wall('2026-11-02T20:00')), true);
    assert.equal(isDark(auto, wall('2026-11-02T06:00')), true);
    assert.equal(isDark(auto, wall('2026-11-02T12:00')), false);
});

test('live items of a zone, in their order', () => {
    const items = [
        {id: 'b', zone: 'main', order: 2},
        {id: 'a', zone: 'main', order: 1},
        {id: 'c', zone: 'side', order: 0},
        {id: 'd', zone: 'main', order: 3, when: {until: '2026-11-01'}},
    ];
    assert.deepEqual(liveItems(items, 'main', wall('2026-11-02T10:00')).map((i) => i.id), ['a', 'b']);
});

test('the urgent notice on now: the newest live one, until it ends', () => {
    const wall = wallOf(new Date(2026, 10, 2, 10, 46));
    const items = [
        {id: 'i1', type: 'urgent', zone: 'urgent', title: 'Old', ends: '2026-11-02T10:00'},
        {id: 'i2', type: 'urgent', zone: 'urgent', title: 'Simulacro'},
        {id: 'i3', type: 'notice', zone: 'side', title: 'Not this'},
    ];
    assert.equal(urgentOf(items, wall).id, 'i2');
    assert.equal(urgentOf([items[0]], wall), null);
    assert.equal(urgentOf([{...items[1], ends: '2026-11-02T11:46'}], wall).id, 'i2');
    assert.equal(urgentOf([], wall), null);
});
