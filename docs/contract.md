# The screen contract (version 1, draft)

Everything a Hechauka screen and its server say to each other. The player only knows this contract: it does not know
whether Moodle or another backend is behind it. This plugin is the first implementation; any server that speaks this
contract can drive the same player.

Version 1 is a draft until the first school runs on it. Until then it can still change without a new number.

## Rules

- HTTPS and JSON in UTF-8. The player also works on `http://localhost` for development.
- **Versioning.** `contract` is a whole number. Adding a field or an item type keeps the number; removing or changing
  the meaning of one raises it. Both sides ignore the fields they do not know, and the player skips item types it does
  not know.
- **Errors** come with an HTTP status and a body `{"error": "<code>", "message": "<text for a log>"}`.
- **Times.** Dates and hours in a manifest are wall-clock values of the screen (`"2026-11-02"`, `"08:30"`): the player
  evaluates them against the clock of the device it runs on. Instants (heartbeat times, expiry) are Unix seconds.
- **No user accounts on a screen.** A screen holds one key of its own, which the server can revoke at any time.

## Boot

The page that serves the player tells it where everything is, in a JSON block, so the player never builds a URL of
its own:

```html
<script id="hechauka-boot" type="application/json">
{
  "contract": 1,
  "mode": "screen",
  "lang": "es",
  "endpoints": {
    "pair": "https://school.example/local/oksigeniahechauka/api/pair.php",
    "poll": "https://school.example/local/oksigeniahechauka/api/poll.php",
    "manifest": "https://school.example/local/oksigeniahechauka/api/manifest.php",
    "heartbeat": "https://school.example/local/oksigeniahechauka/api/heartbeat.php",
    "screenshot": "https://school.example/local/oksigeniahechauka/api/screenshot.php"
  },
  "strings": {"pair_title": "…", "pair_steps": "…"}
}
</script>
```

- `mode`: `screen` for a real screen; `preview` inside the management panel (see «Preview»).
- `strings`: the few texts the player shows on its own (pairing, «no connection»), in the language of the site.
- `build`: the build of the player this page carries (see «Heartbeat»).
- The page, its script and its styles are kept on the device (a service worker), and used when the network fails or
  the server answers with an error, for example while the site is being updated.

## Pairing

A new screen shows a short code and a QR code. Someone with the right permission opens the QR (or types the code) on
the server, names the screen and chooses its groups and template. The screen then receives its key.

1. `POST pair` with `{"device": {"ua": "…", "width": 1920, "height": 1080, "dpr": 1}}` answers (when its code has
   expired, the screen asks again with `"token"`, the token of the code it had, and while it waits, up to half a day, it
   keeps the same code, the same short link and the same QR):

   ```json
   {"code": "KM7Q4X", "token": "…", "claim_url": "https://…/claim.php?code=KM7Q4X", "qr_svg": "<svg …>",
    "expires": 1793520000, "expires_in": 900, "poll": 5}
   ```

   - `code`: six characters from an alphabet without look-alikes (no `0 O 1 I L`).
   - `token`: the secret of this pairing; only the screen has it.
   - `claim_url`: what the QR opens; short, when the site has a link shortener (`nur.click/AbC1`), so it can be typed.
   - `qr_svg`: the QR of `claim_url` as SVG markup, made by the server, so the player needs no QR library.
     Optional: without it the screen shows the code and the address.
   - `qr_image`: optional, the QR the site's link shortener draws for `claim_url` (in the centre's colours and with its
     logo), as a `data:` address of an SVG picture. The player shows it as a picture (`img`), never in the page; without
     it, `qr_svg`.
   - `expires_in`: seconds the code lasts from now. The player counts with it, not with `expires`, so a device with
     its clock wrong waits the whole time.
   - `poll`: seconds between polls.

2. `POST poll` with `{"token": "…"}` every `poll` seconds answers one of:

   ```json
   {"status": "pending"}
   {"status": "paired", "key": "…", "screen": {"id": 7, "name": "Library"}}
   {"status": "expired"}
   ```

   The key is handed out once and the pairing is then forgotten. On `expired`, the player asks for a new code.

The key is 32 random bytes in base64url. The server keeps only its SHA-256.

## Calls with the key

`manifest`, `heartbeat`, `screenshot` and every media URL take the header `X-Hechauka-Key: <key>`. A custom header
and not `Authorization`, because some web servers drop that one before it reaches the application.

- `401` with `{"error": "revoked"}`: the key is no longer valid. The player forgets it and goes back to pairing.
- Any other failure (network, `5xx`, a `401` without that code): the player keeps its key and what it has cached, and
  tries again later.

## Manifest

`GET manifest`, with `If-None-Match: "<etag>"` when the player already has one. The answer is `304` if nothing
changed, or the manifest with its `ETag` header:

```json
{
  "contract": 1,
  "etag": "9f2c…",
  "generated": 1793520000,
  "horizon": "2026-11-16",
  "dayend": "16:00",
  "screen": {
    "id": 7, "name": "Library", "width": 1920, "height": 1080,
    "timezone": "Atlantic/Canary", "lang": "es", "sound": false
  },
  "template": "zones",
  "theme": {
    "mode": "light",
    "vars": {"--hk-primario": "#1b6f5c", "--hk-letra-titulos": "Nunito"},
    "logo": {"id": 12, "url": "…", "sha1": "…"},
    "logo_dark": {"id": 13, "url": "…", "sha1": "…"},
    "fonts": [{"family": "Nunito", "weight": 700, "media": {"id": 14, "url": "…", "sha1": "…"}}]
  },
  "labels": {"menu": "Menú de hoy", "notices": "Avisos", "events": "Hoy en el colegio", "ticker": "Al día",
             "upcoming": "Próximos días", "today": "Hoy", "tomorrow": "Mañana", "days": "días"},
  "power": [{"days": [1, 2, 3, 4, 5], "on": "07:30", "off": "18:30"}],
  "weather": {
    "now": {"symbol": "fair_day", "temp": 22},
    "today": {"symbol": "partlycloudy_day", "max": 24, "min": 18, "rain": 40, "text": "Intervalos nubosos"},
    "tomorrow": {"symbol": "lightrain", "max": 21, "min": 17, "text": "Lluvia débil"},
    "credit": "Datos de MET Norway"
  },
  "sample": false,
  "items": [ … ]
}
```

- `horizon`: the last day the manifest has data for. The server sends what is due from today to the horizon (two
  weeks is a good default), so a screen without a network keeps going. After the horizon the player keeps showing what
  it has and reports itself as stale.
- `use`: what the screen is for: `info` (inside: «Today», the menu, the notices, the agenda, with pictures and
  videos), `showcase` (seen from afar and by people from outside: only pictures and videos over the whole screen, their
  headline big and their web with a QR; no ticker) or `mixed` (also the weather in a third beside a picture or video).
  Without it, `info`.
- `useplan`: another use at some hours, as the power hours: `[{"days": [6, 7], "from": "00:00", "until": "24:00",
  "use": "showcase"}]` (days 1 Monday to 7 Sunday, none for every day; an `until` before `from` crosses midnight).
- `dayend`: when the day ends for the centre («HH:MM»). From then until midnight, «Today» shows tomorrow's events under
  «Tomorrow» and the coming days start after it; the server sends tomorrow's menu from the same hour.
- `mealhours`: when the canteen serves, `{"from": "11:00", "to": "14:00"}`. Within those hours the menus of the day come
  more often (every other slide on a screen by the canteen, `screen.canteen`).
- `videosperday`: how many videos a screen plays a day, by turns among those it has (0 for none).
- An item of type `photoday`: the picture of the day, chosen once a day from the collection by the centre's themes and
  the season of its hemisphere: `{"id": "photoday-2026-11-21", "type": "photoday", "zone": "extra", "label": "…",
  "image": {media}, "title": "…", "caption": "…", "credit": "…", "category": "naturaleza", "orientation": "h"}`. It
  comes only once its picture is on the device.
- Items of type `creative`: our animated pieces of the day (two at most), chosen once a day for the whole centre from
  the collection, each with its rhythm (`classes/local/creatives.php`): `{"id": "creative-pizarra-por-que-llueve",
  "type": "creative", "zone": "extra", "kind": "pizarra", "label": "La pizarra de hoy", "title": "por qué llueve",
  "media": {"h": {media}, "v": {media}}, "poster": {"h": {media}, "v": {media}}, "seconds": 18}`. `media` brings one shape
  or both (silent MP4, each with its `stream`, like a video); the screen takes its own and, without it, the other.
  `title` is written to go after a colon, in lower case but for a name, and may be empty. `poster`, optional: the last
  picture of each shape, shown where the videos rest that day. It comes only once its file is on the device.
- `screen.distance`: from where it is read, in metres: `3`, `5` or `8`. Every size of the screen comes from it. From 5 m
  there is no week; from 8 m no thirds and no ticker: «Today» comes one thing at a time and the ticker's sentences come
  as slides of their own. Without it, `3`.
- `surprises`: now and then a character crosses the screen on a layer of its own, over whatever is there. Absent: none.
  `every`: about how many minutes between one and the next (the player varies it, and never less than 15).
  `characters`: `[{"id": "gusanito", "atlas": "https://…/spr.gusanito.atlas.json"}]`, one of them each time. The atlas
  says its pages (beside it), states, frames per second, speed and shadow; what flies, a step per frame (`avance`), the
  heights it goes at (`altura`) and no shadow; what hangs, also `hilo` (a `[x, y]` of the cell per frame, where its thread
  ends; the player draws the thread), and `altura` is where it stops; what swims, also `agua`: its water, with `nivel`
  (`alto`, the part of the screen it fills; `sube` and `baja`, in seconds; `bicho_a`, when the character comes), a body as a
  gradient (`cuerpo`) and its `capas`, whose tiles are beside the atlas; who comes with steam, also `vaho` (a veil for each
  shape of screen with its porthole, the squeegee and a ring that closes in) and, per state, `corte` (the height of the cut per
  frame, `null` once the squeegee is let go) and `tapon` (the opacity of the cover over the porthole). With `tipo: "capas"` (snow, rain), no character: tiles that join on their four
  sides, over the whole screen for `dura` seconds, fades `entra` and `sale` included; by layer, `image`, `w`, `h`,
  `velocidad` `[dx, dy]` in px/s at base 1080 and `opacidad`. A tile down has to be a whole number of tiles across.
  `season`, only on what has dates: `{"from": "12-15", "until": "01-06"}`, month and day, every year; it may go over New
  Year. The player looks at its own date, so that it also ends without a network. `when`, only on what depends on the sky:
  `"rain"`, while `weather.now.symbol` says rain or sleet and the server has been heard in the last three hours. When its
  time has not come it does not come out by itself, and an order only brings it if nobody else can. Only an urgent notice takes it off; a screen
  that is off or keeps still has none. The player keeps its files like the rest of the page, so they also come out
  without a network.
- `screen.glass`: true behind glass: everything a bit bigger, and no secondary grey in what has to be read.
- `screen.sound`: whether its videos play with their sound (most screens are muted: behind glass, or in a room that
  would hear the same thing forty times an hour).
- `screen.place`: optional, the place the screen is in when it has opening hours (a library, a canteen, an office):
  `{"name": "Library", "hours": [{"days": [1, 2, 3, 4], "from": "08:00", "until": "17:00"}, {"days": [5], "from": "08:00",
  "until": "14:00"}], "closed": ["2026-12-08"], "words": {"open": "…", "closed": "…"}}`. `days` are ISO (1 Monday … 7
  Sunday); `until` may be `24:00`, or earlier than `from` to go past midnight; ranges that touch are one. `closed`: the days
  it closes, from today on. `words`, optional: the two words of its state when they agree with the place's name (Spanish
  «Abierta» for «Biblioteca»); without them, the labels. The player works out from its own clock whether it is open and
  until when, or when it opens, and says it beside the clock and on a card of its own.
- `screen.timezone`: the time zone the screen should be in. The player reports its own offset in the heartbeat, so
  the panel can warn when a device clock or zone is wrong.
- `screen.offsets`: how far that zone is from UTC, `[{"from": 0, "minutes": 0}, {"from": 1806195600, "minutes": 60}]`:
  now (`from` 0) and after each change of hour of the coming year (`from`, in seconds since the epoch). The player writes
  every hour and works out every rule with it, whatever zone its device says it is in; without it, by the device's.
- `template`: `zones` (the compositions of each slide, with «Today») or `full` (the pictures alone, never «Today»).
  The player chooses each slide's composition by the shape of its picture or video (`media.width` and
  `media.height`) and how much «Today» has. The orientation is the one of the page itself: a screen turned on its side
  lays itself out in vertical.
- `theme.mode`: `light`, `dark` or `auto` (dark from `theme.dark_from` to `theme.dark_until`, for example
  `"19:00"`–`"07:30"`).
- `theme.vars`: CSS custom properties of the templates, only names that start with `--hk-` (colours, the two fonts).
  The list is in the stylesheet of the player.
- `theme.logo` and `theme.logo_dark`: the client's logo for each theme; without the dark one, the light one serves for
  both. `theme.fonts`: the client's fonts, as media, so they work without a network too.
- `labels`: the titles of the blocks and the ticker, and the words of the coming days, in the language of the screen.
- `weather`: optional. The sky as a `symbol_code` of MET Norway (the player has an icon for each), temperatures in
  degrees Celsius, `rain` the chance of rain in percent only where the source gives it, `text` the sky in words, and
  the `credit` the source asks to show. `now` is the current hour; `today` and `tomorrow`, days of the site's calendar. `days`: the next three days, each with its `date` (for the weather in a third).
- `idle`: `{"qr": "https://…", "qrimage": {media}}`, only while the centre has put nothing at all: where to start, for the corner of a screen at rest.

  **Every web shown as a QR** (`web` of a picture, a video, an album or a book, and `idle.qr`) is the short address when the
  site has a link shortener and it has already given one (the server asks for it in the background; until then, the long
  one). When the shortener draws QR codes (as nur.click does), the picture of that QR goes beside it, as any media: `webqr`
  (`idle.qrimage` for where to start), an SVG on white that the player shows as a picture, with the address written under
  it. Without it, the player draws its own.
- Items of `zone: "extra"`, which have slides of their own and no place in «Today»:
  - `{"type": "birthdays", "date": "YYYY-MM-DD", "when": {…}, "people": [{"name": "…", "group": "…", "photo": {media}}]}`: `group` and `photo` may be missing. Never an age or a year. Each person's moment carries the heading in the singular («Hoy cumple años»); on the last day before the weekend the item also has the weekend's people, each with `kicker`, the heading of their own day («El domingo cumple años»), and the item its own `label` for all of them together.
  - `{"type": "books", "label": "…", "books": [{"title": "…", "subtitle": "…", "authors": ["…"], "cover": {media}, "colour": {"bg": "#rrggbb", "ink": "#rrggbb"}, "library": "…", "web": "https://…", "state": "free|out|held|consult"}]}`: without `cover`, a drawn cover in `colour`. `library` only when the books come from more than one library, written as a place («Biblioteca …»). `state`, whether it can be taken now: `free` (a copy on its shelf), `out` (all lent), `held` (set aside for whoever reserved it; the library keeps it for whoever asks next, as with `out`), `consult` (only to read there); without it, nothing is said.
  - `{"type": "moments", "label": "…", "moments": [{"kind": "anniversary|loans|book|record|quest|challenge|first", "text": "…", "cover": {media}, "library": "…"}]}`: what the library celebrates this week, as its readers hear it and never with a name of a person, the most worth telling first, four at most. `text` is a whole sentence in the screen's language; `cover` only when the moment is about a book that has one; `library` as in `books`.
  - `{"type": "instagram", "network": "instagram", "title": "…", "name": "@…", "web": "https://…", "posts": [{"id": "…", "media_type": "IMAGE|VIDEO|CAROUSEL_ALBUM", "caption": "…", "timestamp": "2026-11-12T11:00:00+0000", "media": [{media}]}]}`: the last Instagram posts of one of the centre's accounts, the newest first, twelve at most, none older than 90 days. One item for each account the screen shows (the centre's own, its club's…), each with its own `id`; the centre's own goes first. The screen shows one account a turn, the next one each time. `media` are the pictures the screen shows: a picture's own, a video's cover, a carousel's first five. `caption` is the post's text as written (the screen leaves out what it cannot draw). `web` is the account, for the QR to follow it. The screen shows only the pictures it already has.
  - `{"type": "openacts", "label": "…", "acts": [{"id": 7, "kind": "openday|other", "name": "…", "place": "…", "timestart": 0, "timeend": 0, "today": true, "turns": [{"timestart": 0, "timeend": 0, "full": true}], "web": "https://…", "capacity": 120, "signed": 87, "came": 23, "guide": {"img": {media}, "hello": "…"}, "centre": "…"}]}`: the open days, talks and festivals of the centre's admissions, the one under way and those of the next 30 days, the nearest first, six at most. `web` is where to sign up (the screen draws its QR); an act open to the community, with nothing to sign up to, comes without it. `today` when it starts today or is under way. `turns` may be empty; a `full` turn has no places left. `capacity` 0 is no limit. `came`, only for today's, is how many families have come: a number, never who. `guide` is the centre's mascot greeting, with its words in the centre's language; it may be missing. `place` may be missing, and `centre` comes only when the acts are of more than one centre.
  - `{"type": "visit", "visits": [{"id": 3, "kind": "visit|openday", "name": "…", "place": "…", "timestart": 0, "timeend": 0, "minutes": 45, "turns": [{"timestart": 0, "timeend": 0, "minutes": 20}], "hosts": [{"first": "…", "name": "…", "role": "…", "says": "…", "img": {media}}], "where": "…", "plan": {media}}]}`: only on a screen people touch, today's visits of the centre's admissions that have not ended, the first first: those made for one family and the open days with their turns. `hosts` is who receives them, with their role as families see it and a sentence of theirs; `img` may be missing. `where` is how far the guide goes with them, as the centre wrote it (may be empty); `plan`, the drawn plan of the centre with its way, may be missing. Never anything of the family that comes. The screen decides when to welcome them (an hour before, by `timestart`).
  - `{"type": "deadlines", "label": "…", "words": {"due": "…", "quiz": "…"}, "days": [{"date": "YYYY-MM-DD", "items": [{"course": "…", "activity": "…", "kind": "due|quiz", "time": "HH:MM", "color": 2}]}]}`: `color` is the centre's category of the course, when it has one.
  - `{"type": "table", "title": "…", "head": ["…"], "rows": [["…"]]}`: a table of the centre, up to 6 columns and 100 rows, each cell as plain text.
  - `{"type": "channel", "network": "instagram|tiktok|youtube|facebook|x|linkedin|threads|bluesky|telegram|whatsapp|web|other", "title": "…", "text": "…", "name": "…", "web": "https://…", "members": 120}`: «Follow us», with the QR of `web`. One for each of the centre's networks switched on, and one for the channel of Oksigenia Marandu; the screen shows one each turn, in their order. `name` is the account as its network writes it («@…»), or the web's host; it may be empty. `text` and `members` may be missing. `other` is a channel the server does not recognise.
- In a `menu` item, `menus[].courses[].allergens` is a list per dish, aligned with `dishes`, of codes of Regulation (EU) 1169/2011, and `allergennames` gives their names. After them may come the marks some diets leave out (`meat`, or which one: `pork`, `beef`, `chicken`, `turkey`), drawn as the others; a code the player has no drawing for goes by its name. An empty list says nothing about the dish: never that it has none.
- In a `menu` item, `menus[].courses[].icons`, when the canteen has a dictionary of drawings (Oksigenia Meals): one per dish, aligned with `dishes`, the name of its drawing, or `''`. A screen draws only the names it has.
- An `event` may have `icon`: a name of `player/actividad-iconos.js`, or `none`. Without it, the player chooses by the words of its title.
- `sample`: true when the manifest carries example data; the screen says so in a corner.
- `theme.skin`: the skin of the screen (`player/pieles.css`, `pieles.json`), which sets its colours and its letter; `theme.vars` goes
  over it. Without it, the first one.
- `theme.ground`: a background of the closed list (`player/fondos.css`, `fondos.json`), set as `data-fondo` on the page, with its own tones
  for the light and the dark theme. Absent: the skin's.
- `theme.modes`: `{"light": {variable: value}, "dark": {variable: value}}`, what is worked out and differs by theme (a background made from the
  main colour, the second colour written as text). It goes in a sheet after the skins': a variable on the page would hold on both themes.
- `theme.vars` may also carry `--hk-letra-titulos` and `--hk-letra-texto` (a letter of the closed list, `player/letras.css`, `letras.json`) and
  `--hk-esquina` (how round the corners go, a multiple of each piece's own: `0`, `.5` or `1`).
- `centre`: `{"name": "…", "phrase": "…"}`. `name` stands in for the logo while there is none. `phrase`, optional: the
  centre's own sentence (its motto), said whole in the ticker every few sentences with the centre's logo, and as a headline
  from 8 m; never cut, so a screen where it does not fit does not say it in the ticker. `screen.name` is for the panel, and the screen
  does not show it.
- `screen.touch`, only on a screen people touch, at the door of a centre: `{"doors": ["menu", "agenda", "photos",
  "notices", "library", "networks", "about", "visit", "openacts", "centre"], "idle": 60, "links": {"menu": "https://…"}}`.
  From afar it shows what every screen shows, with an invitation to touch; close up, its doors, in this order. A door with
  nothing to show does not come out even if it is in the list. `idle` is how many seconds without a touch it waits to go
  back. `links`, optional and per door: the page to take the door to a phone, for its QR; a door without one has none,
  unless the contract gives its address another way (an open act's `web`, a channel's, `centre.contact`).
- `centre.contact`, on a screen people touch, «How to get here»: `{"address": "…", "hours": "…", "phone": "…", "email":
  "…", "web": "https://…", "map": {media}, "geo": "https://…"}`. Every field may be missing. `map` is a picture the centre
  put (a map or a plan); `geo` is where the centre is on OpenStreetMap, for the QR.
- `centre.about`, on a screen people touch, «Get to know the centre», when the centre has told something of itself:
  `{"words": "…", "stages": [{"name": "…", "line": "…", "color": 1}], "day": [{"time": "08:45", "title": "…", "words":
  "…", "media": {media}}]}`. `stages` are the centre's categories, `color` their position, `line` what the centre wrote of
  each (may be empty). `day` is «A day here», one to eight moments, each with its picture; `time` may be empty.
- `power`: when the screen should be on. Outside these hours the player shows black and a device agent may turn the
  display off. Without `power`, always on. From 2 minutes before the end of the hours to 45 minutes after it the player
  asks for nothing and keeps nothing (no heartbeat, manifest or media): a television whose own timer cuts the power then
  never catches it writing.

### Items

Every item has an `id`, a `type`, a `zone` (`main`, `side` or `ticker`) and, optionally, `duration` (seconds),
`order` and `when`. Items of a zone play one after another in `order`, each for its `duration`; a video lasts its own
length unless it has a duration.

| `type` | Zone | Fields |
|---|---|---|
| `image` | `main` | `media`, `fit` (`cover`, `contain` or `blur`), `focus` (`[x, y]` from 0 to 1, for `cover`), `caption`, `web` (optional: its web, shown on a showcase with a QR), `album` (optional, `{id, name, headline, subtitle, web}`: the album it belongs to; from three photos the player shows them in a third, from four on a wall, and among the pictures the album takes the turn of one thing) |
| `video` | `main` | `media`, `poster` and `backdrop` (still images), `fit`, `caption`, `web` |
| `notice` | `side` | `title`, `body` (one short line), `tone` (`normal` or `important`) |
| `event` | `side` | `title`, `detail` (who or where, one line), `start` and `end` (`"2026-11-02T10:00"`), `allday`, `color` (1 to 6, optional: the centre's category), `holiday` (optional). A title «3º ESO - Acampada» reads as «Acampada» with «3º ESO» under it |
| `menu` | `side` | `date`, `label`, `menus`, `closed`, `title`, `note` |
| `ticker` | `ticker` | `text` |
| `urgent` | `urgent` | `title`, `body`, `ends` (optional, `"2026-11-02T11:46"`). The urgent notice: while one is live and its `ends` has not come, it covers the whole screen (red with white, striped edges, the clock) and nothing moves under it; the newest one wins. A screen off by its power hours shows it when it comes on, if it is still there |

- `caption`: `{"title": "…", "text": "…"}`, over the picture on a dark fade.
- «Today» has the menu, the notices, the events of the day and the coming days (the events of the next week, from
  the same items, with one countdown to the nearest event of more than a day). It fills its slot at the largest size
  at which nothing overflows; when nothing fits, notices and events turn pages.
- «La semana» shows the events of the next five school days, holidays and events of more than a day. A holiday is an
  event with `holiday: true`, or whose title starts with «Festivo», «No lectivo» or «Vacaciones» before « - ».
- The colour of an event is its category, one of the centre's own (the manifest's `categories`: `[{n, name, words}]`,
  up to six, `--hk-marca-1` to `-6` in the theme): the event's `color` if it has one; else the first category with a
  word that starts a word of the group of its title or of its `detail` («Ing» marks «Ingeniería Civil»; a word of
  several words, whole); without either, a neutral grey. Each centre names its categories: nothing is fixed.
- An `event` disappears by itself once its end has passed (an hour after its start if it has no end; the end of its
  last day if it is all day). `color` picks one of the centre's categories (`--hk-marca-1` to `-6`).
- A `menu` is the menu of one day: `menus` is `[{"name": "Menu A", "courses": [{"label": "First course", "dishes":
  ["…"]}]}]`, and every menu is a page of the block. `label` replaces the title of the block (the server can show
  tomorrow's menu in the afternoon, with its own `when` and «Tomorrow's menu»). With `closed`, `title` says why.
- `layout: full`, on a picture or video: over the whole screen at its turn, whatever its shape. Without it, the player chooses by
  its shape.
- `fit: blur` shows the whole picture or video over a blurred copy of itself, the way a vertical video fills a
  horizontal screen. For videos the blurred copy is the still `backdrop`, never a second video.

A **media** object, wherever it appears:

```json
{"id": 45, "url": "https://…/media.php?id=45", "sha1": "…", "size": 4182233, "mime": "video/mp4",
 "width": 1080, "height": 1920, "duration": 31.5}
```

A video may bring `stream` too: an address of the server's that answers without the key header (and to `Range`), signed for
this screen and this file and good for a few days; a new one comes every day, and it dies with the key. Only for displays whose
own player asks for the video by itself, past what the screen keeps.

The player caches media by `sha1` and deletes what no manifest references any more. Videos should arrive as H.264 in
MP4, 1080p at most and 30 fps; the server converts them on upload when it can.

### When

All fields are optional; an item without `when` is always on.

```json
{"from": "2026-11-02", "until": "2026-12-18", "days": [1, 3, 5], "times": [["08:00", "10:30"]], "every": 2}
```

- `from` and `until`: first and last day, both included.
- `days`: ISO weekdays, 1 for Monday to 7 for Sunday.
- `times`: time ranges, start included and end excluded. A range whose end is earlier than its start crosses
  midnight.
- `every`: every N weeks, counting from the week (Monday to Sunday) of `from`.

## Heartbeat

`POST heartbeat` every minute:

```json
{
  "time": 1793520060, "tz_offset": 60, "tz_shown": 0, "version": "0.1.0", "uptime": 86400,
  "manifest": "9f2c…", "stale": false,
  "showing": [{"zone": "main", "item": "i12"}, {"zone": "side", "item": "i30"}],
  "display": {"width": 1920, "height": 1080},
  "touch": {"points": 10, "pointer": true, "ratio": 1, "events": {"pointerdown": 3, "touchstart": 3, "mousedown": 0, "pointercancel": 0, "click": 3},
            "last": {"type": "pointerdown", "kind": "touch", "x": 0.12, "y": 0.9}},
  "video": {"way": "kept", "moved": 6, "stuck": 0, "rest": false},
  "cache": {"files": 14, "bytes": 182334112},
  "errors": ["media 45: 404"]
}
```

- `tz_offset`: minutes east of UTC on the device, now.
- `tz_shown`: minutes east of UTC of the hour the screen shows, now: the centre's when the manifest says `screen.offsets`.
- `skew`: seconds the player adds to the device's clock, because the server's answers (their `Date` header) say it is a
  minute or more off; `0` when it is right. `time` stays the device's own, so the server can tell a wrong clock that the
  screen puts right (`time + skew` is near the server's time) from a screen that shows the wrong time.
- `errors`: the last few, short.
- `touch`: what the device says about touch (`points`, its `navigator.maxTouchPoints`; `pointer`, whether it has
  Pointer Events; `ratio`, its `devicePixelRatio`) and, once anything has been touched since the page opened, how many
  events of each kind reached it and where the last one fell, as a share of the page from its top left corner. It only
  listens: a screen that turns its picture but not its touch shows it here. Far fewer clicks than touches: fingers the browser
  did not take for taps (the player attends to them all the same).
- `video`, once there is anything to say: how the videos get to this screen (`way`: `kept`, from the address the service worker
  answers; `memory`, the file itself, on televisions whose own player asks the network for that address, past the worker;
  `stream`, from the media's `stream`, where that player cannot read the file either), how many moved and how many stood still
  since the page opened, and `rest`, whether they are left out until tomorrow because none moved any way.
- `played`, every ten heartbeats and only if there is anything: what came out large since the last one, `{"i12": [times, seconds]}`. The server adds it up for the monthly report and tells nothing back. A screen people touch adds `door-<door>` (`door-menu`…), each door opened and the seconds it stayed open, and `touch`, each time someone began to touch and how long until it went back.

Answer:

```json
{"manifest": "9f2c…", "commands": ["reload"], "build": 2026103106}
```

- When `manifest` differs from the etag the player holds, it fetches the manifest again.
- `commands`: what the screen was asked to do, handed out once. `reload`: the page loads again (at its next change of
  slide). `surprise`: one of its `surprises` comes out now. Restart and «screenshot now» will go here too.
- `build`: the build of the player on the server, the same value as `build` in the boot block. A screen whose page
  came with another build reloads, at its next change of slide, to pick up the new player.

## Screenshot

`POST screenshot` with the image as the body (`Content-Type: image/jpeg` or `image/png`, 2 MB at most), answered with
`204`. It shows what the screen is really showing, a few times an hour. The agent of the device takes it and hands it to the
player, which sends it: the key of the screen never leaves the page for this.

## The agent of the device

Where there is one (the image for a Raspberry Pi), it talks to the page through the browser's debugging pipe, with no port:
`hechauka.agent(device)` brings in what the device knows and returns JSON with `version`, `on`, `key` and `revoked`;
`hechauka.sendShot(base64)` hands over a capture. The first call makes a 4 px element in the top left corner change every 20 s,
which lets the agent tell from outside the browser that the picture still moves. A screen with no agent has none of this.

The heartbeat then carries `device`: `frozen`, `stuck`, `disk_ro`, `tv` (`on`, `standby`, `unknown`, `none`), `temp`, `throttled`,
`restarts_24h` and `last_reboot`. And always `stalled`, the seconds with no frame painted with the page in sight: with no agent, the
only sign of a frozen picture. A screen that still answers but is frozen counts as down.

## Preview

The management panel runs this same player at the size of a screen, inside the page, with `mode: preview`:

- the manifest comes with the session of the person signed in to the panel, not with a screen key;
- the clock is the one chosen in the panel («Monday at ten»), and it runs from there;
- no service worker, no heartbeat and no screenshot.

Because it is the same player with the same manifest, what the preview shows is what the screen will show.

## Still open in version 1

- The record of what was played («proof of play»).
- Approval before publishing.

## The panel's preview

In `preview` mode the player also listens to messages from the page that holds it, of the same origin only: `hkDraft`
(`{item, items, replaces, focus}`: an item being written, as this contract gives it, shown standing still where it
would go, `focus` being `main`, `full`, `today` or `week`; `null` to go back to the turns) and `hkTheme` (`{vars, mode}`:
colours and light or dark being chosen). It answers `hkPreviewReady` once it has its manifest. A screen ignores them.

