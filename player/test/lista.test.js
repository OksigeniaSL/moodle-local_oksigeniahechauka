// Lists said as a person says them, with no middle dot between data.

import {test} from 'node:test';
import assert from 'node:assert/strict';
import {listOf, setAnd} from '../src/lista.js';

test('a list in words, in the language of the screen', () => {
    setAnd('');
    assert.equal(listOf(['Lentejas', 'Pollo con papas', 'Fruta']), 'Lentejas, Pollo con papas, Fruta');
    setAnd('{list} y {last}');
    assert.equal(listOf(['Lentejas', 'Pollo con papas', 'Fruta'], true), 'Lentejas, pollo con papas y fruta');
    assert.equal(listOf(['Infantil', 'Rinconcito']), 'Infantil y Rinconcito');
    assert.equal(listOf(['Paella']), 'Paella');
    assert.equal(listOf(['', null, 'Paella', ' ']), 'Paella');
    assert.equal(listOf([]), '');
    // «e» before the sound «i», not before «hie».
    assert.equal(listOf(['Uvas', 'Higos'], true), 'Uvas e higos');
    assert.equal(listOf(['Pan', 'Hielo'], true), 'Pan y hielo');
    // An acronym keeps its capitals.
    assert.equal(listOf(['Arroz', 'BBQ de pollo'], true), 'Arroz y BBQ de pollo');
    setAnd('{list} and {last}');
    assert.equal(listOf(['Rice', 'Chicken', 'Fruit'], true), 'Rice, chicken and fruit');
    setAnd('nothing to fill');
    assert.equal(listOf(['a', 'b']), 'a, b');
});
