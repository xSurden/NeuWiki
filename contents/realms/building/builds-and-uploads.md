# Builds and uploads

A realm's map is a **build**. Every save is a new build:

- the template it started from;
- a `.schem` upload;
- a save from the Studio copy in game;
- **Go back to this save**.

The newest one is the **draft**. Publishing freezes the draft into a [version](../publishing/publishing-and-versions).

## Templates

| Template | Starts as |
| --- | --- |
| **Flat grass plate** | A flat grass platform. |
| **Empty** | One block to stand on, in the void. |
| **Normal world** | A generated world instead of a build. See [Normal worlds](normal-worlds). |

## Uploading a WorldEdit schematic

Built your map somewhere else? Save it with WorldEdit (`//copy`, then `//schem save <name>`) and upload the `.schem` on the **Upload a world** tab (Admins and the Owner).

- It **replaces the draft**. The old draft stays in the saved drafts list, so you can go back to it.
- It must fit the realm's [level](../studio-page/upgrades): wide and long enough, and not too many blocks. If it doesn't, it's refused with a note to upgrade.
- Marker signs in it work like ones placed in game.
- Anyone in the Studio copy at the time is told their copy is behind the draft, and should leave and open `/studio` again.

Normal worlds can't take a `.schem`.

## The Upload a world tab

- **How big the realm is**, for the draft and the published version, against its level. See [How big your realm is](../studio-page/upgrades#how-big-your-realm-is).
- The draft's **spawn** and its **regions**.
- A **3D model** of the draft to look around in.
- **Replace the draft with a WorldEdit schematic**.
- The **last 20 draft saves**, each with who saved it and when, and **Go back to this save**.

## Going back

**Go back to this save** makes an old save the draft again, as a new save. Nothing is lost: the save you went back from is still in the list.

To go back to what **players** have, use the realm's versions instead. See [Publishing and versions](../publishing/publishing-and-versions).
