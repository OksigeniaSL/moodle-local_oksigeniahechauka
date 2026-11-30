// The service worker of the player: keeps the page, its script and its styles, so a screen that restarts without a
// network, or while its site is being updated, still opens. The page goes to the network first (it may carry a new
// version) and falls back to the copy when the network fails or the server answers with an error;
// the media do not pass through here, the player keeps them itself (media.js).

const SHELL = 'hechauka-shell-1';
const PAGE_WAITS_MS = 8000;

self.addEventListener('install', function (event) {
    self.skipWaiting();
    event.waitUntil(Promise.resolve());
});

self.addEventListener('activate', function (event) {
    event.waitUntil(caches.keys().then(function (keys) {
        return Promise.all(keys.map(function (k) {
            return k.indexOf('hechauka-shell-') === 0 && k !== SHELL ? caches.delete(k) : null;
        }));
    }).then(function () {
        return self.clients.claim();
    }));
});

function isShell(url) {
    const scope = self.registration.scope;
    if (url.indexOf(scope) !== 0) {
        return false;
    }
    const rest = url.slice(scope.length).split('?')[0];
    return rest === '' || rest === 'index.php' || /\.(js|css|svg|woff2?|webp|json)$/.test(rest);
}

// The copy of a request kept in the shell cache, with or without its query.
function fromCache(req, exact) {
    return caches.open(SHELL).then(function (c) {
        return c.match(req, {ignoreSearch: false}).then(function (hit) {
            return hit || (exact ? null : c.match(req, {ignoreSearch: true}));
        });
    });
}

// What a screen shows when it has nothing kept yet and the server cannot give it the page: what is going on, in words
// someone passing by can read, and again in half a minute. Never the server's own error page, which has nothing that
// would bring the screen back, nor plain black, which looks like a broken television (the library's Samsung, 30-11-2026).
const RETRY_TEXTS = {
    es: ['Esta pantalla no consigue llegar a {host}.', 'Lo vuelve a intentar sola cada medio minuto.'],
    en: ['This screen cannot reach {host}.', 'It tries again by itself every half minute.'],
};

function retryPage() {
    const host = new URL(self.registration.scope).host;
    const lang = /^es\b/i.test(self.navigator.language || '') ? 'es' : 'en';
    const lines = RETRY_TEXTS[lang].map(function (line) {
        return line.replace('{host}', host);
    });
    return new Response('<!doctype html><html lang="' + lang + '"><meta charset="utf-8">' +
        '<meta http-equiv="refresh" content="30"><title>Hechauka</title>' +
        '<body style="margin:0;height:100vh;display:flex;flex-direction:column;justify-content:center;align-items:center;' +
        'background:#0a2e50;color:#e8eef5;font-family:sans-serif;text-align:center">' +
        '<p style="margin:0 6vw;font-size:4vmin;font-weight:bold">' + lines[0] + '</p>' +
        '<p style="margin:2vmin 6vw 0;font-size:3vmin;color:#a9bccf">' + lines[1] + '</p></body></html>',
        {headers: {'Content-Type': 'text/html; charset=utf-8'}});
}

const MEDIA = 'hechauka-media-1';

// A kept picture or video, from the cache; in pieces when a <video> asks for a range, so it is never read whole into
// memory (a blob slice reads only its part).
function media(req) {
    const url = req.url.split('?')[0];
    return caches.open(MEDIA).then(function (c) {
        return c.match(url);
    }).then(function (hit) {
        if (!hit) {
            return new Response('', {status: 404});
        }
        const range = /^bytes=(\d*)-(\d*)$/.exec(req.headers.get('range') || '');
        if (!range) {
            return hit;
        }
        return hit.blob().then(function (blob) {
            const size = blob.size;
            let start = range[1] === '' ? size - parseInt(range[2], 10) : parseInt(range[1], 10);
            let end = range[1] === '' || range[2] === '' ? size - 1 : Math.min(parseInt(range[2], 10), size - 1);
            start = Math.max(0, start);
            if (start >= size || end < start) {
                return new Response('', {status: 416, headers: {'Content-Range': 'bytes */' + size}});
            }
            return new Response(blob.slice(start, end + 1), {status: 206, headers: {
                'Content-Type': hit.headers.get('Content-Type') || 'application/octet-stream',
                'Content-Range': 'bytes ' + start + '-' + end + '/' + size,
                'Content-Length': String(end - start + 1),
                'Accept-Ranges': 'bytes',
            }});
        });
    });
}

self.addEventListener('fetch', function (event) {
    const req = event.request;
    if (req.method === 'GET' && req.url.indexOf(self.registration.scope + '__media__/') === 0) {
        event.respondWith(media(req));
        return;
    }
    if (req.method !== 'GET' || !isShell(req.url) || req.headers.get('X-Hechauka-Probe')) {
        return;
    }
    const page = req.mode === 'navigate';
    // The copy is kept within the event's own waitUntil, below: Chromium 56 throws if it is called once the event is over,
    // and that error would leave the page without its files.
    let keep = null;
    const answer = fetch(req).then(function (res) {
        // As a page, only ours: a site being updated answers with a page of its own, and that one must not stay as the screen's.
        if (res.ok && (!page || res.headers.get('X-Hechauka-Player'))) {
            const copy = res.clone();
            keep = caches.open(SHELL).then(function (c) {
                // One copy of each file: the copies of other versions (?v=…) go.
                const path = req.url.split('?')[0];
                return c.keys().then(function (keys) {
                    return Promise.all(keys.filter(function (k) {
                        return k.url.split('?')[0] === path && k.url !== req.url;
                    }).map(function (k) {
                        return c.delete(k);
                    }));
                }).then(function () {
                    return c.put(req, copy);
                });
            });
            return res;
        }
        // A site being updated, or failing, answers with its own page: the screen keeps going with its copy.
        return fromCache(req).then(function (hit) {
            return hit || (page ? retryPage() : res);
        });
    }, function () {
        return fromCache(req).then(function (hit) {
            return hit || (page ? retryPage() : Response.error());
        });
    });
    event.waitUntil(answer.then(function () {
        return keep;
    }).then(function () {
        return null;
    }, function () {
        return null;
    }));
    // A network that says nothing must not leave the screen in black, nor its page without its script and its styles:
    // after a few seconds, their copy, if there is one.
    event.respondWith(new Promise(function (resolve, reject) {
        answer.then(resolve, reject);
        setTimeout(function () {
            // A slow network: the copy of this very file, never one of another version (?v=) next to a page that is newer.
            fromCache(req, !page).then(function (hit) {
                if (hit) {
                    resolve(hit);
                }
            });
        }, PAGE_WAITS_MS);
    }));
});
