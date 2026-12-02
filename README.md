# Feastday

Feastday marks a feast, its rank on the calendar, the liturgical color, and the reading appointed for that day.

![List in Feastday](docs/screenshots/list.svg)

![Form in Feastday](docs/screenshots/form.svg)

![Pocket view of Feastday](docs/screenshots/pocket.svg)

Feastday is a Christianity desk for **Christian Calendar**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Feasts** and **Households**.

## The work this week

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Feastday, that week is not a banner. You open **Feasts** and write **Feast** while the date is still true. Feastday marks a feast, its rank on the calendar, the liturgical color, and the reading appointed for that day.

## Screens

The three pictures are this product. The list shows saved feasts rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Feast | `feast_name` | string | written by the steward |
| Falls on | `falls_on` | date | written by the steward |
| Rank | `rank_name` | select | solemnity, feast, memorial, feria |
| Color | `color_name` | select | violet, white, red, green |
| Reading | `reading_ref` | string | written by the steward |
| Observed here | `observed` | bool | written by the steward |
| Parish notice | `notice` | text | written by the steward |

**Feast.** On the Feasts form this is the string a steward fills for Feastday. A saved example from the seeder looks like: Feast 1.

**Falls on.** On the Feasts form this is the date a steward fills for Feastday. A saved example from the seeder looks like: 2026-12-02.

**Rank.** On the Feasts form this is the select a steward fills for Feastday. A saved example from the seeder looks like: solemnity.

**Color.** On the Feasts form this is the select a steward fills for Feastday. A saved example from the seeder looks like: violet.

**Reading.** On the Feasts form this is the string a steward fills for Feastday. A saved example from the seeder looks like: Reading 1.

**Observed here.** On the Feasts form this is the bool a steward fills for Feastday. A saved example from the seeder looks like: yes.

**Parish notice.** On the Feasts form this is the text a steward fills for Feastday. A saved example from the seeder looks like: Notes for parish notice on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Feast | Falls on | Rank | Color | Reading | Observed here | Parish notice |
| --- | --- | --- | --- | --- | --- | --- |
| Feast 1 | 2026-12-02 | solemnity | violet | Reading 1 | yes | Notes for parish notice on record 1. |
| Feast 2 | 2026-12-03 | feast | white | Reading 2 | no | Notes for parish notice on record 2. |
| Feast 3 | 2026-12-04 | memorial | red | Reading 3 | yes | Notes for parish notice on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Feasts can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts feasts rows and households.
3. Open **Feasts**. Edit a seeded row or create one.
4. Fill Feast, Falls on, Rank, Color, Reading, Observed here, Parish notice.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Feastday does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `feast_days` when a household asks for its own copy.
- Remind stewards the day before a dated **Falls on** falls due.
- Let two people edit the same Feastday row without overwriting each other’s last note.
- Keep a weekly digest that lists open feasts rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

