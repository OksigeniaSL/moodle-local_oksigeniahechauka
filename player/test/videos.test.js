import test from 'node:test';
import assert from 'node:assert/strict';
import {TIZEN_WAYS, VideoWay, WAYS, waysOf} from '../src/videos.js';

const DAY = '2026-11-25';

function keeper() {
    const kept = {};
    return {get: (k) => (k in kept ? kept[k] : null), set: (k, v) => {
        kept[k] = v;
    }, kept};
}

test('a screen whose videos move from the kept address says so and tries nothing else', () => {
    const way = new VideoWay(keeper());
    assert.equal(way.report(DAY), null);
    assert.deepEqual(way.ways(), WAYS);
    way.moved('kept');
    assert.deepEqual(way.ways(), ['kept']);
    assert.deepEqual(way.report(DAY), {way: 'kept', moved: 1, stuck: 0, rest: false});
});

test('one that only moves them another way remembers it after a restart', () => {
    const keep = keeper();
    new VideoWay(keep).moved('stream');
    const again = new VideoWay(keep);
    assert.deepEqual(again.ways(), ['stream']);
    assert.deepEqual(again.report(DAY), {way: 'stream', moved: 0, stuck: 0, rest: false});
});

test('where none moves any way, they rest until tomorrow, and then it starts over', () => {
    const keep = keeper();
    const way = new VideoWay(keep);
    assert.equal(way.failed(DAY), false);
    assert.equal(way.failed(DAY), true);
    assert.equal(way.goes(DAY), false);
    assert.equal(way.report(DAY).rest, true);
    const again = new VideoWay(keep);
    assert.equal(again.goes(DAY), false);
    assert.equal(again.goes('2026-11-26'), true);
    assert.deepEqual(again.ways(), WAYS);
});

test('a file that fails now and then on a screen that plays does not stop the rest', () => {
    const way = new VideoWay(keeper());
    way.moved('kept');
    for (let i = 0; i < 3; i++) {
        assert.equal(way.failed(DAY), false);
    }
    way.moved('kept');
    for (let i = 0; i < 3; i++) {
        assert.equal(way.failed(DAY), false);
    }
    assert.equal(way.failed(DAY), true);
    assert.deepEqual(way.ways(), WAYS);
});

test('what is kept, damaged or refused, is as nothing', () => {
    assert.deepEqual(new VideoWay({get: () => '{', set: () => {}}).ways(), WAYS);
    assert.deepEqual(new VideoWay({get: () => '{"way":"other"}', set: () => {}}).ways(), WAYS);
    assert.equal(new VideoWay({get: () => null, set: () => {}}).goes(DAY), true);
});

test('a Samsung display tries the server\'s address first, and forgets a store way learnt before', () => {
    const tizen5 = 'Mozilla/5.0 (SMART-TV; LINUX; Tizen 5.0) AppleWebKit/537.36 (KHTML, like Gecko) Version/5.0 TV Safari/537.36';
    const tizen4 = 'Mozilla/5.0 (SMART-TV; LINUX; Tizen 4.0) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 TV Safari/537.36';
    const pi = 'Mozilla/5.0 (X11; Linux aarch64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36';
    assert.deepEqual(waysOf(tizen5), TIZEN_WAYS);
    assert.deepEqual(waysOf(tizen4), TIZEN_WAYS);
    assert.deepEqual(waysOf(pi), WAYS);
    assert.deepEqual(waysOf(''), WAYS);
    // The library on 2-12: «kept» learnt as sure, with the time of its videos going on and nothing on the glass.
    const keep = keeper();
    keep.set('videos', JSON.stringify({way: 'kept', sure: true, rest: ''}));
    const way = new VideoWay(keep, waysOf(tizen5));
    assert.deepEqual(way.ways(), TIZEN_WAYS);
    way.moved('stream');
    assert.deepEqual(new VideoWay(keep, waysOf(tizen5)).ways(), ['stream']);
    // A screen that is not a Samsung keeps what it learnt, with or without the mark of the first way.
    const pikeep = keeper();
    pikeep.set('videos', JSON.stringify({way: 'kept', sure: true, rest: ''}));
    assert.deepEqual(new VideoWay(pikeep, waysOf(pi)).ways(), ['kept']);
    // Where none moves, tomorrow it starts over from its own first way.
    const rest = new VideoWay(keeper(), TIZEN_WAYS);
    rest.failed(DAY);
    rest.failed(DAY);
    assert.equal(rest.way, 'stream');
});
