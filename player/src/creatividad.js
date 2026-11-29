// «Las creatividades»: our own animated pieces, made with the art kit, which come to the screens by themselves, as the
// picture of the day does, each at its own pace (29 November 2026). The first series is «La pizarra del día»:
// explanations in chalk of 15 to 20 s, silent, landscape and portrait.
// The piece leads: whole, as big as the body lets it, the one of the screen's shape (the other one if that is all there
// is). Its name is one sentence, the series and the title («La pizarra de hoy: por qué llueve»): beside the piece on a
// wide screen with room to spare, under it otherwise. The video comes through the three ways of videos.js, as any other
// (render.js slot()); where the videos rest today, the piece's still, if it has one.
// Chromium 56: flexbox, margins for gaps; only transform and opacity move.
import {fitWord, holds} from './lead.js';

// The pictogram of each series, in the line of the screen's icons: 24 units, a stroke of 2. A board on its easel.
const SERIES = {
    pizarra: '<rect x="3" y="3.5" width="18" height="12.5" rx="1.5"/><path d="M8.5 20.5 10 16M15.5 20.5 14 16"/>' +
        '<path d="M7 10.5c1.4-1.6 2.8-1.6 4.2 0s2.8 1.6 4.2 0"/>',
};

// Beside the piece, the words keep at least this share of the body's width; under it, at most this share of its height.
export const SIDE_MIN = 0.24;
export const UNDER_MAX = 0.24;

function el(tag, cls, text) {
    const e = document.createElement(tag);
    if (cls) {
        e.className = cls;
    }
    if (text !== undefined && text !== null) {
        e.textContent = text;
    }
    return e;
}

// An SVG through the HTML parser: innerHTML on an SVG element is not safe in Chromium 56.
function svg(inner) {
    const d = document.createElement('div');
    d.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" ' +
        'stroke-linecap="round" stroke-linejoin="round">' + inner + '</svg>';
    return d.firstChild;
}

/**
 * The piece for this screen: the one of its shape, else the other.
 *
 * @param {object} pair {h, v} media references
 * @param {boolean} horizontal the screen
 * @returns {object|null}
 */
export function mediaFor(pair, horizontal) {
    const m = pair || {};
    return (horizontal ? m.h || m.v : m.v || m.h) || null;
}

/**
 * @param {object} media {width, height}
 * @returns {number} width over height; 16:9 if it does not say
 */
export function aspectOf(media) {
    return media && media.width > 0 && media.height > 0 ? media.width / media.height : 16 / 9;
}

/**
 * Beside or under: beside when, at the body's full height, the piece leaves the words their least share of the width.
 *
 * @param {number} w the body's width
 * @param {number} h its height
 * @param {number} aspect the piece's width over its height
 * @param {boolean} horizontal the screen
 * @returns {string} 'lado' or 'abajo'
 */
export function placeOf(w, h, aspect, horizontal) {
    return horizontal && w - h * aspect >= w * SIDE_MIN ? 'lado' : 'abajo';
}

/**
 * The piece's box: whole, as big as the room lets it.
 *
 * @param {number} w the room's width
 * @param {number} h its height
 * @param {number} aspect
 * @returns {{w: number, h: number}}
 */
export function boxOf(w, h, aspect) {
    const bw = Math.max(0, Math.min(w, h * aspect));
    return {w: Math.floor(bw), h: Math.floor(bw / aspect)};
}

/**
 * The name, in one sentence: the series, and the title after a colon if there is one. The title comes as it is written
 * after the colon («por qué llueve»).
 *
 * @param {object} item {label, kind, title}
 * @param {object} series {kind: the series' words}, the screen's strings
 * @returns {{series: string, title: string}}
 */
export function nameOf(item, series) {
    const words = (item && item.label) || (series && item && series[item.kind]) || (series && series.any) || '';
    return {series: words, title: (item && item.title) || ''};
}

/**
 * The slide, on its layer.
 *
 * @param {HTMLElement} c the layer
 * @param {object} item {id, kind, title, label, media: {h, v}, poster: {h, v}, seconds}
 * @param {object} o {horizontal, still (the videos rest today: the still), series (the strings), slot(item) → the
 *     media's box with its slide, from render.js}
 */
export function buildCreative(c, item, o) {
    if (!item) {
        return;
    }
    const video = mediaFor(item.media, o.horizontal);
    const still = mediaFor(item.poster, o.horizontal);
    const media = o.still ? still : video;
    if (!media) {
        return;
    }
    const aspect = aspectOf(media);
    const s = el('section', 'hk-cre');
    s.setAttribute('data-forma', aspect >= 1 ? 'h' : 'v');
    s.setAttribute('data-ajuste', '0');
    s.setAttribute('data-sitio', o.horizontal ? 'lado' : 'abajo');
    s.hkAspect = aspect;
    const frame = el('figure', 'hk-cre-marco');
    // No still before the video: a chalk board would show finished and then start blank.
    const box = o.slot({id: item.id, type: o.still ? 'image' : 'video', media: media, fit: 'contain'});
    box.classList.add('hk-cre-pieza');
    frame.appendChild(box);
    s.appendChild(frame);
    const side = el('div', 'hk-cre-lado');
    if (SERIES[item.kind]) {
        const icon = el('span', 'hk-cre-icono');
        icon.appendChild(svg(SERIES[item.kind]));
        side.appendChild(icon);
    }
    const name = nameOf(item, o.series);
    const h2 = el('h2', 'hk-cre-nombre');
    if (name.series) {
        h2.appendChild(el('span', 'hk-cre-serie', name.series + (name.title ? ':' : '')));
    }
    if (name.title) {
        h2.appendChild(document.createTextNode(name.series ? ' ' : ''));
        h2.appendChild(el('span', 'hk-cre-titulo', name.title));
    }
    if (name.series || name.title) {
        side.appendChild(h2);
    }
    s.appendChild(side);
    c.appendChild(s);
}

/**
 * Fitted once on the screen. Beside: the piece takes all the height it can and the words the rest of the width, at the
 * biggest of their steps that fits. Under: the words at the biggest step that keeps them under their share of the
 * height, and the piece in what is left. Never under the least that is read: a word wider than its column, alone, smaller.
 *
 * @param {HTMLElement} c the layer
 * @param {boolean} horizontal
 */
export function fitCreative(c, horizontal) {
    const s = c.querySelector('.hk-cre');
    if (!s) {
        return;
    }
    const box = s.querySelector('.hk-cre-pieza');
    const side = s.querySelector('.hk-cre-lado');
    const name = s.querySelector('.hk-cre-nombre');
    const cs = window.getComputedStyle(s);
    const w = s.clientWidth - parseFloat(cs.paddingLeft) - parseFloat(cs.paddingRight);
    const h = s.clientHeight - parseFloat(cs.paddingTop) - parseFloat(cs.paddingBottom);
    const aspect = s.hkAspect;
    const where = placeOf(w, h, aspect, horizontal);
    s.setAttribute('data-sitio', where);
    const set = function (b) {
        box.style.width = b.w + 'px';
        box.style.height = b.h + 'px';
    };
    // By where the parts are laid out, not where they are: on its way in, the name is still a little lower (movimiento.css).
    const wide = function () {
        return side.scrollWidth <= side.clientWidth + 1;
    };
    if (where === 'lado') {
        const gap = parseFloat(window.getComputedStyle(side).marginLeft) || 0;
        set(boxOf(w - gap - w * SIDE_MIN, h, aspect));
        for (let step = -2; step <= 3; step++) {
            s.setAttribute('data-ajuste', String(step));
            if (wide() && holds(side)) {
                return;
            }
        }
    } else {
        const gap = parseFloat(window.getComputedStyle(side).marginTop) || 0;
        // The name may take its share of the height, or all that the piece cannot use when it is as wide as the body.
        const room = Math.max(h * UNDER_MAX, h - w / aspect - gap);
        for (let step = -2; step <= 3; step++) {
            s.setAttribute('data-ajuste', String(step));
            const words = side.offsetHeight;
            if ((words > room || !wide()) && step < 3) {
                continue;
            }
            set(boxOf(w, h - words - gap, aspect));
            if (!wide() && name) {
                fitWord(name);
            }
            return;
        }
    }
    if (name) {
        fitWord(name);
    }
}
