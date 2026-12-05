# The Studio copy

The **Studio copy** is where you build your realm in game. It's your realm's **draft**: what you build here is saved to the portal, and players get it when you [publish](../publishing/publishing-and-versions).

There's one Studio copy per realm, and everyone in the studio (and the realm's developers) builds in it together.

## Opening it

| Command | Does |
| --- | --- |
| `/studio` | Opens a menu of your realms. |
| `/studio <realm>` | Opens that realm's Studio copy straight away, by its slug (`/studio lava-run`). |

Both work on **any** Neutine server. If you're not on the Realms server, you're sent there and taken in when you arrive.

### The `/studio` menu

The menu lists every realm in your studios and every realm you're a developer on, most recently changed first. Each shows its studio, your role, whether it's published and whether it's a build or a normal world.

- **Left-click** a realm to open its Studio copy.
- **Right-click** a realm for its own menu:

  | Button | Does |
  | --- | --- |
  | **Open its Studio copy** | Takes you in to build. |
  | **Play it** | Plays the published version, like players do (only when it's published). |
  | **Edit its scripts** | A link in chat to its Scripts page (Scripters, Developers, Admins and the Owner). |
  | **Studio page and publishing** | A link in chat to its Realm tab. |
  | **World settings** | A link in chat to its World settings. |
  | **World and saved drafts** | A link in chat to its Upload a world tab. |
  | **Upgrade** | A link in chat to its Upgrade tab (Admins and the Owner). |

- **Make a new realm** (bottom left) sends a link to the Realms studio.

Click a link in chat to open it in your browser.

## Building

- You're in **creative**, whatever gamemode players get.
- You can only build inside the realm's border. Its width is set by the realm's [level](../studio-page/upgrades).
- Your inventory is emptied when you go in and when you leave. Nothing is carried between realms.
- Script changes you save on the portal run in the Studio copy at once.

## The Studio HUD

While you're in a Studio copy you see a **sidebar** and a **boss bar**.

The **sidebar** shows:

- the realm and your role;
- **Draft**: Saved, Unsaved changes, Saving... or Behind the draft;
- when it was last saved, and how often it autosaves;
- how many people are in the copy;
- for a normal world, its size in chunks;
- the commands: `/realm save`, `/studio`, `/setrealmspawnpoint` (normal worlds, Admins and the Owner) and `/realm leave`.

The **boss bar** shows the same draft state:

| Colour | Means |
| --- | --- |
| Pink | Everything is saved. |
| Yellow | Unsaved changes. The bar fills up until the next autosave. |
| Red | This copy is behind the draft and can't be saved (see below). |

Both go away when you leave the Studio copy.

## Saving

- **Autosave:** while blocks change, the Studio copy is saved as the draft every **5 minutes** (staff can change this), and once more when it's put away.
- **`/realm save`** saves now. Everyone in the copy is told when the portal has it. If the portal can't be reached, your changes stay in the copy and go with the next autosave.
- If nothing changed, `/realm save` says there's nothing to save.

Saving never lags the server: it reads a few chunks each tick.

### "Behind the draft"

If someone changes the draft on the portal while you're building (uploads a `.schem` or goes back to an older save), your copy can't save over it. The boss bar turns red and you're told. Leave with `/realm leave` and open `/studio` again to get the new draft.

## Leaving

- `/realm leave` takes you back to the Realms server's spawn.
- A Studio copy nobody is in is put away after **10 minutes** (it's saved first).
- If the server stops while there are unsaved changes, they're kept on disk and saved the next time the Studio copy opens.

## Tips

- Put a `[spawn]` sign where players should arrive (builds only). See [Marker signs](marker-signs).
- Test checkpoints and timed runs in the Studio copy: runs there are only tests and don't count on leaderboards.
- Use **Play it** in the `/studio` menu to check what players see after you publish.
