# Spawners

A **spawner** is a spot where mobs appear, every so often or when a script says so.

## Placing one

In the Studio copy, put up a sign:

| Line 1 | Line 2 | Line 3 |
| --- | --- | --- |
| `[spawner]` | a name, like `gate` | a mob, like `zombie` (optional) |

Save. The spawner is listed on the **World settings** tab under **Spawners**.

## Settings

Builders and up (and developers) set:

| Setting | Does |
| --- | --- |
| **Mob** | Which mob (see the list below). |
| **Name** | Text over its head. |
| **Health** | In half-hearts. 0 is the mob's own. |
| **Damage** | In half-hearts. 0 is the mob's own. |
| **Speed** | Times its usual, 0.1 to 4. |
| **Armour** | Its armour. |
| **Baby** | A baby version, where there is one. |
| **Holds** | An item in its hand. |
| **Mobs each time** | How many appear at once. |
| **Most alive at once** | Up to 30. |
| **Spawn every** | Seconds between spawns while players are in the copy. 0: only when a script says so. |

## Mobs you can use

Zombie, husk, drowned, zombie villager, skeleton, stray, bogged, wither skeleton, spider, cave spider, creeper, slime, magma cube, blaze, enderman, endermite, silverfish, piglin, piglin brute, zombified piglin, hoglin, zoglin, pillager, vindicator, evoker, witch, ravager, guardian, phantom, vex, breeze, iron golem, snow golem, wolf, polar bear, cow, pig, sheep, chicken, rabbit, horse, donkey, llama, goat, fox, cat, ocelot, bee, frog, camel, armadillo, villager, mooshroom, turtle, panda, parrot.

No bosses.

## How realm mobs behave

- They **drop nothing**.
- Their hits hurt players. A hit that would kill sends the player back to their checkpoint, like a fall.
- A killed mob is taken away instead of dying, so network XP, quests and stats never count realm mobs. Scripts can (`on kill`).
- They only appear where players are.
- A copy has up to **150** script and spawner mobs at once.

## Limits

- Up to **30** spawners a realm, each with its own name.
- Publishing is refused while two signs share a name or a sign has none.

## When changes reach players

The Studio copy takes settings (and new signs, once saved) at once. Players get them with the next publish.

## Scripts

```
player kills = 0

on enter region "arena":
  spawn 3 from spawner "gate"

on kill from spawner "gate":
  player.kills += 1
```

See [Statements](../scripting/statements) and [Triggers](../scripting/triggers).
