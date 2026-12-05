# Normal worlds

A **normal world** is a generated **overworld, Nether and End**, like a fresh survival world, instead of a pasted build. Pick the **Normal world** template when you make the realm.

## Size

Each dimension is a square of chunks centred on 0, 0, with a world border around it. Nothing past the border is ever generated.

| | Default |
| --- | --- |
| Starting size | 20 by 20 chunks (320 by 320 blocks) |
| Each expansion adds | 10 chunks |
| Price of an expansion | 5,000 coins |
| Largest | 60 by 60 chunks (960 by 960 blocks) |

Staff can change these numbers. Admins and the Owner **expand** the world on the **Upgrade** tab, under **World size**, with their own coins. An expansion is for good, and reaches every copy (published ones too): copies that are loaded grow straight away.

## Where players arrive

By default, at the highest block at 0, 0 in the overworld.

To choose the spot, an Admin or the Owner:

1. opens the Studio copy (`/studio`);
2. stands where players should arrive, in the **overworld**, inside the border;
3. types **`/setrealmspawnpoint`**.

The Studio copy uses it at once; players get it with the next publish. The direction you're facing is saved too.

## What players can do

A new normal world starts with:

- players coming in in **survival**;
- hunger **on**;
- the day **going round**.

Change any of these under [World settings](../studio-page/world-settings).

In a published copy, players can:

- **mine and build**. Their copy is thrown away when it's put away, so nothing they do changes your realm;
- fight mobs, which spawn naturally;
- take damage like in survival. PvP is only on if you turn it on;
- **die and keep their items**, coming back at the copy's spawn (or their bed in that copy);
- use **Nether and End portals**. They go to that copy's own Nether and End, never the server's.

End gateways don't work, because they'd lead past the border. Mobs and items don't go through portals.

## Building it

The Studio copy is all three dimensions. Build anywhere inside the border; go through portals to build in the Nether and End.

It's saved as a zip of all three worlds (up to **512 MB**). Until the first save, the worlds are generated from the realm's seed. **Go back to this save** works on these saves like on builds.

## What's different from a build

- No `.schem` uploads.
- No marker signs: checkpoints, teleporters, spawners and regions aren't read. Use [scripts](../scripting/overview) instead.
- Scripts use the world's own coordinates (in a build they count from the build's corner).
- There's no `[spawn]` sign. Use `/setrealmspawnpoint`.
