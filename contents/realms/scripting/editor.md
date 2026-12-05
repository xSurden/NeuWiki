# The editor

The **Scripts** page shows the realm's files on the left and the open one in the editor.

## Files

- Up to **20 files** a realm, each up to **100,000 characters**.
- Names are lower case: `main`, `rewards`, `lava-room`.
- All files are compiled together, so a variable or function from one file works in any other.

## Code view

- Colours your code.
- **Marks problems** on their lines as you type, checked against the realm's other files as saved.
- **Suggests** what fits where the cursor is: triggers at the start of a line, statements inside a handler, your realm's checkpoint keys, course keys and region names inside quotes, your variables after `player.`, `session.` and `realm.`, and sound names.

| Key | Does |
| --- | --- |
| Ctrl+Space | Open suggestions. |
| Tab | Accept a suggestion. |
| Enter after a line ending in `:` | Indents the next line. |

## Blocks view

**Code | Blocks** above the editor switches the open file to drag-and-drop blocks. The page remembers which you used last.

The blocks **are** the script, not a copy: change either view and the text that's saved changes. You can switch at any time.

- On the left are the blocks by kind: Events, Control, Players, Sound, World, Variables, Functions, Other.
- **Drag** a block into the script, or select a block and **click** one on the left to add it after it.
- Blocks that hold others (an event, `if`, `repeat`, `for each`, a function) take blocks inside them. A block only goes where it's allowed.
- **Drag** a block to move it with everything inside it. Drag it back to the left to delete it.
- Each block has **↑ ↓** (move), **⧉** (copy) and **✕** (delete).
- **Values** (`player.name`, `run.time`, your variables) and **operators** (`+`, `==`, `and`) can be dragged or clicked into a slot.
- A line the blocks don't understand shows as a grey **code** block, so nothing is lost.

## Saving

Each save needs the version of the file you opened. If someone else saved it in the meantime, yours is refused: copy your changes, reload, and save again.

A save is always kept, but:

| The scripts have... | Then |
| --- | --- |
| **No errors** | They run in the Studio copy at once. Members in it see "The scripts were updated". |
| **Errors** | They're held back. The Studio copy keeps the last version that worked, the page shows how many errors there are, and the realm **can't be published** until they're fixed. |

## Errors while running

Some problems only show up when a script runs: a handler that runs too long, an item that doesn't exist, a teleport outside the realm. They're listed under **Errors while running** with the file, line and how many times it happened. Members in the Studio copy also see them in chat. **Clear them** empties the list.
