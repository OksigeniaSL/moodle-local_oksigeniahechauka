// «Novedades de la biblioteca»: whether each book can be taken now, from the manifest's state, and its words, which the page
// gives the player in every language of the plugin.
import {test} from 'node:test';
import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';
import {stamped, stateOf} from '../src/biblioteca.js';

test('a book says whether it can be taken now: held goes as out, and nothing without a state the player knows', () => {
    assert.equal(stateOf({state: 'free'}), 'free');
    assert.equal(stateOf({state: 'out'}), 'out');
    assert.equal(stateOf({state: 'held'}), 'out', 'the library keeps it for whoever asks next, as with out');
    assert.equal(stateOf({state: 'consult'}), 'consult');
    assert.equal(stateOf({}), '', 'Ayvurenda before 1.13.0 sends no state: nothing is said');
    assert.equal(stateOf({state: 'lost'}), '');
    assert.equal(stateOf(null), '');
});

test('the stamp: on the book that stands out, whatever its state; on the others, only when somebody has it', () => {
    assert.equal(stamped('free', true), true);
    assert.equal(stamped('consult', true), true);
    assert.equal(stamped('out', true), true);
    assert.equal(stamped('out', false), true, 'held goes as out: it is stamped too');
    assert.equal(stamped('free', false), false, 'a shelf full of ticks says nothing');
    assert.equal(stamped('consult', false), false);
    assert.equal(stamped('', true), false, 'without a state, nothing');
});

test('the words of each state reach the player, in Spanish and in English', () => {
    const page = readFileSync(new URL('../../classes/local/player_page.php', import.meta.url), 'utf8');
    for (const key of ['books_free', 'books_out', 'books_out_ask', 'books_consult']) {
        assert.ok(page.includes(`'${key}' => get_string('label_${key}', $c)`), key + ' in player_page.php');
        for (const lang of ['es', 'en']) {
            const strings = readFileSync(new URL(`../../lang/${lang}/local_oksigeniahechauka.php`, import.meta.url), 'utf8');
            assert.ok(strings.includes(`$string['label_${key}'] = '`), `label_${key} in ${lang}`);
        }
    }
});
