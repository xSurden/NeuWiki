# Teleporters

A **teleporter** takes players from one spot in your realm to another. It can stay shut until they've reached a checkpoint.

## Making one

1. On the **World settings** tab, under **Teleporters**, make a teleporter. You get its **code**, like `RTP-ABCDE`. (Builders and up, and developers.)
2. In the Studio copy, write the code on **any line** of a sign where the teleporter should stand.
3. Put up a sign with `[dest] RTP-ABCDE` where it takes players. They arrive facing the way that sign faces.
4. Save.

One code can stand in **several places**, all going to its one `[dest]`.

## How it looks

| Kind | Players |
| --- | --- |
| **Floating block** | Right-click it. `END_PORTAL_FRAME` unless you name another block. |
| **Mob standing still** | Right-click it. Pick from a short list of harmless mobs. |
| **Pad** | Step on it. It's a stone pressure plate where players play. |

Floating blocks and mobs have text over them: the teleporter's name, unless you give other text. They can't be hurt or moved, even in creative, and aren't saved with the Studio copy.

## Waiting for a checkpoint

Give a teleporter a checkpoint (by its key) and it stays shut for each player until they've reached that checkpoint, or one after it on its course. Good for "unlock the next area".

## Limits

- Up to **50** teleporters a realm.
- Codes only work in the realm that made them.

## Before you can publish

Publishing is refused while:

- a sign has another realm's code, or one that was deleted;
- a code sign or `[dest]` sign has no code;
- a placed teleporter has no `[dest]`, or more than one;
- it waits for a checkpoint that isn't in the build.

## When changes reach players

Teleporter options are kept in each version, so players get changes with the next publish. The Studio copy gets them the next time it's built.
