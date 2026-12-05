# FAQ

## Building

**My changes aren't in the published realm.**
Players only get what's in a published version. Save (`/realm save`, or wait for the boss bar to turn pink), then publish on the **Realm** tab.

**The boss bar is red: "Behind the draft".**
Someone uploaded a `.schem` or went back to an older save on the portal while you were building. Your copy can't save over that. Type `/realm leave`, then `/studio` again to get the new draft.

**I can't build past a certain point.**
That's the realm's border, set by its [level](../studio-page/upgrades) (or a normal world's [size](../building/normal-worlds#size)). Upgrade or expand it on the **Upgrade** tab.

**My `.schem` upload was refused.**
It's wider or has more blocks than the realm's level allows. Upgrade the realm, or make the build smaller.

**How big is my realm?**
The **Upload a world** and **Upgrade** tabs show it at the top, for the draft and the published version, against what the realm's level allows. See [How big your realm is](../studio-page/upgrades#how-big-your-realm-is).

**Can I teleport a friend into my realm?**
No. `/tp`, `/tpa` and following don't work into realms. Friends in the studio use `/studio`; players use `/explore` once it's published.

## Playing

**Players wait on a "Building..." bar before my realm opens.**
The first player to pick a realm gets a fresh copy, built a little at a time so the server never lags, with a **Building (realm)... 42%** boss bar. Anyone who picks it meanwhile joins the same copy. Bigger realms take longer, so keep an eye on [how big yours is](../studio-page/upgrades#how-big-your-realm-is).

**Players can't break blocks.**
In a build, nobody but the studio changes blocks, in any gamemode. Use a [normal world](../building/normal-worlds) if players should mine and build.

**Players arrive in the wrong place.**
Put a `[spawn]` sign where they should arrive (builds), or use `/setrealmspawnpoint` in the overworld of the Studio copy (normal worlds). Then publish.

**A player's time isn't on the leaderboard.**
Runs where they flew aren't ranked, and Studio copy runs are only tests.

## Scripts

**My script works in the editor but nothing happens.**
Check **Errors while running** on the Scripts page. Also check that the checkpoint, region or spawner names in quotes match your signs.

**"This handler ran too long".**
A loop did too much without a `wait`. Add `wait 1 tick` inside it. See [Limits](../scripting/limits).

**Players don't have my new scripts.**
Publish. A publish that only changes scripts reaches players already in the realm too.

**Do variables save between visits?**
Only ones declared under `PersistentDataService:`, which are kept for each player for good. Every other `player`, `session` and `realm` variable lasts for one visit to one copy. See [Saved variables](../scripting/variables-and-functions#saved-variables-persistentdataservice).

## Products

**I pressed Buy on my own realm's product and wasn't charged.**
That's a test purchase. Nobody in the studio (or a developer of the realm) pays for its products; `on purchase` still runs, with `product.price` as 0. See [Products and sales](../studio-page/products#testing).

**`prompt purchase` doesn't open the menu.**
Check these:
- The key in `prompt purchase player "50_shards"` must match a product on the **Products** tab exactly. If it doesn't, the player is told "(realm) doesn't sell that right now" and no menu opens. A product that's switched off counts as missing too.
- A gamepass the player already owns isn't offered again.
- Look under **Errors while running** on the **Scripts** page. A message saying RealmsRuntime doesn't know "purchase" means the Realms server runs an old RealmsRuntime. Its console shows `RealmsRuntime 1.5.0 is running` (or newer) when it's up to date.

**When do I get the coins from a sale?**
48 hours after it, less a 10% network fee. They go to the realm's Owner.

## Publishing

**I can't publish.**
Check for script errors, problems listed on **World settings** (checkpoints, teleporters, spawners), and whether it was published in the last 5 minutes. Only Admins and the Owner publish.

**Players are still on the old version after I published.**
Players already in a copy keep the version they're on until they leave. Tick **Restart its copies now** when publishing, or open **Instances** at the top of the realm's Studio page and press **Restart all instances**. See [Restarting and closing copies](../publishing/publishing-and-versions#restarting-and-closing-copies).

**Do script variables survive a restart?**
Only saved ones. Variables under `PersistentDataService:` are kept for each player for good; every other variable starts again in each copy. See [Saved variables](../scripting/variables-and-functions#saved-variables-persistentdataservice).

**How do I keep players' coins (or levels) between visits?**
Declare them under `PersistentDataService:`. See [Saved variables](../scripting/variables-and-functions#saved-variables-persistentdataservice).

**How do I let players keep their items between visits?**
Turn on **Players' items kept between visits** on the **World settings** tab, under [Game rules](../studio-page/world-settings#game-rules), then publish.

**How do I turn on mobs, fire or fall damage?**
On the **World settings** tab, under [Game rules](../studio-page/world-settings#game-rules).

**My realm isn't in `/explore`.**
After the first publish it's **unlisted**. Set it to **listed** on the **Realm** tab.
