# Scripting overview

Scripts make your realm react: a welcome message, a reward at a checkpoint, a door that opens, a timer, a boss wave. You write them on the portal in a small, simple language, or with drag-and-drop blocks.

```
on join:
  send player "Welcome to Lava Run, {player.name}!"
  title player "&6Lava Run" "&7Don't touch the lava"
```

## Who can write scripts

Scripters, Developers, Admins and the Owner. Everyone in the studio can read them.

## Where

On the realm's **Scripts** page (`/realms/studio/<id>/scripts`). In game: `/studio`, **right-click** the realm, **Edit its scripts**, then click the link in chat.

## How scripts reach players

1. You save. If there are no errors, the script runs in the **Studio copy** straight away, so you can test it.
2. You [publish](../publishing/publishing-and-versions). Players get the scripts.
3. If a publish changes **only** the scripts, copies players are already in take the new scripts at once, with nobody moved.

Next: [The editor](editor), then [Language basics](language-basics).
