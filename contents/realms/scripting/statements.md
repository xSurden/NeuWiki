# Statements

What your scripts do. `WHO` is `player`, a name from `for each`, a function parameter holding a player, or `everyone` (everyone in this copy).

## Messages

| Statement | Does |
| --- | --- |
| `send WHO "text"` | A chat message. |
| `title WHO "big" "small"` | A title. The subtitle can be left out. |
| `show action bar WHO "text"` | Text over the hotbar for 2 seconds. |
| `play sound WHO "levelup"` | A sound. |

Sounds: `levelup`, `orb`, `pling`, `click`, `bass`, `anvil`, `enderdragon`, `teleport`, `villager_no`, `villager_yes`, `explode`, `bell`, `chime`, `success`, or any Minecraft sound key like `entity.player.levelup`.

## Players

| Statement | Does |
| --- | --- |
| `teleport WHO to 10 64 -3` | Somewhere in the realm. |
| `teleport WHO to spawn` | The realm's spawn. |
| `teleport WHO to checkpoint` | Their last checkpoint, like `/realm checkpoint`. |
| `teleport WHO to region "name"` | The middle of a region. |
| `give WHO DIAMOND 3` | Items, 1 to 64. Realm inventories are emptied when players leave. |
| `heal WHO` | Full health and food. |
| `set gamemode of WHO to survival` | `survival`, `creative`, `adventure` or `spectator`. `of` can be left out. |

**Coordinates** count from the build's corner in a build, and are the world's own in a [normal world](../building/normal-worlds).

**Gamemode.** Players come in with the realm's own gamemode ([World settings](../studio-page/world-settings)), so `on join:` is where to change it. The mode can be text or a variable (`set gamemode of player to player.mode`). A word that isn't a gamemode is an error in the editor; text that isn't one is an error when it runs. In the Studio copy you stay in creative and are told what players would get.

## Products

| Statement | Does |
| --- | --- |
| `prompt purchase WHO "vip"` | Offers a player one of the realm's products: a menu with its price and their balance. Nothing is charged unless they press **Buy**; then `on purchase` runs. A gamepass they own isn't offered. |

Make products on the **Products** tab first. See [Products and sales](../studio-page/products).

## World

| Statement | Does |
| --- | --- |
| `set block 0 0 0 to GOLD_BLOCK` | Changes a block. In the Studio copy it's saved with the draft like any other. |

## Mobs

| Statement | Does |
| --- | --- |
| `spawn from spawner "gate"` | Mobs from a [spawner](../gameplay/spawners), as its settings say, up to its **Most alive at once**. |
| `spawn 3 from spawner "gate"` | Three times. |
| `spawn ZOMBIE at player` | A mob at a player. |
| `spawn ZOMBIE at spawner "gate"` | At a spawner. |
| `spawn 3 ZOMBIE at 10 64 -3` | 1 to 20 mobs at a spot. |
| `clear mobs` | Removes the mobs spawners and scripts made in this copy. |
| `clear mobs from spawner "gate"` | Only that spawner's. |

Add `with` and any of these to a `spawn ... at`:

| Option | Example |
| --- | --- |
| `health` | `health 40` |
| `damage` | `damage 6` |
| `speed` | `speed 1.5` (times its usual) |
| `armor` | `armor 4` |
| `name` | `name "&cGuard"` |
| `baby` | `baby` |

```
spawn ZOMBIE at player with health 40 speed 1.5 name "Guard"
```

## Control

| Statement | Does |
| --- | --- |
| `if CONDITION:` ... `else if CONDITION:` ... `else:` | Runs the lines under it when the condition is true. |
| `repeat 5:` | Runs the lines under it that many times (up to 1,000). |
| `for each p in players:` | Runs the lines under it for every player in this copy, as `p`. |
| `wait 20 ticks` / `wait 2 seconds` | Waits before the next line (1 tick to 10 minutes). Other handlers carry on meanwhile. |
| `stop` | Ends the handler. |
| `return` / `return VALUE` | Leaves a function. |

```
on enter region "trap":
  send player "&cRun!"
  wait 2 seconds
  set block 5 3 5 to AIR
```
