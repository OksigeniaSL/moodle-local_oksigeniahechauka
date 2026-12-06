# Changelog

## 0.49.3

- The state of a new book, as a small stamp tilted in the bottom corner of its cover, where the printed title hardly ever
  goes, instead of a disc that covered it. On the big cover, whatever its state (the band beside it says it in words); on
  the small ones and in the room of the touch screen, only when somebody has it.
- The important notice keeps the space between its title and its second line when it comes back after a cover or a
  third had its band.

## 0.49.2

- A day the canteen is closed says «No canteen today» (or «No canteen tomorrow» the afternoon before) above why, the
  title the canteen gives it, such as a holiday. It said «Today's menu» above that title, which read as the name of a
  dish.
- The class of the lines in «Your work» looks at the block's contract by its constant, so a block old enough to have no
  constant gets «today» instead of an error.

## 0.49.1

- In «Your work», each line of the screens says its class (contract version 4 of the block, Tembiapo 0.6.0): a screen
  down is urgent; a source or the Instagram key that stopped working, to attend to; an urgent notice left on and what
  stops showing today or tomorrow, to review. With an older block, those lines go as «today», as before.

## 0.49.0

- Fewer warnings about screens that do not answer. A screen is told about after half an hour without a sign, all of it
  within its hours (it was a quarter of an hour), so a screen whose own clock or timer is a few minutes off its sheet, or
  that takes a while to start, no longer sends one every day. The panel and «Your work» still show it as soon as before.
- When the screen comes back, its warning is marked as read: the bell only keeps the screens that are not answering
  now. The return goes by mail (a message of its own, «A screen that was not answering comes back», which each person can
  also have in the bell), and the warnings sent before this version are marked as read when updating.

## 0.48.4

- Three new pieces of «How it works», in Spanish and English and with their voices: the screen people touch (its doors on
  the sheet, «How to get here» and «Get to know the centre»), «Our networks» with the Instagram accounts, and the
  screens' door in «Your work». They are on the «Guide» tab, and «I do not understand something» opens them from the touch
  card of the sheet and from the networks, Instagram and visitors' blocks of «Your centre».

## 0.48.3

- The user's guide, in Spanish and English (in the panel and in PDF), with what came after it: the screen people touch
  (its doors from afar and up close, «People can touch it» on the sheet, «How to get here» and «Get to know the centre»),
  «Our networks» and the Instagram accounts, the screens' door in «Your work», the creatives, the open days, the
  centre's networks among what comes by itself, several sets of hours on the sheet, and «Suggestions» with «I do not
  understand something» on every page.
- «I do not understand something» takes the touch screen, the networks and Instagram to their own pages of the guide.

## 0.48.2

- «Your work» (contract version 3 of the block): the bubble of the screens' door counts the screens without signal and the
  things that stop showing, not the lines that say them, and «Screens and groups» has its own bubble with the screens
  without signal in their hours.

## 0.48.1

- A lent book says «Someone has it now» and, under it, «Ask them to keep it for you»: «Ask for it at the library» asked
  for a book that is not there.

## 0.48.0

- Each new book of the library says whether it can be taken now, when the library tells (Ayvurenda 1.13.0 and later,
  `state` in the contract): a round sticker on its cover, also on the books beside it, and a band of its colour by the
  title. Green with a tick, «It's in the library»; amber with a clock, «Someone has it now» and «Ask for it at the
  library» (also when it is set aside for whoever reserved it); blue with an open book, «To read in the library». The
  same colours with every skin, and never red. The band never goes; the subtitle and the place go before the title
  shrinks. In the touch screen's library room, the sticker on the cover and the line under the author. Without `state`,
  as before.
- A long word of a drawn cover is no longer split; lying at 8 m, the big cover measures what its slot leaves (behind
  glass it lost 30 px at the top); in the touch screen's library room, the authors of a list have their space again.

## 0.47.4

- The videos and the creatives show on Samsung displays. Such a display draws a video under the page, through a hole the
  page leaves for it, and a box with rounded corners that clips the video filled that hole with its own background: the
  video ran and its box stayed white or black. There, the boxes that clip a video lose their rounding before it plays;
  every other box, and every other screen, keeps its corners.

## 0.47.3

- On a Samsung display the videos, and the creatives, come from the server's own address first. One of them (Tizen 5)
  ran the videos it was given from what the screen keeps with their time going on and nothing on the glass, white or
  black, so the player took them for good and never tried another way. A display that had learnt that way starts over.

## 0.47.2

- At the end of its power hours a screen goes quiet: from 2 minutes before to 45 minutes after, it sends no heartbeat,
  asks for no manifest and brings no photo or video down. A television whose own timer cuts the power a few minutes after
  the screen's hours caught the player writing, and what the browser keeps could break: the next morning the app started
  with no network and the screen stayed black. What was left to bring comes after.

## 0.47.1

- The Samsung app (1.0.5) repairs a screen that stays black when it starts. When its timer cut the power while the app
  was writing, what the display keeps of the player can break, and the way to the player hangs without reaching the site,
  all day. Before opening the player, the app checks that its folder answers; if it does not, or the player has not come
  a while later, it goes through a page of the plugin, outside the player's folder, that unregisters the player's
  service worker, empties its copy of the player's pages and opens the player again. If even that does not work, the
  screen says so, tries again every five minutes and says how to reinstall the app. The displays take the new app by
  themselves the next time they start.
- «A Samsung for the screen», in «If something does not work», says that the app tries to repair it first.

## 0.47.0

- A creative that moves stays until its piece ends, and the finished board a moment more: a screen slow to start the
  video cut it before its end. It has a limit, the piece and 15 seconds more, for a video that does not start.
- The user's guide, in Spanish and English, and the README: the same case in «If something does not work». The
  guide's page foot loses its middle dots.
- «A Samsung for the screen», in «If something does not work»: what to do when the app starts and the screen stays
  black, or says it cannot reach the site, while the others are fine (reinstall the app and add it as the screen it
  replaces, which keeps everything it had).
- A screen that cannot reach its site and has no copy of the player yet says so, with the site's address, and tries
  again every half minute, instead of staying black like a broken television.
- Release candidate: the plugin leaves alpha.
- The boot screen of a Raspberry Pi says no word of any language: the mark, «Hechauka» and OKSIGENIA, without «por»,
  since it shows before the screen knows its centre's language. The screens take it by themselves, with the signed
  update of the device.

## 0.46.1

- What walks on the ticker (the worm, the frog, the robin, the crane, the chameleon, the ducks, the paper boat) goes on
  the edge in sight while it walks: when the birthday strip comes or goes with a slide, it is lifted onto it or set down
  on the ticker, instead of staying on the edge it found when it started, over the names of the strip or in the air.
- Over a full-screen picture, they go on the birthday strip or on the important band, which stay in sight there, and
  no longer on the bottom edge, over their text.

## 0.46.0

- A new Surprise for rainy days, the paper boat: it sails along the edge of the ticker, stops and looks at you, and a
  raindrop falls right into it, or a little wave comes that it rides up and surfs down; then it sails on. Only while it
  really rains where the centre is, as the rain; it joins a centre that had asked for the rain or the ducks in it.
- «By the weather», in «Your centre», speaks of them in the plural: there are three now.

## 0.45.0

- A new Surprise, the paper crane: it flies in, lands on the edge of the ticker and folds its wings, looks at you twice
  and claps, or bows until its beak touches the ticker, and flies away. It joins a centre that had chosen every other one.

## 0.44.1

- The table of the creatives installs without a debugging message: the first day of a run may be empty (a text that may
  not be empty cannot default to an empty one).

## 0.44.0

- «The creatives»: short animated pieces of Oksigenia (the first series, a blackboard that explains why it rains) that
  come by themselves, like the picture of the day, each with its rhythm: some stay several school days, some come out
  now and then and some come back a year later, in their season. The new ones first, never on a weekend or a holiday,
  and nothing back before its rest is over; what each piece did is kept for the centre (`docs/creatives.md`). Their
  themes in «Your centre»; on by default.
- Their slide: the piece whole, with the name of its series and its title in one sentence, beside it or under it, from 3
  to 8 m, lying and standing, with glass and on a touch screen; its still where the videos rest that day.
- The labels of the screens in sentence case and bold, with no spaced capitals («Importante», «Al día», «Hoy cumple
  años», «Festivo»…), and the countdown with its number alone, without «Faltan» over it.
- On the panel, the days of the week as each language writes them («lunes 30», «Monday 30»); the text of an event and
  its date apart, so that a text ending in a full stop never gets a comma; and the birthday greeting without the line
  over its headline, which said it twice.

## 0.43.0

- No more middle dots between data, on the panel or on the screens: a comma, a colon or «y» where it reads as a sentence
  («Lentejas, pollo con papas y fruta», «Biblioteca: abierta», «Paso 2 de 3: ponle nombre»), and two facts of a different
  kind (a day and a group, a group and an hour) each in its own element, with room between them. The lists of the screens
  use the language's own «a, b y c».
- The labels that were in spaced capitals (the power hours, the month of the birthdays calendar, the greeting, the sign of
  a place and the halls of the touch screen) go in sentence case and bold. The month names start with a capital.
- The coordinates of a place, «28.4853° N, 16.3201° O», always with a decimal point, so the comma between them reads.
- «No entiendo algo» and the marks of «Sugerencias» no longer pick what is not on view: rounding the space of a closed
  menu used to name that menu. On a phone, the page moves up so the ring of the piece shows above the sheet.

## 0.42.1

- html2canvas, the library that draws the picture of a suggestion, declared in thirdpartylibs.xml and left out of the
  scan of secrets: its minified data looked like a key.

## 0.42.0

- «Sugerencias» beside the title of each page of the panel, now with its own copy of the common piece: an idea or something
  that does not work, marked on a picture of the page, goes to whoever gathers them on the site, with the answer back to who
  proposed it and, for what belongs to the tool, «Pasar a Oksigenia». It no longer needs Oksigenia Marandu on the site; with
  it, the mails keep the common look.
- «No entiendo algo»: whoever does not understand a part of the panel rounds it and gets first what it is for, the page of
  the guide that tells it and, where there is one, the «How it works» walk, opened on the same page. If that is not enough,
  they ask whoever runs the screens, whose answer can stay pinned there for everyone and become its help. 46 parts of «What is
  on», «Add», «Screens and groups», the sheet of a screen, «Your centre», «Birthdays» and the report carry their name.
- Privacy: the suggestions, notes and doubts of a person are exported and forgotten.

## 0.41.0

- The mails of the notices in the common look of the organisation, by the way of Oksigenia Marandu (0.70 and later, on
  Moodle 5.3 and later): its name, its colour and its logo, a button that says what it does and a text version. A screen that
  stops giving signs of life says since when, what may be going on and, if the screen sends pictures of itself, the last one;
  several at once, their names one under the other. The month's report, a row for each screen. A new permission, the panel,
  the guide and the name of who gave it. The birthday mail stays off unless each person turns it on.
- Without Marandu, the notices go as they always did.

## 0.40.11

- Upright screens: the lines under a photo no longer lose their last one. Where there was room left they took bigger letters,
  measured against more height than the box ever got; now the bigger letters come only where they fit whole.
- Important notices that take turns over the same photo: each one has the lines that fit under it, and the box is as high as
  the one that needs most. Until now the lines were measured under the first notice, and a longer one coming after it pushed
  the last line out.

## 0.40.10

- Upright screens: an act without sign-up shows its day as big as the room allows (the leaf lies down, or becomes a strip), and
  the showcase without a QR shows the photo with the headline at its foot. The rooms of a touch screen take the size their
  content needs, and nothing is cut: long notices, many albums and the doors' words shrink, or are drawn down with the finger.
- Flat touch screens: the rooms in two columns, what is looked at on the left and what is touched on the right. Until now the
  menu, the agenda and how to get there left their first block as a line, and photos and books went over the header.
- A centre with a long name and no logo no longer goes out of the header from 8 m, where the date is in two whole lines. No
  ticker when the centre's sentence does not fit and there is nothing else.

## 0.40.9

- Upright screens, the rest of the slides: the library's book grows with the room there is, «the library celebrates» never loses
  its last line, a wide poster keeps its shape, the QR of a channel is bigger where people touch, and the agenda goes in big
  letters when it all fits.
- The menu: chicken and turkey have their drawing (Oksigenia Meals 0.120.0 and later), and «meat» is not said again beside them.

## 0.40.8

- **Upright screens, looked at again.** The doors of a touch screen take half the height, each with its name on a plate, and the
  content gets the rest. The slides are measured where they stand, not while they are still coming in: most of them thought
  they did not fit. The Instagram slide is its photo, with the words and a small QR; the photo of the day is big and its words
  are never cut; the thirds and the two zones show their photos nearly whole; the menus lose no row and have the legend of
  their allergens; logo, weather and clock stand at one height.
- **Videos on displays with a player of their own (Samsung with Tizen 4)**: where neither the kept file nor the file itself moves,
  the display takes the video from the server, at an address signed for that screen and that file. Until now these displays
  stood on the still of the video for as long as it lasted.
- The menus on a flat screen are as big as they fit and have the legend of their allergens (they always went in the smallest
  letter and without it).

## 0.40.7

- **A touch screen attends to every finger.** On an infrared frame a finger shakes and is held, and the browser made a tap of
  few of them: now a finger that goes down and up is a tap, however long it stays and with a few centimetres of shake. Sliding
  over the photos works too.
- **Videos on displays whose own player asks the network for them** (Samsung with Tizen 4), past what the screen keeps: if one
  stands still, the screen gives it the file itself, remembers the way that works and, if none does, leaves the videos out
  until the next day and says so. The heartbeat tells which way each screen plays them.
- The menu: a dish with meat, pork or beef shows Meals' drawing of it, after the allergens, instead of an empty disc; anything
  the screen has no drawing for goes by its name.

## 0.40.6

- Open days: an act open to the community (a talk, a festival) that the admissions publish without a sign-up address shows
  on the screens with its day, hours and place, and no QR (Oksigenia Eguahe 0.120.1 and later; before, it was left out).
- That slide without a QR is a poster of the day: the calendar leaf grows, or the centre's guide does. With or without it, the
  day, the hours and the place are never left out any more, not even from 8 m or with the doors of a touch screen; there,
  the QR's card lies down and no longer touches the edges, and on the day of the act at 8 m it is whole.
- The room «Open days» of a touch screen: the act with its leaf and its place, and the three that come after it.

## 0.40.5

- The birthday slide fits on a screen people touch, flat and upright, with one person or many: the face takes the room the
  doors leave and the name no longer shrinks for it. From 8 m, the group photo with long names is whole on any screen, and on
  a flat screen the knobs of the doors are inside them.

## 0.40.4

- A Samsung display hung upright shows everything upright: its app takes the orientation set in the display's own menu
  instead of always landscape (the app 1.0.4, which the displays take by themselves the next time they are switched on).

## 0.40.3

- **The hour of the centre on every screen, whatever time zone its device is in.** A television that shows the right hour in
  its own menu may tell its browser another zone: with its clock already put right with the server's time, the screen was an
  hour ahead, and so were the menus, the agenda and the hour it goes black. The manifest says how far the centre is from
  UTC, now and after each change of hour of the coming year (`screen.offsets`), and the player goes by it. «Another time
  zone» is only said of a screen that shows another hour.

## 0.40.2

- «Your work»: a problem of the screens is let out instead of told as nothing to show, so the dashboard (Oksigenia Tembiapo
  0.3.0) says that they do not answer and keeps their door.

## 0.40.1

- The test of the strings checks those of another plugin only where that plugin is on the site.

## 0.40.0

- **«Propose an improvement» beside the title of each page of the panel**, where Oksigenia Marandu is on the site: the
  person marks on a picture of what they see what they would change and says how, and it reaches whoever gathers the
  improvements. Only for whoever may propose; without Marandu, nothing changes.

## 0.39.1

- The Moodle CI passes again: the copies of the plugin may write over its git files.

## 0.39.0

- **A screen's hours on in several windows**: Monday to Friday at one time and Saturday at another, each with its days
  and its hours, in the sheet's card «Hours on» (+ Another window). The week in bars and the sentence follow as they are
  touched; two windows lighting the same day at the same hours are said at once and are not kept.

## 0.38.3

- From 8 m, menus that are the same dish by dish share one poster, with all their names at its door: the nursery's three
  fit on one page instead of three that came out cut.

## 0.38.2

- **The menus of the nursery and of the youngest ones come out on the screens.** A menu given without choosing was taken
  for a diet's and left out; now only a diet's is, as Oksigenia Meals says (0.115.0 and later; with an earlier one, as
  before). On a day when only the nursery opens, the screens have its menu.
- The words of the menus as plain text («Mac & cheese»), and each dish's drawing asked of Meals as it offers it.
- The full Moodle CI runs on a version tag or by hand; every push is checked on the laptop first.

## 0.38.1

- «Follow us», finished: LinkedIn is a landscape business card with another one behind it; Telegram, a folded letter
  with the paper plane flying out from behind its corner; Bluesky's card is a cloud.

## 0.38.0

- **«Follow us», each network its own.** The QR lives inside the network's object: a photo that develops (Instagram), a
  phone that dances (TikTok), a television that switches on (YouTube), a bubble that is «typing…» (WhatsApp), the paper
  plane that opens into a sheet (Telegram), a browser window (the web), and the rest; behind it, softly, the network's
  world moving. In the centre's colours, light and dark, upright and from afar; the QR as big as before, with the
  shortener's own when there is one.
- A box of «Our networks» takes a short address of the centre's own shortener, as it is: a WhatsApp channel as
  «nur.click/whatsapp».

## 0.37.0

- **Every Instagram account the key reaches**, not only the centre's: its club, its gallery, a camp it goes to… In «Your
  centre», each account says what comes out of it (nothing, everything, or only the posts whose text names the centre,
  with words the centre writes) and on which screens (all, or those of some groups). The centre's own account shows
  everything until the centre says otherwise; the others, nothing until they are switched on.
- The screens show one account a turn, the next one each time, as often as Instagram came before. A post older than 90
  days no longer comes out: an account that has stopped posting says so in the panel and shows nothing.

## 0.36.0

The panel, gone over page by page:

- **«Your centre» saves with one bar**, the same as a screen's sheet: it comes up at the foot as soon as something
  changes («There are unsaved changes · Save changes · Undo»), also for a word or a category added or taken out.
- **The Surprises are a cast of cards** in the page, each with its portrait, what it does and «See it», in grey when it
  does not come out; the screen stays alone on the right, in sight all the way down.
- **«Birthdays» saves its switches as they change**, and a group's course category saves when it is chosen. Someone new
  is written on a calendar page, with their picture seen before adding it; many at once come in three cards: a sheet, a
  pasted list or several pictures.
- **«Add»** slides its screens in one row, with the chosen one in sight, and on a phone its bar takes two rows. The hours
  read whole at 12 hours.
- **The touch screen**: «Our networks» shows six posts with whole two-line captions when the networks go under them; its
  QR codes have no caption; today's card says «today» only when all it says is today's. A screen's sheet shows the doors
  this site cannot fill, and why, and its screen opens the doors as they are being chosen.
- **What a screen can be**, under the player's address in «Get started» and «Add a screen»: a television or a small
  computer with a browser, a professional Samsung, or a Raspberry Pi; and a page for a professional Samsung, step by
  step, with what to do when its timer switches it on to nothing.
- From 8 m, the menus fit the width of the screen in Chromium 56.
- The guide says the three kinds of screen, and the help of «Your centre» and «Birthdays» shows the pages as they are.

## 0.35.0

What the screens showed badly, from afar or upright, mended:

- **The birthday strip** moves aside for any slide that would come out cut with it, also the wall of photos and the
  leader of «Today's menu» from 8 m; it is measured again when the QR of the shortener or the letters arrive.
- **The urgent notice** starts at the size of 8 m at any distance and goes down only to fit, with room between its title
  and its text; **the important notice** tries its body on a second line before leaving it out.
- **Upright**, the weather's credit no longer covers the date of a full-screen photo, and the days of the weather go
  short from 8 m; the card of a site and the band of today's deadlines fit.
- **A new screen** shows its two steps in the centre's colours: scan the code, or open the address and type it; then
  give it a name. The address breaks after its slashes instead of leaving the screen.
- The menus take a bigger step when the sheet has room, and a dish served in another menu says «also in»; Instagram no
  longer ends a caption in «words,…»; the name of a channel in «Follow us» never goes under the least size of its
  distance.

## 0.34.0

- **What the panel says is what happens**: a screen whose content cannot be made says «Nothing new», with what to do,
  apart from the screens without signal; a device in another time zone says both zones; «Your work» says «has given no
  sign of life for 13 days» instead of a date, and that Instagram cannot be read, from the first time (after a week the
  screens stop showing what came last).
- **A Samsung display that has opened the player once opens it without a network too**, and the player shows what it
  keeps, as a Raspberry Pi does (the app 1.0.3).
- **On a site with several centres**, each screen gets the new books and the moments of its centre's libraries, from the
  course categories of its groups (Oksigenia Ayvurenda 1.2.2).
- A touch screen showing a showcase has no doors while it does: nobody opens a door they cannot see.
- A video the server could not make ready says so, and why, instead of «▶».
- For any centre: «Day to day» and «Its areas» on the touch screen; the README says how to install it, which screens
  serve and what it asks outside the site; the settings of the picture of the day and of the weather say where they come
  from.
- The page for a Raspberry Pi leads back to the screens, and the warning of a reverse proxy looks like one.

## 0.33.0

A thorough review of everything since 0.7.14, and what it found mended.

- **The device never stays broken by its own update.** A version that does not start, or that breaks the guardian's own
  turn, is put back by a rescue that is never replaced with it; a power cut half way is undone at the next boot; the ten
  minutes a version has to show a sign of life go on across restarts and reboots; and no screen ever goes back to an
  older signed version. The device's code changes the machine (reboots, sessions, services, the time zone) only on a
  device.
- **One source that fails no longer empties the screens**: what it gave last today is given again while it fails, the
  rest goes on, and «Your work» says which one fails and since when. A screen whose content cannot be made says so in the
  panel («Nothing new») and warns as a screen down does.
- **Who publishes in one group sees only what reaches their screens**, also by another group of a screen of theirs: the
  preview, the files and the birthday photos of the others' stay out.
- **New screens can always be named**: each place keeps at most a few codes waiting, the oldest goes when too many wait,
  nobody without an account makes the centre's shortener work, and «Get started» says when the site is behind a reverse
  proxy Moodle does not know of.
- **Cifra**: a pupil whose date cannot be read keeps their row and photo; a list short of a quarter of the centre takes
  nothing, until the very same people have been missing for three days in a row.
- **The player on Chromium 56** keeps its script and styles when the network is slow or the server fails; it reloads only
  onto its own page; a slow file no longer keeps back the rest; each part of a second's turn goes on when another throws;
  the screen by the canteen shows the menus every other slide.
- **The birthday strip never cuts a slide**: one line on a landscape screen, aside from 8 m for the slides with a sheet of
  their own, and a long name smaller for that person only, ending whole.
- **A centre with hundreds of items and screens**: the panel's home, the birthdays page and the manifest read at once, a
  building without network is one warning, and big answers go compressed.
- Also: a daily repetition that began years ago is not lost, a sheet in Windows-1252 keeps its accents, the picture of the
  day keeps to its themes and comes as soon as the day changes, ffmpeg opens only local video files, and downloads are
  capped while they come.

## 0.32.0

- **The ducks in the rain**, a Surprise that comes only while it really rains where the centre is, as the rain: mother
  duck crosses under her umbrella while her ducklings jump in the puddles; she turns to scold them, a drop falls on her
  beak and she remembers she is a duck, closes the umbrella and they all go off getting wet. A centre that asked for the
  rain gets them too.

## 0.31.0

- **The chameleon**, a new Surprise that walks in green, stops and gets the hiccups: with each one it turns yellow, pink
  or blue, and with the big one, a rainbow wave; it leaves showing off. Its colours are in its frames.
- **The mother duck and her ducklings**: she comes in alone and waits, very serious; her three ducklings rush in and bump
  into each other like dominoes, line up and go, all but the last, who stays to wave and then runs after them. She stops
  where her ducklings can always come in from out of sight.
- Both join a centre that had chosen every other one.
- A screen that kept a Surprise with an older player gets the files that player did not know of (the bat's peel).

## 0.30.0

- **The ladybird**, a new Surprise that comes from the top: it peeps over the edge, walks down the glass, turns round,
  waves and washes its face until it slips and, flop!, opens its spotted wings like a parachute and floats down out of
  the screen, waving goodbye.
- **The bat**, a new Surprise that hangs by its feet from the top edge: it comes down asleep, wrapped in its wings,
  wakes up, offers a piece of banana and, as nobody takes it, eats it itself; the peel falls, turning, and the bat lets
  go to follow it and flies off by the side, clumsy, with its ears over its eyes.
- Both look the same on a portrait screen as on a landscape one, and join a centre that had chosen every other one.
- On a screen people touch, no Surprise crosses the doors while somebody is touching them: they come again when the
  screen goes back to its turns.

## 0.29.1

- Today's visit leaves out what lasts more than half a day: a window for a family to choose a day in, not a visit
  with its time yet.

## 0.29.0

- **The screen people touch**, at the door of a centre, where families come in a hurry and visitors wait for whoever
  receives them. From afar it shows what every screen shows, with an invitation to touch; close up, its doors: the
  canteen, what's on, photos, notices, the library, our networks, «Get to know the centre», today's visit, open days and
  «How to get here». On the screen's sheet, «People touch it» and its doors; it goes back by itself after a minute.
- **Today's visit**, from Oksigenia Eguahe: an hour before, who receives the visitors, with their face and their role, and
  on a touch how long it lasts and where it goes, with the drawn plan of the centre. Nothing of the family that comes.
- **«How to get here» and «Get to know the centre»** in «Your centre»: the address, the opening hours, the phone, the
  email, the web and a map; the centre's words, a line for each of its categories and «A day here», up to eight moments
  with their picture. Each gesture is kept on its own.
- **The drawing of each dish** goes with the menus, from the dictionary of Oksigenia Meals.
- **The heartbeat tells what the device says about touch** and the touches that reach the page, and the monthly report
  counts each door opened and each time someone began to touch.

## 0.28.0

- **On our Instagram**: the centre's last posts on its screens, one a turn, with their pictures (a video's cover, a
  carousel's first five), their words and the QR to follow the account. The slide was ready since 0.25.0; now the server
  reads the posts once an hour with a key of Meta that never expires, kept encrypted in the settings («Key of Meta for
  Instagram»), and keeps their pictures among the screens' own files: the screens never ask Meta, and the slide waits until
  its pictures are on the device. With the source «Our Instagram», on by default; nothing without the key.

## 0.27.0

- **Open days** on the screens, where the site has Oksigenia Eguahe: its open days, talks and festivals with sign-up open
  in the next 30 days. The days before, what, when and where, with the QR to sign up; on the day, the welcome of the
  centre's guide with its greeting, the times and the turns (the full ones marked), and how many families have come, a
  number and never who. A switch in the settings and a row in «Start», on by default. The guide's picture is kept among
  the screens' own files, so that a screen downloads it with its key and has it without a network.

## 0.26.0

- Two new Surprises that fly across the screen, by the art direction: the witch on her broom, taking the robin, the frog and
  the bee for a ride, with a trail of stars; and the grandfather on his flying carpet, reading, who raises his cup of tea
  in a toast once a lap. They only
  cross: the engine loops their one state from out of sight on one side to out on the other. A centre that had chosen
  every Surprise gets them too.

## 0.25.3

- The panel warns of a screen's clock only when what the screen shows is wrong. A device whose own clock is off, which the
  player puts right since 0.25.2, is «Running», and its sheet says «On time» with a note: set the device's clock, so that it
  switches on and off on time. The heartbeat says how much the player adds to the device's clock (`skew`, contract).
- A screen that has just started (every morning, when the television switches on) brings the logos and the birthdays'
  photos before anything else: the birthdays came with the creatures until the albums and videos were through.

## 0.25.2

- A screen whose own clock is wrong (a television that keeps summer time, or was never set) shows the right time all the
  same: when it is a minute or more off, the player takes the time of the server from its answers, for the clock, «Today»,
  the timetable and the agenda. The panel still says the screen's clock is off, so that it can be set right.
- The picture of the day waits until it is on the screen before its slide comes, and the covers of the library and of
  Instagram are drawn only from what the screen has downloaded: just after a screen starts, they asked the server without
  the screen's key and came out empty.
- The shared shortener piece again (an update answered 404 is a refusal for good).

## 0.25.1

- Our networks: an address that names no account (a YouTube channel by its old address, a page) reads in its box without
  «https://www.», and a long one ends in «…» instead of being cut; the box shows the same when the page opens and after
  saving, and the preview beside takes the same name as the screens.
- Our networks: one column the whole width on a narrow phone.
- «Follow us»: when the shortener does not shorten a network's address (its key only takes the centre's domains), the QR
  the screen draws leaves out the screens' tag («utm_source=pantallas»), which only the centre's web reads: a less dense
  code, easier to read from afar.

## 0.25.0

- **Our networks**, in «Your centre»: a box for each usual network (Instagram, TikTok, YouTube, Facebook, X, LinkedIn,
  Threads, Bluesky, Telegram, WhatsApp) and one for the centre's web, filled with the account («@…») or its address, and
  saved by itself. An empty box makes nothing; each filled one has its switch, and the screens show the ones switched on,
  one each turn, as «Follow us on …» with the network's glyph, the account and its QR. An address pasted in another
  network's box goes to its own. The channel of Oksigenia Marandu is the Telegram box.
- **The latest posts of the centre's Instagram** have their slide ready, one post each time, a carousel through its
  pictures, with the QR to follow it; it shows once the site is connected to Instagram.
- Items of the same order keep the manifest's order on every screen (Chromium 56 does not sort them stably).

## 0.24.0

- **The picture of the day**: something curious or beautiful each day (a galaxy, a bee under the microscope, a painting),
  from a collection Oksigenia chooses by hand, right for children, each with a caption for children in Spanish and
  English and its author's credit beside it. Every centre chooses its themes in «Your centre» (the universe, the Earth,
  life, up close, art); one a weekday among them, and one of a season only in it, by the hemisphere of the centre. One
  slide in twelve, and at rest it comes and goes with the screen at rest. From the art direction.

## 0.23.0

- **A screen by the canteen**, in its sheet, where the site has Oksigenia Meals: while the canteen serves, every menu of
  the day comes every other slide, so that whoever passes finds theirs (by its letter) at once.

## 0.22.0

- **The videos share the days out.** Each screen shows so many videos a day (two by default, set in «Your centre»; 0,
  all of them), in turn, other ones the next day; those with days of their own come on their days besides, and two
  videos never come close together. The more videos a centre has, the more they share out, with no days to set by hand.
- **«Your work» reminds whoever published something that it stops showing today or tomorrow**, with the way to make it
  last; many are one reminder.

## 0.21.0

- **Two new Surprises, each moving in a way none of the others does**, from the art direction: the frog leaps in from
  under the bottom edge, lands right on the floor and crosses in hops, then sticks out its tongue or puffs up its throat;
  the robin flies in, lands on the edge of the ticker and hops along it, then fluffs up or sings and flies off. On a floor
  too high for the leap to read, the frog hops in from the side. They join a centre that had chosen every one of the others;
  one that left someone out keeps its choice.

## 0.20.0

- **Every menu of the day on one slide**, where the centre serves several: the menus in columns, each headed by its letter
  (or the word that names it) large, as people look for it from afar, and the dishes in rows; a dish they all share
  runs across, the allergens beside each dish, and pages by distance (at 8 m, one menu at a time). From the art direction.
- **The canteen's hours**, in «Your centre» beside the end of the day, when the site has Oksigenia Meals (11:00 to 14:00
  by default): the slide of every menu comes often then and now and then the rest of the day; with several menus,
  «Today» does not take the first as its headline then. They replace the fixed midday of the player.

## 0.19.2

- **Birthdays with their photos also right after a screen starts.** When the birthday slide or band came before the
  photos were on the device (a screen just started or updated, with many files to bring), the player asked for each photo
  by its address, which needs the screen's key that a picture does not carry: the server refused it and a creature took
  its place. Now a photo is shown only from the device; the big slide waits for its photos, ten minutes at most, and the
  band puts each photo in as soon as it arrives.

## 0.19.1

- **A destination the link shortener refuses for good is not asked for again for a month** (an address outside the
  domains of its key, or none): before, it was asked every hour, spending the limit every plugin of the site shares.
  The shared client of the shortener says now why it gave nothing, and a «too many at once» waits as long as it asks.

## 0.19.0

- **«The library celebrates»**, a new source where the site has Oksigenia Ayvurenda: what the library celebrates this week,
  in its own words and never with a person's name (the books lent this year, a book reaching its hundredth loan, the
  busiest day, readers at the goal of a challenge, a class that met its own), four at most. A slide of its own, one in
  sixteen: the library's rosette in the colours of the skin, pinned to the cover when the moment is about a book. On by
  default, off from «Start» or the settings.
- **Upright photos keep their shape** beside «Today» at every distance, not only with the birthday band; at 8 m on a
  landscape screen two of them no longer share a slide, where their captions were too small to read: each comes in its turn.
- **«Screens and groups»: no envelope beside one's own name.**
- **The guide made again**, with every picture taken anew and its PDFs in Spanish and English.

## 0.18.0

- **«Zones», one more composition in the turn**: a column with its own carousel (upright photos, the weather, the coming
  days) beside the wide part, which takes a landscape photo or video or the card of the screen's place. It comes now and
  then on informative and mixed screens, never stays, and never leaves an empty box: what has nothing to show gives its room
  to the rest.
- **On the day someone has a birthday, a band congratulates them all day long**, in every composition of informative and
  mixed screens: a garland in the four colours, confetti on the paper and one face at a time, with a small bounce when it
  changes and then still. Never on a showcase screen, nor during the big celebration of its turn.
- **The place of each screen**, in its sheet: a library, a canteen, an office, with its hours by days and the days it
  closes. The screen says beside the clock whether it is open and until when («Open · until 17:00», «Closed · opens on
  Monday at 8:00»), and the zones show the week's hours. In Spanish, the centre chooses «Abierta» or «Abierto».
- **The centre's sentence**, in «Your centre»: its motto, said whole in the ticker every few sentences with the centre's
  logo, never typed letter by letter; from 8 m, a headline of its own. Up to 90 characters, what fits on any horizontal
  screen read from 5 m.
- Three upright photos keep the gap of the rest, and a caption with a word wider than its photo goes instead of being cut.
- The important notice no longer disappears at 3 and 5 m when the ticker has no sentences.

## 0.17.3

- **Someone of the birthday list no longer falls on another person with the same surnames the other way round.** Linking by
  the words of a name now asks for them in their order, with the first surname written as the account's first surname:
  «Adrián García» is «Adrián» «García Rodríguez», never «Adrián» «Rodríguez García», often a former pupil whose picture went
  on the screens on someone else's day. The update takes away the links made that way and looks again for the right account.

## 0.17.2

- **Giving a permission tells nobody.** Until now, whoever was given a permission on the screens got a notice by email and in
  Moodle at once, before the centre had decided to tell them. Now «Screens and groups» says that the person has not been
  told, and an envelope beside each name sends the notice when whoever gives it wants: from them, not from the site's
  no-reply address, with the panel and the guide. Only someone who has that permission can be told of it.

## 0.17.1

- **No «and 2 more» on a screen**: nobody can ask it which. The menu's «Also» says every other menu by name or, when they do
  not fit, every one by its kind («vegetarian · gluten free»), or nothing; the books name their authors without a count of
  the rest; the agenda no longer ends with «+5 more in the coming days».
- **A birthday's heading is in the singular over one person** («Birthday today»), as each moment shows one; the group photo
  keeps its cheer. On the day before the weekend, those of Saturday and Sunday say their day («Birthday on Sunday»).
- **The address under a QR leaves out what follows «?»**, a mark of where the visit comes from: «t.me/OurChannel», not
  only «t.me».

## 0.17.0

- **«Follow us»: the organisation's public channel on the screens**, a slide of its own when Oksigenia Marandu has a
  public channel: the headline and a line in the colour of the skin, how many already follow it, and the channel's last
  message as a white card with its name and a big QR (never under 32 rem), its short address and «Open it on your phone».
  A paper plane crosses the empty part of the poster. One slide in fourteen, never on a showcase screen. The address says
  it comes from the screens, so the shortener counts who arrives from them. It can be turned off in the settings.

## 0.16.2

- The icon of the plugin is the mark at two colours, as the start of a screen shows it: the two white screens and the cyan band on navy. Moodle, the start of a screen and «Your work» say the same.

## 0.16.1

- «Your work» says «One screen, without a sign of life» when there is only one.

## 0.16.0

- **The people of the birthday list find their account by themselves**, also those written before the links existed: when every word of the name is in the full name of a single account whose first name starts like it («Yaiza Corujo» is «Yaiza» «Corujo Febles»). Never an account that is already on the list with another birthday, so a teacher never falls on a pupil with a similar name. Every night, when the plugin is updated, and with «Look for their accounts now».
- **And by hand**, from «Birthdays»: each person says whose account they have, and a search links them to one or takes it away; «Only those without an account» leaves the ones still to do.
- **The weekend's birthdays come the day before**, on the screens: the last day before the weekend (as the site's calendar has it) also congratulates whoever has their birthday on Saturday or Sunday, each with their day, under «Birthdays today and this weekend». The card and the notification in Moodle stay on the day itself.
- **The screens in «Your work»** (Oksigenia Tembiapo), the dashboard of whoever runs something: how many screens, the ones that should be on and give no sign of life, an urgent notice left on, and the way to publish.

## 0.15.1

- The library's news no longer show the library's name under each book, where it read as a second author. A centre with several libraries still sees where each book is, said as a place («Biblioteca …»).

## 0.15.0

- **The birthday in Moodle itself.** On their day, whoever has a birthday and a Moodle account (the date in their profile, or on the list linked to their account) finds a card at the top of their dashboard, also on the front page and on «My courses»: their name, their picture (the one the screens would show) or their creature, the site's own colour with a paper bunting, balloons and confetti. A short party the first time that day, then a still, quiet card; with reduced motion or Access's «pause animations», only a fade. It closes until next year, without leaving the page. The look is all CSS, so it is whole without JavaScript; the confetti and the way out are a plain script, not an AMD module, so Firefox 98 runs it too.
- **A morning notification**, when the centre turns it on: from seven, once a year, in each person's language, wherever the site sends notifications (the phone too). Off until the centre wants it.
- Both in «Birthdays», under «In Moodle»: the card is on, the notification off.

## 0.14.1

- **A picture over the whole screen shows its QR too**, as the showcase does: a picture with a web and «over the whole screen» showed only the picture on an informative screen. The QR goes on its white card at the bottom right, over the important notice's band when there is one, and the caption leaves it room.

## 0.14.0

- **The QR codes go through the site's link shortener.** Every web a screen shows as a QR (a picture's or a video's, an album's, a book's, where to start, the page that names a new screen) becomes its short address when the site has a shortener compatible with YOURLS, written whole under the code. The server asks for it in the background, so a screen never waits; until then, the long one. When the shortener draws its own QR codes (as nur.click does, in the centre's colours and with its logo), the screens show that one, kept like any picture so it shows without network; otherwise, the code the player draws.
- **A new drawing for the QR codes the player draws itself**: round dots with square corners, in black, the one that read as well as the plain code with every decoder in the art direction's bench; on the page that names a new screen, Hechauka's mark in the middle when the address is short. The same look is asked of nur.click. The code at rest is bigger (200 px at 1080p), and an address with «ñ» or «€» is encoded right.
- A screen waiting to be named keeps its code while it waits, up to half a day, instead of a new one every quarter of an hour: whoever is typing it is not cut short, and the shortener gets one link, not dozens.

## 0.13.0

- **The slides move.** One language for all of them: the old slide goes in 0.3 s, and the new one comes in the order it is read in under 2 s (the frame, the headline, what explains it, the object, the third from the top), then stands still to be read. «Today» serves its plate, puts up the sign of what is important (the only thing that pulses), turns the flaps of a countdown from yesterday's number and stamps the icon of an event; a photo settles slowly; the 8 m headline rises line by line; what falls due comes in by days, with a bar that says how long is left; the library's books arrive along the shelf. How much moves comes from the skin (sober, elegant, playful), and a screen that keeps still gets the same order with fades only. Only transform and opacity, for Chromium 56 and the Raspberry Pi.
- The countdown at 8 m is a board of flaps as tall as the block, with the words beside it, so the number is read first; what falls due today has a band of the accent.
- A lead's headline never leaves a short word alone in a line.
- The urgent notice grows with the distance it is read from, steps down before a long one overflows, and its clock is never under the least size.
- From 8 m a mixed screen shows the weather alone, and the picture it used to hide keeps its turn.
- The birthday's kicker and the shine over a name always read at 4.5:1 on the stage.

## 0.10.2

- The card of a Raspberry Pi screen, built again with what 0.10.1 fixed: a new screen with no hours keeps itself up to date from its first day.

## 0.10.1

- **A screen that is never off keeps itself up to date.** Its device kept what it had downloaded in memory, and the reboot of each night lost it before the day it waited for had gone by, so a screen with no hours could go on for ever without taking a new version. What is ready now stays on the card through a reboot, and goes in during the small hours of the night, before that reboot.
- The time a screen has been on no longer jumps when a device with no battery gets the time from the network, and a device that has just started no longer reloads the page that same night.

## 0.10.0

- **One card for every centre.** A centre that has only installed the plugin prepares its Raspberry Pi screens by itself: the panel page «A Raspberry Pi for the screen» says what it takes, links the card's image (published with the plugin's releases) and Raspberry Pi Imager, and gives the file that tells the card which Moodle it belongs to, with the screen's name on the network, its time zone and, if wanted, a maintenance key. «Add a screen» and «Get started» link to it.
- **A screen with no Moodle asks for it**: on the television, typed with a keyboard, or from a phone on the same network through the QR it shows. It checks that a Moodle with Hechauka answers there and says clearly what went wrong if not (no network, a name that does not exist, a website without Hechauka…), and keeps trying by itself. `sudo hechauka-direccion` moves a screen to another Moodle by SSH.
- The first boot of a card waits for the clock before updating the system: with the wrong time, the signatures of the repositories were taken as not valid yet and the installation went on with old package lists.
- Each screen takes a name of its own on the network (from the panel's file, or from its serial number), so two screens of one centre never share one.
- In the panel, what changes under the pointer only does so on devices with a pointer: a tap on a tablet no longer leaves it stuck.

## 0.9.4

- **«How it works» speaks**: each piece has its voice, in English and Spanish, and the voice sets the pace of the steps. The frames follow the panel's theme, light or dark, and so do the pictures of the «Guide» tab. The arrow keys change step and the space bar pauses.
- The dialog of a piece fits in the height of a laptop's window.
- In English, «template» for the files to download and fill in.
- The weather of a site shows its icon on the site's page, as it does in «Your centre».
- **The demonstration screen has its way back to the site**: «Back to» and the site's name, at the top, beside the centre's name.

## 0.9.3

- **«How it works»**: six short pieces, of half a minute to a minute, with real frames of the panel, a pointer that goes to each control and a subtitle per step (and a voice per step, where there is one): how to publish, setting up a screen, the urgent notice, who publishes where, your centre and the birthdays, in English and Spanish. A button beside what each one explains opens it in a dialog, and the «Guide» tab lists them all with the printed guide to download, instead of the whole guide on one page. Their files are in `help/`.
- The public demonstration screen keeps the whole television in sight, the band at its foot too, whatever the height of the window.
- A group's card no longer goes wider than its column on a phone.
- The plugin's package leaves out the player's development demo and the sources of the printed guide (`.gitattributes`); the example's photos move to `pix/sample/`.

## 0.9.2

- **Whoever gets a permission hears about it**: publishing in a group, publishing everywhere or running the screens, with the way to the panel and to the guide.
- **A group can be renamed** from its menu in «Screens and groups».

## 0.9.1

- **A public demonstration screen** (`demo.php`): what goes to every screen, in the frame of a television, for anyone and without signing in, landscape or portrait, and refreshed every half minute so what is published shows at once. Off by default; a site turns it on in its settings. Never the birthdays.

## 0.9.0

- **The screen's own device keeps itself up to date from its Moodle.** Its software (`device/`) is now part of the plugin: the guardian of each Raspberry Pi asks for it twice a day, installs only what Oksigenia signed, waits for the screen to be off by its hours, and undoes it by itself if the agent gives no sign of life. Installing a new version of the plugin updates the devices of all its screens. See `device/README.md`.
- The heartbeat says the version of the device's software.

## 0.8.9

- **What deletes asks first, and its buttons say what they do**: deleting content, a screen or a group, taking the example out, taking someone off the birthdays list and a site that stops being one. Never «OK» or «Cancel».
- The report of a centre with no screen yet says how to start, with the button to add one.

## 0.8.8

- **The user's guide in English**, with its own pictures of the panel and the screens in English; other languages get it too, until they have their own.
- The guide's layout: a cover with the logotype of Hechauka, each phone or card beside its text, and the pictures of the panel cut to what each section explains.
- In English, the panel says «centre» where it said «school»: Hechauka is for any kind of centre.

## 0.8.7

- **The user's guide**, in the panel and as a PDF: what the screens and the panel do, with pictures of an example centre. A «Guide» tab opens it where the page in use is explained; whoever only publishes has it beside the title. Its source is `docs/guia/`.
- The example's event says what it is in fewer words, so it fits.

## 0.8.6

- **An example the first time:** a new installation starts with a piece of each kind (an important notice, notices, photos, an event, a table and the ticker), each one saying what it does, in the language of the site, so neither the panel nor the first screen starts empty. The screens say «Example data» while any of it is left; the panel takes it all out with one button, and anything of it changed in the panel becomes the centre's. Its event moves ahead by itself.

## 0.8.5

- **Sites of a centre:** a group of screens somewhere else (a camp, another campus, a branch) can have its own name, place and weather, and logos, from its card in «Screens and groups». Its screens take them instead of the centre's; the screens of a centre do not need to be on the same network.

## 0.8.4

- **A model to fill in:** the birthdays list and the tables offer a model as CSV, with the separator of the user's language and its letters right in a spreadsheet.
- **The birthdays list from a spreadsheet:** a CSV is uploaded as well as pasted, with its titles, quotes and the encoding a spreadsheet saves by default; the example rows of the model are not added.
- **The ID number of Moodle** on the birthdays list, often the one of enrolment: pictures named after it find their person, and someone on the list with the ID number of a Moodle user takes that user's picture, and is not shown twice when the profile already brings them.

## 0.8.3

- **The monthly report**: how much of its hours each screen was working, day by day, its longest cuts, and what came out and how many times, with the hours the television was on and off in the CSV; a new tab in the panel, a CSV and a page to print, and a message on the first of each month to whoever runs the screens. The player adds up what it shows and sends it every ten heartbeats.
- **Tables**: a new kind of content, from a spreadsheet published as CSV or from a JSON, read every few minutes, with the last good one kept if the source fails. Its slide measures itself: the whole table, by pages, or a card per row when it does not fit across.
- **A notice can go to the site news too**, written once: Moodle sends it to whoever follows that forum, by mail or on their phone, and the screens do not show it twice.

## 0.8.2 (2026-11-02)

- What falls due in the courses has its slide: a sheet by days, with the course first and big, in the centre's colour, off until a centre turns it on.
- The header and the body are measured again once the clock has its first time, so that a clock does not leave the screen until the next slide.

## 0.8.1 (2026-11-02)

- **«Empezar»**: the setting up on one page, with the screen beside it, the first time whoever runs the screens opens the panel: what kind of centre it is, its look, what
  comes by itself with the figures there are right now, where it is and its first screen. The panel then says what is still missing, until it is done.
- Each step says whether it is done, what is touched is saved at once, and the page ends in the first screen. Beside it the screen stands on samples while the centre has nothing yet.
- The sources can be turned on and off from the panel too, without going to the administration.
- **A screen at rest**: with nothing at all to show, a screen shows the centre, the hour, the date and the weather under a sky that goes by, instead of an empty page.
- **What falls due in the courses**: a source, off by default, with the assignments, workshops and quizzes of the coming days.
- **A group of screens can be tied to a course category**: its screens show the events and deadlines of that category and its courses, as well as what is for the whole site.
- A long address under a QR says only where it goes.
- The page of the birthdays no longer shows two stray characters at its top.

## 0.8.0 (2026-11-02)

- **Birthdays**, off until a centre turns them on: from a date field of the Moodle profile, from a list kept in the panel, or both, with the name, the group and the
  picture. Never the age or the year, and never on a showcase screen.
- **New in the library**, from Oksigenia Ayvurenda when it is on the site: the books that have come, with their cover and a QR to their record.
- **Allergens** of each dish on the menu, from Oksigenia Meals.
- **Icons by kind of activity** on the coming days and the agenda: by the words of the title, or chosen for each event in the panel.
- The important notice in the ticker grows instead of cutting long titles, and a header that does not fit gives up the centre's name before leaving the screen.

## 0.7.19 (2026-11-02)

- In «Tu centro», the screen no longer covers the options when going down the page: it stays above, a little smaller, and the surprises scroll under it.

## 0.7.18 (2026-11-02)

- **The previews of the panel had been getting an error instead of the screen's data since 0.7.11**, so they came without the centre's name, its logo, its
  weather or its content. Fixed, and the player no longer takes an error for a manifest.
- «Personalizar» after the art director's review: each background shows its page, its surface and its text; a tick besides the colour for what is chosen; the
  name inside the card; «La de la piel: Gabarito»; the screen beside it shows «Today» with its third; on a phone, the screen goes in a band at the top while
  choosing. With no skin chosen and no brand colour, the first skin is marked as the one in use.
- «También» under a menu takes two lines at most. The menu and the event have colours of the skin of their own, and no longer take the centre's categories'.
- A day the agenda marks as closed shows no menu.
- A whole picture with its caption over it hangs on a dark frame, not on the main colour.

## 0.7.17 (2026-11-02)

- **«Personalizar», under the gallery of skins in «Tu centro»**: starting from a skin, each centre changes its colours, its background, its
  letter and its corners, and sees them at once on the screen beside it. Backgrounds and letters come from closed lists, tried with the text
  of every skin and each with its partner for the dark theme; a background can also be made from the main colour. Sizes and compositions stay
  as they are, and the colour of the text is still chosen by the system.
- Thirteen letters to choose from, in five families, each tried on the real player.
- In «Tu centro», the screen stays in sight all the way down the page.
- A very long title from afar comes smaller than the minimum rather than cut at the edge of its box.
- A new surprise: the pufferfish.
- A second colour of the centre's own now reads as text on the dark theme too.
- An event without a time no longer shows an empty chip in the third.

## 0.7.16 (2026-11-02)

- A whole photo or video beside «Today» no longer squeezes its caption into a sliver at the edge: the words go on a block beside the
  picture when it leaves them room and their longest word fits, and over the picture otherwise.
- With no weather, the clock stays at the right of the header.

## 0.7.15 (2026-11-02)

- **A new look for the screens, with skins each centre chooses**: colours and a letter that goes with the plugin, the same on every
  device. Three to start with, in a gallery in «Tu centro» with the screen beside it; the centre's own colours go over the skin and, with
  none chosen, the first one takes the brand colour of its Moodle.
- What leads is told apart from afar: a plate, a speech bubble, a sign, a ticket, a scoreboard and a page of a calendar. One menu a day,
  with the others under «También», without the kitchen's letter.
- Rows of portrait photos, an agenda as a list instead of the table of the week and the month, and the important notice in the ticker where
  there is no column for it, and leading only one turn in twelve.

## 0.7.14 (2026-11-02)

- **«How it comes out»** for a photo or a video: automatic (by its shape, cropped a little, with no margins), full screen, or whole
  over a blurred copy of itself. Until now, the margins could not be taken off from the panel.

## 0.7.13 (2026-11-02)

- **A frozen picture no longer goes unnoticed**: a screen that answers but paints nothing says «No picture» in the panel and warns
  as one that is down. With the image for a Raspberry Pi, an agent looks at what the screen really shows from outside the browser
  and restarts what it takes, within limits; it also follows the power hours by CEC where the display answers, and sends a capture
  every ten minutes.
- The sheet of a screen says what its device knows: its display, its temperature, why it last rebooted and if its card is failing.

## 0.7.12 (2026-11-02)

- **A first time with a path**: with no screen yet, the panel says so and offers only the step that comes first.
- **The urgent notice does not publish anything by inertia**: nothing is chosen on opening, and the button waits for a text.
- **A screen with no signal** says what it usually is and what to try, and no longer offers to reload what cannot answer. The
  line of health tells apart what runs from what is off by its hours.
- **«Tu centro»** goes in the order anyone looks for things, warns before losing what was changed, and both «Guardar» are the
  same. The sheet of a screen leaves the surprises for the end, and bars of hours are not drawn for a screen that is always on.
- Fixed: the row of an album had no picture and broke the columns; on a phone, the buttons of the screens were too small to
  touch, the names of the categories were cut, and so were the states of the screens.
- Words: «screen» and «device» all through, instead of TV or little box; changing the device no longer asks to remove the screen.

## 0.7.11 (2026-11-02)

- **The screens look like the centre's from the first day**: until the centre sets its own, they take the logo and the brand
  colour of its Moodle site; with no logo, the name of the centre stands in for it. The name of the screen is no longer shown
  on it: it is for the panel.
- **A calmer screen**: the sentence of the ticker changes with the slide, a slide leaves before the next one comes, the week
  comes out only with at least three things and less often with few, and no shape comes out three times running.
- Fixed: an urgent notice showing all night over a screen that is off; two sentences on top of each other in the ticker; a
  slide that fails freezing the turns; a logo arriving while a video downloads not showing until the next change; a download
  that hangs stopping the others; a screen that wakes up with no way out to the internet staying black for a minute or two; the
  page of a site being updated being kept as the screen's; yesterday's slide for a moment on switching on.
- Fixed in the panel: photos the screens cannot paint (HEIC, TIFF, BMP) are refused and no longer shown as videos; the example
  notice goes when the examples do; whoever wrote something for a group that is gone can still take it out; a form too heavy
  for the server says so; the privacy provider covers who created each thing; uninstalling takes out the roles; an unclaimed
  key does not stay in the database.

## 0.7.10 (2026-11-02)

- **The octopus**, a new character of the surprises: the screen fills with water up to 40 %, and it comes along the glass in
  its duck float. It sees you and lets out ink or waves all eight arms until it lets go, and then the water goes down. The
  water is part of the character's atlas, moved by the compositor with no frames.
- **The window cleaner**: the screen steams up, a gecko in a helmet peeps through a porthole and wipes it from bottom to top
  with a squeegee as wide as the screen, until it falls on his head. The steam, its cut and the squeegee are moved in the same
  step as the character.

## 0.7.9 (2026-11-02)

- **The spider**, a new character of the surprises: it comes down its thread in eight striped socks, brakes as if on elastic
  and, when it sees you, starts knitting or does a ta-da that goes wrong. The player draws the thread.
- **The plugin has its icon**: two screens and the ribbon that goes from one to the other, an H.

## 0.7.8 (2026-11-02)

- **Rain**: 45 seconds of fine streaks over the whole screen. It is off by default and, if the centre chooses it, it takes
  its turn only while it really rains where the centre is, by the weather the screen already shows. An entry of
  `surprises.characters` may now bring `when: "rain"`.

## 0.7.7 (2026-11-01)

- **Snow**, the first seasonal surprise: 45 seconds of snowfall over the whole screen, in two layers of tiles moved by the
  compositor. It is off by default, and comes only between the dates the centre sets in «Tu centro», which repeat every
  year. Each entry of `surprises.characters` may now bring its `season`, and an atlas `tipo: "capas"`.

## 0.7.6 (2026-11-01)

- **The fly**, the third character of the surprises: it walks on the glass with its napkin round its neck, rubs its hands
  and, when it sees it has been caught, pretends nothing happened or gets its proboscis stuck.

## 0.7.5 (2026-11-01)

- **The bee**, the second character of the surprises: it comes from afar, hits the glass of the screen, is left dazed and,
  before leaving, puffs out its cheeks or starts to dance. What flies goes by the steps its atlas gives for each frame, at a
  height of its own, with no shadow.
- The full preview is a page of the panel, with its tabs to go back: it was left in the site's administration, with no way
  back to the panel.
- In «Tu centro», «Verlo en la vista previa» instead of «Verlo en la pantalla»: it plays in the preview, not on the real
  screens, and the old words said otherwise.

## 0.7.4 (2026-11-01)

- «Show one now» given right after turning the surprises on was lost: the order reached the screen before the manifest
  that says who comes out. It now waits for it.

## 0.7.3 (2026-11-01)

- In «Tu centro», the surprises go under the screen, with a button of their own to save: at the end of the long column
  they were too far down.

## 0.7.2 (2026-11-01)

- **Surprises**: now and then a character crosses the screen, stops, looks at whoever is passing, makes a gesture and runs
  away, on a layer of its own over whatever is there; slides go on changing under it, and only an urgent notice takes it
  off. The first one is the little worm, in 3D from the art direction, which either takes fright or sticks out its tongue.
  Off by default: «Tu centro» turns them on, with how often (every 20 minutes, every hour or every three hours, never at a
  fixed beat) and who comes out, and «See it on the screen» plays it in the preview. Each screen can leave them out in its
  sheet, which also has «Show one now». New field `surprises` in the manifest and command `surprise` in the heartbeat.
- A long word in a headline on a showcase or a poster fits the screen: the letter goes down in steps and, if a word is
  still too long, as far as it takes.

## 0.7.1 (2026-11-01)

- **The agenda that goes up** (`agenda`): the month with its days marked in the colours of their categories, and a diary of
  the next thirty days that rises by stretches and stops to be read, into the next month if it comes to that. Nothing is
  ever cut, holidays are told apart, and a quiet month says so. From 8 m, and 5 m behind glass, the month and the diary
  take turns over the whole body. It takes the turn of the coming days: always from 5 m; from close, all but Mondays and
  Fridays, which stay with the week.
- **Albums**, a new kind of content: several photos at once, with a name, a line and a web. On the screens they go **in a
  third** (`fotos-tercio`, from three photos: one at a time, beside what leads) and **on a wall** (`muro`, from four: a
  mosaic where one changes at a time; on a showcase, with a poster and its QR). Among the pictures, an album takes the turn
  of one thing and gives the next photo each time, so a large one does not push out the rest.
- A picture without words on a showcase is no longer darkened for words that are not there.
- Uploading a picture or a video failed since 0.6.0: the file library was not loaded. Fixed.
- «Duplicar» in a content's menu: a copy with the same text, destinations and files, unpublished, open to change.
- «Recargando…» on a screen's card until the screen takes the order, then «Recargada».
- A menu says its own name on the screens when a day has several («Menú de hoy · D»).

## 0.7.0 (2026-11-01)

The screens, read at a glance: the art direction's design of the compositions on the player.

- **One thing big in each slide**, like the front page of a newspaper: what leads (the menu, a notice, the important
  notice, an event or the countdown, a different one each time; around midday the menu first) and the rest in a third,
  which turns a page with each slide. The important notice stays fixed on top, in the accent's colour, with its mark.
- **The letters by the distance**: each screen says in its sheet from where it is read (3, 5 or 8 m) and whether it is
  behind glass, and every size comes from that. From 5 m no week; from 8 m no thirds and no ticker: «Today» comes one
  thing at a time, big, and the ticker's sentences come as slides of their own (`titular`, also for a countdown).
- **What each screen is for**, in its sheet: informative, showcase (only pictures and videos over the whole screen, their
  headline big, and their web with a QR, for people from outside and from afar) or mixed (also the weather in a third:
  today big and the next three days). And another use at some hours: an entrance informative on weekdays and a showcase
  at the weekend. New fields `use` and `useplan` in the manifest, `distance` and `glass` in its `screen`.
- **A web for a picture or a video**: on a showcase it shows with a big QR to open it on a phone, and the address
  written short. The QR is made in the player (qrcode-generator, MIT), with no network.
- **Landscape videos have their own place** (`apaisado`): two thirds with their band under them, playing at once, and the
  rest in the other third.
- **The ticker, one sentence at a time**, instead of running; a long one is cut at a comma into two.
- **Headlines by steps and in even lines**, measured in the player (Chromium 56 has no `text-wrap: balance`).
- **«Tomorrow» at the end of the day:** each centre sets in «Tu centro» when its day ends (16:00 by default). From then
  until midnight «Today» shows tomorrow's events under «Tomorrow», the coming days start after it, and the menu switches
  at the same hour. New field `dayend` in the manifest.
- «Today» lists the events that take place today by their own dates: an event shown days before its day stays in the
  coming days, and one of several days is on each of them.
- The week has a strip with what comes next and matters.
- The events come a month ahead and the weather the next three days, for what comes next: the agenda that scrolls.

## 0.6.3 (2026-11-01)

- «Pantallas y grupos» balanced on wide screens: the screens and the groups on the left, the permissions in a column of
  their own on the right (as the preview on the other pages), stacked below on narrow ones. «Grupo nuevo» is a button
  in the head of «Grupos» that opens a small dialog, and without groups an empty state says what one is for.
- Buttons keep the gap between their icon and their text on any theme (Boost Union did not give one).
- The example name of a new group is no longer a school's.

## 0.6.2 (2026-11-01)

- «Tu centro»: a keyword added with Enter no longer shows twice, and one already there is not added again; «palabra»
  is now «palabra clave», with a hint of what to write and a help that says it.
- **Who publishes everywhere and who runs the screens, chosen in the panel**, with the same search as the groups: a
  third role, «Publica en todas las pantallas» (view, publish, publishall), given by whoever runs the screens from
  «Todas las pantallas»; and «Quién lleva las pantallas», chosen there by whoever may give that role in Moodle (the
  administrator). Both are plain role assignments in the site, so the administration sees and can undo them too.

## 0.6.1 (2026-11-01)

- **Each centre names its own categories** to colour its events (the stages of a school, the faculties of a
  university, the areas of an academy), up to six, none by default: in «Tu centro», each with its colour and the words
  that mark it in a title or in «for whom», or brought from Moodle's top course categories, linked, so their calendar
  events reach the screens in their colour. The four fixed stages (Infantil, Primaria, ESO, Bachillerato) go; colours a
  site had chosen for them become its first categories. Adding an event chooses among the centre's categories.
- «Tu centro» says when its colours are still Hechauka's own.
- The urgent notice's sentences already made fit any centre (severe weather, early closing).
- Mustache scripts pass Moodle 4.5's ESLint; on a phone the panel keeps 16 px from the edge.

## 0.6.0 (2026-11-01)

The panel, as the art direction drew it (DESIGN.md), and run without being an administrator.

- **Who runs it.** Four capabilities (view, publish, publishall, managescreens) instead of one, each cloned from the
  old one on upgrade; two roles made at install, without archetype; who publishes in each group of screens is chosen
  in the panel. Who only publishes sends content to their groups and changes only what they made.
- **Its own page**, «Pantallas», linked from the main bar and the user menu, at full width.
- **Home («Lo que sale»):** the wall of screens, each as a television with its light, its picture (the player itself
  when there is no screenshot), its state (running, off by its hours and when it comes on, no signal since when, clock
  off, never seen) and what it shows now; a line that says whether one needs someone; what is on them in three groups,
  with filters and «De todos / Lo mío».
- **Adding content** with the screen beside it: the draft goes to the player as one types (a new photo too, before it
  is sent); «Cuándo» with shortcuts said as a sentence and drawn on a two-week strip; «Dónde» as chips; defaults that
  end by themselves.
- **The urgent notice:** two steps to put it on (sentences already made, where, until when, the red screen beside it),
  one to take it off; on the screens it covers everything until it goes.
- **A screen's sheet:** its preview and facts, and a card per topic (name and groups, power hours in bars and in a
  sentence, the warning if it stops answering, sound, light or dark).
- **«Pantallas y grupos»:** the screens in rows, adding one in a dialog, and a card per group with its screens and who
  publishes in it, with a search of the people of the school.
- **«Tu centro»:** the place for the weather found by name and confirmed on a small map drawn by the plugin (Natural
  Earth, no map service) with the weather there now; the colours, each with the text that reads on it, chosen by
  itself (the screens get it too); the two logos; the screen beside them, live.
- **A new screen from the phone** in three steps, new or replacing another.
- **The player:** the urgent notice, drafts and colours from the panel's preview, titles of events kept to two lines,
  slides measured again once the letters arrive; the preview never sounds.
- The same event from an agenda and from the site calendar reaches a screen once; saving the location asks for its
  weather at once.

## 0.5.1 (2026-11-01)

- **«La semana»**, the seventh composition (the art direction's design): the next five school days side by side (one
  under the other on a vertical screen), today highlighted, a day without anything stepped back, a holiday striped with
  its name, and events of more than a day as a band across their days (a flag on a pole on a vertical screen) that
  says from or until when it goes on. Each day fits its list; what does not fit says «+2 more». It comes every 8
  slides, every 5 on Mondays and Fridays, only when the week has something beyond today.
- **Stages by colour**: an event takes its stage from the group in its title or its «who or where» (Inf, Pri, ESO,
  Bach: the four colours of the centre, in that order); one of the whole school goes in a neutral grey. Calendar events
  no longer come all in the first colour; an agenda can take each event's stage (the default) or a colour of its own.
## 0.5.0 (2026-10-31)

- **Compositions that change with each slide** (the design of the art direction): a landscape picture with «Today»
  beside it, a portrait one in a slot of its shape with a wider «Today», two portrait pictures together, the picture
  alone, «Today» alone with the menu big, and a picture at full screen with its caption. They take turns by the shape
  of each picture or video and how much «Today» has, with a soft pass from one to the next. A video shows its caption
  over its first frame, then plays clean.
- **«Today» fills its slot**: two columns at the largest size at which nothing overflows; when nothing fits, notices
  and events turn pages. And **the coming days**: the events of the next week with their day in front («Tomorrow»,
  «Thu 5»), titles split on « - » («Camp» with «3º ESO» under it), and a countdown to the nearest event of more than a
  day.
- **The weather**, from MET Norway (free for any use, with its credit on the screen): now in the header, today and
  tomorrow in the moment of «Today». Each centre writes its location in the settings; the server looks it up once
  (OpenStreetMap) and asks MET Norway every half hour at most.
- **Agendas**: a new kind of content, an iCal address with its colour and where it goes (every screen, some groups,
  some screens). The server reads it every quarter of an hour and keeps the events of the next two weeks: one-off,
  all-day, many-day and repeating ones, with their exceptions and moved occurrences.
- **Sound** as an option of each screen (off by default); the video conversion keeps the sound now.
- **Media served by the service worker** from the cache, in pieces for videos, instead of held whole in memory (the
  old Chromium of some screens could not take several videos). A newer list of media waits for the one being brought
  instead of being dropped.
- The screen page shows what the screen itself reports (files that fail).
- Fixed: the nightly reload never happened on a screen with power hours (it is off at night); a slide could stay
  hidden and playing when two slides came close together; «Whole, over a blurred copy» had been lost; texts with «&»
  reached the screens as «&amp;»; the menu of the day after the change of time; a screen claimed at the last minute of
  its code; a device with its clock wrong asked for a new code every minute; a screenshot is checked to be an image;
  what a heartbeat brings is kept only as the contract says; the preview runs on the site's clock; the shell keeps one
  copy of each file; an event without an end stays an hour; indexes on where each item goes.
- Libraries a task does not have loaded (the file constants, curl) are loaded by the code that uses them, and a test
  checks it.
## 0.4.3 (2026-10-31)

- Fixed: a screen that reloaded while its site was being updated showed Moodle's maintenance page and stayed there.
  The service worker now keeps going with its copy of the player when the server answers with an error, as it does
  without a network; with no copy yet, the screen shows black and tries again every half minute.
- «Reload» on each screen of the panel, and «Reload every screen»: the screen reloads at its next heartbeat, within a
  minute, at its next change of slide.
- A screen reloads by itself when the server has a new player (the heartbeat says its build), instead of waiting for
  the night.
## 0.4.2 (2026-10-31)

- Fixed: the all-day events of a calendar subscription (a school's Google calendar, for example) never reached the
  screens. Moodle keeps them at midnight lasting nothing, and the screen took them as over as soon as they started. An
  event from midnight that lasts nothing, or up to another midnight, is now a whole day and lasts until the end of its
  last day.
## 0.4.1 (2026-10-31)

- Fixed: «Picture or video» failed to open on a site where the page had not loaded the file constants of the
  repositories (`FILE_INTERNAL`). The form loads them itself now, and a test checks that every file using them does.
- A test builds every form of the panel for every kind of content.
## 0.4.0 (2026-10-31)

- When an item shows, said as people say it: always, a single day, between two dates, from a date on or every day until
  a date; every day or only some days; all day or at some hours; every N weeks. Together they make every combination.
  The panel says it the same way («On 4/11», «From 2/11», «Until 18/12»).
- Video conversion runs at the lowest priority (`nice -n 19`): it takes every core it can, about four for a 4K video, and
  the pages of the site must not wait for it.
## 0.3.0 (2026-10-31)

- Each screen has its own page: how it is doing (on, off by its hours, or how long without a signal), the version of
  its player, its size, and a warning when its clock or time zone disagrees with the site's, since it runs its
  schedule by its own clock. There, its name, layout, light or dark, groups and hours on.
- A warning when a screen stops answering: after 15 minutes without a heartbeat within its hours, the people who run
  the screens (or the site admins, if nobody has the permission) get a Moodle notification with a link to the screen,
  and another one when it comes back. A screen that has just reached its hours has time to start first. It can be
  turned off for each screen.
- Videos made ready for the screens: with `ffmpeg` set in the settings, an ad hoc task converts each uploaded video,
  one at a time and with two threads, to what every screen plays (H.264 in MP4, 1080p and 30 fps at most, upright,
  without sound), with a still and a blurred still. Until it is ready the screens do not get it; if it fails, or after
  an hour, they get it as it was uploaded. Without `ffmpeg`, the panel says so.
- Fixed: the settings and the forms asked Moodle for strings it does not have («logo», «days»), which broke the
  installation of the tests. A test now checks every string the plugin asks for.
## 0.2.0 (2026-10-31)

- The server side of the contract in Moodle: a new screen asks for a code (`api/pair.php`), someone with
  `local/oksigeniahechauka:manage` gives it a name in `claim.php` (the QR of the screen opens it), and the screen
  picks up its key once (`api/poll.php`). Then its manifest, its files, its heartbeat and its screenshots, each with
  the key of the screen; a key can be revoked, and a new device can take the place of a screen.
- The manifest of each screen: the content made in the panel that reaches it (every screen, its groups or that
  screen), with dates, weekdays, hours and every N weeks; and what comes by itself: the menu of the day from
  Oksigenia Meals (each day's until the afternoon, then tomorrow's), the events of the site calendar and the site
  news as notices. The colours and logos of the site, light, dark or dark at night.
- The panel: the screens and whether they are on, adding a screen with its code, the content (picture or video,
  notice, event, ticker line) with its schedule and where it goes, the groups, and the preview: the same player,
  at the size of the screen, on the day and at the time chosen.
- The player keeps its own page for starting without a network; without a logo, the header starts with the name.
- Example content for demos (`cli/sample.php`), marked as example data on the screens.
- Tests: pairing, the schedule, what reaches each screen and the items of the contract.

## 0.1.0 (2026-10-31)

- The contract between a screen and its server, version 1 (draft): pairing with a code and a QR, the manifest with
  its schedule rules, media, heartbeat and screenshots (`docs/contract.md`).
- The screen player, built for Chromium 56 and later: the templates of the art direction in horizontal and vertical,
  light and dark, sized to the screen; pictures and videos that take turns with a cross-fade, a vertical picture or
  video kept whole over a blurred copy of itself; the menu, the notices and the events of the day, a page at a time;
  the ticker; power hours; media kept on the device for working without a network; pairing; heartbeat.
- A demo of the player with example data (`player/demo/`).
