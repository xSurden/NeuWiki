# Variables and functions

## Variables

Declare variables at the top of any file, with the value they start at:

| Declared as | Used as | Is |
| --- | --- | --- |
| `player coins = 0` | `player.coins`, `p.coins` | Each player's own, for their visit to this copy. |
| `session deaths = 0` | `session.deaths` | The same, for the player the trigger is about. |
| `realm round = 1` | `realm.round` | One for everyone in this copy. |

Change them with `=`, `+=` and `-=`:

```
player coins = 0

on checkpoint:
  player.coins += 5
```

- A variable keeps the kind of value it started with: a number variable can't be set to text.
- Any other name (`x = 5`) is a value for that run of the handler only.
- **Two copies of a realm are two rooms.** Realm variables are per copy, not shared between copies.
- Values are **not kept between visits**, unless you save them with `PersistentDataService` (below).

## Saved variables (PersistentDataService)

To keep a player's values for good (coins, unlocked levels, a best time), declare them under `PersistentDataService:` instead, at the top of any file:

```
PersistentDataService:
  player coins = 0
  player best_time = 0
  player rank = "new"

on checkpoint:
  player.coins += 5
  send player "You have {player.coins} coins."
```

They're used like any other player variable (`player.coins`, `p.coins`). The difference:

| | `player coins = 0` | Under `PersistentDataService:` |
| --- | --- | --- |
| Starts at | The default, every visit | Their saved value, or the default the first time |
| Kept when they leave | No | Yes, for good |
| Kept between copies and restarts | No | Yes |
| Kept when you publish a new version | No | Yes |

How it works:

- A player's saved values are loaded **before** `on join:` runs, so `on join:` already sees them.
- They're saved when the player leaves the realm, and every 2 minutes while they play.
- Each realm has its own saved data. Another realm can't read yours.
- The **Studio copy keeps its own test values**, apart from the published realm's. Testing never changes players' data.
- Only `player` variables can be saved. `session` and `realm` variables always start again.

Changing your scripts:

- **Rename** a saved variable and players start the new name at its default. The old value is kept, so renaming it back brings it back.
- **Change its kind** (a number to text) and players start at the new default.
- **Remove** one and its values are kept, unused.

Limits: up to 50 saved variables a realm, and 16 KB of saved data for each player. Text is up to 2,000 characters.

### Resetting saved data

The **Scripts** page has a **Saved player data** section. It shows how many players have saved values. Admins and the Owner can:

- **Clear the Studio copy's test data**: everyone's test values start again.
- **Reset players' saved data**: everyone in the published realm starts again from the defaults, and loses any [items kept between visits](../studio-page/world-settings#game-rules). This can't be undone. Players in a copy right now save theirs again when they leave, so [restart the copies](../publishing/publishing-and-versions#restarting-and-closing-copies) first.

## Built-in functions

| Function | Gives |
| --- | --- |
| `random(1, 6)` | A whole number from the first to the second. |
| `round(x)`, `floor(x)` | Rounded, rounded down. |
| `min(a, b)`, `max(a, b)` | The smaller, the bigger. |
| `abs(x)` | Without its minus. |
| `length("text")` | How many characters. |
| `lower("Text")`, `upper("text")` | Lower or upper case. |
| `text(5)` | A number as text. |
| `number("5")` | Text as a number. |
| `player_count()` | Players in this copy. |
| `time_text(61250)` | Milliseconds as a time: `1:01.25`. |
| `holding(player, "DIAMOND_SWORD")` | Whether the player holds that item. |
| `has_pass(player, "vip")` | Whether the player owns that [gamepass](../studio-page/products). |

## Your own functions

Write them in any file:

```
player coins = 0

function bonus(n):
  if n > 10:
    return 5
  return 1

on checkpoint:
  player.coins += bonus(checkpoint.number)
```

- A function has no `player` of its own: pass the player in.
- A function can't call itself, directly or through others.

## Limits

Up to **50 functions**, **200 handlers** and **100 variables** a realm.
