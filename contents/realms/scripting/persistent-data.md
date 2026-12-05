# Persistent data

Normal variables start again every time a player comes into your realm. **Persistent data** keeps a player's values for good: their coins, the levels they unlocked, their best time, their rank in your game. Next visit, in any copy, after a restart or a new version, it's all still there.

You get it with `PersistentDataService`.

## Saving a variable

Put `PersistentDataService:` on a line of its own at the top of any script file, and declare the player variables to save under it, indented:

```
PersistentDataService:
  player coins = 0
  player best_time = 0
  player rank = "new"
  player finished = false
```

The value after `=` is the **default**: what a player starts with the first time.

Use them like any other player variable: `player.coins`, `p.coins`, `player.coins += 5`.

```
on checkpoint:
  player.coins += 5
  send player "You have {player.coins} coins."
```

Other variables can sit next to the block as normal. Only the ones under `PersistentDataService:` are saved.

```
PersistentDataService:
  player coins = 0

player streak = 0
realm round = 1
```

Here `coins` is kept for good, while `streak` and `round` start again every visit.

## What can be saved

| Kind | Example default |
| --- | --- |
| Number | `player coins = 0`, `player speed = 1.5` |
| Text | `player rank = "new"` |
| True or false | `player finished = false` |

- Only **player** variables. `session` and `realm` variables always start again.
- A saved variable keeps its kind: a number stays a number.
- Names are lower-case letters, numbers and `_`, starting with a letter or `_`, up to 32 characters.

## Saved compared with normal

| | `player coins = 0` | Under `PersistentDataService:` |
| --- | --- | --- |
| Starts at | The default, every visit | Their saved value, or the default the first time |
| Kept when they leave | No | Yes, for good |
| Kept between copies and restarts | No | Yes |
| Kept when you publish a new version | No | Yes |
| Shared with other realms | No | No |

## When it's loaded and saved

- A player's saved values are loaded **before** `on join:` runs, so `on join:` already sees them.
- They're saved when the player leaves the realm (going to another realm, the hub, or logging off), and **every 2 minutes** while they play.
- If the server stops suddenly, a player loses at most the last 2 minutes.
- Restarting or closing copies saves everyone's values as they're sent out, and loads them again as they come back.

## Testing in the Studio copy

The **Studio copy keeps its own test values**, apart from the published realm's. You can give yourself 1,000,000 coins while testing, and players' real data never changes.

To start your tests again, use **Clear the Studio copy's test data** (below).

## Changing your scripts later

Players' data is kept by **name**, so you can change your scripts safely:

| You... | Players... |
| --- | --- |
| **Add** a saved variable | Start it at its default. |
| **Change a default** | Who already has a value keeps it. New players get the new default. |
| **Rename** one | Start the new name at its default. The old value is kept, so renaming it back brings it back. |
| **Change its kind** (number to text) | Start at the new default. |
| **Remove** one | Keep their value, unused. Adding it back brings it back. |
| **Move it out** of `PersistentDataService:` | Start it at the default every visit. Moving it back brings their saved value back. |

## Resetting saved data

The **Scripts** page has a **Saved player data** section. It shows how many players have saved values, in the published realm and in the Studio copy. Admins and the Owner can:

| Button | What it does |
| --- | --- |
| **Clear the Studio copy's test data** | Everyone's test values start again. Players' real data isn't touched. |
| **Reset players' saved data** | Everyone in the published realm starts again from the defaults, and loses any [items kept between visits](../studio-page/world-settings#game-rules). **This can't be undone.** |

Players in a copy right now save their values again when they leave, so [restart the copies](../publishing/publishing-and-versions#restarting-and-closing-copies) first when you reset.

## Items between visits

Persistent data is for **values**. To let players keep their **items** (inventory and armour) between visits, turn on **Players' items kept between visits** under [Game rules](../studio-page/world-settings#game-rules) on the **World settings** tab. They're saved at the same times as persistent data, and reset with the same buttons.

## Limits

| Limit | Amount |
| --- | --- |
| Saved variables in a realm | 50 |
| Saved data for one player | 16 KB |
| Text in one saved variable | 2,000 characters |

Going over 50 saved variables is an error in the editor. A player whose values go over 16 KB isn't saved, so keep text short and save numbers where you can.

## Examples

### Coins that last

```
PersistentDataService:
  player coins = 0

on join:
  send player "&eWelcome back! You have {player.coins} coins."

on checkpoint:
  player.coins += 5
  show action bar player "&e+5 coins &7({player.coins} total)"
```

### A best time

```
PersistentDataService:
  player best_time = 0

on course finish "main":
  if player.best_time == 0 or run.time < player.best_time:
    player.best_time = run.time
    send player "&aNew best: {time_text(run.time)}!"
  else:
    send player "&7Your best is {time_text(player.best_time)}."
```

### Unlocking levels

```
PersistentDataService:
  player level = 1

on join:
  send player "&7You've unlocked up to level {player.level}."

on checkpoint "level-2-start":
  if player.level < 2:
    player.level = 2
    title player "&6Level 2 unlocked" "&7It's saved for next time"
```

### A first-visit bonus, only once ever

```
PersistentDataService:
  player coins = 0
  player visited = false

on join:
  if player.visited == false:
    player.visited = true
    player.coins += 100
    title player "&6Welcome!" "&7Here's 100 coins to start"
  else:
    send player "&7Welcome back, {player.name}."
```

## Errors in the editor

| Error | Fix |
| --- | --- |
| Under PersistentDataService: only player variables, like: player coins = 0 | Every line under the block must declare a `player` variable. |
| Only player variables are saved (for each player). | `session` and `realm` variables can't be saved. Make it a `player` variable. |
| Put the player variables to save under PersistentDataService:, indented | The block is empty. Indent at least one `player` variable under it. |
| Saved variables go under PersistentDataService: | `player coins = 0 (saved)` isn't how it's written. Move the line under `PersistentDataService:`. |

## Good to know

- Each realm has its own saved data. Another realm can't read or change yours.
- Saved data belongs to the realm, not a version: every version you publish sees the same values.
- `PersistentDataService:` can go at the top of any script file. Every saved variable in the realm counts towards the 50.

More: [Variables and functions](variables-and-functions), [Triggers](triggers), [Examples](examples).
