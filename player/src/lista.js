// Lists and side-by-side facts said as a person says them, never with a middle dot between data (29 November 2026):
// «Lentejas, pollo con papas y fruta»; and two facts of a different kind (a group and an hour), each in its own element
// with room between them (.hk-aparte in hechauka.css).

let andPattern = '';

/**
 * How the language joins the last two of a list, as the panel says it: «{list} y {last}», «{list} and {last}». Without
 * it, commas only.
 *
 * @param {string} pattern
 */
export function setAnd(pattern) {
    const p = String(pattern || '');
    andPattern = p.indexOf('{list}') >= 0 && p.indexOf('{last}') >= 0 ? p : '';
}

/**
 * A list in words: «a, b y c».
 *
 * @param {Array<string>} items
 * @param {boolean} [sentence] the ones after the first in lower case, as in a sentence («Lentejas, pollo con papas…»);
 *     a word in capitals all through (an acronym) keeps them
 * @returns {string}
 */
export function listOf(items, sentence) {
    const list = (items || []).filter(function (x) {
        return x !== null && x !== undefined && String(x).trim() !== '';
    }).map(function (x, i) {
        const t = String(x).trim();
        if (!sentence || i === 0 || /[A-ZÁÉÍÓÚÑ]/.test(t.split(' ')[0].slice(1))) {
            return t;
        }
        return t.charAt(0).toLowerCase() + t.slice(1);
    });
    if (list.length < 2 || !andPattern) {
        return list.join(', ');
    }
    const last = list[list.length - 1];
    let pattern = andPattern;
    // In Spanish «y» becomes «e» before a word that starts with the sound «i» (higos, Inés), not before «hie» or «hia».
    if (/ y \{last\}/.test(pattern) && /^h?[iíIÍ](?![aeiouáéíóúAEIOUÁÉÍÓÚ])/.test(last)) {
        pattern = pattern.replace(' y {last}', ' e {last}');
    }
    return pattern.replace('{list}', list.slice(0, -1).join(', ')).replace('{last}', last);
}

/**
 * Facts of a different kind side by side, each in its own span with room between them (no sign).
 *
 * @param {Element} box where they go
 * @param {Array<string>} facts the empty ones are left out
 * @returns {Element} the box
 */
export function apart(box, facts) {
    (facts || []).forEach(function (f) {
        if (f === null || f === undefined || String(f) === '') {
            return;
        }
        const s = document.createElement('span');
        s.className = 'hk-aparte';
        s.textContent = String(f);
        box.appendChild(s);
    });
    return box;
}
