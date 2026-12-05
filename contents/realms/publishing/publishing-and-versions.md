# Publishing and versions

Nothing you build or script reaches players until you **publish**. Publishing turns the draft into a numbered **version** that players play.

```
 Studio copy  ──save──▶  draft  ──publish──▶  version 3  ──▶  players' copies
 (you build)            (portal)              (frozen)
```

## Before you publish

- [ ] There's a `[spawn]` sign (builds) or a spawn point (normal worlds), and the Studio copy is saved (the boss bar is pink).
- [ ] The scripts have no errors.
- [ ] No checkpoint, teleporter or spawner problems are shown on **World settings**.
- [ ] You've tested it in the Studio copy.
- [ ] The summary, description and icon are filled in.

## Publishing

Admins and the Owner publish on the **Realm** tab:

1. Optionally write **What's new**.
2. Optionally tick **Prioritize it** (see [Listing and prioritizing](listing-and-prioritizing)).
3. Optionally tick **Restart its copies now**, so players already in it move onto the new version straight away (see [Restarting and closing copies](#restarting-and-closing-copies)).
4. Press **Publish**.

The latest draft becomes a new **version** (1, 2, 3...). New players get it straight away.

### What a version keeps

- The build (or, for a normal world, its three worlds and spawn point).
- The scripts.
- Checkpoints, courses, teleporters and spawners.
- [World settings](../studio-page/world-settings).

Marker signs are taken out of the copy players play (see [Marker signs](../building/marker-signs)).

### How often

A realm can be published once every **5 minutes** by default, since each publish means new copies for new players.

### What players in the realm see

- Players already in a copy of the old version carry on. Old copies take nobody new and are put away once they're empty.
- If a publish changes **only the scripts**, running copies take the new scripts at once, with nobody moved.
- To move everyone onto the new version now, tick **Restart its copies now** when publishing, or restart them afterwards (below).

## Restarting and closing copies

Admins and the Owner can restart or close every loaded copy of the realm at once, with **Restart all instances** and **Close all instances**. They're folded away under **Instances** at the top of every tab of its Studio page, which shows how many copies are loaded and how many players are in them (open it to see the buttons). This includes the Studio copy.

| Button | What happens |
| --- | --- |
| **Restart all instances** | Players are warned, sent to the Realms spawn, and taken back 2 seconds later into a fresh copy: the live version, or for the Studio copy the latest draft. Anyone who picks another realm meanwhile isn't taken back. |
| **Close all instances** | Players are warned and sent to the Realms spawn. Nobody is taken back. They can come back with `/explore` like always. |

What players see:

1. A chat message and a title: the realm is being updated (or closing) in 10 seconds.
2. A count from **5** to **1**.
3. They're sent to the spawn, and the copy is put away.

Good to know:

- Nobody new joins a copy while it counts down.
- A Studio copy with unsaved changes is saved before it's put away.
- Script variables start again in the fresh copy, except [saved ones](../scripting/variables-and-functions#saved-variables-persistentdataservice): players' saved values are saved as they're sent out, and loaded again as they come back.
- You can restart or close once a minute. With no copies loaded, there's nothing to restart.
- Use it after publishing a fix, or to clear out a copy that went wrong.

### When publishing is refused

- The scripts have errors.
- Checkpoints, teleporters or spawners have problems (they're listed on **World settings**).
- It was published less than 5 minutes ago.

## The first publish

Your realm becomes **unlisted**: anyone can play it with `/explore <slug>` or from its page at `/realms/<slug>`, but it isn't in the `/explore` menu. See [Listing and prioritizing](listing-and-prioritizing).

## Going back to an older version

Every version is listed on the **Realm** tab. **Make this live** on an older one publishes it again under a new number, with its scripts and settings. This is never held up by the 5-minute wait.

Going back doesn't change your draft. To bring an old build back into the Studio copy, use **Go back to this save** on the **Upload a world** tab (see [Builds and uploads](../building/builds-and-uploads#going-back)).

## Suspended realms

Staff can suspend a realm that breaks the rules. You see their reason on the realm's page. It can't be played or published until the suspension is lifted, and comes back unlisted.
