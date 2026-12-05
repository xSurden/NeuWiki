# Products and sales

Sell things in your realm for the network's coins: a VIP pass, an extra life, a kit. You make **products** on the portal, and your scripts offer them to players. Players always see a menu with the price and their balance, and nothing is charged unless they press **Buy**.

## Making a product

Open your realm on the portal and go to the **Products** tab. Admins and the Owner can make and change products; everyone else in the studio can see them.

| Field | What it is |
| --- | --- |
| **Key** | What scripts call it, like `vip` or `extra-life`. Lower case letters, numbers, `-` and `_`. It can't be changed later. |
| **Name** | What players see in the menu, like VIP or Extra life. |
| **Description** | One optional line under the name. |
| **Kind** | **Gamepass** or **Consumable** (see below). Once someone has bought it, its kind can't change. |
| **Price** | Whole coins, from 1 up to the highest price staff allow (100,000 unless they change it). |
| **On sale** | Take a product off sale without deleting it. Scripts offering it tell players it's not for sale. |

There are two kinds:

- **Gamepass**: bought once and kept for good, in this realm only. VIP, a cosmetic, a skip. Players who own one are never offered it again.
- **Consumable**: bought any number of times. An extra life, a boost, a kit.

A realm can have up to 25 products (staff can change this), including ones off sale. Names and descriptions go through the chat filter.

## Selling from a script

Offer a product with `prompt purchase`, and give players what they paid for in `on purchase`:

```
player lives = 1

on death:
  if player.lives > 0:
    player.lives -= 1
  else:
    prompt purchase player "extra-life"

on purchase "extra-life":
  player.lives += 1
  send player "&aYou have {player.lives} lives."
```

A gamepass is checked with `has_pass`:

```
on join:
  if has_pass(player, "vip"):
    give player DIAMOND_SWORD 1
  else:
    prompt purchase player "vip"

on purchase "vip":
  give player DIAMOND_SWORD 1
  send everyone "&d{player.name} is now VIP!"
```

| Part | Does |
| --- | --- |
| `prompt purchase WHO "key"` | Shows the player the buy menu: the product's name, description, price, their balance and what you get. |
| `on purchase:` | Runs when a player buys any of the realm's products. |
| `on purchase "key":` | ...only that product. |
| `has_pass(player, "key")` | Whether the player owns that gamepass. |

In `on purchase`, these values are set:

| Value | What it is |
| --- | --- |
| `player` | Who bought it. |
| `product.key` | Its key, like `vip`. |
| `product.name` | Its name, as the player saw it. |
| `product.price` | What they paid. 0 for a test purchase. |

The editor checks product keys: a key that isn't on the Products tab is an error, with a "did you mean".

Good to know:

- Scripts never take coins themselves. Only the menu does, and only when the player presses **Buy**.
- If you change a price while a player has the menu open, their Buy is refused and nothing is charged. They're asked again next time.
- A player buying twice by accident (lag, a double click) is charged once.
- `has_pass` is false for a moment as a player comes in, until Neutine has answered. That's fine: a gamepass they own is never offered to them, so `prompt purchase` in `on join` won't bother owners.
- `on purchase` runs in the copy the player bought it in. If they left meanwhile, they still own a gamepass, but a consumable's handler doesn't run.

## Testing

You can't buy your own realm's products. When anyone in the studio (or a developer of the realm) presses **Buy**, it's a **test purchase**: the menu says so, nothing is charged, and `on purchase` runs with `product.price` as 0. This works in the Studio copy and in the published realm, so you can try the whole flow before publishing.

A test gamepass counts until you leave the realm.

## Getting paid

Every sale is **held** for 48 hours, then paid to the realm's **Owner**, less a 10% network fee. The Products tab shows:

- **Held**: coins from sales still being held.
- **Paid to the Owner**: what's been paid so far.
- **Recent sales**: who bought what, when, and what the Owner gets.

The fee and hold time are set by Neutine staff and may change; a change only affects sales made after it.

## Refunds

While a sale is held, it can be refunded. The buyer gets their coins back, loses the gamepass if it was one, and the Owner isn't paid for it.

- The realm's **Admins and Owner** can refund a sale in its first 24 hours, from **Recent sales** on the Products tab.
- **Staff** can refund any sale while it's held, for example after a report.

A refund can't be undone. Sales, refunds and payouts all show in the players' coin history.

See also: [Triggers](../scripting/triggers), [Statements](../scripting/statements), [Roles and permissions](../reference/roles-and-permissions).
