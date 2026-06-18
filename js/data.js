/*
 * The Elf Game — static game data.
 *
 * This file holds every tunable number and piece of text. There is NO
 * randomness or game logic here (see game.js for that), so a teacher can
 * tweak prices, odds or wording without reading any code.
 *
 * Weather event "kinds" (shared by all three locations):
 *   ok       No issues. Elves return with trees no matter what.
 *   snow     If it snows, elves come back but bring no trees.
 *   blocked  Elves can't reach this location at all today (red cross).
 *   blizzard A blizzard would kill every elf sent here.
 *   flu      Elves bring their trees back but can't work tomorrow.
 *   yeti     A yeti would eat every elf sent here.
 */
const GAME = {
  weeks: 3,            // length of a season
  startElves: 12,      // teams start with twelve elves (tracked on paper)
  diceFaces: 6,        // a normal day's risk is decided by a six-sided die

  dayNames: ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],

  // What each tree sells for, by where it was cut.
  prices: { woods: 10, forest: 20, mountain: 50 },

  // Hiring. When elves arrive looking for work the cost per elf is one of
  // these (chosen at random). After a hire screen, hiring can't recur until
  // `hireCooldown` days have passed.
  hireCosts: [50, 75, 100],
  hireCooldown: 3,
  hireChance: 1 / 3,   // once off cooldown, chance per day that elves show up

  // Disco cost per elf, indexed by week number (week 1, 2, 3...).
  discoCostByWeek: [10, 20, 40],
  discoTiredChance: 3 / 8,   // chance the morning-after "too tired" event fires

  // Chances that drive the weekly storyline.
  taxChance: 2 / 5,    // Monday (week 2+): roll 4 or 5 of 5 -> taxes
  billsChance: 2 / 5,  // Monday (week 2+): roll 1 or 2 of 5 -> bills
  strikeSetupChance: 2 / 9,  // Wednesday: elves get offered a day off
  strikeChance: 5 / 8,       // Thursday: if the day off was refused, they strike

  // Per-location weather descriptions, keyed by the "kind" shown to players.
  weather: {
    woods: {
      name: "the woods",
      text: {
        ok: "No issues.",
        snow: "Snow is expected in the woods today. If it does snow, the elves can return from the woods but no trees will be brought back with them.",
        blocked: "A snow drift blocks the path to the woods. Elves can't get there today.",
        blizzard: "A terrible blizzard is expected in the woods. If there is a blizzard, all of your elves in the woods will die.",
        flu: "Elf flu rumours. If it infects your elves they bring back their trees but can't work tomorrow.",
        yeti: "An elf-eating Yeti has been spotted in the woods. If he finds your elves there, he will eat them all!",
      },
    },
    forest: {
      name: "the forest",
      text: {
        ok: "No issues.",
        snow: "Snow is expected in the forest today. If it does snow, the elves can return from the forest but no trees will be brought back with them.",
        blocked: "No elves can go to the forest today due to a blizzard.",
        blizzard: "A terrible blizzard is expected in the forest. If there is a blizzard, all of your elves in the forest will die.",
        flu: "Elf flu rumours. If it infects your elves they bring back their trees but can't work tomorrow.",
        yeti: "An elf-eating Yeti has been spotted in the forest. If he finds your elves there, he will eat them all!",
      },
    },
    mountain: {
      name: "the mountain",
      text: {
        ok: "No issues.",
        snow: "Snow is expected in the mountain today. If it does snow, the elves can return from the mountain but no trees will be brought back with them.",
        blocked: "Boulders block the road. Elves can't get to the mountains today.",
        blizzard: "A terrible blizzard is expected in the mountains. If there is a blizzard, all of your elves in the mountains will die.",
        flu: "Elf flu rumours. If it infects your elves they bring back their trees but can't work tomorrow.",
        yeti: "An elf-eating Yeti has been spotted on the mountain. If he finds your elves there, he will eat them all!",
      },
    },
  },

  /*
   * Weather odds. For each location a percentile (1-100) is rolled and the
   * first row whose `upTo` it falls within is used. `bad` is how many of the
   * six dice values become "bad" for that location (a single number, or
   * [min, max] for a random count). `blocked: true` means no access at all.
   */
  weatherOdds: {
    woods: [
      { upTo: 50,  kind: "ok",       bad: 0 },
      { upTo: 80,  kind: "snow",     bad: 1 },
      { upTo: 93,  kind: "flu",      bad: 1 },
      { upTo: 96,  kind: "blizzard", bad: 1 },
      { upTo: 99,  kind: "yeti",     bad: 1 },
      { upTo: 100, kind: "blocked",  blocked: true },
    ],
    forest: [
      { upTo: 40,  kind: "snow",     bad: [2, 4] },
      { upTo: 65,  kind: "flu",      bad: [2, 4] },
      { upTo: 70,  kind: "ok",       bad: 0 },
      { upTo: 80,  kind: "blizzard", bad: [2, 3] },
      { upTo: 85,  kind: "yeti",     bad: [2, 3] },
      { upTo: 100, kind: "blocked",  blocked: true },
    ],
    mountain: [
      { upTo: 1,   kind: "ok",       bad: 0 },
      { upTo: 5,   kind: "snow",     bad: [3, 5] },
      { upTo: 20,  kind: "flu",      bad: [3, 5] },
      { upTo: 35,  kind: "blizzard", bad: [3, 5] },
      { upTo: 50,  kind: "yeti",     bad: [3, 5] },
      { upTo: 100, kind: "blocked",  blocked: true },
    ],
  },

  // Friday is disco day: snow is guaranteed everywhere, only the number of
  // bad dice varies by location.
  fridayWeather: {
    woods:    { kind: "snow", bad: [1, 2] },
    forest:   { kind: "snow", bad: [2, 4] },
    mountain: { kind: "snow", bad: [4, 5] },
  },

  /*
   * The three lotteries. Players pick five numbers (1..max, repeats allowed);
   * a match is the same value in the same position. Payouts are listed for
   * 2, 3, 4 and 5 matches.
   */
  lottery: {
    midweek:   { label: "Midweek Draw",        diceImg: "8Dice.gif",  max: 8,  payouts: [15, 100, 1500, 50000] },
    weekend:   { label: "Weekend Draw",        diceImg: "12Dice.gif", max: 12, payouts: [25, 300, 7500, 400000] },
    superdraw: { label: "Christmas Super Draw", diceImg: "20Dice.gif", max: 20, payouts: [75, 1500, 50000, 5000000] },
  },
};
