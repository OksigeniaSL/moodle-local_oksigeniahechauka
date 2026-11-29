# The collection of the creatives

The creatives are short animated pieces that come by themselves to the screens, like the picture of the day
(`classes/local/creatives.php`). The plugin asks for the index of the collection once an hour, chooses the pieces of each
day for the whole centre and brings only today's files. Each site can point to another collection in the plugin's
settings («Where the collection of the creatives is»).

## The index, `indice.json`

```json
{
  "series": {"pizarra": {"es": "La pizarra de hoy", "en": "Today's blackboard"}},
  "piezas": [
    {
      "id": "pizarra-por-que-llueve",
      "serie": "pizarra",
      "titulo": {"es": "por qué llueve", "en": "why it rains"},
      "tema": "tierra",
      "ritmo": "se-queda",
      "epoca": "",
      "segundos": 18,
      "h": "videos/pizarra-por-que-llueve-h.mp4",
      "v": "videos/pizarra-por-que-llueve-v.mp4",
      "poster_h": "videos/pizarra-por-que-llueve-h.jpg",
      "poster_v": "videos/pizarra-por-que-llueve-v.jpg"
    }
  ]
}
```

- `id`: for ever; the centres keep what each piece did under it. Lower case, digits and hyphens, up to 99.
- `serie` and `series`: the name of the series in each language, as the screen says it before the title.
- `titulo`: written to go after a colon («La pizarra de hoy: por qué llueve»), in lower case but for a name. May be empty.
- `tema`: one of the themes of the picture of the day (`universo`, `tierra`, `vida`, `cerca`, `arte`); each centre
  chooses its themes in «Your centre».
- `ritmo`:
  - `se-queda`: when it opens, 3 to 5 school days in a row; then it rests 60 to 120 days;
  - `de-vez-en-cuando`: a school day; then it rests 14 to 35 days;
  - `vuelve-despues`: 1 or 2 school days; then it rests 300 to 420 days.
- `epoca` (optional): `invierno`, `primavera`, `verano` or `otono`; it only comes out in that season of the centre's
  hemisphere.
- `segundos`: how long it lasts (5 to 60).
- `h` and `v`: the piece lying (1920 × 1080) and standing (1080 × 1920), silent MP4 H.264, at most 40 MB each; one of
  the two is enough. `poster_h` and `poster_v` (optional): its last picture, in JPEG, for the days the videos rest.
  The files are plain names or go in `videos/`.

## How each day is chosen

- Two pieces a day at most, the same on every screen of the centre.
- The new ones first, in the order of the index; then those whose rest is over, the longer overdue the likelier, with a
  bit of chance (a seed of the site and the day: two centres do not go together).
- Nothing opens on a weekend or a holiday (an event of the agenda that day called «Festivo», «No lectivo» or
  «Vacaciones»), and those days do not count for a run: what is in the middle of its run comes out if a screen is on and
  goes on afterwards for the school days it had left.
- With nothing free at all, the one that has rested longest comes back, if it has rested at least half its rest.
