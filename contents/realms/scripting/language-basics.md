# Language basics

## Lines and blocks

- One statement per line.
- Lines under a line ending in `:` are **indented**: two or four spaces, the same all through a block. Tabs are an error.
- `#` starts a comment.

```
# Greets players
on join:
  send player "Hi!"
  if player_count() > 5:
    send player "It's busy in here."
```

A file is made of **variables**, **handlers** (`on ...:` and `every ...:`) and **functions**, each starting at the left edge.

## Text

Text goes in double quotes. Put values in braces:

```
send player "Hi {player.name}, you have {player.coins} coins"
```

| Write | For |
| --- | --- |
| `\{` | A brace |
| `\"` | A quote |
| `&a`, `&l`... | Colour and format codes |
| `&#ff8800` | Any colour |

## Values

| Kind | Examples |
| --- | --- |
| Numbers | `3`, `2.5`, `-1` |
| Text | `"hi"` |
| True or false | `true`, `false` |

## Operators

| Operators | Does |
| --- | --- |
| `+ - * / %` | Maths. `+` with text on either side joins them. |
| `== != < <= > >=` | Comparisons. |
| `and`, `or`, `not` | Logic. |

Comparing text with a number is an error. `number("5")` turns text into a number; `text(5)` turns a number into text.

## Names you can use

| Name | Is |
| --- | --- |
| `player` | The player the trigger is about. |
| `everyone` | Everyone in this copy (in statements like `send everyone "..."`). |
| `player.name` | Their name. |
| `p` (or any name) | A player from `for each p in players:`. |

Each trigger adds its own values, like `checkpoint.number` or `run.time`. See [Triggers](triggers).
