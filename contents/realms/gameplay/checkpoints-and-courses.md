# Checkpoints and courses

A **checkpoint** saves a player's place. A **course** is a route of checkpoints from a `[start]` to a `[finish]`, optionally timed with a leaderboard.

## Placing them

Put up signs in the Studio copy. The next save turns them into checkpoints.

| Line 1 | Line 2 | Line 3 | Line 4 |
| --- | --- | --- | --- |
| `[start]` | | course | |
| `[cp] 7` | `7 lava-bridge` (optional) | course | `opt` (optional) |
| `[finish]` | | course | |

- **Number and key.** `[cp] 7` is checkpoint 7, with the key `cp-7`. Give it your own key on line 1 (`[cp] 7 lava-bridge`) or line 2 (`7 lava-bridge`). Players' progress is saved under the key, so it survives moving the sign.
- **Course.** Line 3 names the course. Empty means `main`. A realm can have up to **20 courses**, like a tower and a parkour.
- **Optional.** `opt` on line 4 makes the checkpoint optional: it saves your place but isn't needed to go on.
- **Where players respawn.** Standing where the sign was, facing the way it faces.
- Up to **500 checkpoints** a realm.

## Course settings

On the **World settings** tab, under **Checkpoints**, each course has:

| Setting | Does |
| --- | --- |
| **Name** | Shown to players. |
| **Timed** | Runs are timed and there's a leaderboard. |
| **In order** | Players must reach every required checkpoint before the next. |
| **Respawn at** | Their checkpoint, the course's start, or the realm's spawn. |
| **Forget progress** | Never, every time they leave, or after some hours away. |
| **On a new version** | Carry on, or start again. |

Each checkpoint can have a **name**, and **heal** or **clear effects** when reached.

## What players experience

- Walking onto a checkpoint saves their place. In a published realm it's saved on the portal, so they carry on next visit, even in a later version. If a checkpoint was taken out, they go to the nearest earlier one.
- **Lava, fire, the void, drowning or a fall** that would kill sends them back to their checkpoint at once, with no death screen. Nothing else hurts in a build, unless you turn on PvP or add mobs.
- On a **timed** course, stepping on `[start]` starts the clock (shown on the action bar, timed by the server so lag doesn't change it) and `[finish]` stops it.
- The fastest ranked time of each player is on the realm's page, under **Fastest: <course>**.
- **Flying** makes a run unranked. Runs in the Studio copy are only tests.
- A new version that changes a course's route (checkpoints added, removed or renumbered) starts a fresh leaderboard.

Players' commands:

| Command | Does |
| --- | --- |
| `/realm checkpoint` | Back to their checkpoint (counts as a death). |
| `/realm restart [course]` | Start a course again, forgetting their place on it (not their best time). Asks to `confirm`. |

## Before you can publish

Publishing is refused while:

- two signs share a key;
- a course has two starts or two finishes;
- a checkpoint's sign is gone. Put it back, or **Remove it** (Admins and the Owner) if it's meant to go.

## When changes reach players

Course and checkpoint settings reach players with the next [publish](../publishing/publishing-and-versions).

## Scripts

Scripts can react to checkpoints and runs:

```
on checkpoint in "main":
  send player "&aCheckpoint {checkpoint.number}!"

on course finish "main":
  send everyone "&a{player.name} finished in {time_text(run.time)}!"
```

See [Triggers](../scripting/triggers).
