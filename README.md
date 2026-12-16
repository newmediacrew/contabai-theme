# Contabai Theme

Public site shell for the Contabai property-listings platform: header, top bar, homepage with hero and sections, footer and blog templates. Pairs with the [Contabai plugin](https://github.com/newmediacrew/contabai-plugin), which supplies the search, listings and guest pages.

![Contabai Theme homepage](screenshot.png)

## Requirements

- WordPress 7.1 or newer
- PHP 8.3 or newer
- The Contabai plugin (for search, listings and the guest pages)

## Installation

1. Download `contabai-theme.zip` from the latest [release](https://github.com/newmediacrew/contabai-theme/releases/latest).
2. In wp-admin: **Appearance → Themes → Add New → Upload Theme**, choose the zip, install and activate.
3. Go to **Contabai Theme** in the admin menu to set branding, hero, top bar, fonts, background and socials.

## Settings

Branding · Hero · Top bar · Typography · Background · Socials · Updates · Advanced

Fonts are self-hosted: no requests to Google.

## Guide post shortcodes

Designed blocks for blog posts. Facts, picks and the FAQ sit on a full-width photo band. `image` is the media ID of the band's photo; without it (or with an ID that is not an image) the band uses the post's featured image. Every heading and label comes from an attribute, so the same shortcodes work on every language site.

| Shortcode | Children | Attributes |
|-----------|----------|------------|
| `[mitabon_quick_picks]` | `[mitabon_pick label]` | `title`, `image` |
| `[mitabon_card]` | `[mitabon_fact]`, `[mitabon_list]`, `[mitabon_maps label url]` | `number`, `title`, `best_for_label`, `best_for`, `badges` (separated by `\|`), `band` (`yes`/`no`), `image`, `schema`, `lat`, `lon`, `locality` |
| `[mitabon_facts]` | `[mitabon_fact label sub]` | `title`, `image` |
| `[mitabon_steps]` | `[mitabon_step title]` (title optional) | `title`, `band` (`no`/`yes`), `image` |
| `[mitabon_tip]` | `[mitabon_tip_item label]` | `title` |
| `[mitabon_list]` | `[mitabon_item label]` (label optional) | `title`, `style` (`dot`/`check`/`links`), `columns` (`2`), `band` (`no`/`yes`), `image` |
| `[mitabon_faq]` | `[mitabon_q q]`, or `[mitabon_question]` inside it for a question with quotes | `title`, `image` |
| `[mitabon_quote]` | — | `cite` |
| `[mitabon_table]` | `[mitabon_row label]` (cells separated by `\|`) | `title`, `head` (column headers separated by `\|`, the first one above the row labels, may be empty), `highlight` (column number to tint), `caption` |

Text goes between the opening and closing tag; `<p>`, `<strong>`, `<em>` and `<a href>` are kept. Labels are printed as given (include the colon yourself). With `style="links"` each item is a card, made clickable by the link inside it. A table scrolls sideways inside its card on a narrow screen:

```
[mitabon_table head="|Split fee (before)|Single fee (now)" highlight="3" caption="Booking subtotal of €1,000"]
[mitabon_row label="Host fee"]€30 (3%) | €155 (15.5%)[/mitabon_row]
[mitabon_row label="Your payout"]€970 | <strong>€845</strong>[/mitabon_row]
[/mitabon_table]
``` With Yoast SEO, the FAQ and the cards that have a `schema` type are added to the page's structured data.

## Updates

New versions appear in **Dashboard → Updates** like any other theme. **Development mode** (Advanced tab) switches this off for a development copy.

## Languages

English, Dutch, German, Spanish, French and Portuguese.

## Licence

GPLv2 or later, see [LICENSE](LICENSE). Not covered by that licence:

- Photos in `assets/img/` (hero, destinations, host) are from [Pexels](https://www.pexels.com/license/) under the Pexels License, except `assets/img/destinations/sr.webp`, which is from [Pixabay](https://pixabay.com/service/license-summary/) under the Pixabay Content License.
- Fonts in `assets/fonts/` keep their own licences, listed in [assets/fonts/LICENSES.md](assets/fonts/LICENSES.md) (SIL Open Font License 1.1 and Ubuntu Font Licence 1.0).
