# The Elf Game

A guided event generator for a paper-and-dice Christmas game. Players run a
team of elves who cut down Christmas trees to sell, while the website walks
everyone through the season day by day and rolls the random events — weather,
taxes, bills, hiring, the disco, strikes and the lottery.

The website deliberately **knows nothing** about what each team owns: players
track their elves, trees and money on the printable score sheet
([`ElfGame.pdf`](ElfGame.pdf)). The site only tells you what happens each day.

## How to play

1. Open `index.html` (or the hosted site).
2. Read the rules, optionally download the score sheet.
3. Start a season: 3 weeks of 7 days. Each day, send your elves to the
   **woods**, **forest** or **mountain** based on the weather report, roll the
   dice, and record your results on paper.
4. Aim to finish the season with the most money.

## Running it locally

It's a static site — no server or build step. Either open `index.html`
directly, or serve the folder (handy because some browsers restrict
`localStorage` on `file://`):

```sh
# Python
python -m http.server 8000
# then visit http://localhost:8000
```

## Project structure

```
index.html      Welcome screen
rules.html      Full illustrated rules
game.html       The game itself (loads the scripts below)
css/elf.css     All styling
js/data.js      Tunable game data — prices, odds, payouts, event text
js/game.js      Game engine: the weekly storyline, dice and screens
img/            All images
ElfGame.pdf     Printable score sheet
```

Game state (which day of the season you're on) is saved in the browser's
`localStorage`, so a refresh won't lose your place. Add `?new` to the game URL
to start a fresh season.

## Tweaking the game

Almost everything a teacher might want to change — selling prices, hire costs,
disco prices, lottery payouts, weather odds and all the on-screen wording —
lives in [`js/data.js`](js/data.js) with comments, no coding required.

## Roadmap

- Let players join a shared session so the site can track elves, trees and
  money for them (this needs a small backend).
- Refresh the artwork in `img/`.
