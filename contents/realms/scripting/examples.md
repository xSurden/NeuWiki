# Examples

Copy these into a script file and change them to fit your realm. Names in quotes (checkpoints, courses, regions, spawners) must exist in your build.

## Welcome message

```
on join:
  send player "&dWelcome to {player.name}'s favourite realm!"
  title player "&6Lava Run" "&7Reach the top"
  play sound player "levelup"
```

## Coins for checkpoints, and a finish announcement

```
player coins = 0

on checkpoint in "main":
  player.coins += bonus(checkpoint.number)
  show action bar player "&e+{bonus(checkpoint.number)} coins &7({player.coins} total)"

on course finish "main":
  send everyone "&a{player.name} finished in {time_text(run.time)} with {run.deaths} deaths!"
  play sound everyone "success"

function bonus(n):
  if n > 10:
    return 5
  return 1
```

## Death tips

```
session deaths = 0

on death:
  session.deaths += 1
  if session.deaths % 10 == 0:
    send player "&7Tip: jump earlier on the moving blocks."
```

## A survival start (normal worlds)

```
on join:
  set gamemode of player to survival
  give player STONE_SWORD 1
  give player BREAD 8
  send player "&aSurvive as long as you can!"
```

## A magic wand

```
on join:
  give player BLAZE_ROD 1

on use "BLAZE_ROD":
  teleport player to checkpoint
  play sound player "teleport"
```

## A trap floor

```
on enter region "trap":
  send player "&cThe floor is falling!"
  wait 2 seconds
  set block 5 3 5 to AIR
  set block 6 3 5 to AIR
  wait 5 seconds
  set block 5 3 5 to STONE
  set block 6 3 5 to STONE
```

## Waves of mobs

```
realm wave = 0
player kills = 0

on enter region "arena":
  if realm.wave == 0:
    start_wave()

on kill from spawner "arena":
  player.kills += 1
  show action bar player "&c{player.kills} kills"

every 30 seconds:
  if realm.wave > 0:
    start_wave()

function start_wave():
  realm.wave += 1
  send everyone "&cWave {realm.wave}!"
  repeat realm.wave:
    spawn from spawner "arena"
```

`spawn 3 from spawner "arena"` takes a number written out; to spawn a number from a variable, use `repeat` as above.

## A round timer

```
realm round = 1

every 60 seconds:
  realm.round += 1
  for each p in players:
    title p "&eRound {realm.round}" ""
    heal p
```

## A random reward

```
on course finish "main":
  roll = random(1, 10)
  if roll == 10:
    give player DIAMOND 3
    send player "&bLucky! 3 diamonds."
  else:
    give player GOLD_INGOT 1
```
