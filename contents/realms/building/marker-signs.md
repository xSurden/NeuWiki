# Marker signs

Signs with special first lines tell your realm where things are. Place them in the Studio copy; they're read when it's saved.

**Players never see marker signs.** They're taken out of the copy players play. Checkpoint signs that stand on a block become a pressure plate (a heavy one for `[finish]`), and teleporter pads become a stone pressure plate.

Marker signs work in **builds** only, not in [normal worlds](normal-worlds).

## Quick reference

| Line 1 | Line 2 | Line 3 | Line 4 | Makes |
| --- | --- | --- | --- | --- |
| `[spawn]` | | | | Where players arrive. |
| `[region]` | name | | | One corner of a region. Put a second `[region]` sign with the same name at the opposite corner. |
| `[start]` | | course | | The start of a course (and its timer, if timed). |
| `[cp] 7` | key (optional) | course | `opt` (optional) | Checkpoint 7. |
| `[finish]` | | course | | The end of a course. |
| `RTP-ABCDE` (on any line) | | | | A teleporter. |
| `[dest] RTP-ABCDE` | | | | Where that teleporter takes players. |
| `[spawner]` | name | mob (optional) | | A mob spawner. |

Text is matched without colours or capitals: `&c[Region]` works like `[region]`.

## Spawn

`[spawn]` is where players arrive: where the sign was. Without one, they arrive on top of the middle of the build. Use one `[spawn]` sign per realm.

## Regions

Two `[region]` signs with the same name on line 2 mark opposite corners of a box. Scripts use regions with `on enter region "lava":`, `on leave region "lava":` and `teleport player to region "lava"`. See [Triggers](../scripting/triggers).

## Checkpoints, teleporters and spawners

Each has its own page:

- [Checkpoints and courses](../gameplay/checkpoints-and-courses)
- [Teleporters](../gameplay/teleporters)
- [Spawners](../gameplay/spawners)
