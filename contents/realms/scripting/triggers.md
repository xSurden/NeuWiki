# Triggers

A **trigger** is a line starting with `on` or `every` and ending with `:`. The lines under it run when it happens.

## Players

| Trigger | When | Values |
| --- | --- | --- |
| `on join:` | A player comes into this copy. | `player` |
| `on leave:` | A player leaves (or logs off). Actions on them do nothing now; `everyone` and realm variables still work. | `player` |
| `on death:` | Lava, fire, the void or a fall sends a player back. | `player` |

## Checkpoints and courses

| Trigger | When | Values |
| --- | --- | --- |
| `on checkpoint:` | A player reaches any checkpoint. | `player`, `checkpoint.key`, `checkpoint.number`, `checkpoint.name`, `checkpoint.course` |
| `on checkpoint "lava-3":` | That checkpoint, by its key. | the same |
| `on checkpoint in "main":` | Any checkpoint on that course. | the same |
| `on course start "main":` | A player starts a timed run. | `player`, `course` |
| `on course finish "main":` | A player reaches the finish. | `player`, `course`, `run.time` (milliseconds), `run.deaths`, `run.ranked` |

## Regions

| Trigger | When | Values |
| --- | --- | --- |
| `on enter region "lava":` | A player walks into a region. | `player`, `region` |
| `on leave region "lava":` | A player walks out of it. | `player`, `region` |

Regions are made with two `[region]` signs. See [Marker signs](../building/marker-signs).

## Items

| Trigger | When | Values |
| --- | --- | --- |
| `on use:` | A player right-clicks while holding any item. | `player`, `item`, `item.name` |
| `on use "BLAZE_ROD":` | ...holding that item (its Minecraft name). | the same |

`item.name` is the name it was given with an anvil, without colours, or `""`.

Give players an item (`give player BLAZE_ROD 1`) and `on use "BLAZE_ROD":` makes it a button they carry.

## Buttons, levers and pressure plates

| Trigger | When | Values |
| --- | --- | --- |
| `on click:` | A player right-clicks any block: a button, lever, door, sign, chest... | `player`, `block`, `block.x`, `block.y`, `block.z` |
| `on click "BUTTON":` | ...a block of that kind (its Minecraft name). | the same |
| `on click at 3 1 5:` | ...that one block. | the same |
| `on step on "PRESSURE_PLATE":` | A player steps on a pressure plate or tripwire of that kind. `on step:` is any of them. | the same |
| `on step at 3 0 5:` | ...on that one block. | the same |

- `block` is the block's Minecraft name, like `STONE_BUTTON`. A kind matches that name or the end of one: `"BUTTON"` is every button, `"PRESSURE_PLATE"` every pressure plate, `"STONE_BUTTON"` only stone ones.
- `block.x`, `block.y` and `block.z` are counted from the build's corner, like `set block` and `teleport`. Put `send player "{block.x} {block.y} {block.z}"` under `on click:` and click a block to find the numbers for `on click at`.
- `on step` runs once as they step on. It runs again only after they step off.
- The block still does what it does. A button still presses and a door still opens.

```
on click at 12 2 4:
  send player "&aThe gate opens!"
  set block 12 3 6 to AIR

on step on "PRESSURE_PLATE":
  play sound player "pling"
```

## Mobs, villagers and armor stands

| Trigger | When | Values |
| --- | --- | --- |
| `on interact:` | A player right-clicks a mob, villager, armor stand, item frame or another player. | `player`, `mob.type`, `mob.name`, `mob.spawner` |
| `on interact "villager":` | ...one of that kind (`armor_stand`, `item_frame`, `player`...). | the same |
| `on interact named "Shopkeeper":` | ...one with that name over its head (colours and case don't matter). | the same |

For a player, `mob.type` is `"player"` and `mob.name` is their name. Spawn a mob with a name to make someone to talk to:

```
on join:
  spawn villager at 4 1 8 with name "Shopkeeper"

on interact named "Shopkeeper":
  prompt purchase player "vip"
```

## Killing mobs

| Trigger | When | Values |
| --- | --- | --- |
| `on kill:` | A player kills a mob a spawner or script made. | `player`, `mob.type`, `mob.spawner`, `mob.name` |
| `on kill "zombie":` | ...a mob of that kind. | the same |
| `on kill from spawner "gate":` | ...a mob from that spawner. | the same |

`mob.spawner` is `""` when a script spawned the mob somewhere else.

## Purchases

| Trigger | When | Values |
| --- | --- | --- |
| `on purchase:` | A player buys any of the realm's products. | `player`, `product.key`, `product.name`, `product.price` |
| `on purchase "vip":` | ...that product, by its key. | the same |

The coins are already taken when it runs: give players what they paid for here. `product.price` is 0 for a test purchase by your own studio. See [Products and sales](../studio-page/products).

## Timers

| Trigger | When |
| --- | --- |
| `every 20 ticks:` | Every 20 ticks (1 second). |
| `every 2 seconds:` | Every 2 seconds. |

From every 5 ticks to every hour. Timers only run while someone is in the copy. They have no `player`: use `for each p in players:`.

```
player coins = 0

every 60 seconds:
  for each p in players:
    p.coins += 1
```

## Names must exist

Checkpoint keys, course keys, region names and spawner names must be in the draft's build. If not, the editor says so, with a "did you mean".
