# Neutine Developers

Guides for players who make things on Neutine. This site covers **Realms**: games you build, script and publish yourself, for anyone on the network to play.

## What Realms are

A **realm** is your own game on Neutine: an obby, a parkour tower, a PvP arena, a hangout, a survival challenge, or anything else you can build. You build it in game, add checkpoints, teleporters, mobs and scripts on the portal, and publish it. Players find it with `/explore` and play it from any server.

You don't need a server, plugins or Java. Everything is done in game and on the portal.

## How it works

| Term | What it means |
| --- | --- |
| **Studio** | The team that makes a realm. Your first realm goes in a personal studio; invite friends with roles like Builder, Scripter and Admin. |
| **Studio copy** | Where you and your team build the realm in game (`/studio`). You're in creative, and your work is saved as you go. |
| **Draft** | What's saved from the Studio copy, plus your scripts and settings. Players don't see it yet. |
| **Version** | A published draft, frozen with a number (1, 2, 3...). This is what players play. |
| **Copy** | Each group of players gets their own copy of a version. Nothing they do changes your realm. |

```
 Studio copy  ──save──▶  draft  ──publish──▶  version 3  ──▶  players' copies
 (you build)            (portal)              (frozen)
```

There are two kinds of realm world:

- **Builds**: your blocks in an empty world. Players can't break them. Best for obbies, parkour, arenas and minigames, with checkpoints, teleporters and spawners placed with signs.
- **Normal worlds**: a generated overworld, Nether and End that players can mine and build in. Best for survival-style games.

## Start here

1. [Your first realm](realms/getting-started/your-first-realm): make a realm, build it and publish it, step by step.
2. [Studios and roles](realms/getting-started/studios-and-roles): work as a team.
3. [The Studio copy](realms/building/studio-copy): building in game, saving, and the Studio HUD.

## Contents

### Getting started

| Page | What it covers |
| --- | --- |
| [Your first realm](realms/getting-started/your-first-realm) | Make a realm, build it in game and publish it. |
| [Studios and roles](realms/getting-started/studios-and-roles) | Teams, invites, roles and developers. |
| [Realm slots](realms/getting-started/realm-slots) | How many realms you can own, and what it takes to make one. |

### The Studio page (portal)

| Page | What it covers |
| --- | --- |
| [The Studio page](realms/studio-page/the-studio-page) | The tabs of a realm's page on the portal. |
| [The Realm tab](realms/studio-page/realm-tab) | Name, summary, description, icon, category and listing. |
| [World settings](realms/studio-page/world-settings) | Time, weather, PvP, hunger, gamemode, game rules and players per copy. |
| [Upgrades](realms/studio-page/upgrades) | How big your realm is, levels for bigger builds and more players, and normal-world size. |
| [Products and sales](realms/studio-page/products) | Selling passes and items for coins, testing, getting paid and refunds. |

### Building

| Page | What it covers |
| --- | --- |
| [Builds or normal worlds](realms/building/choosing-a-world) | The two kinds of realm world, side by side. |
| [The Studio copy](realms/building/studio-copy) | `/studio`, the Studio HUD, `/realm save` and autosaves. |
| [Builds and uploads](realms/building/builds-and-uploads) | Templates, `.schem` uploads, saved drafts and going back. |
| [Normal worlds](realms/building/normal-worlds) | Size, expanding, spawn point, portals and what players can do. |
| [Marker signs](realms/building/marker-signs) | Every sign the Studio copy reads, on one page. |

### Gameplay

Add these with signs in the Studio copy and settings on the portal, with no code. They work in builds; in normal worlds, use scripts.

| Page | What it covers |
| --- | --- |
| [Checkpoints and courses](realms/gameplay/checkpoints-and-courses) | Respawn points, courses, timed runs and leaderboards. |
| [Teleporters](realms/gameplay/teleporters) | Floating blocks, mobs and pads, optionally locked behind a checkpoint. |
| [Spawners](realms/gameplay/spawners) | Mobs that appear on a timer or when a script says so. |

### Scripting

| Page | What it covers |
| --- | --- |
| [Overview](realms/scripting/overview) | What scripts can do, who writes them and how they reach players. |
| [The editor](realms/scripting/editor) | Code and Blocks views, suggestions, saving and errors. |
| [Language basics](realms/scripting/language-basics) | Lines, indentation, text, colours, comments and maths. |
| [Triggers](realms/scripting/triggers) | When code runs: `on join`, `on checkpoint`, `every 2 seconds`... |
| [Statements](realms/scripting/statements) | What code does: `send`, `teleport`, `give`, `spawn`, `prompt purchase`, `if`, `wait`... |
| [Variables and functions](realms/scripting/variables-and-functions) | Keeping values, built-in functions and your own. |
| [Persistent data](realms/scripting/persistent-data) | Saving players' values for good with `PersistentDataService`: coins, levels, best times. |
| [Limits](realms/scripting/limits) | How much a script can do each tick. |
| [Examples](realms/scripting/examples) | Whole scripts to copy. |

### Publishing

| Page | What it covers |
| --- | --- |
| [Publishing and versions](realms/publishing/publishing-and-versions) | A checklist, publishing, versions and going back. |
| [Listing and prioritizing](realms/publishing/listing-and-prioritizing) | Unlisted and listed realms, and being first in `/explore`. |

### Reference

| Page | What it covers |
| --- | --- |
| [Commands](realms/reference/commands) | Every in-game Realms command. |
| [Roles and permissions](realms/reference/roles-and-permissions) | Who can do what. |
| [Limits and defaults](realms/reference/limits-and-defaults) | Every limit and number in one place. |
| [FAQ](realms/reference/faq) | Common questions and problems. |

## I want to...

| ...do this | Go to |
| --- | --- |
| Make my first realm | [Your first realm](realms/getting-started/your-first-realm) |
| Build in game | `/studio`, then [The Studio copy](realms/building/studio-copy) |
| Make an obby with checkpoints and a leaderboard | [Checkpoints and courses](realms/gameplay/checkpoints-and-courses) |
| Make a survival-style world | [Normal worlds](realms/building/normal-worlds) |
| Add mobs | [Spawners](realms/gameplay/spawners) |
| Make things happen with code | [Scripting overview](realms/scripting/overview) |
| Let players play it | [Publishing and versions](realms/publishing/publishing-and-versions) |
| Get more room or players | [Upgrades](realms/studio-page/upgrades) |
| See how big my realm is | [How big your realm is](realms/studio-page/upgrades#how-big-your-realm-is) |
| Change the gamemode players get | [World settings](realms/studio-page/world-settings#the-gamemode) |
| Make a button, lever, pressure plate or villager do something | [Triggers](realms/scripting/triggers#buttons-levers-and-pressure-plates) |
| Sell a VIP pass or extra lives | [Products and sales](realms/studio-page/products) |
| Keep players' coins or progress between visits | [Persistent data](realms/scripting/persistent-data) |
| Let players keep their items between visits | [Game rules](realms/studio-page/world-settings#game-rules) |
| Turn on mob spawning, fire or fall damage | [Game rules](realms/studio-page/world-settings#game-rules) |

## Folder layout

```
developers/
├── index                           This page
└── realms/
    ├── getting-started/
    │   ├── your-first-realm
    │   ├── studios-and-roles
    │   └── realm-slots
    ├── studio-page/
    │   ├── the-studio-page
    │   ├── realm-tab
    │   ├── world-settings
    │   ├── upgrades
    │   └── products
    ├── building/
    │   ├── choosing-a-world
    │   ├── studio-copy
    │   ├── builds-and-uploads
    │   ├── normal-worlds
    │   └── marker-signs
    ├── gameplay/
    │   ├── checkpoints-and-courses
    │   ├── teleporters
    │   └── spawners
    ├── scripting/
    │   ├── overview
    │   ├── editor
    │   ├── language-basics
    │   ├── triggers
    │   ├── statements
    │   ├── variables-and-functions
    │   ├── persistent-data
    │   ├── limits
    │   └── examples
    ├── publishing/
    │   ├── publishing-and-versions
    │   └── listing-and-prioritizing
    └── reference/
        ├── commands
        ├── roles-and-permissions
        ├── limits-and-defaults
        └── faq
```
