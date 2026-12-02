# Vratlog

Vratlog marks a vrat, the food you allowed yourself, and whether the fast was kept until the stated hour.

![List in Vratlog](docs/screenshots/list.svg)

![Form in Vratlog](docs/screenshots/form.svg)

![Pocket view of Vratlog](docs/screenshots/pocket.svg)

Vratlog is a Hinduism desk for **Hindu Fasting Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Vrats** and **Families**.

## December 2026

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Vratlog, that week is not a banner. You open **Vrats** and write **Vrat** while the date is still true. Vratlog marks a vrat, the food you allowed yourself, and whether the fast was kept until the stated hour.

## How it looks

The three pictures are this product. The list shows saved vrats rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Vrat | `vrat_name` | string | written by the steward |
| Day | `kept_on` | date | written by the steward |
| Allowed food | `allowed_food` | string | written by the steward |
| Kept | `kept` | bool | written by the steward |
| Until | `until_hour` | string | written by the steward |
| Type | `vrata_type` | select | ekadashi, pradosh, navratri, monday, personal |
| Note | `note` | text | written by the steward |

**Vrat.** On the Vrats form this is the string a steward fills for Vratlog. A saved example from the seeder looks like: Vrat 1.

**Day.** On the Vrats form this is the date a steward fills for Vratlog. A saved example from the seeder looks like: 2026-12-02.

**Allowed food.** On the Vrats form this is the string a steward fills for Vratlog. A saved example from the seeder looks like: Allowed food 1.

**Kept.** On the Vrats form this is the bool a steward fills for Vratlog. A saved example from the seeder looks like: yes.

**Until.** On the Vrats form this is the string a steward fills for Vratlog. A saved example from the seeder looks like: Until 1.

**Type.** On the Vrats form this is the select a steward fills for Vratlog. A saved example from the seeder looks like: ekadashi.

**Note.** On the Vrats form this is the text a steward fills for Vratlog. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Vrat | Day | Allowed food | Kept | Until | Type | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Vrat 1 | 2026-12-02 | Allowed food 1 | yes | Until 1 | ekadashi | Notes for note on record 1. |
| Vrat 2 | 2026-12-03 | Allowed food 2 | no | Until 2 | pradosh | Notes for note on record 2. |
| Vrat 3 | 2026-12-04 | Allowed food 3 | yes | Until 3 | navratri | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## Families

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Vrats can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts vrats rows and families.
3. Open **Vrats**. Edit a seeded row or create one.
4. Fill Vrat, Day, Allowed food, Kept, Until, Type, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Boundaries

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Vratlog does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `vrat_days` when a household asks for its own copy.
- Remind stewards the day before a dated **Day** falls due.
- Let two people edit the same Vratlog row without overwriting each other’s last note.
- Keep a weekly digest that lists open vrats rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

