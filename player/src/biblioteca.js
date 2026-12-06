// «Novedades de la biblioteca», a slide of its own: a shelf. One book stands out, with its code, and the next ones stand beside it;
// there are as many pages as books, so each one gets its turn with its code.

import {fitWord, linesOf} from './lead.js';

function el(tag, cls, text) {
    const n = document.createElement(tag);
    if (cls) {
        n.className = cls;
    }
    if (text !== undefined && text !== null) {
        n.textContent = text;
    }
    return n;
}

// How many other books stand on the shelf beside the one that stands out.
const NEXT = {h: {3: 4, 5: 3, 8: 0}, v: {3: 2, 5: 2, 8: 0}};

// Whether a book can be taken now (the manifest's state, from Ayvurenda 1.13.0): its words beside the book that stands out,
// and a stamp on the covers, as libraries stamp their books. The youngest read little, so the colour and the drawing say
// it too: a tick, it is on its shelf; a clock, somebody has it now; an open book, it is read there. Held goes as out: it
// cannot be taken now, and whoever asks next has it kept. Without a state, nothing is said, as before.
// The stamp is small and goes in the cover's bottom corner, where a printed title hardly ever is: on the book that stands
// out, whatever its state; on the others, only when somebody has it, so the shelf does not fill with ticks (6 December
// 2026, from what Enrique saw on the screen: the big tick hid the titles and did not say much).
const KIND = {free: 'free', out: 'out', held: 'out', consult: 'consult'};
const DRAWING = {
    free: '<path d="M6.2 12.6l3.9 3.9 7.7-8.6"/>',
    out: '<circle cx="12" cy="12" r="7.4"/><path d="M12 8v4.3l2.9 1.9"/>',
    consult: '<path d="M12 7.7C10 6.3 7.3 5.9 4.6 6.3v10.4c2.7-.4 5.4 0 7.4 1.4 2-1.4 4.7-1.8 7.4-1.4V6.3c-2.7-.4-5.4 0-7.4 1.4zM12 7.7v10.4"/>',
};

/**
 * What a book says of being taken now: free, out (held too) or consult; nothing without a state it knows.
 *
 * @param {object} b a book of the manifest
 * @returns {string}
 */
export function stateOf(b) {
    return (b && KIND[b.state]) || '';
}

/**
 * The sticker of a state: its colour and its drawing.
 *
 * @param {string} kind free, out or consult
 * @returns {HTMLElement}
 */
export function seal(kind) {
    const n = el('span', 'hk-estado-sello');
    n.setAttribute('data-estado', kind);
    n.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true">' + DRAWING[kind] + '</svg>';
    return n;
}

// A library's stamp: the ring inside its edge, around the drawing.
const RING = '<circle class="hk-estado-sello-aro" cx="12" cy="12" r="14.2"/>';

/**
 * The stamp of a state on a cover: its colour, the ring of a stamp and its drawing.
 *
 * @param {string} kind free, out or consult
 * @returns {HTMLElement}
 */
export function stamp(kind) {
    const n = el('span', 'hk-estado-sello hk-estado-sello-tapa');
    n.setAttribute('data-estado', kind);
    n.innerHTML = '<svg viewBox="-3.4 -3.4 30.8 30.8" aria-hidden="true">' + RING + DRAWING[kind] + '</svg>';
    return n;
}

/**
 * Whether a cover carries its stamp: the book that stands out, whatever its state (its words beside say it too); any other
 * book, only when somebody has it.
 *
 * @param {string} kind free, out or consult; empty without a state
 * @param {boolean} big whether it is the book that stands out
 * @returns {boolean}
 */
export function stamped(kind, big) {
    return kind === 'out' || (!!kind && !!big);
}

/**
 * The words of a state, on a band of its colour with its sticker: «Está en la biblioteca»; «Ahora lo tiene alguien», and
 * under it «Pide que te lo guarden»; «Para leer en la biblioteca». Null without its words.
 *
 * @param {string} kind free, out or consult
 * @param {object} s the screen's words: books_free, books_out, books_out_ask, books_consult
 * @param {string} cls the band's class
 * @param {string} [tag] p, or span inside a line of words
 * @returns {HTMLElement|null}
 */
export function stateBand(kind, s, cls, tag) {
    const text = (s && s['books_' + kind]) || '';
    if (!kind || !text) {
        return null;
    }
    const band = el(tag || 'p', cls);
    band.setAttribute('data-estado', kind);
    band.appendChild(seal(kind));
    const words = el('span', cls + '-texto');
    words.appendChild(el('b', '', text));
    const ask = kind === 'out' ? s.books_out_ask : '';
    if (ask) {
        words.appendChild(el('span', cls + '-pide', ask));
    }
    band.appendChild(words);
    return band;
}

/** One page per book: the page says which one stands out. */
export function booksPages(item) {
    return Math.max(1, ((item && item.books) || []).length);
}

function cover(b, media, big) {
    const d = el('div', 'hk-libro' + (big ? ' hk-libro-grande' : ''));
    // On a screen, only from the device: the server's address answers 401 without the screen's key (0.19.2).
    const src = b.cover ? (media ? media(b.cover) : b.cover.url) : null;
    if (src) {
        const im = el('img');
        im.alt = '';
        im.src = src;
        d.appendChild(im);
    } else {
        // A cover of its own: its colour, its title and who wrote it.
        const colour = b.colour || {};
        const drawn = el('div', 'hk-libro-dibujado');
        if (colour.bg) {
            drawn.style.background = colour.bg;
        }
        if (colour.ink) {
            drawn.style.color = colour.ink;
        }
        drawn.appendChild(el('p', 'hk-libro-dibujado-titulo', b.title || ''));
        if (b.authors && b.authors.length) {
            drawn.appendChild(el('p', 'hk-libro-dibujado-autor', b.authors[0]));
        }
        d.appendChild(drawn);
    }
    const kind = stateOf(b);
    if (stamped(kind, big)) {
        d.appendChild(stamp(kind));
    }
    return d;
}

/**
 * Fills the layer with a book that stands out.
 *
 * @param {HTMLElement} c the layer
 * @param {object} item {label, books: [{title, subtitle, authors, cover, colour, library, web, state}]}
 * @param {number} page
 * @param {object} o {distance, horizontal, media: function (ref): url, qr: function (url): node, s: the screen's words}
 */
export function buildBooks(c, item, page, o) {
    const books = (item && item.books) || [];
    if (!books.length) {
        return;
    }
    const at = page % books.length;
    const b = books[at];
    const s = el('section', 'hk-biblio');
    const room = el('div', 'hk-biblio-sala');
    room.appendChild(cover(b, o.media, true));
    const side = el('div', 'hk-biblio-lado');
    const top = el('div', 'hk-biblio-cabeza');
    const words = el('div', 'hk-biblio-texto');
    words.appendChild(el('h2', 'hk-biblio-titulo', b.title || ''));
    if (b.subtitle) {
        words.appendChild(el('p', 'hk-biblio-subtitulo', b.subtitle));
    }
    // Up to two authors (one at 8 m), by name: a count of the rest would say nothing on a screen.
    const authors = b.authors || [];
    const named = o.distance === 8 ? 1 : 2;
    const said = authors.slice(0, named).join(', ');
    if (said) {
        words.appendChild(el('p', 'hk-biblio-autor', said));
    }
    if (b.library) {
        words.appendChild(el('p', 'hk-biblio-sitio', b.library));
    }
    // Whether it can be taken now, what the youngest come to ask: last, under the place it is in when there are several.
    const band = stateBand(stateOf(b), o.s, 'hk-biblio-estado');
    if (band) {
        words.appendChild(band);
    }
    top.appendChild(words);
    if (b.web) {
        top.appendChild(o.qr(b.web, b.webqr));
    }
    side.appendChild(el('p', 'hk-biblio-etiqueta', item.label || ''));
    side.appendChild(top);
    const many = Math.min(NEXT[o.horizontal ? 'h' : 'v'][o.distance] || 0, books.length - 1);
    if (many > 0) {
        const others = el('div', 'hk-biblio-otros');
        for (let k = 1; k <= many; k++) {
            others.appendChild(cover(books[(at + k) % books.length], o.media, false));
        }
        side.appendChild(others);
    }
    room.appendChild(side);
    s.appendChild(room);
    s.appendChild(el('div', 'hk-biblio-tabla'));
    c.appendChild(s);
    s.hkBook = b;
}

// Upright, the book that stands out takes what the words leave it, down to the plank, as wide as its code and the next books
// leave it at their side.
function growBook(shelf) {
    const room = shelf.querySelector('.hk-biblio-sala');
    const side = shelf.querySelector('.hk-biblio-lado');
    const cs = window.getComputedStyle(room);
    const inner = room.clientHeight - parseFloat(cs.paddingTop);
    const wide = room.clientWidth - parseFloat(cs.paddingLeft) - parseFloat(cs.paddingRight);
    let words = 0;
    for (let i = 0; i < side.children.length; i++) {
        const k = side.children[i];
        if (k.offsetHeight && window.getComputedStyle(k).position !== 'absolute') {
            words = Math.max(words, k.offsetTop + k.offsetHeight - side.offsetTop);
        }
    }
    let beside = 0;
    ['.hk-qr', '.hk-biblio-otros'].forEach(function (c) {
        const n = shelf.querySelector(c);
        beside = Math.max(beside, n ? n.offsetWidth : 0);
    });
    const gap = parseFloat(window.getComputedStyle(side).marginBottom) || 0;
    const rem = parseFloat(window.getComputedStyle(document.documentElement).fontSize) || 10;
    const tall = Math.min(inner - words - gap, (wide - (beside ? beside + 4 * rem : 0)) / 0.667);
    const now = shelf.querySelector('.hk-libro-grande').offsetHeight;
    if (tall > now + 1) {
        shelf.style.setProperty('--hk-libro-alto', Math.floor(tall) + 'px');
    }
    // As wide as its side leaves it and still short of the words: they come down to it, and who wrote it is said bigger.
    if (inner - words - gap - Math.max(tall, now) > 8 * rem) {
        shelf.classList.add('hk-biblio-holgada');
        if (side.scrollHeight > side.clientHeight + 1) {
            shelf.classList.remove('hk-biblio-holgada');
        }
    }
}

// Lying, the book that stands out is never taller than its room: from 8 m behind glass the header leaves it less, and its
// top, with its sticker, was cut.
function fitBookHeight(shelf) {
    const room = shelf.querySelector('.hk-biblio-sala');
    const inner = room.clientHeight - parseFloat(window.getComputedStyle(room).paddingTop);
    if (shelf.querySelector('.hk-libro-grande').offsetHeight > inner) {
        shelf.style.setProperty('--hk-libro-alto', Math.floor(inner) + 'px');
    }
}

// A cover drawn here: a word longer than its line, a little smaller, never cut in two («programaci / ón»).
function fitDrawn(shelf) {
    const titles = shelf.querySelectorAll('.hk-libro-dibujado-titulo');
    for (let i = 0; i < titles.length; i++) {
        const t = titles[i];
        t.style.fontSize = '';
        t.style.overflowWrap = 'normal';
        t.style.wordWrap = 'normal';
        fitWord(t);
        t.style.overflowWrap = '';
        t.style.wordWrap = '';
    }
}

// Whether it can be taken now, on one line: a step smaller when its words would break («Ahora lo tiene / alguien»).
function fitBand(band) {
    band.classList.remove('hk-biblio-estado-justo');
    const words = band.querySelector('b');
    const one = parseFloat(window.getComputedStyle(words).fontSize) * 1.5;
    if (words.offsetHeight > one) {
        band.classList.add('hk-biblio-estado-justo');
    }
}

/**
 * Once in the page: the title by steps, and what goes first when there is no room: the subtitle and the place, then the books beside it.
 * Never a title under the distance's minimum: the sheet stops at the last step. Whether the book can be taken now never goes: with the
 * label and who wrote it goes only «Pide que te lo guarden», its second line; and with it, the subtitle and the place go before the
 * title takes its last two steps.
 *
 * @param {HTMLElement} c the layer
 * @param {boolean} horizontal
 */
export function fitBooks(c, horizontal) {
    const shelf = c.querySelector('.hk-biblio');
    if (!shelf) {
        return;
    }
    shelf.style.removeProperty('--hk-libro-alto');
    shelf.classList.remove('hk-biblio-holgada');
    if (horizontal) {
        fitBookHeight(shelf);
    }
    const title = shelf.querySelector('.hk-biblio-titulo');
    const side = shelf.querySelector('.hk-biblio-lado');
    const band = shelf.querySelector('.hk-biblio-estado');
    const most = horizontal ? 3 : 4;
    title.style.fontSize = '';
    const states = [[], ['hk-biblio-corto'], ['hk-biblio-corto', 'hk-biblio-sin-otros'],
        ['hk-biblio-corto', 'hk-biblio-sin-otros', 'hk-biblio-solo-titulo'],
        ['hk-biblio-corto', 'hk-biblio-sin-otros', 'hk-biblio-solo-titulo', 'hk-biblio-sin-qr']];
    for (let n = 0; n < states.length; n++) {
        shelf.classList.remove('hk-biblio-corto', 'hk-biblio-sin-otros', 'hk-biblio-solo-titulo', 'hk-biblio-sin-qr');
        states[n].forEach(function (cls) {
            shelf.classList.add(cls);
        });
        if (band) {
            fitBand(band);
        }
        for (let step = 0; step <= (band && !n ? 1 : 3); step++) {
            shelf.setAttribute('data-ajuste', String(step));
            if (linesOf(title) <= most && side.scrollHeight <= side.clientHeight + 1 && title.scrollWidth <= title.clientWidth + 1) {
                if (!horizontal) {
                    growBook(shelf);
                }
                fitDrawn(shelf);
                return;
            }
        }
    }
    // A very long title from afar: smaller than the minimum rather than cut; a single word longer than the column, the same.
    const size = parseFloat(window.getComputedStyle(title).fontSize);
    for (let k = 1; k <= 8 && side.scrollHeight > side.clientHeight + 1; k++) {
        title.style.fontSize = Math.round(size * (1 - k * 0.05)) + 'px';
    }
    fitWord(title);
    fitDrawn(shelf);
}
