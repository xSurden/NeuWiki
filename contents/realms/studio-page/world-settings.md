# World settings

How your realm's world behaves for players, and its [game rules](#game-rules). Admins and the Owner change these on the **World settings** tab.

| Setting | Options | Default |
| --- | --- | --- |
| **Time of day** | Sunrise, Day, Sunset, Night, or Goes round (day and night). The clock stands still unless it goes round. | Day |
| **Weather** | Clear, Rain, Thunderstorm. It stays like this. | Clear |
| **PvP** | Off or On. A player who would die goes back to their checkpoint (or the spawn), like after a fall. | Off |
| **Hunger** | Off (food never goes down) or On. | Off |
| **Gamemode players come in with** | Adventure, Survival, Creative or Spectator. | Adventure |
| **Players in each copy** | How many players fit in one copy. More players start a new copy. The most depends on the realm's [level](upgrades). | |
| **Party joining** | Whether a party joins the same copy together. | |

A new [normal world](../building/normal-worlds) starts with **Survival**, hunger **On** and the time **going round**.

## Game rules

Under the settings are the realm's **game rules**, like Minecraft's own, for its copies only.

| Game rule | Options | Default |
| --- | --- | --- |
| **Mobs spawning on their own** | As the world type, On, Off. Monsters and animals appearing naturally. Spawners and scripts make mobs either way. | As the world type: off in builds, on in normal worlds |
| **Difficulty** | Normal, Easy, Hard, Peaceful. Peaceful removes every hostile mob, including spawners' and scripts'. | Normal |
| **Mobs breaking blocks** | As the world type, On, Off. Creepers blowing up blocks, endermen picking them up. | As the world type: off in builds, on in normal worlds |
| **Fire spreading** | Off, On. | Off |
| **Keep items on death** | On, Off. Off: players drop what they carry when they die (normal worlds). | On |
| **Health coming back on its own** | On, Off. Off: players only heal with food, potions or `heal player`. | On |
| **Fall damage** | On, Off. Off: falls never hurt, so a fall never sends a player back to their checkpoint. | On |
| **Players' items kept between visits** | Off, On. On: what a player carries when they leave (another realm, the hub, or logging off) is given back the next time they come in, in any copy. The Studio copy keeps its own. Off: everyone starts with nothing each visit. | Off |
| **Blocks dropping items when broken** | On, Off. Off: mining gives nothing (normal worlds). | On |

Good to know:

- In a **build**, mobs that spawn on their own hurt players like a spawner's mobs: a hit that would kill sends the player back to their checkpoint (or the spawn).
- Mobs breaking blocks only ever changes a copy players are playing. Copies are thrown away, so your realm never changes. In the Studio copy, mobs breaking blocks are saved with the draft like your own changes, so leave it **Off** while you build if you don't want that.
- **Players' items kept between visits** saves the inventory and armour when the player leaves and every 2 minutes. Their items are cleared with **Reset players' saved data** on the Scripts page (and the Studio copy's with **Clear the Studio copy's test data**). Turning it on doesn't bring back items from earlier visits: saving starts then.
- Mobs drop nothing and give no network XP or quest progress, whatever the rules.

## When changes take effect

- **The Studio copy** gets them straight away.
- **Players** get them with the next [publish](../publishing/publishing-and-versions). Each version keeps the settings it was published with.

## The gamemode

Players are put in this gamemode as they come into a published copy. Scripts can change it afterwards, for example in `on join:`:

```
on join:
  set gamemode of player to survival
```

Whatever the gamemode, players never break or place the blocks of a **build**. In a **normal world** they can. In the Studio copy you're always in creative.

## Below the settings

The same tab has **Checkpoints**, **Teleporters** and **Spawners**:

- [Checkpoints and courses](../gameplay/checkpoints-and-courses)
- [Teleporters](../gameplay/teleporters)
- [Spawners](../gameplay/spawners)
