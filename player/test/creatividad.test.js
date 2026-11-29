// «Las creatividades»: the piece of the screen's shape, where its name goes, the box it gets, the sentence of its name,
// and its movement.

import {test} from 'node:test';
import assert from 'node:assert/strict';
import {aspectOf, boxOf, mediaFor, nameOf, placeOf, SIDE_MIN} from '../src/creatividad.js';
import {rulesOf} from '../src/movimiento.js';

const H = {url: 'h.mp4', width: 1920, height: 1080};
const V = {url: 'v.mp4', width: 1080, height: 1920};

test('the piece of the screen\'s shape, else the other one, else none', () => {
    assert.equal(mediaFor({h: H, v: V}, true), H);
    assert.equal(mediaFor({h: H, v: V}, false), V);
    assert.equal(mediaFor({h: H}, false), H);
    assert.equal(mediaFor({v: V}, true), V);
    assert.equal(mediaFor({}, true), null);
    assert.equal(mediaFor(null, false), null);
});

test('the shape comes from the media, else 16:9', () => {
    assert.equal(aspectOf(V), 1080 / 1920);
    assert.equal(aspectOf({}), 16 / 9);
    assert.equal(aspectOf(null), 16 / 9);
});

test('beside on a wide screen with room to spare, under it otherwise', () => {
    // A wide body (the header and the ticker taken): a 16:9 piece at full height leaves more than its share.
    assert.equal(placeOf(1840, 640, 16 / 9, true), 'lado');
    // A body almost of the piece's shape: under.
    assert.equal(placeOf(1840, 980, 16 / 9, true), 'abajo');
    // An upright piece on a wide screen: always beside.
    assert.equal(placeOf(1840, 900, 9 / 16, true), 'lado');
    // An upright screen: always under.
    assert.equal(placeOf(1020, 1500, 9 / 16, false), 'abajo');
    assert.equal(placeOf(1020, 1500, 16 / 9, false), 'abajo');
    assert.ok(SIDE_MIN > 0.2 && SIDE_MIN < 0.3);
});

test('the box keeps the piece whole: as wide as the room, or as high', () => {
    assert.deepEqual(boxOf(1600, 600, 16 / 9), {w: 1066, h: 600});
    assert.deepEqual(boxOf(1000, 1600, 16 / 9), {w: 1000, h: 562});
    assert.deepEqual(boxOf(1000, 1300, 9 / 16), {w: 731, h: 1300});
    assert.deepEqual(boxOf(100, -20, 16 / 9), {w: 0, h: 0});
});

test('the name is one sentence: the series, and the title after a colon', () => {
    const series = {pizarra: 'La pizarra de hoy', any: 'Hoy en la pantalla'};
    assert.deepEqual(nameOf({kind: 'pizarra', title: 'por qué llueve'}, series), {series: 'La pizarra de hoy', title: 'por qué llueve'});
    assert.deepEqual(nameOf({kind: 'pizarra', title: ''}, series), {series: 'La pizarra de hoy', title: ''});
    assert.deepEqual(nameOf({kind: 'papel', title: 'el volcán'}, series), {series: 'Hoy en la pantalla', title: 'el volcán'});
    assert.deepEqual(nameOf({kind: 'pizarra', label: 'La pizarra del lunes', title: 'el eclipse'}, series),
        {series: 'La pizarra del lunes', title: 'el eclipse'});
});

test('it moves as the other slides do: the plate, then the name', () => {
    const rules = rulesOf('creatividad');
    assert.ok(rules.length >= 2);
    assert.equal(rules[0][0], '.hk-cre');
});
