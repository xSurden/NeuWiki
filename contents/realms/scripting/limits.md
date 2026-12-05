# Limits

So no realm can slow down the others, every copy runs with limits. Most scripts never come near them.

| Limit | What happens past it |
| --- | --- |
| **20,000 instructions a tick** for the whole copy | The rest waits for the next tick. |
| **5,000 instructions** for one handler | It's paused until the next tick. After 10 pauses in a row with no `wait`, it's stopped with "This handler ran too long". |
| **256 block changes** a tick | The rest waits for the next tick. |
| **200 player actions** a tick (messages, titles, sounds, teleports, items) | The rest waits for the next tick. |
| **200 handlers** running or waiting at once | More events are skipped, with an error. |
| Text up to **2,000 characters** | |
| Functions inside functions up to **32 deep** | |

When the server is busy, the instruction budgets are halved (or quartered when it's very busy). All realms together use at most 15 ms of each tick, and copies that missed out go first next tick.

Scripts can't load chunks: block changes where no player is are skipped.

## Staying well inside them

- Put a `wait` inside long loops.
- Use `every 2 seconds:` rather than `every 5 ticks:` unless you need it.
- Don't `repeat 1000:` with `set block` in one go: spread it out with `wait 1 tick`.
- Keep `for each p in players:` loops short.
