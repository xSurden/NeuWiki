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

To keep a player's values for good (coins, unlocked levels, a best time), declare them under `PersistentDataService:` at the top of any file:

```
PersistentDataService:
  player coins = 0
  player best_time = 0
```

They're used like any other player variable, but players start with their saved value instead of the default, in every copy and every version. See [Persistent data](persistent-data) for how it works, testing, resetting, limits and examples.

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
