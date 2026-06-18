/*
 * The Elf Game — engine and screens.
 *
 * The website is a guide: it walks every team through the same season day by
 * day and rolls the random events. It never stores how many elves, trees or
 * pounds a team has — players keep that on paper. The only state we hold is
 * "where in the season are we", saved to localStorage so a refresh doesn't
 * lose your place.
 *
 * A season is GAME.weeks weeks of 7 days. Each day we build a short queue of
 * screens (money events, the disco, hiring, the weather, the lottery) and the
 * player clicks through them. See buildDay() for the weekly storyline.
 */

const SAVE_KEY = "elfgame.save";
const IMG = "img/";

let state = null;

/* ----------------------------------------------------------------- helpers */

// Inclusive integer in [min, max].
function randInt(min, max) {
  return Math.floor(Math.random() * (max - min + 1)) + min;
}
// True with probability p (0..1).
function chance(p) {
  return Math.random() < p;
}
// A random element of an array.
function pick(arr) {
  return arr[randInt(0, arr.length - 1)];
}
// Accepts a fixed count or a [min, max] range and returns a concrete count.
function resolveCount(bad) {
  return Array.isArray(bad) ? randInt(bad[0], bad[1]) : bad;
}

function save() {
  localStorage.setItem(SAVE_KEY, JSON.stringify(state));
}
function load() {
  const raw = localStorage.getItem(SAVE_KEY);
  return raw ? JSON.parse(raw) : null;
}

function dayName() {
  return GAME.dayNames[state.day - 1];
}

/* ------------------------------------------------------------ day building */

function newGame() {
  state = {
    week: 1,
    day: 1,
    cooldown: GAME.hireCooldown, // days until hiring can happen again
    strikePending: false,        // a refused day off may cause a strike
    pendingLottery: null,        // a draw scheduled by the previous day
    queue: [],
    qi: 0,
  };
  state.queue = buildDay();
  save();
}

// Build the ordered list of screens for the current day. Branching dice are
// rolled here (not at render time) so the storyline is stable across refreshes.
function buildDay() {
  const q = [];
  const dow = dayName();

  // A lottery scheduled yesterday is drawn first thing this morning.
  if (state.pendingLottery) {
    q.push({ type: "lottery", draw: state.pendingLottery });
    state.pendingLottery = null;
  }

  // Monday mornings (from week 2) bring either taxes or bills — or neither.
  if (dow === "Monday" && state.week > 1) {
    const r = randInt(1, 5);
    if (r >= 4) q.push({ type: "taxes" });
    else if (r <= 2) q.push({ type: "bills" });
  }

  // Wednesday schedules the midweek lottery and may offer a day off.
  if (dow === "Wednesday") {
    state.pendingLottery = "midweek";
    if (chance(GAME.strikeSetupChance)) {
      state.strikePending = true;
      q.push({ type: "dayoff" });
    }
  }

  // Thursday: if a day off was offered (and presumably refused), the elves
  // might now go on strike.
  if (dow === "Thursday" && state.strikePending) {
    state.strikePending = false;
    if (chance(GAME.strikeChance)) q.push({ type: "strike" });
  }

  // Friday night is the disco.
  if (dow === "Friday") {
    q.push({ type: "disco", cost: GAME.discoCostByWeek[state.week - 1] });
  }

  // Saturday schedules the weekend (or final-week Super) draw and may leave
  // disco-goers too tired to work.
  if (dow === "Saturday") {
    state.pendingLottery = state.week === GAME.weeks ? "superdraw" : "weekend";
    if (chance(GAME.discoTiredChance)) q.push({ type: "tired" });
  }

  // Any day, once hiring is off cooldown, a band of elves might arrive.
  if (state.cooldown < 1 && chance(GAME.hireChance)) {
    q.push({ type: "hire", cost: pick(GAME.hireCosts) });
    state.cooldown = GAME.hireCooldown;
  }

  // The working day itself: the weather report.
  q.push({ type: "weather" });
  return q;
}

function current() {
  return state.queue[state.qi];
}

// Advance to the next screen, rolling over into the next day / season end.
function next() {
  state.qi += 1;
  if (state.qi >= state.queue.length) {
    state.cooldown -= 1;
    state.day += 1;
    if (state.day > 7) {
      state.day = 1;
      state.week += 1;
    }
    if (state.week > GAME.weeks) {
      state.queue = [{ type: "end" }];
    } else {
      state.queue = buildDay();
    }
    state.qi = 0;
  }
  save();
  render();
}

/* ----------------------------------------------------------------- weather */

// Generate the day's weather for all three locations and stash it on the
// current screen so it survives a refresh.
function rollWeather() {
  const screen = current();
  const friday = dayName() === "Friday";
  const locations = {};

  for (const place of ["woods", "forest", "mountain"]) {
    let outcome;
    if (friday) {
      outcome = GAME.fridayWeather[place];
    } else {
      const roll = randInt(1, 100);
      outcome = GAME.weatherOdds[place].find((row) => roll <= row.upTo);
    }

    // Mark `bad` distinct dice faces (1..6) as ruining the day here.
    const badFaces = [];
    if (!outcome.blocked) {
      const n = resolveCount(outcome.bad);
      while (badFaces.length < n) {
        const face = randInt(1, GAME.diceFaces);
        if (!badFaces.includes(face)) badFaces.push(face);
      }
    }

    locations[place] = {
      text: GAME.weather[place].text[outcome.kind],
      blocked: !!outcome.blocked,
      badFaces,
    };
  }

  screen.weather = locations;
  screen.roll = null; // the shared day's-end dice roll, once made
  save();
}

/* ----------------------------------------------------------------- screens */

const ICONS = {
  taxes: "tax.png",
  bills: "bills.jpg",
  hire: "elves2.png",
  dayoff: "dayoff.png",
  strike: "strike.png",
  disco: "discoball.png",
  tired: "tired.png",
  lottery: "lotton.png",
};

// Standard vertical screen: title bar, optional subtitle, body, footer.
function shell({ title, plain, icon, subtitle, body, footerLeft, footerRight }) {
  const sideIcon = icon
    ? `<div class="icon-box" style="background-image:url('${IMG}${icon}')"></div>`
    : `<div class="icon-box"></div>`;
  return `
    <div class="screen">
      <div class="title-bar">
        ${sideIcon}
        <div class="${plain ? "title-plain" : "title"}">${title}</div>
        ${sideIcon}
      </div>
      ${subtitle ? `<div class="subtitle">${subtitle}</div>` : ""}
      <div class="body">${body}</div>
      <div class="footer">
        <div class="footer-left">${footerLeft || ""}</div>
        <div class="footer-right">${footerRight || ""}</div>
      </div>
    </div>`;
}

const nextBtn = `<a href="#" data-action="next"><img src="${IMG}next.gif" alt="Next"></a>`;
const rollBtn = (img = "dice.gif", action = "roll") =>
  `<a href="#" data-action="${action}"><img src="${IMG}${img}" alt="Roll"></a>`;
const dieImg = (n) => `<img src="${IMG}${n}.gif" alt="Rolled ${n}">`;

// A simple click-through information page.
function infoScreen(type, title, body) {
  return shell({ title, icon: ICONS[type], body, footerRight: nextBtn });
}

function renderTaxes() {
  const s = current();
  let result = "";
  if (s.roll) {
    const owe =
      s.roll === 1 ? "pay <b>half</b> your bank balance" :
      s.roll === 4 || s.roll === 5 ? "pay <b>a quarter</b> of your bank balance" :
      "<b>pay nothing</b> this time";
    result = `<br><br>You rolled a ${s.roll} — ${owe}.`;
  }
  return shell({
    title: "Taxes",
    icon: ICONS.taxes,
    body:
      "It's time to pay your taxes.<br>" +
      "Roll a 1 to pay half your bank balance.<br>" +
      "Roll a 4 or 5 to pay a quarter.<br>" +
      "Any other roll and you pay nothing." + result,
    footerLeft: s.roll ? dieImg(s.roll) : rollBtn(),
    footerRight: s.roll ? nextBtn : "",
  });
}

function renderWeather() {
  const s = current();
  if (!s.weather) rollWeather();
  const rolled = s.roll != null;

  const rows = ["woods", "forest", "mountain"].map((place) => {
    const w = s.weather[place];
    let status = "";
    if (rolled) {
      const bad = w.blocked || w.badFaces.includes(s.roll);
      status = `<img src="${IMG}${bad ? "bad" : "good"}.gif" alt="${bad ? "Bad" : "Good"}">`;
    }
    const dice = [1, 2, 3, 4, 5, 6]
      .map((n) => `<div class="die">${w.badFaces.includes(n) ? dieImg(n) : ""}</div>`)
      .join("");
    return `
      <div class="location-row">
        <div class="loc-photo loc-${place}">${status}</div>
        <div class="loc-text"><b>${capitalise(GAME.weather[place].name)}</b><br>${w.text}</div>
        <div class="dice-grid ${w.blocked ? "blocked" : ""}">${dice}</div>
      </div>`;
  });

  return shell({
    title: dayName(),
    subtitle: "WEATHER REPORT",
    body: `<div class="locations">${rows.join("")}</div>`,
    footerLeft: rolled ? dieImg(s.roll) : rollBtn(),
    footerRight: rolled ? nextBtn : "",
  });
}

function renderLottery() {
  const s = current();
  const cfg = GAME.lottery[s.draw];
  if (!s.numbers) {
    s.numbers = [];
    save();
  }
  const done = s.numbers.length === 5;

  const payouts = cfg.payouts
    .map((p, i) => `${i + 2} matches &pound;${p.toLocaleString()}`)
    .join("<br>");

  const cells = [0, 1, 2, 3, 4]
    .map((i) => {
      const labels = ["First", "Second", "Third", "Fourth", "Fifth"];
      return `<div class="lotto-cell">
        <div class="lotto-label">${labels[i]} Number</div>
        <div class="lotto-num">${s.numbers[i] != null ? s.numbers[i] : ""}</div>
      </div>`;
    })
    .join("");

  return shell({
    title: "Elf Lottery Draw",
    icon: ICONS.lottery,
    body: `
      <div class="lotto-info">
        <div class="lotto-rules">
          Pick five numbers — you can pick the same number more than once and
          the order matters. A number counts as a match if it is the same value
          in the same position.<br><br>
          Choose numbers between 1 and ${cfg.max} for today's draw.
        </div>
        <div class="lotto-payouts"><u><b>PAYOUTS</b></u><br>${payouts}</div>
      </div>
      <div class="lotto-draw-name">${cfg.label}</div>
      <div class="lotto-row">${cells}</div>`,
    footerLeft: done ? "" : rollBtn(cfg.diceImg, "lotto-roll"),
    footerRight: done ? nextBtn : "",
  });
}

function renderEnd() {
  return shell({
    title: "End of the season",
    plain: true,
    body: "That's the end of the season. Tot up your bank balance — the team with the most money wins!",
    footerRight: `<a href="#" data-action="restart"><img src="${IMG}next.gif" alt="Play again"></a>`,
  });
}

function capitalise(str) {
  return str.charAt(0).toUpperCase() + str.slice(1);
}

/* ------------------------------------------------------------- dispatching */

function render() {
  const app = document.getElementById("app");
  const s = current();
  let html;

  switch (s.type) {
    case "taxes": html = renderTaxes(); break;
    case "bills": html = infoScreen("bills", "Bills",
      "It's time to pay your bills.<br>Pay &pound;25 per elf for heating, electricity and water."); break;
    case "hire": html = infoScreen("hire", "Elf Needed?",
      `A large group of elves arrive in town looking for work.<br>Hire as many as you like.<br>Each elf costs &pound;${s.cost}.`); break;
    case "dayoff": html = infoScreen("dayoff", "Day Off",
      "If you wish you can give your elves the day off today.<br>Refuse and they may go on strike later in the week."); break;
    case "strike": html = infoScreen("strike", "Strike",
      "You didn't give your elves the day off, so they strike due to poor working conditions! They bring back no trees today."); break;
    case "disco": html = infoScreen("disco", "Elf Disco",
      `We all know how elves love to boogie to their favourite Christmas tunes.<br>Every elf you send to the disco brings back <b>two</b> trees today (unless the snow stops them).<br><br>Cost per elf &pound;${s.cost}.`); break;
    case "tired": html = infoScreen("tired", "Partied Out",
      "Any of your elves that went to the disco last night are too tired to work today."); break;
    case "weather": html = renderWeather(); break;
    case "lottery": html = renderLottery(); break;
    case "end": html = renderEnd(); break;
    default: html = `<div class="screen"><div class="body">Unknown screen.</div></div>`;
  }

  app.innerHTML = html;
  wire();
}

// Attach handlers to whatever action links the current screen rendered.
function wire() {
  document.querySelectorAll("[data-action]").forEach((el) => {
    el.addEventListener("click", (e) => {
      e.preventDefault();
      handle(el.dataset.action);
    });
  });
}

function handle(action) {
  const s = current();
  switch (action) {
    case "next":
      next();
      break;
    case "roll": // taxes / weather single die
      s.roll = randInt(1, GAME.diceFaces);
      save();
      render();
      break;
    case "lotto-roll": {
      const cfg = GAME.lottery[s.draw];
      s.numbers.push(randInt(1, cfg.max));
      save();
      render();
      break;
    }
    case "restart":
      newGame();
      render();
      break;
  }
}

/* ------------------------------------------------------------------ launch */

document.addEventListener("DOMContentLoaded", () => {
  state = load();
  // Start a fresh season if there's no save, an old/corrupt one, or ?new.
  if (!state || !state.queue || new URLSearchParams(location.search).has("new")) {
    newGame();
  }
  render();
});
